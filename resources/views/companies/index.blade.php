@extends('layouts.app')

@section('title', 'Comptes Entreprises & Facturation B2B - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="container-fluid py-3">
    <!-- En-tête -->
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-building-check text-primary me-2"></i>Comptes Entreprises & <span class="text-success">Facturation B2B</span>
            </h2>
            <p class="text-muted small mb-0">
                Tarifs négociés, plafonds d'encours (NCC DGI), relevés mensuels consolidés et encaissements sociétés.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reservations.index') }}" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
                <i class="bi bi-calendar-plus me-1"></i> Réservation B2B
            </a>
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#newCompanyModal">
                <i class="bi bi-building-add me-1"></i> Nouvelle Entreprise
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('success') }}</strong>
            @if(session('print_billing_id'))
                <a href="{{ route('billing.print', session('print_billing_id')) }}" target="_blank" class="btn btn-sm btn-light text-success fw-bold rounded-pill ms-2">
                    <i class="bi bi-printer-fill me-1"></i> Imprimer le Reçu
                </a>
            @endif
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
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Sociétés Partenaires</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['active_companies'] }} <small class="fs-6 fw-normal">compte(s)</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Encours Global à Facturer</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['global_unpaid'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Reste Dû ({{ $monthStart->translatedFormat('M Y') }})</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['monthly_unpaid_due'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Encaissé ({{ $monthStart->translatedFormat('M Y') }})</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['monthly_settled_sum'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLEAU 1 : RELEVÉ MENSUEL CONSOLIDÉ PAR ENTREPRISE -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header text-white py-3 px-4 d-flex justify-content-between flex-wrap align-items-center gap-2"
             style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
            <div>
                <h6 class="fw-bold mb-0 text-uppercase">
                    <i class="bi bi-file-earmark-spreadsheet-fill text-warning me-2"></i>Relevés Mensuels & Plafonds d'Encours B2B
                </h6>
                <small class="text-white-50">Édition du relevé consolidé et encaissement global par société</small>
            </div>
            <form action="{{ route('companies.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <label class="small fw-bold text-warning mb-0">Période :</label>
                <input type="month" name="month" value="{{ $selectedMonth }}" class="form-control form-control-sm fw-bold" onchange="this.form.submit()">
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Société / NCC</th>
                            <th class="text-center">Remise</th>
                            <th>Encours Global / Plafond</th>
                            <th class="text-center">Séjours (Mois)</th>
                            <th class="text-end">Reste Dû (Mois)</th>
                            <th class="text-end pe-4">Facturation & Règlement</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $comp)
                            @php
                                $limit = max(1, (float) $comp->credit_limit);
                                $ratio = min(100, round(($comp->total_unpaid_balance / $limit) * 100));
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark fs-6">{{ $comp->name }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        @if($comp->tax_id) <span class="font-monospace text-primary fw-bold">NCC: {{ $comp->tax_id }}</span> • @endif
                                        {{ $comp->phone ?? 'Tél N/A' }}
                                        @if($comp->email) • {{ $comp->email }} @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-2 fw-bold">
                                        -{{ (float) $comp->negotiated_discount }}%
                                    </span>
                                </td>
                                <td style="min-width: 190px;">
                                    <div class="d-flex justify-content-between small fw-bold mb-1">
                                        <span class="{{ $ratio >= 90 ? 'text-danger' : 'text-dark' }}">
                                            {{ number_format($comp->total_unpaid_balance, 0, ',', ' ') }} F
                                        </span>
                                        <span class="text-muted">/ {{ number_format($comp->credit_limit, 0, ',', ' ') }} F</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar {{ $ratio >= 90 ? 'bg-danger' : ($ratio >= 70 ? 'bg-warning' : 'bg-success') }}"
                                             style="width: {{ $ratio }}%"></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border rounded-pill px-2">
                                        {{ $comp->monthly_stays_count }} séjour(s) • {{ $comp->monthly_nights_count }} nuit(s)
                                    </span>
                                </td>
                                <td class="text-end fw-bold fs-6 {{ $comp->monthly_unpaid_due > 0 ? 'text-danger' : 'text-success' }} text-nowrap">
                                    {{ number_format($comp->monthly_unpaid_due, 0, ',', ' ') }} F
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <a href="{{ route('companies.statement', ['id' => $comp->id, 'month' => $selectedMonth]) }}" target="_blank"
                                       class="btn btn-sm btn-outline-dark rounded-pill px-2 py-0 me-1 fw-semibold" title="Imprimer le relevé mensuel">
                                        <i class="bi bi-printer-fill me-1"></i>Relevé A4
                                    </a>

                                    @if($comp->monthly_unpaid_due > 0)
                                        <form action="{{ route('companies.settle_monthly', $comp->id) }}" method="POST"
                                              class="d-inline-flex align-items-center gap-1"
                                              onsubmit="return confirm('Confirmer l\'encaissement global de {{ number_format($comp->monthly_unpaid_due, 0, ',', ' ') }} F CFA pour {{ $comp->name }} ?');">
                                            @csrf
                                            <input type="hidden" name="month" value="{{ $selectedMonth }}">
                                            <select name="payment_method" class="form-select form-select-sm py-0" style="width: 115px; font-size: 0.75rem;">
                                                <option value="Virement">🏦 Virement</option>
                                                <option value="Chèque">🧾 Chèque</option>
                                                <option value="Espèces">💵 Espèces</option>
                                                <option value="Wave">📱 Wave</option>
                                                <option value="Orange Money">🟠 Orange</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 py-0 fw-bold">
                                                Encaisser
                                            </button>
                                        </form>
                                    @elseif($comp->monthly_stays_count > 0)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
                                            ✓ Soldé
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Aucune société enregistrée. Cliquez sur <strong>« + Nouvelle Entreprise »</strong> pour créer un compte corporate.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TABLEAU 2 : DÉTAIL DES SÉJOURS COLLABORATEURS SUR LE MOIS -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-uppercase text-primary">
                Détail des Séjours Collaborateurs ({{ $corporateStays->count() }} dossier(s))
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-uppercase text-muted">
                        <tr>
                            <th class="ps-4">Société</th>
                            <th>Collaborateur / Client</th>
                            <th>Chambre & Dates</th>
                            <th class="text-end">Total Net</th>
                            <th class="text-center pe-4">Statut Facturation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($corporateStays as $st)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $st->company_name }}</div>
                                    @if($st->company_ncc)
                                        <span class="font-monospace text-primary" style="font-size: 0.70rem;">NCC: {{ $st->company_ncc }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $st->guest_name }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $st->guest_phone ?? 'Tél N/A' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill">Ch. {{ $st->room_number }}</span>
                                    <span class="text-muted ms-1">
                                        {{ \Carbon\Carbon::parse($st->check_in_date)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($st->check_out_date)->format('d/m/Y') }} ({{ $st->nights }}j)
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-dark">{{ number_format($st->total_amount, 0, ',', ' ') }} F</td>
                                <td class="text-center pe-4">
                                    @if($st->corporate_settled_at)
                                        <span class="badge bg-success rounded-pill px-3">✓ Encaissé</span>
                                    @else
                                        <span class="badge bg-warning text-dark rounded-pill px-3">⏳ En compte (À facturer)</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Aucun séjour corporate enregistré sur cette période.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODALE : NOUVELLE ENTREPRISE B2B -->
