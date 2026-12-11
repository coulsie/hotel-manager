@extends('layouts.app')

@section('title', 'Gestion RH, Avances & Paie Mensuelle - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="container-fluid py-3">
    <!-- En-tête -->
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>Personnel RH, Avances & <span class="text-success">Paie Mensuelle</span>
            </h2>
            <p class="text-muted small mb-0">
                Gestion de 100 % de l'effectif (avec ou sans accès logiciel), acomptes sur salaire et bulletins de paie.
            </p>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-2">
            <form action="{{ route('hr.payroll.index') }}" method="GET" class="d-flex align-items-center gap-2 bg-white px-3 py-1 rounded-pill border shadow-sm">
                <label class="small fw-bold text-primary mb-0">Mois de paie :</label>
                <input type="month" name="month" value="{{ $selectedMonth }}" class="form-control form-control-sm border-0 fw-bold" onchange="this.form.submit()">
            </form>
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#newEmployeeModal">
                <i class="bi bi-person-plus-fill me-1"></i> Nouvel Employé
            </button>
            <button type="button" class="btn btn-outline-dark rounded-pill px-3 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#taxSettingsModal">
                <i class="bi bi-sliders me-1"></i> Taux Fiscaux (ITS / CNPS / FDFP)
            </button>

        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('success') }}</strong>
            @if(session('print_payroll_id'))
                <a href="{{ route('hr.payroll.payslip', session('print_payroll_id')) }}" target="_blank" class="btn btn-sm btn-light text-success fw-bold rounded-pill ms-2">
                    <i class="bi bi-printer-fill me-1"></i> Imprimer le Bulletin A4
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

    <!-- Cartes KPI RH -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Effectif Total Actif</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['headcount'] }} <small class="fs-6 fw-normal">salarié(s)</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Masse Salariale Base</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['gross_payroll'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Avances ({{ $monthStart->translatedFormat('M Y') }})</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['monthly_advances'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Net Versé ({{ $monthStart->translatedFormat('M Y') }})</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['paid_net_month'], 0, ',', ' ') }} F</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- COLONNE GAUCHE : OCTROI AVANCE SUR SALAIRE + HISTORIQUE DU MOIS -->
        <div class="col-lg-4">
            <div class="card border-0 shadow rounded-4 overflow-hidden mb-4">
                <div class="card-header text-white py-3 px-4 fw-bold" style="background: linear-gradient(135deg, #b45309 0%, #d97706 100%);">
                    <i class="bi bi-cash-coin text-warning me-2"></i>Accorder une Avance sur Salaire
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('hr.payroll.advances.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Salarié bénéficiaire *</label>
                            <select name="employee_id" class="form-select form-select-sm fw-bold" required>
                                <option value="">-- Choisir dans l'annuaire RH --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">
                                        {{ $emp->full_name }} ({{ $emp->position }} • {{ $emp->matricule }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-danger">Montant Avance (F) *</label>
                                <input type="number" name="amount" min="500" step="500" class="form-control form-control-sm fw-bold" placeholder="Ex: 25000" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Date *</label>
                                <input type="date" name="advance_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Mode de décaissement *</label>
                            <select name="payment_method" class="form-select form-select-sm fw-semibold">
                                <option value="Espèces">💵 Espèces (Petite Caisse)</option>
                                <option value="Wave">📱 Wave</option>
                                <option value="Orange Money">🟠 Orange Money</option>
                                <option value="MTN Money">🟡 MTN MoMo</option>
                                <option value="Virement">🏦 Virement Bancaire</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Motif (Optionnel)</label>
                            <input type="text" name="reason" class="form-control form-control-sm" placeholder="Ex: Acompte quinzaine, urgence médicale...">
                        </div>

                        <button type="submit" class="btn btn-warning text-dark w-100 rounded-pill py-2 fw-bold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Valider & Décaisser l'Avance
                        </button>
                    </form>
                </div>
            </div>

            <!-- Liste des avances du mois -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-dark text-white py-3 px-4 fw-bold small text-uppercase">
                    Avances Accordées ({{ $monthStart->translatedFormat('F Y') }})
                </div>
                <div class="list-group list-group-flush small" style="max-height: 360px; overflow-y: auto;">
                    @forelse($recentAdvances as $adv)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-dark">{{ $adv->staff_name }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">
                                    {{ \Carbon\Carbon::parse($adv->advance_date)->format('d/m/Y') }} • {{ $adv->reason }}
                                </div>
                            </div>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 fw-bold">
                                -{{ number_format($adv->amount, 0, ',', ' ') }} F
                            </span>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">
                            Aucune avance enregistrée sur ce mois.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- COLONNE DROITE : GRILLE DE PAIE MENSUELLE & BULLETINS -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header text-white py-3 px-4 d-flex justify-content-between flex-wrap align-items-center gap-2"
                     style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                    <div>
                        <h6 class="fw-bold mb-0 text-uppercase">
                            <i class="bi bi-file-earmark-spreadsheet-fill text-warning me-2"></i>État de Paie Mensuel — {{ $monthStart->translatedFormat('F Y') }}
                        </h6>
                        <small class="text-white-50">Déduction automatique des acomptes du mois et édition du bulletin A4</small>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Salarié / Poste</th>
                                    <th class="text-end">Salaire Base</th>
                                    <th class="text-end">Avances Déduites</th>
                                    <th class="text-end">Net à Payer</th>
                                    <th class="text-end pe-4">Action / Bulletin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees as $emp)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $emp->full_name }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                <span class="font-monospace text-primary fw-bold">{{ $emp->matricule }}</span> • {{ $emp->position }} ({{ $emp->department }})
                                            </div>
                                        </td>
                                        <td class="text-end fw-semibold text-nowrap">
                                            {{ number_format($emp->base_salary, 0, ',', ' ') }} F
                                            <button type="button"
                                                    class="btn btn-sm btn-link text-primary p-0 ms-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editSalaryModal"
                                                    data-id="{{ $emp->id }}"
                                                    data-name="{{ $emp->full_name }}"
                                                    data-position="{{ $emp->position }}"
                                                    data-department="{{ $emp->department }}"
                                                    data-phone="{{ $emp->phone }}"
                                                    data-cnps="{{ $emp->cnps_number }}"
                                                    data-salary="{{ (float) $emp->base_salary }}"
                                                    title="Modifier fiche salariale">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                        </td>
                                        <td class="text-end text-danger fw-semibold text-nowrap">
                                            {{ $emp->monthly_advances > 0 ? '-' . number_format($emp->monthly_advances, 0, ',', ' ') . ' F' : '0 F' }}
                                        </td>
                                        <td class="text-end fw-bold fs-6 text-success text-nowrap">
                                            @if($emp->payroll)
                                                {{ number_format($emp->payroll->net_salary, 0, ',', ' ') }} F
                                            @else
                                                {{ number_format($emp->estimated_net, 0, ',', ' ') }} F
                                            @endif
                                        </td>
                                        <td class="text-end pe-4 text-nowrap">
                                            @if($emp->payroll)
                                                <a href="{{ route('hr.payroll.payslip', $emp->payroll->id) }}" target="_blank"
                                                   class="btn btn-sm btn-outline-success rounded-pill px-3 py-0 fw-bold">
                                                    <i class="bi bi-printer-fill me-1"></i>Bulletin A4
                                                </a>
                                            @else
                                                <button type="button"
                                                        class="btn btn-sm btn-success rounded-pill px-3 py-0 fw-bold shadow-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#paySalaryModal"
                                                        data-id="{{ $emp->id }}"
                                                        data-name="{{ $emp->full_name }}"
                                                        data-salary="{{ (float) $emp->base_salary }}"
                                                        data-advances="{{ (float) $emp->monthly_advances }}">
                                                    <i class="bi bi-check2-circle me-1"></i>Payer / Bulletin
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Aucun employé actif enregistré.</td>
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

<!-- MODALE 1 : NOUVEL EMPLOYÉ -->
<div class="modal fade" id="newEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('hr.payroll.employees.store') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill text-warning me-2"></i>Ajouter un Salarié à l'Annuaire RH</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label fw-bold small">Matricule</label>
                        <input type="text" name="matricule" class="form-control font-monospace" placeholder="Auto">
                    </div>
                    <div class="col-8">
                        <label class="form-label fw-bold small">Nom & Prénoms *</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Ex: Traoré Mariam" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Poste / Fonction *</label>
                        <input type="text" name="position" class="form-control" placeholder="Ex: Femme de chambre, Vigile..." required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Service *</label>
                        <select name="department" class="form-select" required>
                            <option value="Gouvernance & Étages">Gouvernance & Étages</option>
                            <option value="Réception & Accueil">Réception & Accueil</option>
                            <option value="Restauration & Cuisine">Restauration & Cuisine</option>
                            <option value="Sécurité & Gardiennage">Sécurité & Gardiennage</option>
                            <option value="Maintenance & Technique">Maintenance & Technique</option>
                            <option value="Administration & Direction">Administration & Direction</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-success">Salaire de Base (F CFA) *</label>
                        <input type="number" name="base_salary" value="100000" min="0" step="5000" class="form-control fw-bold" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">N° CNPS (Optionnel)</label>
                        <input type="text" name="cnps_number" class="form-control font-monospace" placeholder="Ex: 1234567890">
                    </div>
                </div>
                <div class="row g-2 mb-0">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Téléphone</label>
                        <input type="text" name="phone" class="form-control" placeholder="+225 07 ...">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Date d'embauche</label>
                        <input type="date" name="hire_date" value="{{ date('Y-m-d') }}" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Enregistrer le Salarié</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALE 2 : MODIFIER FICHE SALARIALE -->
<div class="modal fade" id="editSalaryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editSalaryForm" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            @method('PUT')
            <div class="modal-header bg-dark text-white rounded-top-4">
                <h5 class="modal-title fw-bold">Fiche Salariale : <span id="editEmpName" class="text-warning"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Poste *</label>
                        <input type="text" name="position" id="editEmpPosition" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Service *</label>
                        <input type="text" name="department" id="editEmpDepartment" class="form-control" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-success">Salaire de Base Mensuel (F) *</label>
                        <input type="number" name="base_salary" id="editEmpSalary" min="0" step="5000" class="form-control fw-bold" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">N° CNPS</label>
                        <input type="text" name="cnps_number" id="editEmpCnps" class="form-control font-monospace">
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small">Téléphone</label>
                    <input type="text" name="phone" id="editEmpPhone" class="form-control">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALE 3 : VALIDER LE SALAIRE & GÉNÉRER LE BULLETIN (LÉGISLATION IVOIRIENNE) -->
<div class="modal fade" id="paySalaryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="paySalaryForm" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <input type="hidden" name="period" value="{{ $selectedMonth }}">
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-file-earmark-check-fill text-warning me-2"></i>Validation Paie (Législation CI) — <span id="payEmpName"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- 1. Gains & Situation Familiale -->
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Salaire de Base (F) *</label>
                        <input type="number" name="base_salary" id="payBaseSalary" min="0" step="any" class="form-control fw-bold" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-primary">Primes / Transport (F)</label>
                        <input type="number" name="bonuses" id="payBonuses" value="0" min="0" step="500" class="form-control fw-bold">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark">Parts Fiscales (RICF) *</label>
                        <select name="fiscal_parts" id="payFiscalParts" class="form-select fw-bold">
                            <option value="1">1,0 part (Célibataire sans enfant)</option>
                            <option value="1.5">1,5 part (Célibataire 1 enfant)</option>
                            <option value="2">2,0 parts (Marié sans enf. / Célib. 2 enf.)</option>
                            <option value="2.5">2,5 parts (Marié 1 enfant)</option>
                            <option value="3">3,0 parts (Marié 2 enfants)</option>
                            <option value="3.5">3,5 parts (Marié 3 enfants)</option>
                            <option value="4">4,0 parts (Marié 4 enfants)</option>
                            <option value="4.5">4,5 parts (Marié 5 enfants)</option>
                            <option value="5">5,0 parts (Maximum légal DGI)</option>
                        </select>
                    </div>
                </div>

                <!-- 2. Retenues Légales Salarié (CNPS Pension & ITS) -->
                <div class="p-3 rounded-3 border bg-light mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase text-danger">
                            <i class="bi bi-shield-exclamation me-1"></i>Retenues Légales Salarié (CNPS Pension & ITS DGI)
                        </span>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="autoTaxToggle" checked>
                            <label class="form-check-label small fw-semibold" for="autoTaxToggle">Calcul auto</label>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">CNPS Pension ({{ $taxConfig['cnps_employee_rate'] ?? 6.3 }}%)</label>
                            <input type="number" name="cnps_deduction" id="payCnps" value="0" min="0" step="any" class="form-control form-control-sm fw-bold text-danger">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">ITS Net (Impôt Salaire)</label>
                            <input type="number" name="its_deduction" id="payIts" value="0" min="0" step="any" class="form-control form-control-sm fw-bold text-danger">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Autres Retenues (F)</label>
                            <input type="number" name="other_deductions" id="payOtherDed" value="0" min="0" step="any" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>

                <!-- 3. Charges Patronales (FDFP & CNPS Employeur - hors salaire net) -->
                <div class="p-3 rounded-3 border border-info-subtle bg-info-subtle bg-opacity-25 mb-3">
                    <div class="small fw-bold text-uppercase text-primary mb-2">
                        <i class="bi bi-building-gear me-1"></i>Charges Patronales (À la charge de l'Hôtel — Non déduites du salarié)
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">FDFP ({{ $taxConfig['fdfp_rate'] ?? 1.2 }}% : Taxe Apprentissage + FPC)</label>
                            <input type="number" name="fdfp_employer" id="payFdfpEmployer" value="0" min="0" step="any" class="form-control form-control-sm fw-semibold">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">CNPS Patronale (Retraite + PF + AT)</label>
                            <input type="number" name="cnps_employer" id="payCnpsEmployer" value="0" min="0" step="any" class="form-control form-control-sm fw-semibold">
                        </div>
                    </div>
                </div>

                <!-- 4. Synthèse Salaire Brut, Avances & Net à Payer -->
                <div class="p-3 rounded-3 bg-warning-subtle border border-warning mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold">Salaire Brut Total :</span>
                        <strong id="payGrossDisplay">0 F</strong>
                    </div>
                    <div class="d-flex justify-content-between text-danger fw-semibold mb-1">
                        <span>Avances du mois déduites automatiquement :</span>
                        <strong id="payAdvancesDisplay">0 F</strong>
                    </div>
                    <div class="d-flex justify-content-between text-success fw-bold fs-6 border-top border-warning pt-2 mt-2">
                        <span>NET À PAYER (Sortie de caisse) :</span>
                        <strong id="payNetDisplay">0 F CFA</strong>
                    </div>
                </div>

                <!-- 5. Mode de règlement -->
                <div class="mb-0">
                    <label class="form-label fw-bold small">Mode de règlement *</label>
                    <select name="payment_method" class="form-select fw-semibold" required>
                        <option value="Espèces">💵 Espèces (Caisse)</option>
                        <option value="Virement">🏦 Virement Bancaire</option>
                        <option value="Wave">📱 Wave</option>
                        <option value="Orange Money">🟠 Orange Money</option>
                        <option value="MTN Money">🟡 MTN MoMo</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Valider & Éditer le Bulletin</button>
            </div>
        </form>
    </div>
</div>


<!-- MODALE 4 : PARAMÉTRAGE DES TAUX LÉGAUX (ITS, CNPS, FDFP) -->
<div class="modal fade" id="taxSettingsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('hr.payroll.tax_settings.update') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header bg-dark text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-sliders text-warning me-2"></i>Paramétrage Fiscal & Social (Côte d'Ivoire)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-info border-0 small py-2 mb-3">
                    Modifiez ces taux et plafonds à tout moment en cas d'évolution de la Loi de Finances (DGI) ou des barèmes CNPS / FDFP.
                </div>

                <h6 class="fw-bold text-primary small text-uppercase mb-2">1. Cotisations CNPS & FDFP</h6>
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">CNPS Salarié (%)</label>
                        <input type="number" step="0.01" name="cnps_employee_rate" value="{{ $taxConfig['cnps_employee_rate'] }}" class="form-control form-control-sm fw-bold" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Plafond CNPS Retraite (F)</label>
                        <input type="number" step="1000" name="cnps_ceiling" value="{{ $taxConfig['cnps_ceiling'] }}" class="form-control form-control-sm fw-bold" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-success">Taux FDFP Employeur (%)</label>
                        <input type="number" step="0.01" name="fdfp_rate" value="{{ $taxConfig['fdfp_rate'] }}" class="form-control form-control-sm fw-bold" required>
                    </div>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">CNPS Patronale Retraite (%)</label>
                        <input type="number" step="0.01" name="cnps_employer_retirement_rate" value="{{ $taxConfig['cnps_employer_retirement_rate'] }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">CNPS Patronale PF + AT (%)</label>
                        <input type="number" step="0.01" name="cnps_employer_pf_at_rate" value="{{ $taxConfig['cnps_employer_pf_at_rate'] }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Plafond PF + AT (F)</label>
                        <input type="number" step="1000" name="cnps_pf_at_ceiling" value="{{ $taxConfig['cnps_pf_at_ceiling'] }}" class="form-control form-control-sm" required>
                    </div>
                </div>

                <h6 class="fw-bold text-danger small text-uppercase mb-2">2. Barème Progressif ITS & Charges de Famille (RICF)</h6>
                <div class="mb-3" style="max-width: 320px;">
                    <label class="form-label fw-bold small">Réduction ITS par part supp. (F / part)</label>
                    <input type="number" step="500" name="its_ricf_per_part" value="{{ $taxConfig['its_ricf_per_part'] }}" class="form-control form-control-sm fw-bold" required>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle small mb-0">
                        <thead class="table-light text-uppercase">
                            <tr>
                                <th>Tranche Min (F CFA)</th>
                                <th>Tranche Max (F CFA — vide = illimité)</th>
                                <th class="text-center" style="width: 130px;">Taux ITS (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($taxConfig['its_brackets'] as $idx => $br)
                                <tr>
                                    <td>
                                        <input type="number" step="1000" name="brackets[{{ $idx }}][min]" value="{{ $br['min'] }}" class="form-control form-control-sm" required>
                                    </td>
                                    <td>
                                        <input type="number" step="1000" name="brackets[{{ $idx }}][max]" value="{{ $br['max'] ?? '' }}" class="form-control form-control-sm" placeholder="Illimité">
                                    </td>
                                    <td>
                                        <input type="number" step="0.1" name="brackets[{{ $idx }}][rate]" value="{{ $br['rate'] }}" class="form-control form-control-sm fw-bold text-center" required>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">Enregistrer les Taux</button>
            </div>
        </form>
    </div>
</div>


<script>
const TAX_CONFIG = @json($taxConfig);

function computeIvorianTaxes(gross, parts) {
    const cnpsBase = Math.min(gross, parseFloat(TAX_CONFIG.cnps_ceiling || 3375000));
    const cnpsEmp  = Math.round(cnpsBase * (parseFloat(TAX_CONFIG.cnps_employee_rate || 6.3) / 100));

    let itsBrut = 0;
    for (const br of (TAX_CONFIG.its_brackets || [])) {
        const min  = parseFloat(br.min || 0);
        const max  = (br.max === null || br.max === '') ? Infinity : parseFloat(br.max);
        const rate = parseFloat(br.rate || 0) / 100;
        if (gross > min && rate > 0) {
            itsBrut += (Math.min(gross, max) - min) * rate;
        }
    }

    const ricfPerPart = parseFloat(TAX_CONFIG.its_ricf_per_part || 11000);
    const ricf        = Math.max(0, (parts - 1.0) * ricfPerPart);
    const itsNet      = Math.max(0, Math.round(itsBrut - ricf));

    const fdfp     = Math.round(gross * (parseFloat(TAX_CONFIG.fdfp_rate || 1.2) / 100));
    const pfAtBase = Math.min(gross, parseFloat(TAX_CONFIG.cnps_pf_at_ceiling || 70000));
    const cnpsPatr = Math.round(
        (cnpsBase * (parseFloat(TAX_CONFIG.cnps_employer_retirement_rate || 7.7) / 100)) +
        (pfAtBase * (parseFloat(TAX_CONFIG.cnps_employer_pf_at_rate || 7.75) / 100))
    );

    return { cnpsEmp, itsNet, fdfp, cnpsPatr };
}

document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editSalaryModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            document.getElementById('editSalaryForm').action   = '/hr/payroll/employees/' + btn.getAttribute('data-id');
            document.getElementById('editEmpName').textContent = btn.getAttribute('data-name');
            document.getElementById('editEmpPosition').value   = btn.getAttribute('data-position');
            document.getElementById('editEmpDepartment').value = btn.getAttribute('data-department');
            document.getElementById('editEmpPhone').value      = btn.getAttribute('data-phone') || '';
            document.getElementById('editEmpCnps').value       = btn.getAttribute('data-cnps') || '';
            document.getElementById('editEmpSalary').value     = btn.getAttribute('data-salary');
            const editPartsEl = document.getElementById('editEmpParts');
            if (editPartsEl) editPartsEl.value = btn.getAttribute('data-parts') || '1';
        });
    }

    let currentAdvances = 0;

    function recalcAllPayroll() {
        const base   = parseFloat(document.getElementById('payBaseSalary')?.value || '0');
        const bonus  = parseFloat(document.getElementById('payBonuses')?.value || '0');
        const parts  = parseFloat(document.getElementById('payFiscalParts')?.value || '1');
        const gross  = base + bonus;

        const autoToggle = document.getElementById('autoTaxToggle');
        if (!autoToggle || autoToggle.checked) {
            const taxes = computeIvorianTaxes(gross, parts);
            if (document.getElementById('payCnps'))         document.getElementById('payCnps').value         = taxes.cnpsEmp;
            if (document.getElementById('payIts'))          document.getElementById('payIts').value          = taxes.itsNet;
            if (document.getElementById('payFdfpEmployer')) document.getElementById('payFdfpEmployer').value = taxes.fdfp;
            if (document.getElementById('payCnpsEmployer')) document.getElementById('payCnpsEmployer').value = taxes.cnpsPatr;
        }

        const cnps  = parseFloat(document.getElementById('payCnps')?.value || '0');
        const its   = parseFloat(document.getElementById('payIts')?.value || '0');
        const other = parseFloat(document.getElementById('payOtherDed')?.value || '0');
        const net   = Math.max(0, gross - (cnps + its + other + currentAdvances));

        if (document.getElementById('payGrossDisplay')) {
            document.getElementById('payGrossDisplay').textContent = gross.toLocaleString('fr-FR') + ' F';
        }
        if (document.getElementById('payNetDisplay')) {
            document.getElementById('payNetDisplay').textContent = net.toLocaleString('fr-FR') + ' F CFA';
        }
    }

    const payModal = document.getElementById('paySalaryModal');
    if (payModal) {
        payModal.addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            currentAdvances = parseFloat(btn.getAttribute('data-advances') || '0');
            document.getElementById('paySalaryForm').action           = '/hr/payroll/pay/' + btn.getAttribute('data-id');
            document.getElementById('payEmpName').textContent         = btn.getAttribute('data-name');
            document.getElementById('payBaseSalary').value            = btn.getAttribute('data-salary');
            if (document.getElementById('payBonuses'))      document.getElementById('payBonuses').value      = 0;
            if (document.getElementById('payFiscalParts'))  document.getElementById('payFiscalParts').value  = btn.getAttribute('data-parts') || '1';
            if (document.getElementById('payOtherDed'))     document.getElementById('payOtherDed').value     = 0;
            if (document.getElementById('autoTaxToggle'))   document.getElementById('autoTaxToggle').checked = true;
            document.getElementById('payAdvancesDisplay').textContent = '-' + currentAdvances.toLocaleString('fr-FR') + ' F';
            recalcAllPayroll();
        });
    }

    ['payBaseSalary', 'payBonuses', 'payFiscalParts', 'payCnps', 'payIts', 'payOtherDed', 'autoTaxToggle'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', recalcAllPayroll);
            el.addEventListener('change', recalcAllPayroll);
        }
    });
});
</script>

@endsection
