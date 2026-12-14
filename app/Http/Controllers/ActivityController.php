<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function index()
    {
        $hotelId = Auth::user()?->hotel_id;

        $activities = DB::table('hotel_activities')
            ->where('is_active', true)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $occupiedRooms = Room::where('status', 'occupied')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('number')
            ->get();

        $bookings = DB::table('activity_bookings')
            ->join('hotel_activities', 'activity_bookings.hotel_activity_id', '=', 'hotel_activities.id')
            ->leftJoin('rooms', 'activity_bookings.room_id', '=', 'rooms.id')
            ->when($hotelId, fn ($q) => $q->where('activity_bookings.hotel_id', $hotelId))
            ->select(
                'activity_bookings.*',
                'hotel_activities.name as activity_name',
                'hotel_activities.category as activity_category',
                'rooms.number as room_number'
            )
            ->orderByDesc('activity_bookings.created_at')
            ->limit(30)
            ->get();

        return view('activities.index', compact('activities', 'occupiedRooms', 'bookings'));
    }

    /**
     * Ajouter une nouvelle offre au catalogue (Spa, Piscine, Navette, Séminaire...)
     */
    public function storeCatalog(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id ?? 1;

        $validated = $request->validate([
            'category' => 'required|string|max:50',
            'name'     => 'required|string|max:191',
            'price'    => 'required|numeric|min:0',
            'unit'     => 'required|string|max:50',
        ]);

        DB::table('hotel_activities')->insert([
            'hotel_id'   => $hotelId,
            'category'   => $validated['category'],
            'name'       => $validated['name'],
            'price'      => $validated['price'],
            'unit'       => $validated['unit'],
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Prestation '{$validated['name']}' ajoutée au catalogue.");
    }

    /**
     * Enregistrer une vente ou réservation d'activité (Chambre ou Client Externe -> Caisse Encours)
     */
    public function storeBooking(Request $request)
    {
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'hotel_activity_id' => [
                'required',
                Rule::exists('hotel_activities', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'billing_mode' => 'required|in:direct,room',
            'room_id'      => [
                'required_if:billing_mode,room',
                'nullable',
                Rule::exists('rooms', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'client_name'    => 'nullable|string|max:191',
            'quantity'       => 'required|integer|min:1',
            'payment_method' => 'nullable|string|max:50',
            'notes'          => 'nullable|string|max:500',
        ]);

        $activity = DB::table('hotel_activities')
            ->where('id', $validated['hotel_activity_id'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->firstOrFail();

        $totalAmount = $activity->price * $validated['quantity'];
        $isDirect    = ($validated['billing_mode'] === 'direct');

        DB::table('activity_bookings')->insert([
            'hotel_id'          => $activity->hotel_id ?? $hotelId ?? 1,
            'hotel_activity_id' => $activity->id,
            'room_id'           => $isDirect ? null : $validated['room_id'],
            'client_name'       => $validated['client_name'] ?? ($isDirect ? 'Client Externe' : null),
            'quantity'          => $validated['quantity'],
            'unit_price'        => $activity->price,
            'total_amount'      => $totalAmount,
            'payment_status'    => 'unpaid',
            'notes'             => $validated['notes'] ?? null,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        if ($isDirect) {
            return redirect()->route('billing.index')
                ->with('success', "Prestation '{$activity->name}' envoyée en caisse (Encours) pour règlement Cash ou Carte/Mobile.");
        }

        return back()->with('success', "Prestation '{$activity->name}' imputée sur le compte de la chambre.");
    }

    public function updateCatalog(Request $request, $id)
    {
        $hotelId = Auth::user()?->hotel_id;

        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'name'     => 'required|string|max:191',
            'price'    => 'required|numeric|min:0',
            'unit'     => 'required|string|max:50',
        ]);

        DB::table('hotel_activities')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->update([
                'category'   => $validated['category'],
                'name'       => $validated['name'],
                'price'      => $validated['price'],
                'unit'       => $validated['unit'],
                'updated_at' => now(),
            ]);

        return back()->with('success', "La prestation « {$validated['name']} » a été mise à jour.");
    }

    public function destroyCatalog($id)
    {
        $hotelId = Auth::user()?->hotel_id;

        DB::table('hotel_activities')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->delete();

        return back()->with('success', "L'offre a été retirée du catalogue des activités.");
    }
}
