@extends('layouts.app')

@section('title', 'Grand Livre des Recettes - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<!-- En-tête de la page -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-3">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0">
            <i class="bi bi-cash-coin text-success me-2"></i>Grand Livre des Recettes & Comptes Clients
        </h1>
        <p class="text-muted small mb-0 mt-1">Suivi consolidé des engagements chambres, extras restaurant et ventes directes</p>
    </div>

    <!-- Groupe des deux boutons alignés à droite -->
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('billing.payments.export', request()->query()) }}" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Exporter Excel (CSV)
        </a>

        <a href="{{ route('billing.index') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-calculator me-1"></i> Retour aux Encours
        </a>
    </div>
</div>


@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i><strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i><strong>{{ session('warning') }}</strong>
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
    $sumRoomCost    = collect($roomAccounts)->sum('room_cost');
    $sumRestoCost   = collect($roomAccounts)->sum('resto_cost');
    $sumEngagement  = collect($roomAccounts)->sum('total_engagement');
    $sumAlreadyPaid = collect($roomAccounts)->sum('total_paid');
    $sumRemaining   = collect($roomAccounts)->sum('remaining');

    $sumDirect = $directTotalSum ?? $directTransactions->sum('amount_paid');

@endphp

<!-- ===================================================================== -->
<!-- 1. CARTES DE SYNTHÈSE FINANCIÈRE ÉCLATANTES                           -->
<!-- ===================================================================== -->
<div class="row g-3 mb-4">
    <!-- Carte 1 : Total Encaissé Période -->
        <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase fw-bold small opacity-75">Total Encaissé (Période)</span>
                    <i class="bi bi-safe2-fill fs-4 opacity-75"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ number_format($periodTotal, 0, ',', ' ') }} F</h3>
                <small class="opacity-75 d-block mt-1" style="font-size: 0.72rem;">
                    @switch($activePeriod ?? 'monthly')
                        @case('daily') Aujourd'hui @break
                        @case('weekly') Cette semaine @break
                        @case('all') Toutes les archives @break
                        @default Mois en cours
                    @endswitch
                </small>
            </div>
        </div>
    </div>


    <!-- Carte 2 : Engagements Chambres -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase fw-bold small opacity-75">Engagements Chambres</span>
                    <i class="bi bi-building-fill-check fs-4 opacity-75"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ number_format($sumEngagement, 0, ',', ' ') }} F</h3>
            </div>
        </div>
    </div>

    <!-- Carte 3 : Reste à Percevoir -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase fw-bold small opacity-75">Reste à Percevoir</span>
                    <i class="bi bi-exclamation-diamond-fill fs-4 opacity-75"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ number_format($sumRemaining, 0, ',', ' ') }} F</h3>
            </div>
        </div>
    </div>

    <!-- Carte 4 : Ventes Directes Comptoir -->
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-uppercase fw-bold small opacity-75">Comptoir & Spectacles</span>
                    <i class="bi bi-ticket-perforated-fill fs-4 opacity-75"></i>
                </div>
                <h3 class="fw-bold mb-0">{{ number_format($sumDirect, 0, ',', ' ') }} F</h3>
            </div>
        </div>
    </div>
</div>

<!-- ===================================================================== -->
<!-- 2. BARRE DE FILTRES & RECHERCHE COLORÉE                               -->
<!-- ===================================================================== -->
<div class="card shadow-sm border-primary-subtle mb-4 rounded-4" style="background-color: #f0f7ff;">
    <div class="card-body p-3">
        <form action="{{ url()->current() }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="period" class="form-label fw-bold small text-primary text-uppercase">Période fiscale :</label>
                <select class="form-select fw-semibold border-primary-subtle" name="period" id="period" onchange="this.form.submit()">
                    <option value="monthly" {{ ($activePeriod ?? 'monthly') == 'monthly' ? 'selected' : '' }}>🗓️ Ce mois (Mensuel - Défaut)</option>
                    <option value="daily" {{ ($activePeriod ?? '') == 'daily' ? 'selected' : '' }}>📅 Aujourd'hui (Journalier)</option>
                    <option value="weekly" {{ ($activePeriod ?? '') == 'weekly' ? 'selected' : '' }}>📊 Cette semaine (Hebdomadaire)</option>
                    <option value="all" {{ ($activePeriod ?? '') == 'all' ? 'selected' : '' }}>🔄 Toutes les transactions (Archives)</option>
                </select>

            </div>

            <div class="col-md-6">
                <label for="search" class="form-label fw-bold small text-primary text-uppercase">Rechercher un reçu, une chambre ou un mode :</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-primary border-primary-subtle"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control border-primary-subtle" name="search" id="search" placeholder="Ex: REC-2026..., Chambre 102, cash, wave..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill shadow-sm">
                    <i class="bi bi-filter me-1"></i> Filtrer
                </button>
                @if(request('period') || request('search'))
                    <a href="{{ url()->current() }}" class="btn btn-danger rounded-pill px-3" title="Réinitialiser">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- ===================================================================== -->
