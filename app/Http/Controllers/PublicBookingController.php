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
     * Afficher la vitrine publique de réservation en ligne (isolée par hôtel).
     */
        public function index(Request $request)
    {
        // Liste des établissements actifs (permet d'afficher un sélecteur d'hôtel sur la vitrine)
        $hotels      = \App\Models\Hotel::where('status', 'active')->orderBy('id')->get();
        $user        = \Illuminate\Support\Facades\Auth::user();
       
        $isSuperSaaS = $user
            && ($user->hotel_id === null || $user->role === 'superadmin')
            && !$request->filled('hotel')
            && !session()->has('impersonate_hotel_id');

        if ($isSuperSaaS) {
            // Super-Admin en mode SaaS global : afficher son identité Éditeur SaaS en en-tête
            $hotelId = (int) ($hotels->first()->id ?? 1);
            $setting = \App\Models\HotelSetting::saasEditor();
        } else {
            // Déterminer l'hôtel consulté (?hotel=2, mode assistance, hôtel connecté ou hôtel #1 par défaut)
            $hotelId = (int) ($request->input('hotel')
                ?? session('impersonate_hotel_id')
                ?? $user?->hotel_id
                ?? ($hotels->first()->id ?? 1));

            $selectedHotel = $hotels->firstWhere('id', $hotelId) ?? \App\Models\Hotel::find($hotelId);

            $setting = \App\Models\HotelSetting::withoutGlobalScope('hotel')->firstOrCreate(
                ['hotel_id' => $hotelId],
                [
                    'hotel_name'               => $selectedHotel?->name ?? 'Établissement Hôtelier',
                    'address'                  => $selectedHotel?->city ?? 'Abidjan, Côte d\'Ivoire',
                    'email'                    => $selectedHotel?->email,
                    'phones'                   => !empty($selectedHotel?->phone) ? [$selectedHotel->phone, '', ''] : ['', '', ''],
                    'bank_accounts'            => [['bank' => '', 'iban' => '']],
                    'vat_rate'                 => 18.00,
                    'eur_rate'                 => 655.957,
                    'usd_rate'                 => 610.000,
                    'gbp_rate'                 => 770.000,
                    'tourist_tax_per_night'    => 0,
                    'ticket_retention_days'    => 2,
                    'fne_enabled'              => false,
                    'fne_mode'                 => 'mock',
                    'fne_api_url'              => 'http://54.247.95.218',
                    'fne_point_of_sale'        => 'CAISSE-01',
                    'payment_gateway_enabled'  => false,
                    'payment_gateway_provider' => 'cinetpay',
                    'payment_gateway_mode'     => 'sandbox',
                ]
            );
        }

        $checkIn  = $request->input('check_in_date', Carbon::tomorrow()->toDateString());
        $checkOut = $request->input('check_out_date', Carbon::tomorrow()->addDay()->toDateString());

        // Sécuriser l'ordre des dates
        if (Carbon::parse($checkOut)->lte(Carbon::parse($checkIn))) {
            $checkOut = Carbon::parse($checkIn)->addDay()->toDateString();
        }

        $nights = max(1, Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut)));

        // Chambres déjà réservées sur ce créneau dans CET hôtel
        $bookedRoomIds = Reservation::withoutGlobalScope('hotel')
            ->where('hotel_id', $hotelId)
            ->whereNotIn('status', ['cancelled', 'checked_out', 'completed'])
            ->where(function ($q) use ($checkIn, $checkOut) {
                $q->where('check_in_date', '<', $checkOut)
                  ->where('check_out_date', '>', $checkIn);
            })
            ->pluck('room_id');

        // Chambres disponibles de CET hôtel
        $query = Room::withoutGlobalScope('hotel')
            ->where('hotel_id', $hotelId)
            ->whereNotIn('id', $bookedRoomIds)
            ->where('status', '!=', 'maintenance');

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $availableRooms = $query->orderBy('price_per_night')->get();

        // Photos de la galerie album propres à CET hôtel
        $galleryItems = DB::table('gallery_items')
            ->where('hotel_id', $hotelId)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        // Spectacles à venir non archivés propres à CET hôtel
        $upcomingEvents = \App\Models\Event::withoutGlobalScope('hotel')
            ->with([
                'venue' => fn ($q) => $q->withoutGlobalScope('hotel'),
                'tickets',
            ])
            ->where('hotel_id', $hotelId)
            ->where('is_archived', false)
            ->where('performance_date', '>=', now()->startOfDay())
            ->orderBy('performance_date', 'asc')
            ->get();

        return view('public.booking', [
            'availableRooms' => $availableRooms,
            'checkIn'        => $checkIn,
            'checkOut'       => $checkOut,
            'nights'         => $nights,
            'galleryItems'   => $galleryItems,
            'upcomingEvents' => $upcomingEvents,
            'hotels'         => $hotels,
            'hotelId'        => $hotelId,
            'setting'        => $setting,
            'hotelSetting'   => $setting,
        ]);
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
        $isTaken = Reservation::withoutGlobalScope('hotel')
            ->where('room_id', $validated['room_id'])
            ->whereNotIn('status', ['cancelled', 'checked_out', 'completed'])
            ->where(function ($q) use ($validated) {
                $q->where('check_in_date', '<', $validated['check_out_date'])
                  ->where('check_out_date', '>', $validated['check_in_date']);
            })
            ->exists();

        if ($isTaken) {
            return back()->withInput()->with('error', 'Désolé, cette chambre vient d\'être réservée sur ces dates. Veuillez en choisir une autre.');
        }

        $room          = Room::withoutGlobalScope('hotel')->findOrFail($validated['room_id']);
        $targetHotelId = $room->hotel_id ?? 1;

        // 2. Calcul du tarif dynamique propre à CET hôtel
        $pricing = \App\Http\Controllers\YieldPricingController::computeStayPricing(
            (float) $room->price_per_night,
            $room->type,
            $validated['check_in_date'],
            $validated['check_out_date'],
            $targetHotelId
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

        $reservation = DB::transaction(function () use ($validated, $room, $nights, $totalAmount, $depositPaid, $paymentNote, $targetHotelId) {
            // 4. Retrouver le client dans CET hôtel ou créer une nouvelle fiche
            $cleanPhone = preg_replace('/\s+/', '', trim($validated['phone']));
            $cleanName  = trim($validated['full_name']);

            $customer = Customer::withoutGlobalScope('hotel')
                ->where('hotel_id', $targetHotelId)
                ->where('full_name', $cleanName)
                ->where(function ($q) use ($validated, $cleanPhone) {
                    $q->where('phone', $validated['phone'])
                      ->orWhereRaw("REPLACE(phone, ' ', '') = ?", [$cleanPhone]);
                })
                ->first();

            $finalTotal = $totalAmount;

            if (!$customer) {
                $customerId = DB::table('customers')->insertGetId([
                    'hotel_id'    => $targetHotelId,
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

                if (!empty($customer->loyalty_discount) && (float) $customer->loyalty_discount > 0) {
                    $finalTotal = round($totalAmount * (1 - ((float) $customer->loyalty_discount / 100)), 0);
                }

                $stats = Reservation::withoutGlobalScope('hotel')
                    ->where('hotel_id', $targetHotelId)
                    ->where('customer_id', $customerId)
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
                'hotel_id'          => $targetHotelId,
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
                $candidate = Reservation::withoutGlobalScope('hotel')
                    ->with([
                        'customer' => fn ($q) => $q->withoutGlobalScope('hotel'),
                        'room'     => fn ($q) => $q->withoutGlobalScope('hotel'),
                    ])
                    ->find($resId);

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

        $reservation = Reservation::withoutGlobalScope('hotel')
            ->with(['customer' => fn ($q) => $q->withoutGlobalScope('hotel')])
            ->findOrFail($id);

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
            'hotel_id'     => 'nullable|integer|exists:hotels,id',
            'space_type'   => 'required|string|max:100',
            'event_date'   => 'required|date|after_or_equal:today',
            'guests_count' => 'required|integer|min:1|max:2000',
            'full_name'    => 'required|string|max:191',
            'phone'        => 'required|string|max:191',
            'email'        => 'nullable|email|max:255',
            'company_name' => 'nullable|string|max:191',
            'details'      => 'nullable|string|max:1000',
        ]);

        $targetHotelId = (int) ($validated['hotel_id']
            ?? \Illuminate\Support\Facades\Auth::user()?->hotel_id
            ?? 1);

        DB::table('event_inquiries')->insert([
            'hotel_id'     => $targetHotelId,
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

        return redirect()->route('public.booking.index', ['hotel' => $targetHotelId])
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

        $ticket = \App\Models\EventTicket::with([
            'event' => fn ($q) => $q->withoutGlobalScope('hotel')->with([
                'venue' => fn ($v) => $v->withoutGlobalScope('hotel'),
            ]),
        ])->findOrFail($validated['event_ticket_id']);

        $targetHotelId = (int) ($ticket->event->hotel_id ?? 1);
        $qty           = (int) $validated['quantity'];

        if ($ticket->available_seats < $qty) {
            return back()->with('error', "Places insuffisantes : il ne reste que {$ticket->available_seats} place(s) disponible(s).");
        }

        $totalPaid = (float) $ticket->price * $qty;

        $billing = DB::transaction(function () use ($ticket, $qty, $totalPaid, $validated, $targetHotelId) {
            $lockedTicket = \App\Models\EventTicket::where('id', $ticket->id)->lockForUpdate()->first();
            if (!$lockedTicket || $lockedTicket->available_seats < $qty) {
                throw new \RuntimeException('Les dernières places viennent d\'être vendues.');
            }
            $lockedTicket->decrement('available_seats', $qty);

            // 1. Création du reçu comptable global rattaché à l'hôtel du spectacle
            $billing = \App\Models\Billing::create([
                'hotel_id'        => $targetHotelId,
                'receipt_number'  => \App\Models\Billing::generateReceiptNumber(),
                'room_id'         => null,
                'event_ticket_id' => $lockedTicket->id,
                'service_type'    => 'show_ticket',
                'amount_paid'     => $totalPaid,
                'payment_method'  => $validated['payment_method'],
                'status'          => 'completed',
            ]);

            $hasTicketHotelId = \Illuminate\Support\Facades\Schema::hasColumn('issued_tickets', 'hotel_id');

            // 2. Séparation en N billets individuels avec code unique
            for ($i = 1; $i <= $qty; $i++) {
                $ticketData = [
                    'billing_id'      => $billing->id,
                    'event_ticket_id' => $lockedTicket->id,
                    'ticket_code'     => $billing->receipt_number . '-P' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'holder_name'     => $validated['customer_name'],
                    'holder_phone'    => $validated['customer_phone'],
                    'holder_email'    => $validated['customer_email'] ?? null,
                ];
                if ($hasTicketHotelId) {
                    $ticketData['hotel_id'] = $targetHotelId;
                }
                \App\Models\IssuedTicket::create($ticketData);
            }

            return $billing;
        });

        // 3. Envoi automatique par Email si renseigné
        if (!empty($validated['customer_email'])) {
            $billing->load([
                'issuedTickets',
                'eventTicket.event' => fn ($q) => $q->withoutGlobalScope('hotel')->with([
                    'venue' => fn ($v) => $v->withoutGlobalScope('hotel'),
                ]),
            ]);
            \Illuminate\Support\Facades\Mail::to($validated['customer_email'])
                ->send(new \App\Mail\EventTicketsMail($billing));
        }

        $eventTitle = $ticket->event->title ?? 'Spectacle';
        $eventDate  = $ticket->event ? Carbon::parse($ticket->event->performance_date)->format('d/m/Y à H\hi') : '';

        return redirect()->route('public.booking.index', ['hotel' => $targetHotelId])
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
        $billing->load([
            'eventTicket.event' => fn ($q) => $q->withoutGlobalScope('hotel')->with([
                'venue' => fn ($v) => $v->withoutGlobalScope('hotel'),
            ]),
            'issuedTickets.eventTicket',
        ]);

        return view('public.ticket-receipt', compact('billing'));
    }
}
