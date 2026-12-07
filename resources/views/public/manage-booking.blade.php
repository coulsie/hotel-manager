<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi de ma Réservation — {{ $hotelSetting?->hotel_name ?? '{{ strtoupper($hotelSetting?->hotel_name ?? '{{ strtoupper($hotelSetting?->hotel_name ?? 'HOTEL MANAGER RESORT') }}') }} Resort' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://jsdelivr.net" media="print" onload="this.media='all'">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Roboto, sans-serif; }
        .navbar-hotel { background-color: #0f172a; }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #ffffff; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-hotel py-3 shadow-sm no-print">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('public.booking.index') }}">
                <span class="bg-warning text-dark rounded-3 px-2 py-1"><i class="bi bi-building-fill"></i></span>
                <span>HOTEL MANAGER <span class="text-warning fw-normal">RESORT</span></span>
            </a>
            <a href="{{ route('public.booking.index') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Retour aux réservations
            </a>
        </div>
    </nav>

    <div class="container py-5" style="max-width: 720px;">
        <div class="text-center mb-4 no-print">
            <h2 class="fw-bold text-dark">Consulter ou Gérer ma Réservation</h2>
            <p class="text-muted small">Saisissez votre référence (ex: RES-00005) et le numéro de téléphone utilisé lors de la réservation.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">{{ session('error') }}</div>
        @endif

        <!-- Formulaire de recherche -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 no-print">
            <form action="{{ route('public.booking.manage') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-uppercase text-secondary">Référence *</label>
                    <input type="text" name="reference" class="form-control fw-bold" placeholder="Ex: RES-00005" value="{{ request('reference') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-uppercase text-secondary">Téléphone *</label>
                    <input type="text" name="phone" class="form-control fw-semibold" placeholder="07 00 00 00 00" value="{{ request('phone') }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">
                        <i class="bi bi-search me-1"></i> Rechercher
                    </button>
                </div>
            </form>
        </div>

        <!-- Résultat de la recherche -->
        @if($searched && !$reservation)
            <div class="alert alert-warning border-0 rounded-4 p-4 text-center shadow-sm">
                <i class="bi bi-exclamation-triangle fs-2 text-warning d-block mb-2"></i>
                <h6 class="fw-bold mb-1">Aucune réservation correspondante</h6>
                <p class="small text-muted mb-0">Vérifiez votre numéro de référence et votre téléphone, ou contactez la réception au +225 07 00 00 00 00.</p>
            </div>
        @endif

        @if($reservation)
            @php
                $refCode = 'RES-' . str_pad($reservation->id, 5, '0', STR_PAD_LEFT);
                $reste = max(0, (float)$reservation->total_amount - (float)$reservation->deposit_paid);
            @endphp
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="card-header bg-dark text-white p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-warning small fw-bold d-block">BON DE RÉSERVATION</span>
                        <h4 class="fw-bold mb-0">{{ $refCode }}</h4>
                    </div>
                    <div>
                        @if($reservation->status === 'confirmed')
                            <span class="badge bg-success px-3 py-2 rounded-pill">Confirmée</span>
                        @elseif($reservation->status === 'checked_in')
                            <span class="badge bg-primary px-3 py-2 rounded-pill">Séjour en cours</span>
                        @elseif($reservation->status === 'cancelled')
                            <span class="badge bg-danger px-3 py-2 rounded-pill">Annulée</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 rounded-pill">{{ ucfirst($reservation->status) }}</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4 bg-white">
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Titulaire de la réservation</small>
                            <span class="fw-bold text-dark fs-6">{{ $reservation->customer->full_name ?? 'Client' }}</span>
                            <span class="d-block small text-muted">{{ $reservation->customer->phone ?? '' }}</span>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <small class="text-muted d-block">Hébergement réservé</small>
                            <span class="fw-bold text-primary fs-6">{{ $reservation->room->number ?? '' }} ({{ strtoupper($reservation->room->type ?? '') }})</span>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div class="row g-2 small fw-semibold">
                            <div class="col-4">
                                <span class="text-muted d-block">Arrivée (14h00)</span>
                                <span class="text-dark">{{ \Carbon\Carbon::parse($reservation->check_in_date)->format('d/m/Y') }}</span>
                            </div>
                            <div class="col-4 text-center">
                                <span class="text-muted d-block">Durée</span>
                                <span class="text-dark">{{ $reservation->nights }} nuit(s)</span>
                            </div>
                            <div class="col-4 text-end">
                                <span class="text-muted d-block">Départ (12h00)</span>
                                <span class="text-dark">{{ \Carbon\Carbon::parse($reservation->check_out_date)->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="border-top pt-3 d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <span class="text-muted small d-block">Montant Total : <strong>{{ number_format($reservation->total_amount, 0, ',', ' ') }} F</strong></span>
                            <span class="text-muted small d-block">Acompte versé : <strong>{{ number_format($reservation->deposit_paid, 0, ',', ' ') }} F</strong></span>
                        </div>
                        <div class="text-end">
                            <small class="text-muted d-block">Reste à régler sur place</small>
                            <span class="fw-bold text-success fs-5">{{ number_format($reste, 0, ',', ' ') }} F CFA</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 border-top no-print">
                        <button type="button" onclick="window.print()" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">
                            <i class="bi bi-printer me-1"></i> Imprimer / PDF
                        </button>

                        @if($reservation->status === 'confirmed')
                            <form action="{{ route('public.booking.cancel', $reservation->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment annuler votre réservation {{ $refCode }} ?');">
                                @csrf
                                <input type="hidden" name="phone" value="{{ $reservation->customer->phone ?? '' }}">
                                <button type="submit" class="btn btn-outline-danger rounded-pill px-4 fw-semibold">
                                    <i class="bi bi-x-circle me-1"></i> Annuler ma réservation
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
