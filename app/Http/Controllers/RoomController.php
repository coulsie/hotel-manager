<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use App\Models\MagneticCard;
use Illuminate\Support\Str;
// 👇 AJOUTEZ CES INSTRUCTIONS D'IMPORTATION ICI
use Illuminate\Support\Facades\DB;       // Résout l'erreur : Class 'DB' is not imported
use App\Models\Billing;                  // Résout l'erreur : Class 'Billing' is not imported
use App\Models\Customer;                 // Résout l'erreur : Model: Customer / App\Models\Customer

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }


    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
       public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'number'          => 'required|string|max:50|unique:rooms,number,' . $room->id,
            'type'            => 'required|string|max:191',
            'price_per_night' => 'required|numeric|min:0',
            'hourly_rate'     => 'nullable|numeric|min:0',
            'status'          => 'required|string|in:available,occupied,dirty,maintenance',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['hourly_rate']  = $request->filled('hourly_rate') ? (float) $request->input('hourly_rate') : 5000;
        $validated['allow_hourly'] = $request->boolean('allow_hourly');

        if ($request->hasFile('image')) {
            if ($room->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($room->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($room->image);
            }

            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($validated);

        return redirect()->route('admin.rooms.create')
            ->with('success', "La chambre {$room->number} a été mise à jour.");
    }


       public function destroy(Room $room)
    {
        if ($room->status === 'occupied') {
            return redirect()->route('admin.rooms.create')
                ->withErrors(['delete' => "Impossible de supprimer la chambre {$room->number} car elle est actuellement occupée."]);
        }

        // Supprimer la photo physique sur le disque si elle existe
        if ($room->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($room->image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($room->image);
        }

        $roomNumber = $room->number;
        $room->delete();

        return redirect()->route('admin.rooms.create')
            ->with('success', "La chambre {$roomNumber} a été supprimée.");
    }

    public function create()
    {
        $rooms = Room::orderBy('number')->get();
        return view('admin.rooms.create', compact('rooms'));
    }




    // Afficher le formulaire de Check-in
   public function showCheckinForm()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        // On récupère uniquement les chambres disponibles de l'hôtel connecté
        $rooms = Room::where('status', 'available')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->get();

        $referrersQuery = \Illuminate\Support\Facades\DB::table('referrers')
            ->where('is_active', true);

        if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn('referrers', 'hotel_id')) {
            $referrersQuery->where('hotel_id', $hotelId);
        }

        $referrers = $referrersQuery->orderBy('name')->get();

        return view('rooms.checkin', compact('rooms', 'referrers'));
    }

    // Traiter l'attribution de la carte magnétique
    // Traiter l'attribution de la carte magnétique
    // Traiter l'attribution de la carte magnétique
    public function processCheckin(Request $request)
    {
        // 1. Validation stricte des données du formulaire (Nuitée ou Passage à l'heure)
        $request->validate([
            'customer_name'  => 'required|string|max:191',
            'customer_phone' => 'nullable|string|max:50',
            'id_card_number' => 'nullable|string|max:50',
            'room_id'        => 'required|exists:rooms,id',
            'referrer_id'    => 'nullable|exists:referrers,id',
            'card_uid'       => 'required|string|max:191',
            'stay_type'      => 'nullable|in:nightly,hourly',
            'days'           => 'required_unless:stay_type,hourly|nullable|integer|min:1',
            'hours'          => 'required_if:stay_type,hourly|nullable|integer|min:1|max:24',
            'payment_type'   => 'required|in:full,partial,later',
            'payment_method' => 'required_unless:payment_type,later|nullable|string',
            'amount_paid'    => 'required|numeric|min:0',
        ]);

        $stayType = $request->input('stay_type', 'nightly');
        $room     = Room::findOrFail($request->input('room_id'));

        if ($stayType === 'hourly' && !$room->allow_hourly) {
            return redirect()->back()->withInput()->with('error', "La Chambre {$room->number} n'est pas configurée pour les passages à l'heure.");
        }

        // Vérifier qu'il n'y a pas une réservation confirmée qui chevauche ce séjour
        $days      = $stayType === 'hourly' ? 0 : max(1, (int) $request->input('days', 1));
        $hours     = $stayType === 'hourly' ? max(1, (int) $request->input('hours', 2)) : null;
        $expiresAt = $stayType === 'hourly'
            ? now()->addHours($hours)
            : now()->addDays($days)->setTime(12, 0, 0);

        $conflictReservation = \App\Models\Reservation::where('room_id', $room->id)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->whereDate('check_in_date', '<', $expiresAt->toDateString() === now()->toDateString() ? now()->addDay()->toDateString() : $expiresAt->toDateString())
            ->whereDate('check_out_date', '>', now()->toDateString())
            ->first();

        if ($conflictReservation) {
            return redirect()->back()->withInput()->with('error', "Conflit : la Chambre {$room->number} a déjà une réservation prévue sur ce créneau.");
        }

        DB::beginTransaction();

        try {
            // 2. Création du client dans la table 'customers'
            $customer = Customer::create([
                'full_name'      => $request->input('customer_name'),
                'phone'          => $request->input('customer_phone'),
                'id_card_number' => $request->input('id_card_number'),
            ]);

            // 2.5 Création du dossier de séjour (Nuitée ou Passage à l'heure) pour le Grand Livre & les Encours
            $roomTotalCost = $stayType === 'hourly'
                ? (float) ($room->hourly_rate ?? 5000) * $hours
                : (float) $room->price_per_night * $days;

            $referrerId = $request->filled('referrer_id') ? (int) $request->input('referrer_id') : null;

            $reservation = \App\Models\Reservation::create([
                'customer_id'      => $customer->id,
                'room_id'          => $room->id,
                'referrer_id'      => $referrerId,
                'check_in_date'    => now()->toDateString(),
                'check_out_date'   => $expiresAt->toDateString() === now()->toDateString()
                    ? now()->addDay()->toDateString()
                    : $expiresAt->toDateString(),
                'nights'           => $stayType === 'hourly' ? 0 : $days,
                'total_amount'     => $roomTotalCost,
                'deposit_paid'     => $request->input('payment_type') !== 'later' ? (float) $request->input('amount_paid') : 0,
                'status'           => 'checked_in',
                'special_requests' => $stayType === 'hourly' ? "Passage Day-Use ({$hours}h)" : 'Check-in direct comptoir',
            ]);

            // 2.6 Génération automatique de la commission apporteur / OTA si sélectionné
            if ($referrerId) {
                \App\Http\Controllers\ReferralController::recordForReservation(
                    $reservation->id,
                    $referrerId,
                    $roomTotalCost,
                    (string) $room->number,
                    (string) $customer->full_name
                );
            }

            // 3. Mise à jour du statut de la Chambre
            $room->update([
                'status' => 'occupied',
            ]);

            // 3.5 Enregistrement et encodage de la carte magnétique RFID
            DB::table('magnetic_cards')->insert([
                'card_uid'       => $request->input('card_uid'),
                'security_token' => \Illuminate\Support\Str::random(32),
                'room_id'        => $room->id,
                'stay_type'      => $stayType,
                'duration_days'  => $days,
                'duration_hours' => $hours,
                'expires_at'     => $expiresAt,
                'is_active'      => 1,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // 4. Alimentation de la table billings (si encaissement immédiat ou acompte)
            $billing = null;
            if ($request->input('payment_type') !== 'later' && (float) $request->input('amount_paid') > 0) {
                $rawMethod = mb_strtolower(trim((string) $request->input('payment_method', 'cash')));
                $normalizedMethod = match (true) {
                    str_contains($rawMethod, 'wave')               => 'wave',
                    str_contains($rawMethod, 'orange')             => 'orange_money',
                    str_contains($rawMethod, 'mtn')                => 'mtn_momo',
                    str_contains($rawMethod, 'moov')               => 'moov_money',
                    in_array($rawMethod, ['card', 'carte', 'tpe']) => 'card',
                    default                                        => 'cash',
                };

                $billing = Billing::create([
                    'receipt_number' => Billing::generateReceiptNumber(),
                    'room_id'        => $room->id,
                    'order_id'       => null,
                    'event_ticket_id' => null,
                    'service_type'   => 'room_booking',
                    'amount_paid'    => $request->input('amount_paid'),
                    'payment_method' => $normalizedMethod,
                    'status'         => 'completed',
                ]);
            }

            DB::commit();

            $stayLabel = $stayType === 'hourly'
                ? "Passage {$hours}h (fin à " . $expiresAt->format('H:i') . ")"
                : "{$days} nuit(s)";

            $msg = "Check-in réussi ! {$customer->full_name} installé en Chambre {$room->number} — {$stayLabel}.";
            if ($request->input('payment_type') === 'later') {
                $msg .= " (Frais imputés sur la note de chambre)";
            } else {
                $msg .= " (Reçu encaissé dans le Grand Livre)";
            }

            $redirect = redirect()->route('checkin.form')->with('success', $msg);
            if ($billing) {
                $redirect->with('print_billing_id', $billing->id);
            }

            return $redirect;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', "Une erreur est survenue lors de l'enregistrement : " . $e->getMessage());
        }
    }


    // Afficher la grille de l'état des chambres
  public function statusGrid()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        // On récupère uniquement les chambres de l'hôtel connecté triées par numéro
        $rooms = Room::with(['magneticCards' => function ($query) {
            $query->where('is_active', true)->where('expires_at', '>', now());
        }])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('number', 'asc')
            ->get();

        return view('rooms.status', compact('rooms'));
    }

       public function store(Request $request)
    {
        $request->validate([
            'number'          => 'required|string|max:50|unique:rooms,number',
            'type'            => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'hourly_rate'     => 'nullable|numeric|min:0',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('rooms', 'public');
        }

        Room::create([
            'number'          => $request->number,
            'type'            => $request->type,
            'price_per_night' => $request->price_per_night,
            'hourly_rate'     => $request->filled('hourly_rate') ? (float) $request->hourly_rate : 5000,
            'allow_hourly'    => $request->boolean('allow_hourly'),
            'status'          => 'available',
            'image'           => $imagePath,
        ]);

        return redirect()->route('admin.rooms.create')->with('success', "La chambre {$request->number} a été ajoutée avec succès.");
    }


    // 1. Afficher le tableau de bord du ménage avec la liste des chambres
    public function housekeepingIndex()
    {
        // Récupère toutes les chambres triées par numéro
        $rooms = Room::orderBy('number', 'asc')->get();
        return view('housekeeping.index', compact('rooms'));
    }

    // 2. Changer le statut de propreté d'une chambre en un clic
      public function updateHousekeepingStatus(Request $request, Room $room)
    {
        $request->validate([
            'status' => 'required|string|in:available,occupied,dirty,cleaning,maintenance',
        ]);

        // Sécurité : empêcher de libérer une chambre qui a encore un client en séjour actif
        if ($request->status === 'available') {
            $hasActiveGuest = \App\Models\Reservation::where('room_id', $room->id)
                ->where('status', 'checked_in')
                ->exists();

            if ($hasActiveGuest) {
                return back()->with('error', "Action impossible : un client est actuellement enregistré (check-in) dans la chambre {$room->number}.");
            }
        }

        $room->update(['status' => $request->status]);

        return redirect()->route('housekeeping.index')
            ->with('success', "Le statut de la chambre {$room->number} a été mis à jour avec succès.");
    }

        // Afficher l'historique complet des scans IoT
   public function accessLogsIndex()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $logs = \App\Models\RoomAccessLog::with(['room', 'magneticCard'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('scanned_at', 'desc')
            ->paginate(15); // Pagination pour éviter de surcharger l'affichage

        return view('iot.logs', compact('logs'));
    }

public function earlyCheckout(\App\Models\Room $room)
{
    // 1. Vérification de sécurité : empêche le départ si le séjour n'est pas soldé
    $activeCard = \Illuminate\Support\Facades\DB::table('magnetic_cards')
        ->where('room_id', $room->id)
        ->where('is_active', 1)
        ->latest()
        ->first();

    $days = $activeCard ? ($activeCard->duration_days ?? 1) : 1;
    $stayStartDate = $activeCard ? \Carbon\Carbon::parse($activeCard->created_at) : now()->startOfDay();

    $roomCost = $room->price_per_night * $days;
    $unpaidOrders = \App\Models\Order::where('room_id', $room->id)
        ->whereNotIn('status', ['paid', 'completed'])
        ->sum('total_amount');

    $totalDue = $roomCost + $unpaidOrders;

    $totalPaid = \App\Models\Billing::where('room_id', $room->id)
        ->where('service_type', 'room_booking')
        ->where('status', 'completed')
        ->where('created_at', '>=', $stayStartDate->copy()->subSeconds(5))
        ->sum('amount_paid');

    if ($totalDue > $totalPaid) {
        $remaining = number_format($totalDue - $totalPaid, 0, ',', ' ');
        return redirect()->route('billing.room', $room->id)
            ->with('error', "Check-out bloqué : Il reste {$remaining} F CFA à solder avant de libérer la Chambre {$room->number}.");
    }

    // 2. Désactivation immédiate de la carte magnétique
    \Illuminate\Support\Facades\DB::table('magnetic_cards')
        ->where('room_id', $room->id)
        ->where('is_active', 1)
        ->update([
            'is_active'  => 0,
            'expires_at' => now(),
            'updated_at' => now(),
        ]);

    // 3. Libération de la chambre (passe en 'cleaning' pour le ménage ou 'available')
    $room->update(['status' => 'cleaning']);

    return redirect()->back()
        ->with('success', "Check-out validé ! La Chambre {$room->number} a été libérée (envoyée au ménage) et son badge RFID est désactivé.");
}


public function extendStay(\Illuminate\Http\Request $request, \App\Models\Room $room)
{
    $request->validate([
        'extra_days' => 'required|integer|not_in:0|min:-30|max:60',
    ], [
        'extra_days.not_in' => 'Veuillez saisir une durée supérieure ou égale à 1.',
    ]);

    $delta = (int) $request->input('extra_days'); // Ex: +1 pour prolonger, -1 pour réduire

    $activeCard = \Illuminate\Support\Facades\DB::table('magnetic_cards')
        ->where('room_id', $room->id)
        ->where('is_active', 1)
        ->latest('id')
        ->first();

    $activeReservation = \App\Models\Reservation::where('room_id', $room->id)
        ->where('status', 'checked_in')
        ->latest('id')
        ->first();

    if (!$activeCard && !$activeReservation) {
        return redirect()->back()->with('error', "Aucun séjour actif trouvé pour la Chambre {$room->number}.");
    }

    $isHourly = ($activeCard && ($activeCard->stay_type ?? 'nightly') === 'hourly')
        || ($activeReservation && ((int) $activeReservation->nights === 0 || str_contains((string) $activeReservation->special_requests, 'Passage Day-Use')))
        || $request->boolean('is_hourly');

    // =========================================================================
    // CAS 1 : PASSAGE À L'HEURE (DAY-USE)
    // =========================================================================
    if ($isHourly) {
        $currentHours = $activeCard ? max(1, (int) ($activeCard->duration_hours ?? 2)) : 2;
        $newHours     = $currentHours + $delta;

        if ($newHours < 1) {
            return redirect()->back()->with('error', "Action impossible : un passage doit durer au minimum 1 heure.");
        }

        $baseStart = $activeCard
            ? \Carbon\Carbon::parse($activeCard->created_at)
            : \Carbon\Carbon::parse($activeReservation->created_at);

        $newExpiry  = $baseStart->copy()->addHours($newHours);
        $hourlyRate = (float) ($room->hourly_rate ?? 5000);

        \Illuminate\Support\Facades\DB::transaction(function () use ($activeCard, $activeReservation, $newHours, $newExpiry, $hourlyRate) {
            if ($activeCard) {
                \Illuminate\Support\Facades\DB::table('magnetic_cards')
                    ->where('id', $activeCard->id)
                    ->update([
                        'stay_type'      => 'hourly',
                        'duration_hours' => $newHours,
                        'expires_at'     => $newExpiry,
                        'updated_at'     => now(),
                    ]);
            }

            if ($activeReservation) {
                $activeReservation->update([
                    'nights'           => 0,
                    'total_amount'     => $newHours * $hourlyRate,
                    'special_requests' => "Passage Day-Use ({$newHours}h)",
                ]);
            }
        });

        $actionMsg = $delta > 0
            ? "Passage prolongé de {$delta} heure(s)"
            : "Passage réduit de " . abs($delta) . " heure(s)";

        return redirect()->back()->with('success', "{$actionMsg} pour la Chambre {$room->number} (Total : {$newHours}h • Nouvelle fin : {$newExpiry->format('d/m/Y à H:i')}).");
    }

    // =========================================================================
    // CAS 2 : SÉJOUR CLASSIQUE À LA NUITÉE
    // =========================================================================
    $currentDuration = $activeReservation
        ? max(1, (int) $activeReservation->nights)
        : max(1, (int) ($activeCard->duration_days ?? 1));

    $newDuration = $currentDuration + $delta;

    if ($newDuration < 1) {
        return redirect()->back()->with('error', "Action impossible : un séjour en cours doit durer au minimum 1 nuitée.");
    }

    $baseExpiry = $activeReservation
        ? \Carbon\Carbon::parse($activeReservation->check_out_date)->setTime(12, 0, 0)
        : \Carbon\Carbon::parse($activeCard->expires_at)->setTime(12, 0, 0);

    $newExpiry = $baseExpiry->copy()->addDays($delta)->setTime(12, 0, 0);

    \Illuminate\Support\Facades\DB::transaction(function () use ($room, $activeCard, $activeReservation, $newDuration, $newExpiry) {
        if ($activeCard) {
            \Illuminate\Support\Facades\DB::table('magnetic_cards')
                ->where('id', $activeCard->id)
                ->update([
                    'duration_days' => $newDuration,
                    'expires_at'    => $newExpiry,
                    'updated_at'    => now(),
                ]);
        }

        if ($activeReservation) {
            $activeReservation->update([
                'nights'         => $newDuration,
                'check_out_date' => $newExpiry->toDateString(),
                'total_amount'   => $newDuration * (float) $room->price_per_night,
            ]);
        }
    });

    $actionMsg = $delta > 0
        ? "Séjour prolongé de {$delta} nuit(s)"
        : "Séjour réduit de " . abs($delta) . " nuit(s)";

    return redirect()->back()->with('success', "{$actionMsg} pour la Chambre {$room->number} (Total : {$newDuration} nuit(s) • Nouveau départ : {$newExpiry->format('d/m/Y à H:i')}).");
}

    /**
     * Changement de chambre en cours de séjour (Délogement / Surclassement)
     */
    public function moveRoom(Request $request, Room $room)
    {
        $request->validate([
            'target_room_id'  => 'required|exists:rooms,id|different:' . $room->id,
            'old_room_status' => 'required|in:dirty,maintenance,available',
            'price_mode'      => 'required|in:keep_old,apply_new',
            'new_card_uid'    => 'nullable|string|max:191',
            'reason'          => 'nullable|string|max:255',
        ]);

        if ($room->status !== 'occupied') {
            return redirect()->back()->with('error', "La Chambre {$room->number} n'est pas occupée.");
        }

        $targetRoom = Room::findOrFail($request->input('target_room_id'));
        if ($targetRoom->status !== 'available') {
            return redirect()->back()->with('error', "Action impossible : la Chambre {$targetRoom->number} n'est pas disponible.");
        }

        $activeCard = DB::table('magnetic_cards')
            ->where('room_id', $room->id)
            ->latest('id')
            ->first();

        $activeReservation = \App\Models\Reservation::where('room_id', $room->id)
            ->where('status', 'checked_in')
            ->latest('id')
            ->first();

        if (!$activeCard && !$activeReservation) {
            return redirect()->back()->with('error', "Aucun séjour actif trouvé pour la Chambre {$room->number}.");
        }

        $isHourly = ($activeCard && ($activeCard->stay_type ?? 'nightly') === 'hourly')
            || ($activeReservation && ((int) $activeReservation->nights === 0 || str_contains((string) $activeReservation->special_requests, 'Passage Day-Use')));

        $stayStart = $activeReservation
            ? \Carbon\Carbon::parse($activeReservation->created_at)->subMinutes(5)
            : ($activeCard ? \Carbon\Carbon::parse($activeCard->created_at)->subMinutes(5) : now()->startOfDay());

        DB::transaction(function () use ($request, $room, $targetRoom, $activeCard, $activeReservation, $isHourly, $stayStart) {
            // 1. Transfert de la carte magnétique active (et réencodage UID si fourni)
            if ($activeCard) {
                $cardUpdate = [
                    'room_id'    => $targetRoom->id,
                    'updated_at' => now(),
                ];
                if ($request->filled('new_card_uid')) {
                    $cardUpdate['card_uid']       = trim((string) $request->input('new_card_uid'));
                    $cardUpdate['security_token'] = \Illuminate\Support\Str::random(32);
                    $cardUpdate['is_active']      = 1;
                }
                DB::table('magnetic_cards')->where('id', $activeCard->id)->update($cardUpdate);
            }

            // 2. Transfert de la réservation en cours + ajustement tarifaire si surclassement
            if ($activeReservation) {
                $newTotal = (float) $activeReservation->total_amount;
                if ($request->input('price_mode') === 'apply_new') {
                    if ($isHourly) {
                        $hours    = $activeCard ? max(1, (int) ($activeCard->duration_hours ?? 2)) : 2;
                        $newTotal = $hours * (float) ($targetRoom->hourly_rate ?? 5000);
                    } else {
                        $nights   = max(1, (int) $activeReservation->nights);
                        $newTotal = $nights * (float) $targetRoom->price_per_night;
                    }
                }

                $reasonText = trim((string) $request->input('reason', ''));
                $moveNote   = "Délogement Ch.{$room->number} -> Ch.{$targetRoom->number}" . ($reasonText ? " ({$reasonText})" : '');
                $existingNotes = trim((string) $activeReservation->special_requests);

                $activeReservation->update([
                    'room_id'          => $targetRoom->id,
                    'total_amount'     => $newTotal,
                    'special_requests' => $existingNotes ? "{$existingNotes} | {$moveNote}" : $moveNote,
                ]);
            }

            // 3. Transfert des paiements déjà encaissés pour ce séjour vers la nouvelle chambre
            Billing::where('room_id', $room->id)
                ->where('service_type', 'room_booking')
                ->where('created_at', '>=', $stayStart)
                ->update(['room_id' => $targetRoom->id]);

            // 4. Transfert des consommations et extras non soldés (Restaurant, Pressing, Activités, Espaces, Billetterie)
            \App\Models\Order::where('room_id', $room->id)
                ->where(function ($q) {
                    $q->whereNotIn('status', ['paid', 'completed'])->orWhereNull('status');
                })
                ->update(['room_id' => $targetRoom->id]);

            \App\Models\ExtraService::where('room_id', $room->id)
                ->where('payment_status', 'unpaid')
                ->update(['room_id' => $targetRoom->id]);

            DB::table('activity_bookings')
                ->where('room_id', $room->id)
                ->where('payment_status', 'unpaid')
                ->update(['room_id' => $targetRoom->id]);

            DB::table('space_bookings')
                ->where('room_id', $room->id)
                ->where('status', '!=', 'cancelled')
                ->where('payment_status', '!=', 'paid')
                ->update(['room_id' => $targetRoom->id]);

            DB::table('show_bookings')
                ->where('room_id', $room->id)
                ->where('status', 'charged_to_room')
                ->update(['room_id' => $targetRoom->id]);

            // 5. Mise à jour du statut des deux chambres
            $room->update(['status' => $request->input('old_room_status')]);
            $targetRoom->update(['status' => 'occupied']);
        });

        return redirect()->back()->with('success', "Changement effectué ! Le client de la Chambre {$room->number} a été transféré vers la Chambre {$targetRoom->number} avec son badge RFID et sa note.");
    }

    

}
