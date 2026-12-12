@extends('layouts.app')

@section('title', 'Objets Trouvés & Consigne Bagages - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="container-fluid py-3">
    <!-- En-tête -->
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-bag-check-fill text-primary me-2"></i>Objets Trouvés & <span class="text-warning-emphasis">Consigne Bagages</span>
            </h2>
            <p class="text-muted small mb-0">
                Traçabilité des effets oubliés en chambre, tickets de bagagerie, notifications WhatsApp/Email et bons de décharge.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('success') }}</strong>
            @if(session('print_ticket_id'))
                <a href="{{ route('concierge.lost_found.ticket', session('print_ticket_id')) }}" target="_blank"
                   class="btn btn-sm btn-dark rounded-pill px-3 fw-bold ms-2">
                    <i class="bi bi-printer-fill me-1"></i> Imprimer le Ticket / Décharge
                </a>
            @endif
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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

    <!-- Cartes KPI -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Objets Trouvés en Garde</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['stored_items'] }} <small class="fs-6 fw-normal">objet(s) à réclamer</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Bagages en Consigne</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['stored_luggage'] }} <small class="fs-6 fw-normal">dépôt(s) actif(s)</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Total Restitués aux Clients</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['returned_total'] }} <small class="fs-6 fw-normal">dossier(s) clôturé(s)</small></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- COLONNE GAUCHE : FORMULAIRE D'ENREGISTREMENT -->
        <div class="col-lg-4">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="card-header text-white py-3 px-4 fw-bold" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                    <i class="bi bi-plus-circle-fill text-warning me-2"></i>Nouvel Enregistrement
                </div>
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('concierge.lost_found.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-uppercase text-primary">Type de dossier *</label>
                            <select name="record_type" id="recordTypeSelect" class="form-select form-select-sm fw-bold" required>
                                <option value="lost_item">🔍 Objet Trouvé / Oublié</option>
                                <option value="luggage">🧳 Consigne Bagages (Bagagerie)</option>
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-8">
                                <label class="form-label fw-bold small">Désignation / Objet *</label>
                                <input type="text" name="item_name" class="form-control form-control-sm fw-semibold" placeholder="Ex: Chargeur iPhone, Valise noire..." required>
                            </div>
                            <div class="col-4">
                                <label class="form-label fw-bold small">Nb Colis</label>
                                <input type="number" name="baggage_count" value="1" min="1" max="50" class="form-control form-control-sm fw-bold">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Chambre liée</label>
                                <select name="room_id" class="form-select form-select-sm">
                                    <option value="">-- Aucune --</option>
                                    @foreach($rooms as $r)
                                        <option value="{{ $r->id }}">Ch. {{ $r->number }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Lieu précis</label>
                                <input type="text" name="location_found" class="form-control form-control-sm" placeholder="Ex: Sous le lit, Lobby...">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Client connu (Pré-remplissage auto)</label>
                            <select name="customer_id" id="lfCustomerSelect" class="form-select form-select-sm">
                                <option value="" data-name="" data-phone="" data-email="">-- Sélectionner ou saisir manuellement --</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" data-name="{{ $c->full_name }}" data-phone="{{ $c->phone }}" data-email="{{ $c->email ?? '' }}">
                                        {{ $c->full_name }} ({{ $c->phone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Nom du Client</label>
                                <input type="text" name="guest_name" id="lfGuestName" class="form-control form-control-sm" placeholder="Nom complet">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Téléphone (WhatsApp)</label>
                                <input type="text" name="guest_phone" id="lfGuestPhone" class="form-control form-control-sm" placeholder="07 00 00 00 00">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Email Client</label>
                                <input type="email" name="guest_email" id="lfGuestEmail" class="form-control form-control-sm" placeholder="client@email.com">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Trouvé / Reçu par</label>
                                <input type="text" name="found_by" value="{{ Auth::user()?->name }}" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Détails / État / Contenu</label>
                            <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Marque, signes distinctifs..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small">Photo (Optionnel)</label>
                            <input type="file" name="photo" accept="image/*" class="form-control form-control-sm">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
                            <i class="bi bi-ticket-detailed-fill me-1"></i> Générer le Ticket & Enregistrer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- COLONNE DROITE : REGISTRE & RESTITUTIONS -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <!-- Barre de recherche & filtres -->
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <form action="{{ route('concierge.lost_found.index') }}" method="GET" class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Ticket, objet, nom, téléphone...">
                        </div>
                        <div class="col-md-3">
                            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Tous les types</option>
                                <option value="lost_item" {{ $typeFilter === 'lost_item' ? 'selected' : '' }}>🔍 Objets Trouvés</option>
                                <option value="luggage" {{ $typeFilter === 'luggage' ? 'selected' : '' }}>🧳 Consigne Bagages</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">Tous les statuts</option>
                                <option value="stored" {{ $statusFilter === 'stored' ? 'selected' : '' }}>🟡 En garde / Consigne</option>
                                <option value="returned" {{ $statusFilter === 'returned' ? 'selected' : '' }}>🟢 Restitué</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill fw-bold">Filtrer</button>
                            @if($search || $typeFilter || $statusFilter)
                                <a href="{{ route('concierge.lost_found.index') }}" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-x-lg"></i></a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Tableau des objets & bagages -->
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Ticket & Date</th>
                                    <th>Objet / Bagage</th>
                                    <th>Client & Lieu</th>
                                    <th class="text-center">Statut</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $rec)
                                    <tr>
                                        <td class="ps-4 text-nowrap">
                                            <span class="font-monospace fw-bold text-primary">{{ $rec->ticket_number }}</span>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                {{ \Carbon\Carbon::parse($rec->created_at)->format('d/m/Y H:i') }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if(!empty($rec->photo_path))
                                                    <a href="{{ asset('storage/' . $rec->photo_path) }}" target="_blank">
                                                        <img src="{{ asset('storage/' . $rec->photo_path) }}" alt="Photo" class="rounded border" style="width: 40px; height: 40px; object-fit: cover;">
                                                    </a>
                                                @endif
                                                <div>
                                                    <div class="fw-bold text-dark">
                                                        @if($rec->record_type === 'luggage')
                                                            <span class="badge bg-info-subtle text-info-emphasis me-1">🧳 {{ $rec->baggage_count }} colis</span>
                                                        @else
                                                            <span class="badge bg-warning-subtle text-warning-emphasis me-1">🔍 Objet</span>
                                                        @endif
                                                        {{ $rec->item_name }}
                                                    </div>
                                                    @if($rec->description)
                                                        <div class="text-muted" style="font-size: 0.72rem;">{{ \Illuminate\Support\Str::limit($rec->description, 55) }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $rec->guest_name ?: 'Client non identifié' }}</div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                {{ $rec->room_number ? 'Ch. ' . $rec->room_number : ($rec->location_found ?: 'Réception') }}
                                                @if($rec->guest_phone) • {{ $rec->guest_phone }} @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            @if($rec->status === 'stored')
                                                <span class="badge bg-warning text-dark rounded-pill px-2 fw-bold">En garde</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 fw-bold">Restitué</span>
                                                <div class="text-muted" style="font-size: 0.68rem;">à {{ $rec->returned_to_name }}</div>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4 text-nowrap">
                                            <!-- Ticket / Décharge -->
                                            <a href="{{ route('concierge.lost_found.ticket', $rec->id) }}" target="_blank"
                                               class="btn btn-sm btn-outline-dark rounded-pill px-2 py-0 me-1" title="Imprimer Ticket / Décharge">
                                                <i class="bi bi-printer-fill"></i>
                                            </a>

                                            <!-- Alerte WhatsApp directe -->
                                            @if(!empty($rec->guest_phone) && $rec->status === 'stored')
                                                @php
                                                    $waPhone = preg_replace('/[^0-9]/', '', $rec->guest_phone);
                                                    if (strlen($waPhone) === 10) $waPhone = '225' . $waPhone;
                                                    $waMsg = urlencode("Bonjour {$rec->guest_name}, nous avons enregistré votre {$rec->item_name} sous la référence {$rec->ticket_number} à la réception de " . ($hotelSetting?->hotel_name ?? 'notre hôtel') . ".");
                                                @endphp
                                                <a href="https://wa.me{{ $waPhone }}?text={{ $waMsg }}" target="_blank"
                                                   class="btn btn-sm btn-outline-success rounded-pill px-2 py-0 me-1" title="Notifier sur WhatsApp">
                                                    <i class="bi bi-whatsapp"></i>
                                                </a>
                                            @endif

                                            <!-- Bouton Restituer -->
                                            @if($rec->status === 'stored')
                                                <button type="button"
                                                        class="btn btn-sm btn-success rounded-pill px-3 py-0 fw-bold"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#returnItemModal"
                                                        data-id="{{ $rec->id }}"
                                                        data-ticket="{{ $rec->ticket_number }}"
                                                        data-item="{{ $rec->item_name }}"
                                                        data-guest="{{ $rec->guest_name }}">
                                                    Restituer
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="bi bi-bag-x fs-2 d-block mb-2 text-secondary"></i>
                                            Aucun objet trouvé ou bagage en consigne enregistré.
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

<!-- MODALE : RESTITUTION D'UN OBJET OU BAGAGE -->
<div class="modal fade" id="returnItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="returnItemForm" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header bg-success text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-box-arrow-up-right text-warning me-2"></i>Restitution — <span id="retTicketLabel"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="p-3 rounded-3 bg-light border mb-3 small">
                    Objet / Bagage : <strong id="retItemLabel" class="text-dark"></strong>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nom & Prénoms du bénéficiaire *</label>
                    <input type="text" name="returned_to_name" id="retGuestName" class="form-control" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold small">N° Pièce d'Identité présentée (CNI / Passeport)</label>
                    <input type="text" name="returned_to_id_card" class="form-control" placeholder="Ex: CI00123456">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Confirmer la Restitution</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const custSelect = document.getElementById('lfCustomerSelect');
    if (custSelect) {
        custSelect.addEventListener('change', function () {
            const opt = this.selectedOptions[0];
            if (opt && this.value) {
                document.getElementById('lfGuestName').value  = opt.getAttribute('data-name') || '';
                document.getElementById('lfGuestPhone').value = opt.getAttribute('data-phone') || '';
                document.getElementById('lfGuestEmail').value = opt.getAttribute('data-email') || '';
            }
        });
    }

    const retModal = document.getElementById('returnItemModal');
    if (retModal) {
        retModal.addEventListener('show.bs.modal', function (e) {
            const btn = e.relatedTarget;
            document.getElementById('returnItemForm').action      = '/concierge/lost-found/' + btn.getAttribute('data-id') + '/return';
            document.getElementById('retTicketLabel').textContent = btn.getAttribute('data-ticket');
            document.getElementById('retItemLabel').textContent   = btn.getAttribute('data-item');
            document.getElementById('retGuestName').value         = btn.getAttribute('data-guest') || '';
        });
    }
});
</script>
@endsection
