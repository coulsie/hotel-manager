<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventTicket;
use App\Models\Show; // Représente vos Salles de spectacle
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Afficher la liste de tous les spectacles/concerts programmés de cet hôtel.
     */
    public function index()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $events = Event::with(['tickets', 'venue'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderBy('performance_date', 'asc')
            ->get();

        return view('admin.events.index', compact('events'));
    }

    public function edit($id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $event = Event::with('tickets')
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->findOrFail($id);

        $shows = Show::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))->get();

        return view('admin.events.edit', compact('event', 'shows'));
    }

    public function update(Request $request, $id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $event = Event::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->findOrFail($id);

        $validated = $request->validate([
            'show_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('shows', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'title'                    => 'required|string|max:191',
            'description'              => 'nullable|string',
            'performance_date'         => 'required|date',
            'tickets'                  => 'required|array|min:1',
            'tickets.*.ticket_type'    => 'required|string',
            'tickets.*.total_capacity' => 'required|integer|min:1',
            'tickets.*.price'          => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($event, $validated) {
            // 1. Mise à jour de l'événement principal
            $event->update([
                'show_id'          => $validated['show_id'],
                'title'            => $validated['title'],
                'description'      => $validated['description'],
                'performance_date' => $validated['performance_date'],
            ]);

            // 2. Nettoyage des anciennes grilles tarifaires de cet événement
            $event->tickets()->delete();

            // 3. Ré-insertion de la nouvelle grille modifiée
            foreach ($validated['tickets'] as $ticketData) {
                $event->tickets()->create([
                    'ticket_type'     => $ticketData['ticket_type'],
                    'total_capacity'  => $ticketData['total_capacity'],
                    'available_seats' => $ticketData['total_capacity'],
                    'price'           => $ticketData['price'],
                ]);
            }
        });

        return redirect()->route('admin.events.index')->with('success', 'Le spectacle a été mis à jour avec succès.');
    }

    /**
     * Afficher le formulaire de création d'un spectacle.
     */
    public function create()
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        // Récupération uniquement des salles de l'hôtel connecté
        $shows = Show::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))->get();

        return view('admin.events.create', compact('shows'));
    }

    /**
     * Enregistrer le nouveau spectacle dans la base de données.
     */
    public function store(Request $request)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $validated = $request->validate([
            'show_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('shows', 'id')->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId)),
            ],
            'title'                    => 'required|string|max:191',
            'description'              => 'nullable|string',
            'performance_date'         => 'required|date',
            'tickets'                  => 'required|array|min:1',
            'tickets.*.ticket_type'    => 'required|string|max:191',
            'tickets.*.total_capacity' => 'required|integer|min:1',
            'tickets.*.price'          => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $event = Event::create([
                'hotel_id'         => $hotelId ?? 1,
                'show_id'          => $validated['show_id'],
                'title'            => $validated['title'],
                'description'      => $validated['description'],
                'performance_date' => $validated['performance_date'],
            ]);

            foreach ($validated['tickets'] as $ticketData) {
                EventTicket::create([
                    'event_id'        => $event->id,
                    'ticket_type'     => $ticketData['ticket_type'],
                    'total_capacity'  => $ticketData['total_capacity'],
                    'available_seats' => $ticketData['total_capacity'],
                    'price'           => $ticketData['price'],
                ]);
            }

            DB::commit();

            return redirect()->route('bookings.shows.form')
                ->with('success', 'Le spectacle et sa grille tarifaire ont été programmés avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue lors de l\'enregistrement : ' . $e->getMessage()]);
        }
    }

    /**
     * Vérifie que la salle de spectacle est libre (fenêtre de 4h : 1h prépa + 3h spectacle)
     * et que le total des places mises en vente ne dépasse pas la capacité physique de la salle.
     */
      protected function checkVenueConflict(array $validated, ?int $ignoreEventId = null): ?string
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        $venue = Show::when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->find($validated['show_id']);

        if (!$venue) {
            return 'Salle de spectacle introuvable.';
        }

        // 1. Vérifier que le cumul des billets ne dépasse pas la capacité de la salle
        $totalTicketsRequested = collect($validated['tickets'])->sum('total_capacity');
        if ($totalTicketsRequested > (int) $venue->total_capacity) {
            return "Capacité dépassée : vous avez configuré {$totalTicketsRequested} places alors que la salle « {$venue->title} » a une capacité maximale de {$venue->total_capacity} places.";
        }

        // 2. Vérifier le chevauchement horaire sur la même salle (fenêtre [heure - 1h ; heure + 3h])
        $requestedStart = Carbon::parse($validated['performance_date'])->subHour();
        $requestedEnd   = Carbon::parse($validated['performance_date'])->addHours(3);

        $existingEvents = Event::where('show_id', $venue->id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->where('is_archived', false)
            ->when($ignoreEventId, fn ($q) => $q->where('id', '!=', $ignoreEventId))
            ->whereBetween('performance_date', [
                $requestedStart->copy()->subHours(4),
                $requestedEnd->copy()->addHours(4),
            ])
            ->get();

        foreach ($existingEvents as $existing) {
            $existingStart = Carbon::parse($existing->performance_date)->subHour();
            $existingEnd   = Carbon::parse($existing->performance_date)->addHours(3);

            if ($existingStart < $requestedEnd && $existingEnd > $requestedStart) {
                $formattedTime = Carbon::parse($existing->performance_date)->format('d/m/Y à H:i');
                return "Conflit d'occupation : la salle « {$venue->title} » est déjà réservée pour le spectacle « {$existing->title} » prévu le {$formattedTime} (créneau bloqué 1h avant et 3h après).";
            }
        }

        return null;
    }

    /**
     * Afficher l'état des ventes et le taux de remplissage d'un concert.
     */
    public function salesDashboard($id)
    {
        $hotelId = \Illuminate\Support\Facades\Auth::user()?->hotel_id;

        // Charge uniquement le concert de l'hôtel connecté avec sa salle et sa grille tarifaire
        $event = Event::with(['venue', 'tickets'])
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->findOrFail($id);

        // Récupère toutes les réservations validées pour ce concert
        $bookings = \App\Models\ShowBooking::where('event_id', $event->id)
            ->whereIn('status', ['confirmed', 'charged_to_room'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.events.sales', compact('event', 'bookings'));
    }
}
