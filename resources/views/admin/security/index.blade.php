@extends('layouts.app')

@section('title', 'Sécurité, Rôles & Permissions - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="container-fluid py-2">
    <!-- En-tête de la page -->
    <div class="d-flex justify-content-between flex-wrap align-items-center pb-3 mb-4 border-bottom">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">
                <i class="bi bi-shield-lock-fill text-primary me-2"></i>Sécurité, <span style="color: #4f46e5;">Rôles & Permissions</span> (RBAC)
            </h1>
            <p class="text-muted small mb-0">Gestion centralisée des comptes collaborateurs et matrice des habilitations</p>
        </div>
        <a href="{{ route('admin.audit.logs') }}" class="btn btn-dark rounded-pill px-4 py-2 fw-bold shadow-sm mt-2 mt-md-0">
            <i class="bi bi-activity text-warning me-2"></i>Consulter le Journal d'Audit
        </a>
    </div>

    <!-- Messages de notification -->
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 fw-semibold">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 fw-semibold">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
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

    <!-- 1. FORMULAIRE DE CRÉATION D'UN NOUVEAU COLLABORATEUR -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-success text-white fw-bold py-3 px-4 border-0">
            <i class="bi bi-person-plus-fill text-warning me-2 fs-5"></i>Créer un Nouveau Collaborateur
        </div>
        <div class="card-body p-4 bg-success bg-opacity-10">
            <form action="{{ route('admin.security.user.store') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-dark mb-1">Nom complet *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-white" placeholder="Ex: Kouamé Sarah" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-dark mb-1">Email de connexion *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-white" placeholder="sarah@hotel.ci" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-dark mb-1">Mot de passe *</label>
                    <input type="password" name="password" class="form-control bg-white" placeholder="Min. 6 car." required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-dark mb-1">Rôle *</label>
                    <select name="role" class="form-select bg-white fw-semibold" required>
                        @foreach($roles as $r)
                            <option value="{{ $r->name }}" {{ old('role') === $r->name ? 'selected' : '' }}>
                                {{ ucfirst($r->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success fw-bold w-100 shadow-sm">
                        <i class="bi bi-plus-circle-fill text-warning me-1"></i> Créer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. COMPTES DU PERSONNEL & RÔLES ATTRIBUÉS -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="card-header bg-primary text-white fw-bold py-3 px-4 border-0 d-flex justify-content-between align-items-center">
            <span><i class="bi bi-people-fill text-warning me-2 fs-5"></i>1. Comptes du Personnel & Rôles Attribués</span>
            <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold">{{ $users->count() }} compte(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3">Collaborateur</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Rôle Actuel</th>
                        <th class="text-end pe-4 py-3">Changer le Rôle</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        @php
                            $currentRole = strtolower($u->getRoleNames()->first() ?? '');
                            $badgeClass = match($currentRole) {
                                'admin'          => 'bg-danger',
                                'receptionniste' => 'bg-primary',
                                'gouvernante'    => 'bg-info text-dark',
                                'controleur'     => 'bg-dark text-warning',
                                default          => 'bg-success',
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 py-3 fw-bold text-dark">{{ $u->name }}</td>
                            <td class="small text-secondary">{{ $u->email }}</td>
                            <td>
                                <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2 fw-bold">
                                    {{ strtoupper($currentRole ?: 'AUCUN') }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('admin.security.user.role', $u->id) }}" method="POST" class="d-inline-flex gap-2 align-items-center">
                                    @csrf
                                    <select name="role" class="form-select form-select-sm fw-semibold" style="width: 170px;">
                                        @foreach($roles as $r)
                                            <option value="{{ $r->name }}" {{ $currentRole === strtolower($r->name) ? 'selected' : '' }}>
                                                {{ ucfirst($r->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-bold px-3">Enregistrer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

       <!-- 3. MATRICE DES PERMISSIONS PAR RÔLE -->
    <h5 class="fw-bold text-dark mb-3">
        <i class="bi bi-key-fill text-warning me-2"></i>2. Matrice des Permissions par Rôle
    </h5>

    <div class="row g-4">
        @foreach($roles as $role)
            @php
                $rolePermNames = $role->permissions->pluck('name')->toArray();
                $roleKey = strtolower($role->name);
                $headerClass = match($roleKey) {
                    'admin'          => 'bg-danger text-white',
                    'receptionniste' => 'bg-primary text-white',
                    'gouvernante'    => 'bg-info text-dark',
                    'controleur'     => 'bg-dark text-warning',
                    default          => 'bg-success text-white',
                };
            @endphp

            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-header {{ $headerClass }} fw-bold py-3 px-4 border-0 d-flex justify-content-between align-items-center">
                        <span class="text-uppercase">{{ $role->name }}</span>
                        <span class="badge bg-white text-dark rounded-pill px-3 py-1 fw-bold">
                            {{ $roleKey === 'admin' ? 'Accès Total' : count($rolePermNames) . ' droit(s)' }}
                        </span>
                    </div>

                    <div class="card-body p-4 bg-white">
                        @if($roleKey === 'admin')
                            <div class="alert alert-warning border-0 rounded-3 small mb-0">
                                <i class="bi bi-shield-fill-check me-1"></i>
                                Le rôle <strong>Administrateur</strong> dispose automatiquement de tous les droits, y compris la suppression de reçus, la modification des tarifs et l'accès au Journal d'Audit.
                            </div>
                        @else
                            <form action="{{ route('admin.security.role.permissions', $role->id) }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-4">
                                    @foreach($permissions as $perm)
                                        <div class="col-sm-6">
                                            <div class="form-check p-2 ps-4 rounded-3 border bg-light h-100 d-flex align-items-center">
                                                <input class="form-check-input me-2" type="checkbox" name="permissions[]"
                                                       value="{{ $perm->name }}" id="perm_{{ $role->id }}_{{ $perm->id }}"
                                                       {{ in_array($perm->name, $rolePermNames) ? 'checked' : '' }}>
                                                <label class="form-check-label small {{ in_array($perm->name, ['supprimer_recu', 'modifier_tarifs', 'voir_audit_logs']) ? 'text-danger fw-bold' : 'text-dark fw-semibold' }}"
                                                       for="perm_{{ $role->id }}_{{ $perm->id }}" style="cursor: pointer;">
                                                                                                        @php
                                                        $labels = [
                                                            'voir_dashboard'     => '📊 Tableau de bord & Pilotage',
                                                            'voir_rack'          => '🗓️ Rack Hôtelier Graphique',
                                                            'gerer_checkin'      => '🛎️ Réservation, Check-in, Pré-Check-in OCR & Consigne Bagages',
                                                            'gerer_crm'          => '⭐ Clients VIP, Entreprises B2B, Livre de Police & Rappels J-1',
                                                            'voir_iot'           => '📡 Suivi des Cartes RFID (IoT)',
                                                            'voir_chambres'      => '🚪 État des Chambres, Énergie IoT (Clim) & QR Room Service',
                                                            'gerer_menage'       => '🧹 Gouvernance, Planification & Audit Ménage',
                                                            'gerer_restauration' => '🍽️ Prise de Commande (Resto, Bar & Room Service)',
                                                            'gerer_conferences'  => '🏛️ Salles Réunion, Conférences & Devis Événements',
                                                            'gerer_services'     => '👔 Pressing & Lavage Auto',
                                                            'gerer_activites'    => '🏊 Activités Annexes (Piscine, Spa, Navette)',
                                                            'gerer_stock'        => '📦 Gestion des Stocks & Économat',
                                                            'gerer_billetterie'  => '🎟️ Émettre un Billet (Spectacles)',
                                                            'scanner_billets'    => '📷 Contrôle d\'Accès & Scan QR (Spectacles)',
                                                            'gerer_encours'      => '🧾 Encours, Encaissements & Factures FNE',
                                                            'voir_grand_livre'   => '💰 Grand Livre des Recettes',
                                                            'gerer_depenses'     => '💸 Dépenses & Petite Caisse',
                                                            'voir_rapport_z'     => '🔐 Clôture Caisse (Rapport Z) & Déclaration DGI',
                                                            'gerer_rh'           => '👥 Planning RH, Pointage, Avances & Paie Légale',
                                                            'configurer_salles'  => '⚙️ Configuration (Chambres, Yield, Menu, Spectacles & FNE)',
                                                        ];
                                                    @endphp
                                                    {{ $labels[$perm->name] ?? ucfirst(str_replace('_', ' ', $perm->name)) }}

                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="text-end pt-3 border-top">
                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-bold px-4 py-2 shadow-sm">
                                        <i class="bi bi-check2-circle text-warning me-1"></i> Enregistrer les permissions
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
