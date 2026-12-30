<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\HotelSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\HotelPayment;



class SuperAdminController extends Controller
{
    private function ensureSuperAdmin(): void
    {
        abort_if(!Auth::check() || !is_null(Auth::user()->hotel_id), 403, 'Accès réservé au Super-Administrateur.');
    }

         public function index(Request $request)
    {
        $this->ensureSuperAdmin();

        $search        = trim((string) $request->input('q', ''));
        $status        = $request->input('status', 'all');
        $mode          = $request->input('mode', 'all');
        $selectedMonth = max(1, min(12, (int) $request->input('f_month', now()->month)));
        $selectedYear  = max(2024, min(2099, (int) $request->input('f_year', now()->year)));

        $hotels = Hotel::withCount(['users', 'payments'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('status', 'active'))
            ->when($status === 'suspended', fn ($q) => $q->where('status', 'suspended'))
            ->when($status === 'expiring', function ($q) {
                $q->where('plan_type', '!=', 'lifetime')
                  ->where('status', 'active')
                  ->whereNotNull('expires_at')
                  ->whereDate('expires_at', '<=', now()->addDays(7));
            })
            ->when(in_array($mode, ['cloud', 'local'], true), fn ($q) => $q->where('deployment_mode', $mode))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $stats = [
            'total_hotels'         => Hotel::count(),
            'cloud_active'         => Hotel::where('deployment_mode', 'cloud')->where('status', 'active')->count(),
            'local_licenses'       => Hotel::where('deployment_mode', 'local')->count(),
            'monthly_mrr'          => (int) Hotel::where('deployment_mode', 'cloud')->where('status', 'active')->sum('monthly_fee'),
            'collected_this_month' => (int) HotelPayment::whereMonth('created_at', $selectedMonth)->whereYear('created_at', $selectedYear)->sum('amount'),
            'collected_this_year'  => (int) HotelPayment::whereYear('created_at', $selectedYear)->sum('amount'),
            'expiring_soon_count'  => Hotel::where('plan_type', '!=', 'lifetime')
                ->where('status', 'active')
                ->whereNotNull('expires_at')
                ->whereDate('expires_at', '<=', now()->addDays(7))
                ->count(),
        ];

        // Configuration fiscale & sociale propre à l'année sélectionnée
        $fiscalConfig = \App\Models\SaasFiscalConfig::forYear($selectedYear);

        // Encaissements du mois et de l'année sélectionnés
        $yearPayments  = HotelPayment::whereYear('created_at', $selectedYear)->get();
        $monthPayments = $yearPayments->filter(fn ($p) => (int) $p->created_at->month === $selectedMonth);

        // Ventilation par devise (Mois & Année)
        $currencies = ['XOF', 'EUR', 'USD', 'GBP'];
        $currencyBreakdown = [];
        foreach ($currencies as $code) {
            $mItems = $monthPayments->filter(fn ($p) => strtoupper((string) ($p->currency_code ?: 'XOF')) === $code);
            $yItems = $yearPayments->filter(fn ($p) => strtoupper((string) ($p->currency_code ?: 'XOF')) === $code);

            $currencyBreakdown[$code] = [
                'month_count'   => $mItems->count(),
                'month_foreign' => $code === 'XOF' ? (float) $mItems->sum('amount') : (float) $mItems->sum('foreign_amount'),
                'month_xof'     => (float) $mItems->sum('amount'),
                'year_count'    => $yItems->count(),
                'year_foreign'  => $code === 'XOF' ? (float) $yItems->sum('amount') : (float) $yItems->sum('foreign_amount'),
                'year_xof'      => (float) $yItems->sum('amount'),
            ];
        }

        // Calculs Fiscaux & Sociaux (Mois sélectionné vs Année complète)
        $computeFiscalPeriod = function ($paymentsCollection, int $monthsMultiplier) use ($fiscalConfig) {
            $ttcTotal   = (float) $paymentsCollection->sum('amount');
            $fneTtc     = (float) $paymentsCollection->where('fne_status', 'certified')->sum('amount');
            $nonFneTtc  = max(0, $ttcTotal - $fneTtc);

            $vatEnabled = (bool) $fiscalConfig->vat_applicable && (float) $fiscalConfig->vat_rate > 0;
            $vatRate    = $vatEnabled ? (float) $fiscalConfig->vat_rate : 0.0;
            $divider    = 1 + ($vatRate / 100);

            $htTotal    = $vatEnabled ? round($ttcTotal / $divider, 0) : $ttcTotal;
            $vatAmount  = $ttcTotal - $htTotal;
            $fneVat     = $vatEnabled ? round($fneTtc - ($fneTtc / $divider), 0) : 0;

            $caTaxRate  = (float) $fiscalConfig->ca_tax_rate;
            $caTaxAmt   = round($ttcTotal * ($caTaxRate / 100), 0);

            $payroll    = (float) $fiscalConfig->monthly_payroll * $monthsMultiplier;
            $cnpsAmt    = round($payroll * ((float) $fiscalConfig->cnps_rate / 100), 0);
            $fdfpAmt    = round($payroll * ((float) $fiscalConfig->fdfp_rate / 100), 0);

            $totalProvisions = $vatAmount + $caTaxAmt + $cnpsAmt + $fdfpAmt;
            $netAfterTaxes   = $ttcTotal - $totalProvisions;

            return [
                'ttc'              => $ttcTotal,
                'ht'               => $htTotal,
                'fne_ttc'          => $fneTtc,
                'non_fne_ttc'      => $nonFneTtc,
                'vat_amount'       => $vatAmount,
                'fne_vat'          => $fneVat,
                'ca_tax_amount'    => $caTaxAmt,
                'payroll'          => $payroll,
                'cnps_amount'      => $cnpsAmt,
                'fdfp_amount'      => $fdfpAmt,
                'total_provisions' => $totalProvisions,
                'net_after_taxes'  => $netAfterTaxes,
            ];
        };

        $fiscalSummary = [
            'month' => $computeFiscalPeriod($monthPayments, 1),
            'year'  => $computeFiscalPeriod($yearPayments, 12),
        ];

        $recentPayments = HotelPayment::with('hotel:id,name,city')
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        $editorSetting      = HotelSetting::saasEditor();
        $currentFingerprint = Hotel::currentMachineFingerprint();

        return view('superadmin.hotels', compact(
            'hotels',
            'stats',
            'recentPayments',
            'editorSetting',
            'currentFingerprint',
            'search',
            'status',
            'mode',
            'selectedMonth',
            'selectedYear',
            'fiscalConfig',
            'currencyBreakdown',
            'fiscalSummary'
        ));
    }

    public function saveFiscalConfig(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'fiscal_year'     => ['required', 'integer', 'min:2024', 'max:2099'],
            'tax_regime'      => ['required', 'string', 'in:TEE,RME,RSI,RNI'],
            'regime_label'    => ['required', 'string', 'max:100'],
            'vat_rate'        => ['required', 'numeric', 'min:0', 'max:100'],
            'ca_tax_label'    => ['required', 'string', 'max:100'],
            'ca_tax_rate'     => ['required', 'numeric', 'min:0', 'max:100'],
            'monthly_payroll' => ['required', 'numeric', 'min:0'],
            'cnps_rate'       => ['required', 'numeric', 'min:0', 'max:100'],
            'fdfp_rate'       => ['required', 'numeric', 'min:0', 'max:100'],
            'notes'           => ['nullable', 'string', 'max:1000'],
        ]);

