@extends('layouts.app')

@section('title', 'Apporteurs d\'Affaires & Commissions - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="container-fluid py-3">
    <!-- En-tête -->
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-award-fill text-warning me-2"></i>Apporteurs d'Affaires & <span class="text-primary">Commissions</span>
            </h2>
            <p class="text-muted small mb-0">
                Suivi des OTA (Booking.com), agences de voyage, guides et chauffeurs avec décaissement groupé ou individuel lié à la caisse.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('expenses.index') }}" class="btn btn-outline-danger rounded-pill px-3 fw-semibold">
                <i class="bi bi-wallet2 me-1"></i> Dépenses & Caisse
            </a>
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#newReferrerModal">
                <i class="bi bi-person-plus-fill me-1"></i> Nouvel Apporteur
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>{{ session('error') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Cartes KPI -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Commissions en Attente (Dues)</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['total_pending'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Commissions Réglées ({{ $monthStart->translatedFormat('M Y') }})</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['total_paid_month'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Volume d'Affaires Apporté</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['business_volume'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Apporteurs Actifs</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['active_referrers'] }} <small class="fs-6 fw-normal">partenaire(s)</small></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- =============================================================== -->
        <!-- COLONNE GAUCHE (4/12) : ATTRIBUTION MANUELLE + ANNUAIRE          -->
        <!-- =============================================================== -->
        <div class="col-lg-4">
            <div class="card border-0 shadow rounded-4 overflow-hidden mb-4">
                <div class="card-header text-white py-3 px-4 fw-bold" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                    <i class="bi bi-calculator-fill text-warning me-2"></i>Attribuer une Commission
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('referrals.commissions.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Apporteur d'affaires *</label>
                            <select name="referrer_id" id="comReferrerSelect" class="form-select form-select-sm fw-bold" required>
                                <option value="" data-rate="10">-- Sélectionner un apporteur --</option>
                                @foreach($referrers as $ref)
                                    <option value="{{ $ref->id }}" data-rate="{{ $ref->default_commission_rate }}">
                                        {{ $ref->name }} ({{ strtoupper($ref->type) }} — {{ (float) $ref->default_commission_rate }}%)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Origine de l'affaire *</label>
                            <select name="source_type" id="comSourceType" class="form-select form-select-sm fw-semibold">
                                <option value="reservation">🛏️ Réservation de Chambre existante</option>
                                <option value="manual">📝 Saisie libre (Séminaire, Groupe, Événement)</option>
                            </select>
                        </div>

                        <div id="sourceReservationBox" class="mb-3">
                            <label class="form-label fw-bold small text-primary">Sélectionner la Réservation *</label>
                            <select name="reservation_id" id="comReservationSelect" class="form-select form-select-sm">
                                <option value="" data-amount="0">-- Choisir une réservation --</option>
                                @foreach($recentReservations as $res)
                                    <option value="{{ $res->id }}" data-amount="{{ $res->total_amount }}">
                                        RES-{{ str_pad($res->id, 5, '0', STR_PAD_LEFT) }} • Ch. {{ $res->room_number }} ({{ $res->client_name }}) — {{ number_format($res->total_amount, 0, ',', ' ') }} F
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="sourceManualBox" class="mb-3 d-none">
                            <label class="form-label fw-bold small">Libellé du dossier apporté *</label>
                            <input type="text" name="reference_label" class="form-control form-control-sm" placeholder="Ex: Séminaire ONG Soleil (15 pers.)">
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-7">
                                <label class="form-label fw-bold small">Montant Base (FCFA) *</label>
                                <input type="number" name="base_amount" id="comBaseAmount" min="1" step="any" class="form-control form-control-sm fw-bold" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label fw-bold small text-primary">Taux (%) *</label>
                                <input type="number" name="commission_rate" id="comRateInput" min="0.1" max="100" step="0.1" value="10" class="form-control form-control-sm fw-bold text-center" required>
                            </div>
                        </div>

                        <div class="p-2 rounded-3 border bg-warning-subtle text-dark small mb-4 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Commission calculée :</span>
                            <strong id="comPreviewAmount" class="fs-6 text-danger">0 F CFA</strong>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow">
                            <i class="bi bi-check2-circle me-1"></i> Enregistrer la Commission
                        </button>
                    </form>
                </div>
            </div>

            <!-- Annuaire rapide des apporteurs -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-dark text-white py-3 px-4 fw-bold small text-uppercase">
                    Annuaire des Apporteurs ({{ $referrers->count() }})
                </div>
                <div class="list-group list-group-flush small">
                    @forelse($referrers as $ref)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-dark">{{ $ref->name }}</div>
                                <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.65rem;">{{ $ref->type }}</span>
                                @if($ref->phone)
                                    <span class="text-muted ms-1">{{ $ref->phone }}</span>
                                @endif
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-danger">Dû : {{ number_format($ref->pending_sum, 0, ',', ' ') }} F</div>
                                <span class="badge bg-primary-subtle text-primary rounded-pill" style="font-size: 0.68rem;">
                                    Taux : {{ (float) $ref->default_commission_rate }}%
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">
                            Aucun apporteur enregistré pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- =============================================================== -->
        <!-- COLONNE DROITE (8/12) : RELEVÉ GROUPÉ MENSUEL + DÉTAIL          -->
        <!-- =============================================================== -->
        <div class="col-lg-8">

            <!-- 1. RELEVÉ MENSUEL GROUPÉ PAR APPORTEUR (PAIEMENT PAR LOT) -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header text-white py-3 px-4 d-flex justify-content-between flex-wrap align-items-center gap-2"
                     style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                    <div>
                        <h6 class="fw-bold mb-0 text-uppercase">
                            <i class="bi bi-calendar-check-fill text-warning me-2"></i>Relevé Mensuel Groupé par Apporteur
                        </h6>
                        <small class="text-white-50">Regroupement des commissions par partenaire pour règlement unique</small>
                    </div>
                    <form action="{{ route('referrals.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                        <input type="hidden" name="referrer_id" value="{{ $referrerFilter }}">
                        <label class="small fw-bold text-warning mb-0">Mois :</label>
                        <input type="month" name="month" value="{{ $selectedMonth }}" class="form-control form-control-sm fw-bold" onchange="this.form.submit()">
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Apporteur / OTA</th>
                                    <th class="text-center">Dossiers Dus</th>
                                    <th class="text-end">CA Apporté</th>
                                    <th class="text-end">Déjà Réglé</th>
                                    <th class="text-end">Reste à Payer</th>
                                    <th class="text-end pe-4">Règlement Groupé</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($referrers as $ref)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $ref->name }}</div>
                                            <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.65rem;">
                                                {{ $ref->type }} ({{ (float) $ref->default_commission_rate }}%)
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $ref->monthly_pending_count > 0 ? 'bg-warning text-dark' : 'bg-light text-muted border' }} rounded-pill px-2">
                                                {{ $ref->monthly_pending_count }} dossier(s)
                                            </span>
                                        </td>
                                        <td class="text-end text-nowrap">{{ number_format($ref->monthly_pending_base, 0, ',', ' ') }} F</td>
                                        <td class="text-end text-success fw-semibold text-nowrap">{{ number_format($ref->monthly_paid_sum, 0, ',', ' ') }} F</td>
                                        <td class="text-end fw-bold text-danger fs-6 text-nowrap">
                                            {{ number_format($ref->monthly_pending_sum, 0, ',', ' ') }} F
                                        </td>
                                        <td class="text-end pe-4 text-nowrap">
                                            @if($ref->monthly_pending_sum > 0)
                                                <form action="{{ route('referrals.referrers.pay_monthly', $ref->id) }}" method="POST"
                                                      class="d-inline-flex align-items-center gap-1"
                                                      onsubmit="return confirm('Confirmer le règlement groupé de {{ number_format($ref->monthly_pending_sum, 0, ',', ' ') }} F CFA à {{ $ref->name }} pour {{ $monthStart->translatedFormat('F Y') }} ?');">
                                                    @csrf
                                                    <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                                    <select name="payment_method" class="form-select form-select-sm py-0" style="width: 115px; font-size: 0.75rem;">
                                                        <option value="Virement" {{ $ref->type === 'ota' ? 'selected' : '' }}>🏦 Virement</option>
                                                        <option value="Espèces" {{ $ref->type !== 'ota' ? 'selected' : '' }}>💵 Espèces</option>
                                                        <option value="Wave">📱 Wave</option>
                                                        <option value="Orange Money">🟠 Orange</option>
                                                        <option value="MTN Money">🟡 MTN MoMo</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 py-0 fw-bold">
                                                        Solder le mois
                                                    </button>
                                                </form>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Soldé
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-3 text-muted">Aucun apporteur configuré.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 2. DÉTAIL & RÈGLEMENT INDIVIDUEL DES COMMISSIONS -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between flex-wrap align-items-center gap-2">
                    <h6 class="fw-bold mb-0 text-uppercase text-primary">
                        Détail & Règlement Individuel ({{ $commissions->count() }})
                    </h6>

                    <form action="{{ route('referrals.index') }}" method="GET" class="d-flex gap-2">
                        <input type="hidden" name="month" value="{{ $selectedMonth }}">
                        <select name="referrer_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Tous les apporteurs</option>
                            @foreach($referrers as $ref)
                                <option value="{{ $ref->id }}" {{ (string) $referrerFilter === (string) $ref->id ? 'selected' : '' }}>
                                    {{ $ref->name }}
                                </option>
                            @endforeach
                        </select>
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Tous les statuts</option>
                            <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>⏳ En attente de paiement</option>
                            <option value="paid" {{ $statusFilter === 'paid' ? 'selected' : '' }}>✅ Déjà réglées</option>
                            <option value="cancelled" {{ $statusFilter === 'cancelled' ? 'selected' : '' }}>❌ Annulées</option>
                        </select>
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Apporteur</th>
                                    <th>Dossier Apporté</th>
                                    <th class="text-end">Base</th>
                                    <th class="text-center">Taux</th>
                                    <th class="text-end">Commission</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-end pe-4">Règlement</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($commissions as $com)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $com->referrer_name }}</div>
                                            <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.65rem;">{{ $com->referrer_type }}</span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $com->reference_label }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                {{ \Carbon\Carbon::parse($com->created_at)->format('d/m/Y H:i') }}
                                            </div>
                                        </td>
                                        <td class="text-end text-nowrap">{{ number_format($com->base_amount, 0, ',', ' ') }} F</td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">{{ (float) $com->commission_rate }}%</span>
                                        </td>
                                        <td class="text-end fw-bold text-danger text-nowrap">
                                            {{ number_format($com->commission_amount, 0, ',', ' ') }} F
                                        </td>
                                        <td class="text-center text-nowrap">
                                            @if($com->status === 'paid')
                                                <span class="badge bg-success-subtle text-success rounded-pill px-2">✅ Payée</span>
                                                @if(!empty($com->expense_voucher))
                                                    <div class="text-muted font-monospace" style="font-size: 0.68rem;">{{ $com->expense_voucher }}</div>
                                                @endif
                                            @elseif($com->status === 'cancelled')
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2">Annulée</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2">⏳ Due</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4 text-nowrap">
                                            @if($com->status === 'pending')
                                                <form action="{{ route('referrals.commissions.pay', $com->id) }}" method="POST" class="d-inline-flex align-items-center gap-1"
                                                      onsubmit="return confirm('Confirmer le décaissement de cette commission ? Un bon de sortie sera créé dans la caisse.');">
                                                    @csrf
                                                    <select name="payment_method" class="form-select form-select-sm py-0" style="width: 110px; font-size: 0.75rem;">
                                                        <option value="Espèces">Espèces</option>
                                                        <option value="Wave">Wave</option>
                                                        <option value="Orange Money">Orange</option>
                                                        <option value="MTN Money">MTN</option>
                                                        <option value="Virement">Virement</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-2 py-0 fw-bold" title="Régler maintenant">
                                                        Payer
                                                    </button>
                                                </form>

                                                <form action="{{ route('referrals.commissions.cancel', $com->id) }}" method="POST" class="d-inline ms-1"
                                                      onsubmit="return confirm('Annuler cette commission ?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle px-2 py-0" title="Annuler">
                                                        &times;
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">{{ $com->payment_method ?? '—' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Aucune commission enregistrée sur cette sélection.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODALE : NOUVEL APPORTEUR D'AFFAIRES -->
<div class="modal fade" id="newReferrerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('referrals.referrers.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-person-plus-fill text-warning me-2"></i>Nouvel Apporteur / OTA
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nom de la Plateforme / Agence / Guide *</label>
                    <input type="text" name="name" class="form-control" placeholder="Ex: Booking.com, Expedia, Agence Ivoire Tourisme..." required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-7">
                        <label class="form-label fw-bold small">Catégorie *</label>
                        <select name="type" id="newRefTypeSelect" class="form-select" required
                                onchange="const rates={ota:15,agence:10,guide:10,chauffeur:5,rabatteur:5,partenaire:10}; document.getElementById('newRefRateInput').value = rates[this.value] ?? 10;">
                            <option value="ota">🌐 Site Web / OTA (Booking.com, Expedia...)</option>
                            <option value="agence" selected>🏢 Agence de Voyage</option>
                            <option value="guide">🧭 Guide Touristique</option>
                            <option value="chauffeur">🚕 Chauffeur / VTC / Taxi</option>
                            <option value="rabatteur">🤝 Apporteur / Rabatteur</option>
                            <option value="partenaire">💼 Partenaire Entreprise</option>
                        </select>
                    </div>
                    <div class="col-5">
                        <label class="form-label fw-bold small text-primary">Taux Commission (%) *</label>
                        <input type="number" name="default_commission_rate" id="newRefRateInput" value="10" min="0" max="100" step="0.5" class="form-control fw-bold text-center" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Téléphone / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" placeholder="+225 07 ...">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Email / Extranet</label>
                        <input type="email" name="email" class="form-control" placeholder="contact@partenaire.com">
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small">Notes / Conditions particulières</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Ex: Facturation mensuelle Booking.com par virement..."></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Enregistrer l'Apporteur</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const refSelect  = document.getElementById('comReferrerSelect');
    const sourceType = document.getElementById('comSourceType');
    const resBox     = document.getElementById('sourceReservationBox');
    const manBox     = document.getElementById('sourceManualBox');
    const resSelect  = document.getElementById('comReservationSelect');
    const baseInput  = document.getElementById('comBaseAmount');
    const rateInput  = document.getElementById('comRateInput');
    const previewAmt = document.getElementById('comPreviewAmount');

    function updateCommissionPreview() {
        const base = parseFloat(baseInput.value || '0');
        const rate = parseFloat(rateInput.value || '0');
        const com  = Math.round((base * rate) / 100);
        previewAmt.textContent = com.toLocaleString('fr-FR') + ' F CFA';
    }

    if (refSelect) {
        refSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            rateInput.value = opt.getAttribute('data-rate') || '10';
            updateCommissionPreview();
        });
    }

    if (sourceType) {
        sourceType.addEventListener('change', function () {
            if (this.value === 'reservation') {
                resBox.classList.remove('d-none');
                manBox.classList.add('d-none');
            } else {
                resBox.classList.add('d-none');
                manBox.classList.remove('d-none');
            }
        });
    }

    if (resSelect) {
        resSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            const amt = parseFloat(opt.getAttribute('data-amount') || '0');
            if (amt > 0) {
                baseInput.value = Math.round(amt);
                updateCommissionPreview();
            }
        });
    }

    if (baseInput) baseInput.addEventListener('input', updateCommissionPreview);
    if (rateInput) rateInput.addEventListener('input', updateCommissionPreview);
});
</script>
@endsection

