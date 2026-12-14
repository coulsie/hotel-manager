<?php

namespace App\Http\Controllers;

use App\Models\IssuedTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketScanController extends Controller
{
    public function index()
    {
        return view('tickets.scanner');
    }

    public function verify(Request $request)
    {
        $request->validate(['ticket_code' => 'required|string']);

        $hotelId = Auth::user()?->hotel_id;
        $code    = trim($request->ticket_code);

        $ticket = IssuedTicket::with(['eventTicket.event', 'billing'])
            ->where('ticket_code', $code)
            ->first();

        // 1. Billet inexistant, falsifié ou déjà purgé de la base
        if (!$ticket) {
            return response()->json([
                'status'  => 'invalid',
                'message' => 'BILLET INCONNU : Ce code ne correspond à aucun pass valide.'
            ], 404);
        }

        // 1 bis. Vérifier que le spectacle appartient bien à l'établissement de l'agent qui scanne
        $event = $ticket->eventTicket?->event;
        if ($hotelId && $event && isset($event->hotel_id) && (int) $event->hotel_id !== (int) $hotelId) {
            return response()->json([
                'status'  => 'invalid',
                'message' => 'BILLET NON VALIDE POUR CET ÉTABLISSEMENT : Ce pass concerne un autre hôtel.'
            ], 403);
        }

        // 2. Concert terminé et archivé
        if ($event && $event->is_archived) {
            return response()->json([
                'status'   => 'invalid',
                'message'  => "BILLET EXPIRÉ : Le spectacle « {$event->title} » est terminé et archivé.",
                'holder'   => $ticket->holder_name,
                'category' => $ticket->eventTicket->name ?? 'Standard',
                'event'    => $event->title
            ], 422);
        }

        // 3. Billet déjà scanné (Tentative de fraude ou réutilisation)
        if ($ticket->scanned_at !== null) {
            return response()->json([
                'status'   => 'already_used',
                'message'  => 'ACCÈS REFUSÉ : Billet déjà validé le ' . $ticket->scanned_at->format('d/m/Y à H:i'),
                'holder'   => $ticket->holder_name,
                'category' => $ticket->eventTicket->name ?? 'Standard'
            ], 409);
        }

        // 4. Validation de l'entrée et verrouillage du billet
        $ticket->update([
            'scanned_at' => now()
        ]);

        return response()->json([
            'status'   => 'valid',
            'message'  => 'ACCÈS AUTORISÉ : Bienvenue !',
            'holder'   => $ticket->holder_name,
            'category' => $ticket->eventTicket->name ?? 'Standard',
            'event'    => $event->title ?? 'Spectacle'
        ], 200);
    }
}