<!-- 3. BLOC 1 : COMPTES CHAMBRES CONSOLIDÉS (DÉGRADÉ BLEU ROYAL)          -->
<!-- ===================================================================== -->
<div class="card shadow border-0 mb-5 rounded-4 overflow-hidden">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
        <span><i class="bi bi-building-check text-warning me-2 fs-5"></i>Comptes Clients Hébergement (Engagements & Règlements Groupés)</span>
        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">{{ count($roomAccounts) }} dossier(s)</span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="small text-uppercase" style="background-color: #eff6ff; color: #1e40af;">
                    <tr>
                        <th class="ps-4 py-3">Chambre / Séjour</th>
                        <th class="text-end py-3">Hébergement</th>
                        <th class="text-end py-3">Extras</th>
                        <th class="text-end py-3">Engagement Total</th>
                        <th class="text-end py-3 text-success">Déjà Payé</th>
                        <th class="text-end py-3 text-danger">Reste à Payer</th>
                        <th class="text-center pe-4 py-3">Détails & Reçus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roomAccounts as $index => $account)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-primary fs-6">🚪 Chambre {{ $account['room']->number }}</div>
                                @if((int) ($account['days'] ?? 0) === 0)
                                    @php
                                        $hourlyCard = \Illuminate\Support\Facades\DB::table('magnetic_cards')
                                            ->where('room_id', $account['room']->id)
                                            ->where('stay_type', 'hourly')
                                            ->latest('id')
                                            ->first();

                                        $hCount = $hourlyCard ? max(1, (int) ($hourlyCard->duration_hours ?? 2)) : 2;
                                        $hDate  = $hourlyCard ? \Carbon\Carbon::parse($hourlyCard->created_at)->format('d/m/Y') : now()->format('d/m/Y');
                                        $hStart = $hourlyCard ? \Carbon\Carbon::parse($hourlyCard->created_at)->format('H\hi') : '';
                                        $hEnd   = ($hourlyCard && $hourlyCard->expires_at)
                                            ? \Carbon\Carbon::parse($hourlyCard->expires_at)->format('H\hi')
                                            : ($hourlyCard ? \Carbon\Carbon::parse($hourlyCard->created_at)->addHours($hCount)->format('H\hi') : '');
                                    @endphp
                                    <span class="badge bg-warning-subtle text-dark border border-warning rounded-pill px-2 fw-bold" style="font-size: 0.72rem;">
                                        ⏱️ Passage {{ $hCount }}h le {{ $hDate }}{{ $hStart && $hEnd ? " de {$hStart} à {$hEnd}" : '' }}
                                    </span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2" style="font-size: 0.72rem;">
                                        {{ strtoupper($account['room']->type) }} • {{ $account['days'] }} nuit(s)
                                    </span>
                                @endif
                            </td>


                            <td class="text-end small fw-semibold text-dark">{{ number_format($account['room_cost'], 0, ',', ' ') }} F</td>
                            <td class="text-end small fw-bold text-warning-emphasis">{{ number_format($account['resto_cost'], 0, ',', ' ') }} F</td>
                            <td class="text-end fw-bold text-dark fs-6">{{ number_format($account['total_engagement'], 0, ',', ' ') }} F</td>
                            <td class="text-end fw-bold text-success fs-6">{{ number_format($account['total_paid'], 0, ',', ' ') }} F</td>
                            <td class="text-end fw-bold fs-6 {{ $account['remaining'] > 0 ? 'text-danger' : 'text-success' }}">


                                           {{ number_format($account['remaining'], 0, ',', ' ') }} F
                            </td>
                            <td class="text-center pe-4 text-nowrap">
                                <button class="btn btn-sm btn-info text-white rounded-pill fw-bold px-3 shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#details-room-{{ $index }}">
                                    <i class="bi bi-eye-fill me-1"></i> Détails ({{ $account['transactions']->count() }})
                                </button>
                                <a href="{{ route('billing.room', $account['room']->id) }}" class="btn btn-sm btn-dark rounded-pill px-3 ms-1 shadow-sm" title="Voir la facture globale">
                                    <i class="bi bi-receipt"></i>
                                </a>

                            {{-- Bouton Facture Normalisée FNE + Partage Email / WhatsApp pour le séjour complet --}}
                                @if(!empty($account['fne_invoice']))
                                    
                                    @php
                                        $fneInv       = $account['fne_invoice'];
                                        $fneRef       = $fneInv->fne_reference ?: $fneInv->invoice_number;
                                        $fneAmountFmt = number_format((float) $fneInv->total_ttc, 0, ',', ' ') . ' F CFA';
                                        $clientPhone  = preg_replace('/\D+/', '', (string) ($fneInv->client_phone ?? ''));

                                        // Ajout automatique de l'indicatif Côte d'Ivoire (225) si numéro à 10 chiffres (ex: 0708091011)
                                        if ($clientPhone !== '' && strlen($clientPhone) === 10) {
                                            $clientPhone = '225' . $clientPhone;
                                        }

                                        $waMessage = "Bonjour {$fneInv->client_name},\n"
                                                . "Votre Facture Normalisée FNE ({$fneRef}) d'un montant de {$fneAmountFmt} TTC a été émise pour votre séjour ({$account['room']->number}).";

                                        $waParams = ['text' => $waMessage];
                                        if ($clientPhone !== '' && strlen($clientPhone) >= 11) {
                                            $waParams['phone'] = $clientPhone;
                                        }
                                        $waFullUrl = 'https://whatsapp.com?' . http_build_query($waParams);
                                    @endphp


                                    <a href="{{ route('billing.pdf', $fneInv->id) }}" target="_blank"
                                       class="btn btn-sm btn-success rounded-pill px-3 ms-1 fw-bold shadow-sm"
                                       title="Imprimer la Facture Normalisée DGI ({{ $fneRef }})">
                                        <i class="bi bi-qr-code me-1"></i> PDF FNE
                                    </a>

                                    {{-- Bouton Envoi Email PDF FNE --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary rounded-pill px-2 ms-1 shadow-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#shareEmailModal"
                                            data-doc-type="fne_invoice"
                                            data-invoice-id="{{ $fneInv->id }}"
                                            data-doc-label="Facture FNE {{ $fneRef }}"
                                            data-recipient-name="{{ $fneInv->client_name }}"
                                            data-recipient-email="{{ $fneInv->client_email ?? '' }}"
                                            title="Envoyer la facture FNE par Email (PDF joint)">
                                        <i class="bi bi-envelope-fill"></i>
                                    </button>

                                    {{-- Bouton Partage WhatsApp --}}
                                                                        {{-- Bouton Partage WhatsApp --}}
                                    <button type="button"
                                            onclick="window.open('{{ $waFullUrl }}', '_blank', 'noopener,noreferrer')"
                                            class="btn btn-sm btn-outline-success rounded-pill px-2 ms-1 shadow-sm"
                                            title="Partager la facture sur WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </button>

                                @elseif($account['transactions']->isNotEmpty())
                                    @php $lastTrx = $account['transactions']->first(); @endphp
                                    <button type="button"
                                            class="btn btn-sm btn-outline-success rounded-pill px-3 ms-1 fw-bold shadow-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#issueFneModal"
                                            data-billing-id="{{ $lastTrx->id }}"
                                            data-receipt-number="Séjour Ch. {{ $account['room']->number }}"
                                            data-amount="{{ number_format($account['total_paid'], 0, ',', ' ') }}"
                                            data-default-client="{{ $account['client_name'] ?? 'Client Chambre ' . $account['room']->number }}">
                                        <i class="bi bi-qr-code-scan me-1"></i> FNE
                                    </button>
                                @endif

                            </td>

                        </tr>

                        <!-- LIGNE DÉPLIABLE AVEC LE DÉTAIL DES COMMANDES RESTO ET DES REÇUS -->
                        <tr class="collapse" id="details-room-{{ $index }}" style="background-color: #f8fafc;">
                            <td colspan="7" class="p-4 border-bottom border-primary-subtle">
                                <div class="row g-3">
                                    <!-- Détail des reçus encaissés -->
                                    <div class="col-md-7">
                                        <div class="p-3 bg-white rounded-4 border border-success-subtle shadow-sm">
                                            <h6 class="fw-bold small text-uppercase text-success mb-2">
                                                <i class="bi bi-check2-circle me-1 fs-6"></i>Historique des Versements / Reçus
                                            </h6>
                                            <ul class="list-group list-group-flush">
                                                @foreach($account['transactions'] as $trx)
                                                    <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 small">
                                                        <div>
                                                            <span class="badge bg-primary text-white me-1">{{ $trx->receipt_number }}</span>
                                                            <span class="text-muted">{{ $trx->created_at->format('d/m/Y H:i') }}</span>
                                                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle ms-1">{{ strtoupper($trx->payment_method) }}</span>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <span class="fw-bold text-success fs-6 me-1">{{ number_format($trx->amount_paid, 0, ',', ' ') }} F</span>

                                                            {{-- Reçu interne --}}
                                                            <a href="{{ route('billing.print', $trx->id) }}" target="_blank" class="btn btn-sm btn-primary rounded-pill py-0 px-2" title="Imprimer ce reçu">
                                                                <i class="bi bi-printer-fill"></i>
                                                            </a>

                                                            {{-- Partage WhatsApp du reçu --}}
                                                            @php
                                                                $rxWaText = rawurlencode("Bonjour,\nVoici votre reçu de paiement *{$trx->receipt_number}* de *" . number_format((float)$trx->amount_paid, 0, ',', ' ') . " F CFA* (" . strtoupper($trx->payment_method) . ") auprès de *" . ($hotelSetting?->hotel_name ?? 'notre établissement') . "*.\nLien reçu : " . route('billing.print', $trx->id));
                                                            @endphp
                                                            <a href="https://wa.me{{ $rxWaText }}" target="_blank"
                                                            class="btn btn-sm rounded-pill py-0 px-2 text-white"
                                                            style="background-color: #25D366;"
                                                            title="Envoyer ce reçu via WhatsApp">
                                                                <i class="bi bi-whatsapp"></i>
                                                            </a>

                                                            {{-- Envoi Email PDF du reçu --}}
                                                            <button type="button"
                                                                    class="btn btn-sm btn-outline-primary rounded-pill py-0 px-2 open-share-email"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#shareEmailModal"
                                                                    data-doc-type="receipt"
                                                                    data-billing-id="{{ $trx->id }}"
                                                                    data-doc-label="Reçu {{ $trx->receipt_number }}"
                                                                    data-client-name="{{ $account['client_name'] ?? 'Client Chambre ' . $account['room']->number }}"
                                                                    data-client-email=""
                                                                    title="Envoyer ce reçu PDF par Email">
                                                                <i class="bi bi-envelope-fill"></i>
                                                            </button>

                                                            {{-- Facture Normalisée FNE (DGI) sur ce versement --}}
                                                            @if($trx->invoice_id && $trx->invoice)
                                                                <a href="{{ route('billing.pdf', $trx->invoice_id) }}" target="_blank"
                                                                class="btn btn-sm btn-success rounded-pill py-0 px-2 fw-bold"
                                                                title="Imprimer la Facture Normalisée DGI ({{ $trx->invoice->fne_reference ?? 'En cours' }})">
                                                                    <i class="bi bi-qr-code me-1"></i> PDF FNE
                                                                </a>
                                                            @else
                                                                <button type="button"
                                                                        class="btn btn-sm btn-outline-dark rounded-pill py-0 px-2 fw-bold"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#issueFneModal"
                                                                        data-billing-id="{{ $trx->id }}"
                                                                        data-receipt-number="{{ $trx->receipt_number }}"
                                                                        data-amount="{{ number_format($trx->amount_paid, 0, ',', ' ') }}"
                                                                        data-default-client="Client Chambre {{ $account['room']->number }}"
                                                                        title="Émettre une Facture Normalisée DGI pour ce versement">
                                                                    <i class="bi bi-file-earmark-check text-success me-1"></i> FNE
                                                                </button>
                                                            @endif

                                                            @role('Admin')
                                                            <form action="{{ route('billing.payments.destroy', $trx->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce reçu ?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill py-0 px-2" title="Supprimer">
                                                                    <i class="bi bi-trash-fill"></i>
                                                                </button>
                                                            </form>
                                                            @endrole
                                                        </div>
                                                    </li>
                                                @endforeach


                                            </ul>
                                        </div>
                                    </div>

                                    <!-- Détail des consommations restaurant liées -->
                                    <!-- Détail complet des Extras liés (Resto, Pressing, Lavage Auto, Spectacles) -->
                                    <!-- Détail complet des Extras liés (Resto, Pressing, Lavage Auto, Salles Pro & Spectacles) -->
                                                                        <div class="col-md-5">
                                        <div class="p-3 bg-white rounded-4 border border-warning-subtle shadow-sm h-100">
                                            <h6 class="fw-bold small text-uppercase text-warning-emphasis mb-2">
                                                <i class="bi bi-stars text-warning me-1 fs-6"></i>Extras Liés (Resto, Pressing, Auto, Salles & Spectacles)
                                            </h6>

                                            @php
                                                $hasOrders     = isset($account['orders']) && $account['orders']->count() > 0;
                                                $hasServices   = isset($account['extra_services']) && $account['extra_services']->count() > 0;
                                                $hasActivities = isset($account['activities']) && $account['activities']->count() > 0;
                                                $hasSpaces     = isset($account['space_bookings']) && $account['space_bookings']->count() > 0;
                                                $hasShows      = isset($account['show_bookings']) && $account['show_bookings']->count() > 0;
                                                $hasOthers     = isset($account['other_billings']) && $account['other_billings']->count() > 0;
                                            @endphp

                                            @if($hasOrders || $hasServices || $hasActivities || $hasSpaces || $hasShows || $hasOthers)
                                                <ul class="list-group list-group-flush">
                                                    @if($hasOrders)
                                                        @foreach($account['orders'] as $ord)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 small">
                                                                <div>
                                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning me-1">🍽️ RESTO</span>
                                                                    <span class="fw-semibold text-dark">Commande #{{ $ord->id }}</span>
                                                                    <small class="text-muted">({{ $ord->created_at->format('d/m H:i') }})</small>
                                                                </div>
                                                                <span class="fw-bold text-warning-emphasis">{{ number_format($ord->total_amount, 0, ',', ' ') }} F</span>
                                                            </li>
                                                        @endforeach
                                                    @endif

                                                    @if($hasServices)
                                                        @foreach($account['extra_services'] as $srv)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 small">
                                                                <div>
                                                                    @if($srv->category === 'pressing')
                                                                        <span class="badge text-white me-1" style="background-color: #0891b2;">👔 PRESSING</span>
                                                                    @else
                                                                        <span class="badge text-white me-1" style="background-color: #4f46e5;">🚗 AUTO</span>
                                                                    @endif
                                                                    <span class="fw-semibold text-dark">{{ $srv->service_name }} (×{{ $srv->quantity }})</span>
                                                                </div>
                                                                <span class="fw-bold text-primary">{{ number_format($srv->total_amount, 0, ',', ' ') }} F</span>
                                                            </li>
                                                        @endforeach
                                                    @endif

                                                    @if($hasSpaces)
                                                        @foreach($account['space_bookings'] as $sp)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 small">
                                                                <div>
                                                                    @if($sp->space_category === 'coworking')
                                                                        <span class="badge text-white me-1" style="background-color: #059669;">💻 COWORKING</span>
                                                                    @elseif($sp->space_category === 'seminaire')
                                                                        <span class="badge text-white me-1" style="background-color: #7c3aed;">🎤 SÉMINAIRE</span>
                                                                    @else
                                                                        <span class="badge text-white me-1" style="background-color: #2563eb;">🤝 RÉUNION</span>
                                                                    @endif
                                                                    <span class="fw-semibold text-dark">{{ $sp->space_name }}</span>
                                                                    <small class="text-muted">({{ \Carbon\Carbon::parse($sp->booking_date)->format('d/m') }} {{ substr($sp->start_time, 0, 5) }}-{{ substr($sp->end_time, 0, 5) }})</small>
                                                                </div>
                                                                <span class="fw-bold" style="color: #4338ca;">{{ number_format($sp->total_amount, 0, ',', ' ') }} F</span>
                                                            </li>
                                                        @endforeach
                                                    @endif

                                                    @if($hasShows)
                                                        @foreach($account['show_bookings'] as $shw)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 small">
                                                                <div>
                                                                    <span class="badge text-white me-1" style="background-color: #db2777;">🎟️ SPECTACLE</span>
                                                                    <span class="fw-semibold text-dark">{{ $shw->event_title ?? 'Concert / Spectacle' }} ({{ strtoupper($shw->ticket_type) }})</span>
                                                                    @if(!empty($shw->seat_number))
                                                                        <small class="text-muted">• Place {{ $shw->seat_number }}</small>
                                                                    @endif
                                                                </div>
                                                                <span class="fw-bold" style="color: #be185d;">{{ number_format($shw->amount_paid, 0, ',', ' ') }} F</span>
                                                            </li>
                                                        @endforeach
                                                    @endif

                                                    @if($hasActivities)
                                                        @foreach($account['activities'] as $act)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 small">
                                                                <div>
                                                                    <span class="badge bg-primary-subtle text-primary border border-primary me-1">🏊 ACTIVITÉ</span>
                                                                    <span class="fw-semibold text-dark">{{ $act->activity_name ?? ucfirst($act->activity_type ?? 'Prestation') }}</span>
                                                                </div>
                                                                <span class="fw-bold text-primary">{{ number_format($act->total_amount, 0, ',', ' ') }} F</span>
                                                            </li>
                                                        @endforeach
                                                    @endif

                                                    @if($hasOthers)
                                                        @foreach($account['other_billings'] as $other)
                                                            @if(!in_array($other->service_type, ['pressing', 'car_wash', 'seminaire', 'coworking']))
                                                                <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 small">
                                                                    <div>
                                                                        @if($other->service_type === 'show_ticket')
                                                                            <span class="badge text-white me-1" style="background-color: #db2777;">🎟️ SPECTACLE</span>
                                                                        @else
                                                                            <span class="badge bg-secondary text-white me-1">✨ {{ strtoupper($other->service_type) }}</span>
                                                                        @endif
                                                                        <span class="fw-semibold text-dark">Reçu {{ $other->receipt_number }}</span>
                                                                    </div>
                                                                    <span class="fw-bold text-danger">{{ number_format($other->amount_paid, 0, ',', ' ') }} F</span>
                                                                </li>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                </ul>
                                            @else
                                                <div class="text-muted small py-2">Aucun extra (restaurant, pressing, lavage, salle ou spectacle) imputé à cette chambre.</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">Aucun dossier chambre enregistré sur cette période.</td>
                        </tr>
                    @endforelse
                </tbody>

                <!-- PIED DE TABLEAU AVEC TOTAUX GÉNÉRAUX -->
                @if(count($roomAccounts) > 0)
                    <tfoot style="background-color: #e2e8f0;" class="border-top border-primary border-2">
                        <tr class="fw-bold align-middle">
                            <td class="ps-4 py-3 text-uppercase small text-primary">
                                <i class="bi bi-calculator-fill me-1"></i> Totaux Hébergement :
                            </td>
                            <td class="text-end small text-dark">{{ number_format($sumRoomCost, 0, ',', ' ') }} F</td>
                            <td class="text-end small text-warning-emphasis">{{ number_format($sumRestoCost, 0, ',', ' ') }} F</td>
                            <td class="text-end text-dark fs-6">{{ number_format($sumEngagement, 0, ',', ' ') }} F</td>
                            <td class="text-end text-success fs-6">{{ number_format($sumAlreadyPaid, 0, ',', ' ') }} F</td>
                            <td class="text-end text-danger fs-6">{{ number_format($sumRemaining, 0, ',', ' ') }} F</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- RUBRIQUE : RÉSERVATIONS & ARRHES -->
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-header text-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2" style="background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);">
            <div>
                <div class="fw-bold d-flex align-items-center">
                    <i class="bi bi-building-check text-white me-2 fs-5"></i>
                    <span>Réservations & Arrhes (Engagements Futurs)</span>
                </div>
                <div class="small text-white-50 mb-0">
                    Suivi des acomptes encaissés d'avance et des soldes restants avant l'arrivée des clients.
                </div>
            </div>
            <div class="d-flex gap-2">
                <span class="badge bg-white text-success px-3 py-2 rounded-pill shadow-sm">
                    Total Arrhes : <strong>{{ number_format(collect($reservationAccounts)->sum('deposit_paid'), 0, ',', ' ') }} F</strong>
                </span>
                <span class="badge bg-white text-danger px-3 py-2 rounded-pill shadow-sm">
                    Reste à encaisser : <strong>{{ number_format(collect($reservationAccounts)->sum('remaining'), 0, ',', ' ') }} F</strong>
                </span>
            </div>
        </div>


    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="ps-4">Client</th>
                        <th>Chambre & Période</th>
                        <th class="text-end">Total Séjour</th>
                        <th class="text-end">Arrhes Reçues</th>
                        <th class="text-end">Reste à Payer</th>
                        <th class="text-center">Statut</th>
                        <th class="text-end pe-4">Reçu Officiel</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservationAccounts as $acc)
                        @php
                            $res = $acc['reservation'];
                            $firstReceipt = $acc['billings']->first();
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $res->customer->full_name }}</div>
                                <div class="small text-muted">{{ $res->customer->phone }}</div>
                            </td>
                            <td>
                                <span class="badge bg-primary">Ch. {{ $res->room->number }}</span>
                                <span class="small text-muted ms-1">({{ $res->nights }} nuit{{ $res->nights > 1 ? 's' : '' }})</span>
                                <div class="small text-muted mt-1">
                                    Du {{ $res->check_in_date->format('d/m/Y') }} au {{ $res->check_out_date->format('d/m/Y') }}
                                </div>
                            </td>
                            <td class="text-end fw-semibold text-dark">
                                {{ number_format($acc['total_amount'], 0, ',', ' ') }} F
                            </td>
                            <td class="text-end fw-bold text-success">
                                {{ number_format($acc['deposit_paid'], 0, ',', ' ') }} F
                            </td>
                            <td class="text-end fw-bold {{ $acc['remaining'] > 0 ? 'text-danger' : 'text-muted' }}">
                                {{ number_format($acc['remaining'], 0, ',', ' ') }} F
                            </td>
                            <td class="text-center">
                                @if($acc['remaining'] == 0)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3">Soldée</span>
                                @elseif($acc['deposit_paid'] > 0)
                                    <span class="badge bg-info-subtle text-info rounded-pill px-3">Arrhes versées</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Sans acompte</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                @if($firstReceipt)
                                    <a href="{{ route('billing.print', $firstReceipt->id) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3" title="Imprimer le reçu d'arrhes">
                                        <i class="bi bi-printer me-1"></i> {{ $firstReceipt->receipt_number }}
                                    </a>
                                @else
                                    <span class="text-muted small">Aucun versement</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">
                                Aucune réservation en attente d'arrivée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- ===================================================================== -->
