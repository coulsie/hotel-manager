<?php

namespace App\Services;

use App\Models\HotelSetting;
use App\Models\Invoice;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Auth;

class FneService
{
    protected HotelSetting $settings;

    public function __construct()
    {
        $this->settings = HotelSetting::current();
        
    }

    /**
     * Certifie une facture auprès de la plateforme FNE (DGI).
     */
    public function certifyInvoice(Invoice $invoice): Invoice
    {
        if (!$this->settings->fne_enabled) {
            $invoice->update(['fne_status' => 'skipped']);
            return $invoice;
        }

        if ($invoice->isCertified()) {
            return $invoice;
        }

        $payload = $this->buildPayload($invoice);

        try {
            $response = match ($this->settings->fne_mode) {
                'mock'                  => $this->sendMockRequest($invoice, $payload),
                'sandbox', 'production' => $this->sendApiRequest($payload),
                default                 => throw new Exception("Mode FNE invalide : {$this->settings->fne_mode}"),
            };

            $invoice->update([
                'fne_status'        => 'certified',
                'fne_reference'     => $response['reference'],
                'fne_token'         => $response['token'] ?? null,
                'fne_qr_data'       => $response['qr_code_url'],
                'fne_point_of_sale' => $this->settings->fne_point_of_sale,
                'fne_certified_at'  => now(),
                'fne_raw_response'  => $response,
                'fne_error_message' => null,
            ]);
        } catch (Exception $e) {
            Log::error("Échec certification FNE [Facture #{$invoice->invoice_number}] : " . $e->getMessage(), [
                'mode'    => $this->settings->fne_mode,
                'payload' => $payload,
            ]);

            $invoice->update([
                'fne_status'        => 'failed',
                'fne_error_message' => $e->getMessage(),
            ]);

            throw $e;
        }

        return $invoice->fresh();
    }

    /**
     * Crée et certifie une facture d'avoir (annulation) à partir d'une facture certifiée.
     */
    public function createCreditNote(Invoice $originalInvoice, ?string $reason = null): Invoice
    {
        if (!$originalInvoice->isCertified()) {
            throw new Exception("Impossible de créer un avoir : la facture d'origine n'est pas certifiée FNE.");
        }

        if ($originalInvoice->is_credit_note) {
            throw new Exception("Impossible de créer un avoir sur une facture qui est déjà un avoir.");
        }

        $existingCreditNote = Invoice::where('parent_invoice_id', $originalInvoice->id)
            ->where('is_credit_note', true)
            ->where('fne_status', 'certified')
            ->first();

        if ($existingCreditNote) {
            throw new Exception("Cette facture a déjà été annulée par l'avoir {$existingCreditNote->fne_reference}.");
        }

        $creditNote = $originalInvoice->replicate([
            'invoice_number',
            'fne_status',
            'fne_reference',
            'fne_token',
            'fne_qr_data',
            'fne_qr_image_path',
            'fne_certified_at',
            'fne_raw_response',
            'fne_error_message',
        ]);

        $creditNote->invoice_number    = 'AV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        $creditNote->user_id           = auth::id();
        $creditNote->cashier_name      = auth::user()?->name ?? 'Réception';
        $creditNote->is_credit_note    = true;
        $creditNote->parent_invoice_id = $originalInvoice->id;
        $creditNote->fne_status        = 'pending';
        $creditNote->save();

        foreach ($originalInvoice->items as $item) {
            $newItem = $item->replicate();
            $newItem->invoice_id = $creditNote->id;
            if ($reason) {
                $newItem->description = "[AVOIR : {$reason}] " . $item->description;
            }
            $newItem->save();
        }

        return $this->certifyInvoice($creditNote);
    }

