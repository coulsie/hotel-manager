@extends('layouts.app')

@section('title', 'Facture Chambre ' . $room->number . ' - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
@php
    $setting = \App\Models\HotelSetting::current();
@endphp

<!-- Boutons d'actions en haut (Masqués à l'impression) -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom d-print-none gap-2">
    <h1 class="h2 text-dark mb-0">
        <i class="bi bi-file-earmark-text text-primary me-2"></i>Facture Séjour : Chambre {{ $room->number }}
    </h1>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('billing.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
            <i class="bi bi-arrow-left me-1"></i> Retour aux encours
        </a>

        {{-- BOUTON FACTURE NORMALISÉE FNE (DGI) --}}
        @if(isset($fneInvoice) && $fneInvoice)
            <a href="{{ route('billing.pdf', $fneInvoice->id) }}" target="_blank"
               class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-qr-code me-1"></i> Imprimer Facture FNE (PDF)
            </a>
        @elseif(isset($lastStayBilling) && $lastStayBilling)
            <button type="button"
                    class="btn btn-success rounded-pill px-4 fw-bold shadow-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#roomFneModal">
                <i class="bi bi-qr-code-scan me-1"></i> Émettre Facture FNE (DGI)
            </button>
        @endif

        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Imprimer Reçu Interne
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-print-none" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-print-none" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- LE REÇU / FACTURE PHYSIQUE -->
<div class="invoice-box p-5 bg-white shadow rounded-4 border">

    <!-- Entête de la facture (dynamique depuis /settings) -->
    <div class="row mb-5">
        <div class="col-6">
            <h3 class="fw-black text-primary mb-1">
                <i class="bi bi-building-fill me-2"></i>{{ strtoupper($setting->hotel_name) }}
            </h3>
            <p class="text-muted small mb-0">
                {{ $setting->address ?? "Abidjan, Côte d'Ivoire" }}<br>
                @if(!empty($setting->phones))
                    Tél: {{ implode(' / ', $setting->phones) }}
                @endif
                @if($setting->email)
                    | Email: {{ $setting->email }}
                @endif
                @if($setting->ncc || $setting->rccm)
                    <br><strong>NCC :</strong> {{ $setting->ncc ?? 'N/A' }} | <strong>RCCM :</strong> {{ $setting->rccm ?? 'N/A' }}
                @endif
            </p>
        </div>
        <div class="col-6 text-end">
            <h2 class="fw-bold text-uppercase text-secondary mb-1" style="letter-spacing: 1px;">Facture</h2>
            <div class="text-dark fw-bold mb-1">N° FAC-{{ date('Ymd') }}-{{ $room->id }}</div>
            @if(isset($fneInvoice) && $fneInvoice && $fneInvoice->fne_reference)
                <div class="text-success fw-bold small mb-1">Réf. DGI : {{ $fneInvoice->fne_reference }}</div>
            @endif
            <div class="text-muted small">Date d'émission : {{ date('d/m/Y à H:i') }}</div>
        </div>
    </div>

    <!-- Informations Client & Chambre -->
    <div class="row p-4 bg-light rounded-4 border mb-5">
        <div class="col-6 border-end">
            <h6 class="text-muted text-uppercase fw-bold small mb-2">Détails de l'Hébergement</h6>
            <div class="fs-6 fw-bold text-dark">Chambre : <span class="text-primary">{{ $room->number }}</span></div>
            <div class="text-secondary small mt-1">Catégorie : <span class="badge bg-secondary">{{ strtoupper($room->type) }}</span></div>
            <div class="text-secondary small mt-1">Prix unitaire nuitée : {{ number_format($room->price_per_night, 0, ',', ' ') }} F CFA</div>
        </div>
        <div class="col-6 ps-4">
            <h6 class="text-muted text-uppercase fw-bold small mb-2">Facturé à</h6>
            <div class="fs-6 fw-bold text-dark">{{ $room->currentGuest->name ?? 'Client Passager / Client de la Chambre' }}</div>
            <div class="text-secondary small mt-1">Date d'arrivée : {{ $room->currentCheckin->checkin_date ?? date('d/m/Y') }}</div>
            <div class="text-secondary small mt-1">
                Statut du règlement :
                @if(isset($isPaid) && $isPaid)
                    <span class="badge bg-success rounded-pill px-3 py-1.5"><i class="bi bi-check-all me-1"></i> PAYÉ & CLÔTURÉ</span>
                @else
                    <span class="badge bg-danger rounded-pill px-3 py-1.5"><i class="bi bi-exclamation-triangle me-1"></i> En attente de paiement</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Tableau détaillé des consommations -->
    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-list-ul text-primary me-2"></i>Détail des Prestations consommées</h5>
    <div class="table-responsive mb-5">
        <table class="table table-bordered align-middle">
            <thead class="table-light text-uppercase small" style="font-size: 0.75rem;">
                <tr>
                    <th class="py-3 ps-3">Désignation de la prestation / Service</th>
                    <th class="text-center py-3" style="width: 15%;">Quantité / Nuits</th>
                    <th class="text-end py-3" style="width: 20%;">Prix Unitaire</th>
                    <th class="text-end py-3 pe-3" style="width: 25%;">Total (F CFA)</th>
                </tr>
            </thead>
                        <tbody>
                <!-- 1. BLOC LOGEMENT (UTILISE DIRECTEMENT $days ET $roomCost DU CONTRÔLEUR) -->
                @php
                    $nights        = $days ?? 1;
                    $total_lodging = $roomCost ?? ($room->price_per_night * $nights);
                    $grand_total   = $total_lodging;
                @endphp
                <tr>
                    <td class="ps-3 fw-bold text-dark">
                        <i class="bi bi-moon-stars me-2 text-indigo"></i>Frais de Logement / Nuitées hôtelières
                    </td>
                    <td class="text-center fw-bold">{{ $nights }}</td>
                    <td class="text-end js-fx-price" data-xof="{{ (float) $room->price_per_night }}">
                        {{ number_format($room->price_per_night, 0, ',', ' ') }} F
                    </td>
                    <td class="text-end pe-3 fw-bold text-primary js-fx-price" data-xof="{{ (float) $total_lodging }}">
                        {{ number_format($total_lodging, 0, ',', ' ') }} F
                    </td>
                </tr>

                <!-- 2. BLOC RESTAURATION (UTILISE $orders DU CONTRÔLEUR, HORS COMMANDES PAYÉES EN CASH) -->
                @if(isset($orders) && $orders->count() > 0)
                    @foreach($orders as $order)
                        @if($order->status !== 'paid')
                            @php $grand_total += $order->total_amount; @endphp
                            <tr>
                                <td class="ps-3 text-dark">
                                    <i class="bi bi-egg-fried me-2 text-warning"></i>Restauration - Commande N°#{{ $order->id }}
                                </td>
                                <td class="text-center">1</td>
                                <td class="text-end js-fx-price" data-xof="{{ (float) $order->total_amount }}">
                                    {{ number_format($order->total_amount, 0, ',', ' ') }} F
                                </td>
                                <td class="text-end pe-3 fw-bold text-dark js-fx-price" data-xof="{{ (float) $order->total_amount }}">
                                    {{ number_format($order->total_amount, 0, ',', ' ') }} F
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @endif

                <!-- 3. BLOC PRESSING & LAVAGE AUTO -->
                @if(isset($extraServices) && $extraServices->count() > 0)
                    @foreach($extraServices as $srv)
                        @php $grand_total += $srv->total_amount; @endphp
                        <tr>
                            <td class="ps-3 text-dark">
                                @if($srv->category === 'pressing')
                                    <i class="bi bi-droplet-half me-2 text-info"></i>Pressing - {{ $srv->service_name }}
                                @else
                                    <i class="bi bi-car-front-fill me-2 text-primary"></i>Lavage Auto - {{ $srv->service_name }}
                                @endif
                            </td>
                            <td class="text-center">{{ $srv->quantity }}</td>
                            <td class="text-end js-fx-price" data-xof="{{ (float) $srv->unit_price }}">
                                {{ number_format($srv->unit_price, 0, ',', ' ') }} F
                            </td>
                            <td class="text-end pe-3 fw-bold text-dark js-fx-price" data-xof="{{ (float) $srv->total_amount }}">
                                {{ number_format($srv->total_amount, 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @endforeach
                @endif

                <!-- 3 bis. BLOC ACTIVITÉS & SERVICES ANNEXES (PISCINE, SPA, NAVETTE...) -->
                @if(isset($activityBookings) && $activityBookings->count() > 0)
                    @foreach($activityBookings as $act)
                        @php $grand_total += $act->total_amount; @endphp
                        <tr>
                            <td class="ps-3 text-dark">
                                <i class="bi bi-water me-2 text-primary"></i>{{ ucfirst($act->activity_category ?? 'Activité') }} - {{ $act->activity_name }}
                            </td>
                            <td class="text-center">{{ $act->quantity }}</td>
                            <td class="text-end js-fx-price" data-xof="{{ (float) $act->unit_price }}">
                                {{ number_format($act->unit_price, 0, ',', ' ') }} F
                            </td>
                            <td class="text-end pe-3 fw-bold text-dark js-fx-price" data-xof="{{ (float) $act->total_amount }}">
                                {{ number_format($act->total_amount, 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @endforeach
                @endif

                <!-- 4. BLOC BILLETTERIE / CONCERTS IMPUTÉS SUR LA CHAMBRE -->
                @if(isset($room->bookings) && $room->bookings->count() > 0)
                    @foreach($room->bookings as $booking)
                        @php $grand_total += $booking->amount_paid; @endphp
                        <tr>
                            <td class="ps-3 text-dark">
                                <i class="bi bi-ticket-perforated me-2 text-danger"></i>Billet Concert : "{{ $booking->event->title ?? 'Spectacle' }}" ({{ strtoupper($booking->ticket_type) }})
                            </td>
                            <td class="text-center">1</td>
                            <td class="text-end js-fx-price" data-xof="{{ (float) $booking->amount_paid }}">
                                {{ number_format($booking->amount_paid, 0, ',', ' ') }} F
                            </td>
                            <td class="text-end pe-3 fw-bold text-dark js-fx-price" data-xof="{{ (float) $booking->amount_paid }}">
                                {{ number_format($booking->amount_paid, 0, ',', ' ') }} F
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>


        </table>
    </div>

        <!-- Bloc de calcul final et validation du paiement -->
    <div class="row align-items-start g-4">
        <!-- Zone Validation Paiement & QR Code Mobile Money (Masquée si déjà payé ou à l'impression) -->
        <div class="col-md-7 d-print-none">
            @if(!isset($isPaid) || !$isPaid)
                @php
                    $dueAmount = (int) ($remainingToPay ?? max(0, ($grand_total ?? $totalInvoice ?? 0) - ($alreadyPaid ?? 0)));
                @endphp

                <!-- 1. Encaissement Classique au Comptoir -->
                <div class="card border-danger shadow-sm rounded-4 p-3 bg-light mb-3">
                    <h6 class="fw-bold text-danger mb-2">
                        <i class="bi bi-cash-coin me-2"></i>Encaisser le règlement au comptoir
                    </h6>

                    @if($errors->any())
                        <div class="alert alert-danger py-2 small mb-2">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                                        @php
                        $curSetting = $hotelSetting ?? \App\Models\HotelSetting::current();
                    @endphp
                    <form action="{{ route('billing.room.pay', $room->id) }}" method="POST" id="roomMultiCurrencyForm">
                        @csrf
                        <input type="hidden" name="amount_paid" id="roomAmountPaidXof" value="{{ $dueAmount }}">

                        <div class="row g-2 mb-2">
                            <div class="col-sm-6">
                                <label class="form-label small fw-bold text-muted mb-1">Mode de règlement</label>
                                <select class="form-select fw-bold text-dark" name="payment_method" required>
                                    <option value="cash" selected>💵 Espèces (Cash)</option>
                                    <option value="card">💳 Carte Bancaire / Terminal POS</option>
                                    <option value="orange_money">🍊 Orange Money</option>
                                    <option value="mtn_momo">💛 MTN MoMo</option>
                                    <option value="moov_money">🔵 Moov Money</option>
                                    <option value="wave">🧡 Wave</option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-bold text-muted mb-1">Devise encaissée</label>
                                <select class="form-select fw-bold text-primary" name="currency_code" id="roomCurrencySelect" required>
                                    <option value="XOF" selected>🇨🇮 Franc CFA (XOF)</option>
                                    <option value="EUR">🇪🇺 Euro (EUR €)</option>
                                    <option value="USD">🇺🇸 Dollar US (USD $)</option>
                                    <option value="GBP">🇬🇧 Livre Sterling (GBP £)</option>
                                </select>
                            </div>
                        </div>

                        <div id="roomForeignBox" class="p-2 px-3 mb-2 rounded-3 border border-primary-subtle bg-primary-subtle bg-opacity-10 d-none">
                            <div class="row g-2 align-items-center">
                                <div class="col-sm-6">
                                    <label class="form-label small fw-bold text-primary mb-1">Montant reçu en devise *</label>
                                    <input type="number" step="0.01" min="0" name="foreign_amount" id="roomForeignAmountInput" class="form-control form-control-sm fw-bold text-primary">
                                </div>
                                <div class="col-sm-6 small">
                                    <div class="text-muted" id="roomRateLabel"></div>
                                    <div class="fw-bold text-success" id="roomEquivalentXofLabel"></div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Valider & Imprimer le Reçu
                        </button>
                    </form>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const publicRates = {
        XOF: { rate: 1, symbol: 'F CFA', decimals: 0 },
        EUR: { rate: {{ (float) ($setting->eur_rate ?? 655.957) }}, symbol: '€', decimals: 2 },
        USD: { rate: {{ (float) ($setting->usd_rate ?? 610) }}, symbol: '$', decimals: 2 },
        GBP: { rate: {{ (float) ($setting->gbp_rate ?? 770) }}, symbol: '£', decimals: 2 }
    };

    const selector = document.getElementById('publicCurrencySelector');
    if (!selector) return;

    function formatFxAmount(xofValue, currencyCode) {
        const cfg = publicRates[currencyCode] || publicRates.XOF;
        if (currencyCode === 'XOF') {
            return Math.round(xofValue).toLocaleString('fr-FR') + ' F CFA';
        }
        const converted = xofValue / cfg.rate;
        return converted.toLocaleString('fr-FR', {
            minimumFractionDigits: cfg.decimals,
            maximumFractionDigits: cfg.decimals
        }) + ' ' + cfg.symbol;
    }

    function applyPublicCurrency(code) {
        localStorage.setItem('hm_public_currency', code);
        document.querySelectorAll('.js-fx-price').forEach(el => {
            const xof = parseFloat(el.getAttribute('data-xof') || '0');
            if (!isNaN(xof)) {
                el.textContent = formatFxAmount(xof, code);
            }
        });
    }

    const savedCurrency = localStorage.getItem('hm_public_currency');
    if (savedCurrency && publicRates[savedCurrency]) {
        selector.value = savedCurrency;
        applyPublicCurrency(savedCurrency);
    }

    selector.addEventListener('change', function () {
        applyPublicCurrency(this.value);
    });
});
</script>

                    <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const dueXof       = {{ (float) $dueAmount }};
                        const roomRates    = {
                            XOF: 1,
                            EUR: {{ (float) ($curSetting->eur_rate ?? 655.957) }},
                            USD: {{ (float) ($curSetting->usd_rate ?? 610) }},
                            GBP: {{ (float) ($curSetting->gbp_rate ?? 770) }}
                        };
                        const currSelect   = document.getElementById('roomCurrencySelect');
                        const foreignBox   = document.getElementById('roomForeignBox');
                        const foreignInput = document.getElementById('roomForeignAmountInput');
                        const rateLabel    = document.getElementById('roomRateLabel');
                        const eqLabel      = document.getElementById('roomEquivalentXofLabel');
                        const hiddenXof    = document.getElementById('roomAmountPaidXof');

                        function updateRoomCurrency() {
                            const code = currSelect.value;
                            const rate = roomRates[code] || 1;
                            if (code === 'XOF') {
                                foreignBox.classList.add('d-none');
                                foreignInput.value = '';
                                hiddenXof.value    = dueXof;
                            } else {
                                foreignBox.classList.remove('d-none');
                                const suggested = (dueXof / rate).toFixed(2);
                                foreignInput.value = suggested;
                                const xofEq = Math.round(parseFloat(suggested) * rate);
                                hiddenXof.value = xofEq;
                                rateLabel.textContent = 'Taux : 1 ' + code + ' = ' + rate + ' F CFA';
                                eqLabel.textContent   = 'Équiv. : ' + xofEq.toLocaleString('fr-FR') + ' F CFA';
                            }
                        }

                        currSelect.addEventListener('change', updateRoomCurrency);
                        foreignInput.addEventListener('input', function () {
                            const code  = currSelect.value;
                            const rate  = roomRates[code] || 1;
                            const val   = parseFloat(this.value || '0');
                            const xofEq = Math.round(val * rate);
                            hiddenXof.value     = xofEq;
                            eqLabel.textContent = 'Équiv. : ' + xofEq.toLocaleString('fr-FR') + ' F CFA';
                        });
                    });
                    </script>

                </div>

                <!-- 2. Paiement Express Mobile Money par QR Code -->
                               @if($dueAmount > 0)
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="border: 2px solid #0284c7 !important;">
                        <div class="card-header text-white fw-bold py-2 px-3 d-flex justify-content-between align-items-center"
                             style="background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%);">
                            <span class="small"><i class="bi bi-qr-code-scan text-warning me-1"></i>Paiement QR Code Mobile Money</span>
                            <span class="badge bg-white text-primary rounded-pill px-2">{{ number_format($dueAmount, 0, ',', ' ') }} F</span>
                        </div>
                        <div class="card-body p-3 bg-white">
                            <div class="row align-items-center g-3">
                                <div class="col-sm-7">
                                    <div class="d-flex flex-wrap gap-1 mb-2">
                                        <button type="button" class="btn btn-sm btn-info text-white fw-bold rounded-pill px-2 py-1 qr-operator-btn active"
                                                data-operator="wave"
                                                data-label="Wave (Montant pré-rempli)"
                                                data-payload="{{ rtrim(config('hotel.wave_base_url'), '/') }}/?amount={{ $dueAmount }}">
                                            🐧 Wave
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold rounded-pill px-2 py-1 qr-operator-btn"
                                                data-operator="orange_money"
                                                data-label="Orange Money ({{ config('hotel.orange_number') }})"
                                                data-payload="tel:*144*1*1*{{ preg_replace('/\D+/', '', config('hotel.orange_number')) }}*{{ $dueAmount }}#">
                                            🍊 Orange
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold rounded-pill px-2 py-1 qr-operator-btn"
                                                data-operator="mtn_momo"
                                                data-label="MTN MoMo ({{ config('hotel.mtn_number') }})"
                                                data-payload="tel:*133*1*1*{{ preg_replace('/\D+/', '', config('hotel.mtn_number')) }}*{{ $dueAmount }}#">
                                            💛 MTN
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-2 py-1 qr-operator-btn"
                                                data-operator="moov_money"
                                                data-label="Moov Money ({{ config('hotel.moov_number') }})"
                                                data-payload="tel:*155*1*1*{{ preg_replace('/\D+/', '', config('hotel.moov_number')) }}*{{ $dueAmount }}#">
                                            🔵 Moov
                                        </button>
                                    </div>

                                    <div class="small text-muted mb-2">
                                        Opérateur : <strong class="text-dark" id="qrOperatorTitle">Wave (Montant pré-rempli)</strong><br>
                                        Faites scanner le QR code au client puis validez la réception :
                                    </div>

                                    <form action="{{ route('billing.room.pay', $room->id) }}" method="POST"
                                          onsubmit="return confirm('Confirmez-vous avoir reçu le transfert Mobile Money de {{ number_format($dueAmount, 0, ',', ' ') }} F CFA ?');">
                                        @csrf
                                        <input type="hidden" name="amount_paid" value="{{ $dueAmount }}">
                                        <input type="hidden" name="payment_method" id="qrPaymentMethodInput" value="wave">
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm w-100">
                                            <i class="bi bi-check-circle-fill me-1"></i> Confirmer réception Mobile Money
                                        </button>
                                    </form>
                                </div>

                                <div class="col-sm-5 text-center">
                                    <div class="p-2 bg-white rounded-3 border shadow-sm d-inline-block">
                                        <img id="mobileMoneyQrImg"
                                             src="{{ route('qr.generate', ['text' => rtrim(config('hotel.wave_base_url'), '/') . '/?amount=' . $dueAmount]) }}"
                                             alt="QR Code Paiement Mobile Money"
                                             width="145" height="145" class="rounded-2">
                                        <div class="fw-bold text-primary mt-1" style="font-size: 0.72rem;">Scanner pour payer</div>
                                        <div class="text-muted" style="font-size: 0.68rem;">Ch. {{ $room->number }} • {{ number_format($dueAmount, 0, ',', ' ') }} F</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Paiement Électronique Automatique (Agrégateur CinetPay / Wave / PayDunya) -->
                    @if($hotelSetting?->payment_gateway_enabled ?? false)
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-3" style="border: 2px solid #059669 !important;">
                            <div class="card-header text-white fw-bold py-2 px-3 d-flex justify-content-between align-items-center"
                                 style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
                                <span class="small">
                                    <i class="bi bi-broadcast-pin text-warning me-1"></i>
                                    Encaissement Automatique ({{ strtoupper($hotelSetting->payment_gateway_provider) }})
                                </span>
                                <span class="badge bg-warning text-dark rounded-pill px-2">Détection en direct</span>
                            </div>

                            <div class="card-body p-3 bg-white">
                                <div id="ebankingLaunchZone">
                                    <p class="small text-muted mb-2">
                                        Générez une session de paiement : l'écran confirmera automatiquement dès que le client aura validé sa carte ou son Mobile Money.
                                    </p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-success rounded-pill px-3 fw-bold shadow-sm flex-grow-1 start-ebanking-btn"
                                                data-channel="ALL">
                                            <i class="bi bi-credit-card-2-front-fill me-1"></i> Carte Bancaire ou Mobile Money
                                        </button>
                                        <button type="button" class="btn btn-outline-success rounded-pill px-3 fw-bold start-ebanking-btn"
                                                data-channel="MOBILE_MONEY">
                                            <i class="bi bi-phone-fill me-1"></i> Mobile Money seul
                                        </button>
                                    </div>
                                </div>

                                <div id="ebankingWaitingZone" class="d-none text-center py-2">
                                    <div class="row align-items-center g-3">
                                        <div class="col-sm-5">
                                            <div class="p-2 bg-white border rounded-3 shadow-sm d-inline-block">
                                                <img id="ebankingDynamicQr" src="" alt="QR Code Paiement" width="145" height="145">
                                            </div>
                                        </div>
                                        <div class="col-sm-7 text-start">
                                            <div class="badge bg-warning-subtle text-dark border border-warning px-3 py-2 rounded-pill mb-2">
                                                <span class="spinner-border spinner-border-sm text-warning me-1" role="status"></span>
                                                En attente de validation client...
                                            </div>
                                            <div class="small text-muted mb-2">
                                                Réf. : <strong id="ebankingTxnRef" class="font-monospace text-dark"></strong><br>
                                                Faites scanner ce QR Code au client ou ouvrez le guichet :
                                            </div>
                                            <div class="d-flex flex-wrap gap-2">
                                                <a id="ebankingOpenLink" href="#" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i> Ouvrir le guichet client
                                                </a>
                                                                                          <button type="button" id="cancelEbankingBtn" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                    Annuler
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="ebankingSuccessZone" class="d-none alert alert-success mb-0 rounded-3 text-center py-3">
                                    <i class="bi bi-check-circle-fill fs-2 text-success d-block mb-1"></i>
                                    <strong class="fs-6 d-block">Paiement Électronique Confirmé !</strong>
                                    <span class="small">Mise à jour du dossier et ouverture du reçu en cours...</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        // 1. Sélecteur opérateur QR Code manuel
                        const buttons     = document.querySelectorAll('.qr-operator-btn');
                        const qrImg       = document.getElementById('mobileMoneyQrImg');
                        const titleEl     = document.getElementById('qrOperatorTitle');
                        const methodInput = document.getElementById('qrPaymentMethodInput');
                        const qrBaseUrl   = @json(route('qr.generate'));

                        buttons.forEach(btn => {
                            btn.addEventListener('click', function () {
                                buttons.forEach(b => b.classList.remove('active', 'btn-info', 'text-white'));
                                this.classList.add('active', 'btn-info', 'text-white');

                                const operator = this.getAttribute('data-operator');
                                const label    = this.getAttribute('data-label');
                                const payload  = this.getAttribute('data-payload');

                                if (titleEl) titleEl.textContent = label;
                                if (methodInput) methodInput.value = operator;
                                if (qrImg) {
                                    qrImg.src = qrBaseUrl + '?text=' + encodeURIComponent(payload);
                                }
                            });
                        });

                        // 2. Détection automatique en direct E-Banking (toutes les 3 secondes)
                        let pollTimer     = null;
                        const launchZone  = document.getElementById('ebankingLaunchZone');
                        const waitingZone = document.getElementById('ebankingWaitingZone');
                        const successZone = document.getElementById('ebankingSuccessZone');

                        document.querySelectorAll('.start-ebanking-btn').forEach(btn => {
                            btn.addEventListener('click', function () {
                                const channel = this.getAttribute('data-channel');
                                this.disabled = true;

                                fetch('{{ route('ebanking.initiate') }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        amount: {{ $dueAmount }},
                                        service_type: 'room_booking',
                                        room_id: {{ $room->id }},
                                        customer_name: @json($guestName ?? 'Client Chambre ' . $room->number),
                                        customer_phone: @json($guestPhone ?? ''),
                                        channel: channel
                                    })
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (!data.success) {
                                        alert(data.message || 'Impossible de démarrer le paiement.');
                                        return;
                                    }

                                    document.getElementById('ebankingTxnRef').textContent = data.transaction_id;
                                    document.getElementById('ebankingOpenLink').href = data.payment_url;
                                    document.getElementById('ebankingDynamicQr').src =
                                        qrBaseUrl + '?text=' + encodeURIComponent(data.payment_url);

                                    launchZone.classList.add('d-none');
                                    waitingZone.classList.remove('d-none');

                                    pollTimer = setInterval(() => {
                                        fetch(`/ebanking/status/${data.transaction_id}`, {
                                            headers: { 'Accept': 'application/json' }
                                        })
                                        .then(r => r.json())
                                        .then(statusData => {
                                            if (statusData.paid) {
                                                clearInterval(pollTimer);
                                                waitingZone.classList.add('d-none');
                                                successZone.classList.remove('d-none');

                                                window.open(statusData.print_url, '_blank');
                                                setTimeout(() => window.location.reload(), 1500);
                                            }
                                        });
                                    }, 3000);
                                })
                                .catch(() => alert('Erreur réseau lors de l\'initialisation du paiement.'))
                                .finally(() => {
                                    this.disabled = false;
                                });
                            });
                        });

                        document.getElementById('cancelEbankingBtn')?.addEventListener('click', function () {
                            if (pollTimer) clearInterval(pollTimer);
                            waitingZone.classList.add('d-none');
                            launchZone.classList.remove('d-none');
                        });
                    });
                    </script>
                @endif


            @else
                <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-0">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-3 fs-4 text-success"></i>
                        <div>
                            <strong class="d-block">Facture réglée et soldée.</strong>
                            <span class="small">La chambre et le badge d'accès restent attribués au client jusqu'à la fin de son séjour (12h00).</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Bloc Solde Finaux -->
        <div class="col-md-5 ms-auto">
            <div class="p-4 rounded-4 bg-light border shadow-sm">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-semibold">Total des Prestations :</span>
                    <span class="text-dark fw-bold">{{ number_format($grand_total ?? $totalInvoice ?? 0, 0, ',', ' ') }} F</span>
                </div>

                @if(isset($alreadyPaid) && $alreadyPaid > 0)
                    <div class="d-flex justify-content-between mb-2 text-primary">
                        <span class="fw-semibold">Acompte / Règlements versés :</span>
                        <span class="fw-bold">- {{ number_format($alreadyPaid, 0, ',', ' ') }} F</span>
                    </div>
                @endif

                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-secondary fw-semibold">TVA (0% / Exonéré) :</span>
                    <span class="text-dark fw-bold">0 F</span>
                </div>

                @if(isset($isPaid) && $isPaid)
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-dark fw-black text-uppercase small">Net Réglé (Soldé) :</span>
                        <span class="fs-4 fw-black text-success">{{ number_format($alreadyPaid ?? 0, 0, ',', ' ') }} F CFA</span>
                    </div>
                @else
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-dark fw-black text-uppercase small">Reste à percevoir :</span>
                        <span class="fs-4 fw-black text-danger">{{ number_format($remainingToPay ?? max(0, ($grand_total ?? $totalInvoice ?? 0) - ($alreadyPaid ?? 0)), 0, ',', ' ') }} F CFA</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pied de page de la facture -->
    <div class="text-center mt-5 pt-4 border-top text-muted small">
        Merci pour votre séjour dans notre établissement !<br>
        <span class="fw-bold">Hotel Manager System v13.39</span>
    </div>