<!-- 4. BLOC 2 : VENTES DIRECTES REGROUPÉES PAR SERVICE                    -->
<!-- ===================================================================== -->
@php
    $groupedDirect = $directTransactions->groupBy('service_type');

    $serviceGroups = [
        'restaurant' => [
            'label' => '🍽️ Restauration & Bar Piscine',
            'badge' => 'bg-warning text-dark',
            'bg'    => '#fffbeb',
            'color' => '#92400e',
        ],
        'pressing' => [
            'label' => '👔 Pressing & Blanchisserie',
            'badge' => 'text-white',
            'style' => 'background-color: #0891b2;',
            'bg'    => '#ecfeff',
            'color' => '#155e75',
        ],
        'car_wash' => [
            'label' => '🚗 Lavage Auto',
            'badge' => 'bg-primary text-white',
            'bg'    => '#eff6ff',
            'color' => '#1e40af',
        ],
        'show_ticket' => [
            'label' => '🎟️ Billetterie & Spectacles',
            'badge' => 'bg-danger text-white',
            'bg'    => '#fef2f2',
            'color' => '#991b1b',
        ],
        // --- NOUVELLES ACTIVITÉS & SERVICES ANNEXES ---
        'piscine' => [
            'label' => '🏊 Pass Piscine & Transats',
            'badge' => 'bg-info text-dark',
            'bg'    => '#f0f9ff',
            'color' => '#0369a1',
        ],
        'spa' => [
            'label' => '💆 Spa & Bien-être',
            'badge' => 'text-white',
            'style' => 'background-color: #7c3aed;',
            'bg'    => '#f5f3ff',
            'color' => '#5b21b6',
        ],
        'coworking' => [
            'label' => '💻 Coworking & Day-Use',
            'badge' => 'bg-success text-white',
            'bg'    => '#ecfdf5',
            'color' => '#065f46',
        ],
        'seminaire' => [
            'label' => '🏢 Salles de Séminaire',
            'badge' => 'bg-dark text-white',
            'bg'    => '#f8fafc',
            'color' => '#1e293b',
        ],
        'navette' => [
            'label' => '🚐 Navettes & Location Véhicules',
            'badge' => 'text-white',
            'style' => 'background-color: #ea580c;',
            'bg'    => '#fff7ed',
            'color' => '#9a3412',
        ],
        'boutique' => [
            'label' => '🛍️ Boutique & Divers',
            'badge' => 'bg-secondary text-white',
            'bg'    => '#f1f5f9',
            'color' => '#334155',
        ],
    ];
