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

        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status', 'all');
        $mode   = $request->input('mode', 'all');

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
            'collected_this_month' => (int) HotelPayment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount'),
            'collected_this_year'  => (int) HotelPayment::whereYear('created_at', now()->year)->sum('amount'),
            'expiring_soon_count'  => Hotel::where('plan_type', '!=', 'lifetime')
                ->where('status', 'active')
                ->whereNotNull('expires_at')
                ->whereDate('expires_at', '<=', now()->addDays(7))
                ->count(),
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
            'mode'
        ));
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
            ->update(['hotel_name' => $hotel->name]);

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
