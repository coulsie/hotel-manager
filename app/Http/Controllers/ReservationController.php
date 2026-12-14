<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Customer;
use App\Models\Room;
use Illuminate\Http\Request;
use App\Models\Billing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


use Carbon\Carbon;


class ReservationController extends Controller
{
    /**
     * Affiche le planning des réservations futures, le formulaire de création et le fichier clients.
     */
    public function index(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $reservations = Reservation::with(['customer', 'room'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->where('nights', '>', 0)
            ->latest('check_in_date')
            ->paginate(15);

        $rooms = Room::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('number')
            ->get();

        $customers = Customer::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('full_name')
            ->get();

        $referrers = DB::table('referrers')
            ->where('is_active', true)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('name')
            ->get();

        $companies = DB::table('companies')
            ->where('is_active', true)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('name')
            ->get();

        // Statistiques rapides (isolées par hôtel)
        $stats = [
            'arrivals_today' => Reservation::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->where('status', 'confirmed')
                ->whereDate('check_in_date', today())
                ->count(),
            'upcoming_count' => Reservation::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->where('status', 'confirmed')
                ->whereDate('check_in_date', '>=', today())
                ->count(),
            'deposits_total' => Reservation::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
                ->where('status', 'confirmed')
                ->sum('deposit_paid'),
        ];

        $activePricingRules = DB::table('pricing_rules')
            ->where('is_active', true)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderByDesc('priority')
            ->get();

        return view('reservations.index', compact(
            'reservations',
            'rooms',
            'customers',
            'referrers',
            'companies',
            'stats',
            'activePricingRules'
        ));
    }

    /**
     * Supprime définitivement une réservation.
     */
    public function destroy(Reservation $reservation)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $reservation->hotel_id !== (int) $hotelId, 403);

        if ($reservation->status === 'checked_in') {
            return back()->withErrors(['delete' => 'Impossible de supprimer une réservation dont le client est déjà en séjour.']);
        }

        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'La réservation a été supprimée.');
    }

    /**
     * Convertit une réservation confirmée en arrivée effective (Check-in).
     */
    public function convertToCheckin(Reservation $reservation)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $reservation->hotel_id !== (int) $hotelId, 403);

        if ($reservation->room->status === 'occupied') {
            return back()->withErrors(['checkin' => "La chambre {$reservation->room->number} est encore occupée. Veuillez libérer la chambre avant d'effectuer le check-in."]);
        }

        $reservation->update(['status' => 'checked_in']);
        $reservation->room->update(['status' => 'occupied']);

        return redirect()->route('reservations.index')
            ->with('success', "Check-in validé pour {$reservation->customer->full_name} dans la chambre {$reservation->room->number}.");
    }

    /**
     * Annule une réservation future.
     */
    public function cancel(Reservation $reservation)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $reservation->hotel_id !== (int) $hotelId, 403);

        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('reservations.index')
            ->with('success', 'La réservation a été annulée.');
    }

    /**
     * Affiche la fiche de police imprimable du client.
     */
    public function policeForm(Reservation $reservation)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $reservation->hotel_id !== (int) $hotelId, 403);

        $reservation->load(['customer', 'room']);
        return view('reservations.police_form', compact('reservation'));
    }

    /**
     * Enregistre une nouvelle réservation future avec double contrôle de dates et disponibilité.
     */
    public function store(Request $request)
    {
               $validated = $request->validate([
            'customer_id'      => 'nullable|exists:customers,id',
            'full_name'        => 'required_without:customer_id|nullable|string|max:191',
            'phone'            => 'required_without:customer_id|nullable|string|max:191',
            'nationality'      => 'nullable|string|max:100',
            'id_type'          => 'nullable|string|max:50',
            'id_card_number'   => 'nullable|string|max:191',
            'address'          => 'nullable|string|max:255',
            'room_id'          => 'required|exists:rooms,id',
            'referrer_id'      => 'nullable|exists:referrers,id',
            'company_id'       => 'nullable|exists:companies,id',
            'check_in_date'    => 'required|date|after_or_equal:today',
            'check_out_date'   => 'required|date|after:check_in_date',
            'deposit_paid'     => 'nullable|numeric|min:0',
            'payment_method'   => 'nullable|string|max:50',
            'provenance'       => 'nullable|string|max:191',
            'destination'      => 'nullable|string|max:191',
            'special_requests' => 'nullable|string',
        ], [
            'check_out_date.after' => 'La date de départ doit être strictement supérieure à la date d\'arrivée (minimum 1 nuit).',
        ]);

        // 1. Vérification complète de disponibilité sur les dates précises
        $availability = $this->checkRoomAvailability(
            (int) $validated['room_id'],
            $validated['check_in_date'],
            $validated['check_out_date']
        );

        if ($availability) {
            return back()
                ->with('error', $availability['error'])
                ->with('info', $availability['info'])
                ->withInput();
        }

        // 2. Récupération ou création de la fiche client & chargement de la chambre
        if (!empty($validated['customer_id'])) {
            $customer = Customer::findOrFail($validated['customer_id']);
        } else {
            $customer = Customer::updateOrCreate(
                ['phone' => $validated['phone']],
                [
                    'full_name'      => $validated['full_name'],
                    'nationality'    => $validated['nationality'] ?? 'Ivoirienne',
                    'id_type'        => $validated['id_type'] ?? 'CNI',
                    'id_card_number' => $validated['id_card_number'] ?? null,
                    'address'        => $validated['address'] ?? null,
                ]
            );
        }

        $room = Room::findOrFail($validated['room_id']);

        // 3. Calcul du tarif dynamique (Yield Management : week-end, saison, événements)
        $pricing = \App\Http\Controllers\YieldPricingController::computeStayPricing(
            (float) $room->price_per_night,
            $room->type,
            $validated['check_in_date'],
            $validated['check_out_date']
        );

        $nights      = $pricing['nights'];
        $grossAmount = $pricing['dynamic_total'];
        $totalAmount = $grossAmount;
        $company     = null;

        // 4. Application de la remise B2B (Entreprise) ou Fidélité VIP + contrôle du plafond B2B
        if (!empty($validated['company_id'])) {
            $company = DB::table('companies')->where('id', $validated['company_id'])->first();
            if ($company) {
                $discountRate = (float) ($company->negotiated_discount ?? 0);
                if ($discountRate > 0) {
                    $totalAmount = round($grossAmount * (1 - ($discountRate / 100)), 0);
                }

                // Vérification du plafond d'encours de l'entreprise
                $currentUnpaid = (float) DB::table('reservations')
                    ->where('company_id', $company->id)
                    ->where('status', '!=', 'cancelled')
                    ->whereNull('corporate_settled_at')
                    ->selectRaw('COALESCE(SUM(total_amount - deposit_paid), 0) as due')
                    ->value('due');

                $depositPaidCheck = (float) ($validated['deposit_paid'] ?? 0);
                $newExposure      = $currentUnpaid + max(0, $totalAmount - $depositPaidCheck);
                $creditLimit      = (float) ($company->credit_limit ?? 0);

                if ($creditLimit > 0 && $newExposure > $creditLimit) {
                    $limitFmt = number_format($creditLimit, 0, ',', ' ');
                    $expFmt   = number_format($newExposure, 0, ',', ' ');
                    return back()
                        ->with('error', "Plafond d'encours dépassé pour {$company->name} : encours projeté ({$expFmt} F) supérieur à la limite autorisée ({$limitFmt} F).")
                        ->withInput();
                }
            }
        } elseif (!empty($customer->loyalty_discount) && (float) $customer->loyalty_discount > 0) {
            $loyaltyRate = (float) $customer->loyalty_discount;
            $totalAmount = round($grossAmount * (1 - ($loyaltyRate / 100)), 0);
        }

        $depositPaid = (float) ($validated['deposit_paid'] ?? 0);

        if ($depositPaid > $totalAmount) {
            $maxFormate = number_format($totalAmount, 0, ',', ' ');
            return back()
                ->withErrors(['deposit_paid' => "Montant invalide : les arrhes ne peuvent pas dépasser le coût total net du séjour ({$maxFormate} F CFA)."])
                ->withInput();
        }

        $billing = null;

        // 4. Création de la réservation, commission apporteur éventuelle et arrhes
        DB::transaction(function () use ($validated, $customer, $room, $nights, $totalAmount, $depositPaid, &$billing) {
            $reservation = Reservation::create([
                'customer_id'      => $customer->id,
                'room_id'          => $room->id,
                'referrer_id'      => $validated['referrer_id'] ?? null,
                'company_id'       => $validated['company_id'] ?? null,
                'check_in_date'    => $validated['check_in_date'],
                'check_out_date'   => $validated['check_out_date'],
                'nights'           => $nights,
                'total_amount'     => $totalAmount,
                'deposit_paid'     => $depositPaid,
                'status'           => 'confirmed',
                'provenance'       => $validated['provenance'] ?? null,
                'destination'      => $validated['destination'] ?? null,
                'special_requests' => $validated['special_requests'] ?? null,
            ]);


            // Calcul et enregistrement automatique de la commission apporteur / OTA
            if (!empty($validated['referrer_id'])) {
                \App\Http\Controllers\ReferralController::recordForReservation(
                    $reservation->id,
                    (int) $validated['referrer_id'],
                    (float) $totalAmount,
                    (string) $room->number,
                    (string) $customer->full_name
                );
            }

            if ($depositPaid > 0) {
                $rawMethod = mb_strtolower(trim((string) ($validated['payment_method'] ?? 'cash')));
                $normalizedMethod = match (true) {
                    str_contains($rawMethod, 'wave')                       => 'wave',
                    str_contains($rawMethod, 'orange')                     => 'orange_money',
                    str_contains($rawMethod, 'mtn')                        => 'mtn_momo',
                    str_contains($rawMethod, 'moov')                       => 'moov_money',
                    in_array($rawMethod, ['card', 'carte', 'tpe'])         => 'card',
                    default                                                => 'cash',
                };

                $billing = Billing::create([
                    'receipt_number' => Billing::generateReceiptNumber(),
                    'room_id'        => $room->id,
                    'service_type'   => 'room_booking',
                    'amount_paid'    => $depositPaid,
                    'payment_method' => $normalizedMethod,
                    'status'         => 'completed',
                ]);
            }
        });

        if ($billing) {
            return redirect()->route('billing.payments')
                ->with('success', "Réservation confirmée pour {$customer->full_name} et arrhes encaissées (Reçu n° {$billing->receipt_number}).")
                ->with('print_billing_id', $billing->id);
        }

        return redirect()->route('reservations.index')
            ->with('success', "Réservation confirmée pour {$customer->full_name} (Chambre {$room->number} - {$nights} nuit(s)).");
    }
    /**
     * Met à jour une réservation existante avec contrôle des dates et des conflits.
     */
       public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'check_in_date'  => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'deposit_paid'   => 'nullable|numeric|min:0',
        ], [
            'check_out_date.after' => 'La date de départ doit être strictement supérieure à la date d\'arrivée.',
        ]);

        // Vérification de disponibilité en excluant cette réservation
        $availabilityError = $this->checkRoomAvailability(
            $validated['room_id'],
            $validated['check_in_date'],
            $validated['check_out_date'],
            $reservation->id
        );

        if ($availabilityError) {
            return back()->withErrors(['room_id' => $availabilityError]);
        }

        $room = Room::findOrFail($validated['room_id']);
        $nights = Carbon::parse($validated['check_in_date'])->diffInDays(Carbon::parse($validated['check_out_date']));
        $totalAmount = $nights * $room->price_per_night;
        $depositPaid = (float) ($validated['deposit_paid'] ?? 0);

        // 1. Sécurité financière : bloquer tout acompte supérieur au total du séjour
        if ($depositPaid > $totalAmount) {
            $maxFormate = number_format($totalAmount, 0, ',', ' ');
            return back()
                ->withErrors(['deposit_paid' => "Montant invalide : les arrhes ne peuvent pas dépasser le coût total du séjour ({$maxFormate} F CFA)."]);
        }

        DB::transaction(function () use ($reservation, $room, $validated, $nights, $totalAmount, $depositPaid) {
            // 2. Synchronisation du reçu dans le Grand Livre (Billing) si un reçu d'arrhes existe déjà
            $linkedBilling = Billing::where('room_id', $reservation->room_id)
                ->whereIn('service_type', ['room_booking', 'reservation_deposit'])
                ->whereBetween('created_at', [
                    Carbon::parse($reservation->created_at)->subMinute(),
                    Carbon::parse($reservation->created_at)->addMinute(),
                ])
                ->first();

            if ($linkedBilling) {
                if ($depositPaid > 0) {
                    $linkedBilling->update([
                        'room_id'     => $room->id,
                        'amount_paid' => $depositPaid,
                    ]);
                } else {
                    $linkedBilling->delete();
                }
            } elseif ($depositPaid > 0) {
                // Si aucun acompte n'avait été versé initialement mais qu'on en ajoute un lors de la modification
                Billing::create([
                    'receipt_number' => Billing::generateReceiptNumber(),
                    'room_id'        => $room->id,
                    'service_type'   => 'room_booking',
                    'amount_paid'    => $depositPaid,
                    'payment_method' => 'cash',
                    'status'         => 'completed',
                ]);
            }

            // 3. Mise à jour de la réservation
            $reservation->update([
                'room_id'        => $room->id,
                'check_in_date'  => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'nights'         => $nights,
                'total_amount'   => $totalAmount,
                'deposit_paid'   => $depositPaid,
            ]);
        });

        return redirect()->route('reservations.index')
            ->with('success', 'La réservation et le reçu associé ont été mis à jour avec succès.');
    }


    /**
     * Vérifie si la chambre demandée est libre et propose des alternatives ou signale l'hôtel complet.
     */
       /**
     * Vérifie si la chambre demandée est libre et propose des alternatives ou signale l'hôtel complet.
     */
     private function checkRoomAvailability(int $roomId, string $checkIn, string $checkOut, ?int $ignoreReservationId = null): ?array
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $room = Room::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->findOrFail($roomId);

        $targetHotelId = $room->hotel_id ?? $hotelId;
        $inDate        = Carbon::parse($checkIn)->startOfDay();
        $outDate       = Carbon::parse($checkOut)->startOfDay();
        $inStr         = $inDate->toDateString();
        $outStr        = $outDate->toDateString();
        $inFormatted   = $inDate->format('d/m/Y');
        $outFormatted  = $outDate->format('d/m/Y');

        $conflictReason = null;

        // 1. Maintenance
        if ($room->status === 'maintenance') {
            $conflictReason = "en maintenance";
        }

        // 2. Occupation en cours (carte magnétique active)
        if (!$conflictReason && $room->status === 'occupied') {
            $activeCard = DB::table('magnetic_cards')
                ->where('room_id', $roomId)
                ->where('is_active', 1)
                ->latest('id')
                ->first();

            $occStart = $activeCard ? Carbon::parse($activeCard->created_at)->startOfDay() : now()->startOfDay();
            $occEnd   = ($activeCard && !empty($activeCard->expires_at))
                ? Carbon::parse($activeCard->expires_at)->startOfDay()
                : $occStart->copy()->addDays(max(1, (int) ($activeCard->duration_days ?? 1)));

            if ($occStart->lt($outDate) && $occEnd->gt($inDate)) {
                $conflictReason = "actuellement occupée jusqu'au " . $occEnd->format('d/m/Y');
            }
        }

        // 3. Réservation antérieure sur la même période
        if (!$conflictReason) {
            $existingRes = Reservation::with('customer')
                ->where('room_id', $roomId)
                ->when($targetHotelId, fn ($q) => $q->where('hotel_id', $targetHotelId))
                ->when($ignoreReservationId, fn ($q) => $q->where('id', '!=', $ignoreReservationId))
                ->whereIn('status', ['confirmed', 'checked_in'])
                ->whereDate('check_in_date', '<', $outStr)
                ->whereDate('check_out_date', '>', $inStr)
                ->first();

            if ($existingRes) {
                $resIn  = Carbon::parse($existingRes->check_in_date)->format('d/m/Y');
                $resOut = Carbon::parse($existingRes->check_out_date)->format('d/m/Y');
                $client = $existingRes->customer->full_name ?? 'un autre client';
                $conflictReason = "déjà réservée du {$resIn} au {$resOut} pour {$client}";
            }
        }

        if (!$conflictReason) {
            return null;
        }

        // 4. Recherche des chambres libres sur ce créneau dans CET hôtel uniquement
        $busyByReservationIds = Reservation::query()
            ->when($targetHotelId, fn ($q) => $q->where('hotel_id', $targetHotelId))
            ->when($ignoreReservationId, fn ($q) => $q->where('id', '!=', $ignoreReservationId))
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->whereDate('check_in_date', '<', $outStr)
            ->whereDate('check_out_date', '>', $inStr)
            ->pluck('room_id')
            ->toArray();

        $busyByOccupationIds = [];
        $occupiedRooms = Room::when($targetHotelId, fn ($q) => $q->where('hotel_id', $targetHotelId))
            ->where('status', 'occupied')
            ->get();

        foreach ($occupiedRooms as $occRoom) {
            $card  = DB::table('magnetic_cards')->where('room_id', $occRoom->id)->where('is_active', 1)->latest('id')->first();
            $start = $card ? Carbon::parse($card->created_at)->startOfDay() : now()->startOfDay();
            $end   = ($card && !empty($card->expires_at))
                ? Carbon::parse($card->expires_at)->startOfDay()
                : $start->copy()->addDays(max(1, (int) ($card->duration_days ?? 1)));

            if ($start->lt($outDate) && $end->gt($inDate)) {
                $busyByOccupationIds[] = $occRoom->id;
            }
        }

        $freeRooms = Room::when($targetHotelId, fn ($q) => $q->where('hotel_id', $targetHotelId))
            ->where('status', '!=', 'maintenance')
            ->whereNotIn('id', array_unique(array_merge($busyByReservationIds, $busyByOccupationIds)))
            ->orderBy('number')
            ->get();

        $alertMessage = "Alerte disponibilité : La Chambre {$room->number} est indisponible du {$inFormatted} au {$outFormatted} ({$conflictReason}).";

        $infoMessage = $freeRooms->isEmpty()
            ? "Information : Aucune autre chambre n'est libre dans l'établissement sur cette période."
            : "Information : Chambres libres disponibles du {$inFormatted} au {$outFormatted} — " . $freeRooms->map(fn ($r) => "Ch. {$r->number} ({$r->type})")->implode(', ') . ".";

        return [
            'error' => $alertMessage,
            'info'  => $infoMessage,
        ];
    }


    public function checkin(Reservation $reservation)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;
        abort_if($hotelId && (int) $reservation->hotel_id !== (int) $hotelId, 403);

        if ($reservation->status !== 'confirmed') {
            return back()->with('error', 'Cette réservation a déjà été traitée ou annulée.');
        }

        $room = $reservation->room;

        if ($room->status !== 'available') {
            return back()->with('error', "Impossible d'effectuer le check-in : la Chambre {$room->number} est actuellement indisponible.");
        }

        $targetHotelId = $reservation->hotel_id ?? $room->hotel_id ?? $hotelId ?? 1;

        // Calcul exact des nuitées (ex: 7 nuits) et de la date de départ
        $checkInDate  = Carbon::parse($reservation->check_in_date)->startOfDay();
        $checkOutDate = Carbon::parse($reservation->check_out_date)->startOfDay();
        $nights       = max(1, $checkInDate->diffInDays($checkOutDate));

        $totalAmount  = (float) $reservation->total_amount > 0
            ? (float) $reservation->total_amount
            : ($nights * $room->price_per_night);

        $resteAPayer  = max(0, $totalAmount - $reservation->deposit_paid);

        DB::transaction(function () use ($reservation, $room, $nights, $totalAmount, $checkOutDate, $targetHotelId) {
            // 1. Désactiver toute ancienne carte active sur cette chambre
            DB::table('magnetic_cards')
                ->where('room_id', $room->id)
                ->where('is_active', 1)
                ->update([
                    'is_active'  => 0,
                    'updated_at' => now(),
                ]);

            // 2. Créer la carte magnétique pour ce séjour rattachée à l'hôtel
            $cardData = [
                'card_uid'       => 'RFID_' . strtoupper(Str::random(6)),
                'security_token' => Str::random(32),
                'room_id'        => $room->id,
                'duration_days'  => $nights,
                'expires_at'     => $checkOutDate->copy()->setTime(12, 0, 0),
                'is_active'      => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
            if (\Illuminate\Support\Facades\Schema::hasColumn('magnetic_cards', 'hotel_id')) {
                $cardData['hotel_id'] = $targetHotelId;
            }
            DB::table('magnetic_cards')->insert($cardData);

            // 3. Passer la chambre en "occupied"
            $room->update(['status' => 'occupied']);

            // Activer automatiquement la climatisation (ON - 21°C)
            \App\Http\Controllers\EnergyIotController::syncRoomEnergy($room->id);

            // 4. Mettre à jour la réservation en "checked_in"
            $reservation->update([
                'nights'       => $nights,
                'total_amount' => $totalAmount,
                'status'       => 'checked_in',
            ]);
        });

        $acompteFormate = number_format($reservation->deposit_paid, 0, ',', ' ');
        $resteFormate   = number_format($resteAPayer, 0, ',', ' ');

        return redirect()->route('billing.index')
            ->with('success', "Check-in validé pour {$reservation->customer->full_name} (Ch. {$room->number} - {$nights} nuits). Acompte déjà encaissé : {$acompteFormate} F. Reste à payer : {$resteFormate} F.");
    }


    public function rack(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        // 1. Déterminer le mois affiché (par défaut le mois en cours)
        $monthParam = $request->input('month', now()->format('Y-m'));
        try {
            $startOfMonth = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } catch (\Exception $e) {
            $startOfMonth = now()->startOfMonth();
        }

        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $prevMonth  = $startOfMonth->copy()->subMonth()->format('Y-m');
        $nextMonth  = $startOfMonth->copy()->addMonth()->format('Y-m');

        // 2. Générer la liste de tous les jours du mois
        $days = [];
        for ($d = 1; $d <= $startOfMonth->daysInMonth; $d++) {
            $days[] = $startOfMonth->copy()->day($d);
        }

        // 3. Charger uniquement les chambres de CET hôtel triées par numéro
        $rooms = Room::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('number')
            ->get();

        // 4a. Charger les réservations (confirmées ou en cours) de CET hôtel qui chevauchent ce mois
        $reservations = Reservation::with('customer')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->whereDate('check_in_date', '<=', $endOfMonth->toDateString())
            ->whereDate('check_out_date', '>', $startOfMonth->toDateString())
            ->get();

        // 4b. Charger les séjours directs actifs des chambres de CET hôtel
        $roomIds     = $rooms->pluck('id');
        $activeCards = DB::table('magnetic_cards')
            ->where('is_active', 1)
            ->when($hotelId, fn ($q) => $q->whereIn('room_id', $roomIds))
            ->get();

        // 5. Construire la matrice du Rack (Chambre x Jour)
        $rackMatrix = [];

        foreach ($rooms as $room) {
            $row = [];

            // Chercher une éventuelle carte active pour cette chambre (cas d'un check-in direct sans réservation)
            $roomCard = $activeCards->firstWhere('room_id', $room->id);
            $cardIn   = $roomCard ? Carbon::parse($roomCard->created_at)->toDateString() : null;
            $cardOut  = ($roomCard && $roomCard->expires_at)
                ? Carbon::parse($roomCard->expires_at)->toDateString()
                : ($roomCard ? Carbon::parse($roomCard->created_at)->addDays($roomCard->duration_days ?? 1)->toDateString() : null);

            foreach ($days as $day) {
                $dateStr = $day->toDateString();

                // Priorité 1 : Vérifier dans la table des réservations (confirmed ou checked_in)
                $booking = $reservations->first(function ($res) use ($room, $dateStr) {
                    $in  = Carbon::parse($res->check_in_date)->toDateString();
                    $out = Carbon::parse($res->check_out_date)->toDateString();
                    return $res->room_id == $room->id && $dateStr >= $in && $dateStr < $out;
                });

                if ($booking) {
                    $isFirstDay = (Carbon::parse($booking->check_in_date)->toDateString() === $dateStr);
                    $row[$dateStr] = [
                        'state'     => $booking->status, // 'checked_in' (vert) ou 'confirmed' (orange)
                        'client'    => $booking->customer->full_name ?? 'Client',
                        'dates_txt' => 'Du ' . Carbon::parse($booking->check_in_date)->format('d/m') . ' au ' . Carbon::parse($booking->check_out_date)->format('d/m'),
                        'is_start'  => $isFirstDay,
                    ];
                }
                // Priorité 2 : Vérifier si la chambre est occupée via un check-in direct (carte RFID active)
                elseif ($room->status === 'occupied' && $roomCard && $dateStr >= $cardIn && $dateStr < $cardOut) {
                    $isFirstDay = ($cardIn === $dateStr);
                    $row[$dateStr] = [
                        'state'     => 'checked_in',
                        'client'    => 'Client sur place',
                        'dates_txt' => 'Du ' . Carbon::parse($cardIn)->format('d/m') . ' au ' . Carbon::parse($cardOut)->format('d/m'),
                        'is_start'  => $isFirstDay,
                    ];
                }
                // Priorité 3 : Chambre en maintenance ou libre
                else {
                    $row[$dateStr] = [
                        'state' => ($room->status === 'maintenance') ? 'maintenance' : 'free',
                    ];
                }
            }

            $rackMatrix[] = [
                'room'  => $room,
                'cells' => $row,
            ];
        }

        return view('reservations.rack', compact(
            'startOfMonth',
            'prevMonth',
            'nextMonth',
            'days',
            'rackMatrix'
        ));
    }




}
