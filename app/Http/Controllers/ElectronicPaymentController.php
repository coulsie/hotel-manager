<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\HotelSetting;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ElectronicPaymentController extends Controller
{
    /**
     * 1. Initialise une transaction électronique (CinetPay / PayDunya / Wave)
     * et retourne le lien de paiement + la référence à surveiller à l'écran.
     */
    public function initiate(Request $request): JsonResponse
    {
        $settings = HotelSetting::current();
        $hotelId  = $settings->hotel_id ?? \Illuminate\Support\Facades\Auth::user()?->hotel_id ?? 1;

        if (!$settings->payment_gateway_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'Le paiement électronique est désactivé dans les paramètres (/settings).',
            ], 422);
        }

        $validated = $request->validate([
            'amount'              => ['required', 'numeric', 'min:100'],
            'service_type'        => ['required', 'string'],
            'room_id'             => ['nullable', 'integer'],
            'order_id'            => ['nullable', 'integer'],
            'extra_service_id'    => ['nullable', 'integer'],
            'activity_booking_id' => ['nullable', 'integer'],
            'space_booking_id'    => ['nullable', 'integer'],
            'show_booking_id'     => ['nullable', 'integer'],
            'reservation_id'      => ['nullable', 'integer'],
            'customer_name'       => ['nullable', 'string', 'max:150'],
            'customer_phone'      => ['nullable', 'string', 'max:30'],
            'channel'             => ['nullable', 'string'], // ALL, MOBILE_MONEY, CREDIT_CARD, WAVE
        ]);

        $transactionId = 'TXN-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));

        // Créer le reçu en attente de confirmation réseau rattaché à cet hôtel
        $billing = Billing::create([
            'hotel_id'         => $hotelId,
            'receipt_number'   => $transactionId,
            'room_id'          => $validated['room_id'] ?? null,
            'order_id'         => $validated['order_id'] ?? null,
            'space_booking_id' => $validated['space_booking_id'] ?? null,
            'service_type'     => $validated['service_type'],
            'amount_paid'      => (float) $validated['amount'],
            'payment_method'   => strtolower($validated['channel'] ?? $settings->payment_gateway_provider),
            'status'           => 'pending',
        ]);

        // Mémoriser en cache les éventuels IDs annexes (pressing, lavage, activité, spectacle) pour le Webhook
        if (!empty($validated['extra_service_id']) || !empty($validated['activity_booking_id']) || !empty($validated['show_booking_id'])) {
            cache()->put("ebanking_meta_{$transactionId}", [
                'extra_service_id'    => $validated['extra_service_id'] ?? null,
                'activity_booking_id' => $validated['activity_booking_id'] ?? null,
                'show_booking_id'     => $validated['show_booking_id'] ?? null,
            ], now()->addHours(2));
        }

        // Si en mode Sandbox sans clés configurées : mode démonstration instantanée
        if ($settings->payment_gateway_mode === 'sandbox' && (empty($settings->payment_site_id) || empty($settings->payment_api_key))) {
            return response()->json([
                'success'        => true,
                'mode'           => 'demo_sandbox',
                'transaction_id' => $transactionId,
                'billing_id'     => $billing->id,
                'payment_url'    => route('ebanking.demo.checkout', ['transactionId' => $transactionId]),
                'message'        => 'Guichet Sandbox initialisé. En attente de validation client...',
            ]);
        }

        try {
            $paymentUrl = match ($settings->payment_gateway_provider) {
                'cinetpay' => $this->initCinetPay($settings, $billing, $validated),
                'wave'     => $this->initWave($settings, $billing, $validated),
                'paydunya' => $this->initPayDunya($settings, $billing, $validated),
                default    => throw new \Exception('Agrégateur non supporté.'),
            };

            return response()->json([
                'success'        => true,
                'mode'           => $settings->payment_gateway_mode,
                'transaction_id' => $transactionId,
                'billing_id'     => $billing->id,
                'payment_url'    => $paymentUrl,
                'message'        => 'Demande envoyée. En attente de confirmation du paiement...',
            ]);
        } catch (\Exception $e) {
            $billing->update(['status' => 'failed']);
            Log::error('Erreur initiation paiement électronique : ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur passerelle de paiement : ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * 2. Vérification en direct (Polling JS toutes les 3 secondes depuis l'écran de caisse).
     */
    public function checkStatus(string $transactionId): JsonResponse
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $billing = Billing::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->where('receipt_number', $transactionId)
            ->firstOrFail();

        return response()->json([
            'transaction_id' => $billing->receipt_number,
            'billing_id'     => $billing->id,
            'status'         => $billing->status, // 'pending', 'completed', 'failed'
            'paid'           => $billing->status === 'completed',
            'print_url'      => route('billing.print', $billing->id),
        ]);
    }

    /**
     * 3. Webhook officiel appelé automatiquement par CinetPay / PayDunya / Wave.
     */
    public function webhook(Request $request): JsonResponse
    {
        Log::info('Webhook paiement reçu', $request->all());

        $transactionId = $request->input('cpm_trans_id')          // CinetPay
            ?? $request->input('data.client_reference')           // Wave
            ?? $request->input('custom_data.transaction_id')      // PayDunya
            ?? $request->input('transaction_id');

        if (!$transactionId) {
            return response()->json(['message' => 'Référence manquante'], 400);
        }

        // Recherche sans scope global car le Webhook est appelé par un serveur externe non authentifié
        $billing = Billing::withoutGlobalScope('hotel')
            ->where('receipt_number', $transactionId)
            ->first();

        if (!$billing) {
            return response()->json(['message' => 'Transaction introuvable'], 404);
        }

        if ($billing->status === 'completed') {
            return response()->json(['message' => 'Déjà validée'], 200);
        }

        // Charger les clés API de l'hôtel concerné par cette transaction
        $settings = HotelSetting::withoutGlobalScope('hotel')
            ->where('hotel_id', $billing->hotel_id)
            ->first() ?? HotelSetting::current();

        if ($request->has('cpm_trans_id') && $settings->payment_gateway_provider === 'cinetpay') {
            $verify = Http::post('https://cinetpay.com', [
                'apikey'         => $settings->payment_api_key,
                'site_id'        => $settings->payment_site_id,
                'transaction_id' => $transactionId,
            ]);

            if (($verify->json('data.status') ?? '') !== 'ACCEPTED') {
                return response()->json(['message' => 'Paiement non accepté par CinetPay'], 400);
            }

            $operator = strtolower($verify->json('data.payment_method') ?? 'mobile_money');
            $billing->payment_method = str_contains($operator, 'visa') || str_contains($operator, 'master') ? 'card' : $operator;
        }

        $this->markBillingAsCompleted($billing);

        return response()->json(['message' => 'Paiement confirmé avec succès'], 200);
    }

    /**
     * 4. Page de simulation client en mode Sandbox (pour tester sans clés réelles).
     */
       public function demoCheckout(string $transactionId)
    {
        $billing = Billing::withoutGlobalScope('hotel')
            ->where('receipt_number', $transactionId)
            ->firstOrFail();

        return view('billing.demo_ebanking', compact('billing'));
    }

    public function confirmDemoCheckout(string $transactionId)
    {
        $billing = Billing::withoutGlobalScope('hotel')
            ->where('receipt_number', $transactionId)
            ->firstOrFail();

        $this->markBillingAsCompleted($billing);

        return view('billing.demo_ebanking', [
            'billing'   => $billing->fresh(),
            'confirmed' => true,
        ]);
    }

    /**
     * Finalise le reçu et met à jour les soldes associés (chambre, commande, réservation).
     */
    protected function markBillingAsCompleted(Billing $billing): void
    {
        DB::transaction(function () use ($billing) {
            $billing->update(['status' => 'completed']);

            if ($billing->order_id) {
                Order::withoutGlobalScope('hotel')
                    ->where('id', $billing->order_id)
                    ->update(['status' => 'paid']);
            }

            if ($billing->space_booking_id) {
                DB::table('space_bookings')
                    ->where('id', $billing->space_booking_id)
                    ->update([
                        'amount_paid'    => $billing->amount_paid,
                        'payment_status' => 'paid',
                        'status'         => 'confirmed',
                        'updated_at'     => now(),
                    ]);
            }

            $meta = cache()->pull("ebanking_meta_{$billing->receipt_number}", []);

            if (!empty($meta['extra_service_id'])) {
                \App\Models\ExtraService::withoutGlobalScope('hotel')
                    ->where('id', $meta['extra_service_id'])
                    ->update(['payment_status' => 'paid']);
            }

            if (!empty($meta['activity_booking_id'])) {
                DB::table('activity_bookings')
                    ->where('id', $meta['activity_booking_id'])
                    ->update(['payment_status' => 'paid', 'updated_at' => now()]);
            }

            if (!empty($meta['show_booking_id'])) {
                DB::table('show_bookings')
                    ->where('id', $meta['show_booking_id'])
                    ->update(['status' => 'confirmed', 'updated_at' => now()]);
            }
        });
    }

    protected function initCinetPay(HotelSetting $settings, Billing $billing, array $data): string
    {
        $response = Http::post('https://cinetpay.com', [
            'apikey'                => $settings->payment_api_key,
            'site_id'               => $settings->payment_site_id,
            'transaction_id'        => $billing->receipt_number,
            'amount'                => (int) ceil($billing->amount_paid / 5) * 5,
            'currency'              => 'XOF',
            'description'           => "Règlement {$settings->hotel_name} - {$billing->receipt_number}",
            'notify_url'            => url('/api/webhooks/payment'),
            'return_url'            => route('billing.index'),
            'channels'              => $data['channel'] ?? 'ALL',
            'customer_name'         => $data['customer_name'] ?? 'Client Hôtel',
            'customer_phone_number' => $data['customer_phone'] ?? '',
        ]);

        if ($response->failed() || empty($response->json('data.payment_url'))) {
            throw new \Exception($response->json('description') ?? 'Impossible de générer le lien CinetPay.');
        }

        return $response->json('data.payment_url');
    }

    protected function initWave(HotelSetting $settings, Billing $billing, array $data): string
    {
        $response = Http::withToken($settings->payment_api_key)
            ->post('https://wave.com', [
                'amount'           => (string) ((int) $billing->amount_paid),
                'currency'         => 'XOF',
                'client_reference' => $billing->receipt_number,
                'success_url'      => route('billing.index'),
                'error_url'        => route('billing.index'),
            ]);

        if ($response->failed() || empty($response->json('wave_launch_url'))) {
            throw new \Exception('Erreur API Wave Business.');
        }

        return $response->json('wave_launch_url');
    }

    protected function initPayDunya(HotelSetting $settings, Billing $billing, array $data): string
    {
        $baseUrl = $settings->payment_gateway_mode === 'production'
            ? 'https://paydunya.com'
            : 'https://paydunya.com';

        $response = Http::withHeaders([
            'PAYDUNYA-MASTER-KEY'  => $settings->payment_site_id,
            'PAYDUNYA-PRIVATE-KEY' => $settings->payment_api_key,
            'PAYDUNYA-TOKEN'       => $settings->payment_secret_key,
        ])->post($baseUrl, [
            'invoice' => [
                'total_amount' => (int) $billing->amount_paid,
                'description'  => "Règlement {$settings->hotel_name} - {$billing->receipt_number}",
            ],
            'store'       => ['name' => $settings->hotel_name],
            'custom_data' => ['transaction_id' => $billing->receipt_number],
            'actions'     => [
                'callback_url' => url('/api/webhooks/payment'),
                'return_url'   => route('billing.index'),
            ],
        ]);

        if ($response->failed() || empty($response->json('response_text'))) {
            throw new \Exception('Erreur API PayDunya.');
        }

        return $response->json('response_text');
    }
}

