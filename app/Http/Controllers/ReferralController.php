<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReferralController extends Controller
{
    /**
     * Tableau de bord des Apporteurs d'Affaires & Suivi des Commissions.
     */
    public function index(Request $request)
    {
        $hotelId        = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        $statusFilter   = $request->input('status', 'all');
        $referrerFilter = $request->input('referrer_id');
        $selectedMonth  = $request->input('month', now()->format('Y-m')); // Ex: 2026-12

        try {
            $monthStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        } catch (\Throwable $e) {
            $monthStart    = now()->startOfMonth();
            $selectedMonth = $monthStart->format('Y-m');
        }
        $monthEnd = $monthStart->copy()->endOfMonth();

        // 1. Annuaire des apporteurs + cumul global + cumul mensuel sélectionné (isolés par hôtel)
        $referrers = DB::table('referrers')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get()
            ->map(function ($ref) use ($monthStart, $monthEnd, $hotelId) {
                $ref->pending_sum = (float) DB::table('referral_commissions')
                    ->where('referrer_id', $ref->id)
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->where('status', 'pending')
                    ->sum('commission_amount');

                $ref->paid_sum = (float) DB::table('referral_commissions')
                    ->where('referrer_id', $ref->id)
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->where('status', 'paid')
                    ->sum('commission_amount');

                // Regroupement mensuel des commissions dues sur la période choisie
                $monthlyPendingQuery = DB::table('referral_commissions')
                    ->where('referrer_id', $ref->id)
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->where('status', 'pending')
                    ->whereBetween('created_at', [$monthStart, $monthEnd]);

                $ref->monthly_pending_count = (int) (clone $monthlyPendingQuery)->count();
                $ref->monthly_pending_base  = (float) (clone $monthlyPendingQuery)->sum('base_amount');
                $ref->monthly_pending_sum   = (float) (clone $monthlyPendingQuery)->sum('commission_amount');

                $ref->monthly_paid_sum = (float) DB::table('referral_commissions')
                    ->where('referrer_id', $ref->id)
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->where('status', 'paid')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('commission_amount');

                return $ref;
            });

        // 2. Historique détaillé des commissions (isolé par hôtel)
        $query = DB::table('referral_commissions')
            ->join('referrers', 'referral_commissions.referrer_id', '=', 'referrers.id')
            ->when($hotelId, fn ($q) => $q->where('referral_commissions.hotel_id', $hotelId))
            ->select(
                'referral_commissions.*',
                'referrers.name as referrer_name',
                'referrers.type as referrer_type',
                'referrers.phone as referrer_phone'
            );

        if ($statusFilter !== 'all') {
            $query->where('referral_commissions.status', $statusFilter);
        }

        if (!empty($referrerFilter)) {
            $query->where('referral_commissions.referrer_id', $referrerFilter);
        }

        $commissions = $query->orderByDesc('referral_commissions.created_at')->get();

        // 3. Réservations récentes (isolées par hôtel)
        $recentReservations = DB::table('reservations')
            ->join('customers', 'reservations.customer_id', '=', 'customers.id')
            ->join('rooms', 'reservations.room_id', '=', 'rooms.id')
            ->when($hotelId, fn ($q) => $q->where('reservations.hotel_id', $hotelId))
            ->where('reservations.status', '!=', 'cancelled')
            ->select(
                'reservations.id',
                'reservations.total_amount',
                'reservations.check_in_date',
                'customers.full_name as client_name',
                'rooms.number as room_number'
            )
            ->orderByDesc('reservations.id')
            ->limit(25)
            ->get();

        // 4. Indicateurs clés (isolés par hôtel)
        $stats = [
            'active_referrers' => $referrers->where('is_active', true)->count(),
            'total_pending'    => (float) DB::table('referral_commissions')
                ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->where('status', 'pending')
                ->sum('commission_amount'),
            'total_paid_month' => (float) DB::table('referral_commissions')
                ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->where('status', 'paid')
                ->whereBetween('paid_at', [$monthStart, $monthEnd])
                ->sum('commission_amount'),
            'business_volume'  => (float) DB::table('referral_commissions')
                ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->where('status', '!=', 'cancelled')
                ->sum('base_amount'),
        ];

        return view('referrals.index', compact(
            'referrers',
            'commissions',
            'recentReservations',
            'stats',
            'statusFilter',
            'referrerFilter',
            'selectedMonth',
            'monthStart'
        ));
    }

    /**
     * Ajouter un nouvel apporteur d'affaires (Agence, Guide, Chauffeur, Rabatteur).
     */
    public function storeReferrer(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id ?? 1;

        $validated = $request->validate([
            'name'                    => 'required|string|max:191',
            'type'                    => 'required|string|in:agence,ota,guide,chauffeur,rabatteur,partenaire',
            'phone'                   => 'nullable|string|max:50',
            'email'                   => 'nullable|email|max:191',
            'default_commission_rate' => 'required|numeric|min:0|max:100',
            'notes'                   => 'nullable|string|max:500',
        ]);

        DB::table('referrers')->insert([
            'hotel_id'                => $hotelId,
            'name'                    => $validated['name'],
            'type'                    => $validated['type'],
            'phone'                   => $validated['phone'] ?? null,
            'email'                   => $validated['email'] ?? null,
            'default_commission_rate' => $validated['default_commission_rate'],
            'is_active'               => true,
            'notes'                   => $validated['notes'] ?? null,
            'created_at'              => now(),
            'updated_at'              => now(),
        ]);

        return back()->with('success', "Apporteur d'affaires « {$validated['name']} » ajouté avec un taux par défaut de {$validated['default_commission_rate']} %.");
    }

    /**
     * Enregistrer une commission sur un dossier apporté (Chambre, Salle ou Manuel).
     */
    public function storeCommission(Request $request)
    {
        $validated = $request->validate([
            'referrer_id'     => 'required|exists:referrers,id',
            'source_type'     => 'required|in:reservation,manual',
            'reservation_id'  => 'nullable|required_if:source_type,reservation|exists:reservations,id',
            'reference_label' => 'nullable|required_if:source_type,manual|string|max:191',
            'base_amount'     => 'required|numeric|min:1',
            'commission_rate' => 'required|numeric|min:0.1|max:100',
        ]);



        $referrer = DB::table('referrers')->where('id', $validated['referrer_id'])->first();

        $sourceId = null;
        $label    = trim((string) ($validated['reference_label'] ?? ''));

        if ($validated['source_type'] === 'reservation' && !empty($validated['reservation_id'])) {
            $sourceId = (int) $validated['reservation_id'];
            $res = DB::table('reservations')
                ->join('customers', 'reservations.customer_id', '=', 'customers.id')
                ->join('rooms', 'reservations.room_id', '=', 'rooms.id')
                ->where('reservations.id', $sourceId)
                ->select('customers.full_name', 'rooms.number')
                ->first();

            $label = 'RES-' . str_pad((string) $sourceId, 5, '0', STR_PAD_LEFT)
                . ($res ? " • Ch. {$res->number} ({$res->full_name})" : '');
        }

        $baseAmount       = (float) $validated['base_amount'];
        $rate             = (float) $validated['commission_rate'];
        $commissionAmount = round(($baseAmount * $rate) / 100, 0);

        DB::table('referral_commissions')->insert([
            'referrer_id'       => $referrer->id,
            'source_type'       => $validated['source_type'],
            'source_id'         => $sourceId,
            'reference_label'   => $label,
            'base_amount'       => $baseAmount,
            'commission_rate'   => $rate,
            'commission_amount' => $commissionAmount,
            'status'            => 'pending',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        return back()->with('success', "Commission de " . number_format($commissionAmount, 0, ',', ' ') . " F CFA enregistrée pour « {$referrer->name} ».");
    }

    /**
     * Régler une commission due et générer automatiquement le Bon de Sortie dans `expenses`.
     */
    public function payCommission(Request $request, int $id)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|max:50',
        ]);

        $commission = DB::table('referral_commissions')
            ->join('referrers', 'referral_commissions.referrer_id', '=', 'referrers.id')
            ->where('referral_commissions.id', $id)
            ->select('referral_commissions.*', 'referrers.name as referrer_name', 'referrers.type as referrer_type')
            ->first();

        abort_if(!$commission, 404);

        if ($commission->status === 'paid') {
            return back()->with('error', 'Cette commission a déjà été réglée.');
        }

        $voucherNumber = DB::transaction(function () use ($commission, $validated) {
            $today      = Carbon::today()->toDateString();
            $datePrefix = Carbon::today()->format('Ymd');
            $countToday = DB::table('expenses')->whereDate('expense_date', $today)->count() + 1;
            $voucher    = 'DEP-' . $datePrefix . '-' . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

            // 1. Créer automatiquement la sortie de caisse dans `expenses` pour impacter le Rapport Z
            DB::table('expenses')->insert([
                'voucher_number' => $voucher,
                'category'       => 'autre',
                'description'    => "Commission Apporteur ({$commission->referrer_type}) : {$commission->referrer_name} — {$commission->reference_label}",
                'amount'         => $commission->commission_amount,
                'amount_ht'      => $commission->commission_amount,
                'vat_rate'       => 0,
                'vat_amount'     => 0,
                'payment_method' => $validated['payment_method'],
                'beneficiary'    => $commission->referrer_name,
                'reference'      => 'COM-' . str_pad((string) $commission->id, 4, '0', STR_PAD_LEFT),
                'user_id'        => Auth::id(),
                'expense_date'   => $today,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // 2. Marquer la commission comme payée avec sa référence de bon de caisse (`expense_voucher`)
            DB::table('referral_commissions')
                ->where('id', $commission->id)
                ->update([
                    'status'          => 'paid',
                    'payment_method'  => $validated['payment_method'],
                    'expense_voucher' => $voucher,
                    'paid_at'         => now(),
                    'paid_by'         => Auth::id(),
                    'updated_at'      => now(),
                ]);

            // 3. Tracer l'opération dans le Journal d'Audit
            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::record(
                    'PAIEMENT_COMMISSION',
                    'Apporteurs d\'Affaires',
                    "Bon {$voucher}",
                    "Paiement de " . number_format((float) $commission->commission_amount, 0, ',', ' ') . " F CFA à {$commission->referrer_name} ({$commission->reference_label})."
                );
            }

            return $voucher;
        });

        return back()->with('success', "Commission réglée ({$voucherNumber}) : le décaissement de " . number_format((float) $commission->commission_amount, 0, ',', ' ') . " F CFA a été enregistré dans le Rapport Z.");
    }

    /**
     * Crée automatiquement une commission en attente lorsqu'une réservation est associée à un apporteur/OTA.
     */
    public static function recordForReservation(int $reservationId, ?int $referrerId, float $totalAmount, string $roomNumber, string $clientName): void
    {
        if (empty($referrerId) || $totalAmount <= 0) {
            return;
        }

        $referrer = DB::table('referrers')->where('id', $referrerId)->where('is_active', true)->first();
        if (!$referrer) {
            return;
        }

        // Éviter tout doublon sur une même réservation
        $exists = DB::table('referral_commissions')
            ->where('source_type', 'reservation')
            ->where('source_id', $reservationId)
            ->exists();

        if ($exists) {
            return;
        }

        $rate             = (float) $referrer->default_commission_rate;
        $commissionAmount = round(($totalAmount * $rate) / 100, 0);

        if ($commissionAmount <= 0) {
            return;
        }

        DB::table('referral_commissions')->insert([
            'referrer_id'       => $referrer->id,
            'source_type'       => 'reservation',
            'source_id'         => $reservationId,
            'reference_label'   => 'RES-' . str_pad((string) $reservationId, 5, '0', STR_PAD_LEFT) . " • Ch. {$roomNumber} ({$clientName})",
            'base_amount'       => $totalAmount,
            'commission_rate'   => $rate,
            'commission_amount' => $commissionAmount,
            'status'            => 'pending',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }

    /**
     * Régler en 1 clic toutes les commissions dues d'un apporteur sur un mois donné (Relevé mensuel OTA / Agence).
     */
    public function payMonthlyBatch(Request $request, int $referrerId)
    {
        $validated = $request->validate([
            'month'          => 'required|date_format:Y-m',
            'payment_method' => 'required|string|max:50',
        ]);

        $referrer = DB::table('referrers')->where('id', $referrerId)->first();
        abort_if(!$referrer, 404);

        $monthStart = Carbon::createFromFormat('Y-m', $validated['month'])->startOfMonth();
        $monthEnd   = $monthStart->copy()->endOfMonth();

        $pendingList = DB::table('referral_commissions')
            ->where('referrer_id', $referrer->id)
            ->where('status', 'pending')
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->get();

        if ($pendingList->isEmpty()) {
            return back()->with('error', "Aucune commission en attente pour « {$referrer->name} » sur le mois {$validated['month']}.");
        }

        $totalBatch = (float) $pendingList->sum('commission_amount');
        $countBatch = $pendingList->count();
        $periodLabel = $monthStart->translatedFormat('F Y');

        $voucherNumber = DB::transaction(function () use ($referrer, $pendingList, $totalBatch, $countBatch, $periodLabel, $validated) {
            $today      = Carbon::today()->toDateString();
            $datePrefix = Carbon::today()->format('Ymd');
            $countToday = DB::table('expenses')->whereDate('expense_date', $today)->count() + 1;
            $voucher    = 'DEP-' . $datePrefix . '-' . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

            // 1. Générer un bon de sortie unique dans `expenses`
            DB::table('expenses')->insert([
                'voucher_number' => $voucher,
                'category'       => 'autre',
                'description'    => "Relevé Mensuel Commissions ({$periodLabel}) : {$referrer->name} ({$countBatch} dossier(s))",
                'amount'         => $totalBatch,
                'amount_ht'      => $totalBatch,
                'vat_rate'       => 0,
                'vat_amount'     => 0,
                'payment_method' => $validated['payment_method'],
                'beneficiary'    => $referrer->name,
                'reference'      => 'LOT-' . strtoupper($validated['month']) . '-R' . $referrer->id,
                'user_id'        => Auth::id(),
                'expense_date'   => $today,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // 2. Solder toutes les commissions du lot
            DB::table('referral_commissions')
                ->whereIn('id', $pendingList->pluck('id'))
                ->update([
                    'status'          => 'paid',
                    'payment_method'  => $validated['payment_method'],
                    'expense_voucher' => $voucher,
                    'paid_at'         => now(),
                    'paid_by'         => Auth::id(),
                    'updated_at'      => now(),
                ]);

            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::record(
                    'PAIEMENT_LOT_COMMISSIONS',
                    'Apporteurs d\'Affaires',
                    "Bon {$voucher}",
                    "Règlement groupé ({$periodLabel}) de " . number_format($totalBatch, 0, ',', ' ') . " F CFA à {$referrer->name} ({$countBatch} dossiers)."
                );
            }

            return $voucher;
        });

        return back()->with('success', "Relevé mensuel réglé ({$voucherNumber}) : " . number_format($totalBatch, 0, ',', ' ') . " F CFA versés à « {$referrer->name} » ({$countBatch} dossier(s)).");
    }


}
