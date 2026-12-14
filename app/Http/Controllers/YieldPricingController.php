<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class YieldPricingController extends Controller
{
    public function index()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $rules = DB::table('pricing_rules')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderByDesc('priority')
            ->orderByDesc('id')
            ->get();

        $roomTypes = DB::table('rooms')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->select('type', DB::raw('MIN(price_per_night) as base_price'))
            ->groupBy('type')
            ->orderBy('base_price')
            ->get();

        $sampleBase = (float) ($roomTypes->first()->base_price ?? 45000);
        $sampleType = $roomTypes->first()->type ?? 'Standard';

        $todayPreview = self::computeStayPricing(
            $sampleBase,
            $sampleType,
            today()->toDateString(),
            today()->addDay()->toDateString(),
            $hotelId
        );

        $nextFriday = Carbon::now()->next(Carbon::FRIDAY);
        $weekendPreview = self::computeStayPricing(
            $sampleBase,
            $sampleType,
            $nextFriday->toDateString(),
            $nextFriday->copy()->addDays(2)->toDateString(),
            $hotelId
        );

        return view('pricing.index', compact(
            'rules',
            'roomTypes',
            'todayPreview',
            'weekendPreview'
        ));
    }

    public function store(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id ?? 1;

        $validated = $request->validate([
            'name'             => 'required|string|max:191',
            'rule_type'        => 'required|in:weekend,season,event,promo',
            'room_type'        => 'nullable|string|max:100',
            'start_date'       => 'nullable|date',
            'end_date'         => 'nullable|date|after_or_equal:start_date',
            'days_of_week'     => 'nullable|array',
            'adjustment_type'  => 'required|in:percent,fixed',
            'adjustment_value' => 'required|numeric',
            'priority'         => 'nullable|integer|min:1|max:100',
        ]);

        $daysStr = !empty($validated['days_of_week'])
            ? implode(',', array_map('intval', $validated['days_of_week']))
            : null;

        DB::table('pricing_rules')->insert([
            'hotel_id'         => $hotelId,
            'name'             => $validated['name'],
            'rule_type'        => $validated['rule_type'],
            'room_type'        => $validated['room_type'] ?: null,
            'start_date'       => $validated['start_date'] ?? null,
            'end_date'         => $validated['end_date'] ?? null,
            'days_of_week'     => $daysStr,
            'adjustment_type'  => $validated['adjustment_type'],
            'adjustment_value' => $validated['adjustment_value'],
            'priority'         => $validated['priority'] ?? 10,
            'is_active'        => true,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return back()->with('success', "Règle tarifaire « {$validated['name']} » enregistrée avec succès.");
    }

    public function toggle(int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $rule = DB::table('pricing_rules')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->first();

        if ($rule) {
            DB::table('pricing_rules')
                ->where('id', $id)
                ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->update([
                    'is_active'  => !$rule->is_active,
                    'updated_at' => now(),
                ]);
        }

        return back()->with('success', 'Statut de la règle tarifaire mis à jour.');
    }

    public function destroy(int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        DB::table('pricing_rules')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->delete();

        return back()->with('success', 'Règle tarifaire supprimée.');
    }

    /**
     * Calcule le tarif dynamique total d'un séjour nuit par nuit selon les règles actives de l'hôtel.
     */
    public static function computeStayPricing(float $basePricePerNight, ?string $roomType, string $checkIn, string $checkOut, ?int $hotelId = null): array
    {
        $resolvedHotelId = $hotelId ?? \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $start  = Carbon::parse($checkIn)->startOfDay();
        $end    = Carbon::parse($checkOut)->startOfDay();
        $nights = max(1, $start->diffInDays($end));

        $activeRules = DB::table('pricing_rules')
            ->where('is_active', true)
            ->when($resolvedHotelId, fn ($q) => $q->where('hotel_id', $resolvedHotelId))
            ->orderByDesc('priority')
            ->get();

        $dynamicTotal = 0.0;
        $appliedNames = [];

        for ($i = 0; $i < $nights; $i++) {
            $currentDate = $start->copy()->addDays($i);
            $dateStr     = $currentDate->toDateString();
            $dayOfWeek   = (string) $currentDate->dayOfWeek;
            $nightRate   = $basePricePerNight;

            foreach ($activeRules as $rule) {
                if (!empty($rule->room_type) && strcasecmp($rule->room_type, (string) $roomType) !== 0) {
                    continue;
                }
                if (!empty($rule->start_date) && $dateStr < $rule->start_date) {
                    continue;
                }
                if (!empty($rule->end_date) && $dateStr > $rule->end_date) {
                    continue;
                }
                if (!empty($rule->days_of_week)) {
                    $allowedDays = explode(',', $rule->days_of_week);
                    if (!in_array($dayOfWeek, $allowedDays, true)) {
                        continue;
                    }
                }

                if ($rule->adjustment_type === 'percent') {
                    $nightRate += $nightRate * ((float) $rule->adjustment_value / 100);
                } else {
                    $nightRate += (float) $rule->adjustment_value;
                }

                $appliedNames[$rule->name] = true;
            }

            $dynamicTotal += max(0, round($nightRate, 0));
        }

        return [
            'nights'        => $nights,
            'base_total'    => $basePricePerNight * $nights,
            'dynamic_total' => $dynamicTotal,
            'applied_rules' => array_keys($appliedNames),
        ];
    }
}

