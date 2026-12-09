 @extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <!-- En-tête -->
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-egg-fried text-warning me-2"></i>Carte, Menu & <span class="text-success">Fiches Techniques Stock</span>
            </h3>
            <p class="text-muted small mb-0">
                Configurez les plats, tarifs et ingrédients de l'économat pour le déstockage automatique lors des commandes.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
                <i class="bi bi-box-seam me-1"></i> Économat & Stocks
            </a>
            <a href="{{ route('orders.create') }}" class="btn btn-primary rounded-pill px-3 fw-semibold shadow-sm">
                <i class="bi bi-cart-plus me-1"></i> Prise de commande
            </a>
        </div>
    </div>

    <!-- Alertes -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm border-0">
            <ul class="mb-0 small fw-semibold">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- Colonne gauche : Formulaire d'ajout + Fiche technique initiale -->
        <div class="col-lg-4">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="card-header text-white py-3 px-4"
                     style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                    <h5 class="card-title fw-bold mb-0"><i class="bi bi-plus-circle-fill text-warning me-2"></i>Ajouter un Repas / Boisson</h5>
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('admin.menu.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Nom du plat / boisson *</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control fw-semibold"
                                   placeholder="Ex: Poulet Braisé, Coca-Cola 33cl" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase">Description</label>
                            <textarea name="description" class="form-control" rows="2"
                                      placeholder="Accompagnements ou détails (optionnel)">{{ old('description') }}</textarea>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase">Prix de vente *</label>
                                <div class="input-group">
                                    <input type="number" name="price" id="create-price-input" value="{{ old('price') }}"
                                           class="form-control fw-bold text-success" min="0" required>
                                    <span class="input-group-text fw-bold">F</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase">Point de vente *</label>
                                <select name="location_type" class="form-select fw-semibold" required>
                                    <option value="restaurant" {{ old('location_type') == 'restaurant' ? 'selected' : '' }}>🍽️ Restaurant</option>
                                    <option value="bar_piscine" {{ old('location_type') == 'bar_piscine' ? 'selected' : '' }}>🏊 Bar Piscine</option>
                                </select>
                            </div>
                        </div>

                        <!-- Section Fiche Technique (Ingrédients du stock) -->
                        <div class="p-3 rounded-4 border mb-4" style="background-color: #f8fafc;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold small text-uppercase text-primary">
                                    <i class="bi bi-basket2-fill me-1"></i>Ingrédients (Déstockage auto)
                                </span>
                                <button type="button" id="add-create-ingredient" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0 fw-bold">
                                    + Ingrédient
                                </button>
                            </div>
                            <p class="text-muted mb-2" style="font-size: 0.74rem;">
                                Sélectionnez les articles de l'économat consommés pour <strong>1 portion</strong> vendue.
                            </p>

                            <div id="create-ingredients-container" class="vstack gap-2"></div>

                            <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center small">
                                <span class="text-muted">Coût matière estimé :</span>
                                <span id="create-cost-preview" class="fw-bold text-dark">0 F</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-pill shadow">
                            <i class="bi bi-check2-circle me-1"></i> Ajouter au Menu & Enregistrer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Colonne droite : Liste avec édition en ligne & Fiches techniques -->
        <div class="col-lg-8">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-uppercase text-primary">
                        Articles de la carte ({{ isset($menuItems) ? $menuItems->count() : 0 }})
                    </h6>
                    <span class="badge bg-light text-dark border rounded-pill px-3">
                        Déstockage automatique actif
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th class="ps-4">Plat / Boisson</th>
                                    <th>Point de vente</th>
                                    <th class="text-end">Prix & Coût</th>
                                    <th>Fiche Technique (Ingrédients)</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($menuItems ?? [] as $item)
                                    @php
                                        $itemRecipes = ($recipesByMenu ?? collect())->get($item->id, collect());
                                        $foodCost = $itemRecipes->sum(fn ($r) => (float) $r->quantity_required * (float) $r->unit_cost);
                                        $maxPortions = $itemRecipes->isEmpty()
                                            ? null
                                            : $itemRecipes->map(fn ($r) => $r->quantity_required > 0 ? (int) floor((float) $r->current_stock / (float) $r->quantity_required) : 9999)->min();
                                    @endphp

                                    <!-- 1. Ligne d'affichage -->
                                    <tr id="menu-view-{{ $item->id }}">
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $item->name }}</div>
                                            @if($item->description)
                                                <div class="small text-muted text-truncate" style="max-width: 190px;">{{ $item->description }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->location_type === 'bar_piscine')
                                                <span class="badge bg-info text-dark">🏊 Bar Piscine</span>
                                            @else
                                                <span class="badge bg-primary">🍽️ Restaurant</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <div class="fw-bold text-success">{{ number_format($item->price, 0, ',', ' ') }} F</div>
                                            @if($foodCost > 0)
                                                <div class="text-muted" style="font-size: 0.72rem;">
                                                    Coût: {{ number_format($foodCost, 0, ',', ' ') }} F
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            @if($itemRecipes->isEmpty())
                                                <span class="badge bg-light text-muted border rounded-pill">Aucune recette liée</span>
                                            @else
                                                <div class="d-flex flex-wrap gap-1 mb-1">
                                                    @foreach($itemRecipes as $rec)
                                                        <span class="badge bg-secondary-subtle text-dark border" style="font-size: 0.70rem;">
                                                            {{ $rec->ingredient_name }} ({{ (float) $rec->quantity_required }} {{ $rec->unit }})
                                                        </span>
                                                    @endforeach
                                                </div>
                                                <span class="badge {{ $maxPortions > 5 ? 'bg-success-subtle text-success' : ($maxPortions > 0 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger text-white') }}" style="font-size: 0.68rem;">
                                                    Stock : {{ $maxPortions }} portion(s) dispo
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            @if($item->is_available && ($maxPortions === null || $maxPortions > 0))
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3">Disponible</span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Épuisé / Rupture</span>
                                            @endif
                                        </td>

                                        <td class="text-end pe-4 text-nowrap">
                                            <!-- Bouton Fiche Technique / Ingrédients -->
                                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-2 py-0 me-1"
                                                    data-bs-toggle="modal" data-bs-target="#recipeModal-{{ $item->id }}"
                                                    title="Configurer les ingrédients (Recette)">
                                                <i class="bi bi-basket2-fill"></i> Recette
                                            </button>

                                            <!-- Bouton Modifier -->
                                            <button type="button" onclick="toggleEditMenu({{ $item->id }})"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0 me-1" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <!-- Bouton Supprimer -->
                                            <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cet article du menu ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- 2. Ligne d'édition en ligne -->
                                    <tr id="menu-edit-{{ $item->id }}" class="d-none table-warning">
                                        <td colspan="6" class="p-2 px-3">
                                            <form action="{{ route('admin.menu.update', $item->id) }}" method="POST" class="row g-2 align-items-center m-0">
                                                @csrf
                                                @method('PUT')
                                                <div class="col-md-3">
                                                    <input type="text" name="name" value="{{ $item->name }}" class="form-control form-control-sm fw-bold" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <select name="location_type" class="form-select form-select-sm fw-semibold" required>
                                                        <option value="restaurant" {{ $item->location_type === 'restaurant' ? 'selected' : '' }}>🍽️ Restaurant</option>
                                                        <option value="bar_piscine" {{ $item->location_type === 'bar_piscine' ? 'selected' : '' }}>🏊 Bar Piscine</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="number" name="price" value="{{ intval($item->price) }}" class="form-control form-control-sm fw-bold text-success text-end" min="0" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <select name="is_available" class="form-select form-select-sm fw-semibold">
                                                        <option value="1" {{ $item->is_available ? 'selected' : '' }}>🟢 Disponible</option>
                                                        <option value="0" {{ !$item->is_available ? 'selected' : '' }}>🔴 Épuisé</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2 text-end text-nowrap">
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill py-0 px-2 me-1" title="Enregistrer">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                    <button type="button" onclick="toggleEditMenu({{ $item->id }})" class="btn btn-sm btn-secondary rounded-pill py-0 px-2" title="Annuler">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted small">
                                            Aucun plat ou boisson enregistré pour le moment.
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
</div>

