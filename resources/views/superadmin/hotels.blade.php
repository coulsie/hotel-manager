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
        <div class="card-header bg-white fw-bold py-3 px-4 border-bottom">
            <i class="bi bi-list-check text-primary me-2"></i>Parc des Hôtels Déployés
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
                                    <form action="{{ route('superadmin.hotels.renew', $h->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold me-1">
                                            +1 Mois
                                        </button>
                                    </form>
                                @endif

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
<!-- Modale Modification Établissement -->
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
                            <label class="form-label small fw-bold">Empreinte Serveur Local</label>
                            <input type="text" name="machine_fingerprint" id="edit_hotel_fp" class="form-control">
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editModal = document.getElementById('editHotelModal');
    if (!editModal) return;

    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) return;

        const hotel = JSON.parse(button.getAttribute('data-hotel') || '{}');

        document.getElementById('editHotelForm').action    = '/superadmin/hotels/' + hotel.id;
        document.getElementById('edit_hotel_name').value   = hotel.name || '';
        document.getElementById('edit_hotel_city').value   = hotel.city || '';
        document.getElementById('edit_hotel_mode').value   = hotel.deployment_mode || 'cloud';
        document.getElementById('edit_hotel_plan').value   = hotel.plan_type || 'monthly';
        document.getElementById('edit_hotel_fee').value    = hotel.monthly_fee ?? 0;
        document.getElementById('edit_hotel_rooms').value  = hotel.max_rooms ?? 30;
        document.getElementById('edit_hotel_expires').value = hotel.expires_at || '';
        document.getElementById('edit_hotel_fp').value     = hotel.machine_fingerprint || '';
    });
});
</script>
@endsection

 

