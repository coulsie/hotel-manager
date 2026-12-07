<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vos Billets de Spectacle</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px; color: #1e293b;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="background: #1e3a8a; color: #ffffff; padding: 20px; text-align: center;">
            <h2 style="margin: 0;">{{ strtoupper($setting->hotel_name ?? 'HOTEL MANAGER') }}</h2>
            <p style="margin: 5px 0 0; font-size: 13px; opacity: 0.85;">Confirmation & Billets de Spectacle</p>
        </div>

        <div style="padding: 24px;">
            <p>Bonjour,</p>
            <p>Nous vous confirmons votre réservation pour l'événement <strong>{{ $billing->eventTicket?->event?->title ?? 'Spectacle' }}</strong>.</p>

            <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 15px; margin: 16px 0;">
                <p style="margin: 4px 0;"><strong>N° Reçu :</strong> {{ $billing->receipt_number }}</p>
                <p style="margin: 4px 0;"><strong>Date & Heure :</strong> {{ $billing->eventTicket?->event?->performance_date ? \Carbon\Carbon::parse($billing->eventTicket->event->performance_date)->format('d/m/Y à H:i') : 'À confirmer' }}</p>
                <p style="margin: 4px 0;"><strong>Salle :</strong> {{ $billing->eventTicket?->event?->venue?->title ?? 'Salle Principale' }}</p>
                <p style="margin: 4px 0;"><strong>Montant réglé :</strong> {{ number_format($billing->amount_paid, 0, ',', ' ') }} F CFA</p>
            </div>

            <h4 style="margin-bottom: 8px;">Détail des places réservées :</h4>
            <ul style="padding-left: 20px;">
                @foreach($billing->issuedTickets as $ticket)
                
                    @php
                        $tCat = $ticket->eventTicket ?? $billing->eventTicket;
                    @endphp

                    <li style="margin-bottom: 6px;">
                        <strong>Place {{ $ticket->seat_number }}</strong> — Catégorie {{ strtoupper($ticket->ticket_type) }} ({{ $ticket->customer_name }})
                    </li>
                @endforeach
            </ul>

            <div style="text-align: center; margin: 28px 0;">
                <a href="{{ route('public.ticket.receipt', $billing->id) }}"
                   style="background: #2563eb; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 50px; font-weight: bold; display: inline-block;">
                    Afficher & Imprimer mes Billets (QR Code)
                </a>
            </div>

            <p style="font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 12px;">
                {{ $setting->hotel_name ?? 'Hotel Manager' }} • {{ $setting->address ?? "Abidjan, Côte d'Ivoire" }}
            </p>
        </div>
    </div>
</body>
</html>
>