@endphp


<div class="card shadow border-0 rounded-4 overflow-hidden">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
        <span><i class="bi bi-wallet2 text-warning me-2 fs-5"></i>Encaissements Directs Comptoir Regroupés par Service</span>
        <span class="badge bg-white text-success rounded-pill px-3 py-1 fw-bold">{{ $directTransactions->count() }} reçu(s)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="small text-uppercase" style="background-color: #ecfdf5; color: #065f46;">
                    <tr>
                        <th class="ps-4 py-3">N° Reçu</th>
                        <th class="py-3">Date & Heure</th>
                        <th class="py-3">Service</th>
                        <th class="py-3">Origine</th>
                        <th class="py-3">Mode</th>
                        <th class="text-end py-3">Total Prestation</th>
                        <th class="text-end py-3 text-success">Somme Perçue</th>
                        <th class="text-end py-3 text-danger">Reste à Payer</th>
                        <th class="text-center pe-4 py-3">Action</th>
                    </tr>
                </thead>
                 <tbody>
                    @php
                        $grandTotalAmount = 0;
                        $grandTotalPaid   = 0;
                        $grandTotalDue    = 0;
                    @endphp

                    @forelse($serviceGroups as $typeKey => $meta)
                        @php $items = $groupedDirect->get($typeKey, collect()); @endphp
                        @if($items->count() > 0)
                            @php
                                $subTotalAmount = 0;
                                $subTotalPaid   = 0;
                                $subTotalDue    = 0;
                                $seenBookingIds = [];

                                $enrichedItems = $items->map(function ($billing) use (&$subTotalAmount, &$subTotalPaid, &$subTotalDue, &$seenBookingIds) {
                                    $itemPaid  = (float) $billing->amount_paid;
                                    $itemTotal = $itemPaid;
                                    $itemDue   = 0;
                                    $origin    = 'Client Comptoir';
                                    $countInGroupTotal = true;

                                    // 1. Cas Conférence / Séminaire / Coworking
                                    if (in_array($billing->service_type, ['coworking', 'seminaire', 'reunion', 'conference'])) {
                                        $sb = null;

                                        if (!empty($billing->space_booking_id)) {
                                            $sb = \Illuminate\Support\Facades\DB::table('space_bookings')
                                                ->join('conference_spaces', 'space_bookings.space_id', '=', 'conference_spaces.id')
                                                ->where('space_bookings.id', $billing->space_booking_id)
                                                ->select('space_bookings.*', 'conference_spaces.name as space_name')
                                                ->first();
                                        }

                                        // Secours pour les anciens reçus sans space_booking_id
                                        if (!$sb) {
                                            $sb = \Illuminate\Support\Facades\DB::table('space_bookings')
                                                ->join('conference_spaces', 'space_bookings.space_id', '=', 'conference_spaces.id')
                                                ->whereNull('space_bookings.room_id')
                                                ->where('space_bookings.amount_paid', $itemPaid)
                                                ->whereDate('space_bookings.created_at', \Carbon\Carbon::parse($billing->created_at)->toDateString())
                                                ->select('space_bookings.*', 'conference_spaces.name as space_name')
                                                ->first();
                                        }

                                        if ($sb) {
                                            $itemTotal = (float) $sb->total_amount;
                                            $itemDue   = max(0, $itemTotal - (float) $sb->amount_paid);
                                            $origin    = ($sb->space_name ?? 'Espace') . ' (' . $sb->client_name . ')';

                                            // Évite de compter 2 fois le total prestation dans le sous-total s'il y a 2 reçus pour la même salle
                                            if (in_array($sb->id, $seenBookingIds)) {
                                                $countInGroupTotal = false;
                                            } else {
                                                $seenBookingIds[] = $sb->id;
                                            }
                                        }
                                    }
                                    // 2. Cas Commande Restaurant
                                    elseif ($billing->service_type === 'restaurant' && $billing->order) {
                                        $itemTotal = (float) ($billing->order->total_amount ?? $itemPaid);
                                        $itemDue   = max(0, $itemTotal - (float) ($billing->order->amount_paid ?? $itemPaid));
                                        $origin    = 'Table n° ' . ($billing->order->restaurantTable->number ?? 'Comptoir');
                                    }
                                    // 3. Cas Spectacle
                                    elseif ($billing->service_type === 'show_ticket' && $billing->eventTicket && $billing->eventTicket->event) {
                                        $origin = $billing->eventTicket->event->title;
                                    }
                                    // 4. Cas Pressing / Lavage Auto
                                    elseif ($billing->service_type === 'pressing') {
                                        $origin = 'Client Pressing Externe';
                                    }
                                    elseif ($billing->service_type === 'car_wash') {
                                        $origin = 'Client Lavage Auto Externe';
                                    }

                                    if ($countInGroupTotal) {
                                        $subTotalAmount += $itemTotal;
                                        $subTotalDue    += $itemDue;
                                    }
                                    $subTotalPaid += $itemPaid;

                                    $billing->calc_total  = $itemTotal;
                                    $billing->calc_paid   = $itemPaid;
                                    $billing->calc_due    = $itemDue;
                                    $billing->calc_origin = $origin;

                                    return $billing;
                                });

                                $grandTotalAmount += $subTotalAmount;
                                $grandTotalPaid   += $subTotalPaid;
                                $grandTotalDue    += $subTotalDue;
                            @endphp

                            <!-- En-tête de groupe par service -->
                            <tr style="background-color: {{ $meta['bg'] }};">
                                <td colspan="5" class="ps-4 py-2 fw-bold text-uppercase small" style="color: {{ $meta['color'] }};">
                                    {{ $meta['label'] }} <span class="badge bg-white text-dark border ms-1">{{ $items->count() }} reçu(s)</span>
                                </td>
                                <td class="text-end fw-bold small text-dark">
                                    {{ number_format($subTotalAmount, 0, ',', ' ') }} F
                                </td>
                                <td class="text-end fw-bold small" style="color: {{ $meta['color'] }};">
                                    {{ number_format($subTotalPaid, 0, ',', ' ') }} F
                                </td>
                                <td class="text-end fw-bold small {{ $subTotalDue > 0 ? 'text-danger' : 'text-muted' }}">
                                    {{ number_format($subTotalDue, 0, ',', ' ') }} F
                                </td>
                                <td></td>
                            </tr>

                            <!-- Lignes des reçus du service -->
                            @foreach($enrichedItems as $billing)
                                <tr>
                                    <td class="ps-4 fw-bold text-primary">{{ $billing->receipt_number }}</td>
                                    <td class="small">{{ $billing->created_at ? $billing->created_at->format('d/m/Y H:i') : '---' }}</td>
                                    <td>
                                        <span class="badge {{ $meta['badge'] }} rounded-pill px-3" {!! isset($meta['style']) ? 'style="'.$meta['style'].'"' : '' !!}>
                                            {{ strtoupper($typeKey === 'car_wash' ? 'LAVAGE AUTO' : ($typeKey === 'show_ticket' ? 'SPECTACLE' : $typeKey)) }}
                                        </span>
                                    </td>
                                    <td class="small fw-semibold">
                                        {{ $billing->calc_origin }}
                                    </td>
                                    <td><span class="badge bg-dark text-white rounded-pill px-2">{{ strtoupper($billing->payment_method) }}</span></td>
                                    <td class="text-end fw-semibold text-dark">{{ number_format($billing->calc_total, 0, ',', ' ') }} F</td>
                                    <td class="text-end fw-bold text-success fs-6">{{ number_format($billing->calc_paid, 0, ',', ' ') }} F</td>
                                    <td class="text-end fw-bold {{ $billing->calc_due > 0 ? 'text-danger' : 'text-muted' }}">
                                        {{ number_format($billing->calc_due, 0, ',', ' ') }} F
                                    </td>
                                    <td class="text-center pe-4 text-nowrap">
                                        {{-- 1. Reçu interne classique --}}
                                        <a href="{{ route('billing.print', $billing->id) }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm" title="Imprimer le reçu interne">
                                            <i class="bi bi-printer-fill me-1"></i> Reçu
                                        </a>

                                        {{-- 1 bis. Archives & Réimpression de la planche de Billets QR Code --}}
                                        @if($billing->service_type === 'show_ticket')
                                            <a href="{{ route('public.ticket.receipt', ['billing' => $billing->id, 'from' => 'staff']) }}"
                                            target="_blank"
                                            class="btn btn-sm btn-warning text-dark rounded-pill px-3 ms-1 fw-bold shadow-sm"
                                            title="Consulter et réimprimer tous les billets QR Code associés">
                                                <i class="bi bi-ticket-perforated-fill me-1"></i> Billets
                                            </a>
                                        @endif

                                        {{-- 2. Option Facture Normalisée FNE (DGI) --}}
                                        @if($billing->invoice_id && $billing->invoice)
                                            <a href="{{ route('billing.pdf', $billing->invoice_id) }}" target="_blank"
                                            class="btn btn-sm btn-success rounded-pill px-3 ms-1 fw-bold shadow-sm"
                                            title="Imprimer la Facture Normalisée DGI ({{ $billing->invoice->fne_reference ?? 'En cours' }})">
                                                <i class="bi bi-qr-code me-1"></i> PDF FNE
                                            </a>
                                        @else
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-dark rounded-pill px-3 ms-1 fw-bold shadow-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#issueFneModal"
                                                    data-billing-id="{{ $billing->id }}"
                                                    data-receipt-number="{{ $billing->receipt_number }}"
                                                    data-amount="{{ number_format($billing->calc_paid, 0, ',', ' ') }}"
                                                    data-default-client="{{ $billing->calc_origin }}"
                                                    title="Émettre une Facture Normalisée DGI à la demande du client">
                                                <i class="bi bi-file-earmark-check me-1 text-success"></i> Facture FNE
                                            </button>
                                        @endif

                                        @role('Admin')
                                        <form action="{{ route('billing.payments.destroy', $billing->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce reçu ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 ms-1" title="Supprimer">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                        @endrole
                                    </td>
                                </tr>
                            @endforeach

                        @endif
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                                Aucun encaissement direct enregistré sur cette période.
                            </td>
                        </tr>
                    @endforelse
                </tbody>


                @if($directTransactions->count() > 0)
                    <tfoot style="background-color: #d1fae5;" class="border-top border-success border-2">
                        <tr class="fw-bold align-middle">
                            <td colspan="5" class="ps-4 py-3 text-uppercase small text-success">
                                <i class="bi bi-calculator-fill me-1"></i> Total Encaissements Directs Comptoir :
                            </td>
                            <td class="text-end text-dark fs-6">{{ number_format($grandTotalAmount, 0, ',', ' ') }} F</td>
                            <td class="text-end text-success fs-6">{{ number_format($sumDirect ?? $grandTotalPaid, 0, ',', ' ') }} F</td>
                            <td class="text-end {{ $grandTotalDue > 0 ? 'text-danger' : 'text-muted' }} fs-6">{{ number_format($grandTotalDue, 0, ',', ' ') }} F</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>


