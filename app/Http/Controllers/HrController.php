<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class HrController extends Controller
{
    public function index(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id;

        // Assurer que les comptes users et housekeepers sont synchronisés dans `employees`
        app(PayrollController::class)->index($request);

        $weekStart = $request->filled('week_start')
            ? Carbon::parse($request->input('week_start'))->startOfWeek()
            : Carbon::now()->startOfWeek();

        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $days[] = $weekStart->copy()->addDays($i);
        }
        $weekEnd = $weekStart->copy()->addDays(6);

        // 1. Liste complète du personnel actif de CET hôtel (`employees`)
        $staff = DB::table('employees')
            ->where('is_active', true)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('department')
            ->orderBy('full_name')
            ->get();

        $userToEmpMap = $staff->whereNotNull('user_id')->pluck('id', 'user_id');

        // 2. Quarts de travail planifiés sur la semaine affichée (isolés par hôtel)
        $shiftsRaw = DB::table('staff_shifts')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereBetween('shift_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->get()
            ->map(function ($s) use ($userToEmpMap) {
                $s->resolved_emp_id = $s->employee_id ?? ($userToEmpMap[$s->user_id] ?? null);
                return $s;
            })
            ->filter(fn ($s) => !empty($s->resolved_emp_id));

        $shifts = $shiftsRaw->groupBy(fn ($s) => $s->resolved_emp_id . '_' . $s->shift_date);

        // 3. Pointages d'aujourd'hui (isolés par hôtel)
        $today = Carbon::today()->toDateString();
        $todayAttendances = DB::table('staff_attendances')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereDate('work_date', $today)
            ->get()
            ->map(function ($a) use ($userToEmpMap) {
                $a->resolved_emp_id = $a->employee_id ?? ($userToEmpMap[$a->user_id] ?? null);
                return $a;
            })
            ->filter(fn ($a) => !empty($a->resolved_emp_id))
            ->keyBy('resolved_emp_id');

        // 4. Avances sur salaire du mois en cours (isolées par hôtel)
        $monthAdvances = DB::table('staff_advances')
            ->leftJoin('employees', 'staff_advances.employee_id', '=', 'employees.id')
            ->leftJoin('users', 'staff_advances.user_id', '=', 'users.id')
            ->when($hotelId, fn ($q) => $q->where('staff_advances.hotel_id', $hotelId))
            ->whereMonth('staff_advances.advance_date', Carbon::now()->month)
            ->whereYear('staff_advances.advance_date', Carbon::now()->year)
            ->select(
                'staff_advances.*',
                DB::raw('COALESCE(employees.full_name, users.name) as employee_name')
            )
            ->orderByDesc('staff_advances.advance_date')
            ->orderByDesc('staff_advances.id')
            ->get();

        $totalMonthAdvances = (float) $monthAdvances->sum('amount');

        return view('hr.index', compact(
            'staff',
            'days',
            'weekStart',
            'shifts',
            'todayAttendances',
            'monthAdvances',
            'totalMonthAdvances'
        ));
    }

    /**
     * Planifier un quart de travail (Shift) pour n'importe quel salarié (`employees`).
     */
    public function storeShift(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'employee_id' => [
                'required',
                Rule::exists('employees', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'department' => 'required|string|max:80',
            'shift_date' => 'required|date',
            'shift_type' => 'required|in:matin,soir,nuit,journee',
        ]);

        $employee = DB::table('employees')
            ->where('id', $validated['employee_id'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->firstOrFail();

        $hoursMap = [
            'matin'   => '07h00 - 15h00',
            'soir'    => '15h00 - 23h00',
            'nuit'    => '23h00 - 07h00',
            'journee' => '08h00 - 17h00',
        ];

        DB::table('staff_shifts')->updateOrInsert(
            [
                'hotel_id'    => $employee->hotel_id ?? $hotelId ?? 1,
                'employee_id' => $employee->id,
                'shift_date'  => $validated['shift_date'],
            ],
            [
                'user_id'     => $employee->user_id ?? null,
                'department'  => $validated['department'],
                'shift_type'  => $validated['shift_type'],
                'hours_label' => $hoursMap[$validated['shift_type']],
                'updated_at'  => now(),
                'created_at'  => now(),
            ]
        );

        return back()->with('success', "Quart de travail planifié pour {$employee->full_name}.");
    }

      /**
     * Enregistrer le pointage du jour (Présent, Retard, Absent, Repos) pour tout salarié.
     */
    public function storeAttendance(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'employee_id' => [
                'required',
                Rule::exists('employees', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'status'    => 'required|in:present,late,absent,off',
            'clock_in'  => 'nullable',
            'clock_out' => 'nullable',
            'note'      => 'nullable|string|max:255',
        ]);

        $employee = DB::table('employees')
            ->where('id', $validated['employee_id'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->firstOrFail();

        $today        = Carbon::today()->toDateString();
        $targetHotelId = $employee->hotel_id ?? $hotelId ?? 1;

        DB::table('staff_attendances')->updateOrInsert(
            [
                'hotel_id'    => $targetHotelId,
                'employee_id' => $employee->id,
                'work_date'   => $today,
            ],
            [
                'user_id'    => $employee->user_id ?? null,
                'status'     => $validated['status'],
                'clock_in'   => in_array($validated['status'], ['present', 'late'])
                    ? ($validated['clock_in'] ?? now()->format('H:i'))
                    : null,
                'clock_out'  => $validated['clock_out'] ?? null,
                'note'       => $validated['note'] ?? null,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return back()->with('success', "Pointage enregistré pour {$employee->full_name}.");
    }

    /**
     * Accorder une avance sur salaire à tout salarié (et générer la sortie de caisse dans expenses).
     */
    public function storeAdvance(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'employee_id' => [
                'required',
                Rule::exists('employees', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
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
            DB::table('staff_advances')->insert([
                'hotel_id'       => $targetHotelId,
                'employee_id'    => $employee->id,
                'user_id'        => $employee->user_id ?? null,
                'amount'         => $validated['amount'],
                'advance_date'   => $validated['advance_date'],
                'payment_method' => $validated['payment_method'],
                'reason'         => $validated['reason'] ?? 'Acompte sur salaire',
                'approved_by'    => Auth::id(),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            $datePrefix    = Carbon::parse($validated['advance_date'])->format('Ymd');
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
                'user_id'        => Auth::id(),
                'expense_date'   => $validated['advance_date'],
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        });

        return back()->with('success', "Acompte de " . number_format($validated['amount'], 0, ',', ' ') . " F enregistré pour {$employee->full_name} et déduit de la caisse.");
    }

}
