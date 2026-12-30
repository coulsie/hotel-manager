<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Souscrire à Hotel Manager — Wileni & Co</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('public.subscribe.form') }}">
            <i class="bi bi-building-check text-warning me-2"></i>{{ strtoupper($editorSetting->hotel_name ?? 'WILENI HOTEL MANAGER') }}
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-semibold">Connexion Espace Client</a>
    </div>
</nav>

<div class="container py-5" style="max-width: 940px;">
    <div class="text-center mb-4">
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold mb-2">DÉPLOIEMENT IMMÉDIAT • CONFORME FNE DGI-CI</span>
        <h1 class="fw-bold text-dark">Souscrivez & Téléchargez Hotel Manager</h1>
        <p class="text-muted">Réglez en ligne par <strong>Wave</strong>, <strong>Mobile Money (Orange, MTN, Moov)</strong> ou <strong>Carte Bancaire</strong> et recevez instantanément votre licence.</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger rounded-4 border-0 shadow-sm">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm">
            <ul class="mb-0 small fw-semibold">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5 bg-white">
            <form method="POST" action="{{ route('public.subscribe.initiate') }}">
                @csrf
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-1-circle-fill me-2"></i>Informations de votre Établissement</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nom de l'Hôtel / Résidence *</label>
                        <input type="text" name="hotel_name" value="{{ old('hotel_name') }}" class="form-control" required placeholder="Ex : Hôtel Prestige Abidjan">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Ville / Pays *</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="form-control" required placeholder="Ex : Abidjan, Côte d'Ivoire">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Nom du Directeur / Gérant *</label>
                        <input type="text" name="admin_name" value="{{ old('admin_name') }}" class="form-control" required placeholder="Nom complet">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">E-mail (Identifiant & Reçu FNE) *</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="direction@hotel.ci">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Téléphone / WhatsApp *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required placeholder="+225 07 00 00 00 00">
                    </div>
                </div>                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-2-circle-fill me-2"></i>Formule & Durée d'Abonnement</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Mode de Déploiement *</label>
                        <select name="deployment_mode" id="subModeSelect" class="form-select fw-bold" required>
                            <option value="cloud" data-price="100000" {{ old('deployment_mode') === 'cloud' ? 'selected' : '' }}>☁️ Cloud SaaS Hébergé (100 000 F/mois)</option>
                            <option value="local" data-price="125000" {{ old('deployment_mode') === 'local' ? 'selected' : '' }}>🖥️ Serveur Local Wi-Fi Téléchargeable (125 000 F/mois)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Durée de Souscription *</label>
                        <select name="months_count" id="subMonthsSelect" class="form-select fw-bold" required>
                            <option value="1" data-disc="1" {{ old('months_count') == '1' ? 'selected' : '' }}>1 Mois (Tarif standard)</option>
                            <option value="3" data-disc="1" {{ old('months_count') == '3' ? 'selected' : '' }}>3 Mois (Trimestriel)</option>
                            <option value="6" data-disc="0.90" {{ old('months_count') == '6' ? 'selected' : '' }}>6 Mois (-10 % de remise)</option>
                            <option value="12" data-disc="0.85" {{ old('months_count', '12') == '12' ? 'selected' : '' }}>12 Mois (-15 % de remise)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Devise d'affichage *</label>
                        <select name="currency_code" class="form-select fw-bold" required>
                            <option value="XOF" {{ old('currency_code', 'XOF') === 'XOF' ? 'selected' : '' }}>🇨🇮 Franc CFA (XOF)</option>
                            <option value="EUR" {{ old('currency_code') === 'EUR' ? 'selected' : '' }}>🇪🇺 Euro (EUR €)</option>
                            <option value="USD" {{ old('currency_code') === 'USD' ? 'selected' : '' }}>🇺🇸 Dollar US (USD $)</option>
                        </select>
                    </div>
                </div>

                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-3-circle-fill me-2"></i>Moyen de Paiement Préféré</h5>
                <div class="row g-2 mb-4">
                    <div class="col-6 col-md-4">
                        <input type="radio" class="btn-check" name="payment_method" id="pmWave" value="wave" {{ old('payment_method', 'wave') === 'wave' ? 'checked' : '' }}>
                        <label class="btn btn-outline-primary w-100 py-3 fw-bold rounded-3" for="pmWave">🧡 Wave Mobile Money</label>
                    </div>
                    <div class="col-6 col-md-4">
                        <input type="radio" class="btn-check" name="payment_method" id="pmOrange" value="orange_money" {{ old('payment_method') === 'orange_money' ? 'checked' : '' }}>
                        <label class="btn btn-outline-warning text-dark w-100 py-3 fw-bold rounded-3" for="pmOrange">🍊 Orange Money</label>
                    </div>
                    <div class="col-6 col-md-4">
                        <input type="radio" class="btn-check" name="payment_method" id="pmMtn" value="mtn_momo" {{ old('payment_method') === 'mtn_momo' ? 'checked' : '' }}>
                        <label class="btn btn-outline-warning text-dark w-100 py-3 fw-bold rounded-3" for="pmMtn">💛 MTN MoMo</label>
                    </div>
                    <div class="col-6 col-md-6">
                        <input type="radio" class="btn-check" name="payment_method" id="pmMoov" value="moov_money" {{ old('payment_method') === 'moov_money' ? 'checked' : '' }}>
                        <label class="btn btn-outline-info text-dark w-100 py-3 fw-bold rounded-3" for="pmMoov">🔵 Moov Money</label>
                    </div>
                    <div class="col-12 col-md-6">
                        <input type="radio" class="btn-check" name="payment_method" id="pmCard" value="card" {{ old('payment_method') === 'card' ? 'checked' : '' }}>
                        <label class="btn btn-outline-dark w-100 py-3 fw-bold rounded-3" for="pmCard">💳 Carte Bancaire (Visa / Mastercard)</label>
                    </div>
                </div>

                <div class="p-3 rounded-4 bg-success-subtle border border-success-subtle d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-dark">Total TTC à régler :</span>
                    <span id="subLiveTotal" class="fs-4 fw-bold text-success">1 020 000 F CFA</span>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow">
                    <i class="bi bi-shield-lock-fill me-2"></i>Continuer vers le Paiement Sécurisé
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modeSel   = document.getElementById('subModeSelect');
    const monthsSel = document.getElementById('subMonthsSelect');
    const totalEl   = document.getElementById('subLiveTotal');

    function updateEstimate() {
        const base   = parseFloat(modeSel.options[modeSel.selectedIndex].dataset.price || '100000');
        const months = parseInt(monthsSel.value || '1', 10);
        const disc   = parseFloat(monthsSel.options[monthsSel.selectedIndex].dataset.disc || '1');
        const total  = Math.round(base * months * disc);
        totalEl.textContent = total.toLocaleString('fr-FR') + ' F CFA';
    }
    modeSel.addEventListener('change', updateEstimate);
    monthsSel.addEventListener('change', updateEstimate);
    updateEstimate();
});
</script>
</body>
</html>