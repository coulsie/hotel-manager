@extends('layouts.app')

@section('title', 'Créer un Spectacle - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="bi bi-calendar-plus me-2"></i>Créer un Nouvel Événement</h1>
</div>



@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <span class="fw-bold">Veuillez corriger les erreurs suivantes :</span>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.events.store') }}" method="POST">
    @csrf

    <div class="row">
        <!-- COLOGNE GAUCHE : Table 'events' & Liaison 'shows' -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="card-title mb-0 fw-bold"><i class="bi bi-info-circle me-2 text-info"></i>Détails du Spectacle</h5>
                </div>
                <div class="card-body p-4">

                    <!-- Sélection de la Salle de concert (Table: shows) -->
                    <div class="mb-3">
                        <label for="show_id" class="form-label fw-bold text-dark small text-uppercase">Salle de Concert (Show)</label>
                        <select class="form-select @error('show_id') is-invalid @enderror fw-bold" id="show_id" name="show_id" required>
                            <option value="" selected disabled>Choisir la salle...</option>
                            @foreach($shows as $show)
                                <option value="{{ $show->id }}" {{ old('show_id') == $show->id ? 'selected' : '' }}>
                                    {{ $show->title }} (Capacité Max Salle : {{ number_format($show->total_capacity, 0, ',', ' ') }} places)
                                </option>
                            @endforeach
                        </select>
                        @error('show_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Titre du concert (Table: events) -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold text-dark small text-uppercase">Titre de l'événement</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="Ex: Grand Concert Live de Fin d'Année" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Date de la représentation (Table: events) -->
                    <div class="mb-3">
                        <label for="performance_date" class="form-label fw-bold text-dark small text-uppercase">Date et Heure du Spectacle</label>
                        <input type="datetime-local" class="form-control @error('performance_date') is-invalid @enderror" id="performance_date" name="performance_date" value="{{ old('performance_date') }}" required>
                        @error('performance_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Description (Table: events) -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold text-dark small text-uppercase">Description / Notes (Optionnel)</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Ajouter des détails sur le concert...">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                </div>
            </div>
        </div>

        <!-- COLONNE DROITE : Grille de Tarification (Table: event_tickets) -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-secondary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold"><i class="bi bi-tags me-2 text-warning"></i>Tarification & Grille de Tickets</h5>
                    <!-- Sécurisé avec type="button" pour empêcher la soumission du formulaire au clic -->
                    <button type="button" id="add-ticket-btn" class="btn btn-light btn-sm fw-bold rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i>Ajouter un Tarif
                    </button>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-4">Attribuez une ou plusieurs catégories de billets à ce concert. Cliquez sur le bouton blanc pour ouvrir une nouvelle ligne.</p>

                    <!-- Conteneur des lignes de tickets dynamiques -->
                    <div id="tickets-container">

                        <!-- Première ligne obligatoire par défaut (Index 0) -->
                        <div class="ticket-row p-3 bg-light border rounded-3 mb-3 position-relative shadow-sm">
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Type / Catégorie</label>
                                    <select class="form-select fw-bold" name="tickets[0][ticket_type]" required>
                                        <option value="populaire">🎟️ Populaire (Normal)</option>
                                        <option value="honneurs">🌟 Invité d'Honneur</option>
                                        <option value="vip">💎 VIP / Privilège</option>
                                        <option value="gratuit">🎁 Invitation / Gratuit (0 F)</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Capacité</label>
                                    <input type="number" class="form-control text-center fw-bold" name="tickets[0][total_capacity]" min="1" placeholder="Places" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-muted small text-uppercase">Prix (F CFA)</label>
                                    <input type="number" class="form-control text-end fw-bold text-success" name="tickets[0][price]" min="0" placeholder="Coût" required>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

   @extends('layouts.app')

@section('title', 'Programmer un Spectacle - ' . (\App\Models\HotelSetting::current()->hotel_name ?? 'Hotel Manager'))

@section('content')

<!-- EN-TÊTE COLORÉ & NAVIGATION -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-3">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0">
            <i class="bi bi-music-note-beamed text-danger me-2"></i>Programmer un <span style="color: #7c3aed;">Nouvel Événement</span>
        </h1>
        <p class="text-muted small mb-0 mt-1">Planification de concert, blocage automatique de salle et configuration des tarifs</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('conferences.planning', ['category' => 'concert']) }}" class="btn btn-outline-primary rounded-pill px-3 fw-bold shadow-sm">
            <i class="bi bi-calendar3-week me-1"></i> Voir le Planning Salles
        </a>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
            <i class="bi bi-arrow-left me-1"></i> Retour aux spectacles
        </a>
    </div>
</div>

<!-- ALERTE ERREURS (CONFLIT HORAIRE, CAPACITÉ DÉPASSÉE, VALIDATION) -->
@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 p-3" role="alert" style="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); color: #7f1d1d;">
        <div class="d-flex align-items-center fw-bold mb-1">
            <i class="bi bi-exclamation-octagon-fill text-danger me-2 fs-5"></i>
            <span>Impossible d'enregistrer le spectacle :</span>
        </div>
        <ul class="mb-0 small fw-semibold">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.events.store') }}" method="POST">
    @csrf

    <div class="row g-4">
        <!-- COLONNE GAUCHE : Détails du Spectacle & Salle -->
        <div class="col-lg-6">
            <div class="card shadow border-0 rounded-4 overflow-hidden h-100">
                <div class="card-header text-white py-3 px-4 d-flex align-items-center justify-content-between"
                     style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="bi bi-building-check me-2 text-warning"></i>1. Salle & Programmation
                    </h5>
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3">Créneau 4h bloqué</span>
                </div>

                <div class="card-body p-4 bg-white">
                    <!-- Sélection de la Salle de concert -->
                    <div class="mb-4">
                        <label for="show_id" class="form-label fw-bold text-primary small text-uppercase">
                            Salle de Spectacle / Concert *
                        </label>
                        <select class="form-select form-select-lg border-primary-subtle fw-bold @error('show_id') is-invalid @enderror"
                                id="show_id" name="show_id" required>
                            <option value="" selected disabled data-capacity="0">-- Sélectionner une salle --</option>
                            @foreach($shows as $show)
                                <option value="{{ $show->id }}"
                                        data-capacity="{{ $show->total_capacity }}"
                                        {{ old('show_id') == $show->id ? 'selected' : '' }}>
                                    🏛️ {{ $show->title }} ({{ number_format($show->total_capacity, 0, ',', ' ') }} places max)
                                </option>
                            @endforeach
                        </select>
                        @error('show_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Titre du concert -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold text-dark small text-uppercase">
                            Titre de l'Événement / Affiche *
                        </label>
                        <input type="text"
                               class="form-control fw-semibold @error('title') is-invalid @enderror"
                               id="title" name="title"
                               value="{{ old('title') }}"
                               placeholder="Ex: Grand Concert Live de Fin d'Année" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Date et Heure de la représentation -->
                    <div class="mb-4">
                        <label for="performance_date" class="form-label fw-bold text-dark small text-uppercase">
                            Date et Heure du Spectacle *
                        </label>
                        <input type="datetime-local"
                               class="form-control fw-bold @error('performance_date') is-invalid @enderror"
                               id="performance_date" name="performance_date"
                               value="{{ old('performance_date') }}" required>
                        <div class="form-text small text-muted">
                            <i class="bi bi-shield-lock-fill text-primary me-1"></i>
                            La salle est automatiquement réservée <strong>1h avant</strong> (préparation) et <strong>3h après</strong> le début.
                        </div>
                        @error('performance_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-0">
                        <label for="description" class="form-label fw-bold text-dark small text-uppercase">
                            Description / Programme (Optionnel)
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="3"
                                  placeholder="Artistes invités, dress code, ouverture des portes...">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- COLONNE DROITE : Grille de Tarification & Jauge en direct -->
        <div class="col-lg-6">
            <div class="card shadow border-0 rounded-4 overflow-hidden h-100">
                <div class="card-header text-white py-3 px-4 d-flex justify-content-between align-items-center"
                     style="background: linear-gradient(135deg, #be123c 0%, #9333ea 100%);">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="bi bi-ticket-perforated-fill me-2 text-warning"></i>2. Grille Tarifaire & Places
                    </h5>
                    <button type="button" id="add-ticket-btn" class="btn btn-light btn-sm fw-bold rounded-pill px-3 shadow-sm text-dark">
                        <i class="bi bi-plus-circle-fill text-danger me-1"></i>Ajouter un Tarif
                    </button>
                </div>

                <div class="card-body p-4 bg-white">
                    <!-- Indicateur dynamique de capacité salle vs billets configurés -->
                    <div id="capacity-meter" class="p-3 rounded-4 border mb-4" style="background-color: #faf5ff; border-color: #e9d5ff !important;">
                        <div class="d-flex justify-content-between align-items-center small fw-bold mb-1">
                            <span class="text-uppercase" style="color: #6b21a8;">Occupation de la jauge salle :</span>
                            <span id="capacity-counter" class="badge bg-primary rounded-pill px-3">0 / 0 places</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div id="capacity-progress" class="progress-bar bg-success" role="progressbar" style="width: 0%;"></div>
                        </div>
                        <div id="capacity-warning" class="small text-danger fw-bold mt-1 d-none">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Attention : le total des billets dépasse la capacité maximale de la salle !
                        </div>
                    </div>

                    <!-- Conteneur des lignes de tickets dynamiques -->
                    <div id="tickets-container">
                        <!-- Première ligne obligatoire par défaut (Index 0) -->
                        <div class="ticket-row p-3 rounded-4 border mb-3 position-relative shadow-sm" style="background-color: #f8fafc;">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Catégorie *</label>
                                    <select class="form-select fw-bold" name="tickets[0][ticket_type]" required>
                                        <option value="populaire" selected>🎟️ Populaire (Normal)</option>
                                        <option value="honneurs">🌟 Invité d'Honneur</option>
                                        <option value="vip">💎 VIP / Privilège</option>
                                        <option value="gratuit">🎁 Invitation / Gratuit (0 F)</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Places *</label>
                                    <input type="number" class="form-control text-center fw-bold ticket-capacity-input"
                                           name="tickets[0][total_capacity]" min="1" placeholder="Ex: 100" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-secondary small text-uppercase">Prix (FCFA) *</label>
                                    <input type="number" class="form-control text-end fw-bold text-success"
                                           name="tickets[0][price]" min="0" placeholder="Ex: 5000" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BOUTONS D'ACTION EN BAS -->
    <div class="d-flex justify-content-end align-items-center gap-3 mt-4 mb-5">
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary btn-lg rounded-pill px-4 fw-bold">
            Annuler
        </a>
        <button type="submit" class="btn btn-lg text-white rounded-pill px-5 fw-bold shadow"
                style="background: linear-gradient(135deg, #be123c 0%, #9333ea 100%); border: none;">
            <i class="bi bi-check2-circle text-warning me-2"></i>Enregistrer & Programmer le Spectacle
        </button>
    </div>
</form>

<!-- SCRIPT JAVASCRIPT : JAUGE DYNAMIQUE DE CAPACITÉ & LIGNES DE TARIFS -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var container     = document.getElementById('tickets-container');
    var addButton     = document.getElementById('add-ticket-btn');
    var showSelect    = document.getElementById('show_id');
    var counterBadge  = document.getElementById('capacity-counter');
    var progressBar   = document.getElementById('capacity-progress');
    var warningBox    = document.getElementById('capacity-warning');
    var rowIndex      = 1;

    function updateCapacityMeter() {
        if (!showSelect) return;
        var selectedOption = showSelect.options[showSelect.selectedIndex];
        var maxCapacity    = selectedOption ? parseInt(selectedOption.getAttribute('data-capacity') || '0', 10) : 0;

        var totalSeats = 0;
        document.querySelectorAll('.ticket-capacity-input').forEach(function(input) {
            var val = parseInt(input.value || '0', 10);
            if (!isNaN(val) && val > 0) {
                totalSeats += val;
            }
        });

        counterBadge.textContent = totalSeats + ' / ' + maxCapacity + ' places';

        if (maxCapacity > 0) {
            var pct = Math.min(100, Math.round((totalSeats / maxCapacity) * 100));
            progressBar.style.width = pct + '%';

            if (totalSeats > maxCapacity) {
                progressBar.className  = 'progress-bar bg-danger';
                counterBadge.className = 'badge bg-danger rounded-pill px-3';
                warningBox.classList.remove('d-none');
            } else {
                progressBar.className  = 'progress-bar bg-success';
                counterBadge.className = 'badge bg-primary rounded-pill px-3';
                warningBox.classList.add('d-none');
            }
        } else {
            progressBar.style.width = '0%';
            warningBox.classList.add('d-none');
        }
    }

    if (showSelect) {
        showSelect.addEventListener('change', updateCapacityMeter);
    }

    if (container) {
        container.addEventListener('input', function(e) {
            if (e.target.classList.contains('ticket-capacity-input')) {
                updateCapacityMeter();
            }
        });
    }

    if (addButton && container) {
        addButton.addEventListener('click', function(e) {
            e.preventDefault();

            var newRow = document.createElement('div');
            newRow.className = 'ticket-row p-3 rounded-4 border mb-3 position-relative shadow-sm';
            newRow.style.backgroundColor = '#f8fafc';

            var html = '';
            html += '<button type="button" class="btn-close position-absolute top-0 end-0 m-2 remove-ticket-btn" aria-label="Supprimer" title="Supprimer ce tarif"></button>';
            html += '<div class="row g-2 align-items-end">';
            html += '    <div class="col-md-5">';
            html += '        <label class="form-label fw-bold text-secondary small text-uppercase">Catégorie *</label>';
            html += '        <select class="form-select fw-bold" name="tickets[' + rowIndex + '][ticket_type]" required>';
            html += '            <option value="populaire">🎟️ Populaire (Normal)</option>';
            html += '            <option value="honneurs">🌟 Invité d\'Honneur</option>';
            html += '            <option value="vip" selected>💎 VIP / Privilège</option>';
            html += '            <option value="gratuit">🎁 Invitation / Gratuit (0 F)</option>';
            html += '        </select>';
            html += '    </div>';
            html += '    <div class="col-md-3">';
            html += '        <label class="form-label fw-bold text-secondary small text-uppercase">Places *</label>';
            html += '        <input type="number" class="form-control text-center fw-bold ticket-capacity-input" name="tickets[' + rowIndex + '][total_capacity]" min="1" placeholder="Ex: 50" required>';
            html += '    </div>';
            html += '    <div class="col-md-4">';
            html += '        <label class="form-label fw-bold text-secondary small text-uppercase">Prix (FCFA) *</label>';
            html += '        <input type="number" class="form-control text-end fw-bold text-success" name="tickets[' + rowIndex + '][price]" min="0" placeholder="Ex: 15000" required>';
            html += '    </div>';
            html += '</div>';

            newRow.innerHTML = html;
            container.appendChild(newRow);
            rowIndex++;
        });

        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-ticket-btn')) {
                var rowToRemove = e.target.closest('.ticket-row');
                if (rowToRemove) {
                    rowToRemove.remove();
                    updateCapacityMeter();
                }
            }
        });
    }

    updateCapacityMeter();
});
</script>

@endsection
