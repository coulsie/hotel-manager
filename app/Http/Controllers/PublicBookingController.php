<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Customer;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class PublicBookingController extends Controller
{
    /**
     * Afficher la vitrine publique de réservation en ligne.
     */
    public function index(Request $request)
    {
        $checkIn  = $request->input('check_in_date', Carbon::tomorrow()->toDateString());
        $checkOut = $request->input('check_out_date', Carbon::tomorrow()->addDay()->toDateString());

        // Sécuriser l'ordre des dates
        if (Carbon::parse($checkOut)->lte(Carbon::parse($checkIn))) {
            $checkOut = Carbon::parse($checkIn)->addDay()->toDateString();
        }

        $nights = max(1, Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut)));

        // Chambres déjà réservées sur ce créneau (chevauchement de dates)
        $bookedRoomIds = Reservation::whereNotIn('status', ['cancelled', 'checked_out', 'completed'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in_date', '<', $checkOut)
                    ->where('check_out_date', '>', $checkIn);
            })
            ->pluck('room_id');

        // Chambres disponibles
        $query = Room::whereNotIn('id', $bookedRoomIds)
            ->where('status', '!=', 'maintenance');

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $availableRooms = $query->orderBy('price_per_night')->get();

        // Récupérer les photos de la galerie album depuis la base de données
        $galleryItems = DB::table('gallery_items')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        
        // Récupérer les spectacles à venir non archivés (avec relations venue et tickets)
        $upcomingEvents = \App\Models\Event::with(['venue', 'tickets'])
            ->where('is_archived', false)
            ->where('performance_date', '>=', now()->startOfDay())
            ->orderBy('performance_date', 'asc')
            ->get();


        return view('public.booking', compact(
            'availableRooms',
            'checkIn',
            'checkOut',
            'nights',
            'galleryItems',
            'upcomingEvents'
        ));
    }


    /**
     * Enregistrer une réservation en ligne depuis le site web.
     */
       
       public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'          => 'required|exists:rooms,id',
            'check_in_date'    => 'required|date|after_or_equal:today',
            'check_out_date'   => 'required|date|after:check_in_date',
            'full_name'        => 'required|string|max:191',
            'phone'            => 'required|string|max:191',
            'email'            => 'nullable|email|max:255',
            'nationality'      => 'nullable|string|max:255',
            'provenance'       => 'nullable|string|max:255',
            'destination'      => 'nullable|string|max:255',
            'special_requests' => 'nullable|string|max:1000',
            'payment_option'   => 'required|in:on_arrival,mobile_money',
            'momo_operator'    => 'nullable|required_if:payment_option,mobile_money|string|max:50',
            'momo_reference'   => 'nullable|required_if:payment_option,mobile_money|string|max:100',
        ], [
            'momo_operator.required_if'  => 'Veuillez sélectionner votre opérateur Mobile Money (Wave, Orange, MTN ou Moov).',
            'momo_reference.required_if' => 'Veuillez saisir la référence / ID de votre transfert Mobile Money.',
        ]);

        // 1. Vérifier à nouveau que la chambre est toujours libre sur ces dates
        $isTaken = Reservation::where('room_id', $validated['room_id'])
            ->whereNotIn('status', ['cancelled', 'checked_out', 'completed'])
            ->where(function ($q) use ($validated) {
                $q->where('check_in_date', '<', $validated['check_out_date'])
                  ->where('check_out_date', '>', $validated['check_in_date']);
            })
            ->exists();

        if ($isTaken) {
            return back()->withInput()->with('error', 'Désolé, cette chambre vient d\'être réservée sur ces dates. Veuillez en choisir une autre.');
        }

        $room = Room::findOrFail($validated['room_id']);

        // 2. Calcul du tarif dynamique (Yield Management : week-end, haute saison, événements)
        $pricing = \App\Http\Controllers\YieldPricingController::computeStayPricing(
            (float) $room->price_per_night,
            $room->type,
            $validated['check_in_date'],
            $validated['check_out_date']
        );

        $nights      = $pricing['nights'];
        $totalAmount = $pricing['dynamic_total'];

        // 3. Calcul de l'acompte Mobile Money (1ère nuit dynamique) ou paiement à l'arrivée
        $depositPaid = 0.00;
        $paymentNote = 'Règlement prévu à l\'arrivée (Site Web)';

        if ($validated['payment_option'] === 'mobile_money') {
            $depositPaid = round($totalAmount / $nights, 0);
            $paymentNote = sprintf(
                'Acompte Mobile Money (%s) : %s F CFA • Réf Tx : %s',
                $validated['momo_operator'],
                number_format($depositPaid, 0, ',', ' '),
                strtoupper(trim($validated['momo_reference']))
            );
        }

        $reservation = DB::transaction(function () use ($validated, $room, $nights, $totalAmount, $depositPaid, $paymentNote) {
            // 4. Retrouver le client ou créer une nouvelle fiche
            $cleanPhone = preg_replace('/\s+/', '', trim($validated['phone']));
            $cleanName  = trim($validated['full_name']);

            $customer = Customer::where('full_name', $cleanName)
                ->where(function ($q) use ($validated, $cleanPhone) {
                    $q->where('phone', $validated['phone'])
                      ->orWhereRaw("REPLACE(phone, ' ', '') = ?", [$cleanPhone]);
                })
                ->first();

            $finalTotal = $totalAmount;

            if (!$customer) {
                $customerId = DB::table('customers')->insertGetId([
                    'full_name'   => $cleanName,
                    'phone'       => trim($validated['phone']),
                    'email'       => $validated['email'] ?? null,
                    'nationality' => $validated['nationality'] ?? 'Ivoirienne',
                    'vip_level'   => 'standard',
                    'id_type'     => 'CNI',
                    'address'     => $validated['provenance'] ?? null,
                    'notes'       => 'Client inscrit via réservation en ligne (Site Web)',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            } else {
                $customerId = $customer->id;

                // Appliquer la remise fidélité éventuelle du client
                if (!empty($customer->loyalty_discount) && (float) $customer->loyalty_discount > 0) {
                    $finalTotal = round($totalAmount * (1 - ((float) $customer->loyalty_discount / 100)), 0);
                }

                // Mise à niveau automatique de la fidélité (Silver / Gold / Platinum)
                $stats = Reservation::where('customer_id', $customerId)
                    ->where('status', '!=', 'cancelled')
                    ->selectRaw('COALESCE(SUM(nights), 0) as nights, COALESCE(SUM(total_amount), 0) as spent')
                    ->first();

                $cumNights = (int) ($stats->nights ?? 0) + $nights;
                $cumSpent  = (float) ($stats->spent ?? 0) + $finalTotal;

                $tier = match (true) {
                    $cumNights >= 30 || $cumSpent >= 2500000 || in_array($customer->vip_level, ['platinum', 'vip']) => ['platinum', 15],
                    $cumNights >= 15 || $cumSpent >= 1000000 || $customer->vip_level === 'gold'                    => ['gold', 10],
                    $cumNights >= 5  || $cumSpent >= 300000  || in_array($customer->vip_level, ['silver', 'regular']) => ['silver', 5],
                    default                                                                                        => ['standard', 0],
                };

                DB::table('customers')->where('id', $customerId)->update([
                    'vip_level'        => $tier[0],
                    'loyalty_discount' => max((float) ($customer->loyalty_discount ?? 0), $tier[1]),
                    'updated_at'       => now(),
                ]);
            }

            $notes = trim(($validated['special_requests'] ?? '') . "\n" . $paymentNote);

            return Reservation::create([
                'customer_id'       => $customerId,
                'room_id'           => $room->id,
                'check_in_date'     => $validated['check_in_date'],
                'check_out_date'    => $validated['check_out_date'],
                'nights'            => $nights,
                'total_amount'      => $finalTotal,
                'deposit_paid'      => $depositPaid,
                'status'            => 'confirmed',
                'pre_checkin_token' => \Illuminate\Support\Str::random(40),
                'provenance'        => $validated['provenance'] ?? null,
                'destination'       => $validated['destination'] ?? null,
                'special_requests'  => $notes,
            ]);
        });
        return back()->with('booking_confirmed', [
            'reference'       => 'RES-' . str_pad((string) $reservation->id, 5, '0', STR_PAD_LEFT),
            'client'          => $validated['full_name'],
            'room'            => "Chambre {$room->number} ({$room->type})",
            'check_in'        => \Carbon\Carbon::parse($validated['check_in_date'])->format('d/m/Y'),
            'check_out'       => \Carbon\Carbon::parse($validated['check_out_date'])->format('d/m/Y'),
            'nights'          => $nights,
            'total'           => number_format((float) $reservation->total_amount, 0, ',', ' ') . ' F CFA',
            'pre_checkin_url' => route('pre_checkin.show', $reservation->pre_checkin_token),
        ]);
    }

    /**
     * Suivi de réservation en ligne par Référence (ex: RES-00005) + Téléphone.
     */
    public function manageBooking(Request $request)
    {
        $reservation = null;
        $searched = false;

        if ($request->isMethod('post') || ($request->filled('reference') && $request->filled('phone'))) {
            $searched = true;
            $validated = $request->validate([
                'reference' => 'required|string|max:30',
                'phone'     => 'required|string|max:50',
            ]);

            // Extraire l'ID numérique depuis "RES-00005" ou "5"
            $resId = (int) preg_replace('/[^0-9]/', '', $validated['reference']);
            $cleanPhone = preg_replace('/\s+/', '', trim($validated['phone']));

            if ($resId > 0) {
                $candidate = Reservation::with(['customer', 'room'])->find($resId);
                if ($candidate && $candidate->customer) {
                    $dbPhone = preg_replace('/\s+/', '', (string) $candidate->customer->phone);
                    if ($dbPhone === $cleanPhone || str_ends_with($dbPhone, substr($cleanPhone, -8))) {
                        $reservation = $candidate;
                    }
                }
            }
        }

        return view('public.manage-booking', compact('reservation', 'searched'));
    }

    /**
     * Annulation d'une réservation confirmée par le client avant son check-in.
     */
    public function cancelBooking(Request $request, int $id)
    {
        $request->validate([
            'phone' => 'required|string|max:50',
        ]);

        $reservation = Reservation::with('customer')->findOrFail($id);
        $cleanPhone = preg_replace('/\s+/', '', trim($request->phone));
        $dbPhone = preg_replace('/\s+/', '', (string) ($reservation->customer->phone ?? ''));

        if ($dbPhone !== $cleanPhone && !str_ends_with($dbPhone, substr($cleanPhone, -8))) {
            return back()->with('error', 'Numéro de téléphone invalide pour annuler cette réservation.');
        }

        if ($reservation->status !== 'confirmed') {
            return back()->with('error', 'Seules les réservations en attente d\'arrivée (Confirmées) peuvent être annulées en ligne.');
        }

        $reservation->update([
            'status'           => 'cancelled',
            'special_requests' => trim(($reservation->special_requests ?? '') . ' [Annulée en ligne par le client le ' . now()->format('d/m/Y H:i') . ']'),
        ]);

        return redirect()->route('public.booking.manage', [
            'reference' => 'RES-' . str_pad($reservation->id, 5, '0', STR_PAD_LEFT),
            'phone'     => $request->phone,
        ])->with('success', 'Votre réservation a bien été annulée.');
    }

    /**
     * Enregistrement d'une demande de devis pour Salles Pro / Coworking / Spectacles.
     */
    public function storeEventInquiry(Request $request)
    {
        $validated = $request->validate([
            'space_type'   => 'required|string|max:100',
            'event_date'   => 'required|date|after_or_equal:today',
            'guests_count' => 'required|integer|min:1|max:2000',
            'full_name'    => 'required|string|max:191',
            'phone'        => 'required|string|max:191',
            'email'        => 'nullable|email|max:255',
            'company_name' => 'nullable|string|max:191',
            'details'      => 'nullable|string|max:1000',
        ]);

        DB::table('event_inquiries')->insert([
            'space_type'   => $validated['space_type'],
            'event_date'   => $validated['event_date'],
            'guests_count' => $validated['guests_count'],
            'full_name'    => $validated['full_name'],
            'phone'        => $validated['phone'],
            'email'        => $validated['email'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'details'      => $validated['details'] ?? null,
            'status'       => 'pending',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->route('public.booking.index')
            ->with('event_sent', 'Votre demande de devis pour « ' . $validated['space_type'] . ' » le ' . Carbon::parse($validated['event_date'])->format('d/m/Y') . ' a bien été transmise à notre service commercial. Nous vous recontacterons sous 2h.');
    }

    public function storeEventTicketBooking(Request $request)
    {
        $validated = $request->validate([
            'event_ticket_id' => 'required|integer|exists:event_tickets,id',
            'quantity'        => 'required|integer|min:1|max:20',
            'customer_name'   => 'required|string|max:191',
            'customer_phone'  => 'required|string|max:191',
            'customer_email'  => 'nullable|email|max:255',
            'payment_method'  => 'required|in:wave,orange_money,mtn_momo,moov_money',
            'momo_reference'  => 'required|string|max:100',
        ], [
            'momo_reference.required' => 'Veuillez saisir la référence / ID de votre transaction Mobile Money.',
        ]);

        $ticket = \App\Models\EventTicket::with('event.venue')->findOrFail($validated['event_ticket_id']);
        $qty    = (int) $validated['quantity'];

        if ($ticket->available_seats < $qty) {
            return back()->with('error', "Places insuffisantes : il ne reste que {$ticket->available_seats} place(s) disponible(s).");
        }

        $totalPaid = (float) $ticket->price * $qty;

        $billing = DB::transaction(function () use ($ticket, $qty, $totalPaid, $validated) {
            $lockedTicket = \App\Models\EventTicket::where('id', $ticket->id)->lockForUpdate()->first();
            if (!$lockedTicket || $lockedTicket->available_seats < $qty) {
                throw new \RuntimeException('Les dernières places viennent d\'être vendues.');
            }
            $lockedTicket->decrement('available_seats', $qty);

            // 1. Création du reçu comptable global
            $billing = \App\Models\Billing::create([
                'receipt_number'  => \App\Models\Billing::generateReceiptNumber(),
                'room_id'         => null,
                'event_ticket_id' => $lockedTicket->id,
                'service_type'    => 'show_ticket',
                'amount_paid'     => $totalPaid,
                'payment_method'  => $validated['payment_method'],
                'status'          => 'completed',
            ]);

            // 2. Séparation en N billets individuels avec code unique
            for ($i = 1; $i <= $qty; $i++) {
                \App\Models\IssuedTicket::create([
                    'billing_id'      => $billing->id,
                    'event_ticket_id' => $lockedTicket->id,
                    'ticket_code'     => $billing->receipt_number . '-P' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'holder_name'     => $validated['customer_name'],
                    'holder_phone'    => $validated['customer_phone'],
                    'holder_email'    => $validated['customer_email'] ?? null,
                ]);
            }

            return $billing;
        });

        // 3. Envoi automatique par Email si renseigné
        if (!empty($validated['customer_email'])) {
            $billing->load('issuedTickets', 'eventTicket.event.venue');
            \Illuminate\Support\Facades\Mail::to($validated['customer_email'])
                ->send(new \App\Mail\EventTicketsMail($billing));
        }

        $eventTitle = $ticket->event->title ?? 'Spectacle';
        $eventDate  = $ticket->event ? Carbon::parse($ticket->event->performance_date)->format('d/m/Y à H\hi') : '';

        return redirect()->route('public.booking.index')
            ->with('ticket_confirmed', [
                'receipt'    => $billing->receipt_number,
                'billing_id' => $billing->id,
                'event'      => $eventTitle,
                'date'       => $eventDate,
                'venue'      => $ticket->event->venue->title ?? 'Salle de Spectacle',
                'category'   => $ticket->ticket_type ?? 'Pass',
                'quantity'   => $qty,
                'client'     => $validated['customer_name'],
                'phone'      => $validated['customer_phone'],
                'total'      => number_format($totalPaid, 0, ',', ' ') . ' F CFA',
                'operator'   => strtoupper(str_replace('_', ' ', $validated['payment_method'])),
                'tx_ref'     => strtoupper(trim($validated['momo_reference'])),
            ]);
    }



        public function printTicketReceipt(\App\Models\Billing $billing)
    {
        abort_unless($billing->service_type === 'show_ticket', 404);
        $billing->load(['eventTicket.event.venue', 'issuedTickets.eventTicket']);

        return view('public.ticket-receipt', compact('billing'));
    }

}