<!-- SCRIPT D'IMPRESSION AUTOMATIQUE APRÈS VALIDATION -->
@if(session('print_billing_id'))
<script>
    window.addEventListener('load', function() {
        window.open("{{ route('billing.print', session('print_billing_id')) }}", "_blank");
    });
</script>
@endif
@if(session('print_fne_id'))
<script>
    window.addEventListener('load', function() {
        window.open("{{ route('billing.pdf', session('print_fne_id')) }}", "_blank");
    });
</script>
@endif

<!-- MODALE : ÉMETTRE UNE FACTURE NORMALISÉE FNE (À LA DEMANDE DU CLIENT) -->
<div class="modal fade" id="issueFneModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="issueFneForm" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header text-white rounded-top-4" style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-qr-code-scan text-warning me-2"></i>Émettre une Facture Normalisée (FNE - DGI)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-light border d-flex justify-content-between align-items-center mb-3">
                    <span>Reçu n° <strong id="fneModalReceipt" class="text-primary"></strong></span>
                    <span class="fw-bold text-success fs-6"><span id="fneModalAmount"></span> F CFA</span>
                </div>

                <div class="mb-3">
                    <label for="fneClientName" class="form-label fw-bold small text-uppercase">Nom du Client ou de l'Entreprise *</label>
                    <input type="text" name="client_name" id="fneClientName" class="form-control fw-bold" required
                           placeholder="Ex: Kouassi Jean ou SOCIÉTÉ IVOIRIENNE...">
                </div>

                <div class="mb-3">
                    <label for="fneClientNcc" class="form-label fw-bold small text-uppercase">
                        NCC Client <span class="text-muted fw-normal">(Obligatoire uniquement si Entreprise / B2B)</span>
                    </label>
                    <input type="text" name="client_ncc" id="fneClientNcc" class="form-control font-monospace"
                           placeholder="Laisser vide pour un particulier (B2C) • Ex: 0912345 M">
                </div>

                <div class="row g-2">
                    <div class="col-md-6">
                        <label for="fneClientPhone" class="form-label fw-bold small text-uppercase">Téléphone (Optionnel)</label>
                        <input type="text" name="client_phone" id="fneClientPhone" class="form-control" placeholder="+225 07...">
                    </div>
                    <div class="col-md-6">
                        <label for="fneClientEmail" class="form-label fw-bold small text-uppercase">Email (Optionnel)</label>
                        <input type="email" name="client_email" id="fneClientEmail" class="form-control" placeholder="client@email.ci">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-patch-check-fill me-1"></i> Certifier & Générer FNE
                </button>
            </div>
        </form>
    </div>
