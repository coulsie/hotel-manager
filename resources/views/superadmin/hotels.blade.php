@extends('layouts.app')

@section('title', 'Tour de Contrôle Super-Admin - Parc Hôtelier SaaS')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-globe2 text-primary me-2"></i>Tour de Contrôle <span class="text-primary">SaaS & Licences</span>
            </h2>
            <p class="text-muted small mb-0">
                Empreinte matérielle de ce serveur : <code class="fw-bold text-dark">{{ $currentFingerprint }}</code>
            </p>
        </div>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="collapse" data-bs-target="#newHotelCollapse">
            <i class="bi bi-building-add me-1"></i> Déployer un Nouvel Hôtel
        </button>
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

    @if(($stats['expiring_soon_count'] ?? 0) > 0)
        <div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <i class="bi bi-clock-history text-danger fs-5 me-2"></i>
                <strong>Attention : {{ $stats['expiring_soon_count'] }} établissement(s)</strong> arrivent à échéance dans moins de 7 jours (ou sont expirés).
            </div>
            <a href="{{ route('superadmin.hotels.index', ['status' => 'expiring']) }}" class="btn btn-sm btn-warning fw-bold rounded-pill px-3">
                Afficher les échéances proches
            </a>
        </div>
    @endif

    <!-- KPIs SaaS & Revenus -->
    <div class="row g-3 mb-4">
        <div class="col-md-2">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75" style="font-size:0.7rem;">Parc Total</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['total_hotels'], 0, ',', ' ') }}</h3>
                    <div class="small opacity-75">Hôtels</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75" style="font-size:0.7rem;">Revenu Mensuel Cloud (MRR)</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['monthly_mrr'], 0, ',', ' ') }} <small class="fs-6 fw-normal">F</small></h3>
                    <div class="small opacity-90">Par mois récurrent</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75" style="font-size:0.7rem;">Encaissé ce Mois / Année</div>
                    <h4 class="fw-bold mb-0 mt-1">{{ number_format($stats['collected_this_month'], 0, ',', ' ') }} <small class="fs-6 fw-normal">F</small></h4>
                    <div class="small opacity-90">Année : <strong>{{ number_format($stats['collected_this_year'], 0, ',', ' ') }} F</strong></div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #0284c7 0%, #38bdf8 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75" style="font-size:0.7rem;">Cloud Actifs</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['cloud_active'] }}</h3>
                    <div class="small opacity-75">En ligne</div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75" style="font-size:0.7rem;">Licences Wi-Fi</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['local_licenses'] }}</h3>
                    <div class="small opacity-75">Serveurs locaux</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire Repliable Nouveau Client Hôtel -->
    <div class="collapse {{ $errors->any() ? 'show' : '' }} mb-4" id="newHotelCollapse">
        <div class="card border-0 shadow-sm rounded-4">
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
                        <label class="form-label small fw-bold">Téléphone (WhatsApp)</label>
                        <input type="text" name="phone" class="form-control form-control-sm" placeholder="2250700000000">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Mode Déploiement *</label>
                        <select name="deployment_mode" class="form-select form-select-sm">
                            <option value="cloud">☁️ Cloud SaaS</option>
                            <option value="local">📡 Local Wi-Fi</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Formule & Tarif Mensuel (F) *</label>
                        <div class="input-group input-group-sm">
                            <select name="plan_type" class="form-select">
                                <option value="monthly">Mensuel</option>
                                <option value="annual">Annuel</option>
                                <option value="lifetime">Acquisition</option>
                            </select>
                            <input type="number" name="monthly_fee" class="form-control" value="50000" min="0" required>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Chambres Max *</label>
                        <input type="number" name="max_rooms" class="form-control form-control-sm" value="30" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Échéance</label>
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
    </div>

    <!-- Barre de Recherche & Filtres Multicritères (Scalable pour des milliers d'hôtels) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('superadmin.hotels.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light"><i class="bi bi-search text-primary"></i></span>
                        <input type="text" name="q" class="form-control" value="{{ $search }}"
                               placeholder="Rechercher par nom d'hôtel, ville, e-mail ou téléphone...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Tous les statuts</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>✅ Actifs uniquement</option>
                        <option value="expiring" {{ $status === 'expiring' ? 'selected' : '' }}>⏳ Échéance &lt; 7 jours / Expirés</option>
                        <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>⛔ Suspendus</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="mode" class="form-select form-select-sm">
                        <option value="all" {{ $mode === 'all' ? 'selected' : '' }}>Tous les modes</option>
                        <option value="cloud" {{ $mode === 'cloud' ? 'selected' : '' }}>☁️ Cloud SaaS</option>
                        <option value="local" {{ $mode === 'local' ? 'selected' : '' }}>📡 Local Wi-Fi</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary fw-bold w-100">Filtrer</button>
                    @if($search !== '' || $status !== 'all' || $mode !== 'all')
                        <a href="{{ route('superadmin.hotels.index') }}" class="btn btn-sm btn-outline-secondary" title="Réinitialiser">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau Paginé du Parc Hôtelier -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white fw-bold py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <span><i class="bi bi-list-check text-primary me-2"></i>Parc des Hôtels Déployés</span>
            <span class="badge bg-light text-dark border">
                Page {{ $hotels->currentPage() }} / {{ $hotels->lastPage() }} ({{ number_format($hotels->total(), 0, ',', ' ') }} résultats)
            </span>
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
                    @forelse($hotels as $h)
                        @php
                            $isExpiringSoon = $h->plan_type !== 'lifetime' && $h->expires_at && $h->expires_at->lte(now()->addDays(7));
                            $waPhone = preg_replace('/[^0-9]/', '', (string) $h->phone);
                            if (strlen($waPhone) === 10) {
                                $waPhone = '225' . $waPhone;
                            }
                            $waMsg = "Bonjour Direction {$h->name},\n\n"
                                . "Votre abonnement Hotel Manager ({$h->monthly_fee} F CFA/mois) arrive à échéance le "
                                . ($h->expires_at?->format('d/m/Y') ?? 'ce jour')
                                . ".\nMerci de procéder au règlement afin de maintenir la continuité de vos services.\n\nCordialement, Support Hotel Manager.";
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('superadmin.hotels.show', $h->id) }}" class="fw-bold text-dark text-decoration-none">
                                    {{ $h->name }}
                                </a>
                                <div class="text-muted">
                                    {{ $h->city }} • {{ $h->users_count }} agent(s) • {{ $h->payments_count }} règlement(s)
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $h->deployment_mode === 'cloud' ? 'bg-info-subtle text-info-emphasis' : 'bg-warning-subtle text-warning-emphasis' }} rounded-pill px-2">
                                    {{ $h->deployment_mode === 'cloud' ? '☁️ CLOUD' : '📡 LOCAL WI-FI' }}
                                </span>
                                <span class="ms-1 fw-semibold text-uppercase">{{ $h->plan_type }}</span>
                            </td>
                            <td class="fw-bold text-success">{{ number_format($h->monthly_fee, 0, ',', ' ') }} F/mois</td>
                            <td>
                                @if($h->plan_type === 'lifetime')
                                    <span class="text-muted">♾️ Illimitée</span>
                                @else
                                    <span class="{{ $isExpiringSoon ? 'text-danger fw-bold' : '' }}">
                                        {{ $h->expires_at?->format('d/m/Y') ?? 'N/A' }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $h->status === 'active' ? 'bg-success' : 'bg-danger' }} rounded-pill px-3">
                                    {{ strtoupper($h->status) }}
                                </span>
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('superadmin.hotels.show', $h->id) }}"
                                   class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold me-1"
                                   title="Ouvrir la fiche détaillée, licence et historique">
                                    <i class="bi bi-eye-fill"></i> Fiche
                                </a>

                                <form action="{{ route('superadmin.hotels.impersonate', $h->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-info text-white rounded-pill px-3 fw-bold me-1"
                                            title="Se connecter dans cet hôtel en Mode Assistance">
                                        <i class="bi bi-headset"></i> Assistance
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
                                            title="Encaisser un abonnement">
                                        <i class="bi bi-cash-coin"></i> Encaisser
                                    </button>

                                    @if(!empty($waPhone))
                                        <a href="https://whatsapp.com{{ $waPhone }}&text={{ rawurlencode($waMsg) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-success rounded-pill px-2 fw-bold me-1"
                                           title="Envoyer un rappel d'échéance sur WhatsApp">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                    @endif
                                @endif

                                <button type="button"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editHotelModal"
                                        data-hotel="{{ json_encode([
                                            'id' => $h->id,
                                            'name' => $h->name,
                                            'city' => $h->city,
                                            'phone' => $h->phone,
                                            'email' => $h->email,
                                            'deployment_mode' => $h->deployment_mode,
                                            'plan_type' => $h->plan_type,
                                            'monthly_fee' => $h->monthly_fee,
                                            'max_rooms' => $h->max_rooms,
                                            'expires_at' => $h->expires_at?->format('Y-m-d'),
                                            'machine_fingerprint' => $h->machine_fingerprint,
                                        ]) }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-2 fw-bold me-1"
                                        title="Modifier cet établissement">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form action="{{ route('superadmin.hotels.toggle', $h->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $h->status === 'active' ? 'btn-outline-danger' : 'btn-primary' }} rounded-pill px-3 fw-bold">
                                        {{ $h->status === 'active' ? 'Suspendre' : 'Réactiver' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                Aucun établissement ne correspond à votre recherche.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($hotels->hasPages())
            <div class="card-footer bg-white py-3 px-4">
                {{ $hotels->links() }}
            </div>
        @endif
    </div>

    <!-- Journal Global des 15 Derniers Encaissements SaaS -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-dark text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center">
            <span><i class="bi bi-receipt-cutoff text-warning me-2"></i>Derniers Encaissements d'Abonnements SaaS</span>
            <span class="badge bg-secondary">15 dernières transactions</span>
        </div>
        <div class="table-responsive">
                       <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase" style="font-size: 0.72rem;">
                    <tr>
                        <th class="ps-4">Reçu N°</th>
                        <th>Date</th>
                        <th>Hôtel</th>
                        <th>Période Couverte</th>
                        <th>Mode</th>
                        <th class="text-end">Montant</th>
                        <th class="text-end pe-4">Documents</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPayments as $pay)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-primary">{{ $pay->receipt_number }}</div>
                                @if($pay->fne_status === 'certified' && !empty($pay->fne_reference))
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle" style="font-size: 0.68rem;">
                                        <i class="bi bi-patch-check-fill me-1"></i>{{ $pay->fne_reference }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $pay->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="fw-semibold">{{ $pay->hotel?->name ?? 'Hôtel supprimé' }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis me-1">{{ $pay->months_count }} mois</span>
                                {{ $pay->period_start?->format('d/m/Y') }} &rarr; {{ $pay->period_end?->format('d/m/Y') }}
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ strtoupper(str_replace('_', ' ', $pay->payment_method)) }}</span></td>
                            <td class="text-end fw-bold text-success">{{ number_format((float) $pay->amount, 0, ',', ' ') }} F CFA</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('superadmin.payments.receipt', $pay->id) }}" target="_blank"
                                   class="btn btn-sm btn-outline-dark rounded-pill px-2 me-1"
                                   title="Imprimer le Reçu Ordinaire">
                                    <i class="bi bi-receipt"></i> Reçu
                                </a>
                                @if($pay->fne_status === 'certified' && !empty($pay->invoice_id))
                                    <a href="{{ route('superadmin.payments.fne_invoice', $pay->id) }}" target="_blank"
                                       class="btn btn-sm btn-success rounded-pill px-2 fw-bold"
                                       title="Imprimer la Facture Normalisée FNE (DGI)">
                                        <i class="bi bi-patch-check-fill"></i> FNE
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Aucun encaissement SaaS enregistré pour le moment.</td>
                        </tr>
                    @endforelse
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
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Téléphone / WhatsApp</label>
                            <input type="text" name="phone" id="edit_hotel_phone" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">E-mail de contact</label>
                            <input type="email" name="email" id="edit_hotel_email" class="form-control">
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

