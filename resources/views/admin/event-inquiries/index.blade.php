@extends('layouts.app')

@section('title', 'Demandes de Devis Salles & Événements')

@section('content')
<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <div>
        <h1 class="h2 text-dark mb-0"><i class="bi bi-mic-fill text-primary me-2"></i>Devis Salles Pro & Événements</h1>
        <small class="text-muted">Chiffrez les demandes reçues depuis le site web et envoyez la proforma en un clic</small>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-uppercase text-secondary">
                <tr>
                    <th class="ps-4">Réf / Date</th>
                    <th>Espace & Capacité</th>
                    <th>Client / Société</th>
                    <th>Montant Devis</th>
                    <th>Statut</th>
                    <th class="text-end pe-4">Chiffrage & Envoi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inq)
                    @php
                        $refDevis = 'DEV-' . str_pad($inq->id, 4, '0', STR_PAD_LEFT);
                        $waNumber = preg_replace('/[^0-9]/', '', (string) $inq->phone);
                        if (strlen($waNumber) === 10 && str_starts_with($waNumber, '0')) {
                            $waNumber = '225' . $waNumber;
                        }

                        $linesDevis = "";
                        if (($inq->room_rental_fee ?? 0) > 0) {
                            $linesDevis .= "• *Location Salle :* " . number_format($inq->room_rental_fee, 0, ',', ' ') . " F CFA\n";
                        }
                        if (($inq->package_total ?? 0) > 0) {
                            $linesDevis .= "• *Forfait Séminaire / Coworking ({$inq->package_count} pers. × " . number_format($inq->package_unit_price ?? 0, 0, ',', ' ') . " F) :* " . number_format($inq->package_total, 0, ',', ' ') . " F CFA\n";
                        }
                        if (($inq->coffee_total ?? 0) > 0) {
                            $linesDevis .= "• *Pause-Café ({$inq->coffee_count} pers. × " . number_format($inq->coffee_unit_price ?? 0, 0, ',', ' ') . " F) :* " . number_format($inq->coffee_total, 0, ',', ' ') . " F CFA\n";
                        }
                        if (($inq->restaurant_total ?? 0) > 0) {
                            $linesDevis .= "• *Restaurant / Déjeuner ({$inq->restaurant_count} pers. × " . number_format($inq->restaurant_unit_price ?? 0, 0, ',', ' ') . " F) :* " . number_format($inq->restaurant_total, 0, ',', ' ') . " F CFA\n";
                        }
                        if (($inq->equipment_fee ?? 0) > 0) {
                            $linesDevis .= "• *Sonorisation & Équipements :* " . number_format($inq->equipment_fee, 0, ',', ' ') . " F CFA\n";
                        }

                        $msgDevis = "Bonjour {$inq->full_name},\n\n"
                            . "Suite à votre demande auprès de *" . config('hotel.name', 'Hotel Manager Resort') . "*, voici notre proposition tarifaire (*{$refDevis}*) :\n\n"
                            . "• *Espace :* {$inq->space_type} ({$inq->guests_count} pers.)\n"
                            . "• *Date :* " . \Carbon\Carbon::parse($inq->event_date)->format('d/m/Y') . "\n"
                            . $linesDevis
                            . "• *TOTAL TTC : " . number_format($inq->quoted_total ?? 0, 0, ',', ' ') . " F CFA*\n\n"
                            . (!empty($inq->admin_notes) ? "_Conditions : {$inq->admin_notes}_\n\n" : "")
                            . "Merci de nous confirmer votre accord pour bloquer la salle.";

                        $waBase    = 'https://wa' . '.me/';
                        $waSendUrl = $waBase . $waNumber . '?text=' . rawurlencode($msgDevis);
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-dark rounded-pill mb-1">{{ $refDevis }}</span>
                            <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($inq->event_date)->format('d/m/Y') }}</div>
                        </td>
                        <td>
                            <span class="fw-semibold text-primary d-block">{{ $inq->space_type }}</span>
                            <span class="badge bg-secondary-subtle text-dark rounded-pill">{{ $inq->guests_count }} pers.</span>
                            @if($inq->details)
                                <small class="text-muted d-block mt-1" style="max-width: 220px;">{{ $inq->details }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold d-block">{{ $inq->full_name }}</span>
                            @if($inq->company_name)<small class="text-muted d-block">{{ $inq->company_name }}</small>@endif
                            <small class="text-secondary"><i class="bi bi-telephone me-1"></i>{{ $inq->phone }}</small>
                        </td>

                        <td>
                            @if(($inq->quoted_total ?? 0) > 0)
                                <span class="fw-bold text-success fs-6 d-block">{{ number_format($inq->quoted_total, 0, ',', ' ') }} F CFA</span>
                                <small class="text-muted d-block" style="font-size: 0.74rem;">
                                    @if(($inq->room_rental_fee ?? 0) > 0) Salle: {{ number_format($inq->room_rental_fee, 0, ',', ' ') }}F @endif
                                    @if(($inq->package_total ?? 0) > 0) • Forfait: {{ $inq->package_count }}×{{ number_format($inq->package_unit_price, 0, ',', ' ') }}F @endif
                                    @if(($inq->coffee_total ?? 0) > 0) • Café: {{ $inq->coffee_count }}×{{ number_format($inq->coffee_unit_price, 0, ',', ' ') }}F @endif
                                    @if(($inq->restaurant_total ?? 0) > 0) • Resto: {{ $inq->restaurant_count }}×{{ number_format($inq->restaurant_unit_price, 0, ',', ' ') }}F @endif
                                </small>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">À chiffrer</span>
                            @endif
                        </td>


                        <td>
                            <form action="{{ route('admin.inquiries.status', $inq->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm fw-semibold rounded-pill">
                                    <option value="pending" {{ $inq->status === 'pending' ? 'selected' : '' }}>🟡 En attente</option>
                                    <option value="contacted" {{ $inq->status === 'contacted' ? 'selected' : '' }}>🔵 Devis envoyé</option>
                                    <option value="confirmed" {{ $inq->status === 'confirmed' ? 'selected' : '' }}>🟢 Confirmé</option>
                                    <option value="cancelled" {{ $inq->status === 'cancelled' ? 'selected' : '' }}>🔴 Annulé</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-end pe-4">
    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
        <!-- 1. Bouton Chiffrer le Devis -->
        <button type="button"
                class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold open-quote-btn"
                data-bs-toggle="modal"
                data-bs-target="#quoteModal"
                data-action="{{ route('admin.inquiries.quote', $inq->id) }}"
                data-ref="{{ $refDevis }}"
                data-client="{{ $inq->full_name }} ({{ $inq->space_type }})"
                data-guests="{{ $inq->guests_count ?? 1 }}"
                data-rental="{{ $inq->room_rental_fee ?? 0 }}"
                data-coffee-qty="{{ $inq->coffee_count ?? $inq->guests_count ?? 0 }}"
                data-coffee-pu="{{ $inq->coffee_unit_price ?? 0 }}"
                data-resto-qty="{{ $inq->restaurant_count ?? $inq->guests_count ?? 0 }}"
                data-resto-pu="{{ $inq->restaurant_unit_price ?? 0 }}"
                data-pkg-qty="{{ $inq->package_count ?? $inq->guests_count ?? 0 }}"
                data-pkg-pu="{{ $inq->package_unit_price ?? 0 }}"
                data-equipment="{{ $inq->equipment_fee ?? 0 }}"
                data-notes="{{ $inq->admin_notes ?? '' }}">
            <i class="bi bi-calculator me-1"></i> {{ ($inq->quoted_total ?? 0) > 0 ? 'Modifier Devis' : 'Établir Devis' }}
        </button>

        <!-- 2. Boutons Envoyer WhatsApp, Imprimer Proforma & Bloquer Salle -->
        @if(($inq->quoted_total ?? 0) > 0)
            <a href="{{ $waSendUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold" title="Envoyer le devis chiffré sur WhatsApp">
                <i class="bi bi-whatsapp me-1"></i> Envoyer
            </a>
            <a href="{{ route('admin.inquiries.print', $inq->id) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-2" title="Imprimer la Proforma PDF">
                <i class="bi bi-printer"></i>
            </a>

            @if($inq->status !== 'confirmed')
                <button type="button"
                        class="btn btn-sm btn-warning text-dark rounded-pill px-3 fw-bold"
                        data-bs-toggle="modal"
                        data-bs-target="#convertModal"
                        data-action="{{ route('admin.inquiries.convert', $inq->id) }}"
                        data-ref="{{ $refDevis }}"
                        data-client="{{ $inq->full_name }} ({{ $inq->space_type }})"
                        data-total="{{ number_format($inq->quoted_total, 0, ',', ' ') }} F CFA"
                        title="Valider l'accord client et bloquer la salle">
                    <i class="bi bi-calendar2-check-fill me-1"></i> Bloquer salle
                </button>
            @endif
        @endif

        <!-- 3. Supprimer -->
        <form action="{{ route('admin.inquiries.destroy', $inq->id) }}" method="POST" onsubmit="return confirm('Supprimer cette demande ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
        </form>
    </div>
</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Aucune demande de devis salle reçue pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modale de Chiffrage Détaillé du Devis -->
<div class="modal fade" id="quoteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form id="quoteForm" method="POST">
                @csrf
                <div class="modal-header bg-light border-0 rounded-top-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bi bi-file-earmark-text text-primary me-2"></i>Chiffrer le Devis <span id="qModalRef" class="text-primary"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="alert alert-primary py-2 px-3 small fw-semibold mb-3" id="qModalClient"></div>

                    <div class="table-responsive border rounded-3 mb-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="bg-light small text-uppercase text-secondary">
                                <tr>
                                    <th class="ps-3" style="width: 38%;">Poste de prestation</th>
                                    <th style="width: 18%;">Nombre (Pers.)</th>
                                    <th style="width: 22%;">Prix Unitaire (F)</th>
                                    <th class="text-end pe-3" style="width: 22%;">Montant (F CFA)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- 1. Location Salle -->
                                <tr>
                                    <td class="ps-3 fw-semibold">🏢 Location privative de la salle</td>
                                    <td><span class="badge bg-light text-muted border">Forfait</span></td>
                                    <td>
                                        <input type="number" name="room_rental_fee" id="qRental" class="form-control form-control-sm quote-calc" min="0" step="500" value="0">
                                    </td>
                                    <td class="text-end pe-3 fw-bold" id="subRental">0 F</td>
                                </tr>

                                <!-- 2. Forfait Séminaire / Coworking par personne -->
                                <tr>
                                    <td class="ps-3 fw-semibold">💼 Forfait Séminaire / Coworking</td>
                                    <td>
                                        <input type="number" name="package_count" id="qPkgQty" class="form-control form-control-sm quote-calc" min="0" value="0">
                                    </td>
                                    <td>
                                        <input type="number" name="package_unit_price" id="qPkgPu" class="form-control form-control-sm quote-calc" min="0" step="500" value="0">
                                    </td>
                                    <td class="text-end pe-3 fw-bold text-primary" id="subPkg">0 F</td>
                                </tr>

                                <!-- 3. Pause-Café à part -->
                                <tr>
                                    <td class="ps-3 fw-semibold">☕ Pause-Café</td>
                                    <td>
                                        <input type="number" name="coffee_count" id="qCoffeeQty" class="form-control form-control-sm quote-calc" min="0" value="0">
                                    </td>
                                    <td>
                                        <input type="number" name="coffee_unit_price" id="qCoffeePu" class="form-control form-control-sm quote-calc" min="0" step="250" value="0">
                                    </td>
                                    <td class="text-end pe-3 fw-bold text-primary" id="subCoffee">0 F</td>
                                </tr>

                                <!-- 4. Restaurant / Déjeuner à part -->
                                <tr>
                                    <td class="ps-3 fw-semibold">🍽️ Restaurant / Déjeuner</td>
                                    <td>
                                        <input type="number" name="restaurant_count" id="qRestoQty" class="form-control form-control-sm quote-calc" min="0" value="0">
                                    </td>
                                    <td>
                                        <input type="number" name="restaurant_unit_price" id="qRestoPu" class="form-control form-control-sm quote-calc" min="0" step="500" value="0">
                                    </td>
                                    <td class="text-end pe-3 fw-bold text-primary" id="subResto">0 F</td>
                                </tr>

                                <!-- 5. Sonorisation & Équipements -->
                                <tr>
                                    <td class="ps-3 fw-semibold">🎤 Sonorisation & Matériel</td>
                                    <td><span class="badge bg-light text-muted border">Forfait</span></td>
                                    <td>
                                        <input type="number" name="equipment_fee" id="qEquipment" class="form-control form-control-sm quote-calc" min="0" step="500" value="0">
                                    </td>
                                    <td class="text-end pe-3 fw-bold" id="subEquip">0 F</td>
                                </tr>
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="ps-3 fw-semibold text-secondary small">Sous-total Restaurant + Pause-Café :</td>
                                    <td class="text-end pe-3 fw-bold text-dark" id="subFoodTotal">0 F CFA</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="p-3 bg-success-subtle rounded-3 mb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">TOTAL GÉNÉRAL DU DEVIS :</span>
                        <span class="fw-bold text-success fs-5" id="qTotalDisplay">0 F CFA</span>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold">Conditions & Prestations incluses</label>
                        <textarea name="admin_notes" id="qNotes" class="form-control" rows="2" placeholder="Ex: Vidéoprojecteur, sonorisation, pause-café incluse. Acompte de 50% à la confirmation."></textarea>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Enregistrer le devis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="convertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <form id="convertForm" method="POST">
                @csrf
                <div class="modal-header bg-warning-subtle border-0 rounded-top-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bi bi-building-check text-warning me-2"></i>Bloquer la salle (<span id="cModalRef"></span>)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded-3 mb-3 small">
                        <div class="fw-bold text-dark" id="cModalClient"></div>
                        <div class="text-success fw-bold mt-1">Montant du devis : <span id="cModalTotal"></span></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Salle physique à affecter *</label>
                        <select name="space_id" class="form-select" required>
                            <option value="">Sélectionner une salle...</option>
                            @foreach($spaces ?? [] as $sp)
                                <option value="{{ $sp->id }}">
                                    {{ $sp->name }} ({{ ucfirst($sp->category) }} - {{ $sp->capacity }} places)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold">Formule *</label>
                            <select name="pricing_type" class="form-select form-select-sm" required>
                                <option value="full_day" selected>Journée</option>
                                <option value="half_day">Demi-journée</option>
                                <option value="hourly">À l'heure</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Début *</label>
                            <input type="time" name="start_time" class="form-control form-control-sm" value="08:30" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Fin *</label>
                            <input type="time" name="end_time" class="form-control form-control-sm" value="17:00" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-success">Acompte encaissé (F)</label>
                            <input type="number" name="amount_paid" class="form-control fw-bold" min="0" step="500" value="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-success">Mode de règlement</label>
                            <select name="payment_method" class="form-select fw-bold">
                                <option value="cash">💵 Espèces</option>
                                <option value="wave">🧡 Wave</option>
                                <option value="orange_money">🍊 Orange Money</option>
                                <option value="mtn_momo">💛 MTN MoMo</option>
                                <option value="moov_money">🔵 Moov Money</option>
                                <option value="card">💳 Carte / TPE</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning text-dark rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-1"></i> Confirmer & Bloquer la salle
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Calcul en direct et remplissage de la modale de chiffrage (#quoteModal)
    const quoteModal = document.getElementById('quoteModal');

    function updateQuoteTotal() {
        const rental    = parseFloat(document.getElementById('qRental')?.value) || 0;
        const pkgTot    = (parseInt(document.getElementById('qPkgQty')?.value, 10) || 0) * (parseFloat(document.getElementById('qPkgPu')?.value) || 0);
        const coffeeTot = (parseInt(document.getElementById('qCoffeeQty')?.value, 10) || 0) * (parseFloat(document.getElementById('qCoffeePu')?.value) || 0);
        const restoTot  = (parseInt(document.getElementById('qRestoQty')?.value, 10) || 0) * (parseFloat(document.getElementById('qRestoPu')?.value) || 0);
        const equip     = parseFloat(document.getElementById('qEquipment')?.value) || 0;

        const foodTotal  = coffeeTot + restoTot;
        const grandTotal = rental + pkgTot + foodTotal + equip;

        document.getElementById('subRental').textContent    = rental.toLocaleString('fr-FR') + ' F';
        document.getElementById('subPkg').textContent       = pkgTot.toLocaleString('fr-FR') + ' F';
        document.getElementById('subCoffee').textContent    = coffeeTot.toLocaleString('fr-FR') + ' F';
        document.getElementById('subResto').textContent     = restoTot.toLocaleString('fr-FR') + ' F';
        document.getElementById('subEquip').textContent     = equip.toLocaleString('fr-FR') + ' F';
        document.getElementById('subFoodTotal').textContent = foodTotal.toLocaleString('fr-FR') + ' F CFA';
        document.getElementById('qTotalDisplay').textContent = grandTotal.toLocaleString('fr-FR') + ' F CFA';
    }

    document.querySelectorAll('.quote-calc').forEach(inp => {
        inp.addEventListener('input', updateQuoteTotal);
    });

    if (quoteModal) {
        quoteModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('quoteForm').action         = btn.getAttribute('data-action') || '';
            document.getElementById('qModalRef').textContent    = btn.getAttribute('data-ref') || '';
            document.getElementById('qModalClient').textContent = btn.getAttribute('data-client') || '';

            document.getElementById('qRental').value    = btn.getAttribute('data-rental') || 0;
            document.getElementById('qPkgQty').value    = btn.getAttribute('data-pkg-qty') || 0;
            document.getElementById('qPkgPu').value     = btn.getAttribute('data-pkg-pu') || 0;
            document.getElementById('qCoffeeQty').value = btn.getAttribute('data-coffee-qty') || 0;
            document.getElementById('qCoffeePu').value  = btn.getAttribute('data-coffee-pu') || 0;
            document.getElementById('qRestoQty').value  = btn.getAttribute('data-resto-qty') || 0;
            document.getElementById('qRestoPu').value   = btn.getAttribute('data-resto-pu') || 0;
            document.getElementById('qEquipment').value = btn.getAttribute('data-equipment') || 0;
            document.getElementById('qNotes').value     = btn.getAttribute('data-notes') || '';

            updateQuoteTotal();
        });
    }

    // 2. Remplissage de la modale de conversion en réservation (#convertModal)
    const convertModal = document.getElementById('convertModal');
    if (convertModal) {
        convertModal.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('convertForm').action       = btn.getAttribute('data-action') || '';
            document.getElementById('cModalRef').textContent    = btn.getAttribute('data-ref') || '';
            document.getElementById('cModalClient').textContent = btn.getAttribute('data-client') || '';
            document.getElementById('cModalTotal').textContent  = btn.getAttribute('data-total') || '';
        });
    }
});
</script>

@endsection
