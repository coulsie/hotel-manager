<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

use App\Models\Billing;
use App\Models\Order;
use App\Models\Room;
use App\Models\EventTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Reservation;
use Carbon\Carbon;
use App\Models\SpaceBooking;
use App\Models\ConferenceSpace;
use App\Jobs\CertifyInvoiceFneJob;
use App\Models\Invoice;
use App\Services\FneService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response; // <-- À ajouter en haut du fichier avec les autres "use"
use Exception;
use Illuminate\Support\Facades\Auth;


class BillingController extends Controller
{
       /**
     * PAGE 1 : Encours Clients & Ventes en Attente (billing.index)
     */
        /**
     * PAGE 1 : Encours Clients & Factures en Attente (Hôtel + Restaurant)
     * URL : http://127.0.0.1:8000/billing
     */
    /**
     * PAGE 1 : Encours Clients & Factures en Attente (billing.index)
     * URL : http://127.0.0
     */
        /**
     * PAGE 1 : Encours Clients & Factures en Attente (billing.index)
     * Basé sur la colonne simplifiée duration_days
     */
       public function index(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;


                // 1. Récupération des commandes restaurant non soldées (comptoir + chambres)
        $pendingOrders = Order::with(['restaurantTable', 'room'])
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->where(function ($query) {
                $query->whereNotIn('status', ['paid', 'completed'])
                      ->orWhereNull('status');
            })
            ->latest()
            ->get();

        // 1 bis. Récupération des prestations Pressing & Lavage Auto non soldées
        $pendingExtraServices = \App\Models\ExtraService::with('room')
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->where('payment_status', 'unpaid')
            ->latest()
            ->get();

        $pendingSpaceBookings = DB::table('space_bookings')
            ->join('conference_spaces', 'space_bookings.space_id', '=', 'conference_spaces.id')
            ->leftJoin('rooms', 'space_bookings.room_id', '=', 'rooms.id')
            ->where('space_bookings.status', '!=', 'cancelled')
            ->where('space_bookings.payment_status', '!=', 'paid')
            ->when($hotelId, fn($q) => $q->where('space_bookings.hotel_id', $hotelId))

            ->select(
                'space_bookings.*',
                'conference_spaces.name as space_name',
                'conference_spaces.category as space_category',
                'rooms.number as room_number'
            )
            ->orderByDesc('space_bookings.booking_date')
            ->orderBy('space_bookings.start_time')
            ->get();

        // 1 ter. Tickets de concerts & spectacles imputés sur chambre et non soldés
        $pendingShowBookings = DB::table('show_bookings')
            ->leftJoin('events', 'show_bookings.event_id', '=', 'events.id')
            ->leftJoin('rooms', 'show_bookings.room_id', '=', 'rooms.id')
            ->where('show_bookings.status', 'charged_to_room')
            ->when($hotelId, fn($q) => $q->where('show_bookings.hotel_id', $hotelId))
            ->select(
                'show_bookings.*',
                'events.title as event_title',
                'events.performance_date',
                'rooms.number as room_number'
            )
            ->orderByDesc('show_bookings.created_at')
            ->get();



        // 2. Suivi complet de TOUTES les chambres actuellement occupées
        $occupiedRooms = Room::where('status', 'occupied')
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->get();
        $pendingRooms = [];


        foreach ($occupiedRooms as $room) {
            // Réservation éventuelle convertie en check-in
            $checkedInReservation = Reservation::where('room_id', $room->id)
                ->where('status', 'checked_in')
                ->latest('id')
                ->first();


            $activeCard = DB::table('magnetic_cards')
                ->where('room_id', $room->id)
                ->latest('id')
                ->first();


            // Priorité directe aux dates et nuits de la réservation en cours (reflète +Nuit et -Nuit)
            // Priorité directe aux dates et nuits de la réservation en cours, sinon carte magnétique (Nuitée ou Passage à l'heure)
            $isHourlyStay = ($activeCard && ($activeCard->stay_type ?? 'nightly') === 'hourly')
                || ($checkedInReservation && ((int) $checkedInReservation->nights === 0 || str_contains((string) $checkedInReservation->special_requests, 'Passage Day-Use')));

            if ($isHourlyStay) {
                $hours         = $activeCard ? max(1, (int) ($activeCard->duration_hours ?? 2)) : 2;
                $days          = 0;
                $stayStartDate = $activeCard ? Carbon::parse($activeCard->created_at) : Carbon::parse($checkedInReservation->created_at);
                $checkoutDate  = ($activeCard && $activeCard->expires_at)
                    ? Carbon::parse($activeCard->expires_at)
                    : $stayStartDate->copy()->addHours($hours);
                $roomCost      = $checkedInReservation && (float) $checkedInReservation->total_amount > 0
                    ? (float) $checkedInReservation->total_amount
                    : (float) ($room->hourly_rate ?? 5000) * $hours;
            } elseif ($checkedInReservation) {
                $hours         = 0;
                $days          = max(1, (int) $checkedInReservation->nights);
                $stayStartDate = Carbon::parse($checkedInReservation->check_in_date)->setTime(14, 0, 0);
                $checkoutDate  = Carbon::parse($checkedInReservation->check_out_date)->setTime(12, 0, 0);
                $roomCost      = $room->price_per_night * $days;
            } else {
                $hours         = 0;
                $days          = $activeCard ? max(1, (int) ($activeCard->duration_days ?? 1)) : 1;
                $stayStartDate = $activeCard ? Carbon::parse($activeCard->created_at) : now()->startOfDay();
                $checkoutDate  = ($activeCard && $activeCard->expires_at)
                    ? Carbon::parse($activeCard->expires_at)
                    : $stayStartDate->copy()->addDays($days)->setTime(12, 0, 0);
                $roomCost      = $room->price_per_night * $days;
            }



            $restoCost = Order::where('room_id', $room->id)
                ->where(function ($q) {
                    $q->whereNotIn('status', ['paid', 'completed'])
                      ->orWhereNull('status');
                })
                ->sum('total_amount');

            $pressingAutoCost = \App\Models\ExtraService::where('room_id', $room->id)
                ->where('payment_status', 'unpaid')
                ->sum('total_amount');

            $activitiesCost = DB::table('activity_bookings')
                ->where('room_id', $room->id)
                ->where('payment_status', 'unpaid')
                ->sum('total_amount');

            $spacesCost = DB::table('space_bookings')
                ->where('room_id', $room->id)
                ->where('status', '!=', 'cancelled')
                ->where('payment_status', '!=', 'paid')
                ->selectRaw('COALESCE(SUM(total_amount - amount_paid), 0) as due')
                ->value('due');

            $showTicketsCost = DB::table('show_bookings')
                ->where('room_id', $room->id)
                ->where('status', 'charged_to_room')
                ->sum('amount_paid');



            $extrasCost = $restoCost + $pressingAutoCost + $activitiesCost + (float) $spacesCost + (float) $showTicketsCost;
            $totalCost  = $roomCost + $extrasCost;

            $reservationDeposit = $checkedInReservation ? (float) $checkedInReservation->deposit_paid : 0;

            // Paiements encaissés APRÈS la création de la réservation (évite le double comptage de l'acompte)
            $cutoffDate = $checkedInReservation
                ? Carbon::parse($checkedInReservation->created_at)->addSeconds(5)
                : $stayStartDate->copy()->subMinutes(5);

            $stayPayments = Billing::where('room_id', $room->id)
                ->where('service_type', 'room_booking')
                ->where('status', 'completed')
                ->where('created_at', '>', $cutoffDate)
                ->sum('amount_paid');

            $amountPaid     = $reservationDeposit + $stayPayments;
            $remainingToPay = max(0, $totalCost - $amountPaid);

            $pendingRooms[] = [
                'id'                  => $room->id,
                'room_number'         => $room->number,
                'room_type'           => $room->type,
                'is_hourly'           => $isHourlyStay,
                'hours'               => $hours,
                'hourly_rate'         => (float) ($room->hourly_rate ?? 5000),
                'days'                => $days,
                'created_at'          => $stayStartDate,
                'checkout_date'       => $checkoutDate,
                'room_cost'           => $roomCost,
                'extras_cost'         => $extrasCost,
                'total_cost'          => $totalCost,
                'reservation_deposit' => $reservationDeposit,
                'amount_paid'         => $amountPaid,
                'remaining'           => $remainingToPay,
            ];

        }

        // 3. Réservations confirmées à venir (Web & Réception avec ou sans acompte en ligne)

        $upcomingReservations = Reservation::with(['customer', 'room'])
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->where('status', 'confirmed')
            ->orderBy('check_in_date', 'asc')
            ->get();



        // Activités & Services Annexes non soldés (piscine, spa, navette, boutique...)
        $pendingActivities = DB::table('activity_bookings')
            ->join('hotel_activities', 'activity_bookings.hotel_activity_id', '=', 'hotel_activities.id')
            ->leftJoin('rooms', 'activity_bookings.room_id', '=', 'rooms.id')
            ->where('activity_bookings.payment_status', 'unpaid')
            ->when($hotelId, fn($q) => $q->where('activity_bookings.hotel_id', $hotelId))
            ->select(
                'activity_bookings.*',
                'hotel_activities.name as activity_name',
                'hotel_activities.category as activity_category',
                'rooms.number as room_number'
            )
            ->orderByDesc('activity_bookings.id')
            ->get();

        // 4. Factures normalisées électroniques (FNE - DGI) paginées et filtrables
        $fneQuery = \App\Models\Invoice::with('parentInvoice')
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->latest();

        if ($request->filled('fne_search')) {
            $fneSearch = $request->input('fne_search');
            $fneQuery->where(function ($q) use ($fneSearch) {
                $q->where('fne_reference', 'LIKE', "%{$fneSearch}%")
                    ->orWhere('invoice_number', 'LIKE', "%{$fneSearch}%")
                    ->orWhere('client_name', 'LIKE', "%{$fneSearch}%")
                    ->orWhere('client_ncc', 'LIKE', "%{$fneSearch}%");
            });
        }

        if ($request->filled('fne_status')) {
            if ($request->input('fne_status') === 'credit_note') {
                $fneQuery->where('is_credit_note', true);
            } else {
                $fneQuery->where('fne_status', $request->input('fne_status'));
            }
        }

        $fneInvoices = $fneQuery->paginate(15, ['*'], 'fne_page')->withQueryString();

        return view('billing.index', compact(
            'pendingOrders',
            'pendingExtraServices',
            'pendingActivities',
            'pendingSpaceBookings',
            'pendingShowBookings',
            'pendingRooms',
            'upcomingReservations',
            'fneInvoices'
        ));
    }