<div class="modal fade" id="newCompanyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('companies.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-building-add text-warning me-2"></i>Nouveau Compte Entreprise (B2B)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Raison Sociale de l'Entreprise *</label>
                    <input type="text" name="name" class="form-control" placeholder="Ex: Orange Côte d'Ivoire, Petroci, ONG..." required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-primary">NCC (N° Compte Contribuable DGI)</label>
                        <input type="text" name="tax_id" class="form-control font-monospace" placeholder="Ex: 0102345 A">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Contact / Service Achats</label>
                        <input type="text" name="contact_name" class="form-control" placeholder="Nom du responsable">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Téléphone</label>
                        <input type="text" name="phone" class="form-control" placeholder="+225 27 ...">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Email Facturation</label>
                        <input type="email" name="email" class="form-control" placeholder="compta@entreprise.ci">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label fw-bold small text-success">Remise (%) *</label>
                        <input type="number" name="negotiated_discount" value="10" min="0" max="100" step="0.5" class="form-control fw-bold text-center" required>
                    </div>
                    <div class="col-5">
                        <label class="form-label fw-bold small text-danger">Plafond Encours (F) *</label>
                        <input type="number" name="credit_limit" value="1500000" min="0" step="50000" class="form-control fw-bold" required>
                    </div>
                    <div class="col-3">
                        <label class="form-label fw-bold small">Délai (j) *</label>
                        <input type="number" name="payment_terms_days" value="30" min="0" max="180" class="form-control text-center" required>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small">Adresse Siège Social</label>
                    <input type="text" name="address" class="form-control" placeholder="Plateau, Abidjan">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Créer le Compte B2B</button>
            </div>
        </form>
    </div>
</div>
@endsection
