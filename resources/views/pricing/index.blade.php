@extends('layouts.app')

@section('title', 'Tarification Dynamique (Yield) - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="container-fluid py-3">
    <!-- En-tête avec dégradé Indigo / Bleu Royal -->
    <div class="card border-0 shadow rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-4 text-white d-flex justify-content-between flex-wrap align-items-center gap-3"
             style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 55%, #0284c7 100%);">
            <div>
                <h2 class="fw-bold mb-1">
                    <i class="bi bi-graph-up-arrow text-warning me-2"></i>Tarification Dynamique (Yield Management)
                </h2>
                <p class="small mb-0 text-white-50">
                    Ajustez automatiquement vos tarifs nuitées selon les week-ends, saisons et grands événements
                </p>
            </div>
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold shadow-sm">
                <i class="bi bi-cpu-fill me-1"></i> Moteur Tarifaire Actif
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 text-white"
             style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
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

    {{-- Cartes de simulation en dégradés vibrants --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow rounded-4 p-4 text-white h-100"
                 style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="small text-uppercase fw-bold opacity-75">
                    <i class="bi bi-moon-stars-fill text-warning me-1"></i> Simulation Ce Soir (Base Catalogue)
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                    <span class="fs-3 fw-bold">{{ number_format($todayPreview['dynamic_total'], 0, ',', ' ') }} F CFA</span>
                    @if(!empty($todayPreview['applied_rules']))
                        <span class="badge bg-white text-success rounded-pill px-3 py-1 fw-bold shadow-sm">
                            {{ implode(', ', $todayPreview['applied_rules']) }}
                        </span>
                    @else
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1">
                            Tarif catalogue standard
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow rounded-4 p-4 text-white h-100"
                 style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="small text-uppercase fw-bold opacity-90">
                    <i class="bi bi-calendar-heart-fill me-1"></i> Simulation Prochain Week-End (2 nuits Ven-Dim)
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                    <span class="fs-3 fw-bold">{{ number_format($weekendPreview['dynamic_total'], 0, ',', ' ') }} F CFA</span>
                    @if(!empty($weekendPreview['applied_rules']))
                        <span class="badge bg-dark text-warning rounded-pill px-3 py-1 fw-bold shadow-sm">
                            {{ implode(', ', $weekendPreview['applied_rules']) }}
                        </span>
                    @else
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1">
                            Tarif catalogue standard
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Formulaire Nouvelle Règle --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="card-header text-white fw-bold py-3 px-4"
                     style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                    <i class="bi bi-plus-circle-fill text-warning me-2"></i>Nouvelle Règle Tarifaire
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('pricing.yield.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase text-primary">Nom de la règle *</label>
                            <input type="text" name="name" class="form-control fw-semibold border-primary-subtle" placeholder="Ex: Majoration Week-End / Sommet Abidjan" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase text-primary">Type *</label>
                                <select name="rule_type" class="form-select fw-semibold border-primary-subtle" required>
                                    <option value="weekend">📅 Week-end</option>
                                    <option value="season">☀️ Haute Saison</option>
                                    <option value="event">🎤 Grand Événement</option>
                                    <option value="promo">🏷️ Promotion / Basse Saison</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase text-primary">Catégorie Chambre</label>
                                <select name="room_type" class="form-select fw-semibold border-primary-subtle">
                                    <option value="">Toutes les chambres</option>
                                    @foreach($roomTypes as $rt)
                                        <option value="{{ $rt->type }}">{{ $rt->type }} ({{ number_format($rt->base_price, 0, ',', ' ') }} F)</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Date début (optionnel)</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase text-muted">Date fin (optionnel)</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase text-muted d-block">Jours de la semaine ciblés (optionnel)</label>
                            <div class="d-flex flex-wrap gap-2 small">
                                @foreach([1 => 'Lun', 2 => 'Mar', 3 => 'Mer', 4 => 'Jeu', 5 => 'Ven', 6 => 'Sam', 0 => 'Dim'] as $dNum => $dLabel)
                                    <label class="form-check-label border border-primary-subtle rounded-pill px-3 py-1 bg-primary-subtle text-primary fw-semibold" style="cursor:pointer;">
                                        <input class="form-check-input me-1" type="checkbox" name="days_of_week[]" value="{{ $dNum }}"> {{ $dLabel }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase text-primary">Mode d'ajustement *</label>
                                <select name="adjustment_type" class="form-select fw-semibold border-primary-subtle" required>
                                    <option value="percent">Pourcentage (%)</option>
                                    <option value="fixed">Montant fixe (F CFA)</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase text-danger">Valeur (+ ou -) *</label>
                                <input type="number" step="1" name="adjustment_value" class="form-control fw-bold border-danger-subtle" placeholder="Ex: 20 ou -15" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Priorité (1 à 100)</label>
                            <input type="number" name="priority" class="form-control" value="10" min="1" max="100">
                        </div>

                        <button type="submit" class="btn text-white w-100 rounded-pill fw-bold py-2 shadow"
                                style="background: linear-gradient(135deg, #ea580c 0%, #f97316 100%); border: none;">
                            <i class="bi bi-save2-fill me-1"></i> Enregistrer la Règle Tarifaire
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Liste des règles actives --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%);">
                    <span><i class="bi bi-sliders text-warning me-2"></i>Règles Tarifaires Configurées</span>
                    <span class="badge bg-white text-dark rounded-pill px-3">{{ $rules->count() }} règle(s)</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="small text-uppercase" style="background-color: #f0fdfa; color: #0f766e;">
                            <tr>
                                <th class="ps-4 py-3">Règle & Type</th>
                                <th class="py-3">Cible</th>
                                <th class="py-3">Ajustement</th>
                                <th class="py-3">Statut</th>
                                <th class="text-end pe-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rules as $rule)
                                @php
                                    $typeBadge = match($rule->rule_type) {
                                        'weekend' => ['bg-primary-subtle text-primary border-primary-subtle', '📅 Week-end'],
                                        'season'  => ['bg-warning-subtle text-warning-emphasis border-warning-subtle', '☀️ Saison'],
                                        'event'   => ['bg-danger-subtle text-danger border-danger-subtle', '🎤 Événement'],
                                        default   => ['bg-success-subtle text-success border-success-subtle', '🏷️ Promo'],
                                    };
                                    $isPositive = $rule->adjustment_value >= 0;
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $rule->name }}</div>
                                        <div class="small text-muted mt-1">
                                            <span class="badge border {{ $typeBadge[0] }} rounded-pill me-1">{{ $typeBadge[1] }}</span>
                                            <span>Priorité {{ $rule->priority }}</span>
                                            @if($rule->start_date || $rule->end_date)
                                                • {{ $rule->start_date ?? '...' }} → {{ $rule->end_date ?? '...' }}
                                            @endif
                                            @if($rule->days_of_week)
                                                @php
                                                    $dayNames = [0 => 'Dim', 1 => 'Lun', 2 => 'Mar', 3 => 'Mer', 4 => 'Jeu', 5 => 'Ven', 6 => 'Sam'];
                                                    $labels = collect(explode(',', $rule->days_of_week))->map(fn($d) => $dayNames[(int)$d] ?? '')->filter()->implode(', ');
                                                @endphp
                                                • {{ $labels }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1">
                                            {{ $rule->room_type ?: 'Toutes catégories' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $isPositive ? 'bg-danger text-white' : 'bg-success text-white' }} rounded-pill px-3 py-1 fw-bold shadow-sm">
                                            {{ $isPositive ? '+' : '' }}{{ number_format($rule->adjustment_value, 0, ',', ' ') }}
                                            {{ $rule->adjustment_type === 'percent' ? '%' : 'F CFA' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($rule->is_active)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold">
                                                ● Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4 text-nowrap">
                                        <form action="{{ route('pricing.yield.toggle', $rule->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1 me-1" title="Activer / Désactiver">
                                                <i class="bi {{ $rule->is_active ? 'bi-pause-fill' : 'bi-play-fill' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('pricing.yield.destroy', $rule->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette règle tarifaire ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" title="Supprimer">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted small">
                                        <i class="bi bi-sliders fs-3 d-block mb-2 text-primary opacity-50"></i>
                                        Aucune règle dynamique configurée. Créez votre première règle à gauche !
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
