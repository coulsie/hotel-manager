<?php

namespace App\Http\Controllers;

use App\Models\HotelSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    /**
     * Synchronise automatiquement les utilisateurs (`users`) et femmes de chambre (`housekeepers`)
     * non encore présents dans l'annuaire RH (`employees`).
     */
       private function syncExistingStaff(): void
    {
        // 1. Importer les comptes `users` rattachés à un hôtel (ignorer le Super-Admin hotel_id = null)
        $users = DB::table('users')->whereNotNull('hotel_id')->get();
        foreach ($users as $u) {
            $exists = DB::table('employees')->where('user_id', $u->id)->exists();
            if (!$exists) {
                $matricule = !empty($u->matricule) ? $u->matricule : 'EMP-U' . str_pad((string) $u->id, 3, '0', STR_PAD_LEFT);
                if (DB::table('employees')->where('matricule', $matricule)->exists()) {
                    $matricule .= '-' . $u->id;
                }
                DB::table('employees')->insert([
                    'hotel_id'    => $u->hotel_id,
                    'matricule'   => $matricule,
                    'full_name'   => $u->name,
                    'position'    => 'Personnel Logiciel',
                    'department'  => 'Administration & Réception',
                    'phone'       => $u->phone ?? null,
                    'base_salary' => 0,
                    'user_id'     => $u->id,
                    'is_active'   => true,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }

        // 2. Importer les femmes de chambre (`housekeepers`) avec leur `hotel_id`
        if (DB::getSchemaBuilder()->hasTable('housekeepers')) {
            $housekeepers = DB::table('housekeepers')->get();
            foreach ($housekeepers as $hk) {
                $hkHotelId = $hk->hotel_id ?? 1;
                $exists = DB::table('employees')
                    ->where('hotel_id', $hkHotelId)
                    ->where(function ($q) use ($hk) {
                        $q->where('housekeeper_id', $hk->id)
                          ->orWhere('full_name', $hk->full_name);
                    })
                    ->exists();

                if (!$exists) {
                    $matricule = 'EMP-HK' . str_pad((string) $hk->id, 3, '0', STR_PAD_LEFT);
                    if (DB::table('employees')->where('matricule', $matricule)->exists()) {
                        $matricule .= '-H' . $hkHotelId;
                    }
                    DB::table('employees')->insert([
                        'hotel_id'       => $hkHotelId,
                        'matricule'      => $matricule,
                        'full_name'      => $hk->full_name,
                        'position'       => 'Femme de Chambre',
                        'department'     => 'Gouvernance & Étages',
                        'phone'          => $hk->phone ?? null,
                        'base_salary'    => 0,
                        'housekeeper_id' => $hk->id,
                        'is_active'      => (bool) ($hk->is_active ?? true),
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }
            }
        }

        // 3. Rattacher les anciennes avances (`user_id` sans `employee_id`)
        $orphanAdvances = DB::table('staff_advances')
            ->whereNull('employee_id')
            ->whereNotNull('user_id')
            ->get();

        foreach ($orphanAdvances as $adv) {
            $emp = DB::table('employees')->where('user_id', $adv->user_id)->first();
            if ($emp) {
                DB::table('staff_advances')->where('id', $adv->id)->update([
                    'employee_id' => $emp->id,
                    'hotel_id'    => $emp->hotel_id,
                ]);
            }
        }
    }

    /**
     * Tableau de bord RH, Avances sur Salaire & Paie Mensuelle (avec Fiscalité CI configurable).
     */
    public function index(Request $request)
    {
        $this->syncExistingStaff();

        $hotelId       = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        $taxConfig     = self::getPayrollTaxConfig();
        $selectedMonth = $request->input('month', now()->format('Y-m'));

        try {
            $monthStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        } catch (\Throwable $e) {
            $monthStart    = now()->startOfMonth();
            $selectedMonth = $monthStart->format('Y-m');
        }
        $monthEnd = $monthStart->copy()->endOfMonth();

        // 1. Liste complète du personnel actif de CET hôtel + avances du mois + estimation nette légale
        $employees = DB::table('employees')
            ->where('is_active', true)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('department')
            ->orderBy('full_name')
            ->get()
            ->map(function ($emp) use ($selectedMonth, $monthStart, $monthEnd, $hotelId) {
                $advancesMonth = (float) DB::table('staff_advances')
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->where(function ($q) use ($emp) {
                        $q->where('employee_id', $emp->id);
                        if (!empty($emp->user_id)) {
                            $q->orWhere(function ($sub) use ($emp) {
                                $sub->whereNull('employee_id')->where('user_id', $emp->user_id);
                            });
                        }
                    })
                    ->whereBetween('advance_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                    ->sum('amount');

                $payroll = DB::table('payrolls')
                    ->where('employee_id', $emp->id)
                    ->where('period', $selectedMonth)
                    ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                    ->first();

                $taxes = self::calculateIvorianTaxes(
                    (float) $emp->base_salary,
                    (float) ($emp->fiscal_parts ?? 1.0)
                );

                $emp->monthly_advances = $advancesMonth;
                $emp->payroll          = $payroll;
                $emp->estimated_taxes  = $taxes;
                $emp->estimated_net    = max(
                    0,
                    (float) $emp->base_salary - ($taxes['cnps_employee'] + $taxes['its_net'] + $advancesMonth)
                );

                return $emp;
            });

        // 2. Dernières avances accordées sur le mois (isolées par hôtel)
        $recentAdvances = DB::table('staff_advances')
            ->leftJoin('employees', 'staff_advances.employee_id', '=', 'employees.id')
            ->leftJoin('users', 'staff_advances.user_id', '=', 'users.id')
            ->when($hotelId, fn ($q) => $q->where('staff_advances.hotel_id', $hotelId))
            ->whereBetween('staff_advances.advance_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->select(
                'staff_advances.*',
                DB::raw('COALESCE(employees.full_name, users.name) as staff_name'),
                'employees.position as staff_position',
                'employees.matricule as staff_matricule'
            )
            ->orderByDesc('staff_advances.advance_date')
            ->orderByDesc('staff_advances.id')
            ->get();

        // 3. Indicateurs clés RH & Paie (isolés par hôtel)
        $stats = [
            'headcount'        => $employees->count(),
            'gross_payroll'    => $employees->sum('base_salary'),
            'monthly_advances' => $employees->sum('monthly_advances'),
            'paid_net_month'   => (float) DB::table('payrolls')
                ->where('period', $selectedMonth)
                ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->sum('net_salary'),
            'remaining_to_pay' => $employees->whereNull('payroll')->sum('estimated_net'),
        ];

        return view('hr.payroll', compact(
            'employees',
            'recentAdvances',
            'stats',
            'selectedMonth',
            'monthStart',
            'taxConfig'
        ));
    }


    /**
     * Ajouter un nouvel employé (avec ou sans compte utilisateur logiciel).
     */
       public function storeEmployee(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id ?? 1;

        $validated = $request->validate([
            'matricule'   => 'nullable|string|max:50|unique:employees,matricule',
            'full_name'   => 'required|string|max:191',
            'position'    => 'required|string|max:120',
            'department'  => 'required|string|max:120',
            'phone'       => 'nullable|string|max:50',
            'cnps_number' => 'nullable|string|max:50',
            'base_salary' => 'required|numeric|min:0',
            'hire_date'   => 'nullable|date',
        ]);

        $matricule = !empty($validated['matricule'])
            ? strtoupper(trim($validated['matricule']))
            : 'EMP-' . str_pad((string) (DB::table('employees')->max('id') + 1), 4, '0', STR_PAD_LEFT);

        DB::table('employees')->insert([
            'hotel_id'    => $hotelId,
            'matricule'   => $matricule,
            'full_name'   => $validated['full_name'],
            'position'    => $validated['position'],
            'department'  => $validated['department'],
            'phone'       => $validated['phone'] ?? null,
            'cnps_number' => $validated['cnps_number'] ?? null,
            'base_salary' => $validated['base_salary'],
            'hire_date'   => $validated['hire_date'] ?? null,
            'is_active'   => true,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return back()->with('success', "Salarié « {$validated['full_name']} » ({$matricule}) ajouté à l'annuaire RH.");
    }

    /**
     * Mettre à jour le salaire de base, poste ou n° CNPS d'un employé.
     */
    public function updateEmployee(Request $request, int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $validated = $request->validate([
            'position'    => 'required|string|max:120',
            'department'  => 'required|string|max:120',
            'phone'       => 'nullable|string|max:50',
            'cnps_number' => 'nullable|string|max:50',
            'base_salary' => 'required|numeric|min:0',
        ]);

        DB::table('employees')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->update([
                'position'    => $validated['position'],
                'department'  => $validated['department'],
                'phone'       => $validated['phone'] ?? null,
                'cnps_number' => $validated['cnps_number'] ?? null,
                'base_salary' => $validated['base_salary'],
                'updated_at'  => now(),
            ]);

        return back()->with('success', "Fiche salariale mise à jour avec succès.");
    }

    /**
     * Octroyer une avance sur salaire à N'IMPORTE QUEL employé (avec bon de sortie automatique en caisse).
     */
    public function storeAdvance(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $validated = $request->validate([
            'employee_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('employees', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'amount'         => 'required|numeric|min:500',
            'advance_date'   => 'required|date',
            'payment_method' => 'required|string|max:50',
            'reason'         => 'nullable|string|max:255',
        ]);

        $employee = DB::table('employees')
            ->where('id', $validated['employee_id'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->firstOrFail();

        $targetHotelId = $employee->hotel_id ?? $hotelId ?? 1;

        DB::transaction(function () use ($validated, $employee, $targetHotelId) {
            // 1. Enregistrement de l'avance dans staff_advances
            DB::table('staff_advances')->insert([
                'hotel_id'       => $targetHotelId,
                'employee_id'    => $employee->id,
                'user_id'        => $employee->user_id ?? null,
                'amount'         => $validated['amount'],
                'advance_date'   => $validated['advance_date'],
                'payment_method' => $validated['payment_method'],
                'reason'         => $validated['reason'] ?? 'Acompte sur salaire',
                'approved_by'    => \Illuminate\Support\Facades\Auth::id(),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // 2. Bon de sortie automatique dans expenses
            $datePrefix    = \Carbon\Carbon::parse($validated['advance_date'])->format('Ymd');
            $countToday    = DB::table('expenses')
                ->where('hotel_id', $targetHotelId)
                ->whereDate('expense_date', $validated['advance_date'])
                ->count() + 1;
            $voucherNumber = 'DEP-' . $datePrefix . '-' . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

            DB::table('expenses')->insert([
                'hotel_id'       => $targetHotelId,
                'voucher_number' => $voucherNumber,
                'category'       => 'autre',
                'description'    => "Avance sur salaire : {$employee->full_name} ({$employee->matricule})" . (!empty($validated['reason']) ? " — {$validated['reason']}" : ''),
                'amount'         => $validated['amount'],
                'amount_ht'      => $validated['amount'],
                'vat_rate'       => 0,
                'vat_amount'     => 0,
                'payment_method' => $validated['payment_method'],
                'beneficiary'    => $employee->full_name,
                'reference'      => 'RH-AVANCE',
                'user_id'        => \Illuminate\Support\Facades\Auth::id(),
                'expense_date'   => $validated['advance_date'],
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        });

        return back()->with('success', "Avance de " . number_format($validated['amount'], 0, ',', ' ') . " F CFA accordée à {$employee->full_name} et déduite de la caisse.");
    }


        /**
     * Valider et payer le bulletin de paie mensuel (avec déduction automatique des avances du mois).
     */
       /**
     * Valider et payer le bulletin de paie mensuel (avec déduction automatique des avances du mois et fiscalité CI).
     */
       public function paySalary(Request $request, int $employeeId)
    {
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'period'           => 'required|date_format:Y-m',
            'fiscal_parts'     => 'nullable|numeric|min:1|max:5',
            'base_salary'      => 'required|numeric|min:0',
            'bonuses'          => 'nullable|numeric|min:0',
            'cnps_deduction'   => 'nullable|numeric|min:0',
            'its_deduction'    => 'nullable|numeric|min:0',
            'other_deductions' => 'nullable|numeric|min:0',
            'fdfp_employer'    => 'nullable|numeric|min:0',
            'cnps_employer'    => 'nullable|numeric|min:0',
            'payment_method'   => 'required|string|max:50',
        ]);

        $employee = DB::table('employees')
            ->where('id', $employeeId)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->first();
        abort_if(!$employee, 404);

        $targetHotelId = $employee->hotel_id ?? $hotelId ?? 1;

        $alreadyPaid = DB::table('payrolls')
            ->where('employee_id', $employee->id)
            ->where('period', $validated['period'])
            ->exists();

        if ($alreadyPaid) {
            return back()->with('error', "Le salaire de {$employee->full_name} pour la période {$validated['period']} a déjà été validé.");
        }

        $monthStart = Carbon::createFromFormat('Y-m', $validated['period'])->startOfMonth();
        $monthEnd   = $monthStart->copy()->endOfMonth();

        // Récupérer automatiquement le cumul des avances du mois depuis staff_advances
        $advancesDeducted = (float) DB::table('staff_advances')
            ->where('hotel_id', $targetHotelId)
            ->where(function ($q) use ($employee) {
                $q->where('employee_id', $employee->id);
                if (!empty($employee->user_id)) {
                    $q->orWhere(function ($sub) use ($employee) {
                        $sub->whereNull('employee_id')->where('user_id', $employee->user_id);
                    });
                }
            })
            ->whereBetween('advance_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->sum('amount');

        $baseSalary      = (float) $validated['base_salary'];
        $bonuses         = (float) ($validated['bonuses'] ?? 0);
        $grossSalary     = $baseSalary + $bonuses;
        $fiscalParts     = (float) ($validated['fiscal_parts'] ?? ($employee->fiscal_parts ?? 1.0));
        $autoTaxes       = self::calculateIvorianTaxes($grossSalary, $fiscalParts);

        $cnpsDeduction   = $request->filled('cnps_deduction') ? (float) $validated['cnps_deduction'] : $autoTaxes['cnps_employee'];
        $itsDeduction    = $request->filled('its_deduction')  ? (float) $validated['its_deduction']  : $autoTaxes['its_net'];
        $otherDeductions = (float) ($validated['other_deductions'] ?? 0);
        $fdfpEmployer    = ($request->filled('fdfp_employer') && (float) $validated['fdfp_employer'] > 0)
            ? (float) $validated['fdfp_employer']
            : $autoTaxes['fdfp_employer'];
        $cnpsEmployer    = ($request->filled('cnps_employer') && (float) $validated['cnps_employer'] > 0)
            ? (float) $validated['cnps_employer']
            : $autoTaxes['cnps_employer'];

        $netSalary   = max(0, $grossSalary - ($cnpsDeduction + $itsDeduction + $otherDeductions + $advancesDeducted));
        $periodLabel = $monthStart->translatedFormat('F Y');

        $payrollId = DB::transaction(function () use (
            $employee, $validated, $fiscalParts, $baseSalary, $bonuses, $cnpsDeduction,
            $itsDeduction, $otherDeductions, $advancesDeducted, $fdfpEmployer,
            $cnpsEmployer, $netSalary, $periodLabel, $targetHotelId
        ) {
            $voucher = null;

            // Générer le bon de sortie caisse uniquement pour le reliquat Net à Payer
            if ($netSalary > 0) {
                $today      = today()->toDateString();
                $countToday = DB::table('expenses')
                    ->where('hotel_id', $targetHotelId)
                    ->whereDate('expense_date', $today)
                    ->count() + 1;
                $voucher = 'DEP-' . now()->format('Ymd') . '-' . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

                DB::table('expenses')->insert([
                    'hotel_id'       => $targetHotelId,
                    'voucher_number' => $voucher,
                    'category'       => 'autre',
                    'description'    => "Solde Salaire ({$periodLabel}) : {$employee->full_name} ({$employee->matricule})",
                    'amount'         => $netSalary,
                    'amount_ht'      => $netSalary,
                    'vat_rate'       => 0,
                    'vat_amount'     => 0,
                    'payment_method' => $validated['payment_method'],
                    'beneficiary'    => $employee->full_name,
                    'reference'      => 'RH-PAIE-' . $validated['period'],
                    'user_id'        => Auth::id(),
                    'expense_date'   => $today,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }

            return DB::table('payrolls')->insertGetId([
                'hotel_id'          => $targetHotelId,
                'employee_id'       => $employee->id,
                'period'            => $validated['period'],
                'fiscal_parts'      => $fiscalParts,
                'base_salary'       => $baseSalary,
                'bonuses'           => $bonuses,
                'cnps_deduction'    => $cnpsDeduction,
                'its_deduction'     => $itsDeduction,
                'other_deductions'  => $otherDeductions,
                'advances_deducted' => $advancesDeducted,
                'fdfp_employer'     => $fdfpEmployer,
                'cnps_employer'     => $cnpsEmployer,
                'net_salary'        => $netSalary,
                'status'            => 'paid',
                'payment_method'    => $validated['payment_method'],
                'expense_voucher'   => $voucher,
                'paid_at'           => now(),
                'paid_by'           => Auth::id(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        });

        return back()
            ->with('success', "Bulletin de paie ({$periodLabel}) validé pour {$employee->full_name} : Net versé " . number_format($netSalary, 0, ',', ' ') . " F CFA (Avances déduites : " . number_format($advancesDeducted, 0, ',', ' ') . " F).")
            ->with('print_payroll_id', $payrollId);
    }

    /**
     * Imprimer le Bulletin de Paie officiel (Format A4).
     */
    public function printPayslip(int $id)
    {
        $hotelId = Auth::user()?->hotel_id;

        $payroll = DB::table('payrolls')
            ->join('employees', 'payrolls.employee_id', '=', 'employees.id')
            ->where('payrolls.id', $id)
            ->when($hotelId, fn ($q) => $q->where('payrolls.hotel_id', $hotelId))
            ->select(
                'payrolls.*',
                'employees.matricule',
                'employees.full_name',
                'employees.position',
                'employees.department',
                'employees.cnps_number',
                'employees.hire_date'
            )
            ->first();

        abort_if(!$payroll, 404);

        $periodStart = Carbon::createFromFormat('Y-m', $payroll->period)->startOfMonth();
        $setting     = HotelSetting::current();

        return view('hr.payslip_print', compact('payroll', 'periodStart', 'setting'));
    }


        /**
     * Retourne les paramètres fiscaux et sociaux actifs depuis `hotel_settings`.
     */
    public static function getPayrollTaxConfig(): array
    {
        $setting = HotelSetting::current();

        $defaultBrackets = [
            ['min' => 0,       'max' => 75000,   'rate' => 0],
            ['min' => 75000,   'max' => 240000,  'rate' => 16],
            ['min' => 240000,  'max' => 800000,  'rate' => 21],
            ['min' => 800000,  'max' => 2400000, 'rate' => 24],
            ['min' => 2400000, 'max' => 8000000, 'rate' => 28],
            ['min' => 8000000, 'max' => null,    'rate' => 32],
        ];

        $brackets = $defaultBrackets;
        if (!empty($setting->its_brackets)) {
            $decoded = is_string($setting->its_brackets)
                ? json_decode($setting->its_brackets, true)
                : $setting->its_brackets;
            if (is_array($decoded) && count($decoded) > 0) {
                $brackets = $decoded;
            }
        }

        return [
            'cnps_employee_rate'            => (float) ($setting->cnps_employee_rate ?? 6.30),
            'cnps_ceiling'                  => (float) ($setting->cnps_ceiling ?? 3375000),
            'cnps_employer_retirement_rate' => (float) ($setting->cnps_employer_retirement_rate ?? 7.70),
            'cnps_employer_pf_at_rate'      => (float) ($setting->cnps_employer_pf_at_rate ?? 7.75),
            'cnps_pf_at_ceiling'            => (float) ($setting->cnps_pf_at_ceiling ?? 70000),
            'fdfp_rate'                     => (float) ($setting->fdfp_rate ?? 1.20),
            'its_ricf_per_part'             => (float) ($setting->its_ricf_per_part ?? 11000),
            'its_brackets'                  => $brackets,
        ];
    }

    /**
     * Enregistrer les nouveaux taux légaux (CNPS, FDFP, RICF, tranches ITS) en cas d'évolution de la loi.
     */
    public function updateTaxSettings(Request $request)
    {
        $validated = $request->validate([
            'cnps_employee_rate'            => 'required|numeric|min:0|max:100',
            'cnps_ceiling'                  => 'required|numeric|min:0',
            'cnps_employer_retirement_rate' => 'required|numeric|min:0|max:100',
            'cnps_employer_pf_at_rate'      => 'required|numeric|min:0|max:100',
            'cnps_pf_at_ceiling'            => 'required|numeric|min:0',
            'fdfp_rate'                     => 'required|numeric|min:0|max:100',
            'its_ricf_per_part'             => 'required|numeric|min:0',
            'brackets'                      => 'required|array|min:1',
            'brackets.*.min'                => 'required|numeric|min:0',
            'brackets.*.max'                => 'nullable|numeric|min:0',
            'brackets.*.rate'               => 'required|numeric|min:0|max:100',
        ]);

        $cleanBrackets = collect($validated['brackets'])->map(function ($b) {
            return [
                'min'  => (float) $b['min'],
                'max'  => ($b['max'] === null || $b['max'] === '') ? null : (float) $b['max'],
                'rate' => (float) $b['rate'],
            ];
        })->values()->all();

        $setting = HotelSetting::current();
        DB::table('hotel_settings')->where('id', $setting->id)->update([
            'cnps_employee_rate'            => $validated['cnps_employee_rate'],
            'cnps_ceiling'                  => $validated['cnps_ceiling'],
            'cnps_employer_retirement_rate' => $validated['cnps_employer_retirement_rate'],
            'cnps_employer_pf_at_rate'      => $validated['cnps_employer_pf_at_rate'],
            'cnps_pf_at_ceiling'            => $validated['cnps_pf_at_ceiling'],
            'fdfp_rate'                     => $validated['fdfp_rate'],
            'its_ricf_per_part'             => $validated['its_ricf_per_part'],
            'its_brackets'                  => json_encode($cleanBrackets),
            'updated_at'                    => now(),
        ]);

        return back()->with('success', 'Paramètres fiscaux et sociaux (ITS, CNPS, FDFP) mis à jour avec succès.');
    }

    /**
     * Calcul officiel des cotisations sociales et fiscales (Législation Côte d'Ivoire - DGI & CNPS)
     * basé sur les taux configurés dans `hotel_settings`.
     */
    public static function calculateIvorianTaxes(float $grossSalary, float $fiscalParts = 1.0): array
    {
        $cfg = self::getPayrollTaxConfig();

        // 1. CNPS Retraite Part Salariale
        $cnpsBase     = min($grossSalary, $cfg['cnps_ceiling']);
        $cnpsEmployee = round($cnpsBase * ($cfg['cnps_employee_rate'] / 100), 0);

        // 2. ITS Brut (Barème progressif DGI Côte d'Ivoire sur salaire brut imposable)
        $itsBrut = 0.0;
        foreach ($cfg['its_brackets'] as $br) {
            $min  = (float) ($br['min'] ?? 0);
            $max  = ($br['max'] === null || $br['max'] === '') ? INF : (float) $br['max'];
            $rate = (float) ($br['rate'] ?? 0) / 100;

            if ($grossSalary > $min && $rate > 0) {
                $taxableSlice = min($grossSalary, $max) - $min;
                $itsBrut += $taxableSlice * $rate;
            }
        }

        // 3. Réduction d'Impôt pour Charges de Famille (RICF) selon le nombre de parts (1 à 5 parts)
        $parts  = max(1.0, min(5.0, $fiscalParts));
        $ricf   = ($parts - 1.0) * $cfg['its_ricf_per_part'];
        $itsNet = max(0, round($itsBrut - $ricf, 0));

        // 4. Charges Patronales (Employeur : FDFP + CNPS Patronale)
        $fdfpEmployer = round($grossSalary * ($cfg['fdfp_rate'] / 100), 0);
        $pfAtBase     = min($grossSalary, $cfg['cnps_pf_at_ceiling']);
        $cnpsEmployer = round(
            ($cnpsBase * ($cfg['cnps_employer_retirement_rate'] / 100)) +
            ($pfAtBase * ($cfg['cnps_employer_pf_at_rate'] / 100)),
            0
        );

        return [
            'cnps_employee' => $cnpsEmployee,
            'its_net'       => $itsNet,
            'fdfp_employer' => $fdfpEmployer,
            'cnps_employer' => $cnpsEmployer,
        ];
    }


}


