<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guichet de Paiement — Wileni Hotel Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex align-items-center min-vh-100 py-4">
<div class="container" style="max-width: 580px;">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-dark text-white p-4 text-center">
            <span class="badge bg-warning text-dark mb-2">GUICHET DE RÈGLEMENT SÉCURISÉ</span>
            <h4 class="fw-bold mb-0">{{ $hotel->name }}</h4>
            <small class="text-white-50">Réf. Commande : {{ $checkout['tx_ref'] }}</small>
        </div>

        <div class="card-body p-4 bg-white">
            <div class="p-3 bg-light rounded-3 border text-center mb-4">
                <div class="small text-muted text-uppercase fw-bold">Montant TTC à régler ({{ $checkout['months_count'] }} mois)</div>
                <div class="display-6 fw-bold text-success">{{ number_format($checkout['amount_xof'], 0, ',', ' ') }} F CFA</div>
                @if($checkout['currency_code'] !== 'XOF')
                    <div class="small text-primary fw-bold">Soit {{ number_format($checkout['foreign_amount'], 2, ',', ' ') }} {{ $checkout['currency_code'] }}</div>
                @endif
            </div>

            <form method="POST" action="{{ route('public.subscribe.complete') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Moyen de paiement sélectionné *</label>
                    @php $pm = $checkout['payment_method'] ?? 'wave'; @endphp
                    <select name="payment_method" id="sbPaymentMethod" class="form-select fw-bold" required>
                        <option value="wave" {{ $pm === 'wave' ? 'selected' : '' }}>🧡 Wave Mobile Money (QR Code & App)</option>
                        <option value="orange_money" {{ $pm === 'orange_money' ? 'selected' : '' }}>🍊 Orange Money</option>
                        <option value="mtn_momo" {{ $pm === 'mtn_momo' ? 'selected' : '' }}>💛 MTN MoMo</option>
                        <option value="moov_money" {{ $pm === 'moov_money' ? 'selected' : '' }}>🔵 Moov Money</option>
                        <option value="card" {{ $pm === 'card' ? 'selected' : '' }}>💳 Carte Bancaire (Visa / Mastercard 3D-Secure)</option>
                    </select>
                </div>

                <!-- BLOC 1 : QR CODE WAVE -->
                <div id="boxWaveQr" class="p-3 rounded-4 border border-info bg-info-subtle bg-opacity-10 text-center mb-3">
                    <div class="fw-bold text-primary small text-uppercase mb-2">
                        <i class="bi bi-qr-code-scan me-1"></i> Scannez avec votre application Wave
                    </div>
                    @php
                        $waveLink = rtrim((string) config('hotel.wave_base_url', 'https://wave.com'), '/') . '?amount=' . $checkout['amount_xof'];
                        $qrApi    = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($waveLink);
                    @endphp
                    <img src="{{ $qrApi }}" alt="QR Code Wave" class="rounded-3 border bg-white p-2 shadow-sm mb-2" style="width: 170px; height: 170px;">
                    <div class="small text-muted">
                        Ou ouvrez directement <a href="{{ $waveLink }}" target="_blank" class="fw-bold">Wave Paiement</a> puis saisissez l'ID de transaction ci-dessous.
                    </div>
                </div>

                <!-- BLOC 2 : MOBILE MONEY (ORANGE / MTN / MOOV) -->
                <div id="boxMobileMoney" class="p-3 rounded-4 border border-warning bg-warning-subtle bg-opacity-10 mb-3 d-none">
                    <div class="fw-bold text-dark small text-uppercase mb-1">
                        <i class="bi bi-phone-vibrate-fill text-warning me-1"></i> Instructions Transfert Mobile Money
                    </div>
                    <ul class="small mb-0 ps-3">
                        <li><strong>Orange Money :</strong> {{ config('hotel.orange_number', '07 07 58 43 96') }}</li>
                        <li><strong>MTN MoMo :</strong> {{ config('hotel.mtn_number', '05 84 36 58 58') }}</li>
                        <li><strong>Moov Money :</strong> {{ config('hotel.moov_number', '01 05 69 69 69') }}</li>
                    </ul>
                </div>

                <!-- BLOC 3 : CARTE BANCAIRE VISA / MASTERCARD -->
                <div id="boxBankCard" class="p-3 rounded-4 border bg-light mb-3 d-none">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small text-uppercase text-dark"><i class="bi bi-credit-card-2-front-fill text-primary me-1"></i> Terminal Bancaire 3D-Secure</span>
                        <span class="badge bg-dark">VISA • MASTERCARD</span>
                    </div>
                    <p class="small text-muted mb-2">
                        En mode Production (CinetPay Live), vous êtes automatiquement redirigé vers le serveur bancaire chiffré SSL/PCI-DSS pour saisir votre carte en toute sécurité.
                    </p>
                    <div class="row g-2">
                        <div class="col-12">
                            <input type="text" class="form-control form-control-sm font-monospace" placeholder="Simulation Carte Test : 4532 •••• •••• 8890" disabled>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Référence de Transaction / Reçu SMS *</label>
                    <input type="text" name="transaction_reference" class="form-control font-monospace fw-bold"
                           value="{{ $checkout['tx_ref'] }}" required placeholder="Ex : T261230.1415.A8921">
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-check-circle-fill me-1"></i> Confirmer le Paiement & Activer ma Licence
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sel    = document.getElementById('sbPaymentMethod');
    const bWave  = document.getElementById('boxWaveQr');
    const bMomo  = document.getElementById('boxMobileMoney');
    const bCard  = document.getElementById('boxBankCard');

    function updateChannelBox() {
        const v = sel.value;
        bWave.classList.toggle('d-none', v !== 'wave');
        bCard.classList.toggle('d-none', v !== 'card');
        bMomo.classList.toggle('d-none', !['orange_money', 'mtn_momo', 'moov_money'].includes(v));
    }
    sel.addEventListener('change', updateChannelBox);
    updateChannelBox();
});
</script>
</body>
</html>