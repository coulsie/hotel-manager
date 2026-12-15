@extends('layouts.app')

@section('title', 'Fiche Établissement — ' . $hotel->name)

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <a href="{{ route('superadmin.hotels.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 mb-2">
                <i class="bi bi-arrow-left me-1"></i> Retour à la Tour de Contrôle
            </a>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-building-check text-primary me-2"></i>{{ $hotel->name }}
                <span class="badge {{ $hotel->status === 'active' ? 'bg-success' : 'bg-danger' }} rounded-pill fs-6 ms-2">
                    {{ strtoupper($hotel->status) }}
                </span>
            </h2>
            <p class="text-muted small mb-0">
                {{ $hotel->city }} • Mode : <strong>{{ $hotel->deployment_mode === 'cloud' ? 'Cloud SaaS' : 'Local Wi-Fi' }}</strong> • Formule : <strong class="text-uppercase">{{ $hotel->plan_type }}</strong>
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <form action="{{ route('superadmin.hotels.impersonate', $hotel->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-info text-white rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-headset me-1"></i> Mode Assistance (Ouvrir l'Hôtel)
                </button>
            </form>

            <form action="{{ route('superadmin.hotels.reset_password', $hotel->id) }}" method="POST"
                  onsubmit="return confirm('Réinitialiser le mot de passe Administrateur de {{ addslashes($hotel->name) }} ?');">
                @csrf
                <button type="submit" class="btn btn-warning text-dark rounded-pill px-3 fw-bold">
                    <i class="bi bi-key-fill me-1"></i> Réinitialiser MDP Admin
                </button>
            </form>

            <form action="{{ route('superadmin.hotels.toggle', $hotel->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn {{ $hotel->status === 'active' ? 'btn-outline-danger' : 'btn-success' }} rounded-pill px-3 fw-bold">
                    {{ $hotel->status === 'active' ? 'Suspendre l\'accès' : 'Réactiver l\'accès' }}
                </button>
            </form>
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

    <!-- Jauges d'Utilisation & Indicateurs Clés -->
    @php
        $roomPercent = $hotel->max_rooms > 0 ? min(100, round(($usage['rooms_count'] / $hotel->max_rooms) * 100)) : 0;
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold text-muted">Capacité Chambres</div>
                    <h4 class="fw-bold mt-1 mb-2">{{ $usage['rooms_count'] }} / {{ $hotel->max_rooms }}</h4>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar {{ $roomPercent >= 90 ? 'bg-danger' : 'bg-primary' }}" style="width: {{ $roomPercent }}%;"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold text-muted">Réservations Enregistrées</div>
                    <h4 class="fw-bold text-primary mt-1 mb-0">{{ number_format($usage['reservations_count'], 0, ',', ' ') }}</h4>
                    <div class="small text-muted">Dossiers séjours</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold text-muted">Factures / Reçus Émis</div>
                    <h4 class="fw-bold text-dark mt-1 mb-0">{{ number_format($usage['invoices_count'], 0, ',', ' ') }}</h4>
                    <div class="small text-muted">Encaissements client</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="small text-uppercase fw-bold text-muted">Total Encaissé SaaS</div>
                    <h4 class="fw-bold text-success mt-1 mb-0">{{ number_format($usage['total_paid_saas'], 0, ',', ' ') }} F</h4>
                    <div class="small text-muted">Échéance : {{ $hotel->plan_type === 'lifetime' ? 'Illimitée' : ($hotel->expires_at?->format('d/m/Y') ?? 'N/A') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Clé de Licence Chiffrée (Indispensable pour installations Local Wi-Fi) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-dark text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center">
            <span><i class="bi bi-key-fill text-warning me-2"></i>Clé de Licence Chiffrée & Empreinte Serveur</span>
            @if(!empty($hotel->machine_fingerprint))
                <span class="badge bg-warning text-dark">Empreinte : {{ $hotel->machine_fingerprint }}</span>
            @endif
        </div>
        <div class="card-body p-4">
            <p class="small text-muted mb-2">
                Copiez cette clé chiffrée pour activer la licence dans la table <code>hotels</code> (colonne <code>license_key</code>) d'un serveur local Wi-Fi hors-ligne :
            </p>
            <div class="input-group">
                <input type="text" id="licenseKeyInput" class="form-control font-monospace small bg-light" value="{{ $hotel->license_key }}" readonly>
                <button type="button" class="btn btn-primary fw-bold px-4" onclick="copyLicenseKey()">
                    <i class="bi bi-clipboard-check me-1"></i> Copier la Clé
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Collaborateurs de l'Hôtel -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white fw-bold py-3 px-4 border-bottom">
                    <i class="bi bi-people-fill text-primary me-2"></i>Comptes Utilisateurs ({{ $users->count() }})
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Agent</th>
                                <th>Rôle</th>
                                <th class="pe-3">Matricule</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $u)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold">{{ $u->name }}</div>
                                        <div class="text-muted" style="font-size:0.75rem;">{{ $u->email }}</div>
                                    </td>
                                    <td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $u->roles->pluck('name')->implode(', ') ?: 'Agent' }}</span></td>
                                    <td class="pe-3"><code>{{ $u->matricule }}</code></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Aucun utilisateur.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Historique Paginé des Paiements de cet Hôtel -->
        <!-- Historique Paginé des Paiements de cet Hôtel -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white fw-bold py-3 px-4 border-bottom">
                    <i class="bi bi-receipt text-success me-2"></i>Historique des Règlements SaaS
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Reçu</th>
                                <th>Date</th>
                                <th>Période</th>
                                <th class="text-end">Montant</th>
                                <th class="text-end pe-3">Documents</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $pay)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold text-primary">{{ $pay->receipt_number }}</div>
                                        @if($pay->fne_status === 'certified' && !empty($pay->fne_reference))
                                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle" style="font-size: 0.65rem;">
                                                <i class="bi bi-patch-check-fill me-1"></i>{{ $pay->fne_reference }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $pay->created_at?->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info-emphasis me-1">{{ $pay->months_count }} mois</span>
                                        {{ $pay->period_start?->format('d/m/Y') }} &rarr; {{ $pay->period_end?->format('d/m/Y') }}
                                    </td>
                                    <td class="text-end fw-bold text-success">{{ number_format((float) $pay->amount, 0, ',', ' ') }} F</td>
                                    <td class="text-end pe-3 text-nowrap">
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
                                    <td colspan="5" class="text-center text-muted py-4">Aucun paiement enregistré.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($payments->hasPages())
                    <div class="card-footer bg-white py-2 px-3">
                        {{ $payments->links() }}
                    </div>
                @endif
            </div>
        </div>

    <!-- Zone Sensible : Suppression de l'établissement -->
    <div class="card border-danger border-opacity-25 shadow-sm rounded-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold text-danger mb-1">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Zone Sensible — Supprimer cet établissement
                </h6>
                <p class="small text-muted mb-0">
                    Supprime définitivement la licence, les paramètres et les comptes d'accès de <strong>{{ $hotel->name }}</strong>.
                </p>
            </div>
            <form action="{{ route('superadmin.hotels.destroy', $hotel->id) }}" method="POST"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement {{ addslashes($hotel->name) }} ? Cette action est irréversible.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">
                    <i class="bi bi-trash3-fill me-1"></i> Supprimer définitivement
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function copyLicenseKey() {
    const input = document.getElementById('licenseKeyInput');
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value);
    alert('Clé de licence copiée dans le presse-papiers !');
}
</script>
@endsection
