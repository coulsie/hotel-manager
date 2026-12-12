<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket {{ $record->ticket_number }} - {{ $setting->hotel_name ?? 'Hôtel' }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1e293b;
            background: #f1f5f9;
            padding: 20px;
            font-size: 13px;
        }
        .no-print {
            max-width: 680px;
            margin: 0 auto 14px auto;
            display: flex;
            justify-content: space-between;
        }
        .btn {
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }
        .ticket-box {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            border: 2px solid #0f172a;
            border-radius: 10px;
            padding: 28px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px dashed #94a3b8;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .badge-ticket {
            background: #0f172a;
            color: #facc15;
            font-weight: 800;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 14px;
            display: inline-block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        td {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
        }
        td.label {
            background: #f8fafc;
            font-weight: 700;
            width: 36%;
            color: #475569;
        }
        .sig-row {
            display: flex;
            gap: 24px;
            margin-top: 28px;
            text-align: center;
        }
        .sig-col {
            flex: 1;
        }
        .sig-line {
            margin-top: 48px;
            border-top: 1px solid #64748b;
            padding-top: 4px;
            font-size: 11px;
            color: #64748b;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .ticket-box { border: 1px solid #0f172a; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <a href="{{ route('concierge.lost_found.index') }}" class="btn" style="background:#e2e8f0;color:#1e293b;">← Retour</a>
        <button onclick="window.print()" class="btn" style="background:#0f172a;color:#fff;">🖨️ Imprimer Ticket / Décharge</button>
    </div>

    <div class="ticket-box">
        <div class="header">
            <div>
                <h3 style="margin:0 0 4px 0;text-transform:uppercase;">{{ $setting->hotel_name ?? 'Grand Hôtel Lagune Abidjan' }}</h3>
                <div style="font-size:11.5px;color:#475569;">
                    {{ $setting->address ?? 'Abidjan, Côte d\'Ivoire' }}<br>
                    Tél : {{ $setting->phone ?? 'N/A' }}
                </div>
            </div>
            <div style="text-align:right;">
                <div class="badge-ticket">{{ $record->ticket_number }}</div>
                <div style="font-weight:700;margin-top:6px;">
                    {{ $record->record_type === 'luggage' ? 'REÇU DE CONSIGNE BAGAGES' : 'FICHE OBJET TROUVÉ / DÉCHARGE' }}
                </div>
                <div style="font-size:11px;color:#64748b;">
                    Enregistré le {{ \Carbon\Carbon::parse($record->created_at)->format('d/m/Y à H:i') }}
                </div>
            </div>
        </div>

        <table>
            <tr>
                <td class="label">Désignation / Objet :</td>
                <td><strong>{{ $record->item_name }}</strong> ({{ $record->baggage_count }} colis)</td>
            </tr>
            @if($record->description)
                <tr>
                    <td class="label">Description / Détails :</td>
                    <td>{{ $record->description }}</td>
                </tr>
            @endif
            <tr>
                <td class="label">Chambre / Lieu :</td>
                <td>{{ $record->room_number ? 'Chambre ' . $record->room_number : ($record->location_found ?: 'Réception / Bagagerie') }}</td>
            </tr>
            <tr>
                <td class="label">Client / Propriétaire :</td>
                <td>{{ $record->guest_name ?: 'Non identifié' }} {{ $record->guest_phone ? '(' . $record->guest_phone . ')' : '' }}</td>
            </tr>
            <tr>
                <td class="label">Statut actuel :</td>
                <td>
                    @if($record->status === 'stored')
                        <strong style="color:#b45309;">EN GARDE À LA RÉCEPTION / BAGAGERIE</strong>
                    @else
                        <strong style="color:#047857;">RESTITUÉ LE {{ \Carbon\Carbon::parse($record->returned_at)->format('d/m/Y à H:i') }}</strong><br>
                        Remis à : <strong>{{ $record->returned_to_name }}</strong>
                        @if($record->returned_to_id_card) (Pièce ID : {{ $record->returned_to_id_card }}) @endif
                    @endif
                </td>
            </tr>
        </table>

        <div class="sig-row">
            <div class="sig-col">
                <strong>La Réception / Conciergerie</strong>
                <div class="sig-line">Cachet & Visa de l'agent</div>
            </div>
            <div class="sig-col">
                <strong>Signature du Client</strong>
                <div class="sig-line">{{ $record->status === 'returned' ? 'Pour décharge et restitution conforme' : 'Pour dépôt en consigne' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
