<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\HotelSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    private function ensureSuperAdmin(): void
    {
        abort_if(!Auth::check() || !is_null(Auth::user()->hotel_id), 403, 'Accès réservé au Super-Administrateur.');
    }

       public function index()
    {
        $this->ensureSuperAdmin();

        $hotels = Hotel::with(['payments'])
            ->withCount('users')
            ->orderByDesc('id')
            ->get();

        $collectedThisMonth = \App\Models\HotelPayment::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        $stats = [
            'total_hotels'         => $hotels->count(),
            'cloud_active'         => $hotels->where('deployment_mode', 'cloud')->where('status', 'active')->count(),
            'local_licenses'       => $hotels->where('deployment_mode', 'local')->count(),
            'monthly_mrr'          => $hotels->where('deployment_mode', 'cloud')->where('status', 'active')->sum('monthly_fee'),
            'collected_this_month' => $collectedThisMonth,
        ];

        $currentFingerprint = Hotel::currentMachineFingerprint();

        return view('superadmin.hotels', compact('hotels', 'stats', 'currentFingerprint'));
    }

    public function renewMonth(Request $request, Hotel $hotel)
    {
        $this->ensureSuperAdmin();

        $months        = max(1, (int) $request->input('months_count', 1));
        $amount        = (int) $request->input('amount', $hotel->monthly_fee * $months);
        $paymentMethod = $request->input('payment_method', 'wave');
        $reference     = $request->input('reference');

        $baseDate = ($hotel->expires_at && $hotel->expires_at->isFuture()) ? $hotel->expires_at->copy() : now();
        $newEnd   = $baseDate->copy()->addMonths($months);

        $hotel->update([
            'status'     => 'active',
            'expires_at' => $newEnd,
        ]);
        $hotel->generateLicenseKey();

        $receiptNumber = 'SUB-' . now()->format('Ymd') . '-' . str_pad((string) (\App\Models\HotelPayment::max('id') + 1), 4, '0', STR_PAD_LEFT);

        \App\Models\HotelPayment::create([
            'hotel_id'       => $hotel->id,
            'receipt_number' => $receiptNumber,
            'months_count'   => $months,
            'amount'         => $amount,
            'payment_method' => $paymentMethod,
            'reference'      => $reference,
            'period_start'   => $baseDate->toDateString(),
            'period_end'     => $newEnd->toDateString(),
            'notes'          => $request->input('notes'),
        ]);

        return back()->with('success', "Paiement enregistré ({$receiptNumber} : " . number_format($amount, 0, ',', ' ') . " F CFA) — Abonnement de « {$hotel->name} » prolongé jusqu'au " . $newEnd->format('d/m/Y') . ".");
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
}