<!-- Modale Encaissement Abonnement SaaS -->
<!-- Modale Encaissement Abonnement SaaS (Multi-Devises XOF / EUR / USD / GBP) -->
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
                            <label class="form-label small fw-bold">Devise de règlement *</label>
                            <select name="currency_code" id="renew_currency_code" class="form-select fw-bold" required>
                                <option value="XOF">🇨🇮 Franc CFA (XOF)</option>
                                <option value="EUR">🇪🇺 Euro (EUR €)</option>
                                <option value="USD">🇺🇸 Dollar US (USD $)</option>
                                <option value="GBP">🇬🇧 Livre Sterling (GBP £)</option>
                            </select>
                        </div>

                        <div class="col-md-6 d-none" id="renew_foreign_wrapper">
                            <label class="form-label small fw-bold text-primary">Montant en devise étrangère *</label>
                            <input type="number" step="0.01" min="0" name="foreign_amount" id="renew_foreign_amount" class="form-control fw-bold text-primary">
                            <div class="form-text small" id="renew_rate_hint"></div>
                        </div>

                        <div class="col-md-6" id="renew_xof_wrapper">
                            <label class="form-label small fw-bold">Équivalent encaissé (F CFA) *</label>
                            <input type="number" name="amount" id="renew_amount" class="form-control fw-bold text-success" min="0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mode de paiement *</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="wave">🧡 Wave Mobile Money</option>
                                <option value="orange_money">🍊 Orange Money</option>
                                <option value="mtn_momo">💛 MTN MoMo</option>
                                <option value="moov_money">🔵 Moov Money</option>
                                <option value="virement">🏦 Virement Bancaire / SEPA</option>
                                <option value="card">💳 Carte Bancaire Internationale</option>
                                <option value="cash">💵 Espèces</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Référence Transaction</label>
                            <input type="text" name="reference" class="form-control" placeholder="Ex: WV-849201">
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


