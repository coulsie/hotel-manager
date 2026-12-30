<?php

namespace App\Http\Controllers;

use App\Mail\SaasPaymentReceiptMail;
use App\Models\Billing;
use App\Models\Hotel;
use App\Models\HotelPayment;
use App\Models\HotelSetting;
use App\Models\User;
use App\Services\FneService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class PublicSaasCheckoutController extends Controller
{
    /**
     * Affiche la page publique des tarifs et du formulaire de souscription en ligne.
     */
    public function showForm()
    {
        $editorSetting = HotelSetting::saasEditor();

        return view('public.subscribe', compact('editorSetting'));
    }

    /**
     * Crée la commande d'abonnement et lance le paiement (CinetPay Mobile Money / Carte Bancaire / Wave ou Sandbox).
     */
    public function initiate(Request $request)
    {
        $data = $request->validate([
            'hotel_name'      => ['required', 'string', 'max:150'],
            'city'            => ['required', 'string', 'max:100'],
            'admin_name'      => ['required', 'string', 'max:120'],
            'email'           => ['required', 'email', 'max:150'],
            'phone'           => ['required', 'string', 'max:40'],
            'deployment_mode' => ['required', 'in:cloud,local'],
            'months_count'    => ['required', 'integer', 'in:1,3,6,12'],
            'currency_code'   => ['required', 'in:XOF,EUR,USD'],
            'payment_method'  => ['required', 'in:wave,orange_money,mtn_momo,moov_money,card'],
        ]);

        $editorSetting = HotelSetting::saasEditor();
        $months        = (int) $data['months_count'];
        $mode          = $data['deployment_mode'];
        $paymentMethod = $data['payment_method'];

        // Tarifs de base en F CFA (remise 10% sur 6 mois, 15% sur 12 mois)
        $monthlyBaseXof = $mode === 'cloud' ? 100000 : 125000;
        $discountFactor = match ($months) {
            6       => 0.90,
            12      => 0.85,
            default => 1.00,
        };
        $amountXof = (int) round($monthlyBaseXof * $months * $discountFactor);

        $rates = [
            'XOF' => 1.0,
            'EUR' => (float) ($editorSetting->eur_rate ?? 655.957),
            'USD' => (float) ($editorSetting->usd_rate ?? 610.0),
        ];
        $currencyCode  = $data['currency_code'];
        $exchangeRate  = $rates[$currencyCode] ?? 1.0;
        $foreignAmount = $currencyCode !== 'XOF' ? round($amountXof / $exchangeRate, 2) : null;

        // Créer ou récupérer l'établissement en attente d'activation
        $hotel = Hotel::firstOrCreate(
            ['email' => strtolower(trim($data['email']))],
            [
                'name'            => trim($data['hotel_name']),
                'city'            => trim($data['city']),
                'phone'           => trim($data['phone']),
                'deployment_mode' => $mode,
                'plan_type'       => $mode === 'local' && $months === 12 ? 'annual' : 'monthly',
                'monthly_fee'     => $monthlyBaseXof,
                'status'          => 'suspended',
            ]
        );

        // Créer le compte Directeur s'il n'existe pas encore
        $tempPassword = 'HM' . random_int(100000, 999999);
        $user = User::where('email', strtolower(trim($data['email'])))->first();
        if (!$user) {
            $user = User::create([
                'hotel_id' => $hotel->id,
                'name'     => trim($data['admin_name']),
                'email'    => strtolower(trim($data['email'])),
                'password' => Hash::make($tempPassword),
            ]);
        }

        $txRef = 'SAAS-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));

        session([
            'saas_pending_checkout' => [
                'tx_ref'         => $txRef,
                'hotel_id'       => $hotel->id,
                'user_id'        => $user->id,
                'temp_password'  => $tempPassword,
                'months_count'   => $months,
                'amount_xof'     => $amountXof,
                'currency_code'  => $currencyCode,
                'exchange_rate'  => $exchangeRate,
                'foreign_amount' => $foreignAmount,
                'mode'           => $mode,
                'payment_method' => $paymentMethod,
            ],
        ]);

        // Si CinetPay est activé en mode LIVE sur votre société éditrice (/settings), rediriger vers la passerelle réelle
        if (($editorSetting->payment_gateway_enabled ?? false)
            && ($editorSetting->payment_gateway_mode ?? 'sandbox') === 'live'
            && !empty($editorSetting->cinetpay_api_key)
            && !empty($editorSetting->cinetpay_site_id)
        ) {
            try {
                // Canal CinetPay adapté : CREDIT_CARD pour Carte Bancaire, MOBILE_MONEY pour Wave/Orange/MTN/Moov
                $channel = $paymentMethod === 'card' ? 'CREDIT_CARD' : 'MOBILE_MONEY';
                $apiEndpoint = 'https://https://cinetpay.com';

                $resp = Http::timeout(15)->post($apiEndpoint, [
                    'apikey'                => $editorSetting->cinetpay_api_key,
                    'site_id'               => $editorSetting->cinetpay_site_id,
                    'transaction_id'        => $txRef,
                    'amount'                => $amountXof,
                    'currency'              => 'XOF',
                    'description'           => "Abonnement Hotel Manager ({$months} mois) - {$hotel->name}",
                    'return_url'            => route('public.subscribe.callback', ['tx' => $txRef]),
                    'notify_url'            => route('public.subscribe.callback', ['tx' => $txRef]),
                    'channels'              => $channel,
                    'customer_name'         => $data['admin_name'],
                    'customer_surname'      => $data['admin_name'],
                    'customer_email'        => $data['email'],
                    'customer_phone_number' => preg_replace('/\D+/', '', $data['phone']),
                    'customer_address'      => $data['city'],
                    'customer_city'         => $data['city'],
                    'customer_country'      => 'CI',
                    'customer_state'        => 'CI',
                    'customer_zip_code'     => '00225',
                ]);

                $paymentUrl = $resp->json('data.payment_url');
                if (!empty($paymentUrl)) {
                    return redirect()->away($paymentUrl);
                }
            } catch (\Throwable $e) {
                return back()->with('error', 'Passerelle de paiement indisponible : ' . $e->getMessage());
            }
        }

        // Sinon (mode local / sandbox avant hébergement fin janvier 2027), afficher le guichet Sandbox pré-sélectionné
        return redirect()->route('public.subscribe.sandbox');
    }

    /**
     * Écran de paiement Sandbox (testable en local avant mise en ligne fin janvier 2027).
     */
    public function showSandbox()
    {
        $checkout = session('saas_pending_checkout');
        if (!$checkout) {
            return redirect()->route('public.subscribe.form')->with('error', 'Aucune souscription en attente.');
        }

        $hotel         = Hotel::findOrFail($checkout['hotel_id']);
        $editorSetting = HotelSetting::saasEditor();

        return view('public.subscribe_sandbox', compact('checkout', 'hotel', 'editorSetting'));
    }

    /**
     * Finalise l'activation après paiement validé (Sandbox ou Callback passerelle).
     */
    public function completePayment(Request $request, FneService $fneService)
    {
        $checkout = session('saas_pending_checkout');
        if (!$checkout) {
            return redirect()->route('public.subscribe.form')->with('error', 'Session de souscription expirée.');
        }

        $paymentMethod = $request->input('payment_method', $checkout['payment_method'] ?? 'wave');
        $txReference   = trim((string) $request->input('transaction_reference', $checkout['tx_ref']));
        $hotel         = Hotel::findOrFail($checkout['hotel_id']);
        $editorSetting = HotelSetting::saasEditor();
        $months        = (int) $checkout['months_count'];

        // Vérification côté serveur CinetPay si mode LIVE activé
        if (($editorSetting->payment_gateway_enabled ?? false)
            && ($editorSetting->payment_gateway_mode ?? 'sandbox') === 'live'
            && !empty($editorSetting->cinetpay_api_key)
            && !empty($editorSetting->cinetpay_site_id)
        ) {
            $checkUrl = 'https://https://cinetpay.com';
            $verify   = Http::timeout(15)->post($checkUrl, [
                'apikey'         => $editorSetting->cinetpay_api_key,
                'site_id'        => $editorSetting->cinetpay_site_id,
                'transaction_id' => $checkout['tx_ref'],
            ]);

            if ($verify->json('data.status') !== 'ACCEPTED') {
                return redirect()->route('public.subscribe.form')
                    ->with('error', 'Le paiement n a pas été confirmé par la banque ou l opérateur Mobile Money.');
            }
        }

        $baseDate = ($hotel->expires_at && $hotel->expires_at->isFuture()) ? $hotel->expires_at->copy() : now();
        $newEnd   = $baseDate->copy()->addMonths($months);

        $hotel->update([
            'status'          => 'active',
            'deployment_mode' => $checkout['mode'],
            'expires_at'      => $newEnd,
        ]);
        $hotel->generateLicenseKey();

        $receiptNumber = 'SUB-' . now()->format('Ymd') . '-' . str_pad((string) (HotelPayment::max('id') + 1), 4, '0', STR_PAD_LEFT);

        $payment = HotelPayment::create([
            'hotel_id'       => $hotel->id,
            'receipt_number' => $receiptNumber,
            'months_count'   => $months,
            'amount'         => $checkout['amount_xof'],
            'payment_method' => $paymentMethod,
            'currency_code'  => $checkout['currency_code'],
            'exchange_rate'  => $checkout['exchange_rate'],
            'foreign_amount' => $checkout['foreign_amount'],
            'reference'      => $txReference ?: $checkout['tx_ref'],
            'period_start'   => $baseDate->toDateString(),
            'period_end'     => $newEnd->toDateString(),
            'notes'          => 'Souscription en ligne (' . strtoupper($paymentMethod) . ')',
        ]);

        // Certification FNE DGI (si activée sur votre société éditrice)
        if ($editorSetting && $editorSetting->fne_enabled) {
            try {
                $billing = Billing::withoutGlobalScope('hotel')->create([
                    'hotel_id'       => null,
                    'receipt_number' => $receiptNumber,
                    'service_type'   => 'saas_subscription',
                    'amount_paid'    => $checkout['amount_xof'],
                    'payment_method' => $paymentMethod,
                    'currency_code'  => $checkout['currency_code'],
                    'exchange_rate'  => $checkout['exchange_rate'],
                    'foreign_amount' => $checkout['foreign_amount'],
                    'status'         => 'completed',
                ]);

                $desc    = "Souscription Hotel Manager ({$months} mois) - {$hotel->name}";
                $invoice = $fneService->issueInvoiceFromBilling($billing, $hotel->name, null, $hotel->phone, $hotel->email, $desc);
                $invoice->update(['hotel_id' => null]);

                $payment->update([
                    'invoice_id'    => $invoice->id,
                    'fne_status'    => $invoice->fne_status,
                    'fne_reference' => $invoice->fne_reference,
                    'fne_qr_data'   => $invoice->fne_qr_data,
                ]);
            } catch (\Throwable $e) {
                $payment->update(['fne_status' => 'failed']);
            }
        }

        $downloadUrl = URL::temporarySignedRoute(
            'license.download.package',
            now()->addDays(7),
            ['hotel' => $hotel->id]
        );

        if (!empty($hotel->email)) {
            try {
                Mail::to($hotel->email)->send(new SaasPaymentReceiptMail($payment->fresh('hotel'), $editorSetting));
            } catch (\Throwable $e) {
                // Ignorer si SMTP non configuré
            }
        }

        session()->forget('saas_pending_checkout');

        return view('public.subscribe_success', [
            'hotel'        => $hotel->fresh(),
            'payment'      => $payment->fresh(),
            'downloadUrl'  => $downloadUrl,
            'tempPassword' => $checkout['temp_password'],
        ]);
    }
}