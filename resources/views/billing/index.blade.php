@extends('layouts.app')

@section('title', 'Encours & Factures - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<!-- En-tête de la page -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0">
            <i class="bi bi-calculator-fill text-primary me-2"></i>Tableau de Bord des Encours Clients
        </h1>
        <p class="text-muted small mb-0 mt-1">Suivi en temps réel des soldes d'hébergement et des consommations restaurant en attente</p>
    </div>
        <a href="{{ route('settings.edit') }}" class="btn btn-outline-primary rounded-pill px-3 fw-bold shadow-sm">
            <i class="bi bi-qr-code-scan me-1"></i> Config. FNE (DGI)
        </a>
        <a href="{{ route('billing.payments') }}" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-journal-check text-warning me-1"></i> Grand Livre des Recettes
        </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i><strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i><strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif


@php
    $totalRoomsRemaining = collect($pendingRooms)->sum('remaining');
    $totalRoomsPaid      = collect($pendingRooms)->sum('amount_paid');
    $totalRestoPending   = $pendingOrders->sum('total_amount') + (isset($pendingExtraServices) ? $pendingExtraServices->sum('total_amount') : 0);
@endphp


<!-- ===================================================================== -->
<!-- 1. CARTES DE SYNTHÈSE DES ENCOURS (DÉGRADÉS ÉCLATANTS)                -->
<!-- ===================================================================== -->
<div class="row g-3 mb-4">
    <!-- Carte 1 : Reste à solder Chambres -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase fw-bold small opacity-75">Solde Chambres Dû</span>
                    <i class="bi bi-house-exclamation-fill fs-4 opacity-75"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ number_format($totalRoomsRemaining, 0, ',', ' ') }} F</h3>
            </div>
        </div>
    </div>

    <!-- Carte 2 : Commandes Restaurant en attente -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase fw-bold small opacity-75">Encours Restaurant</span>
                    <i class="bi bi-cup-hot-fill fs-4 opacity-75"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ number_format($totalRestoPending, 0, ',', ' ') }} F</h3>
            </div>
        </div>
    </div>

    <!-- Carte 3 : Acomptes déjà perçus sur séjours -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase fw-bold small opacity-75">Déjà Versé (Séjours)</span>
                    <i class="bi bi-check-circle-fill fs-4 opacity-75"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ number_format($totalRoomsPaid, 0, ',', ' ') }} F</h3>
            </div>
        </div>
    </div>

    <!-- Carte 4 : Chambres actuellement occupées -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase fw-bold small opacity-75">Chambres Occupées</span>
                    <i class="bi bi-door-closed-fill fs-4 opacity-75"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ count($pendingRooms) }} <small class="fs-6 fw-normal">en cours</small></h3>
            </div>
        </div>
    </div>
</div>

