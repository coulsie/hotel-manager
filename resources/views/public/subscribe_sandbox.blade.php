<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    
    <title>Paiement Abonnement — Hotel Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
<div class="container" style="max-width: 540px;">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-dark text-white p-4 text-center">
            <span class="badge bg-warning text-dark mb-2">GUICHET DE PAIEMENT SÉCURISÉ</span>
            <h4 class="fw-bold mb-0">{{ $hotel->name }}</h4>
            <small class="text-white-50">Réf. Transaction : {{ $checkout['tx_ref'] }}</small>
        </div>
        <div class="card-body p-4 bg-white">
            <div class="p-3 bg-light rounded-3 border text-center mb-4">
                <div class="small text-muted text-uppercase fw-bold">Montant à régler ({{ $checkout['months_count'] }} mois)</div>
                <div class="display-6 fw-bold text-success">{{ number_format($checkout['amount_xof'], 0, ',', ' ') }} F CFA</div>
                @if($checkout['currency_code'] !== 'XOF')
                    <div class="small text-primary fw-bold">Soit {{ number_format($checkout['foreign_amount'], 2, ',', ' ') }} {{ $checkout['currency_code'] }}</div>
                @endif
            </div>

            <form method="POST" action="{{ route('public.subscribe.complete') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Choisissez votre moyen de paiement *</label>
                    <select name="payment_method" class="form-select fw-bold" required>
                        <option value="wave">🧡 Wave Mobile Money</option>
                        <option value="orange_money">🍊 Orange Money</option>
                        <option value="mtn_momo">💛 MTN MoMo</option>
                        <option value="moov_money">🔵 Moov Money</option>
                        <option value="card">💳 Carte Bancaire Internationale (Visa / Mastercard)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-check-circle-fill me-1"></i> Confirmer le Paiement & Générer ma Licence
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>