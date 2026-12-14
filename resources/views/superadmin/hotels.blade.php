@extends('layouts.app')

@section('title', 'Tour de Contrôle Super-Admin - Hôtels & Licences')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-globe2 text-primary me-2"></i>Tour de Contrôle <span class="text-primary">Hôtels, Abonnements & Licences</span>
            </h2>
            <p class="text-muted small mb-0">
                Empreinte matérielle de ce serveur : <code class="fw-bold text-dark">{{ $currentFingerprint }}</code>
            </p>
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-exclamation-octagon-fill me-2"></i><strong>Impossible d'enregistrer l'établissement :</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- KPIs SaaS & Licences -->
       <!-- KPIs SaaS & Licences -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Total Hôtels Clients</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['total_hotels'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Revenu Mensuel Cloud (MRR)</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['monthly_mrr'], 0, ',', ' ') }} <small class="fs-6 fw-normal">F CFA</small></h3>
                    <div class="small mt-1 opacity-90">
                        Encaissé ce mois : <strong>{{ number_format($stats['collected_this_month'] ?? 0, 0, ',', ' ') }} F</strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #0284c7 0%, #38bdf8 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Abonnements Cloud Actifs</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['cloud_active'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Licences Locales Wi-Fi</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['local_licenses'] }}</h3>
                </div>
            </div>
        </div>
    </div>


    <!-- Formulaire Nouveau Client Hôtel -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-dark text-white fw-bold py-3 px-4">
            <i class="bi bi-building-add text-warning me-2"></i>Déployer un Nouvel Hôtel (Cloud Mensuel ou Licence Locale Wi-Fi)
        </div>
        <div class="card-body p-4">
            <form action="{{ route('superadmin.hotels.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Nom de l'Hôtel *</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Ex: Hôtel Ivoire Palace" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Ville *</label>
                    <input type="text" name="city" class="form-control form-control-sm" value="Abidjan" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Mode Déploiement *</label>
                    <select name="deployment_mode" class="form-select form-select-sm">
                        <option value="cloud">☁️ Cloud SaaS</option>
                        <option value="local">📡 Local Wi-Fi</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Formule *</label>
                    <select name="plan_type" class="form-select form-select-sm">
                        <option value="monthly">Mensuel</option>
                        <option value="annual">Annuel</option>
                        <option value="lifetime">Acquisition Définitive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Tarif Mensuel (F CFA) *</label>
                    <input type="number" name="monthly_fee" class="form-control form-control-sm" value="50000" min="0" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label small fw-bold">Chambres Max *</label>
                    <input type="number" name="max_rooms" class="form-control form-control-sm" value="30" min="1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Échéance (si abo)</label>
                    <input type="date" name="expires_at" class="form-control form-control-sm" value="{{ now()->addMonth()->format('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Empreinte PC (si Local)</label>
                    <input type="text" name="machine_fingerprint" class="form-control form-control-sm" placeholder="Optionnel en Cloud">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Nom Admin Hôtel *</label>
                    <input type="text" name="admin_name" class="form-control form-control-sm" placeholder="Directeur" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Email & Matricule Admin *</label>
                    <div class="input-group input-group-sm">
                        <input type="email" name="admin_email" class="form-control" placeholder="admin@hotel.ci" required>
                        <input type="text" name="admin_matricule" class="form-control" placeholder="ADM01" required>
                    </div>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-key-fill me-1"></i> Créer l'Hôtel & Générer sa Clé de Licence
                    </button>
                </div>
            </form>
        </div>
    </div>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white fw-bold py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <span><i class="bi bi-list-check text-primary me-2"></i>Parc des Hôtels Déployés</span>
            <span class="badge bg-light text-dark border">{{ $hotels->count() }} établissement(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase" style="font-size: 0.72rem;">
                    <tr>
                        <th class="ps-4">Établissement</th>
                        <th>Mode & Formule</th>
                        <th>Tarif Mensuel</th>
                        <th>Échéance</th>
                        <th>Statut</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hotels as $h)
                        @php
                            $paymentsPayload = $h->payments->map(fn ($p) => [
                                'receipt_number' => $p->receipt_number,
                                'date'           => $p->created_at?->format('d/m/Y H:i'),
                                'months_count'   => $p->months_count,
                                'amount'         => number_format((float) $p->amount, 0, ',', ' ') . ' F CFA',
                                'payment_method' => strtoupper(str_replace('_', ' ', $p->payment_method)),
                                'reference'      => $p->reference ?: '—',
                                'period'         => $p->period_start?->format('d/m/Y') . ' -> ' . $p->period_end?->format('d/m/Y'),
                            ])->values();
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $h->name }}</div>
                                <div class="text-muted">{{ $h->city }} • {{ $h->users_count }} utilisateur(s)</div>
                            </td>
                            <td>
                                <span class="badge {{ $h->deployment_mode === 'cloud' ? 'bg-info-subtle text-info-emphasis' : 'bg-warning-subtle text-warning-emphasis' }} rounded-pill px-2">
                                    {{ $h->deployment_mode === 'cloud' ? '☁️ CLOUD' : '📡 LOCAL WI-FI' }}
                                </span>
                                <span class="ms-1 fw-semibold text-uppercase">{{ $h->plan_type }}</span>
                            </td>
                            <td class="fw-bold text-success">{{ number_format($h->monthly_fee, 0, ',', ' ') }} F/mois</td>
                            <td>{{ $h->plan_type === 'lifetime' ? '♾️ Illimitée' : ($h->expires_at?->format('d/m/Y') ?? 'N/A') }}</td>
                            <td>
                                <span class="badge {{ $h->status === 'active' ? 'bg-success' : 'bg-danger' }} rounded-pill px-3">
                                    {{ strtoupper($h->status) }}
                                </span>
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <button type="button"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editHotelModal"
                                        data-hotel="{{ json_encode([
                                            'id' => $h->id,
                                            'name' => $h->name,
                                            'city' => $h->city,
                                            'deployment_mode' => $h->deployment_mode,
                                            'plan_type' => $h->plan_type,
                                            'monthly_fee' => $h->monthly_fee,
                                            'max_rooms' => $h->max_rooms,
                                            'expires_at' => $h->expires_at?->format('Y-m-d'),
                                            'machine_fingerprint' => $h->machine_fingerprint,
                                        ]) }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold me-1"
                                        title="Modifier cet établissement">
                                    <i class="bi bi-pencil-square"></i> Modifier
                                </button>

                                <form action="{{ route('superadmin.hotels.reset_password', $h->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Réinitialiser le mot de passe de l\'administrateur de {{ addslashes($h->name) }} ?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-bold me-1"
                                            title="Réinitialiser le mot de passe Admin">
                                        <i class="bi bi-key-fill"></i> MDP
                                    </button>
                                </form>

                                @if($h->plan_type !== 'lifetime')
                                    <button type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#renewHotelModal"
                                            data-hotel-id="{{ $h->id }}"
                                            data-hotel-name="{{ $h->name }}"
                                            data-monthly-fee="{{ $h->monthly_fee }}"
                                            class="btn btn-sm btn-success rounded-pill px-3 fw-bold me-1"
                                            title="Encaisser un abonnement mensuel">
                                        <i class="bi bi-cash-coin me-1"></i> Encaisser
                                    </button>
                                @endif

                                <button type="button"
                                        data-bs-toggle="modal"
                                        data-bs-target="#paymentsHistoryModal"
                                        data-hotel-name="{{ $h->name }}"
                                        data-payments="{{ json_encode($paymentsPayload) }}"
                                        class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold me-1"
                                        title="Voir l'historique des paiements de cet hôtel">
                                    <i class="bi bi-receipt"></i> Paiements ({{ $h->payments->count() }})
                                </button>

                                <form action="{{ route('superadmin.hotels.toggle', $h->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $h->status === 'active' ? 'btn-outline-danger' : 'btn-primary' }} rounded-pill px-3 fw-bold">
                                        {{ $h->status === 'active' ? 'Suspendre' : 'Réactiver' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 1. Modale Modification Établissement -->
<div class="modal fade" id="editHotelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Modifier l'Établissement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editHotelForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nom de l'Hôtel *</label>
                            <input type="text" name="name" id="edit_hotel_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Ville *</label>
                            <input type="text" name="city" id="edit_hotel_city" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Mode Déploiement *</label>
                            <select name="deployment_mode" id="edit_hotel_mode" class="form-select">
                                <option value="cloud">☁️ Cloud SaaS</option>
                                <option value="local">📡 Local Wi-Fi</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Formule *</label>
                            <select name="plan_type" id="edit_hotel_plan" class="form-select">
                                <option value="monthly">Mensuel</option>
                                <option value="annual">Annuel</option>
                                <option value="lifetime">Acquisition Définitive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tarif Mensuel (F CFA) *</label>
                            <input type="number" name="monthly_fee" id="edit_hotel_fee" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Chambres Max *</label>
                            <input type="number" name="max_rooms" id="edit_hotel_rooms" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Échéance</label>
                            <input type="date" name="expires_at" id="edit_hotel_expires" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Empreinte PC (si Local)</label>
                            <input type="text" name="machine_fingerprint" id="edit_hotel_fp" class="form-control" placeholder="Optionnel">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Enregistrer & Régénérer la Clé</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 2. Modale Encaissement Abonnement SaaS -->
<div class="modal fade" id="renewHotelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-cash-coin me-2"></i>Encaisser un Abonnement SaaS</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="renewHotelForm" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-light border rounded-3 py-2 px-3 mb-3 small">
                        Établissement : <strong id="renew_hotel_title" class="text-dark"></strong>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Durée réglée (mois) *</label>
                            <select name="months_count" id="renew_months_count" class="form-select" required>
                                <option value="1">1 mois</option>
                                <option value="2">2 mois</option>
                                <option value="3">3 mois (Trimestre)</option>
                                <option value="6">6 mois (Semestre)</option>
                                <option value="12">12 mois (Annuel)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Montant encaissé (F CFA) *</label>
                            <input type="number" name="amount" id="renew_amount" class="form-control fw-bold text-success" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mode de paiement *</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="wave">🧡 Wave Mobile Money</option>
                                <option value="orange_money">🍊 Orange Money</option>
                                <option value="mtn_momo">💛 MTN MoMo</option>
                                <option value="moov_money">🔵 Moov Money</option>
                                <option value="virement">🏦 Virement Bancaire</option>
                                <option value="cash">💵 Espèces</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Référence Transaction</label>
                            <input type="text" name="reference" class="form-control" placeholder="Ex: TXN-884920">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Observation / Note</label>
                            <input type="text" name="notes" class="form-control" placeholder="Optionnel">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i> Valider & Prolonger
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. Modale Historique des Paiements par Hôtel -->
<div class="modal fade" id="paymentsHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-receipt text-warning me-2"></i>Historique des Paiements — <span id="history_hotel_name"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light text-uppercase" style="font-size: 0.72rem;">
                            <tr>
                                <th class="ps-4">Reçu N°</th>
                                <th>Date</th>
                                <th>Durée & Période</th>
                                <th>Mode</th>
                                <th>Référence</th>
                                <th class="text-end pe-4">Montant</th>
                            </tr>
                        </thead>
                        <tbody id="payments_history_tbody">
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Aucun paiement enregistré.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Modale Modification Hôtel
    const editModal = document.getElementById('editHotelModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const hotel = JSON.parse(button.getAttribute('data-hotel') || '{}');

            document.getElementById('editHotelForm').action     = '/superadmin/hotels/' + hotel.id;
            document.getElementById('edit_hotel_name').value    = hotel.name || '';
            document.getElementById('edit_hotel_city').value    = hotel.city || '';
            document.getElementById('edit_hotel_mode').value    = hotel.deployment_mode || 'cloud';
            document.getElementById('edit_hotel_plan').value    = hotel.plan_type || 'monthly';
            document.getElementById('edit_hotel_fee').value     = hotel.monthly_fee ?? 0;
            document.getElementById('edit_hotel_rooms').value   = hotel.max_rooms ?? 30;
            document.getElementById('edit_hotel_expires').value = hotel.expires_at || '';
            document.getElementById('edit_hotel_fp').value      = hotel.machine_fingerprint || '';
        });
    }

    // 2. Modale Encaissement Abonnement
    let currentMonthlyFee = 0;
    const renewModal  = document.getElementById('renewHotelModal');
    const monthsInput = document.getElementById('renew_months_count');
    const amountInput = document.getElementById('renew_amount');

    if (renewModal) {
        renewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const hotelId   = button.getAttribute('data-hotel-id');
            const hotelName = button.getAttribute('data-hotel-name');
            currentMonthlyFee = parseInt(button.getAttribute('data-monthly-fee') || '0', 10);

            document.getElementById('renewHotelForm').action         = '/superadmin/hotels/' + hotelId + '/renew';
            document.getElementById('renew_hotel_title').textContent = hotelName;
            monthsInput.value = '1';
            amountInput.value = currentMonthlyFee;
        });

        monthsInput.addEventListener('change', function () {
            const m = parseInt(this.value || '1', 10);
            amountInput.value = currentMonthlyFee * m;
        });
    }

    // 3. Modale Historique des Paiements
    const historyModal = document.getElementById('paymentsHistoryModal');
    if (historyModal) {
        historyModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const hotelName = button.getAttribute('data-hotel-name') || '';
            const payments  = JSON.parse(button.getAttribute('data-payments') || '[]');
            const tbody     = document.getElementById('payments_history_tbody');

            document.getElementById('history_hotel_name').textContent = hotelName;

            if (payments.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Aucun paiement mensuel enregistré pour cet établissement.</td></tr>';
                return;
            }

            tbody.innerHTML = payments.map(function (p) {
                return '<tr>'
                    + '<td class="ps-4 fw-bold text-primary">' + p.receipt_number + '</td>'
                    + '<td>' + p.date + '</td>'
                    + '<td><span class="badge bg-info-subtle text-info-emphasis me-1">' + p.months_count + ' mois</span> <span class="text-muted">' + p.period + '</span></td>'
                    + '<td><span class="badge bg-light text-dark border">' + p.payment_method + '</span></td>'
                    + '<td class="text-muted">' + p.reference + '</td>'
                    + '<td class="text-end pe-4 fw-bold text-success">' + p.amount + '</td>'
                    + '</tr>';
            }).join('');
        });
    }
});
</script>
@endsection

