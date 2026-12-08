<?php

namespace App\Http\Controllers;

use App\Models\Show; // Représente la Salle de Spectacle (Infrastructures)
use App\Models\Event; // Représente le Spectacle / Événement programmé
use App\Models\ShowBooking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Billing;

class ShowController extends Controller
{
    /**
     * 1. Afficher la liste des salles et le formulaire de création de salle
     */
    public function venueIndex()
    {
        // Récupère toutes les salles avec le nombre de spectacles qui y sont programmés
        $venues = Show::withCount('events')->get();
        return view('admin.shows.venues', compact('venues'));
    }

    /**
     * 2. Enregistrer une nouvelle salle de spectacle (Espace physique)
     */
    public function venueStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:191|unique:shows,title',
            'total_capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Show::create([
            'title' => $request->title, // Nom de la salle (ex: Salle Opéra)
            'description' => $request->description ?? 'Espace culturel configuré.', // Histoire / Emplacement
            'total_capacity' => $request->total_capacity,
        ]);

        return redirect()->route('admin.venues.index')->with('success', "La nouvelle salle de spectacle a été créée et configurée avec succès.");
    }

    /**
     * Afficher le formulaire de création d'un événement (Spectacle dans une salle)
     */
    public function create()
    {
        $venues = Show::all(); // Nécessaire pour lier le spectacle à une salle physique
        return view('admin.shows.create', compact('venues'));
    }

    /**
     * Enregistrer un spectacle (Lié à une salle, prix de ticket optionnel)
     */
   /**
 * Enregistrer une nouvelle salle de spectacle (Infrastructure dans la table 'shows').
 */
