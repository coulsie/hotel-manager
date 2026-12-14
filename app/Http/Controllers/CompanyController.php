<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\HotelSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    /**
       /**
     * Tableau de bord des Comptes Entreprises (B2B), Remises Négociées & Facturation Mensuelle.
     */
    public function index(Request $request)
    {
        $hotelId       = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        $selectedMonth = $request->input('month', now()->format('Y-m'));
        $companyFilter = $request->input('company_id');

        try {
            $monthStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        } catch (\Throwable $e) {
            $monthStart    = now()->startOfMonth();
            $selectedMonth = $monthStart->format('Y-m');
        }
        $monthEnd = $monthStart->copy()->endOfMonth();

        // 1. Liste des entreprises avec encours global & solde du mois sélectionné (isolée par hôtel)
        $companies = DB::table('companies')
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get()
            ->map(function ($comp) use ($monthStart, $monthEnd, $hotelId) {
                // Encours total non soldé toutes périodes confondues
                $unpaidTotal = DB::table('reservations')
                    ->where('company_id', $comp->id)
                    ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
                    ->where('status', '!=', 'cancelled')
                    ->whereNull('corporate_settled_at')
                    ->get();

                $comp->total_unpaid_balance = (float) $unpaidTotal->sum(
                    fn ($r) => max(0, (float) $r->total_amount - (float) $r->deposit_paid)
                );

                // Dossiers du mois sélectionné
                $monthlyRes = DB::table('reservations')
                    ->where('company_id', $comp->id)
                    ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
                    ->where('status', '!=', 'cancelled')
                    ->whereBetween('check_in_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                    ->get();

                $comp->monthly_stays_count  = $monthlyRes->count();
                $comp->monthly_nights_count = (int) $monthlyRes->sum('nights');
                $comp->monthly_gross_total  = (float) $monthlyRes->sum('total_amount');

                $unpaidMonth = $monthlyRes->whereNull('corporate_settled_at');
                $comp->monthly_unpaid_count = $unpaidMonth->count();
                $comp->monthly_unpaid_due   = (float) $unpaidMonth->sum(
                    fn ($r) => max(0, (float) $r->total_amount - (float) $r->deposit_paid)
                );

                $paidMonth = $monthlyRes->whereNotNull('corporate_settled_at');
                $comp->monthly_paid_sum = (float) $paidMonth->sum(
                    fn ($r) => max(0, (float) $r->total_amount - (float) $r->deposit_paid)
                );

                return $comp;
            });

        // 2. Détail chronologique des séjours corporates du mois (isolé par hôtel)
        $staysQuery = DB::table('reservations')
            ->join('companies', 'reservations.company_id', '=', 'companies.id')
            ->join('customers', 'reservations.customer_id', '=', 'customers.id')
            ->join('rooms', 'reservations.room_id', '=', 'rooms.id')
            ->when($hotelId, fn($q) => $q->where('reservations.hotel_id', $hotelId))
            ->where('reservations.status', '!=', 'cancelled')
            ->whereBetween('reservations.check_in_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->select(
                'reservations.*',
                'companies.name as company_name',
                'companies.tax_id as company_ncc',
                'companies.negotiated_discount',
                'customers.full_name as guest_name',
                'customers.phone as guest_phone',
                'rooms.number as room_number',
                'rooms.type as room_type'
            );

        if (!empty($companyFilter)) {
            $staysQuery->where('reservations.company_id', $companyFilter);
        }

        $corporateStays = $staysQuery->orderByDesc('reservations.check_in_date')->get();

        // 3. Indicateurs clés
        $stats = [
            'active_companies'    => $companies->where('is_active', true)->count(),
            'global_unpaid'       => $companies->sum('total_unpaid_balance'),
            'monthly_unpaid_due'  => $companies->sum('monthly_unpaid_due'),
            'monthly_settled_sum' => $companies->sum('monthly_paid_sum'),
        ];

        return view('companies.index', compact(
            'companies',
            'corporateStays',
            'stats',
            'selectedMonth',
            'monthStart',
            'companyFilter'
        ));
    }

    /**
     * Enregistrer une nouvelle société partenaire (avec NCC & remise négociée).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'tax_id'              => 'nullable|string|max:100',
            'contact_name'        => 'nullable|string|max:191',
            'phone'               => 'nullable|string|max:100',
            'email'               => 'nullable|email|max:191',
            'address'             => 'nullable|string|max:255',
            'negotiated_discount' => 'required|numeric|min:0|max:100',
            'credit_limit'        => 'required|numeric|min:0',
            'payment_terms_days'  => 'required|integer|min:0|max:180',
        ]);

        DB::table('companies')->insert([
            'hotel_id'            => \Illuminate\Support\Facades\Auth::user()?->hotel_id ?? 1,
            'name'                => $validated['name'],
            'tax_id'              => $validated['tax_id'] ?? null,
            'contact_name'        => $validated['contact_name'] ?? null,
            'phone'               => $validated['phone'] ?? null,
            'email'               => $validated['email'] ?? null,
            'address'             => $validated['address'] ?? null,
            'negotiated_discount' => $validated['negotiated_discount'],
            'credit_limit'        => $validated['credit_limit'],
            'payment_terms_days'  => $validated['payment_terms_days'],
            'is_active'           => true,
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);

        return back()->with('success', "Compte Entreprise « {$validated['name']} » créé (Remise négociée : {$validated['negotiated_discount']} %).");
    }

     /**
     * Régler en 1 clic le relevé mensuel consolidé d'une entreprise et encaisser dans le Grand Livre (`billings`).
     */
    public function settleMonthlyStatement(Request $request, int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $validated = $request->validate([
            'month'          => 'required|date_format:Y-m',
            'payment_method' => 'required|string|max:50',
        ]);

        $company = DB::table('companies')
            ->where('id', $id)
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->first();
        abort_if(!$company, 404);

        $monthStart = Carbon::createFromFormat('Y-m', $validated['month'])->startOfMonth();
        $monthEnd   = $monthStart->copy()->endOfMonth();

        $unpaidStays = DB::table('reservations')
            ->where('company_id', $company->id)
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->where('status', '!=', 'cancelled')
            ->whereNull('corporate_settled_at')
            ->whereBetween('check_in_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->get();

        if ($unpaidStays->isEmpty()) {
            return back()->with('error', "Aucun séjour impayé à solder pour « {$company->name} » sur {$validated['month']}.");
        }

        $totalDue = (float) $unpaidStays->sum(
            fn ($r) => max(0, (float) $r->total_amount - (float) $r->deposit_paid)
        );
        $staysCount  = $unpaidStays->count();
        $periodLabel = $monthStart->translatedFormat('F Y');

        $billing = DB::transaction(function () use ($company, $unpaidStays, $totalDue, $validated, $hotelId) {
            $rawMethod = mb_strtolower(trim((string) $validated['payment_method']));
            $normalizedMethod = match (true) {
                str_contains($rawMethod, 'wave')                       => 'wave',
                str_contains($rawMethod, 'orange')                     => 'orange_money',
                str_contains($rawMethod, 'mtn')                        => 'mtn_momo',
                str_contains($rawMethod, 'moov')                       => 'moov_money',
                in_array($rawMethod, ['card', 'carte', 'tpe'])         => 'card',
                default                                                => 'cash',
            };

            // 1. Créer le reçu d'encaissement consolidé dans le Grand Livre (`billings`)
            $newBilling = Billing::create([
                'hotel_id'       => $hotelId ?? 1,
                'receipt_number' => Billing::generateReceiptNumber(),
                'room_id'        => $unpaidStays->first()->room_id,
                'service_type'   => 'room_booking',
                'amount_paid'    => $totalDue,
                'payment_method' => $normalizedMethod,
                'status'         => 'completed',
            ]);

            // 2. Solder tous les séjours de l'entreprise sur le mois
            DB::table('reservations')
                ->whereIn('id', $unpaidStays->pluck('id'))
                ->update([
                    'corporate_settled_at' => now(),
                    'corporate_billing_id' => $newBilling->id,
                    'deposit_paid'         => DB::raw('total_amount'),
                    'updated_at'           => now(),
                ]);

            if (class_exists(\App\Models\AuditLog::class)) {
                \App\Models\AuditLog::record(
                    'REGLEMENT_CORPORATE',
                    'Facturation Entreprises B2B',
                    $newBilling->receipt_number,
                    "Encaissement relevé {$company->name} : " . number_format($totalDue, 0, ',', ' ') . " F CFA ({$unpaidStays->count()} séjours)."
                );
            }

            return $newBilling;
        });

        return back()
            ->with('success', "Relevé mensuel ({$periodLabel}) de « {$company->name} » soldé : " . number_format($totalDue, 0, ',', ' ') . " F CFA encaissés (Reçu n° {$billing->receipt_number}).")
            ->with('print_billing_id', $billing->id);
    }

    /**
     * Relevé Mensuel Consolidé Imprimable (Format Facture Proforma / État B2B A4).
     */
    public function printStatement(Request $request, int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $company = DB::table('companies')
            ->where('id', $id)
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->first();
        abort_if(!$company, 404);

        $selectedMonth = $request->input('month', now()->format('Y-m'));
        $monthStart    = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $monthEnd      = $monthStart->copy()->endOfMonth();

        $stays = DB::table('reservations')
            ->join('customers', 'reservations.customer_id', '=', 'customers.id')
            ->join('rooms', 'reservations.room_id', '=', 'rooms.id')
            ->where('reservations.company_id', $company->id)
            ->when($hotelId, fn($q) => $q->where('reservations.hotel_id', $hotelId))
            ->where('reservations.status', '!=', 'cancelled')
            ->whereBetween('reservations.check_in_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->select(
                'reservations.*',
                'customers.full_name as guest_name',
                'customers.id_card_number as guest_id_card',
                'rooms.number as room_number',
                'rooms.type as room_type',
                'rooms.price_per_night'
            )
            ->orderBy('reservations.check_in_date')
            ->get();

        $setting = HotelSetting::current();

        return view('companies.statement_print', compact('company', 'stays', 'monthStart', 'monthEnd', 'selectedMonth', 'setting'));
    }

}
