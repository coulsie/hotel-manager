<?php

namespace App\Http\Controllers;

use App\Models\IssuedTicket;
use Illuminate\Http\Request;

class TicketScanController extends Controller
{
    public function index()
    {
        return view('tickets.scanner');
    }



    public function verify(Request $request)
    {
        $request->validate(['ticket_code' => 'required|string']);

        $code = trim($request->ticket_code);
        $ticket = IssuedTicket::with(['eventTicket.event', 'billing'])
            ->where('ticket_code', $code)
            ->first();

        // 1. Billet inexistant ou falsifié
        if (!$ticket) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'BILLET INCONNU : Ce code ne correspond à aucun pass valide.'
            ], 404);
        }

        // 2. Billet déjà scanné (Tentative de fraude ou réutilisation)
        if ($ticket->scanned_at !== null) {
            return response()->json([
                'status' => 'already_used',
                'message' => 'ACCÈS REFUSÉ : Billet déjà validé le ' . $ticket->scanned_at->format('d/m/Y à H:i'),
                'holder' => $ticket->holder_name,
                'category' => $ticket->eventTicket->name ?? 'Standard'
            ], 409);
        }

        // 3. Validation de l'entrée et verrouillage du billet
        $ticket->update([
            'scanned_at' => now()
        ]);

                return response()->json([
            'status' => 'valid',
            'message' => 'ACCÈS AUTORISÉ : Bienvenue !',
            'holder' => $ticket->holder_name,
            'category' => $ticket->eventTicket->name ?? 'Standard',
            'event' => $ticket->eventTicket->event->title ?? 'Spectacle'
        ], 200);
    }
}