</div>
<!-- MODALE : ENVOI PAR EMAIL AVEC PDF JOINT -->
<div class="modal fade" id="shareEmailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('documents.send_email') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <input type="hidden" name="document_type" id="shareDocType">
            <input type="hidden" name="invoice_id" id="shareInvoiceId">
            <input type="hidden" name="billing_id" id="shareBillingId">

            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-envelope-paper-fill text-warning me-2"></i>Envoyer par Email : <span id="shareDocBadge" class="badge bg-warning text-dark"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nom du destinataire</label>
                    <input type="text" name="recipient_name" id="shareRecipientName" class="form-control" placeholder="Ex: M. Kouassi Jean">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-primary">Adresse Email du client *</label>
                    <input type="email" name="recipient_email" id="shareRecipientEmail" class="form-control fw-bold" placeholder="client@exemple.ci" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small">Message d'accompagnement (Optionnel)</label>
                    <textarea name="custom_message" class="form-control" rows="2" placeholder="Ex: Merci pour votre séjour au Grand Hôtel Lagune Abidjan..."></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-send-fill me-1"></i> Envoyer le PDF
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const shareModal = document.getElementById('shareEmailModal');
    if (shareModal) {
        shareModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('shareDocType').value       = btn.getAttribute('data-doc-type') || 'receipt';
            document.getElementById('shareInvoiceId').value     = btn.getAttribute('data-invoice-id') || '';
            document.getElementById('shareBillingId').value     = btn.getAttribute('data-billing-id') || '';
            document.getElementById('shareDocBadge').textContent  = btn.getAttribute('data-doc-label') || '';
            document.getElementById('shareRecipientName').value = btn.getAttribute('data-client-name') || '';
            document.getElementById('shareRecipientEmail').value= btn.getAttribute('data-client-email') || '';
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fneModal = document.getElementById('issueFneModal');
    if (fneModal) {
        fneModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const billingId = btn.getAttribute('data-billing-id');
            const receiptNum = btn.getAttribute('data-receipt-number');
            const amount = btn.getAttribute('data-amount');
            const defaultClient = btn.getAttribute('data-default-client');

            document.getElementById('fneModalReceipt').textContent = receiptNum;
            document.getElementById('fneModalAmount').textContent = amount;
            document.getElementById('fneClientName').value = defaultClient || 'Client Comptoir';
            document.getElementById('fneClientNcc').value = '';
            document.getElementById('fneClientPhone').value = '';
            document.getElementById('fneClientEmail').value = '';
            document.getElementById('issueFneForm').action = `/billing/receipt/${billingId}/fne`;
        });
    }
});
</script>

@endsection