        $vatApplicable = $request->boolean('vat_applicable') && (float) $data['vat_rate'] > 0;

        \App\Models\SaasFiscalConfig::updateOrCreate(
            ['fiscal_year' => (int) $data['fiscal_year']],
            [
                'tax_regime'      => $data['tax_regime'],
                'regime_label'    => $data['regime_label'],
                'vat_applicable'  => $vatApplicable,
                'vat_rate'        => $vatApplicable ? (float) $data['vat_rate'] : 0,
                'ca_tax_label'    => $data['ca_tax_label'],
                'ca_tax_rate'     => (float) $data['ca_tax_rate'],
                'monthly_payroll' => (int) round((float) $data['monthly_payroll']),
                'cnps_rate'       => (float) $data['cnps_rate'],
                'fdfp_rate'       => (float) $data['fdfp_rate'],
                'notes'           => $data['notes'] ?? null,
            ]
        );

        return back()->with('success', "Régime fiscal et paramètres sociaux enregistrés pour l'exercice {$data['fiscal_year']} ({$data['regime_label']}).");
    }

    public function exportFiscalCsv(Request $request)
    {
        $this->ensureSuperAdmin();

        $selectedMonth = max(1, min(12, (int) $request->input('f_month', now()->month)));
        $selectedYear  = max(2024, min(2099, (int) $request->input('f_year', now()->year)));
        $fiscalConfig  = \App\Models\SaasFiscalConfig::forYear($selectedYear);

        $payments = HotelPayment::with('hotel:id,name')
            ->whereYear('created_at', $selectedYear)
            ->orderBy('created_at')
            ->get();

        $filename = "bilan_fiscal_devises_saas_{$selectedYear}_M" . str_pad((string) $selectedMonth, 2, '0', STR_PAD_LEFT) . '.csv';

        return response()->streamDownload(function () use ($payments, $fiscalConfig, $selectedMonth, $selectedYear) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($out, ["BILAN FISCAL, SOCIAL & MULTI-DEVISES SAAS - EXERCICE {$selectedYear} (MOIS {$selectedMonth})"], ';');
            fputcsv($out, [
                "Regime Fiscal : {$fiscalConfig->regime_label} ({$fiscalConfig->tax_regime})",
                "TVA : {$fiscalConfig->vat_rate}%",
                "{$fiscalConfig->ca_tax_label} : {$fiscalConfig->ca_tax_rate}%",
                "CNPS : {$fiscalConfig->cnps_rate}%",
                "FDFP : {$fiscalConfig->fdfp_rate}%"
            ], ';');
            fputcsv($out, [], ';');
            fputcsv($out, [
                'Date',
                'Recu N',
                'Etablissement',
                'Devise',
                'Montant Devise',
                'Taux Change',
                'Montant TTC (F CFA)',
                'Montant HT (F CFA)',
                'TVA Collectee (F CFA)',
                'Statut FNE',
                'Reference FNE DGI'
            ], ';');

            $vatEnabled = (bool) $fiscalConfig->vat_applicable && (float) $fiscalConfig->vat_rate > 0;
            $divider    = $vatEnabled ? (1 + ((float) $fiscalConfig->vat_rate / 100)) : 1;

            foreach ($payments as $p) {
                $ttc = (float) $p->amount;
                $ht  = $vatEnabled ? round($ttc / $divider, 0) : $ttc;
                $vat = $ttc - $ht;
                $cur = strtoupper((string) ($p->currency_code ?: 'XOF'));

                fputcsv($out, [
                    $p->created_at?->format('d/m/Y H:i'),
                    $p->receipt_number,
                    $p->hotel?->name ?? 'N/A',
                    $cur,
                    $cur === 'XOF' ? $ttc : (float) $p->foreign_amount,
                    (float) ($p->exchange_rate ?? 1),
                    $ttc,
                    $ht,
                    $vat,
                    $p->fne_status ?? 'non_certifie',
                    $p->fne_reference ?? '',
                ], ';');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }


        public function renewMonth(Request $request, Hotel $hotel, \App\Services\FneService $fneService)
    {
        $this->ensureSuperAdmin();

        $editorSetting = HotelSetting::saasEditor();
        $months        = max(1, (int) $request->input('months_count', 1));
        $currencyCode  = strtoupper((string) $request->input('currency_code', 'XOF'));
        $paymentMethod = $request->input('payment_method', 'wave');
        $reference     = $request->input('reference');

        $rates = [
            'XOF' => 1.0,
            'EUR' => (float) ($editorSetting->eur_rate ?? 655.957),
            'USD' => (float) ($editorSetting->usd_rate ?? 610.0),
            'GBP' => (float) ($editorSetting->gbp_rate ?? 770.0),
        ];

        $exchangeRate  = $rates[$currencyCode] ?? 1.0;
        $foreignAmount = $currencyCode !== 'XOF'
            ? (float) $request->input('foreign_amount', 0)
            : null;

        if ($currencyCode !== 'XOF' && $foreignAmount > 0) {
            $amount = (int) round($foreignAmount * $exchangeRate);
        } else {
            $currencyCode  = 'XOF';
            $exchangeRate  = 1.0;
            $foreignAmount = null;
            $amount        = (int) $request->input('amount', $hotel->monthly_fee * $months);
        }

        $baseDate = ($hotel->expires_at && $hotel->expires_at->isFuture()) ? $hotel->expires_at->copy() : now();
        $newEnd   = $baseDate->copy()->addMonths($months);

        $hotel->update([
            'status'     => 'active',
            'expires_at' => $newEnd,
        ]);
        $hotel->generateLicenseKey();

        $receiptNumber = 'SUB-' . now()->format('Ymd') . '-' . str_pad((string) (HotelPayment::max('id') + 1), 4, '0', STR_PAD_LEFT);

        $payment = HotelPayment::create([
            'hotel_id'       => $hotel->id,
            'receipt_number' => $receiptNumber,
            'months_count'   => $months,
            'amount'         => $amount,
            'payment_method' => $paymentMethod,
            'currency_code'  => $currencyCode,
            'exchange_rate'  => $exchangeRate,
            'foreign_amount' => $foreignAmount,
            'reference'      => $reference,
            'period_start'   => $baseDate->toDateString(),
            'period_end'     => $newEnd->toDateString(),
            'notes'          => $request->input('notes'),
        ]);

        // Certification FNE DGI (si activée dans /settings de votre société)
        $fneNotice = '';

        if ($editorSetting && $editorSetting->fne_enabled) {
            try {
                $clientSetting = HotelSetting::withoutGlobalScope('hotel')->where('hotel_id', $hotel->id)->first();

                $billing = \App\Models\Billing::withoutGlobalScope('hotel')->create([
                    'hotel_id'       => null,
                    'receipt_number' => $receiptNumber,
                    'service_type'   => 'saas_subscription',
                    'amount_paid'    => $amount,
                    'payment_method' => $paymentMethod,
                    'currency_code'  => $currencyCode,
                    'exchange_rate'  => $exchangeRate,
                    'foreign_amount' => $foreignAmount,
                    'status'         => 'completed',
                ]);

                $desc = "Abonnement Logiciel Hotel Manager ({$months} mois : " . $baseDate->format('d/m/Y') . ' au ' . $newEnd->format('d/m/Y') . ')';
                if ($currencyCode !== 'XOF' && $foreignAmount) {
                    $desc .= " — Règlement : " . number_format($foreignAmount, 2, ',', ' ') . " {$currencyCode}";
                }

                $invoice = $fneService->issueInvoiceFromBilling(
                    $billing,
                    $hotel->name,
                    $clientSetting?->ncc,
                    $hotel->phone,
                    $hotel->email,
                    $desc
                );

                $invoice->update(['hotel_id' => null]);
                $billing->update(['hotel_id' => null]);

                $payment->update([
                    'invoice_id'    => $invoice->id,
                    'fne_status'    => $invoice->fne_status,
                    'fne_reference' => $invoice->fne_reference,
                    'fne_qr_data'   => $invoice->fne_qr_data,
                ]);

                if ($invoice->fne_status === 'certified') {
                    $fneNotice = " • Facture FNE certifiée ({$invoice->fne_reference}).";
                }
            } catch (\Throwable $e) {
                $payment->update(['fne_status' => 'failed']);
                $fneNotice = ' • Alerte FNE : ' . $e->getMessage();
            }
        }

        // Envoi automatique de l'e-mail de confirmation (Reçu + référence FNE DGI)
        $mailNotice     = '';
        $recipientEmail = $hotel->email
            ?: User::where('hotel_id', $hotel->id)->orderBy('id')->value('email');

        if (!empty($recipientEmail)) {
            try {
                \Illuminate\Support\Facades\Mail::to($recipientEmail)
                    ->send(new \App\Mail\SaasPaymentReceiptMail($payment->fresh('hotel'), $editorSetting));
                $mailNotice = " • E-mail envoyé à {$recipientEmail}.";
            } catch (\Throwable $e) {
                $mailNotice = ' • E-mail non envoyé (vérifier config SMTP dans .env).';
            }
        }

        $amountLabel = $currencyCode !== 'XOF' && $foreignAmount
            ? number_format($foreignAmount, 2, ',', ' ') . " {$currencyCode} (" . number_format($amount, 0, ',', ' ') . " F CFA)"
            : number_format($amount, 0, ',', ' ') . " F CFA";

        return back()->with('success', "Paiement enregistré ({$receiptNumber} : {$amountLabel}) — Abonnement de « {$hotel->name} » prolongé jusqu'au " . $newEnd->format('d/m/Y') . ".{$fneNotice}{$mailNotice}");
    }



       public function store(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'name'                => 'required|string|max:191',
            'city'                => 'required|string|max:100',
            'phone'               => 'nullable|string|max:50',
            'email'               => 'nullable|email|max:191',
            'deployment_mode'     => 'required|in:cloud,local',
            'plan_type'           => 'required|in:monthly,annual,lifetime',
            'monthly_fee'         => 'required|integer|min:0',
            'max_rooms'           => 'required|integer|min:1',
            'expires_at'          => 'nullable|date',
            'machine_fingerprint' => 'nullable|string|max:64',
            'admin_name'          => 'required|string|max:191',
            'admin_email'         => 'required|email|unique:users,email',
            'admin_matricule'     => 'required|string|min:4|max:50|unique:users,matricule',
        ]);

        $hotel = Hotel::create([
            'name'                => $data['name'],
            'city'                => $data['city'],
            'phone'               => $data['phone'] ?? null,
            'email'               => $data['email'] ?? null,
            'deployment_mode'     => $data['deployment_mode'],
            'plan_type'           => $data['plan_type'],
            'monthly_fee'         => $data['monthly_fee'],
            'max_rooms'           => $data['max_rooms'],
            'status'              => 'active',
            'expires_at'          => $data['plan_type'] === 'lifetime' ? null : ($data['expires_at'] ?? now()->addMonth()),
            'machine_fingerprint' => strtoupper(trim((string) ($data['machine_fingerprint'] ?? ''))),
        ]);

        $hotel->generateLicenseKey();

        // Pré-créer la fiche HotelSetting propre à ce nouvel établissement (colonnes address & phones)
        HotelSetting::withoutGlobalScope('hotel')->firstOrCreate(
            ['hotel_id' => $hotel->id],
            [
                'hotel_name'               => $hotel->name,
                'address'                  => $hotel->city,
                'email'                    => $hotel->email,
                'phones'                   => !empty($hotel->phone) ? [$hotel->phone, '', ''] : ['', '', ''],
                'bank_accounts'            => [['bank' => '', 'iban' => '']],
                'vat_rate'                 => 18.00,
                'tourist_tax_per_night'    => 0,
                'ticket_retention_days'    => 2,
                'fne_enabled'              => false,
                'fne_mode'                 => 'mock',
                'fne_api_url'              => 'http://54.247.95.218',
                'fne_point_of_sale'        => 'CAISSE-01',
                'payment_gateway_enabled'  => false,
                'payment_gateway_provider' => 'cinetpay',
                'payment_gateway_mode'     => 'sandbox',
            ]
        );

        // Créer automatiquement le compte Administrateur de cet hôtel
        $adminUser = User::create([
            'hotel_id'             => $hotel->id,
            'matricule'            => strtoupper(trim($data['admin_matricule'])),
            'name'                 => $data['admin_name'],
            'email'                => strtolower(trim($data['admin_email'])),
            'password'             => Hash::make(strtoupper(trim($data['admin_matricule']))),
            'must_change_password' => true,
        ]);
        $adminUser->assignRole('admin');

        return back()->with('success', "Hôtel « {$hotel->name} » créé avec sa clé de licence et son compte Admin ({$adminUser->email}).");
    }


    public function toggleStatus(Hotel $hotel)
    {
        $this->ensureSuperAdmin();

        $hotel->update([
            'status' => $hotel->status === 'active' ? 'suspended' : 'active',
        ]);

        return back()->with('success', "Statut de « {$hotel->name} » mis à jour : " . strtoupper($hotel->status));
    }



        public function update(Request $request, Hotel $hotel)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'name'                => 'required|string|max:191',
            'city'                => 'required|string|max:100',
            'phone'               => 'nullable|string|max:40',
            'email'               => 'nullable|email|max:150',
            'deployment_mode'     => 'required|in:cloud,local',
            'plan_type'           => 'required|in:monthly,annual,lifetime',
            'monthly_fee'         => 'required|integer|min:0',
            'max_rooms'           => 'required|integer|min:1',
            'expires_at'          => 'nullable|date',
            'machine_fingerprint' => 'nullable|string|max:64',
        ]);

        $hotel->update([
            'name'                => $data['name'],
            'city'                => $data['city'],
            'phone'               => !empty($data['phone']) ? trim($data['phone']) : null,
            'email'               => !empty($data['email']) ? strtolower(trim($data['email'])) : null,
            'deployment_mode'     => $data['deployment_mode'],
            'plan_type'           => $data['plan_type'],
            'monthly_fee'         => $data['monthly_fee'],
            'max_rooms'           => $data['max_rooms'],
            'expires_at'          => $data['plan_type'] === 'lifetime' ? null : ($data['expires_at'] ?? $hotel->expires_at),
            'machine_fingerprint' => strtoupper(trim((string) ($data['machine_fingerprint'] ?? ''))),
        ]);

        $hotel->generateLicenseKey();

        HotelSetting::withoutGlobalScope('hotel')
            ->where('hotel_id', $hotel->id)
            ->update([
                'hotel_name' => $hotel->name,
                'email'      => $hotel->email,
            ]);

        return back()->with('success', "Paramètres et licence mis à jour pour « {$hotel->name} ».");
    }

    public function resetAdminPassword(Request $request, Hotel $hotel)
    {
        $this->ensureSuperAdmin();

        $adminUser = User::where('hotel_id', $hotel->id)
            ->whereHas('roles', fn ($q) => $q->where('name', 'admin'))
            ->first() ?? User::where('hotel_id', $hotel->id)->orderBy('id')->first();

        if (!$adminUser) {
            return back()->with('error', "Aucun compte administrateur trouvé pour « {$hotel->name} ».");
        }

        $newPassword = strtoupper(trim((string) $request->input('new_password', '')));
        if (strlen($newPassword) < 6) {
            $newPassword = strtoupper(str_pad((string) ($adminUser->matricule ?: 'ADM001'), 6, '0'));
        }

        $adminUser->update([
            'password'                 => Hash::make($newPassword),
            'must_change_password'     => true,
            'password_reset_requested' => false,
        ]);

        return back()->with('success', "Mot de passe réinitialisé pour {$adminUser->name} ({$adminUser->email}). Nouveau mot de passe temporaire : {$newPassword}");
    }


    /**
     * Fiche détaillée d'un établissement client (jauges, licence, agents, paiements).
     */
    public function show(Hotel $hotel)
    {
        $this->ensureSuperAdmin();

        $setting  = HotelSetting::withoutGlobalScope('hotel')->where('hotel_id', $hotel->id)->first();
        $users    = User::where('hotel_id', $hotel->id)->with('roles')->orderBy('id')->get();
        $payments = HotelPayment::where('hotel_id', $hotel->id)->orderByDesc('id')->paginate(20);

        $usage = [
            'rooms_count'        => \Illuminate\Support\Facades\DB::table('rooms')->where('hotel_id', $hotel->id)->count(),
            'reservations_count' => \Illuminate\Support\Facades\DB::table('reservations')->where('hotel_id', $hotel->id)->count(),
            'invoices_count'     => \Illuminate\Support\Facades\DB::table('billings')->where('hotel_id', $hotel->id)->count(),
            'total_paid_saas'    => (int) HotelPayment::where('hotel_id', $hotel->id)->sum('amount'),
        ];

        return view('superadmin.hotel_show', compact('hotel', 'setting', 'users', 'payments', 'usage'));
    }

    /**
     * Afficher le reçu officiel imprimable d'un règlement d'abonnement SaaS.
     */

        public function paymentReceipt(HotelPayment $payment)
    {
        $this->ensureSuperAdmin();
        $payment->load('hotel');
        $editorSetting = HotelSetting::saasEditor();

        return view('superadmin.payment_receipt', compact('payment', 'editorSetting'));
    }

   /**
 * Afficher la Facture Normalisée Électronique (FNE - DGI) officielle d'un abonnement SaaS.
 */