<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Modale Modification Hôtel
    const editModal = document.getElementById('editHotelModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const hotel = JSON.parse(button.getAttribute('data-hotel') || '{}');

            document.getElementById('editHotelForm').action      = '/superadmin/hotels/' + hotel.id;
            document.getElementById('edit_hotel_name').value     = hotel.name || '';
            document.getElementById('edit_hotel_city').value     = hotel.city || '';
            document.getElementById('edit_hotel_phone').value    = hotel.phone || '';
            document.getElementById('edit_hotel_email').value    = hotel.email || '';
            document.getElementById('edit_hotel_mode').value     = hotel.deployment_mode || 'cloud';
            document.getElementById('edit_hotel_plan').value     = hotel.plan_type || 'monthly';
            document.getElementById('edit_hotel_fee').value      = hotel.monthly_fee ?? 0;
            document.getElementById('edit_hotel_rooms').value    = hotel.max_rooms ?? 30;
            document.getElementById('edit_hotel_expires').value  = hotel.expires_at || '';
            document.getElementById('edit_hotel_fp').value       = hotel.machine_fingerprint || '';
        });
    }

    // 2. Modale Encaissement Abonnement
    // 2. Modale Encaissement Abonnement Multi-Devises
    @php $saasEditor = \App\Models\HotelSetting::saasEditor(); @endphp
    const saasRates = {
        XOF: 1,
        EUR: {{ (float) ($saasEditor->eur_rate ?? 655.957) }},
        USD: {{ (float) ($saasEditor->usd_rate ?? 610) }},
        GBP: {{ (float) ($saasEditor->gbp_rate ?? 770) }}
    };

    let currentMonthlyFee = 0;
    const renewModal     = document.getElementById('renewHotelModal');
    const monthsInput    = document.getElementById('renew_months_count');
    const currencySelect = document.getElementById('renew_currency_code');
    const foreignWrap    = document.getElementById('renew_foreign_wrapper');
    const foreignInput   = document.getElementById('renew_foreign_amount');
    const rateHint       = document.getElementById('renew_rate_hint');
    const amountInput    = document.getElementById('renew_amount');

    function recalcRenewAmount() {
        const months   = parseInt(monthsInput.value || '1', 10);
        const currency = currencySelect.value;
        const rate     = saasRates[currency] || 1;
        const baseXof  = currentMonthlyFee * months;

        if (currency === 'XOF') {
            foreignWrap.classList.add('d-none');
            amountInput.readOnly = false;
            amountInput.value    = baseXof;
        } else {
            foreignWrap.classList.remove('d-none');
            amountInput.readOnly = true;
            const suggestedForeign = (baseXof / rate).toFixed(2);
            foreignInput.value     = suggestedForeign;
            amountInput.value      = Math.round(parseFloat(suggestedForeign) * rate);
            rateHint.textContent   = 'Taux appliqué : 1 ' + currency + ' = ' + rate + ' F CFA';
        }
    }

    if (renewModal) {
        renewModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const hotelId   = button.getAttribute('data-hotel-id');
            const hotelName = button.getAttribute('data-hotel-name');
            currentMonthlyFee = parseInt(button.getAttribute('data-monthly-fee') || '0', 10);

            document.getElementById('renewHotelForm').action         = '/superadmin/hotels/' + hotelId + '/renew';
            document.getElementById('renew_hotel_title').textContent = hotelName;
            monthsInput.value    = '1';
            currencySelect.value = 'XOF';
            recalcRenewAmount();
        });

        monthsInput.addEventListener('change', recalcRenewAmount);
        currencySelect.addEventListener('change', recalcRenewAmount);
        foreignInput.addEventListener('input', function () {
            const currency = currencySelect.value;
            const rate     = saasRates[currency] || 1;
            const val      = parseFloat(this.value || '0');
            amountInput.value = Math.round(val * rate);
        });
    }

});
</script>
@endsection