    /**
     * Construit le JSON attendu par l'API FNE (DGI).
     */
    protected function buildPayload(Invoice $invoice): array
    {
        $invoice->loadMissing('items');

        return [
            'invoiceType'            => $invoice->is_credit_note ? 'credit_note' : 'sale',
            'paymentMethod'          => $invoice->payment_method,
            'template'               => $invoice->invoice_type,
            'clientNcc'              => $invoice->client_ncc,
            'clientCompanyName'      => $invoice->client_name,
            'clientPhone'            => $invoice->client_phone,
            'clientEmail'            => $invoice->client_email,
            'pointOfSale'            => $this->settings->fne_point_of_sale,
            'establishment'          => $this->settings->hotel_name,
            'operator'               => $invoice->cashier_name ?? 'Réception',
            'commercialMessage'      => 'Merci de votre séjour au ' . $this->settings->hotel_name,
            'parentInvoiceReference' => $invoice->parentInvoice?->fne_reference,
            'items'                  => $invoice->items->map(function ($item) {
                return [
                    'reference'   => $item->code ?? 'ITEM-' . $item->id,
                    'description' => $item->description,
                    'quantity'    => (float) $item->quantity,
                    'amount'      => (float) $item->unit_price_ht,
                    'discount'    => (float) ($item->discount ?? 0),
                    'taxes'       => $item->tax_codes ?? ['TVA'],
                ];
            })->toArray(),
        ];
    }