public function fneInvoice(HotelPayment $payment)
{
    $this->ensureSuperAdmin();
    $payment->load('hotel');
    $editorSetting = HotelSetting::saasEditor();
    $clientSetting = HotelSetting::withoutGlobalScope('hotel')->where('hotel_id', $payment->hotel_id)->first();
    $invoice       = $payment->invoice_id
        ? \App\Models\Invoice::withoutGlobalScopes()->with('items')->find($payment->invoice_id)
        : null;

    abort_if(!$invoice || $payment->fne_status !== 'certified', 404, 'Aucune facture normalisée FNE certifiée pour ce règlement.');

    return view('superadmin.fne_invoice', compact('payment', 'editorSetting', 'clientSetting', 'invoice'));
}



    /**
     * MODE ASSISTANCE : Se connecter temporairement dans l'espace d'un hôtel client en 1 clic.
     */
    public function impersonate(Request $request, Hotel $hotel)
    {
        $this->ensureSuperAdmin();

        $targetAdmin = User::where('hotel_id', $hotel->id)
            ->whereHas('roles', fn ($q) => $q->where('name', 'admin'))
            ->first() ?? User::where('hotel_id', $hotel->id)->orderBy('id')->first();

        if (!$targetAdmin) {
            return back()->with('error', "Impossible d'ouvrir l'assistance : aucun compte utilisateur n'existe pour « {$hotel->name} ».");
        }

        $request->session()->put('superadmin_impersonator_id', Auth::id());
        $request->session()->put('impersonated_hotel_name', $hotel->name);

        Auth::login($targetAdmin);

        return redirect()->route('dashboard')
            ->with('success', "Mode Assistance Support activé sur « {$hotel->name} ».");
    }

    /**
     * Quitter le Mode Assistance et revenir instantanément à la Tour de Contrôle Super-Admin.
     */
    public function leaveImpersonate(Request $request)
    {
        $superAdminId = $request->session()->pull('superadmin_impersonator_id');
        $request->session()->forget('impersonated_hotel_name');

        if ($superAdminId) {
            $superAdmin = User::whereNull('hotel_id')->find($superAdminId);
            if ($superAdmin) {
                Auth::login($superAdmin);
                return redirect()->route('superadmin.hotels.index')
                    ->with('success', 'Vous avez quitté le mode Assistance et retrouvé votre Tour de Contrôle Super-Admin.');
            }
        }

        return redirect()->route('login');
    }

    /**
     * Supprimer définitivement un établissement.
     */
    public function destroy(Hotel $hotel)
    {
        $this->ensureSuperAdmin();

        $hotelName = $hotel->name;

        \Illuminate\Support\Facades\DB::transaction(function () use ($hotel) {
            User::where('hotel_id', $hotel->id)->delete();
            HotelSetting::withoutGlobalScope('hotel')->where('hotel_id', $hotel->id)->delete();
            HotelPayment::where('hotel_id', $hotel->id)->delete();
            $hotel->delete();
        });

        return redirect()->route('superadmin.hotels.index')
            ->with('success', "L'établissement « {$hotelName} » et ses comptes d'accès ont été supprimés.");
    }



}