</div>
{{-- MODALE B2C / B2B POUR ÉMISSION DE FACTURE NORMALISÉE FNE --}}
@if(isset($lastStayBilling) && $lastStayBilling && (!isset($fneInvoice) || !$fneInvoice))
<div class="modal fade d-print-none" id="roomFneModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('billing.receipt.fne', $lastStayBilling->id) }}" method="POST" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header text-white rounded-top-4" style="background: linear-gradient(135deg, #065f46 0%, #059669 100%);">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-qr-code-scan text-warning me-2"></i>Émettre Facture Normalisée (FNE - DGI)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-light border d-flex justify-content-between align-items-center mb-3">
                    <span>Chambre <strong>{{ $room->number }}</strong></span>
                    <span class="fw-bold text-success fs-6">{{ number_format($alreadyPaid ?? $totalInvoice ?? 0, 0, ',', ' ') }} F CFA</span>
                </div>

                <div class="mb-3">
                    <label for="roomFneClientName" class="form-label fw-bold small text-uppercase">Nom du Client ou de l'Entreprise *</label>
                    <input type="text" name="client_name" id="roomFneClientName" class="form-control fw-bold" required
                           value="{{ $guestName ?? 'Client Chambre ' . $room->number }}">
                </div>

                <div class="mb-3">
                    <label for="roomFneClientNcc" class="form-label fw-bold small text-uppercase">
                        NCC Client <span class="text-muted fw-normal">(Obligatoire si Entreprise / B2B)</span>
                    </label>
                    <input type="text" name="client_ncc" id="roomFneClientNcc" class="form-control font-monospace"
                           placeholder="Laisser vide pour un particulier (B2C) • Ex: 0912345 M">
                </div>

                <div class="row g-2">
                    <div class="col-md-6">
                        <label for="roomFneClientPhone" class="form-label fw-bold small text-uppercase">Téléphone</label>
                        <input type="text" name="client_phone" id="roomFneClientPhone" class="form-control"
                               value="{{ $guestPhone ?? '' }}" placeholder="+225 07...">
                    </div>
                    <div class="col-md-6">
                        <label for="roomFneClientEmail" class="form-label fw-bold small text-uppercase">Email</label>
                        <input type="email" name="client_email" id="roomFneClientEmail" class="form-control"
                               value="{{ $guestEmail ?? '' }}" placeholder="client@email.ci">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-patch-check-fill me-1"></i> Certifier & Générer FNE
                </button>
            </div>
        </form>
    </div>
</div>
@endif


<!-- STYLE DE SÉCURITÉ POUR L'IMPRESSION PROPRE SANS LES MENUS DU SITE -->
<style>
@media print {
    body {
        background-color: #ffffff !important;
        padding-top: 0 !important;
    }
    .sidebar, header, .navbar, .btn, .d-print-none, .alert, .card {
        display: none !important;
    }
    main, .col-md-9, .col-lg-10 {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        margin-left: 0 !important;
        padding: 0 !important;
    }
    .main-card-container {
        box-shadow: none !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
    }
    .invoice-box {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
}
</style>

<!-- ENCLENCHEMENT DE L'IMPRESSION AUTOMATIQUE APRES ENCAISSEMENT REUSSI -->


@if(session('print_now'))
<script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            window.print();
        }, 500);
    });
</script>
@endif


@endsection