    /**
     * Mode MOCK : Simule une réponse officielle de la DGI.
     */
    protected function sendMockRequest(Invoice $invoice, array $payload): array
    {
        if ($invoice->invoice_type === 'B2B' && empty($invoice->client_ncc)) {
            throw new Exception('Validation FNE (Mock) : Le NCC du client est obligatoire pour une facture B2B.');
        }

        $mockRef = 'FNE-MOCK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8));
        $mockToken = (string) Str::uuid();

        return [
            'status'       => 'success',
            'mode'         => 'mock',
            'reference'    => $mockRef,
            'token'        => $mockToken,
            'qr_code_url'  => "https://dgi.gouv.ci{$mockToken}",
            'ncc'          => $this->settings->ncc ?? '0000000A',
            'certified_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Modes SANDBOX & PRODUCTION : Appel HTTP réel vers l'API FNE de la DGI.
     */
    protected function sendApiRequest(array $payload): array
    {
        if (empty($this->settings->fne_api_url) || empty($this->settings->fne_api_key)) {
            throw new Exception("Configuration FNE incomplète : URL de l'API ou clé API manquante.");
        }

        $endpoint = rtrim($this->settings->fne_api_url, '/') . '/ws/external/invoices/sign';

        $response = Http::withToken($this->settings->fne_api_key)
            ->acceptJson()
            ->contentType('application/json')
            ->timeout(15)
            ->post($endpoint, $payload);

        if ($response->failed()) {
            $errorDetail = $response->json('message') ?? $response->body();
            throw new Exception("Erreur API DGI ({$response->status()}) : {$errorDetail}");
        }

        $data = $response->json();

        return [
            'status'      => 'success',
            'mode'        => $this->settings->fne_mode,
            'reference'   => $data['reference'] ?? $data['fneReference'] ?? null,
            'token'       => $data['token'] ?? null,
            'qr_code_url' => !empty($data['token'])
                ? "https://dgi.gouv.ci{$data['token']}"
                : ($data['qrCode'] ?? null),
            'raw'         => $data,
        ];
    }

    /**
     * Teste la validité des identifiants et de l'URL de l'API FNE.
     */
    public function testConnection(): array
    {
        if ($this->settings->fne_mode === 'mock') {
            return [
                'success' => true,
                'message' => 'Mode Simulation (Mock) actif : opérationnel localement sans appel réseau DGI.',
            ];
        }

        if (empty($this->settings->fne_api_url) || empty($this->settings->fne_api_key)) {
            return [
                'success' => false,
                'message' => "Veuillez renseigner et enregistrer l'URL de l'API ainsi que la Clé API avant de tester.",
            ];
        }

        try {
            $baseUrl = rtrim($this->settings->fne_api_url, '/');

            $response = Http::withToken($this->settings->fne_api_key)
                ->acceptJson()
                ->timeout(10)
                ->get($baseUrl . '/ws/external/status');

            if ($response->successful() || $response->status() === 404) {
                return [
                    'success' => true,
                    'message' => "Serveur DGI joignable ({$baseUrl}) et authentification acceptée ({$this->settings->fne_mode}).",
                ];
            }

            if ($response->status() === 401 || $response->status() === 403) {
                return [
                    'success' => false,
                    'message' => 'Clé API invalide ou non autorisée (Erreur ' . $response->status() . ').',
                ];
            }

            return [
                'success' => false,
                'message' => 'Réponse inattendue de la DGI (Code HTTP ' . $response->status() . ').',
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Impossible de joindre le serveur DGI : ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Génère et certifie à la demande une facture normalisée FNE depuis un reçu du Grand Livre (Billing).
     */
    public function issueInvoiceFromBilling(
        \App\Models\Billing $billing,
        string $clientName = 'Client Comptoir',
        ?string $clientNcc = null,
        ?string $clientPhone = null,
        ?string $clientEmail = null,
        ?string $customDescription = null
    ): Invoice {
        // Si une facture existe déjà pour ce reçu, on la retourne directement
        if ($billing->invoice_id && $billing->invoice) {
            return $this->certifyInvoice($billing->invoice);
        }

      
        $this->settings = HotelSetting::current();
        $vatRate        = (float) ($this->settings->vat_rate ?? 18);

        $vatDivider = 1 + ($vatRate / 100);
        $taxCodes   = $vatRate > 0 ? ['TVA'] : ['EXO'];

        $totalTtc   = (float) $billing->amount_paid;
        $subtotalHt = round($totalTtc / $vatDivider, 2);
        $taxAmount  = round($totalTtc - $subtotalHt, 2);

        $description = $customDescription ?? match ($billing->service_type) {
            'restaurant'          => "Restauration & Bar (Reçu {$billing->receipt_number})",
            'pressing'            => "Prestation Pressing & Blanchisserie (Reçu {$billing->receipt_number})",
            'car_wash'            => "Prestation Lavage Auto (Reçu {$billing->receipt_number})",
            'seminaire'           => "Location Salle Séminaire / Réunion (Reçu {$billing->receipt_number})",
            'coworking'           => "Espace Coworking (Reçu {$billing->receipt_number})",
            'show_ticket'         => "Billetterie Spectacle / Événement (Reçu {$billing->receipt_number})",
            'room_booking'        => "Hébergement Hôtel - Ch. " . ($billing->room?->number ?? '') . " (Reçu {$billing->receipt_number})",
            default               => "Prestation Hôtelière - {$billing->service_type} (Reçu {$billing->receipt_number})",
        };

        $invoice = \Illuminate\Support\Facades\DB::transaction(function () use (
            $billing,
            $clientName,
            $clientNcc,
            $clientPhone,
            $clientEmail,
            $subtotalHt,
            $taxAmount,
            $totalTtc,
            $description,
            $taxCodes
        ) {
            $invoice = Invoice::create([
                'invoice_number' => 'FAC-' . now()->format('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
                'user_id'        => Auth::id(),
                'cashier_name'   => Auth::user()?->name ?? 'Caisse',
                'client_name'    => $clientName ?: 'Client Comptoir',
                'client_ncc'     => $clientNcc,
                'client_phone'   => $clientPhone,
                'client_email'   => $clientEmail,
                'invoice_type'   => !empty($clientNcc) ? 'B2B' : 'B2C',
                'subtotal_ht'    => $subtotalHt,
                'tax_amount'     => $taxAmount,
                'tourist_tax'    => 0,
                'total_ttc'      => $totalTtc,
                'payment_method' => $billing->payment_method ?? 'cash',
                'fne_status'     => 'pending',
            ]);

            $invoice->items()->create([
                'code'          => strtoupper($billing->service_type ?? 'SRV'),
                'description'   => $description,
                'quantity'      => 1,
                'unit_price_ht' => $subtotalHt,
                'discount'      => 0,
                'tax_codes'     => $taxCodes,
                'total_ht'      => $subtotalHt,
            ]);

            $billing->update(['invoice_id' => $invoice->id]);

            return $invoice;
        });

        return $this->certifyInvoice($invoice);
    }

 

}
