@extends('layouts.app')

@section('title', 'Sécurité, Rôles & Permissions - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0">
            <i class="bi bi-shield-lock-fill text-primary me-2"></i>Sécurité, Rôles & Permissions (RBAC)
        </h1>
        <p class="text-muted small mb-0 mt-1">Contrôle des accès du personnel et matrice des habilitations Spatie</p>
    </div>
    <a href="{{ route('admin.audit.logs') }}" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
        <i class="bi bi-activity text-warning me-1"></i> Consulter le Journal d'Audit
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
        <ul class="mb-0 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- FORMULAIRE DE CRÉATION D'UN NOUVEAU COLLABORATEUR -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="card-header bg-success text-white fw-bold py-3 px-4">
        <i class="bi bi-person-plus-fill text-warning me-2"></i>Créer un Nouveau Collaborateur
    </div>
    <div class="card-body p-4 bg-light">
        <form action="{{ route('admin.security.user.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            <div class="col-md-3">
                <label class="form-label small fw-bold text-dark">Nom complet *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-pill" placeholder="Ex: Kouamé Sarah" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-dark">Email de connexion *</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-pill" placeholder="sarah@hotel.ci" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-dark">Mot de passe *</label>
                <input type="password" name="password" class="form-control rounded-pill" placeholder="Min. 6 car." required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-dark">Rôle *</label>
                <select name="role" class="form-select rounded-pill" required>
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" {{ old('role') === $r->name ? 'selected' : '' }}>{{ ucfirst($r->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success rounded-pill fw-bold w-100 shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Créer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 1. ATTRIBUTION DES RÔLES AUX COMPTES UTILISATEURS -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
    <div class="card-header text-white fw-bold py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
        <i class="bi bi-people-fill text-warning me-2"></i>1. Comptes du Personnel & Rôles Attribués
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="ps-4 py-3">Collaborateur</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Rôle Actuel</th>
                        <th class="text-end pe-4 py-3">Changer le Rôle</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        @php $currentRole = $u->getRoleNames()->first() ?? ''; @endphp
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $u->name }}</td>
                            <td class="small text-muted">{{ $u->email }}</td>
                            <td>
                                
                                <span class="badge {{ match($currentRole) { 'admin' => 'bg-danger', 'controleur' => 'bg-dark text-warning', default => 'bg-primary' } }} rounded-pill px-3 py-1">
                                    {{ strtoupper($currentRole ?: 'AUCUN') }}
                                </span>

                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('admin.security.user.role', $u->id) }}" method="POST" class="d-inline-flex gap-2 align-items-center">
                                    @csrf
                                    <select name="role" class="form-select form-select-sm rounded-pill" style="width: 180px;">
                                        @foreach($roles as $r)
                                            <option value="{{ $r->name }}" {{ $currentRole === $r->name ? 'selected' : '' }}>
                                                {{ ucfirst($r->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3">Enregistrer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 2. MATRICE DES PERMISSIONS PAR RÔLE -->
<h5 class="fw-bold text-dark mb-3"><i class="bi bi-key-fill text-warning me-2"></i>2. Matrice des Permissions par Rôle</h5>
<div class="row g-4">
    @foreach($roles as $role)
        @php $rolePermNames = $role->permissions->pluck('name')->toArray(); @endphp
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-light fw-bold py-3 px-4 d-flex justify-content-between align-items-center">
                    <span class="text-uppercase text-dark">{{ $role->name }}</span>
                    <span class="badge bg-dark text-warning rounded-pill">{{ count($rolePermNames) }} droit(s)</span>
                </div>
                <div class="card-body p-4">
                    @if($role->name === 'admin')
                        <div class="alert alert-warning small mb-0 rounded-3">
                            <i class="bi bi-shield-fill-check me-1"></i> Le rôle <strong>Administrateur</strong> dispose automatiquement de tous les droits, y compris la suppression de reçus, la modification des tarifs et l'accès au Journal d'Audit.
                        </div>
                    @else
                        <form action="{{ route('admin.security.role.permissions', $role->id) }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-3">
                                @foreach($permissions as $perm)
                                    <div class="col-6">
                                        <div class="form-check small">
                                            <input class="form-check-input" type="checkbox" name="permissions[]"
                                                   value="{{ $perm->name }}" id="perm_{{ $role->id }}_{{ $perm->id }}"
                                                   {{ in_array($perm->name, $rolePermNames) ? 'checked' : '' }}>
                                            <label class="form-check-label {{ in_array($perm->name, ['supprimer_recu', 'modifier_tarifs', 'voir_audit_logs']) ? 'text-danger fw-bold' : 'text-dark' }}"
                                                   for="perm_{{ $role->id }}_{{ $perm->id }}">
                                                {{ str_replace('_', ' ', $perm->name) }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-bold px-4">
                                <i class="bi bi-check2-circle me-1"></i> Enregistrer les permissions
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
