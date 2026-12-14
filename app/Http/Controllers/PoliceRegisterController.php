<?php

namespace App\Http\Controllers;

use App\Models\HotelSetting;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliceRegisterController extends Controller
{
    /**
     * Livre de Police Réglementaire des Voyageurs (Côte d'Ivoire - DST / Sûreté Nationale).
     */
    public function index(Request $request)
    {
        $hotelId  = Auth::user()?->hotel_id;
        $dateFrom = $request->input('date_from', today()->toDateString());
        $dateTo   = $request->input('date_to', today()->toDateString());
        $status   = $request->input('status', 'all'); // all, in_house, arrivals, departures
        $search   = trim((string) $request->input('q', ''));

        $query = Reservation::with(['customer', 'room'])
            ->when($hotelId, fn ($q) => $q->where('reservations.hotel_id', $hotelId))
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out']);

        if ($status === 'in_house') {
            // Clients actuellement présents à l'hôtel
            $query->where('status', 'checked_in');
        } elseif ($status === 'arrivals') {
            $query->whereBetween('check_in_date', [$dateFrom, $dateTo]);
        } elseif ($status === 'departures') {
            $query->whereBetween('check_out_date', [$dateFrom, $dateTo]);
        } else {
            // Tous les séjours actifs ou démarrés sur la période
            $query->where(function ($q) use ($dateFrom, $dateTo) {
                $q->whereBetween('check_in_date', [$dateFrom, $dateTo])
                  ->orWhereBetween('check_out_date', [$dateFrom, $dateTo])
                  ->orWhere(function ($sub) use ($dateFrom, $dateTo) {
                      $sub->where('check_in_date', '<=', $dateFrom)
                          ->where('check_out_date', '>=', $dateTo);
                  });
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('customer', function ($c) use ($search) {
                    $c->where('full_name', 'like', "%{$search}%")
                      ->orWhere('id_card_number', 'like', "%{$search}%")
                      ->orWhere('nationality', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                })->orWhereHas('room', function ($r) use ($search) {
                    $r->where('number', 'like', "%{$search}%");
                });
            });
        }

        $entries = $query->orderBy('check_in_date')->orderBy('id')->get();

        $stats = [
            'total_entries' => $entries->count(),
            'in_house'      => $entries->where('status', 'checked_in')->count(),
            'ivorian'       => $entries->filter(fn ($e) => str_contains(mb_strtolower((string) ($e->customer->nationality ?? 'ivoirienne')), 'ivoir'))->count(),
            'foreign'       => $entries->filter(fn ($e) => !str_contains(mb_strtolower((string) ($e->customer->nationality ?? 'ivoirienne')), 'ivoir'))->count(),
        ];

        $setting = HotelSetting::current();

        return view('police.register', compact(
            'entries',
            'stats',
            'dateFrom',
            'dateTo',
            'status',
            'search',
            'setting'
        ));
    }
}
