@extends('layouts.app')

@section('title', 'Déclaration Fiscale Mensuelle DGI - ' . ($setting->hotel_name ?? 'Hotel Manager'))

@section('content')
<style>
    @media print {
        .no-print, #sidebarMenu, .navbar { display: none !important; }
        main { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
    }
</style>

<!-- EN-TÊTE & SÉLECTEUR DE MOIS -->
<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-3 no-print">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0">
            <i class="bi bi-bank2 text-success me-2"></i>Déclaration Fiscale Mensuelle <span class="text-primary">(DGI & FNE)</span>
        </h1>
        <p class="text-muted small mb-0 mt-1">
            État récapitulatif de la TVA collectée ({{ number_format($setting->vat_rate ?? 18, 2) }} %), de la Taxe Touristique et des Factures d'Avoir
        </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <form action="{{ route('billing.tax.report') }}" method="GET" class="d-flex align-items-center gap-2">
            <label for="month" class="fw-bold small text-uppercase text-muted mb-0">Période :</label>
            <input type="month" name="month" id="month" class="form-control fw-bold"
                   value="{{ $monthInput }}" onchange="this.form.submit()">
        </form>

        <a href="{{ route('billing.tax.report.export', ['month' => $monthInput]) }}"
           class="btn btn-success rounded-pill px-3 fw-bold shadow-sm">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel (CSV)
        </a>

        <button type="button" onclick="window.print()" class="btn btn-dark rounded-pill px-3 fw-bold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Imprimer État DGI
        </button>
    </div>
</div>

<!-- EN-TÊTE OFFICIEL ÉTABLISSEMENT (VISIBLE À L'IMPRESSION & ÉCRAN) -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4 d-flex justify-content-between flex-wrap align-items-center gap-3"
         style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);">
        <div>
            <span class="badge bg-success text-white rounded-pill px-3 mb-2">RÉPUBLIQUE DE CÔTE D'IVOIRE • DÉCLARATION MENSUELLE</span>
            <h4 class="fw-bold text-dark mb-1">{{ $setting->hotel_name }}</h4>
            <div class="small text-muted">
                <strong>NCC :</strong> {{ $setting->ncc ?: 'Non renseigné' }} &nbsp;|&nbsp;
                <strong>RCCM :</strong> {{ $setting->rccm ?: 'Non renseigné' }} &nbsp;|&nbsp;
                <strong>Point de Vente FNE :</strong> {{ $setting->fne_point_of_sale ?? 'CAISSE-01' }}
            </div>
        </div>
        <div class="text-md-end">
            <div class="small text-uppercase text-muted fw-bold">Période déclarée</div>
            <div class="fs-4 fw-bold text-success text-capitalize">
                {{ $periodStart->translatedFormat('F Y') }}
            </div>
            <div class="small text-muted">
                Du {{ $periodStart->format('d/m/Y') }} au {{ $periodEnd->format('d/m/Y') }}
            </div>
        </div>
    </div>
</div>

<!-- 1. CARTES DE SYNTHÈSE FISCALE -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
            <div class="card-body p-3">
                <div class="small text-uppercase fw-bold opacity-75">Base Imposable Net (HT)</div>
                <h3 class="fw-bold mb-1">{{ number_format($summary['net_taxable_ht'], 0, ',', ' ') }} <small class="fs-6">F</small></h3>
                <div class="small opacity-75">
                    Brut : {{ number_format($summary['gross_ht'], 0, ',', ' ') }} F | Avoirs : -{{ number_format($summary['credit_ht'], 0, ',', ' ') }} F
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
            <div class="card-body p-3">
                <div class="small text-uppercase fw-bold opacity-75">TVA Net Collectée ({{ number_format($setting->vat_rate ?? 18, 0) }}%)</div>
                <h3 class="fw-bold mb-1">{{ number_format($summary['net_vat_collected'], 0, ',', ' ') }} <small class="fs-6">F</small></h3>
                <div class="small opacity-75">
                    Brut : {{ number_format($summary['gross_vat'], 0, ',', ' ') }} F | Avoirs : -{{ number_format($summary['credit_vat'], 0, ',', ' ') }} F
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
            <div class="card-body p-3">
                <div class="small text-uppercase fw-bold opacity-75">Taxe Touristique / Séjour</div>
                <h3 class="fw-bold mb-1">{{ number_format($summary['net_tourist_tax'], 0, ',', ' ') }} <small class="fs-6">F</small></h3>
                <div class="small opacity-75">
                    Tarif : {{ number_format($setting->tourist_tax_per_night ?? 0, 0, ',', ' ') }} F/nuit (~{{ $summary['estimated_nights'] }} nuitées)
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100 text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
            <div class="card-body p-3">
                <div class="small text-uppercase fw-bold opacity-75">Chiffre d'Affaires Net (TTC)</div>
                <h3 class="fw-bold mb-1">{{ number_format($summary['net_total_ttc'], 0, ',', ' ') }} <small class="fs-6">F</small></h3>
                <div class="small opacity-75">
                    {{ $summary['sales_count'] }} facture(s) • {{ $summary['credits_count'] }} avoir(s) • {{ $summary['certified_count'] }} FNE
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. TABLEAU RÉCAPITULATIF DE LIQUIDATION DE TAXES & MODES D'ENCAISSEMENT -->
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-dark text-white fw-bold py-3 px-4">
                <i class="bi bi-calculator text-warning me-2"></i>Tableau de Liquidation Fiscale (TVA & Taxe Séjour)
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th class="ps-3">Rubrique Fiscale</th>
                            <th class="text-end">Factures Vente (+)</th>
                            <th class="text-end">Factures d'Avoir (-)</th>
                            <th class="text-end pe-3">Net à Déclarer</th>
                        </tr>
                    </thead>
                                       <tbody>
                        <tr>
                            <td class="ps-3 fw-semibold">Chiffre d'Affaires Hors Taxes (HT)</td>
                            <td class="text-end">{{ number_format($summary['gross_ht'], 0, ',', ' ') }} F</td>
                            <td class="text-end text-danger">-{{ number_format($summary['credit_ht'], 0, ',', ' ') }} F</td>
                            <td class="text-end pe-3 fw-bold">{{ number_format($summary['net_taxable_ht'], 0, ',', ' ') }} F</td>
                        </tr>
                        <tr class="table-success">
                            <td class="ps-3 fw-bold text-success">1. TVA Collectée sur Ventes ({{ number_format($setting->vat_rate ?? 18, 2) }} %)</td>
                            <td class="text-end fw-semibold">{{ number_format($summary['gross_vat'], 0, ',', ' ') }} F</td>
                            <td class="text-end text-danger fw-semibold">-{{ number_format($summary['credit_vat'], 0, ',', ' ') }} F</td>
                            <td class="text-end pe-3 fw-bold text-success">+ {{ number_format($summary['net_vat_collected'], 0, ',', ' ') }} F</td>
                        </tr>
                        <tr class="table-info">
                            <td class="ps-3 fw-bold text-info-emphasis">2. TVA Déductible sur Achats & Provisions (-)</td>
                            <td class="text-end text-muted small">Base HT : {{ number_format($summary['purchases_ht'], 0, ',', ' ') }} F</td>
                            <td class="text-end text-muted small">{{ $monthlyExpenses->where('vat_amount', '>', 0)->count() }} facture(s)</td>
                            <td class="text-end pe-3 fw-bold text-danger">- {{ number_format($summary['deductible_vat'], 0, ',', ' ') }} F</td>
                        </tr>
                        <tr class="table-primary">
                            <td class="ps-3 fw-bold text-primary text-uppercase">
                                {{ $summary['net_vat_payable'] >= 0 ? '3. TVA Nette à Reverser à la DGI (1 - 2)' : '3. Crédit de TVA à Reporter (2 > 1)' }}
                            </td>
                            <td colspan="2" class="text-end small text-muted">
                                {{ $summary['net_vat_payable'] >= 0 ? 'Solde exigible au Trésor Public' : 'Excédent de TVA déductible' }}
                            </td>
                            <td class="text-end pe-3 fw-bold fs-5 {{ $summary['net_vat_payable'] >= 0 ? 'text-primary' : 'text-success' }}">
                                {{ number_format(abs($summary['net_vat_payable']), 0, ',', ' ') }} F
                            </td>
                        </tr>
                        <tr class="table-warning">
                            <td class="ps-3 fw-bold text-warning-emphasis">4. Taxe Touristique / Hébergement (Exonérée TVA)</td>
                            <td class="text-end fw-semibold">{{ number_format($summary['gross_tourist_tax'], 0, ',', ' ') }} F</td>
                            <td class="text-end text-danger fw-semibold">-{{ number_format($summary['credit_tourist_tax'], 0, ',', ' ') }} F</td>
                            <td class="text-end pe-3 fw-bold text-warning-emphasis fs-6">{{ number_format($summary['net_tourist_tax'], 0, ',', ' ') }} F</td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-primary text-white fw-bold py-3 px-4">
                <i class="bi bi-wallet2 text-warning me-2"></i>Ventilation des Encaissements du Mois
            </div>
            <div class="card-body p-3">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>💵 Espèces (Cash)</span>
                        <span class="fw-bold">{{ number_format($byPaymentMethod['cash'], 0, ',', ' ') }} F</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>📱 Wave Mobile Money</span>
                        <span class="fw-bold text-info">{{ number_format($byPaymentMethod['wave'], 0, ',', ' ') }} F</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>📱 Orange Money</span>
                        <span class="fw-bold text-warning-emphasis">{{ number_format($byPaymentMethod['orange_money'], 0, ',', ' ') }} F</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>📱 MTN MoMo</span>
                        <span class="fw-bold text-warning">{{ number_format($byPaymentMethod['mtn_momo'], 0, ',', ' ') }} F</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>📱 Moov Money</span>
                        <span class="fw-bold text-primary">{{ number_format($byPaymentMethod['moov_money'], 0, ',', ' ') }} F</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>💳 Carte Bancaire / TPE</span>
                        <span class="fw-bold text-success">{{ number_format($byPaymentMethod['card'], 0, ',', ' ') }} F</span>
                    </li>
                    @if($byPaymentMethod['other'] > 0)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>🏦 Virement / Chèque / Autre</span>
                            <span class="fw-bold">{{ number_format($byPaymentMethod['other'], 0, ',', ' ') }} F</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- 3. REGISTRE DÉTAILLÉ DES FACTURES & AVOIRS DU MOIS -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-uppercase text-primary">
            Registre Chronologique des Factures & Avoirs ({{ $invoices->count() }} document(s))
        </h6>
        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">
            {{ $summary['certified_count'] }} Certifiée(s) DGI FNE
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase">
                    <tr>
                        <th class="ps-3">Date</th>
                        <th>N° Facture</th>
                        <th>Client / NCC</th>
                        <th class="text-end">Montant HT</th>
                        <th class="text-end">TVA</th>
                        <th class="text-end">Taxe Séjour</th>
                        <th class="text-end">Total TTC</th>
                        <th class="text-center pe-3">Statut FNE</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        @php $sign = $inv->is_credit_note ? -1 : 1; @endphp
                        <tr class="{{ $inv->is_credit_note ? 'table-danger' : '' }}">
                            <td class="ps-3 text-nowrap">{{ $inv->created_at->format('d/m/Y H:i') }}</td>
                            <td class="fw-bold font-monospace">
                                {{ $inv->invoice_number }}
                                @if($inv->is_credit_note)
                                    <span class="badge bg-danger ms-1">AVOIR</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $inv->client_name }}</div>
                                @if($inv->client_ncc)
                                    <small class="text-muted font-monospace">NCC: {{ $inv->client_ncc }}</small>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($sign * abs((float) $inv->subtotal_ht), 0, ',', ' ') }} F</td>
                            <td class="text-end fw-semibold text-success">{{ number_format($sign * abs((float) $inv->tax_amount), 0, ',', ' ') }} F</td>
                            <td class="text-end fw-semibold text-warning-emphasis">{{ number_format($sign * abs((float) $inv->tourist_tax), 0, ',', ' ') }} F</td>
                            <td class="text-end fw-bold">{{ number_format($sign * abs((float) $inv->total_ttc), 0, ',', ' ') }} F</td>
                            <td class="text-center pe-3">
                                @if($inv->fne_status === 'certified')
                                    <span class="badge bg-success rounded-pill" title="{{ $inv->fne_reference }}">
                                        <i class="bi bi-patch-check-fill me-1"></i>Certifiée
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border rounded-pill">Standard</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Aucune facture enregistrée sur la période {{ $periodStart->translatedFormat('F Y') }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