<!-- MODALES FICHES TECHNIQUES (INGRÉDIENTS PAR PLAT) -->
@foreach($menuItems ?? [] as $item)
    @php
        $existingRows = ($recipesByMenu ?? collect())->get($item->id, collect());
    @endphp
    <div class="modal fade" id="recipeModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-header text-white py-3 px-4"
                     style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-basket2-fill text-warning me-2"></i>Fiche Technique : {{ $item->name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('admin.menu.recipe', $item->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <p class="text-muted small mb-0">
                                Définissez les quantités d'ingrédients déduites de l'économat pour <strong>1 portion vendue</strong>.
                            </p>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3 add-modal-ingredient"
                                    data-target="modal-ingredients-{{ $item->id }}">
                                + Ajouter un ingrédient
                            </button>
                        </div>

                        <div id="modal-ingredients-{{ $item->id }}" class="vstack gap-2">
                            @forelse($existingRows as $idx => $rec)
                                <div class="row g-2 align-items-center recipe-row p-2 rounded-3 border bg-light">
                                    <div class="col-md-7">
                                        <select name="ingredients[{{ $idx }}][stock_id]" class="form-select form-select-sm fw-semibold" required>
                                            <option value="">-- Choisir un article de l'économat --</option>
                                            @foreach($stockItems ?? [] as $st)
                                                <option value="{{ $st->id }}" {{ $rec->stock_item_id == $st->id ? 'selected' : '' }}>
                                                    {{ $st->name }} (Stock: {{ $st->current_stock }} {{ $st->unit }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.001" min="0.001" name="ingredients[{{ $idx }}][quantity]"
                                                   value="{{ (float) $rec->quantity_required }}" class="form-control fw-bold text-end" required>
                                            <span class="input-group-text">Qté / portion</span>
                                        </div>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-recipe-row" title="Retirer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="row g-2 align-items-center recipe-row p-2 rounded-3 border bg-light">
                                    <div class="col-md-7">
                                        <select name="ingredients[0][stock_id]" class="form-select form-select-sm fw-semibold">
                                            <option value="">-- Choisir un article de l'économat --</option>
                                            @foreach($stockItems ?? [] as $st)
                                                <option value="{{ $st->id }}">
                                                    {{ $st->name }} (Stock: {{ $st->current_stock }} {{ $st->unit }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.001" min="0.001" name="ingredients[0][quantity]"
                                                   class="form-control fw-bold text-end" placeholder="Ex: 0.250">
                                            <span class="input-group-text">Qté / portion</span>
                                        </div>
                                    </div>
                                    <div class="col-md-1 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-recipe-row" title="Retirer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Enregistrer la Fiche Technique
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- Modèle caché des options de stock pour JavaScript -->
<template id="stock-options-template">
    <option value="">-- Choisir ingrédient --</option>
    @foreach($stockItems ?? [] as $st)
        <option value="{{ $st->id }}" data-cost="{{ $st->unit_cost }}">
            {{ $st->name }} ({{ $st->current_stock }} {{ $st->unit }})
        </option>
    @endforeach
</template>

<script>
    function toggleEditMenu(id) {
        document.getElementById('menu-view-' + id).classList.toggle('d-none');
        document.getElementById('menu-edit-' + id).classList.toggle('d-none');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const optionsHtml     = document.getElementById('stock-options-template').innerHTML;
        const createContainer = document.getElementById('create-ingredients-container');
        const addCreateBtn    = document.getElementById('add-create-ingredient');
        const costPreview     = document.getElementById('create-cost-preview');
        let createIdx = 0;

        function recalculateCreateCost() {
            let totalCost = 0;
            createContainer.querySelectorAll('.create-ing-row').forEach(row => {
                const select   = row.querySelector('select');
                const qtyInput = row.querySelector('input');
                const opt      = select.options[select.selectedIndex];
                const unitCost = opt ? parseFloat(opt.getAttribute('data-cost') || '0') : 0;
                const qty      = parseFloat(qtyInput.value || '0');
                if (unitCost > 0 && qty > 0) {
                    totalCost += unitCost * qty;
                }
            });
            costPreview.textContent = Math.round(totalCost).toLocaleString('fr-FR') + ' F';
        }

        if (addCreateBtn && createContainer) {
            addCreateBtn.addEventListener('click', function () {
                const div = document.createElement('div');
                div.className = 'row g-1 align-items-center create-ing-row';
                div.innerHTML = `
                    <div class="col-7">
                        <select name="ingredients[${createIdx}][stock_id]" class="form-select form-select-sm">${optionsHtml}</select>
                    </div>
                    <div class="col-4">
                        <input type="number" step="0.001" min="0.001" name="ingredients[${createIdx}][quantity]" class="form-control form-control-sm text-end" placeholder="Qté">
                    </div>
                    <div class="col-1 text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 remove-recipe-row">&times;</button>
                    </div>
                `;
                createContainer.appendChild(div);
                createIdx++;
            });

            createContainer.addEventListener('change', recalculateCreateCost);
            createContainer.addEventListener('input', recalculateCreateCost);
        }

        document.querySelectorAll('.add-modal-ingredient').forEach(btn => {
            btn.addEventListener('click', function () {
                const targetId  = this.getAttribute('data-target');
                const container = document.getElementById(targetId);
                const idx       = container.querySelectorAll('.recipe-row').length + Math.floor(Math.random() * 1000);
                const div       = document.createElement('div');
                div.className = 'row g-2 align-items-center recipe-row p-2 rounded-3 border bg-light';
                div.innerHTML = `
                    <div class="col-md-7">
                        <select name="ingredients[${idx}][stock_id]" class="form-select form-select-sm fw-semibold" required>${optionsHtml}</select>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <input type="number" step="0.001" min="0.001" name="ingredients[${idx}][quantity]" class="form-control fw-bold text-end" placeholder="Ex: 0.250" required>
                            <span class="input-group-text">Qté / portion</span>
                        </div>
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-recipe-row" title="Retirer"><i class="bi bi-trash"></i></button>
                    </div>
                `;
                container.appendChild(div);
            });
        });

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-recipe-row');
            if (btn) {
                const row = btn.closest('.recipe-row, .create-ing-row');
                if (row) {
                    row.remove();
                    recalculateCreateCost();
                }
            }
        });
    });
</script>
@endsection
