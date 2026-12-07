 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Billets • {{ $billing->receipt_number }}</title>
        <style>
        :root {
            --primary-dark: #0f172a;
            --primary-indigo: #312e81;
            --accent-magenta: #be185d;
            --accent-gold: #f59e0b;
            --success-green: #059669;
            --success-bg: #ecfdf5;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-light: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: var(--text-main);
            padding: 30px 15px;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .top-actions {
            max-width: 680px;
            margin: 0 auto 24px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            padding: 14px 20px;
            border-radius: 50px;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        .ticket-wrapper {
            max-width: 680px;
            margin: 0 auto 32px auto;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
            border: 1px solid #cbd5e1;
            page-break-inside: avoid;
        }

        /* En-tête VIP dégradé */
        .ticket-header {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-indigo) 55%, var(--accent-magenta) 100%);
            color: #ffffff;
            padding: 26px 32px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            position: relative;
        }

        .badge-vip {
            display: inline-block;
            background: var(--accent-gold);
            color: #0f172a;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 5px 12px;
            border-radius: 50px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .event-title {
            font-size: 23px;
            font-weight: 800;
            line-height: 1.25;
            color: #ffffff;
        }

        .receipt-box {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 12px;
            padding: 10px 16px;
            text-align: right;
            backdrop-filter: blur(4px);
            flex-shrink: 0;
        }

        .receipt-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #cbd5e1;
            display: block;
            margin-bottom: 3px;
        }

        .receipt-number {
            font-size: 14px;
            font-weight: 800;
            color: #fde047;
            font-family: monospace;
        }

        /* Corps du billet */
        .ticket-body {
            padding: 26px 32px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .info-card {
            background: #f8fafc;
            border: 1px solid var(--border-light);
            border-left: 4px solid var(--primary-indigo);
            border-radius: 10px;
            padding: 13px 15px;
        }

        .info-card.accent {
            border-left-color: var(--accent-magenta);
        }

        .info-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text-muted);
            display: block;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 700;
            color: var(--primary-dark);
        }

        /* Ligne de découpe effet billet */
        .perforation {
            position: relative;
            border-top: 2px dashed #cbd5e1;
            margin: 22px -32px;
        }

        .perforation::before,
        .perforation::after {
            content: '';
            position: absolute;
            top: -13px;
            width: 24px;
            height: 24px;
            background: #cbd5e1;
            border-radius: 50%;
        }

        .perforation::before { left: -12px; }
        .perforation::after { right: -12px; }

        /* Zone basse : Validation paiement + QR Code individuel */
        .bottom-zone {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            gap: 18px;
        }

        .payment-summary {
            flex: 1;
            background: var(--success-bg);
            border: 1.5px solid #a7f3d0;
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .status-pill {
            display: inline-block;
            background: var(--success-green);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 50px;
            margin-top: 6px;
            width: fit-content;
        }

        .total-label {
            font-size: 12px;
            font-weight: 800;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .total-amount {
            font-size: 24px;
            font-weight: 900;
            color: var(--success-green);
            margin-top: 8px;
        }

        /* Conteneur QR Code */
        .qr-card {
            background: #f8fafc;
            border: 2px dashed #94a3b8;
            border-radius: 14px;
            padding: 12px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .qr-code-label {
            font-family: monospace;
            font-size: 11px;
            font-weight: 800;
            color: var(--primary-dark);
            margin-top: 8px;
            letter-spacing: 0.5px;
        }

        /* Pied de billet */
        .ticket-footer {
            margin-top: 20px;
            padding-top: 14px;
            border-top: 1px solid var(--border-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: var(--text-muted);
        }

        .btn-print {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            border: none;
            padding: 11px 24px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(30, 58, 138, 0.25);
        }

        .btn-back {
            background: #f8fafc;
            color: var(--primary-dark);
            border: 1.5px solid #cbd5e1;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .ticket-wrapper {
                box-shadow: none !important;
                border: 2px solid #0f172a !important;
                max-width: 100% !important;
                margin: 0 auto 15px auto !important;
            }
            .page-break {
                page-break-after: always;
            }
            .perforation::before,
            .perforation::after {
                background: #ffffff !important;
                border: 2px solid #0f172a !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

@php
    $unitPrice = (float) ($tCat->price ?? 0);
    $qty = $unitPrice > 0 ? max(1, (int) round($billing->amount_paid / $unitPrice)) : 1;
    $eventDate = $billing->eventTicket->event->performance_date ?? null;

    // Utiliser les billets individuels enregistrés en BDD, ou générer un fallback si ancien reçu
    $ticketsList = $billing->issuedTickets ?? collect();
    if ($ticketsList->isEmpty()) {
        $ticketsList = collect(range(1, $qty))->map(function ($i) use ($billing) {
            return (object) [
                'id'           => $billing->id . '_' . $i,
                'ticket_code'  => $billing->receipt_number . '-P' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'holder_name'  => 'Titulaire Pass #' . $i,
                'holder_phone' => '',
            ];
        });
    }
    $totalTickets = $ticketsList->count();
@endphp

<div class="top-actions no-print">
    @if(request('from') === 'staff')
        <a href="{{ route('billing.payments') }}" class="btn-back" style="background:#1e3a8a; color:#ffffff; padding:8px 16px; border-radius:50px; text-decoration:none; font-weight:700;">
            📒 Aller au Grand Livre
        </a>
    @else
        <a href="{{ route('public.booking.index') }}" class="btn-back">
            ← Retour aux réservations
        </a>
    @endif

    <span style="font-size:13px; font-weight:700; color:#1e293b;">
        {{ $totalTickets }} billet(s) individuel(s) prêt(s)
    </span>

    <div style="display:flex; gap:8px; align-items:center;">
        @if(request('from') === 'staff')
            <a href="{{ route('bookings.shows.form') }}" class="btn-back" style="background:#f1f5f9; color:#0f172a; padding:8px 14px; border-radius:50px; text-decoration:none; font-weight:700;">
                + Nouveau billet
            </a>
        @endif
        <button type="button" onclick="window.print()" class="btn-print">
            🖨️ Imprimer les {{ $totalTickets }} E-Billet(s)
        </button>
    </div>
</div>


@foreach($ticketsList as $index => $pass)
@php
    $tCat      = $pass->eventTicket ?? $billing->eventTicket;
    $unitPrice = (float) ($tCat->price ?? 0);
@endphp
<div class="ticket-wrapper {{ !$loop->last ? 'page-break' : '' }}">
    <div class="ticket-header">
        <div>
            <span class="badge-vip">★ Pass Individuel {{ $index + 1 }} / {{ $totalTickets }} ★</span>
            <h1 class="event-title">{{ $billing->eventTicket->event->title ?? 'Spectacle' }}</h1>
        </div>
        <div class="receipt-box">
            <span class="receipt-label">Code Billet</span>
            <span class="receipt-number">{{ $pass->ticket_code }}</span>
        </div>
    </div>

    <div class="ticket-body">
        <div class="info-grid">
            <div class="info-card">
                <span class="info-label">📅 Date & Heure</span>
                <span class="info-value">
                    {{ $eventDate ? \Carbon\Carbon::parse($eventDate)->format('d/m/Y à H\hi') : 'À confirmer' }}
                </span>
            </div>

            <div class="info-card accent">
                <span class="info-label">📍 Lieu / Salle</span>
                <span class="info-value">
                    {{ $billing->eventTicket->event->venue->title ?? 'Salle de Spectacle' }}
                </span>
            </div>

            <div class="info-card accent">
                <span class="info-label">🎟️ Catégorie du Pass</span>
                <span class="info-value">
                    1 × {{ strtoupper($tCat->ticket_type ?? 'Pass') }} (Billet {{ $index + 1 }}/{{ $totalTickets }})
                </span>
            </div>

            <div class="info-card">
                <span class="info-label">👤 Titulaire & Règlement</span>
                <span class="info-value">
                    {{ $pass->holder_name }} {{ $pass->holder_phone ? '(' . $pass->holder_phone . ')' : '' }}
                    <small style="display:block; font-size:11px; color:#64748b; text-transform:uppercase;">
                        Payé via {{ str_replace('_', ' ', $billing->payment_method) }}
                    </small>
                </span>
            </div>
        </div>

        <div class="perforation"></div>

        <div class="bottom-zone">
            <div class="payment-summary">
                <div>
                    <div class="total-label">Tarif Unitaire du Pass</div>
                    <span class="status-pill">✓ VALIDE POUR 1 ENTRÉE</span>
                </div>
                <div class="total-amount">
                    {{ number_format($unitPrice, 0, ',', ' ') }} F CFA
                </div>
            </div>

            <div class="qr-card">
                <div style="background:#ffffff; padding:6px; border-radius:8px; line-height:0;">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(105)->color(15, 23, 42)->generate($pass->ticket_code) !!}
                </div>
                <span class="qr-code-label">{{ $pass->ticket_code }}</span>
            </div>
        </div>

        <div class="ticket-footer">
            <div>
                <strong>Présentez ce QR Code à l'entrée (usage unique)</strong><br>
                {{ $hotelSetting?->hotel_name ?? 'Hotel Manager' }} • Reçu global N° {{ $billing->receipt_number }} • Émis le {{ $billing->created_at ? $billing->created_at->format('d/m/Y à H:i') : now()->format('d/m/Y à H:i') }}
            </div>
            <div style="text-align:right; font-weight:700; color:#0f172a;">
                PASS {{ $index + 1 }}/{{ $totalTickets }}
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            window.print();
        }, 600);
    });
</script>

</body>
</html>


