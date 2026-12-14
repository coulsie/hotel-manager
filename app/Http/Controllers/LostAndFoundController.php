<?php

namespace App\Http\Controllers;

use App\Models\HotelSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class LostAndFoundController extends Controller
{
       public function index(Request $request)
    {
        $hotelId      = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        $typeFilter   = $request->input('type');   // lost_item | luggage
        $statusFilter = $request->input('status'); // stored | returned
        $search       = $request->input('search');

        $query = DB::table('lost_and_founds')
            ->when($hotelId, fn($q) => $q->where('lost_and_founds.hotel_id', $hotelId))
            ->leftJoin('rooms', 'lost_and_founds.room_id', '=', 'rooms.id')
            ->select('lost_and_founds.*', 'rooms.number as room_number');

        if (!empty($typeFilter)) {
            $query->where('lost_and_founds.record_type', $typeFilter);
        }
        if (!empty($statusFilter)) {
            $query->where('lost_and_founds.status', $statusFilter);
        }
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('lost_and_founds.ticket_number', 'LIKE', "%{$search}%")
                    ->orWhere('lost_and_founds.item_name', 'LIKE', "%{$search}%")
                    ->orWhere('lost_and_founds.guest_name', 'LIKE', "%{$search}%")
                    ->orWhere('lost_and_founds.guest_phone', 'LIKE', "%{$search}%");
            });
        }

        $records = $query->orderByRaw("FIELD(lost_and_founds.status, 'stored', 'returned', 'donated')")
            ->orderByDesc('lost_and_founds.id')
            ->get();

        $rooms = DB::table('rooms')
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('number')
            ->get();

        $customers = DB::table('customers')
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('full_name')
            ->get();

        $stats = [
            'stored_items'   => DB::table('lost_and_founds')->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))->where('record_type', 'lost_item')->where('status', 'stored')->count(),
            'stored_luggage' => DB::table('lost_and_founds')->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))->where('record_type', 'luggage')->where('status', 'stored')->count(),
            'returned_total' => DB::table('lost_and_founds')->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))->where('status', 'returned')->count(),
        ];

        return view('concierge.lost_found', compact(
            'records',
            'rooms',
            'customers',
            'stats',
            'typeFilter',
            'statusFilter',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id ?? 1;

        $validated = $request->validate([
            'record_type'    => 'required|in:lost_item,luggage',
            'item_name'      => 'required|string|max:191',
            'description'    => 'nullable|string|max:1000',
            'baggage_count'  => 'nullable|integer|min:1|max:50',
            'room_id'        => 'nullable|exists:rooms,id',
            'location_found' => 'nullable|string|max:150',
            'customer_id'    => 'nullable|exists:customers,id',
            'guest_name'     => 'nullable|string|max:191',
            'guest_phone'    => 'nullable|string|max:50',
            'guest_email'    => 'nullable|email|max:191',
            'found_by'       => 'nullable|string|max:150',
            'photo'          => 'nullable|image|max:4096',
        ]);

        // Pré-remplir depuis la fiche client si sélectionné
        $guestName  = $validated['guest_name'] ?? null;
        $guestPhone = $validated['guest_phone'] ?? null;
        $guestEmail = $validated['guest_email'] ?? null;

        if (!empty($validated['customer_id'])) {
            $cust = DB::table('customers')
                ->where('id', $validated['customer_id'])
                ->where('hotel_id', $hotelId)
                ->first();
            if ($cust) {
                $guestName  = $guestName ?: $cust->full_name;
                $guestPhone = $guestPhone ?: $cust->phone;
                $guestEmail = $guestEmail ?: ($cust->email ?? null);
            }
        }

        // Si une chambre est choisie et aucun client renseigné, chercher le dernier occupant
        if (!empty($validated['room_id']) && empty($guestName)) {
            $lastRes = DB::table('reservations')
                ->join('customers', 'reservations.customer_id', '=', 'customers.id')
                ->where('reservations.room_id', $validated['room_id'])
                ->where('reservations.hotel_id', $hotelId)
                ->whereIn('reservations.status', ['checked_in', 'checked_out', 'completed'])
                ->orderByDesc('reservations.id')
                ->select('customers.id as cust_id', 'customers.full_name', 'customers.phone', 'customers.email')
                ->first();

            if ($lastRes) {
                $validated['customer_id'] = $lastRes->cust_id;
                $guestName  = $lastRes->full_name;
                $guestPhone = $guestPhone ?: $lastRes->phone;
                $guestEmail = $guestEmail ?: ($lastRes->email ?? null);
            }
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('lost-and-found', 'public');
        }

        $prefix       = $validated['record_type'] === 'luggage' ? 'BAG' : 'OT';
        $countToday   = DB::table('lost_and_founds')->where('hotel_id', $hotelId)->whereDate('created_at', today())->count() + 1;
        $ticketNumber = $prefix . '-' . now()->format('Ymd') . '-' . str_pad((string) $countToday, 3, '0', STR_PAD_LEFT);

        $id = DB::table('lost_and_founds')->insertGetId([
            'hotel_id'       => $hotelId,
            'ticket_number'  => $ticketNumber,
            'record_type'    => $validated['record_type'],
            'item_name'      => $validated['item_name'],
            'description'    => $validated['description'] ?? null,
            'baggage_count'  => $validated['baggage_count'] ?? 1,
            'room_id'        => $validated['room_id'] ?? null,
            'location_found' => $validated['location_found'] ?? ($validated['record_type'] === 'luggage' ? 'Bagagerie Réception' : null),
            'customer_id'    => $validated['customer_id'] ?? null,
            'guest_name'     => $guestName,
            'guest_phone'    => $guestPhone,
            'guest_email'    => $guestEmail,
            'found_by'       => $validated['found_by'] ?? Auth::user()?->name,
            'photo_path'     => $photoPath,
            'status'         => 'stored',
            'found_at'       => now(),
            'handled_by'     => Auth::id(),
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // Notification automatique par email si un objet oublié appartient à un client avec email
        if ($validated['record_type'] === 'lost_item' && !empty($guestEmail)) {
            try {
                $hotelName = HotelSetting::current()?->hotel_name ?? 'Hotel Manager';
                $hotelTel  = HotelSetting::current()?->phone ?? '';
                $body = "Bonjour {$guestName},\n\n"
                    . "Nos équipes ont retrouvé un objet pouvant vous appartenir lors du contrôle de votre chambre/espace :\n"
                    . "• Référence : {$ticketNumber}\n"
                    . "• Objet : {$validated['item_name']}\n\n"
                    . "Cet objet est précieusement conservé à la réception de {$hotelName} ({$hotelTel}). Vous pouvez passer le récupérer muni d'une pièce d'identité.\n\n"
                    . "Cordialement,\nLa Réception — {$hotelName}";

                Mail::raw($body, function ($m) use ($guestEmail, $guestName, $hotelName, $ticketNumber) {
                    $m->to($guestEmail, $guestName)->subject("[{$hotelName}] Objet retrouvé — Réf. {$ticketNumber}");
                });
            } catch (\Throwable $e) {
                // Ne pas bloquer l'enregistrement si SMTP indisponible
            }
        }

        return back()
            ->with('success', "Dossier enregistré sous le ticket {$ticketNumber}.")
            ->with('print_ticket_id', $id);
    }

    public function markReturned(Request $request, int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $validated = $request->validate([
            'returned_to_name'    => 'required|string|max:191',
            'returned_to_id_card' => 'nullable|string|max:100',
        ]);

        DB::table('lost_and_founds')
            ->where('id', $id)
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->update([
                'status'              => 'returned',
                'returned_at'         => now(),
                'returned_to_name'    => $validated['returned_to_name'],
                'returned_to_id_card' => $validated['returned_to_id_card'] ?? null,
                'updated_at'          => now(),
            ]);

        return back()
            ->with('success', "Restitution enregistrée pour {$validated['returned_to_name']}.")
            ->with('print_ticket_id', $id);
    }

    public function printTicket(int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $record = DB::table('lost_and_founds')
            ->leftJoin('rooms', 'lost_and_founds.room_id', '=', 'rooms.id')
            ->where('lost_and_founds.id', $id)
            ->when($hotelId, fn($q) => $q->where('lost_and_founds.hotel_id', $hotelId))
            ->select('lost_and_founds.*', 'rooms.number as room_number')
            ->first();

        abort_if(!$record, 404);

        $setting = HotelSetting::current();

        return view('concierge.lost_found_ticket', compact('record', 'setting'));
    }

}
