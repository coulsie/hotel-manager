 @extends('layouts.app')

@section('title', 'Achats, Provisions & Petite Caisse - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="container-fluid py-3">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-2 pb-3 mb-4 border-bottom">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-wallet2 text-danger me-2"></i>Achats, Provisions & Petite Caisse
            </h3>
            <p class="text-muted small mb-0">
                Suivi des sorties de fonds, approvisionnements économat et TVA déductible (DGI).
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('billing.tax.report') }}" class="btn btn-outline-success rounded-pill px-3 fw-bold">
                <i class="bi bi-bank2 me-1"></i> Déclaration TVA DGI
            </a>
            <a href="{{ route('billing.payments') }}" class="btn btn-outline-dark rounded-pill px-3 fw-semibold">
                <i class="bi bi-journal-check me-1"></i> Grand Livre
            </a>
            <button type="button" onclick="window.print()" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-printer me-1 text-warning"></i> Imprimer État
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0 small fw-semibold">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Cartes de Synthèse Caisse & TVA Déductible -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Recettes Espèces (Aujourd'hui)</div>
                    <h3 class="fw-bold mb-0 mt-1">+ {{ number_format($todayCashIn, 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Solde Net Tiroir-Caisse</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($netCashDrawer, 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Total Achats & Dépenses (Période)</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($periodTotalExpenses, 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #0d9488 0%, #0891b2 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">TVA Déductible Récupérable</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($periodDeductibleVat ?? 0, 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- FORMULAIRE : NOUVEL ACHAT / BON DE SORTIE -->
        <div class="col-lg-4">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="card-header text-white py-3 px-4 fw-bold" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                    <i class="bi bi-dash-circle-fill text-warning me-2"></i>Enregistrer un Achat / Décaissement
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('expenses.store') }}" method="POST">
                        @csrf
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Date *</label>
                                <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Catégorie *</label>
                                <select name="category" class="form-select form-select-sm fw-bold" required>
                                    <option value="cuisine">Cuisine & Provisions</option>
                                    <option value="bar">Bar & Boissons</option>
                                    <option value="entretien">Entretien & Ménage</option>
                                    <option value="carburant">Carburant / CIE / SODECI</option>
                                    <option value="maintenance">Dépannage & Matériel</option>
                                    <option value="fournitures">Fournitures Bureau</option>
                                    <option value="autre">Autre dépense</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Motif précis de l'achat / dépense *</label>
                            <input type="text" name="description" class="form-control form-control-sm"
                                   placeholder="Ex: Facture CIE, 5 cartons poulet, Eau de javel..." required>
                        </div>

                        <!-- Montant TTC + Taux TVA Déductible -->
                        <div class="row g-2 mb-2">
                            <div class="col-7">
                                <label class="form-label fw-bold small text-danger">Montant Payé TTC (FCFA) *</label>
                                <input type="number" name="amount" id="createExpAmount" min="1" step="any"
                                       class="form-control form-control-sm fw-bold" placeholder="Ex: 59000" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label fw-bold small text-success">Taux TVA DGI</label>
                                <select name="vat_rate" id="createExpVatRate" class="form-select form-select-sm fw-bold text-success">
                                    <option value="0" selected>0% (Exonéré)</option>
                                    <option value="18">18% (Normal)</option>
                                    <option value="9">9% (Réduit)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Aperçu instantané HT / TVA déductible -->
                        <div id="createVatPreviewBox" class="p-2 rounded-3 border bg-light small mb-3 d-flex justify-content-between">
                            <span>HT : <strong id="createHtDisplay">0 F</strong></span>
                            <span class="text-success">TVA déductible : <strong id="createVatDisplay">0 F</strong></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Mode de règlement *</label>
                            <select name="payment_method" class="form-select form-select-sm fw-semibold">
                                <option value="Espèces">💵 Espèces (Tiroir-caisse)</option>
                                <option value="Wave">📱 Wave</option>
                                <option value="Orange Money">🟠 Orange Money</option>
                                <option value="MTN Money">🟡 MTN MoMo</option>
                                <option value="Virement">🏦 Virement / Chèque</option>
                            </select>
                        </div>

                        <!-- Informations Fournisseur & NCC (Obligatoire pour déduction TVA DGI) -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Fournisseur</label>
                                <input type="text" name="beneficiary" class="form-control form-control-sm" placeholder="Ex: Prosuma, CIE...">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-primary">NCC Fournisseur</label>
                                <input type="text" name="supplier_ncc" class="form-control form-control-sm font-monospace" placeholder="Ex: 0102345 A">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">N° Facture / Reçu Fournisseur</label>
                            <input type="text" name="reference" class="form-control form-control-sm" placeholder="Ex: FAC-2026-089">
                        </div>

                        <!-- Liaison optionnelle avec l'économat (approvisionnement direct) -->
                        <div class="p-3 rounded-3 border bg-light mb-4">
                            <div class="fw-bold small text-primary mb-2">
                                <i class="bi bi-box-seam-fill me-1"></i>Alimenter l'économat (Optionnel)
                            </div>
                            <div class="row g-2">
                                <div class="col-8">
                                    <select name="stock_item_id" class="form-select form-select-sm">
                                        <option value="">-- Ne pas lier au stock --</option>
                                        @foreach($stockItems ?? [] as $st)
                                            <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->unit }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4">
                                    <input type="number" step="0.01" min="0.01" name="stock_quantity" class="form-control form-control-sm text-end" placeholder="Qté">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-bold shadow">
                            <i class="bi bi-check2-circle me-1"></i> Valider l'Achat / Sortie de Caisse
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TABLEAU : HISTORIQUE DES ACHATS & DÉPENSES -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <form action="{{ route('expenses.index') }}" method="GET" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Du</label>
                            <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Au</label>
                            <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Catégorie</label>
                            <select name="category" class="form-select form-select-sm">
                                <option value="">Toutes les catégories</option>
                                <option value="cuisine" {{ $category == 'cuisine' ? 'selected' : '' }}>Cuisine & Provisions</option>
                                <option value="bar" {{ $category == 'bar' ? 'selected' : '' }}>Bar & Boissons</option>
                                <option value="entretien" {{ $category == 'entretien' ? 'selected' : '' }}>Entretien & Ménage</option>
                                <option value="carburant" {{ $category == 'carburant' ? 'selected' : '' }}>Carburant / CIE / SODECI</option>
                                <option value="maintenance" {{ $category == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="fournitures" {{ $category == 'fournitures' ? 'selected' : '' }}>Fournitures</option>
                                <option value="autre" {{ $category == 'autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill fw-bold">Filtrer</button>
                        </div>
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Bon N° / Date</th>
                                    <th>Motif & Fournisseur</th>
                                    <th>Mode</th>
                                    <th class="text-end">TVA Déduct.</th>
                                    <th class="text-end">Total TTC</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $exp)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $exp->voucher_number }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">{{ \Carbon\Carbon::parse($exp->expense_date)->format('d/m/Y') }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-dark text-uppercase mb-1" style="font-size: 0.65rem;">{{ $exp->category }}</span>
                                            <div class="fw-semibold text-dark">{{ $exp->description }}</div>
                                            @if($exp->beneficiary || !empty($exp->supplier_ncc) || $exp->reference)
                                                <div class="text-muted" style="font-size: 0.72rem;">
                                                    {{ $exp->beneficiary }}
                                                    @if(!empty($exp->supplier_ncc))
                                                        <span class="text-primary font-monospace">• NCC: {{ $exp->supplier_ncc }}</span>
                                                    @endif
                                                    {{ $exp->reference ? '• Réf: ' . $exp->reference : '' }}
                                                </div>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-light text-dark border">{{ $exp->payment_method }}</span></td>
                                        <td class="text-end">
                                            @if(($exp->vat_amount ?? 0) > 0)
                                                <span class="badge bg-success-subtle text-success fw-bold">
                                                    + {{ number_format($exp->vat_amount, 0, ',', ' ') }} F ({{ (int)$exp->vat_rate }}%)
                                                </span>
                                            @else
                                                <span class="text-muted">0 F</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-danger">- {{ number_format($exp->amount, 0, ',', ' ') }} F</td>
                                        <td class="text-end pe-4 text-nowrap">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary rounded-circle px-2 py-0 me-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editExpenseModal"
                                                    data-expense="{{ json_encode($exp) }}"
                                                    title="Modifier ce bon">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <form action="{{ route('expenses.destroy', $exp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce bon de dépense ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle px-2 py-0" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Aucune dépense enregistrée sur cette période.</td>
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

<!-- MODALE : MODIFIER UN BON DE DÉPENSE / ACHAT -->
<div class="modal fade" id="editExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editExpenseForm" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            @method('PUT')
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-pencil-square me-2"></i>Modifier le Bon <span id="editVoucherLabel" class="badge bg-warning text-dark ms-1"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Catégorie *</label>
                        <select name="category" id="editExpCategory" class="form-select form-select-sm" required>
                            <option value="cuisine">Cuisine & Provisions</option>
                            <option value="bar">Bar & Boissons</option>
                            <option value="entretien">Entretien & Ménage</option>
                            <option value="maintenance">Maintenance & Réparations</option>
                            <option value="carburant">Carburant / CIE / SODECI</option>
                            <option value="fournitures">Fournitures Bureau</option>
                            <option value="autre">Autre dépense</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Date *</label>
                        <input type="date" name="expense_date" id="editExpDate" class="form-control form-control-sm" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Motif / Description *</label>
                    <input type="text" name="description" id="editExpDescription" class="form-control form-control-sm" required>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-5">
                        <label class="form-label fw-bold small">Montant TTC *</label>
                        <input type="number" name="amount" id="editExpAmount" min="0" step="1" class="form-control form-control-sm fw-bold" required>
                    </div>
                    <div class="col-3">
                        <label class="form-label fw-bold small text-success">Taux TVA</label>
                        <select name="vat_rate" id="editExpVatRate" class="form-select form-select-sm fw-bold text-success">
                            <option value="0">0%</option>
                            <option value="18">18%</option>
                            <option value="9">9%</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-bold small">Mode *</label>
                        <select name="payment_method" id="editExpMethod" class="form-select form-select-sm" required>
                            <option value="Espèces">Espèces</option>
                            <option value="Wave">Wave</option>
                            <option value="Orange Money">Orange Money</option>
                            <option value="MTN MoMo">MTN MoMo</option>
                            <option value="Virement">Virement / Chèque</option>
                        </select>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-4">
                        <label class="form-label fw-bold small">Fournisseur</label>
                        <input type="text" name="beneficiary" id="editExpBeneficiary" class="form-control form-control-sm">
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-bold small text-primary">NCC Fournisseur</label>
                        <input type="text" name="supplier_ncc" id="editExpSupplierNcc" class="form-control form-control-sm font-monospace">
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-bold small">N° Facture</label>
                        <input type="text" name="reference" id="editExpReference" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const amountInput = document.getElementById('createExpAmount');
        const vatSelect   = document.getElementById('createExpVatRate');
        const htDisplay   = document.getElementById('createHtDisplay');
        const vatDisplay  = document.getElementById('createVatDisplay');

        function updateVatPreview() {
            const ttc  = parseFloat(amountInput.value || '0');
            const rate = parseFloat(vatSelect.value || '0');
            if (ttc > 0 && rate > 0) {
                const ht  = Math.round(ttc / (1 + rate / 100));
                const vat = Math.round(ttc - ht);
                htDisplay.textContent  = ht.toLocaleString('fr-FR') + ' F';
                vatDisplay.textContent = vat.toLocaleString('fr-FR') + ' F';
            } else {
                htDisplay.textContent  = Math.round(ttc).toLocaleString('fr-FR') + ' F';
                vatDisplay.textContent = '0 F';
            }
        }

        if (amountInput && vatSelect) {
            amountInput.addEventListener('input', updateVatPreview);
            vatSelect.addEventListener('change', updateVatPreview);
        }

        const editExpenseModal = document.getElementById('editExpenseModal');
        if (editExpenseModal) {
            editExpenseModal.addEventListener('show.bs.modal', function (event) {
                const exp = JSON.parse(event.relatedTarget.getAttribute('data-expense'));
                document.getElementById('editExpenseForm').action = `/expenses/${exp.id}`;
                document.getElementById('editVoucherLabel').textContent = exp.voucher_number || '';
                document.getElementById('editExpCategory').value = exp.category || 'autre';
                document.getElementById('editExpDate').value = exp.expense_date ? exp.expense_date.substring(0, 10) : '';
                document.getElementById('editExpDescription').value = exp.description || '';
                document.getElementById('editExpAmount').value = Math.round(exp.amount || 0);
                document.getElementById('editExpVatRate').value = String(parseInt(exp.vat_rate || 0, 10));
                document.getElementById('editExpMethod').value = exp.payment_method || 'Espèces';
                document.getElementById('editExpBeneficiary').value = exp.beneficiary || '';
                document.getElementById('editExpSupplierNcc').value = exp.supplier_ncc || '';
                document.getElementById('editExpReference').value = exp.reference || '';
            });
        }
    });
</script>
@endsection