<!-- ===================================================================== -->
<!-- 2. SECTION A : SUIVI DES CHAMBRES OCCUPÉES (DÉGRADÉ RUBIS / CORAIL)   -->
<!-- ===================================================================== -->
<div class="card shadow border-0 mb-5 rounded-4 overflow-hidden">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
        <span><i class="bi bi-house-door-fill text-warning me-2 fs-5"></i>Comptes Hébergement en cours d'occupation</span>
        <span class="badge bg-white text-danger rounded-pill px-3 py-1 fw-bold">{{ count($pendingRooms) }} chambre(s)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="small text-uppercase" style="background-color: #fef2f2; color: #991b1b;">
                    <tr>
                        <th class="ps-4 py-3">Chambre</th>
                        <th class="py-3">Arrivée</th>
                        <th class="py-3">Sortie Prévue</th>
                        <th class="text-end py-3">Hébergement</th>
                        <th class="text-end py-3">Extras (Resto)</th>
                        <th class="text-end py-3">Total Séjour</th>
                        <th class="text-end py-3 text-success">Déjà Payé</th>
                        <th class="text-end py-3 text-danger">Reste à Payer</th>
                        <th class="text-center pe-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingRooms as $pRoom)
                        <tr {!! $pRoom['remaining'] > 0 ? 'style="background-color: #fffafa;"' : '' !!}>
                            <td class="ps-4">
                                <div class="fw-bold text-primary fs-6">🚪 Chambre {{ $pRoom['room_number'] }}</div>
                                @if(!empty($pRoom['is_hourly']))
                                    <span class="badge bg-warning-subtle text-dark border border-warning rounded-pill px-2 fw-bold" style="font-size: 0.7rem;">
                                        ⏱️ PASSAGE • {{ $pRoom['hours'] ?? 2 }}h ({{ number_format($pRoom['hourly_rate'] ?? 5000, 0, ',', ' ') }} F/h)
                                    </span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2" style="font-size: 0.7rem;">
                                        {{ strtoupper($pRoom['room_type']) }} • {{ $pRoom['days'] }}j
                                    </span>
                                @endif
                            </td>

                            <td class="small text-muted">{{ $pRoom['created_at']->format('d/m/Y H:i') }}</td>
                            <td class="small fw-bold text-dark">
                                <span class="badge bg-light text-dark border px-2 py-1">
                                    <i class="bi bi-calendar-check text-primary me-1"></i>{{ $pRoom['checkout_date']->format('d/m/Y H:i') }}
                                </span>
                            </td>
                            <td class="text-end small fw-semibold">{{ number_format($pRoom['room_cost'], 0, ',', ' ') }} F</td>
                            <td class="text-end small fw-bold text-warning-emphasis">
                                {{ number_format($pRoom['extras_cost'], 0, ',', ' ') }} F
                            </td>
                            <td class="text-end fw-bold text-dark fs-6">{{ number_format($pRoom['total_cost'], 0, ',', ' ') }} F</td>
                            <td class="text-end">
                                <div class="fw-bold text-success fs-6">{{ number_format($pRoom['amount_paid'], 0, ',', ' ') }} F</div>
                                @if(!empty($pRoom['is_hourly']))
                                    <div class="text-warning-emphasis fw-semibold" style="font-size: 0.72rem;">
                                        Passage de {{ $pRoom['hours'] ?? 2 }}h / {{ number_format($pRoom['hourly_rate'] ?? 5000, 0, ',', ' ') }} F
                                    </div>
                                @elseif(!empty($pRoom['reservation_deposit']) && $pRoom['reservation_deposit'] > 0)
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        dont {{ number_format($pRoom['reservation_deposit'], 0, ',', ' ') }} F d'arrhes
                                    </div>
                                @endif
                            </td>

                            <td class="text-end fw-bold fs-6 {{ $pRoom['remaining'] > 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($pRoom['remaining'], 0, ',', ' ') }} F
                            </td>
                                                        <td class="text-center pe-4">
                                <div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">
                                    @if($pRoom['remaining'] > 0)
                                        <!-- Tant qu'il reste un solde à payer : uniquement le bouton Solder -->
                                        <a href="{{ route('billing.room', $pRoom['id']) }}" class="btn btn-sm btn-danger rounded-pill fw-bold px-3 shadow-sm">
                                            <i class="bi bi-receipt me-1"></i> Solder
                                        </a>
                                    @else
                                        <!-- Dès que le solde est à 0 : bouton Facture + bouton Check-out -->
                                        <a href="{{ route('billing.room', $pRoom['id']) }}" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-2" title="Voir la facture">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                        <form id="checkout-form-{{ $pRoom['id'] }}" action="{{ route('billing.room.checkout', $pRoom['id']) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="confirm_early_checkout" value="0">
                                            <button type="submit" class="btn btn-sm btn-dark rounded-pill fw-bold px-3 shadow-sm" title="Libérer la chambre maintenant">
                                                <i class="bi bi-door-open-fill text-warning me-1"></i> Check-out
                                            </button>
                                        </form>



                                    @endif

                                    <!-- Bouton d'ajustement de durée (± Nuit ou ± Heure) -->
                                    <button type="button" class="btn btn-sm btn-info text-white rounded-pill fw-bold px-3 shadow-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#extendStayModal"
                                            data-room-id="{{ $pRoom['id'] }}"
                                            data-room-number="{{ $pRoom['room_number'] }}"
                                            data-is-hourly="{{ !empty($pRoom['is_hourly']) ? '1' : '0' }}"
                                            data-current-days="{{ !empty($pRoom['is_hourly']) ? ($pRoom['hours'] ?? 2) : $pRoom['days'] }}"
                                            title="Prolonger ou réduire la durée du séjour">
                                        @if(!empty($pRoom['is_hourly']))
                                            <i class="bi bi-hourglass-split me-1"></i> ± Heure
                                        @else
                                            <i class="bi bi-calendar-range-fill me-1"></i> ± Nuit
                                        @endif
                                    </button>
                                                                        <!-- Bouton Changement de chambre (Room Move / Surclassement) -->
                                    <button type="button" class="btn btn-sm btn-warning text-dark rounded-pill fw-bold px-3 shadow-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#moveRoomModal"
                                            data-room-id="{{ $pRoom['id'] }}"
                                            data-room-number="{{ $pRoom['room_number'] }}"
                                            data-room-type="{{ $pRoom['room_type'] }}"
                                            title="Changer le client de chambre (Délogement / Surclassement)">
                                        <i class="bi bi-arrow-left-right me-1"></i> Déloger
                                    </button>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted small">
                                <i class="bi bi-shield-check text-success me-1"></i> Aucune chambre occupée actuellement.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

<!-- ===================================================================== -->
<!-- 3. SECTION B : ENCOURS RESTAURATION & BAR (DÉGRADÉ AMBRE / ORANGE)    -->
<!-- ===================================================================== -->
<!-- ===================================================================== -->
<!-- 3. SECTION B : ENCOURS RESTAURATION, PRESSING & LAVAGE AUTO           -->
<!-- ===================================================================== -->
<div class="card shadow border-0 rounded-4 overflow-hidden">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%);">
        <span><i class="bi bi-egg-fried me-2 fs-5"></i>Prestations Annexes & Restaurant non soldés</span>
        <span class="badge bg-white text-warning-emphasis rounded-pill px-3 py-1 fw-bold">
            {{ $pendingOrders->count() + (isset($pendingExtraServices) ? $pendingExtraServices->count() : 0) }} prestation(s)
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="small text-uppercase" style="background-color: #fffbeb; color: #92400e;">
                    <tr>
                        <th class="ps-4 py-3">Date / Heure</th>
                        <th class="py-3">Origine / Service</th>
                        <th class="py-3">Détail / Emplacement</th>
                        <th class="py-3">Affectation de la Note</th>
                        <th class="text-end py-3">Montant Dû</th>
                        <th class="text-center pe-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- 1. COMMANDES RESTAURANT & BAR -->
                    @foreach($pendingOrders as $order)
                        <tr>
                            <td class="ps-4 small text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning rounded-pill px-3 py-1 fw-bold">
                                    🍽️ RESTAURANT / BAR
                                </span>
                            </td>
                            <td class="fw-bold text-dark">{{ $order->restaurantTable->number ?? 'Comptoir Direct' }}</td>
                            <td>
                                @if($order->room)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                                        <i class="bi bi-house-door-fill me-1"></i>Note Chambre ({{ $order->room->number }})
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold">
                                        <i class="bi bi-wallet2 me-1"></i>Client Comptoir (Cash)
                                    </span>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-dark fs-6">{{ number_format($order->total_amount, 0, ',', ' ') }} F</td>
                                                        <td class="text-center pe-4 text-nowrap">
                                <button type="button"
                                        class="btn btn-sm btn-primary rounded-pill fw-bold px-3 shadow-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#universalCashModal"
                                        data-action="{{ route('billing.restaurant.pay', $order->id) }}"
                                        data-amount-xof="{{ (float) $order->total_amount }}"
                                        data-label="Restaurant / Bar #{{ $order->id }} ({{ $order->restaurantTable->number ?? 'Comptoir' }})">
                                    <i class="bi bi-cash-coin me-1"></i> Encaisser (F / € / $)
                                </button>

                                @if($hotelSetting?->payment_gateway_enabled ?? false)
                                    <button type="button"
                                            class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3 ms-1 open-instant-ebanking-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#instantEbankingModal"
                                            data-amount="{{ $order->total_amount }}"
                                            data-service-type="restaurant"
                                            data-order-id="{{ $order->id }}"
                                            data-label="Commande Restaurant #{{ $order->id }} ({{ $order->restaurantTable->number ?? 'Comptoir' }})">
                                        <i class="bi bi-qr-code-scan me-1"></i> Carte / Mobile
                                    </button>
                                @endif
                            </td>

                        </tr>
                    @endforeach

                    <!-- 2. PRESTATIONS PRESSING & LAVAGE AUTO (COULEURS DISTINCTES) -->

                    @if(isset($pendingExtraServices))
                        @foreach($pendingExtraServices as $srv)
                            <tr style="background-color: {{ $srv->category === 'pressing' ? '#f0fdfa' : '#eff6ff' }};">
                                <td class="ps-4 small text-muted">{{ $srv->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($srv->category === 'pressing')
                                        <span class="badge text-white rounded-pill px-3 py-1 fw-bold shadow-sm" style="background-color: #0891b2;">
                                            👔 PRESSING
                                        </span>
                                    @else
                                        <span class="badge text-white rounded-pill px-3 py-1 fw-bold shadow-sm" style="background-color: #4f46e5;">
                                            🚗 LAVAGE AUTO
                                        </span>
                                    @endif
                                </td>
                                <td class="fw-bold text-dark">
                                    {{ $srv->service_name }} <span class="badge bg-secondary-subtle text-dark ms-1">× {{ $srv->quantity }}</span>
                                </td>
                                <td>
                                    @if($srv->room)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                                            <i class="bi bi-house-door-fill me-1"></i>Note Chambre ({{ $srv->room->number }})
                                        </span>
                                    @else
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1 fw-bold">
                                            <i class="bi bi-person-fill me-1"></i>Externe : {{ $srv->customer_name }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-dark fs-6">{{ number_format($srv->total_amount, 0, ',', ' ') }} F</td>
                                <td class="text-center pe-4 text-nowrap">
                                    <form action="{{ route('services.pay', $srv->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="payment_method" value="cash">
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill fw-bold px-3 shadow-sm">
                                            <i class="bi bi-cash-coin me-1"></i> Encaisser Cash
                                        </button>
                                    </form>

                                    @if($hotelSetting?->payment_gateway_enabled ?? false)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3 ms-1 open-instant-ebanking-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#instantEbankingModal"
                                                data-amount="{{ $srv->total_amount }}"
                                                data-service-type="{{ $srv->category }}"
                                                data-extra-service-id="{{ $srv->id }}"
                                                data-label="{{ ucfirst($srv->category) }} : {{ $srv->service_name }}">
                                            <i class="bi bi-qr-code-scan me-1"></i> Carte / Mobile
                                        </button>
                                    @endif
                                </td>

                            </tr>
                        @endforeach


                    @endif
                    <!-- 3. ACTIVITÉS & SERVICES ANNEXES (PISCINE, SPA, NAVETTE, BOUTIQUE...) -->
                                        <!-- 3. ACTIVITÉS & SERVICES ANNEXES (PISCINE, SPA, NAVETTE, BOUTIQUE...) -->
                    @if(isset($pendingActivities))
                        @foreach($pendingActivities as $act)
                            <tr style="background-color: #f5f3ff;">
                                <td class="ps-4 small text-muted">{{ \Carbon\Carbon::parse($act->created_at)->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge text-white rounded-pill px-3 py-1 fw-bold shadow-sm" style="background-color: #7c3aed;">
                                        🏊 {{ strtoupper($act->activity_category ?? 'ACTIVITÉ') }}
                                    </span>
                                </td>
                                <td class="fw-bold text-dark">
                                    {{ $act->activity_name }}
                                    @if($act->quantity > 1)
                                        <span class="badge bg-secondary-subtle text-dark ms-1">× {{ $act->quantity }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($act->room_id)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                                            <i class="bi bi-house-door-fill me-1"></i>Note Chambre ({{ $act->room_number }})
                                        </span>
                                    @else
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1 fw-bold">
                                            <i class="bi bi-person-fill me-1"></i>Client : {{ $act->client_name ?? 'Passager' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-dark fs-6">{{ number_format($act->total_amount, 0, ',', ' ') }} F</td>
                                <td class="text-center pe-4 text-nowrap">
                                    <form action="{{ route('billing.activity.pay', $act->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="payment_method" value="cash">
                                        <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-bold px-3 shadow-sm">
                                            <i class="bi bi-cash-coin me-1"></i> Encaisser Cash
                                        </button>
                                    </form>

                                    @if($hotelSetting?->payment_gateway_enabled ?? false)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3 ms-1 open-instant-ebanking-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#instantEbankingModal"
                                                data-amount="{{ $act->total_amount }}"
                                                data-service-type="{{ $act->activity_category ?? 'activite' }}"
                                                data-activity-booking-id="{{ $act->id }}"
                                                data-label="{{ $act->activity_name }}">
                                            <i class="bi bi-qr-code-scan me-1"></i> Carte / Mobile
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif


                    <!-- MESSAGE SI AUCUN ENCOURS -->
                    @if($pendingOrders->isEmpty() && (!isset($pendingExtraServices) || $pendingExtraServices->isEmpty()))
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">
                                <i class="bi bi-check-all text-success me-1"></i> Aucun encours de restauration, pressing ou lavage auto en attente.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- ===================================================================== -->
<!-- SECTION C : CONFÉRENCES, SÉMINAIRES & COWORKING NON SOLDÉS            -->
<!-- ===================================================================== -->
<div class="card shadow border-0 rounded-4 overflow-hidden mt-5">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
         style="background: linear-gradient(135deg, #312e81 0%, #4f46e5 100%);">
        <span><i class="bi bi-building-check text-warning me-2 fs-5"></i>Conférences, Séminaires & Coworking non soldés</span>
        <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold">
            {{ isset($pendingSpaceBookings) ? $pendingSpaceBookings->count() : 0 }} réservation(s)
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="small text-uppercase" style="background-color: #eef2ff; color: #312e81;">
                    <tr>
                        <th class="ps-4 py-3">Date & Créneau</th>
                        <th class="py-3">Catégorie / Espace</th>
                        <th class="py-3">Détail & Capacité</th>
                        <th class="py-3">Affectation de la Note</th>
                        <th class="text-end py-3">Total</th>
                        <th class="text-end py-3">Déjà Payé</th>
                        <th class="text-end py-3">Montant Dû</th>
                        <th class="text-center pe-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sumTotal = 0;
                        $sumPaid  = 0;
                        $sumDue   = 0;
                    @endphp

                    @forelse($pendingSpaceBookings ?? [] as $sb)
                        @php
                            $totalSpace     = (float) $sb->total_amount;
                            $paidSpace      = (float) $sb->amount_paid;
                            $remainingSpace = max(0, $totalSpace - $paidSpace);

                            $sumTotal += $totalSpace;
                            $sumPaid  += $paidSpace;
                            $sumDue   += $remainingSpace;

                            $catBadge = match($sb->space_category) {
                                'reunion'   => ['bg' => '#2563eb', 'label' => '🤝 RÉUNION'],
                                'seminaire' => ['bg' => '#7c3aed', 'label' => '🎤 SÉMINAIRE'],
                                'coworking' => ['bg' => '#059669', 'label' => '💻 COWORKING'],
                                default     => ['bg' => '#475569', 'label' => strtoupper($sb->space_category)],
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 small">
                                <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($sb->booking_date)->format('d/m/Y') }}</div>
                                <span class="badge bg-light text-primary border">
                                    {{ substr($sb->start_time, 0, 5) }} - {{ substr($sb->end_time, 0, 5) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge text-white rounded-pill px-3 py-1 fw-bold shadow-sm" style="background-color: {{ $catBadge['bg'] }};">
                                    {{ $catBadge['label'] }}
                                </span>
                                <div class="fw-bold text-dark mt-1 small">{{ $sb->space_name }}</div>
                            </td>
                            <td class="small">
                                <div class="fw-bold text-dark">{{ $sb->client_name }}</div>
                                <div class="text-muted">
                                    {{ $sb->attendees }} {{ $sb->space_category === 'coworking' ? 'poste(s)' : 'participant(s)' }}
                                </div>
                            </td>
                            <td>
                                @if($sb->room_id)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                                        <i class="bi bi-house-door-fill me-1"></i>Note Chambre ({{ $sb->room_number }})
                                    </span>
                                @else
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1 fw-bold">
                                        <i class="bi bi-building me-1"></i>Externe / Société
                                    </span>
                                @endif
                            </td>
                            <td class="text-end fw-semibold text-dark">
                                {{ number_format($totalSpace, 0, ',', ' ') }} F
                            </td>
                            <td class="text-end fw-semibold text-success">
                                {{ number_format($paidSpace, 0, ',', ' ') }} F
                            </td>
                            <td class="text-end fw-bold text-danger fs-6">
                                {{ number_format($remainingSpace, 0, ',', ' ') }} F
                            </td>
                            <td class="text-center pe-4 text-nowrap">
                                <form action="{{ route('conferences.bookings.status', $sb->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Encaisser le solde de {{ number_format($remainingSpace, 0, ',', ' ') }} F CFA pour {{ addslashes($sb->space_name) }} ?');">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="action" value="pay">
                                    <input type="hidden" name="payment_method" value="cash">
                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-bold px-3 shadow-sm">
                                        <i class="bi bi-cash-coin me-1"></i> Encaisser Cash
                                    </button>
                                </form>

                                @if(($hotelSetting?->payment_gateway_enabled ?? false) && $remainingSpace > 0)
                                    <button type="button"
                                            class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3 ms-1 open-instant-ebanking-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#instantEbankingModal"
                                            data-amount="{{ $remainingSpace }}"
                                            data-service-type="{{ $sb->space_category }}"
                                            data-space-booking-id="{{ $sb->id }}"
                                            data-label="{{ $sb->space_name }} — {{ $sb->client_name }}">
                                        <i class="bi bi-qr-code-scan me-1"></i> Carte / Mobile
                                    </button>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted small">
                                <i class="bi bi-check-all text-success me-1"></i> Aucun encours de conférence, séminaire ou coworking en attente.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if(isset($pendingSpaceBookings) && $pendingSpaceBookings->isNotEmpty())
                <tfoot class="bg-light fw-bold border-top">
                    <tr>
                        <td colspan="4" class="ps-4 py-3 text-end text-uppercase small text-muted">Totaux Section :</td>
                        <td class="text-end py-3 text-dark">{{ number_format($sumTotal, 0, ',', ' ') }} F</td>
                        <td class="text-end py-3 text-success">{{ number_format($sumPaid, 0, ',', ' ') }} F</td>
                        <td class="text-end py-3 text-danger fs-6">{{ number_format($sumDue, 0, ',', ' ') }} F</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- ===================================================================== -->
<!-- SECTION D : RÉSERVATIONS & ARRIVÉES CONFIRMÉES (WEB & RÉCEPTION)      -->
<!-- ===================================================================== -->
<div class="card shadow border-0 rounded-4 overflow-hidden mt-5 mb-4">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
         style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
        <span><i class="bi bi-calendar2-check-fill text-warning me-2 fs-5"></i>Réservations & Arrivées Confirmées (Suivi des Acomptes en ligne)</span>
        <span class="badge bg-white text-success rounded-pill px-3 py-1 fw-bold">
            {{ isset($upcomingReservations) ? $upcomingReservations->count() : 0 }} réservation(s)
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="small text-uppercase" style="background-color: #ecfdf5; color: #065f46;">
                    <tr>
                        <th class="ps-4 py-3">Réf. & Client</th>
                        <th class="py-3">Chambre</th>
                        <th class="py-3">Séjour Prévu</th>
                        <th class="text-end py-3">Total Séjour</th>
                        <th class="text-end py-3 text-success">Acompte Versé</th>
                        <th class="text-end py-3 text-danger">Reste à l'Arrivée</th>
                        <th class="text-center pe-4 py-3">Statut / Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $resTotalSum = 0;
                        $resPaidSum  = 0;
                        $resDueSum   = 0;
                    @endphp

                    @forelse($upcomingReservations ?? [] as $res)
                        @php
                            $resTotal = (float) $res->total_amount;
                            $resPaid  = (float) $res->deposit_paid;
                            $resDue   = max(0, $resTotal - $resPaid);

                            $resTotalSum += $resTotal;
                            $resPaidSum  += $resPaid;
                            $resDueSum   += $resDue;

                            $refCode = 'RES-' . str_pad($res->id, 5, '0', STR_PAD_LEFT);
                        @endphp
                        <tr>
                            <td class="ps-4 small">
                                <span class="badge bg-dark text-warning rounded-pill px-2 mb-1">{{ $refCode }}</span>
                                <div class="fw-bold text-dark">{{ $res->customer->name ?? 'Client' }}</div>
                                <div class="text-muted">{{ $res->customer->phone ?? '' }}</div>
                            </td>
                            <td>
                                <span class="fw-bold text-primary">🚪 Chambre {{ $res->room->number ?? $res->room_id }}</span>
                                <div class="small text-muted">{{ strtoupper($res->room->type ?? '') }} • {{ $res->nights }} nuit(s)</div>
                            </td>
                            <td class="small">
                                <div>Arrivée : <strong>{{ \Carbon\Carbon::parse($res->check_in_date)->format('d/m/Y') }}</strong></div>
                                <div class="text-muted">Départ : {{ \Carbon\Carbon::parse($res->check_out_date)->format('d/m/Y') }}</div>
                            </td>
                            <td class="text-end fw-semibold text-dark">
                                {{ number_format($resTotal, 0, ',', ' ') }} F
                            </td>
                            <td class="text-end fw-bold text-success">
                                {{ number_format($resPaid, 0, ',', ' ') }} F
                                @if($resPaid > 0)
                                    <span class="d-block badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.65rem;">Acompte reçu</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold {{ $resDue > 0 ? 'text-danger' : 'text-muted' }} fs-6">
                                {{ number_format($resDue, 0, ',', ' ') }} F
                            </td>
                            <td class="text-center pe-4">
                                <a href="{{ route('reservations.index') }}" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Gérer Arrivée
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">
                                <i class="bi bi-calendar-check text-success me-1"></i> Aucune réservation confirmée en attente d'arrivée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if(isset($upcomingReservations) && $upcomingReservations->isNotEmpty())
                <tfoot class="bg-light fw-bold border-top">
                    <tr>
                        <td colspan="3" class="ps-4 py-3 text-end text-uppercase small text-muted">Totaux Réservations Confirmées :</td>
                        <td class="text-end py-3 text-dark">{{ number_format($resTotalSum, 0, ',', ' ') }} F</td>
                        <td class="text-end py-3 text-success">{{ number_format($resPaidSum, 0, ',', ' ') }} F</td>
                        <td class="text-end py-3 text-danger fs-6">{{ number_format($resDueSum, 0, ',', ' ') }} F</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- ===================================================================== -->
<!-- SECTION E : FACTURES NORMALISÉES ÉLECTRONIQUES (FNE - DGI)            -->
<!-- ===================================================================== -->
<div class="card shadow border-0 rounded-4 overflow-hidden mt-5 mb-5" id="section-fne">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
         style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
        <span><i class="bi bi-qr-code text-warning me-2 fs-5"></i>Factures Normalisées Électroniques (FNE - DGI)</span>
        <span class="badge bg-white text-dark rounded-pill px-3 py-1 fw-bold">
            {{ isset($fneInvoices) ? (method_exists($fneInvoices, 'total') ? $fneInvoices->total() : $fneInvoices->count()) : 0 }} facture(s)
        </span>
    </div>

    {{-- Barre de recherche et filtre rapide FNE --}}
    <div class="p-3 bg-light border-bottom">
        <form action="{{ route('billing.index') }}#section-fne" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-primary"></i></span>
                    <input type="text" name="fne_search" class="form-control"
                           placeholder="Rechercher Réf. FNE, N° Facture, Client ou NCC..."
                           value="{{ request('fne_search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="fne_status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Tous les statuts FNE</option>
                    <option value="certified" {{ request('fne_status') === 'certified' ? 'selected' : '' }}>✅ Certifiées DGI</option>
                    <option value="pending" {{ request('fne_status') === 'pending' ? 'selected' : '' }}>⏳ En attente</option>
                    <option value="failed" {{ request('fne_status') === 'failed' ? 'selected' : '' }}>❌ Échec API</option>
                    <option value="credit_note" {{ request('fne_status') === 'credit_note' ? 'selected' : '' }}>↩️ Factures d'Avoir</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold">
                    <i class="bi bi-filter me-1"></i> Filtrer
                </button>
                @if(request('fne_search') || request('fne_status'))
                    <a href="{{ route('billing.index') }}#section-fne" class="btn btn-sm btn-outline-danger" title="Réinitialiser">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="small text-uppercase" style="background-color: #f1f5f9; color: #1e3a8a;">
                    <tr>
                        <th class="ps-4 py-3">N° Facture & Date</th>
                        <th class="py-3">Client & Type</th>
                        <th class="text-end py-3">Montant TTC</th>
                        <th class="text-center py-3">Statut DGI (FNE)</th>
                        <th class="py-3">Référence Officielle DGI</th>
                        <th class="text-center pe-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fneInvoices ?? [] as $inv)
                        <tr>
                            <td class="ps-4 small">
                                <div class="fw-bold text-dark">
                                    {{ $inv->invoice_number }}
                                    @if($inv->is_credit_note)
                                        <span class="badge bg-danger text-white ms-1">AVOIR</span>
                                    @endif
                                </div>
                                <div class="text-muted">{{ $inv->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="small">
                                <div class="fw-bold text-dark">{{ $inv->client_name }}</div>
                                <span class="badge bg-light text-dark border">{{ $inv->invoice_type }}</span>
                                @if($inv->client_ncc)
                                    <span class="text-muted ms-1">NCC: {{ $inv->client_ncc }}</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-dark fs-6">
                                {{ number_format($inv->total_ttc, 0, ',', ' ') }} F
                            </td>
                            <td class="text-center">
                                @if($inv->fne_status === 'certified')
                                    <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3 py-1 fw-bold">
                                        <i class="bi bi-patch-check-fill me-1"></i> Certifiée DGI
                                    </span>
                                @elseif($inv->fne_status === 'failed')
                                    <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-3 py-1 fw-bold"
                                          title="{{ $inv->fne_error_message }}">
                                        <i class="bi bi-exclamation-octagon-fill me-1"></i> Échec API
                                    </span>
                                @elseif($inv->fne_status === 'skipped')
                                    <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-3 py-1">
                                        Non soumise
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning rounded-pill px-3 py-1 fw-bold">
                                        <i class="bi bi-hourglass-split me-1"></i> En attente
                                    </span>
                                @endif
                            </td>
                            <td class="small">
                                @if($inv->fne_reference)
                                    <span class="fw-bold text-success font-monospace">{{ $inv->fne_reference }}</span>
                                @elseif($inv->fne_error_message)
                                    <span class="text-danger" style="font-size: 0.75rem;">{{ Str::limit($inv->fne_error_message, 45) }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">
                                    {{-- Bouton Imprimer PDF avec QR Code --}}
                                    <a href="{{ route('billing.pdf', $inv->id) }}" target="_blank"
                                       class="btn btn-sm btn-primary rounded-pill fw-bold px-3 shadow-sm"
                                       title="Imprimer la facture normalisée PDF">
                                        <i class="bi bi-printer-fill me-1"></i> PDF
                                    </a>

                                    {{-- Si non encore certifiée : bouton Certifier / Relancer --}}
                                    @if(!$inv->isCertified())
                                        <form action="{{ route('billing.certify', $inv->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill fw-bold px-3 shadow-sm"
                                                    title="Envoyer à la DGI pour certification">
                                                <i class="bi bi-send-check-fill me-1"></i> Certifier
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Si certifiée et pas encore un avoir : bouton Émettre un Avoir --}}
                                    @if($inv->isCertified() && !$inv->is_credit_note)
                                        <form action="{{ route('billing.credit-note', $inv->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Confirmer l\'émission d\'une facture d\'avoir FNE pour annuler la facture {{ $inv->fne_reference }} ?');">
                                            @csrf
                                            <input type="hidden" name="reason" value="Annulation client">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2"
                                                    title="Émettre une facture d'avoir DGI">
                                                <i class="bi bi-arrow-counterclockwise"></i> Avoir
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">
                                <i class="bi bi-receipt text-primary me-1"></i> Aucune facture normalisée enregistrée pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Liens de pagination Bootstrap 5 --}}
        @if(isset($fneInvoices) && method_exists($fneInvoices, 'hasPages') && $fneInvoices->hasPages())
            <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="small text-muted">
                    Affichage de <strong>{{ $fneInvoices->firstItem() }}</strong> à <strong>{{ $fneInvoices->lastItem() }}</strong>
                    sur <strong>{{ $fneInvoices->total() }}</strong> facture(s)
                </div>
                <div>
                    {{ $fneInvoices->fragment('section-fne')->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modale de prolongation à coller tout en bas de billing/index.blade.php avant  -->
<!-- MODALE : PROLONGER OU RÉDUIRE LA DURÉE DU SÉJOUR -->
<!-- MODALE : PROLONGER OU RÉDUIRE LA DURÉE DU SÉJOUR (NUITS OU HEURES) -->
<div class="modal fade" id="extendStayModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="extendStayForm" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header bg-info text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-clock-history me-2"></i>Ajuster la durée — Chambre <span id="extendRoomNumber"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-light border small mb-3 d-flex justify-content-between align-items-center">
                    <span>Durée actuelle :</span>
                    <strong class="fs-6 text-primary"><span id="currentStayDaysLabel">1</span> <span class="unit-label">nuit(s)</span></strong>
                </div>

                <label class="form-label fw-bold small">Action & Nombre de <span class="unit-label">nuit(s)</span> *</label>
                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <select id="stayDirection" class="form-select fw-bold">
                            <option value="1" class="text-success" id="optExtendPlus">➕ Prolonger (+ Nuits)</option>
                            <option value="-1" class="text-danger" id="optExtendMinus">➖ Réduire (- Nuits)</option>
                        </select>
                    </div>
                    <div class="col-5">
                        <input type="number" id="stayDaysCount" min="1" max="30" value="1" class="form-control fw-bold text-center" required>
                    </div>
                </div>

                <input type="hidden" name="extra_days" id="finalExtraDays" value="1">
                <input type="hidden" name="is_hourly" id="modalIsHourly" value="0">

                <div class="small text-muted bg-light p-2 rounded-3 border">
                    <i class="bi bi-info-circle text-info me-1"></i>
                    Nouvelle durée estimée : <strong id="previewNewDaysLabel" class="text-dark">2</strong> <span class="unit-label">nuit(s)</span>
                    <span class="d-block mt-1">La facture, le badge RFID et l'heure/date de sortie prévue seront recalculés automatiquement.</span>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-info text-white rounded-pill px-4 fw-bold">Valider l'ajustement</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALE : CHANGEMENT DE CHAMBRE (ROOM MOVE / DÉLOGEMENT / SURCLASSEMENT) -->
<div class="modal fade" id="moveRoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="moveRoomForm" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header bg-warning text-dark rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-arrow-left-right me-2"></i>Déloger / Changer — Chambre <span id="moveFromRoomLabel"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Nouvelle chambre disponible *</label>
                    <select name="target_room_id" class="form-select fw-bold border-warning" required>
                        <option value="" selected disabled>Choisir la chambre de destination...</option>
                        @foreach(\App\Models\Room::where('status', 'available')->orderBy('number')->get() as $availRoom)
                            <option value="{{ $availRoom->id }}">
                                🚪 {{ $availRoom->number }} — {{ strtoupper($availRoom->type) }} ({{ number_format($availRoom->price_per_night, 0, ',', ' ') }} F/nuit • {{ number_format($availRoom->hourly_rate ?? 5000, 0, ',', ' ') }} F/h)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Politique tarifaire *</label>
                    <select name="price_mode" class="form-select fw-semibold">
                        <option value="keep_old">🤝 Conserver le tarif actuel (Geste commercial / Panne)</option>
                        <option value="apply_new">💎 Appliquer le tarif de la nouvelle chambre (Surclassement)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Nouvel état de l'ancienne chambre *</label>
                    <select name="old_room_status" class="form-select fw-semibold">
                        <option value="dirty">🧹 À nettoyer (Gouvernance)</option>
                        <option value="maintenance">🛠️ Hors service / Maintenance (Panne)</option>
                        <option value="available">✅ Remettre disponible immédiatement</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Motif du changement (Optionnel)</label>
                    <input type="text" name="reason" class="form-control" placeholder="Ex: Panne climatisation, Surclassement Suite...">
                </div>

                <div class="mb-2">
                    <label class="form-label fw-bold small text-uppercase">Nouveau badge RFID <span class="text-muted fw-normal">(Laisser vide pour transférer le badge actuel)</span></label>
                    <input type="text" name="new_card_uid" class="form-control" placeholder="Ex: RFID_99A12B">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-bold">
                    <i class="bi bi-check2-circle me-1"></i> Valider le transfert
                </button>
            </div>
        </form>
    </div>
</div>

@if($hotelSetting?->payment_gateway_enabled ?? false)
<div class="modal fade" id="instantEbankingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header text-white rounded-top-4" style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-broadcast-pin text-warning me-2"></i>Paiement Électronique Instantané
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div id="modalEbankingPrestation" class="fw-bold text-dark mb-1"></div>
                <div class="fs-3 fw-black text-success mb-3"><span id="modalEbankingAmount"></span> F CFA</div>

                <!-- Choix du canal -->
                <div id="modalEbankingStep1">
                    <p class="small text-muted mb-3">Choisissez le mode de règlement électronique du client :</p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-success btn-lg rounded-pill fw-bold trigger-modal-ebanking" data-channel="ALL">
                            <i class="bi bi-credit-card-2-front-fill me-2"></i> Carte Bancaire ou Mobile Money
                        </button>
                        <button type="button" class="btn btn-outline-success rounded-pill fw-bold trigger-modal-ebanking" data-channel="MOBILE_MONEY">
                            <i class="bi bi-phone-fill me-2"></i> Mobile Money uniquement (Wave / OM / MTN / Moov)
                        </button>
                    </div>
                </div>

                <!-- QR Code dynamique + attente -->
                <div id="modalEbankingStep2" class="d-none">
                    <div class="p-2 bg-white border rounded-4 shadow-sm d-inline-block mb-3">
                        <img id="modalEbankingQr" src="" alt="QR Code Paiement" width="180" height="180">
                    </div>
                    <div class="mb-2">
                        <span class="badge bg-warning-subtle text-dark border border-warning px-3 py-2 rounded-pill">
                            <span class="spinner-border spinner-border-sm text-warning me-1"></span>
                            En attente de validation client...
                        </span>
                    </div>
                    <div class="small text-muted mb-3">Réf. : <strong id="modalEbankingRef" class="font-monospace"></strong></div>
                    <a id="modalEbankingLink" href="#" target="_blank" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Ouvrir le guichet de paiement
                    </a>
                </div>

                <!-- Succès -->
                <div id="modalEbankingStep3" class="d-none alert alert-success rounded-4 py-3 mb-0">
                    <i class="bi bi-check-circle-fill fs-1 text-success d-block mb-1"></i>
                    <strong class="fs-5 d-block">Paiement Validé !</strong>
                    <span class="small">Impression du reçu et mise à jour de la page...</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<!-- MODALE UNIVERSELLE : ENCAISSEMENT GUICHET & DEVISES ÉTRANGÈRES (XOF / EUR / USD / GBP) -->
@php
    $curSetting = $hotelSetting ?? \App\Models\HotelSetting::current();
@endphp
<div class="modal fade" id="universalCashModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="universalCashForm" method="POST" class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            @csrf
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-currency-exchange text-warning me-2"></i>Encaissement Caisse & Devises
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-light border rounded-3 py-2 px-3 mb-3 d-flex justify-content-between align-items-center">
                    <span class="small text-muted" id="uCashLabel">Prestation</span>
                    <strong class="fs-6 text-danger" id="uCashDueXofLabel">0 F CFA</strong>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Devise remise par le client *</label>
                        <select name="currency_code" id="uCashCurrency" class="form-select fw-bold text-primary" required>
                            <option value="XOF" selected>🇨🇮 Franc CFA (XOF)</option>
                            <option value="EUR">🇪🇺 Euro (EUR €)</option>
                            <option value="USD">🇺🇸 Dollar US (USD $)</option>
                            <option value="GBP">🇬🇧 Livre Sterling (GBP £)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Mode de règlement *</label>
                        <select name="payment_method" id="uCashMethod" class="form-select fw-bold" required>
                            <option value="cash" selected>💵 Espèces (Cash)</option>
                            <option value="card">💳 Carte Bancaire / TPE</option>
                            <option value="wave">🧡 Wave</option>
                            <option value="orange_money">🍊 Orange Money</option>
                            <option value="mtn_momo">💛 MTN MoMo</option>
                            <option value="moov_money">🔵 Moov Money</option>
                        </select>
                    </div>

                    <!-- Zone dynamique affichée uniquement si EUR, USD ou GBP -->
                    <div class="col-md-6 d-none" id="uCashForeignBox">
                        <label class="form-label small fw-bold text-primary">Montant reçu en devise *</label>
                        <input type="number" step="0.01" min="0" name="foreign_amount" id="uCashForeignInput" class="form-control fw-bold text-primary">
                    </div>

                    <div class="col-md-6" id="uCashXofBox">
                        <label class="form-label small fw-bold text-success">Montant comptable (F CFA)</label>
                        <input type="text" id="uCashEqXofDisplay" class="form-control fw-bold text-success bg-light" readonly>
                    </div>
                </div>

                <div class="small text-muted mt-2" id="uCashRateHint"></div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-check-circle-fill me-1"></i> Valider & Émettre le Reçu
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Modale Changement de chambre
    const moveModal = document.getElementById('moveRoomModal');
    if (moveModal) {
        moveModal.addEventListener('show.bs.modal', function (event) {
            const btn     = event.relatedTarget;
            const roomId  = btn.getAttribute('data-room-id');
            const roomNum = btn.getAttribute('data-room-number');

            document.getElementById('moveFromRoomLabel').textContent = roomNum;
            document.getElementById('moveRoomForm').action           = `/rooms/${roomId}/move`;
        });
    }

    // 2. Modale Prolongation / Réduction de séjour
    const extendModal = document.getElementById('extendStayModal');
    const dirSelect   = document.getElementById('stayDirection');
    const countInput  = document.getElementById('stayDaysCount');
    const hiddenInput = document.getElementById('finalExtraDays');
    const hourlyInput = document.getElementById('modalIsHourly');
    const previewLbl  = document.getElementById('previewNewDaysLabel');
    let baseDuration  = 1;

    function syncExtraDays() {
        const dir   = parseInt(dirSelect.value || '1', 10);
        const cnt   = Math.max(1, parseInt(countInput.value || '1', 10));
        const delta = dir * cnt;
        hiddenInput.value = delta;
        previewLbl.textContent = Math.max(1, baseDuration + delta);
    }

    if (extendModal) {
        extendModal.addEventListener('show.bs.modal', function (event) {
            const btn      = event.relatedTarget;
            const roomId   = btn.getAttribute('data-room-id');
            const roomNum  = btn.getAttribute('data-room-number');
            const isHourly = btn.getAttribute('data-is-hourly') === '1';
            baseDuration   = parseInt(btn.getAttribute('data-current-days') || '1', 10);

            document.getElementById('extendRoomNumber').textContent     = roomNum;
            document.getElementById('currentStayDaysLabel').textContent = baseDuration;
            document.getElementById('extendStayForm').action            = `/rooms/${roomId}/extend`;
            if (hourlyInput) hourlyInput.value = isHourly ? '1' : '0';

            document.querySelectorAll('.unit-label').forEach(el => {
                el.textContent = isHourly ? 'heure(s)' : 'nuit(s)';
            });
            document.getElementById('optExtendPlus').textContent  = isHourly ? '➕ Prolonger (+ Heures)' : '➕ Prolonger (+ Nuits)';
            document.getElementById('optExtendMinus').textContent = isHourly ? '➖ Réduire (- Heures)' : '➖ Réduire (- Nuits)';

            dirSelect.value  = '1';
            countInput.value = '1';
            syncExtraDays();
        });

        dirSelect.addEventListener('change', syncExtraDays);
        countInput.addEventListener('input', syncExtraDays);
    }

    // 3. Modale Universelle Encaissement & Devises Étrangères (XOF / EUR / USD / GBP)
    const uCashRates = {
        XOF: 1,
        EUR: {{ (float) ($curSetting->eur_rate ?? 655.957) }},
        USD: {{ (float) ($curSetting->usd_rate ?? 610) }},
        GBP: {{ (float) ($curSetting->gbp_rate ?? 770) }}
    };
    let uDueXof         = 0;
    const uCashModal    = document.getElementById('universalCashModal');
    const uCurrencySel  = document.getElementById('uCashCurrency');
    const uForeignBox   = document.getElementById('uCashForeignBox');
    const uForeignInput = document.getElementById('uCashForeignInput');
    const uEqXofDisplay = document.getElementById('uCashEqXofDisplay');
    const uRateHint     = document.getElementById('uCashRateHint');

    function recalcUniversalCash() {
        const code = uCurrencySel.value;
        const rate = uCashRates[code] || 1;

        if (code === 'XOF') {
            uForeignBox.classList.add('d-none');
            uForeignInput.required = false;
            uForeignInput.value    = '';
            uEqXofDisplay.value    = Math.round(uDueXof).toLocaleString('fr-FR') + ' F CFA';
            uRateHint.textContent  = 'Règlement en devise locale Franc CFA (XOF).';
        } else {
            uForeignBox.classList.remove('d-none');
            uForeignInput.required = true;
            const suggested        = (uDueXof / rate).toFixed(2);
            uForeignInput.value    = suggested;
            const eqXof            = Math.round(parseFloat(suggested) * rate);
            uEqXofDisplay.value    = eqXof.toLocaleString('fr-FR') + ' F CFA';
            uRateHint.textContent  = 'Taux guichet appliqué : 1 ' + code + ' = ' + rate + ' F CFA (facture FNE enregistrée en XOF).';
        }
    }

    if (uCashModal) {
        uCashModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            uDueXof = parseFloat(btn.getAttribute('data-amount-xof') || '0');
            document.getElementById('universalCashForm').action   = btn.getAttribute('data-action');
            document.getElementById('uCashLabel').textContent     = btn.getAttribute('data-label');
            document.getElementById('uCashDueXofLabel').textContent = Math.round(uDueXof).toLocaleString('fr-FR') + ' F CFA';
            uCurrencySel.value = 'XOF';
            recalcUniversalCash();
        });

        uCurrencySel.addEventListener('change', recalcUniversalCash);
        uForeignInput.addEventListener('input', function () {
            const rate  = uCashRates[uCurrencySel.value] || 1;
            const val   = parseFloat(this.value || '0');
            const eqXof = Math.round(val * rate);
            uEqXofDisplay.value = eqXof.toLocaleString('fr-FR') + ' F CFA';
        });
    }
});
</script>

@endsection