public function store(Request $request)
{
    // 1. Validation des champs propres à la salle physique
    $validated = $request->validate([
        'title'          => 'required|string|max:191',
        'total_capacity' => 'required|integer|min:1',
        'description'    => 'nullable|string',
    ]);

    // 2. Insertion de la salle dans la table 'shows'
    Show::create([
        'title'          => $validated['title'],
        'total_capacity' => $validated['total_capacity'],
        'description'    => $validated['description'],
    ]);

    // 3. Redirection vers la liste des salles (admin.shows.index)
    return redirect()->route('admin.shows.index')
        ->with('success', 'La nouvelle salle de spectacle a été ajoutée avec succès !');
}

    /**
     * Mettre à jour les informations d'une salle de spectacle existante.
     */
    public function update(Request $request, $id)
    {
        // 1. Récupération de la salle concernée (table: shows)
        $venue = Show::findOrFail($id);

        // 2. Validation des données reçues depuis la fenêtre modale
        $validated = $request->validate([
            'title'          => 'required|string|max:191',
            'total_capacity' => 'required|integer|min:1',
            'description'    => 'nullable|string',
        ]);

        // 3. Mise à jour en base de données
        $venue->update([
            'title'          => $validated['title'],
            'total_capacity' => $validated['total_capacity'],
            'description'    => $validated['description'],
        ]);

        // 4. Redirection vers la liste avec un message de confirmation
        return redirect()->route('admin.shows.index')
            ->with('success', "La salle « {$venue->title} » a été mise à jour avec succès.");
    }


    /**
     * Afficher le formulaire de réservation de billet pour un spectacle
     */


    public function showBookingForm()
    {
        // 1. Récupération des spectacles à venir non archivés avec leurs tickets ET leur salle (venue)
        $shows = Event::with(['tickets', 'venue'])
            ->where('is_archived', false)
            ->where('performance_date', '>', now())
            ->get();

        // 2. Récupération des chambres occupées pour l'imputation sur note
        $rooms = Room::where('status', 'occupied')->get();

        // 3. Récupération de tous les utilisateurs pour l'association client
        $users = User::all();

        // 4. Envoi unique et propre des variables à la vue Blade
        return view('bookings.shows', compact('shows', 'rooms', 'users'));
    }


    /**
     * Traiter la réservation du billet pour un spectacle donné
     */

        public function venueCreate()
    {
        return view('admin.shows.create_venue'); // Une vue dédiée à la création de salle
    }


        // Traiter la réservation du billet avec multi-tarifs
    // Traiter la réservation du billet avec multi-tarifs + Encaissement & Ticket QR Code
        // Traiter la réservation multi-billets avec encaissement direct ou imputation chambre
    public function processShowBooking(Request $request)
    {
        // 1. Validation conditionnelle rigoureuse (multi-catégories)
        $request->validate([
            'event_id'         => 'required|exists:events,id',
            'beneficiary_type' => 'required|string|in:existing,manual',
            'user_id'          => 'required_if:beneficiary_type,existing|exclude_if:beneficiary_type,manual|nullable|exists:users,id',
            'customer_name'    => 'required_if:beneficiary_type,manual|exclude_if:beneficiary_type,existing|nullable|string|max:191',
            'tickets'          => 'required|array',
            'tickets.*'        => 'nullable|integer|min:0|max:1000',
            'charge_type'      => 'required|string|in:direct,room',
            'room_id'          => 'required_if:charge_type,room|nullable|exists:rooms,id',
            'payment_method'   => 'nullable|string|max:50',
        ]);


        // Filtrer uniquement les catégories avec quantité > 0
        $selectedTickets = array_filter($request->input('tickets', []), fn ($qty) => (int) $qty > 0);

        if (empty($selectedTickets)) {
            return back()->withErrors(['tickets' => 'Veuillez sélectionner au moins 1 billet.'])->withInput();
        }

        // 2. Récupération du spectacle (Event) et de sa salle physique (Venue)
        $event = Event::with('venue')->findOrFail($request->event_id);
        $venue = $event->venue;

        // 3. Vérification globale des stocks et calcul du montant total
        $totalAmount   = 0;
        $totalQuantity = 0;
        $firstTicketId = null;

        foreach ($selectedTickets as $ticketId => $qty) {
            $qty = (int) $qty;
            $ticketStock = \App\Models\EventTicket::where('event_id', $event->id)->findOrFail($ticketId);

            if ($ticketStock->available_seats < $qty) {
                return back()->withErrors([
                    'tickets' => "Stock insuffisant pour la catégorie " . strtoupper($ticketStock->ticket_type) . " ({$ticketStock->available_seats} place(s) restante(s))."
                ])->withInput();
            }

            if ($firstTicketId === null) {
                $firstTicketId = $ticketStock->id;
            }

            $totalAmount   += (float) $ticketStock->price * $qty;
            $totalQuantity += $qty;
        }

        // 4. Détermination du nom du client bénéficiaire
        $clientName = 'Client Externe';
        if ($request->beneficiary_type === 'existing') {
            $user = User::find($request->user_id);
            if ($user) {
                $clientName = $user->name;
            }
        } else {
            $clientName = $request->customer_name;
        }

               // 5. Transaction SQL sécurisée : décrémente les stocks, crée le reçu comptable et chaque IssuedTicket
        $seatNumbers = [];
        $billing     = null;

        $clientPhone = $request->beneficiary_type === 'existing'
            ? ($user->phone ?? 'Guichet Caisse')
            : ($request->input('customer_phone') ?: 'Guichet Caisse');
        $clientEmail = $request->beneficiary_type === 'existing' ? ($user->email ?? null) : null;




        \Illuminate\Support\Facades\DB::transaction(function () use ($event, $venue, $request, $selectedTickets, $clientName, $clientPhone, $clientEmail, $totalAmount, $firstTicketId, &$seatNumbers, &$billing) {
            if ($request->charge_type === 'direct') {
                $billing = \App\Models\Billing::create([
                    'receipt_number'  => \App\Models\Billing::generateReceiptNumber(),
                    'room_id'         => null,
                    'event_ticket_id' => $firstTicketId,
                    'service_type'    => 'show_ticket',
                    'amount_paid'     => $totalAmount,
                    'payment_method'  => $request->input('payment_method', 'cash'),
                    'status'          => 'completed',
                ]);
            }

            $ticketCounter = 1;

            foreach ($selectedTickets as $ticketId => $qty) {
                $qty = (int) $qty;
                $ticketStock = \App\Models\EventTicket::lockForUpdate()->findOrFail($ticketId);

                for ($i = 0; $i < $qty; $i++) {
                    $ticketStock->decrement('available_seats');
                    $seat = strtoupper(substr($ticketStock->ticket_type, 0, 1)) . '-' . ($ticketStock->total_capacity - $ticketStock->available_seats);
                    $seatNumbers[] = $seat;

                    ShowBooking::create([
                        'billing_id'    => $billing?->id,
                        'event_id'      => $event->id,
                        'show_id'       => $venue->id,
                        'user_id'       => $request->beneficiary_type === 'existing' ? $request->user_id : null,
                        'customer_name' => $clientName,
                        'room_id'       => $request->charge_type === 'room' ? $request->room_id : null,
                        'status'        => $request->charge_type === 'room' ? 'charged_to_room' : 'confirmed',
                        'seat_number'   => $seat,
                        'ticket_type'   => $ticketStock->ticket_type,
                        'amount_paid'   => (float) $ticketStock->price,
                    ]);

                    // Générer le billet individuel scannable (IssuedTicket)
                    if ($billing) {
                        \App\Models\IssuedTicket::create([
                            'billing_id'      => $billing->id,
                            'event_ticket_id' => $ticketStock->id,
                            'ticket_code'     => $billing->receipt_number . '-P' . str_pad($ticketCounter, 2, '0', STR_PAD_LEFT),
                            'holder_name'     => $clientName,
                            'holder_phone'    => $clientPhone,
                            'holder_email'    => $clientEmail,
                        ]);
                        $ticketCounter++;
                    }
                }
            }
        });

      $seatsList = implode(', ', $seatNumbers);


        // 6. Si règlement direct : ouvrir le Grand Livre des Recettes + ouvrir la planche des billets
        // 6. Si règlement direct : archiver en PDF + ouvrir la planche des billets
        if ($billing) {
            try {
                $billing->load(['eventTicket.event.venue', 'issuedTickets.eventTicket']);
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('public.ticket-receipt', compact('billing'));
                \Illuminate\Support\Facades\Storage::disk('public')->put(
                    "archives/tickets/{$billing->receipt_number}.pdf",
                    $pdf->output()
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Archivage PDF ticket échoué ({$billing->receipt_number}) : " . $e->getMessage());
            }

            return redirect()->route('public.ticket.receipt', ['billing' => $billing->id, 'from' => 'staff'])
                ->with('success', "{$totalQuantity} billet(s) émis et encaissés pour {$clientName} (Places : {$seatsList}).");
        }

        // Sinon (imputation sur chambre) : retour au guichet avec message de confirmation
        $formattedPrice = number_format($totalAmount, 0, ',', ' ');
        $msg = "{$totalQuantity} billet(s) émis pour {$clientName} (\"{$event->title}\"). Places : {$seatsList} ({$formattedPrice} F CFA).";
        $room = Room::find($request->room_id);
        if ($room) {
            $msg .= " Frais imputés sur la chambre {$room->number}.";
        }

        return redirect()->route('bookings.shows.form')->with('success', $msg);
    }


public function index()
{
    // Récupère toutes les salles de spectacle (table show)
    $venues = \App\Models\Show::all();

    return view('admin.shows.index', compact('venues'));
}

    /**
     * Déclenche manuellement l'archivage et la purge des billets expirés selon le réglage de /settings.
     */
    public function cleanupExpired()
    {
        \Illuminate\Support\Facades\Artisan::call('tickets:cleanup');
        $output = trim(\Illuminate\Support\Facades\Artisan::output());

        return back()->with('success', $output ?: 'Nettoyage des billets expirés effectué.');
    }
}