        /**
         * PAGE 2 : Grand Livre des Recettes (billing.payments)
         */

        /**
         * PAGE 2 : Grand Livre des Recettes (billing.payments)
         * URL : http://127.0.0/payments
         */
        /**
         * PAGE 2 : Grand Livre des Recettes (billing.payments)
         * URL : http://127.0.0
         */

      public function paymentsHistory(\Illuminate\Http\Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        // Période par défaut : 'monthly' (mois en cours) si l'utilisateur n'a rien sélectionné ni lancé de recherche
        $activePeriod = $request->has('period')
            ? $request->input('period')
            : ($request->filled('search') ? 'all' : 'monthly');

        // 1. Requête de base sur les encaissements validés (isolée par hôtel)
        $baseQuery = \App\Models\Billing::with(['room', 'order.restaurantTable', 'eventTicket.event', 'spaceBooking.space', 'invoice'])
            ->where('status', 'completed')
            ->when($hotelId, fn($q) => $q->where('billings.hotel_id', $hotelId));

        // 2. Filtrage Temporel
        if ($activePeriod === 'daily') {
            $baseQuery->whereDate('created_at', \Carbon\Carbon::today());
        } elseif ($activePeriod === 'weekly') {
            $baseQuery->whereBetween('created_at', [\Carbon\Carbon::now()->startOfWeek(), \Carbon\Carbon::now()->endOfWeek()]);
        } elseif ($activePeriod === 'monthly') {
            $baseQuery->whereMonth('created_at', \Carbon\Carbon::now()->month)
                ->whereYear('created_at', \Carbon\Carbon::now()->year);
        }

        // 3. Moteur de Recherche multicritère
        if ($request->filled('search')) {
            $search = $request->input('search');
            $baseQuery->where(function ($q) use ($search) {
                $q->where('receipt_number', 'LIKE', "%{$search}%")
                    ->orWhere('payment_method', 'LIKE', "%{$search}%")
                    ->orWhereHas('room', function ($r) use ($search) {
                        $r->where('number', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('invoice', function ($inv) use ($search) {
                        $inv->where('invoice_number', 'LIKE', "%{$search}%")
                            ->orWhere('fne_reference', 'LIKE', "%{$search}%")
                            ->orWhere('client_name', 'LIKE', "%{$search}%")
                            ->orWhere('client_ncc', 'LIKE', "%{$search}%");
                    });
            });
        }

        // 4. Totaux globaux de la période calculés en SQL (avant pagination)
        $periodTotal    = (clone $baseQuery)->sum('amount_paid');
        $directTotalSum = (clone $baseQuery)->whereNull('room_id')->sum('amount_paid');

        // Encaissements directs paginés (25 par page)
        $directTransactions = (clone $baseQuery)
            ->whereNull('room_id')
            ->latest()
            ->paginate(25, ['*'], 'direct_page')
            ->withQueryString();

        // 5. REGROUPEMENT PAR SÉJOUR HÉBERGEMENT (Séjours en cours 'checked_in' + Séjours clôturés 'completed')
        $roomAccounts = [];

        $staysQuery = Reservation::with(['customer', 'room'])
            ->whereIn('status', ['checked_in', 'completed'])
            ->when($hotelId, fn($q) => $q->where('reservations.hotel_id', $hotelId));

        // Appliquer le filtre de période uniquement aux séjours déjà clôturés (les séjours en cours restent toujours visibles)
        if ($activePeriod !== 'all') {
            $staysQuery->where(function ($q) use ($activePeriod) {
                $q->where('status', 'checked_in')
                    ->orWhere(function ($sub) use ($activePeriod) {
                        $sub->where('status', 'completed');
                        if ($activePeriod === 'daily') {
                            $sub->whereDate('updated_at', Carbon::today());
                        } elseif ($activePeriod === 'weekly') {
                            $sub->whereBetween('updated_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                        } elseif ($activePeriod === 'monthly') {
                            $sub->whereMonth('updated_at', Carbon::now()->month)
                                ->whereYear('updated_at', Carbon::now()->year);
                        }
                    });
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $staysQuery->where(function ($q) use ($search, $hotelId) {
                $q->whereHas('room', function ($r) use ($search) {
                    $r->where('number', 'LIKE', "%{$search}%");
                })
                    ->orWhereHas('customer', function ($c) use ($search) {
                        $c->where('full_name', 'LIKE', "%{$search}%")
                            ->orWhere('phone', 'LIKE', "%{$search}%");
                    })
                    ->orWhereIn('id', function ($sub) use ($search, $hotelId) {
                        $sub->select('reservation_id')
                            ->from('invoices')
                            ->whereNotNull('reservation_id')
                            ->when($hotelId, fn($iq) => $iq->where('invoices.hotel_id', $hotelId))
                            ->where(function ($inv) use ($search) {
                                $inv->where('fne_reference', 'LIKE', "%{$search}%")
                                    ->orWhere('invoice_number', 'LIKE', "%{$search}%")
                                    ->orWhere('client_name', 'LIKE', "%{$search}%")
                                    ->orWhere('client_ncc', 'LIKE', "%{$search}%");
                            });
                    })
                    ->orWhereIn('room_id', function ($sub) use ($search, $hotelId) {
                        $sub->select('billings.room_id')
                            ->from('billings')
                            ->join('invoices', 'billings.invoice_id', '=', 'invoices.id')
                            ->whereNotNull('billings.room_id')
                            ->when($hotelId, fn($iq) => $iq->where('billings.hotel_id', $hotelId))
                            ->where(function ($inv) use ($search) {
                                $inv->where('invoices.fne_reference', 'LIKE', "%{$search}%")
                                    ->orWhere('invoices.invoice_number', 'LIKE', "%{$search}%")
                                    ->orWhere('invoices.client_name', 'LIKE', "%{$search}%")
                                    ->orWhere('invoices.client_ncc', 'LIKE', "%{$search}%");
                            });
                    });
            });
        }

        // Pagination des dossiers chambres à 20 par page
        $stays = $staysQuery->orderByDesc('id')
            ->paginate(20, ['*'], 'stays_page')
            ->withQueryString();

        foreach ($stays as $stay) {
            $room = $stay->room;
            if (!$room) {
                continue;
            }

            if ((int) $stay->nights === 0 || str_contains((string) $stay->special_requests, 'Passage Day-Use')) {
                $days         = 0;
                $roomBaseCost = (float) $stay->total_amount;
            } else {
                $days         = max(1, (int) $stay->nights);
                $roomBaseCost = $room->price_per_night * $days;
            }

            $stayStart = Carbon::parse($stay->created_at)->subMinutes(5);
            $stayEnd   = ($stay->status === 'completed') ? Carbon::parse($stay->updated_at)->addSeconds(5) : now()->addMinute();

            // Consommations & extras strictement compris dans l'intervalle de CE séjour
            $roomOrders = Order::where('room_id', $room->id)
                ->whereBetween('created_at', [$stayStart, $stayEnd])
                ->with('restaurantTable')
                ->get();

            $roomExtraServices = \App\Models\ExtraService::where('room_id', $room->id)
                ->whereBetween('created_at', [$stayStart, $stayEnd])
                ->get();



            $roomActivities = DB::table('activity_bookings')
                ->join('hotel_activities', 'activity_bookings.hotel_activity_id', '=', 'hotel_activities.id')
                ->where('activity_bookings.room_id', $room->id)
                ->whereBetween('activity_bookings.created_at', [$stayStart, $stayEnd])
                ->select(
                    'activity_bookings.*',
                    'hotel_activities.name as activity_name',
                    'hotel_activities.category as activity_category'
                )
                ->get();


            $roomSpaceBookings = DB::table('space_bookings')
                ->join('conference_spaces', 'space_bookings.space_id', '=', 'conference_spaces.id')
                ->where('space_bookings.room_id', $room->id)
                ->where('space_bookings.status', '!=', 'cancelled')
                ->whereBetween('space_bookings.created_at', [$stayStart, $stayEnd])
                ->select('space_bookings.*', 'conference_spaces.name as space_name', 'conference_spaces.category as space_category')
                ->get();

            $stayBillings = Billing::with('invoice')
                ->where('room_id', $room->id)
                ->where('status', 'completed')
                ->whereBetween('created_at', [$stayStart, $stayEnd])
                ->latest()
                ->get();

            // Récupérer la facture normalisée FNE liée soit à la réservation, soit à l'un des reçus du séjour
            $fneInvoice = \App\Models\Invoice::where('reservation_id', $stay->id)->latest()->first()
                ?? $stayBillings->firstWhere('invoice_id', '!=', null)?->invoice;

            $roomOtherBillings = $stayBillings->whereNotIn('service_type', [
                'room_booking',
                'reservation_deposit',
                'show_ticket',
                'pressing',
                'car_wash',
                'restaurant',
                'seminaire',
                'coworking',
                'piscine',
                'spa',
                'navette',
                'boutique',
            ]);

            $roomShowBookings = DB::table('show_bookings')
                ->leftJoin('events', 'show_bookings.event_id', '=', 'events.id')
                ->where('show_bookings.room_id', $room->id)
                ->whereIn('show_bookings.status', ['charged_to_room', 'confirmed'])
                ->whereBetween('show_bookings.created_at', [$stayStart, $stayEnd])
                ->select('show_bookings.*', 'events.title as event_title')
                ->get();

            $extrasTotal = $roomOrders->sum('total_amount')
                + $roomExtraServices->sum('total_amount')
                + $roomActivities->sum('total_amount')
                + $roomSpaceBookings->sum('total_amount')
                + $roomShowBookings->sum('amount_paid')
                + $roomOtherBillings->sum('amount_paid');

            $totalEngagement    = $roomBaseCost + $extrasTotal;
            $reservationDeposit = (float) $stay->deposit_paid;

            $totalPaid = $stayBillings->sum('amount_paid');
            if ($totalPaid < $reservationDeposit) {
                $totalPaid = $reservationDeposit;
            }

            $remaining = ($stay->status === 'completed')
                ? 0
                : max(0, $totalEngagement - $totalPaid);

            $roomAccounts[] = [
                'room'                => $room,
                'client_name'         => $stay->customer?->full_name ?? "Client Chambre {$room->number}",
                'fne_invoice'         => $fneInvoice,
                'days'                => $days,
                'room_cost'           => $roomBaseCost,
                'resto_cost'          => $extrasTotal,
                'orders'              => $roomOrders,
                'extra_services'      => $roomExtraServices,
                'activities'          => $roomActivities,
                'space_bookings'      => $roomSpaceBookings,
                'show_bookings'       => $roomShowBookings,
                'other_billings'      => $roomOtherBillings,
                'total_engagement'    => $totalEngagement,
                'reservation_deposit' => $reservationDeposit,
                'total_paid'          => $totalPaid,
                'remaining'           => $remaining,
                'transactions'        => $stayBillings,
            ];
        }


        // 5 bis. RUBRIQUE RÉSERVATIONS, ARRIVÉES & SUIVI DES ARRHES (Uniquement les réservations à venir 'confirmed')
        $reservations = Reservation::with(['customer', 'room'])
            ->where(function ($q) {
                $q->where('status', 'confirmed')
                    ->orWhere(function ($sub) {
                        $sub->where('status', 'cancelled')->where('deposit_paid', '>', 0);
                    });
            })
            ->orderByDesc('check_in_date')
            ->get();

        $reservationAccounts = [];
        foreach ($reservations as $res) {
            $depositBillings = Billing::where('room_id', $res->room_id)
                ->whereIn('service_type', ['room_booking', 'reservation_deposit'])
                ->where('status', 'completed')
                ->where('created_at', '>=', Carbon::parse($res->created_at)->subMinutes(5))
                ->orderBy('created_at', 'asc')
                ->get();

            $effectiveNights = (int) $res->nights;
            $effectiveTotal  = (float) $res->total_amount;
            $totalPaid       = (float) $res->deposit_paid;

            if ($res->status === 'cancelled') {
                $effectiveTotal = (float) $res->deposit_paid;
                $remainingRes   = 0;
            } else {
                $remainingRes = max(0, $effectiveTotal - $totalPaid);
            }

            $reservationAccounts[] = [
                'reservation'      => $res,
                'effective_nights' => $effectiveNights,
                'total_amount'     => $effectiveTotal,
                'deposit_paid'     => $totalPaid,
                'remaining'        => $remainingRes,
                'billings'         => $depositBillings,
            ];
        }

        // 6. Envoi vers la vue avec les dossiers groupés, les réservations et la pagination
        return view('billing.payments', compact(
            'roomAccounts',
            'stays',
            'reservationAccounts',
            'directTransactions',
            'directTotalSum',
            'periodTotal',
            'activePeriod'
        ));

}


    /**
     * Valide le paiement d'une commande restaurant et génère le reçu dans le Grand Livre.
     */
        public function storeRestaurantPayment(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->status === 'paid' || $order->status === 'completed') {
            return redirect()->back()->with('error', "Sécurité : Cette note de restauration a déjà été encaissée.");
        }

        $payData = $this->resolveCurrencyPayment($request, (float) $order->total_amount);

        $billing = Billing::create([
            'receipt_number' => Billing::generateReceiptNumber(),
            'order_id'       => $order->id,
            'room_id'        => $order->room_id,
            'service_type'   => 'restaurant',
            'amount_paid'    => $payData['amount_paid'],
            'currency_code'  => $payData['currency_code'],
            'exchange_rate'  => $payData['exchange_rate'],
            'foreign_amount' => $payData['foreign_amount'],
            'payment_method' => $request->input('payment_method', 'cash'),
            'status'         => 'completed',
        ]);

        $order->update(['status' => 'paid']);

        $amountMsg = $payData['currency_code'] !== 'XOF'
            ? number_format((float) $payData['foreign_amount'], 2, ',', ' ') . " {$payData['currency_code']} (" . number_format($payData['amount_paid'], 0, ',', ' ') . " F CFA)"
            : number_format($payData['amount_paid'], 0, ',', ' ') . " F CFA";

        return redirect()->route('billing.payments')
            ->with('success', "Encaissement Restaurant validé ({$amountMsg}). Reçu officiel émis : n° {$billing->receipt_number}");
    }




    /**
     * Affiche le détail de la facture d'une chambre pour le Checkout.
     * Route : billing.room
     */

   public function showRoomInvoice($roomId)
{
    $room = Room::findOrFail($roomId);

    // 1. Récupération de la réservation active (checked_in) OU confirmée (confirmed) et de la carte magnétique
    // 1. Récupération de la réservation active (checked_in) OU confirmée (confirmed) et de la carte magnétique
    /** @var \App\Models\Reservation|null $activeReservation */

    $activeReservation = Reservation::where('room_id', $room->id)
        ->whereIn('status', ['checked_in', 'confirmed'])
        ->orderByRaw("FIELD(status, 'checked_in', 'confirmed')")
        ->latest('id')
        ->first();

    $activeCard = DB::table('magnetic_cards')
        ->where('room_id', $room->id)
        ->latest('id')
        ->first();

    $isHourlyStay = ($activeCard && ($activeCard->stay_type ?? 'nightly') === 'hourly')
        || ($activeReservation && ((int) $activeReservation->nights === 0 || str_contains((string) $activeReservation->special_requests, 'Passage Day-Use')));

    if ($isHourlyStay) {
        // Mode Passage / Day-Use payable au nombre d'heures
        $hours         = $activeCard ? max(1, (int) ($activeCard->duration_hours ?? 2)) : 2;
        $days          = 0;
        $stayStartDate = $activeCard ? Carbon::parse($activeCard->created_at) : Carbon::parse($activeReservation->created_at);
        $roomCost      = $activeReservation && (float) $activeReservation->total_amount > 0
            ? (float) $activeReservation->total_amount
            : (float) ($room->hourly_rate ?? 5000) * $hours;
    } elseif ($activeReservation) {
        // Priorité directe aux nuits de la réservation
        $hours         = 0;
        $days          = max(1, (int) $activeReservation->nights);
        $stayStartDate = Carbon::parse($activeReservation->check_in_date)->setTime(14, 0, 0);
        $roomCost      = $room->price_per_night * $days;
    } else {
        $hours         = 0;
        $days          = $activeCard ? max(1, (int) ($activeCard->duration_days ?? 1)) : 1;
        $stayStartDate = $activeCard ? Carbon::parse($activeCard->created_at) : now()->startOfDay();
        $roomCost      = $room->price_per_night * $days;
    }

    // 2. Commandes restaurant du séjour actuel non payées
    $orders = Order::where('room_id', $room->id)
        ->where(function ($q) {
            $q->whereNotIn('status', ['paid', 'completed'])
              ->orWhereNull('status');
        })
        ->with('restaurantTable')
        ->get();

    $restaurantTotal = $orders->sum('total_amount');

    // 3. Prestations Pressing & Lavage Auto imputées à cette chambre et non payées
    $extraServices = \App\Models\ExtraService::where('room_id', $room->id)
        ->where('payment_status', 'unpaid')
        ->get();

    $extraServicesTotal = $extraServices->sum('total_amount');

    // 3 bis. Activités Annexes (Piscine, Spa, Navette...) & Salles Pro / Coworking non payées
       // 3 bis. Activités Annexes (Piscine, Spa, Navette...) & Salles Pro / Coworking non payées
    $activityBookings = DB::table('activity_bookings')
        ->join('hotel_activities', 'activity_bookings.hotel_activity_id', '=', 'hotel_activities.id')
        ->where('activity_bookings.room_id', $room->id)
        ->where('activity_bookings.payment_status', 'unpaid')
        ->select(
            'activity_bookings.*',
            'hotel_activities.name as activity_name',
            'hotel_activities.category as activity_category'
        )
        ->get();

    $activitiesTotal = $activityBookings->sum('total_amount');

    $spaceBookings = DB::table('space_bookings')
        ->join('conference_spaces', 'space_bookings.space_id', '=', 'conference_spaces.id')
        ->where('space_bookings.room_id', $room->id)
        ->where('space_bookings.status', '!=', 'cancelled')
        ->where('space_bookings.payment_status', '!=', 'paid')
        ->select('space_bookings.*', 'conference_spaces.name as space_name')
        ->get();

    $spacesTotal = $spaceBookings->sum(fn ($sb) => max(0, (float) $sb->total_amount - (float) $sb->amount_paid));

    $showTicketsTotal = DB::table('show_bookings')
        ->where('room_id', $room->id)
        ->where('status', 'charged_to_room')
        ->sum('amount_paid');


    $showsTotal = (float) $activitiesTotal + (float) $spacesTotal + (float) $showTicketsTotal;

    $totalInvoice = $roomCost + $restaurantTotal + $extraServicesTotal + $showsTotal;




    // 4. Déduction de l'acompte réservation + règlements effectués pendant le séjour
      // 4. Déduction des règlements (sans doubler l'acompte initial déjà enregistré dans billings)
    $reservationDeposit = $activeReservation ? (float) $activeReservation->deposit_paid : 0;
    $cutoffDate = $activeReservation
        ? Carbon::parse($activeReservation->created_at)->subMinutes(5)
        : $stayStartDate->copy()->subMinutes(5);

    // Tous les paiements enregistrés dans billings pour ce séjour
    $allStayBillings = Billing::where('room_id', $room->id)
        ->whereIn('service_type', ['room_booking', 'reservation_deposit'])
        ->where('status', 'completed')
        ->where('created_at', '>=', $cutoffDate)
        ->sum('amount_paid');

    // On prend le plus grand des deux (évite le doublon si l'acompte est à la fois dans deposit_paid et dans billings)
    $alreadyPaid    = max($reservationDeposit, (float) $allStayBillings);
    $remainingToPay = max(0, $totalInvoice - $alreadyPaid);
    $isPaid         = ($remainingToPay <= 0);


    // Récupérer le dernier règlement du séjour et une éventuelle facture FNE déjà émise
        $lastStayBilling = Billing::with('invoice')
            ->where('room_id', $room->id)
            ->whereIn('service_type', ['room_booking', 'reservation_deposit'])
            ->where('status', 'completed')
            ->where('created_at', '>=', $cutoffDate)
            ->latest('id')
            ->first();

        $fneInvoice = ($activeReservation
            ? \App\Models\Invoice::where('reservation_id', $activeReservation->id)->latest()->first()
            : null)
            ?? $lastStayBilling?->invoice;

        $guestName  = $activeReservation?->customer?->full_name ?? "Client Chambre {$room->number}";
        $guestPhone = $activeReservation?->customer?->phone ?? null;
        $guestEmail = $activeReservation?->customer?->email ?? null;

    return view('billing.room_invoice', compact(
        'room',
        'roomCost',
        'orders',
        'restaurantTotal',
        'extraServices',
        'extraServicesTotal',
        'activityBookings',
        'activitiesTotal',
        'spaceBookings',
        'showsTotal',
        'totalInvoice',
        'alreadyPaid',
        'remainingToPay',
        'days',
        'isPaid',
        'lastStayBilling',
        'fneInvoice',
        'guestName',
        'guestPhone',
        'guestEmail'
    ));

}


    /**
     * Enregistre le paiement final ou un acompte pour l'hébergement
     */
public function storeRoomPayment(Request $request, $roomId)
{
    $room = Room::findOrFail($roomId);

    $request->validate([
        'amount_paid'    => 'required|numeric|min:0',
        'payment_method' => 'required|string',
    ]);

    $payData = $this->resolveCurrencyPayment($request, (float) $request->input('amount_paid'));

    $billing = DB::transaction(function () use ($request, $room, $payData) {
        // 1. Enregistrement du règlement dans le Grand Livre avec numéro de reçu et devise
        $billing = Billing::create([
            'receipt_number' => Billing::generateReceiptNumber(),
            'room_id'        => $room->id,
            'service_type'   => 'room_booking',
            'amount_paid'    => $payData['amount_paid'],
            'currency_code'  => $payData['currency_code'],
            'exchange_rate'  => $payData['exchange_rate'],
            'foreign_amount' => $payData['foreign_amount'],
            'payment_method' => $request->input('payment_method'),
            'status'         => 'completed',
        ]);

        // 2. Clôturer les commandes restaurant non payées de cette chambre
        \App\Models\Order::where('room_id', $room->id)
            ->where('status', '!=', 'paid')
            ->update(['status' => 'paid']);

        // 3. Clôturer les prestations Pressing & Lavage Auto non payées de cette chambre
        \App\Models\ExtraService::where('room_id', $room->id)
            ->where('payment_status', 'unpaid')
            ->update(['payment_status' => 'paid']);

        // 4. Clôturer les nouvelles Activités (Piscine, Spa, Navette...) non payées de cette chambre
        DB::table('activity_bookings')
            ->where('room_id', $room->id)
            ->where('payment_status', 'unpaid')
            ->update([
                'payment_status' => 'paid',
                'updated_at'     => now(),
            ]);

        // 4 bis. Clôturer les réservations de Salles de Réunion, Séminaires & Coworking non payées de cette chambre
        DB::table('space_bookings')
            ->where('room_id', $room->id)
            ->where('status', '!=', 'cancelled')
            ->where('payment_status', '!=', 'paid')
            ->update([
                'amount_paid'    => DB::raw('total_amount'),
                'payment_status' => 'paid',
                'updated_at'     => now(),
            ]);

        // 4 ter. Clôturer les tickets de spectacle imputés à cette chambre
        DB::table('show_bookings')
            ->where('room_id', $room->id)
            ->where('status', 'charged_to_room')
            ->update([
                'status'     => 'confirmed',
                'updated_at' => now(),
            ]);

        return $billing;
    });

    $amountLabel = $payData['currency_code'] !== 'XOF'
        ? number_format((float) $payData['foreign_amount'], 2, ',', ' ') . " {$payData['currency_code']} (" . number_format($payData['amount_paid'], 0, ',', ' ') . " F CFA)"
        : number_format((float) $billing->amount_paid, 0, ',', ' ') . " F CFA";

    \App\Models\AuditLog::record(
        'ENCAISSEMENT_CHAMBRE',
        'Facturation',
        "Reçu {$billing->receipt_number} • Ch. {$room->number}",
        "Encaissement de {$amountLabel} (Mode : {$billing->payment_method})."
    );

    return redirect()->route('billing.payments')
        ->with('success', "Encaissement Hébergement validé : {$amountLabel} (Reçu n° {$billing->receipt_number}). La chambre reste attribuée jusqu'à la fin du séjour.")
        ->with('print_billing_id', $billing->id);
}



       public function payShowBooking(Request $request, $id)
    {
        $sb = DB::table('show_bookings')->where('id', $id)->first();
        abort_if(!$sb, 404);

        if ($sb->status !== 'charged_to_room') {
            return back()->with('error', 'Ce billet de spectacle est déjà soldé.');
        }

        $payData = $this->resolveCurrencyPayment($request, (float) $sb->amount_paid);

        $billing = DB::transaction(function () use ($request, $sb, $payData) {
            DB::table('show_bookings')
                ->where('id', $sb->id)
                ->update([
                    'status'     => 'confirmed',
                    'updated_at' => now(),
                ]);

            return Billing::create([
                'receipt_number' => Billing::generateReceiptNumber(),
                'room_id'        => $sb->room_id,
                'service_type'   => 'show_ticket',
                'amount_paid'    => $payData['amount_paid'],
                'currency_code'  => $payData['currency_code'],
                'exchange_rate'  => $payData['exchange_rate'],
                'foreign_amount' => $payData['foreign_amount'],
                'payment_method' => $request->input('payment_method', 'cash'),
                'status'         => 'completed',
            ]);
        });

        $amountMsg = $payData['currency_code'] !== 'XOF'
            ? number_format((float) $payData['foreign_amount'], 2, ',', ' ') . " {$payData['currency_code']} (" . number_format($payData['amount_paid'], 0, ',', ' ') . " F CFA)"
            : number_format($payData['amount_paid'], 0, ',', ' ') . " F CFA";

        return back()
            ->with('success', "Billet spectacle encaissé ({$amountMsg} • Reçu n° {$billing->receipt_number}).")
            ->with('print_billing_id', $billing->id);
    }

    /**
     * Enregistre la vente d'un ticket de spectacle
     */
    public function storeShowPayment(Request $request, $ticketId)
    {
        $ticket  = EventTicket::findOrFail($ticketId);
        $payData = $this->resolveCurrencyPayment($request, (float) $ticket->price);

        $billing = Billing::create([
            'receipt_number'  => Billing::generateReceiptNumber(),
            'event_ticket_id' => $ticket->id,
            'service_type'    => 'show_ticket',
            'amount_paid'     => $payData['amount_paid'],
            'currency_code'   => $payData['currency_code'],
            'exchange_rate'   => $payData['exchange_rate'],
            'foreign_amount'  => $payData['foreign_amount'],
            'payment_method'  => $request->input('payment_method', 'cash'),
            'status'          => 'completed',
        ]);

        if ($ticket->available_seats > 0) {
            $ticket->decrement('available_seats');
        }

        return redirect()->route('billing.payments')
            ->with('success', "Billet Spectacle émis. Reçu n° {$billing->receipt_number}");
    }


    /**
     * Action d'impression ou d'ouverture du reçu
     */


        public function printReceipt($id)
    {
        $billing = \App\Models\Billing::with(['room', 'order.restaurantTable', 'eventTicket.event', 'spaceBooking.space'])->findOrFail($id);

        return view('pdf.billing.print', compact('billing'));

    }


    public function destroyPayment($id)
    {
        $user = Auth::user();
        if (!$user || (!$user->hasRole('admin') && !$user->can('supprimer_recu'))) {
            \App\Models\AuditLog::record(
                'TENTATIVE_SUPPRESSION_REFUSEE',
                'Facturation',
                "Reçu ID #{$id}",
                "Tentative non autorisée de suppression de reçu bloquée par RBAC."
            );
            return redirect()->route('billing.payments')
                ->with('error', "Accès refusé : seul un Directeur / Administrateur est habilité à supprimer un reçu officiel.");
        }

        $billing = \App\Models\Billing::findOrFail($id);
        $receiptNum = $billing->receipt_number;
        $amount     = number_format((float) $billing->amount_paid, 0, ',', ' ') . ' F CFA';
        $service    = $billing->service_type;

        $billing->delete();

        \App\Models\AuditLog::record(
            'SUPPRESSION_RECU',
            'Facturation',
            "Reçu {$receiptNum}",
            "Suppression définitive du reçu {$receiptNum} ({$amount} • Service : {$service})."
        );

        return redirect()->route('billing.payments')
            ->with('success', "La ligne du reçu n° {$receiptNum} a été supprimée du Grand Livre (action journalisée).");
    }


    public function exportPaymentsCsv(\Illuminate\Http\Request $request)
    {
        $query = \App\Models\Billing::with(['room', 'order', 'eventTicket.event'])
            ->where('status', 'completed');

        // Applique les mêmes filtres que sur la page Grand Livre
        if ($request->filled('period')) {
            switch ($request->input('period')) {
                case 'daily':
                    $query->whereDate('created_at', \Carbon\Carbon::today());
                    break;
                case 'weekly':
                    $query->whereBetween('created_at', [\Carbon\Carbon::now()->startOfWeek(), \Carbon\Carbon::now()->endOfWeek()]);
                    break;
                case 'monthly':
                    $query->whereMonth('created_at', \Carbon\Carbon::now()->month)
                        ->whereYear('created_at', \Carbon\Carbon::now()->year);
                    break;
            }
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'LIKE', "%{$search}%")
                ->orWhere('payment_method', 'LIKE', "%{$search}%")
                ->orWhereHas('room', function ($r) use ($search) {
                    $r->where('number', 'LIKE', "%{$search}%");
                });
            });
        }

        $billings = $query->latest()->get();
        $fileName = 'Grand_Livre_Hotel_Manager_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($billings) {
            $file = fopen('php://output', 'w');
            // Ajout du BOM UTF-8 pour une ouverture parfaite dans Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // En-têtes des colonnes
            fputcsv($file, ['N° Reçu', 'Date & Heure', 'Type de Service', 'Chambre / Origine', 'Mode de Règlement', 'Montant Encaissé (F CFA)'], ';');

            foreach ($billings as $b) {
                $serviceLabel = match ($b->service_type) {
                    'room_booking' => 'Hébergement Hôtel',
                    'restaurant'   => 'Restauration & Bar',
                    'show_ticket'  => 'Billetterie Spectacle',
                    default        => $b->service_type,
                };

                $origin = $b->room ? 'Chambre ' . $b->room->number : ($b->order ? 'Commande #' . $b->order->id : 'Comptoir Direct');

                fputcsv($file, [
                    $b->receipt_number,
                    $b->created_at ? $b->created_at->format('d/m/Y H:i') : '',
                    $serviceLabel,
                    $origin,
                    strtoupper($b->payment_method),
                    $b->amount_paid
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

public function dailyCloseReport(\Illuminate\Http\Request $request)
{
    $date = $request->filled('date') ? \Carbon\Carbon::parse($request->input('date')) : \Carbon\Carbon::today();

    $transactions = \App\Models\Billing::with(['room', 'order', 'eventTicket.event'])
        ->where('status', 'completed')
        ->whereDate('created_at', $date)
        ->get();

    // 1. Ventilation par mode de paiement (en XOF) + Tiroirs-caisses par devise physique (Espèces)
    $byMethod = [
        'cash'         => 0,
        'wave'         => 0,
        'orange_money' => 0,
        'mtn_momo'     => 0,
        'moov_money'   => 0,
        'card'         => 0,
        'other'        => 0,
    ];

    $cashByCurrency = [
        'XOF' => ['foreign' => 0.0, 'xof' => 0.0],
        'EUR' => ['foreign' => 0.0, 'xof' => 0.0],
        'USD' => ['foreign' => 0.0, 'xof' => 0.0],
        'GBP' => ['foreign' => 0.0, 'xof' => 0.0],
    ];

    foreach ($transactions as $tx) {
        $m = mb_strtolower(trim((string) $tx->payment_method));

        if (in_array($m, ['cash', 'espèces', 'especes'])) {
            $byMethod['cash'] += $tx->amount_paid;

            $curr = strtoupper((string) ($tx->currency_code ?: 'XOF'));
            if (!isset($cashByCurrency[$curr])) {
                $cashByCurrency[$curr] = ['foreign' => 0.0, 'xof' => 0.0];
            }
            $cashByCurrency[$curr]['xof']     += (float) $tx->amount_paid;
            $cashByCurrency[$curr]['foreign'] += $curr === 'XOF'
                ? (float) $tx->amount_paid
                : (float) ($tx->foreign_amount ?? 0);
        } elseif (str_contains($m, 'wave')) {
            $byMethod['wave'] += $tx->amount_paid;
        } elseif (str_contains($m, 'orange')) {
            $byMethod['orange_money'] += $tx->amount_paid;
        } elseif (str_contains($m, 'mtn')) {
            $byMethod['mtn_momo'] += $tx->amount_paid;
        } elseif (str_contains($m, 'moov')) {
            $byMethod['moov_money'] += $tx->amount_paid;
        } elseif (in_array($m, ['card', 'carte', 'tpe', 'carte bancaire'])) {
            $byMethod['card'] += $tx->amount_paid;
        } else {
            $byMethod['other'] += $tx->amount_paid;
        }
    }

    // 2. Ventilation par pôle d'activité
    $knownServices = [
        'room_booking', 'reservation_deposit',
        'restaurant', 'pressing', 'car_wash', 'seminaire', 'coworking', 'show_ticket',
    ];
    $byService = [
        'room_booking' => $transactions->whereIn('service_type', ['room_booking', 'reservation_deposit'])->sum('amount_paid'),
        'restaurant'   => $transactions->where('service_type', 'restaurant')->sum('amount_paid'),
        'pressing'     => $transactions->where('service_type', 'pressing')->sum('amount_paid'),
        'car_wash'     => $transactions->where('service_type', 'car_wash')->sum('amount_paid'),
        'conferences'  => $transactions->whereIn('service_type', ['seminaire', 'coworking'])->sum('amount_paid'),
        'show_ticket'  => $transactions->where('service_type', 'show_ticket')->sum('amount_paid'),
        'other'        => $transactions->whereNotIn('service_type', $knownServices)->sum('amount_paid'),
    ];

    $grandTotal = $transactions->sum('amount_paid');

    // 3. Sorties de caisse du jour (Dépenses Petite Caisse & Acomptes sur salaire RH)
    $dailyExpenses = \Illuminate\Support\Facades\DB::table('expenses')
        ->where('hotel_id', auth::user()->hotel_id)
        ->whereDate('expense_date', $date)
        ->orderBy('created_at')
        ->get();

    $totalExpenses = $dailyExpenses->sum('amount');
    $cashExpenses  = $dailyExpenses->filter(
        fn($e) => in_array(mb_strtolower(trim((string) $e->payment_method)), ['espèces', 'especes', 'cash'])
    )->sum('amount');

    // 4. Soldes nets de clôture (le tiroir XOF déduit les dépenses espèces en XOF)
    $netCashInDrawer    = $byMethod['cash'] - $cashExpenses;
    $netXofCashInDrawer = $cashByCurrency['XOF']['xof'] - $cashExpenses;
    $netDailyTotal      = $grandTotal - $totalExpenses;

    return view('billing.daily_close', compact(
        'date',
        'transactions',
        'byMethod',
        'cashByCurrency',
        'byService',
        'grandTotal',
        'dailyExpenses',
        'totalExpenses',
        'cashExpenses',
        'netCashInDrawer',
        'netXofCashInDrawer',
        'netDailyTotal'
    ));
}


    /**
     * Libération officielle de la chambre (Check-out) avec verrouillage des impayés et passage en ménage
     */
    public function checkoutRoom(Request $request, int $roomId, FneService $fneService): RedirectResponse
{
    $room = Room::findOrFail($roomId);

    if ($room->status !== 'occupied') {
        return back()->with('error', "La Chambre {$room->number} n'est pas actuellement occupée.");
    }

    // 1. Récupérer la réservation active et la carte magnétique
    $checkedInReservation = Reservation::with('customer')
        ->where('room_id', $room->id)
        ->where('status', 'checked_in')
        ->latest('id')
        ->first();

    $activeCard = DB::table('magnetic_cards')
        ->where('room_id', $room->id)
        ->where('is_active', 1)
        ->latest('id')
        ->first();

    $isHourlyStay = ($activeCard && ($activeCard->stay_type ?? 'nightly') === 'hourly')
        || ($checkedInReservation && ((int) $checkedInReservation->nights === 0 || str_contains((string) $checkedInReservation->special_requests, 'Passage Day-Use')));

    if ($isHourlyStay) {
        $hours         = $activeCard ? max(1, (int) ($activeCard->duration_hours ?? 2)) : 2;
        $days          = 0;
        $stayStartDate = $activeCard ? Carbon::parse($activeCard->created_at) : Carbon::parse($checkedInReservation->created_at);
        $roomCost      = $checkedInReservation && (float) $checkedInReservation->total_amount > 0
            ? (float) $checkedInReservation->total_amount
            : (float) ($room->hourly_rate ?? 5000) * $hours;

        // Date/heure prévue de libération (Passage / Horaire)
        $expectedCheckoutDate = $stayStartDate->copy()->addHours($hours);
    } elseif ($checkedInReservation) {
        $hours         = 0;
        $days          = max(1, (int) $checkedInReservation->nights);
        $stayStartDate = Carbon::parse($checkedInReservation->check_in_date)->setTime(14, 0, 0);
        $roomCost      = $room->price_per_night * $days;

        // Date/heure prévue de libération (Réservation : 12h00 le jour du départ)
        $expectedCheckoutDate = $checkedInReservation->check_out_date
            ? Carbon::parse($checkedInReservation->check_out_date)->setTime(12, 0, 0)
            : Carbon::parse($checkedInReservation->check_in_date)->addDays($days)->setTime(12, 0, 0);
    } else {
        $hours         = 0;
        $days          = $activeCard ? max(1, (int) ($activeCard->duration_days ?? 1)) : 1;
        $stayStartDate = $activeCard ? Carbon::parse($activeCard->created_at) : now()->startOfDay();
        $roomCost      = $room->price_per_night * $days;

        // Date/heure prévue de libération (Carte magnétique seule)
        $expectedCheckoutDate = $stayStartDate->copy()->addDays($days)->setTime(12, 0, 0);
    }

    // 2. Cumul de toutes les prestations rattachées à la chambre
    $restoCost = Order::where('room_id', $room->id)
        ->where(function ($q) {
            $q->whereNotIn('status', ['paid', 'completed'])
              ->orWhereNull('status');
        })
        ->sum('total_amount');

    $extraServicesCost = \App\Models\ExtraService::where('room_id', $room->id)
        ->where('payment_status', 'unpaid')
        ->sum('total_amount');

    $activitiesCost = DB::table('activity_bookings')
        ->where('room_id', $room->id)
        ->where('payment_status', 'unpaid')
        ->sum('total_amount');

    $spacesCost = DB::table('space_bookings')
        ->where('room_id', $room->id)
        ->where('status', '!=', 'cancelled')
        ->where('payment_status', '!=', 'paid')
        ->selectRaw('COALESCE(SUM(total_amount - amount_paid), 0) as due')
        ->value('due');

    $totalCost = $roomCost + $restoCost + $extraServicesCost + $activitiesCost + (float) $spacesCost;

    // 3. Vérification des règlements effectués
    $reservationDeposit = $checkedInReservation ? (float) $checkedInReservation->deposit_paid : 0;

    $cutoffDate = $checkedInReservation
        ? Carbon::parse($checkedInReservation->created_at)->addSeconds(5)
        : $stayStartDate->copy()->subMinutes(5);

    $stayBillings = Billing::where('room_id', $room->id)
        ->where('service_type', 'room_booking')
        ->where('status', 'completed')
        ->where('created_at', '>', $cutoffDate)
        ->get();

    $stayPayments = $stayBillings->sum('amount_paid');
    $totalPaid    = $reservationDeposit + $stayPayments;
    $remaining    = max(0, $totalCost - $totalPaid);

    // 4. Verrouillage de sécurité si impayé
    if ($remaining > 0) {
        $resteFormate = number_format($remaining, 0, ',', ' ');
        return back()->with('error', "Check-out bloqué : il reste un solde impayé de {$resteFormate} F sur la Chambre {$room->number}. Veuillez d'abord encaisser le règlement.");
    }

    // 4 bis. Demande de confirmation si la date/heure de libération n'est pas atteinte (même si solde = 0)
    if (now()->lt($expectedCheckoutDate) && !$request->boolean('confirm_early_checkout')) {
        $dateFormatee = $isHourlyStay
            ? $expectedCheckoutDate->format('d/m/Y à H:i')
            : $expectedCheckoutDate->format('d/m/Y à 12:00');

        return back()->with('confirm_early_checkout_data', [
            'room_id'       => $room->id,
            'room_number'   => $room->number,
            'expected_date' => $dateFormatee,
        ]);
    }

    $lastPaymentMethod = $stayBillings->last()?->payment_method ?? 'cash';

    // 5. Exécution atomique : libération chambre + génération facture FNE (avec TVA & Taxe de séjour configurées)
    $invoice = DB::transaction(function () use (
        $room,
        $checkedInReservation,
        $isHourlyStay,
        $hours,
        $days,
        $roomCost,
        $restoCost,
        $extraServicesCost,
        $activitiesCost,
        $spacesCost,
        $totalCost,
        $lastPaymentMethod
    ) {
        DB::table('magnetic_cards')
            ->where('room_id', $room->id)
            ->where('is_active', 1)
            ->update(['is_active' => 0, 'updated_at' => now()]);

        if ($checkedInReservation) {
            $checkedInReservation->update([
                'status' => 'completed',
                // Optionnel : si vous avez une colonne pour tracer la vraie date de départ :
                // 'actual_check_out' => now(),
            ]);
        }

        $room->update(['status' => 'cleaning']);

         // Basculer automatiquement la climatisation en MODE ÉCO (26°C)
         \App\Http\Controllers\EnergyIotController::syncRoomEnergy($room->id);


            // Paramètres fiscaux depuis /settings
            $settings    = \App\Models\HotelSetting::current();
        $vatRate     = (float) ($settings->vat_rate ?? 18);
        $vatDivider  = 1 + ($vatRate / 100);
        $taxCodes    = $vatRate > 0 ? ['TVA'] : ['EXO'];

        // Taxe touristique par nuitée (exonérée de TVA)
        $nightsCount = $isHourlyStay ? 0 : max(1, $days);
        $touristTax  = round($nightsCount * (float) ($settings->tourist_tax_per_night ?? 0), 2);

        // Montant HT et TVA calculés hors taxe touristique
        $taxableTtc  = max(0, $totalCost - $touristTax);
        $subtotalHt  = round($taxableTtc / $vatDivider, 2);
        $taxAmount   = round($taxableTtc - $subtotalHt, 2);

        $clientName  = $checkedInReservation?->customer?->full_name ?? "Client Chambre {$room->number}";
        $clientPhone = $checkedInReservation?->customer?->phone ?? null;
        $clientEmail = $checkedInReservation?->customer?->email ?? null;
        $clientNcc   = $checkedInReservation?->customer?->ncc ?? null;

        $invoice = Invoice::create([
            'invoice_number' => 'FAC-' . now()->format('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
            'reservation_id' => $checkedInReservation?->id,
            'user_id'        => auth::id(),
            'cashier_name'   => auth::user()?->name ?? 'Réception',
            'client_name'    => $clientName,
            'client_ncc'     => $clientNcc,
            'client_phone'   => $clientPhone,
            'client_email'   => $clientEmail,
            'invoice_type'   => !empty($clientNcc) ? 'B2B' : 'B2C',
            'subtotal_ht'    => $subtotalHt,
            'tax_amount'     => $taxAmount,
            'tourist_tax'    => $touristTax,
            'total_ttc'      => $totalCost,
            'payment_method' => $lastPaymentMethod,
            'fne_status'     => 'pending',
        ]);

        // Ligne 1 : Hébergement
        $roomTaxableTtc = max(0, $roomCost - $touristTax);
        if ($roomTaxableTtc > 0) {
            $qty         = $isHourlyStay ? $hours : $days;
            $lineTotalHt = round($roomTaxableTtc / $vatDivider, 2);
            $unitHt      = round($lineTotalHt / max(1, $qty), 2);
            $label       = $isHourlyStay
                ? "Passage Chambre {$room->number} ({$hours}h)"
                : "Hébergement Chambre {$room->number} - " . strtoupper($room->type) . " ({$days} nuit(s))";

            $invoice->items()->create([
                'code'          => 'CH-' . $room->number,
                'description'   => $label,
                'quantity'      => $qty,
                'unit_price_ht' => $unitHt,
                'discount'      => 0,
                'tax_codes'     => $taxCodes,
                'total_ht'      => $lineTotalHt,
            ]);
        }

        // Ligne 2 : Taxe touristique / de séjour (si > 0)
        if ($touristTax > 0) {
            $invoice->items()->create([
                'code'          => 'TAX-SEJOUR',
                'description'   => "Taxe touristique / de séjour ({$nightsCount} nuit(s))",
                'quantity'      => $nightsCount,
                'unit_price_ht' => (float) $settings->tourist_tax_per_night,
                'discount'      => 0,
                'tax_codes'     => ['EXO'],
                'total_ht'      => $touristTax,
            ]);
        }

            // Ligne 3 : Restauration & Bar
            if ($restoCost > 0) {
                $restoHt = round($restoCost / $vatDivider, 2);
                $invoice->items()->create([
                    'code'          => 'RESTO-CH',
                    'description'   => "Consommations Restaurant & Bar (Chambre {$room->number})",
                    'quantity'      => 1,
                    'unit_price_ht' => $restoHt,
                    'discount'      => 0,
                    'tax_codes'     => $taxCodes,
                    'total_ht'      => $restoHt,
                ]);
            }

            // Ligne 4 : Prestations annexes (Pressing, Loisirs, Salles)
            $otherExtrasTotal = $extraServicesCost + $activitiesCost + (float) $spacesCost;
            if ($otherExtrasTotal > 0) {
                $extrasHt = round($otherExtrasTotal / $vatDivider, 2);
                $invoice->items()->create([
                    'code'          => 'EXTRAS-CH',
                    'description'   => "Prestations Annexes (Pressing, Loisirs / Salles - Ch. {$room->number})",
                    'quantity'      => 1,
                    'unit_price_ht' => $extrasHt,
                    'discount'      => 0,
                    'tax_codes'     => $taxCodes,
                    'total_ht'      => $extrasHt,
                ]);
            }

            return $invoice;
        });

        // 6. Certification FNE immédiate avec repli Queue en cas de coupure
        $fneMessage = '';
        try {
            $certified = $fneService->certifyInvoice($invoice);
            if ($certified->fne_status === 'certified') {
                $fneMessage = " • Facture normalisée DGI émise : {$certified->fne_reference}.";
            }
        } catch (\Exception $e) {
            CertifyInvoiceFneJob::dispatch($invoice);
            $fneMessage = " • Facture créée (certification DGI mise en file d'attente).";
        }

        return redirect()->route('billing.index')
            ->with('success', "Check-out validé : la Chambre {$room->number} est passée en 'À nettoyer'{$fneMessage}");
    }


    public function cancelWithCreditNote(Request $request, Invoice $invoice, FneService $fneService)
    {
        try {
            $creditNote = $fneService->createCreditNote($invoice, $request->input('reason', 'Annulation séjour'));

            return redirect()
                ->route('invoices.show', $creditNote)
                ->with('success', "Facture d'avoir générée et certifiée DGI : {$creditNote->fne_reference}");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function certify(Invoice $invoice, FneService $fneService): RedirectResponse
    {
        if ($invoice->isCertified()) {
            return back()->with('info', "Cette facture est déjà certifiée ({$invoice->fne_reference}).");
        }

        try {
            $certified = $fneService->certifyInvoice($invoice);

            if ($certified->fne_status === 'skipped') {
                return back()->with('info', 'Facture enregistrée (module FNE désactivé dans les paramètres).');
            }

            return back()->with('success', "Facture certifiée DGI avec succès : {$certified->fne_reference}");
        } catch (Exception $e) {
            // En cas de coupure DGI/Internet, on met en file d'attente pour réessayer automatiquement
            CertifyInvoiceFneJob::dispatch($invoice);

            return back()->with('warning', "Serveur DGI temporairement indisponible. La facture a été mise en file d'attente automatique. Détail : " . $e->getMessage());
        }
    }

    /**
     * Annule une facture certifiée en générant une facture d'avoir FNE.
     */
    public function createCreditNote(Request $request, Invoice $invoice, FneService $fneService): RedirectResponse
    {
        $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $creditNote = $fneService->createCreditNote(
                $invoice,
                $request->input('reason', 'Annulation ou rectification séjour')
            );

            return redirect()
                ->route('billing.index')
                ->with('success', "Facture d'avoir créée et certifiée DGI : {$creditNote->fne_reference}");
        } catch (Exception $e) {
            return back()->with('error', "Impossible de créer l'avoir : " . $e->getMessage());
        }
    }


    /**
     * Génère et affiche le PDF de la facture avec QR Code DGI et vignette FNE.
     */
    public function downloadPdf(Invoice $invoice): Response
    {
        $invoice->load(['items', 'parentInvoice']);

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));

        return $pdf->stream("Facture-{$invoice->invoice_number}.pdf");
    }
    /**
     * Émet une facture normalisée FNE à la demande depuis une ligne du Grand Livre (Billing).
     */
    public function generateFneFromBilling(Request $request, $billingId, FneService $fneService): RedirectResponse
    {
        $billing = Billing::with('room', 'invoice')->findOrFail($billingId);

        $validated = $request->validate([
            'client_name'  => ['required', 'string', 'max:255'],
            'client_ncc'   => ['nullable', 'string', 'max:50'],
            'client_phone' => ['nullable', 'string', 'max:30'],
            'client_email' => ['nullable', 'email', 'max:255'],
        ]);

        try {
            $invoice = $fneService->issueInvoiceFromBilling(
                $billing,
                $validated['client_name'],
                $validated['client_ncc'] ?? null,
                $validated['client_phone'] ?? null,
                $validated['client_email'] ?? null
            );

            return back()
                ->with('success', "Facture normalisée FNE générée et certifiée : {$invoice->fne_reference}")
                ->with('print_fne_id', $invoice->id);
        } catch (Exception $e) {
            if ($billing->fresh()->invoice) {
                CertifyInvoiceFneJob::dispatch($billing->fresh()->invoice);
            }
            return back()->with('warning', "Facture enregistrée mais certification DGI en attente : " . $e->getMessage());

            }
    }

      public function payActivity(Request $request, int $id)
    {
        $activity = DB::table('activity_bookings')
            ->join('hotel_activities', 'activity_bookings.hotel_activity_id', '=', 'hotel_activities.id')
            ->where('activity_bookings.id', $id)
            ->select('activity_bookings.*', 'hotel_activities.category as activity_category')
            ->firstOrFail();

        DB::transaction(function () use ($activity, $request) {
            DB::table('activity_bookings')->where('id', $activity->id)->update([
                'payment_status' => 'paid',
                'updated_at'     => now(),
            ]);

            Billing::create([
                'receipt_number' => Billing::generateReceiptNumber(),
                'room_id'        => $activity->room_id,
                'service_type'   => $activity->activity_category ?? 'activite',
                'amount_paid'    => (float) $activity->total_amount,
                'payment_method' => $request->input('payment_method', 'cash'),
                'status'         => 'completed',
            ]);
        });

        return back()->with('success', 'Activité encaissée et ajoutée au Grand Livre des Recettes.');
    }

    /**
     * État Récapitulatif Fiscal Mensuel (TVA 18% & Taxe Touristique - DGI Côte d'Ivoire).
     */
    /**
     * État Récapitulatif Fiscal Mensuel (TVA 18% Collectée, TVA Déductible & Taxe Touristique - DGI Côte d'Ivoire).
     */
    public function taxReport(\Illuminate\Http\Request $request)
    {
        $hotelId    = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        $setting    = \App\Models\HotelSetting::current();
        $monthInput = $request->input('month', now()->format('Y-m')); // Format YYYY-MM

        try {
            $periodStart = \Carbon\Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        } catch (\Throwable $e) {
            $periodStart = now()->startOfMonth();
            $monthInput  = $periodStart->format('Y-m');
        }
        $periodEnd = $periodStart->copy()->endOfMonth();

        // 1. Toutes les factures émises sur le mois (ventes & avoirs) isolées par hôtel
        $invoices = \App\Models\Invoice::with(['items', 'parentInvoice'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->orderBy('created_at')
            ->get();

        $salesInvoices = $invoices->where('is_credit_note', false);
        $creditNotes   = $invoices->where('is_credit_note', true);

        // 2. Calculs fiscaux consolidés sur les ventes (Ventes - Avoirs)
        $grossHt      = (float) $salesInvoices->sum('subtotal_ht');
        $creditHt     = (float) $creditNotes->sum(fn ($c) => abs((float) $c->subtotal_ht));
        $netTaxableHt = $grossHt - $creditHt;

        $grossVat        = (float) $salesInvoices->sum('tax_amount');
        $creditVat       = (float) $creditNotes->sum(fn ($c) => abs((float) $c->tax_amount));
        $netVatCollected = $grossVat - $creditVat;

        $grossTouristTax  = (float) $salesInvoices->sum('tourist_tax');
        $creditTouristTax = (float) $creditNotes->sum(fn ($c) => abs((float) $c->tourist_tax));
        $netTouristTax    = $grossTouristTax - $creditTouristTax;

        $netTotalTtc = $netTaxableHt + $netVatCollected + $netTouristTax;

        // 3. Ventilation par statut FNE (Certifiées DGI vs Non certifiées)
        $certifiedCount   = $invoices->where('fne_status', 'certified')->count();
        $uncertifiedCount = $invoices->where('fne_status', '!=', 'certified')->count();

        // 4. Ventilation des encaissements du mois par mode de paiement (isolée par hôtel)
        $monthlyBillings = \App\Models\Billing::where('status', 'completed')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->get();

        $byPaymentMethod = [
            'cash'         => 0,
            'wave'         => 0,
            'orange_money' => 0,
            'mtn_momo'     => 0,
            'moov_money'   => 0,
            'card'         => 0,
            'other'        => 0,
        ];

        foreach ($monthlyBillings as $tx) {
            $m = mb_strtolower(trim((string) $tx->payment_method));
            if (in_array($m, ['cash', 'espèces', 'especes'])) {
                $byPaymentMethod['cash'] += $tx->amount_paid;
            } elseif (str_contains($m, 'wave')) {
                $byPaymentMethod['wave'] += $tx->amount_paid;
            } elseif (str_contains($m, 'orange')) {
                $byPaymentMethod['orange_money'] += $tx->amount_paid;
            } elseif (str_contains($m, 'mtn')) {
                $byPaymentMethod['mtn_momo'] += $tx->amount_paid;
            } elseif (str_contains($m, 'moov')) {
                $byPaymentMethod['moov_money'] += $tx->amount_paid;
            } elseif (in_array($m, ['card', 'carte', 'tpe', 'carte bancaire'])) {
                $byPaymentMethod['card'] += $tx->amount_paid;
            } else {
                $byPaymentMethod['other'] += $tx->amount_paid;
            }
        }

        // 5. Achats & Provisions du mois (TVA Déductible DGI) isolés par hôtel
        $monthlyExpenses = \Illuminate\Support\Facades\DB::table('expenses')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereBetween('expense_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->orderBy('expense_date')
            ->get();

        $purchasesHt   = (float) $monthlyExpenses->sum(fn ($e) => (float) ($e->amount_ht > 0 ? $e->amount_ht : $e->amount));
        $deductibleVat = (float) $monthlyExpenses->sum('vat_amount');
        $purchasesTtc  = (float) $monthlyExpenses->sum('amount');

        // TVA Nette à payer = TVA Collectée - TVA Déductible
        $netVatPayable = $netVatCollected - $deductibleVat;

        // Estimation du nombre de nuitées soumises à la taxe touristique
        $taxPerNight     = (float) ($setting->tourist_tax_per_night ?? 0);
        $estimatedNights = $taxPerNight > 0 ? (int) round($netTouristTax / $taxPerNight) : 0;

        // 6. Cotisations Sociales & Impôts sur Salaires du mois (`payrolls` sur $monthInput) isolés par hôtel
        $monthlyPayrolls = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('payrolls')) {
            $pq = \Illuminate\Support\Facades\DB::table('payrolls')->where('period', $monthInput);
            if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn('payrolls', 'hotel_id')) {
                $pq->where('hotel_id', $hotelId);
            }
            $monthlyPayrolls = $pq->get();
        }

        $payrollGrossTotal = 0.0;
        $payrollItsTotal   = 0.0;
        $payrollCnpsEmp    = 0.0;
        $payrollCnpsPatr   = 0.0;
        $payrollFdfpTotal  = 0.0;

        foreach ($monthlyPayrolls as $p) {
            $gross = (float) $p->base_salary + (float) $p->bonuses;
            $parts = (float) ($p->fiscal_parts ?? 1.0);
            $calc  = \App\Http\Controllers\PayrollController::calculateIvorianTaxes($gross, $parts);

            $payrollGrossTotal += $gross;
            $payrollCnpsEmp    += (float) $p->cnps_deduction > 0 ? (float) $p->cnps_deduction : $calc['cnps_employee'];
            $payrollItsTotal   += (float) ($p->its_deduction ?? 0) > 0 ? (float) ($p->its_deduction ?? 0) : $calc['its_net'];
            $payrollCnpsPatr   += (float) $p->cnps_employer > 0 ? (float) $p->cnps_employer : $calc['cnps_employer'];
            $payrollFdfpTotal  += (float) $p->fdfp_employer > 0 ? (float) $p->fdfp_employer : $calc['fdfp_employer'];
        }

        $payrollCnpsTotal = $payrollCnpsEmp + $payrollCnpsPatr;

        // Total DGI = TVA nette à payer (si > 0) + Taxe Touristique + ITS retenu sur salaires
        $totalDgiPayable  = max(0, $netVatPayable) + $netTouristTax + $payrollItsTotal;
        // Total Administrations (DGI + CNPS + FDFP)
        $totalAllTaxesDue = $totalDgiPayable + $payrollCnpsTotal + $payrollFdfpTotal;

        $summary = [
            'gross_ht'            => $grossHt,
            'credit_ht'           => $creditHt,
            'net_taxable_ht'      => $netTaxableHt,
            'gross_vat'           => $grossVat,
            'credit_vat'          => $creditVat,
            'net_vat_collected'   => $netVatCollected,
            'purchases_ht'        => $purchasesHt,
            'deductible_vat'      => $deductibleVat,
            'purchases_ttc'       => $purchasesTtc,
            'net_vat_payable'     => $netVatPayable,
            'gross_tourist_tax'   => $grossTouristTax,
            'credit_tourist_tax'  => $creditTouristTax,
            'net_tourist_tax'     => $netTouristTax,
            'net_total_ttc'       => $netTotalTtc,
            'sales_count'         => $salesInvoices->count(),
            'credits_count'       => $creditNotes->count(),
            'certified_count'     => $certifiedCount,
            'uncertified_count'   => $uncertifiedCount,
            'estimated_nights'    => $estimatedNights,
            'payroll_count'       => $monthlyPayrolls->count(),
            'payroll_gross_total' => $payrollGrossTotal,
            'payroll_its_total'   => $payrollItsTotal,
            'payroll_cnps_emp'    => $payrollCnpsEmp,
            'payroll_cnps_patr'   => $payrollCnpsPatr,
            'payroll_cnps_total'  => $payrollCnpsTotal,
            'payroll_fdfp_total'  => $payrollFdfpTotal,
            'total_dgi_payable'   => $totalDgiPayable,
            'total_all_taxes_due' => $totalAllTaxesDue,
        ];

        return view('billing.tax_report', compact(
            'setting',
            'monthInput',
            'periodStart',
            'periodEnd',
            'invoices',
            'monthlyExpenses',
            'summary',
            'byPaymentMethod'
        ));
    }

    /**
     * Export CSV (Excel) de l'État Récapitulatif TVA & Taxe Touristique pour le cabinet comptable / DGI.
     */
    public function exportTaxReportCsv(\Illuminate\Http\Request $request)
    {
        $monthInput = $request->input('month', now()->format('Y-m'));
        try {
            $periodStart = \Carbon\Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        } catch (\Throwable $e) {
            $periodStart = now()->startOfMonth();
            $monthInput  = $periodStart->format('Y-m');
        }
        $periodEnd = $periodStart->copy()->endOfMonth();

        $invoices = \App\Models\Invoice::whereBetween('created_at', [$periodStart, $periodEnd])
            ->orderBy('created_at')
            ->get();

        $fileName = "declaration_fiscale_DGI_{$monthInput}.csv";
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($invoices) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 pour Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Date',
                'N° Facture Interne',
                'Type Document',
                'Client',
                'NCC Client',
                'Base HT (FCFA)',
                'TVA Collectee (FCFA)',
                'Taxe Touristique (FCFA)',
                'Total TTC (FCFA)',
                'Mode Paiement',
                'Statut FNE',
                'Reference FNE DGI',
            ], ';');

            foreach ($invoices as $inv) {
                $sign = $inv->is_credit_note ? -1 : 1;
                fputcsv($handle, [
                    $inv->created_at->format('d/m/Y H:i'),
                    $inv->invoice_number,
                    $inv->is_credit_note ? 'AVOIR' : 'FACTURE VENTE',
                    $inv->client_name,
                    $inv->client_ncc ?? '',
                    $sign * abs((float) $inv->subtotal_ht),
                    $sign * abs((float) $inv->tax_amount),
                    $sign * abs((float) $inv->tourist_tax),
                    $sign * abs((float) $inv->total_ttc),
                    strtoupper((string) $inv->payment_method),
                    strtoupper((string) $inv->fne_status),
                    $inv->fne_reference ?? '',
                ], ';');
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Convertit un encaissement éventuel en devise étrangère (EUR, USD, GBP) vers le Franc CFA (XOF).
     */
    private function resolveCurrencyPayment(\Illuminate\Http\Request $request, float $fallbackXofAmount): array
    {
        $setting      = \App\Models\HotelSetting::current();
        $currencyCode = strtoupper((string) $request->input('currency_code', 'XOF'));

        $rates = [
            'XOF' => 1.0,
            'EUR' => (float) ($setting->eur_rate ?? 655.957),
            'USD' => (float) ($setting->usd_rate ?? 610.0),
            'GBP' => (float) ($setting->gbp_rate ?? 770.0),
        ];

        $exchangeRate  = $rates[$currencyCode] ?? 1.0;
        $foreignAmount = $currencyCode !== 'XOF'
            ? (float) $request->input('foreign_amount', 0)
            : null;

        if ($currencyCode !== 'XOF' && $foreignAmount > 0) {
            $amountXof = (int) round($foreignAmount * $exchangeRate);
        } else {
            $currencyCode  = 'XOF';
            $exchangeRate  = 1.0;
            $foreignAmount = null;
            $amountXof     = (int) round($fallbackXofAmount);
        }

        return [
            'amount_paid'    => $amountXof,
            'currency_code'  => $currencyCode,
            'exchange_rate'  => $exchangeRate,
            'foreign_amount' => $foreignAmount,
        ];
    }



}



