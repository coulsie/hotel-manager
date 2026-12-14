<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventInquiryController extends Controller
{
    public function index()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $inquiries = DB::table('event_inquiries')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderByRaw("FIELD(status, 'pending', 'contacted', 'confirmed', 'cancelled')")
            ->orderBy('event_date')
            ->get();

        $spaces = DB::table('conference_spaces')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('name')
            ->get();

        return view('admin.event-inquiries.index', compact('inquiries', 'spaces'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $request->validate([
            'status' => 'required|in:pending,contacted,confirmed,cancelled',
        ]);

        DB::table('event_inquiries')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->update([
                'status'     => $request->status,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Statut de la demande de devis mis à jour.');
    }

    public function destroy(int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        DB::table('event_inquiries')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->delete();

        return back()->with('success', 'Demande supprimée.');
    }

    public function saveQuote(Request $request, int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $validated = $request->validate([
            'room_rental_fee'       => 'nullable|numeric|min:0',
            'coffee_count'          => 'nullable|integer|min:0',
            'coffee_unit_price'     => 'nullable|numeric|min:0',
            'restaurant_count'      => 'nullable|integer|min:0',
            'restaurant_unit_price' => 'nullable|numeric|min:0',
            'package_count'         => 'nullable|integer|min:0',
            'package_unit_price'    => 'nullable|numeric|min:0',
            'equipment_fee'         => 'nullable|numeric|min:0',
            'admin_notes'           => 'nullable|string|max:1500',
        ]);

        $rental      = (float) ($validated['room_rental_fee'] ?? 0);

        $coffeeQty   = (int) ($validated['coffee_count'] ?? 0);
        $coffeePu    = (float) ($validated['coffee_unit_price'] ?? 0);
        $coffeeTot   = $coffeeQty * $coffeePu;

        $restoQty    = (int) ($validated['restaurant_count'] ?? 0);
        $restoPu     = (float) ($validated['restaurant_unit_price'] ?? 0);
        $restoTot    = $restoQty * $restoPu;

        $pkgQty      = (int) ($validated['package_count'] ?? 0);
        $pkgPu       = (float) ($validated['package_unit_price'] ?? 0);
        $pkgTot      = $pkgQty * $pkgPu;

        $equipment   = (float) ($validated['equipment_fee'] ?? 0);
        $grandTotal  = $rental + $coffeeTot + $restoTot + $pkgTot + $equipment;

        DB::table('event_inquiries')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->update([
                'room_rental_fee'       => $rental,
                'coffee_count'          => $coffeeQty,
                'coffee_unit_price'     => $coffeePu,
                'coffee_total'          => $coffeeTot,
                'restaurant_count'      => $restoQty,
                'restaurant_unit_price' => $restoPu,
                'restaurant_total'      => $restoTot,
                'package_count'         => $pkgQty,
                'package_unit_price'    => $pkgPu,
                'package_total'         => $pkgTot,
                'catering_fee'          => $coffeeTot + $restoTot,
                'equipment_fee'         => $equipment,
                'quoted_total'          => $grandTotal,
                'admin_notes'           => $validated['admin_notes'] ?? null,
                'status'                => 'contacted',
                'quoted_at'             => now(),
                'updated_at'            => now(),
            ]);

        return back()->with('success', 'Devis détaillé (' . number_format($grandTotal, 0, ',', ' ') . ' F CFA) enregistré avec succès.');
    }

    public function printQuote(int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $inquiry = DB::table('event_inquiries')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->firstOrFail();

        return view('admin.event-inquiries.print', compact('inquiry'));
    }

    public function convertToSpaceBooking(Request $request, int $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $inquiry = DB::table('event_inquiries')
            ->where('id', $id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->firstOrFail();

        $validated = $request->validate([
            'space_id' => [
                'required',
                'integer',
                \Illuminate\Validation\Rule::exists('conference_spaces', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'start_time'     => 'required|date_format:H:i',
            'end_time'       => 'required|date_format:H:i|after:start_time',
            'pricing_type'   => 'required|in:hourly,half_day,full_day',
            'amount_paid'    => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
        ], [
            'end_time.after' => "L'heure de fin doit être postérieure à l'heure de début.",
        ]);

        $space = DB::table('conference_spaces')
            ->where('id', $validated['space_id'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->firstOrFail();

        // 1. Vérifier la disponibilité du créneau (salles privatives vs coworking) sur cet hôtel
        $overlappingBookings = DB::table('space_bookings')
            ->where('space_id', $space->id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->where('booking_date', $inquiry->event_date)
            ->where('status', '!=', 'cancelled')
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->get();

        if ($space->category === 'coworking') {
            $usedSeats = $overlappingBookings->sum('attendees');
            $remaining = max(0, (int) $space->capacity - (int) $usedSeats);
            if ((int) $inquiry->guests_count > $remaining) {
                return back()->with('error', "Capacité coworking insuffisante : il ne reste que {$remaining} poste(s) libre(s).");
            }
        } else {
            if ($overlappingBookings->count() > 0) {
                return back()->with('error', "Conflit horaire : la salle « {$space->name} » est déjà réservée sur ce créneau le " . \Carbon\Carbon::parse($inquiry->event_date)->format('d/m/Y') . ".");
            }
        }

        $total      = (float) ($inquiry->quoted_total ?? 0);
        $amountPaid = (float) ($validated['amount_paid'] ?? 0);

        if ($amountPaid > $total && $total > 0) {
            return back()->with('error', "L'acompte encaissé ne peut pas dépasser le montant total du devis (" . number_format($total, 0, ',', ' ') . " F CFA).");
        }

        $paymentStatus = 'unpaid';
        if ($total > 0 && $amountPaid >= $total) {
            $paymentStatus = 'paid';
        } elseif ($amountPaid > 0) {
            $paymentStatus = 'partial';
        }

        $clientLabel = $inquiry->full_name . (!empty($inquiry->company_name) ? " ({$inquiry->company_name})" : '');
        $refDevis    = 'DEV-' . str_pad($inquiry->id, 4, '0', STR_PAD_LEFT);

        $detailsNotes = "Devis {$refDevis} | "
            . "Salle: " . number_format($inquiry->room_rental_fee ?? 0, 0, ',', ' ') . "F | "
            . "Forfait: " . number_format($inquiry->package_total ?? 0, 0, ',', ' ') . "F | "
            . "Pause-café: " . number_format($inquiry->coffee_total ?? 0, 0, ',', ' ') . "F | "
            . "Resto: " . number_format($inquiry->restaurant_total ?? 0, 0, ',', ' ') . "F | "
            . "Matériel: " . number_format($inquiry->equipment_fee ?? 0, 0, ',', ' ') . "F"
            . (!empty($inquiry->admin_notes) ? " — {$inquiry->admin_notes}" : '');

        $targetHotelId = $inquiry->hotel_id ?? $hotelId ?? 1;

        /** @var \App\Models\Billing|null $billing */
        $billing = DB::transaction(function () use ($inquiry, $validated, $space, $clientLabel, $total, $amountPaid, $paymentStatus, $detailsNotes, $targetHotelId) {
            $spaceBookingId = DB::table('space_bookings')->insertGetId([
                'hotel_id'       => $targetHotelId,
                'space_id'       => $validated['space_id'],
                'client_name'    => $clientLabel,
                'client_phone'   => $inquiry->phone,
                'booking_date'   => $inquiry->event_date,
                'start_time'     => $validated['start_time'],
                'end_time'       => $validated['end_time'],
                'pricing_type'   => $validated['pricing_type'],
                'attendees'      => $inquiry->guests_count,
                'total_amount'   => $total,
                'amount_paid'    => $amountPaid,
                'payment_status' => $paymentStatus,
                'status'         => 'confirmed',
                'notes'          => $detailsNotes,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            DB::table('event_inquiries')->where('id', $inquiry->id)->update([
                'status'     => 'confirmed',
                'updated_at' => now(),
            ]);

            // Écriture comptable automatique dans Billing liée à space_booking_id (Grand Livre & Rapport Z)
            if ($amountPaid > 0) {
                $serviceType = ($space->category === 'coworking') ? 'coworking' : 'seminaire';
                return \App\Models\Billing::create([
                    'hotel_id'         => $targetHotelId,
                    'receipt_number'   => \App\Models\Billing::generateReceiptNumber(),
                    'room_id'          => null,
                    'space_booking_id' => $spaceBookingId,
                    'service_type'     => $serviceType,
                    'amount_paid'      => $amountPaid,
                    'payment_method'   => $validated['payment_method'] ?? 'cash',
                    'status'           => 'completed',
                ]);
            }

            return null;
        });

        if ($billing) {
            return redirect()->route('conferences.index')
                ->with('success', "Devis {$refDevis} converti en réservation confirmée sur « {$space->name} » et acompte encaissé (Reçu n° {$billing->receipt_number}).")
                ->with('print_billing_id', $billing->id);
        }

        return redirect()->route('conferences.index')
            ->with('success', "Le devis {$refDevis} de {$inquiry->full_name} a été converti en réservation confirmée sur « {$space->name} » !");
    }



}
