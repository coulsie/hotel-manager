<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guichet Paiement Électronique — {{ $hotelSetting?->hotel_name ?? 'Hotel Manager' }}</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 420px; width: 100%;">
        <div class="card-header text-white text-center py-3 rounded-top-4" style="background: linear-gradient(135deg, #0369a1, #1e3a8a);">
            <h5 class="fw-bold mb-0">{{ $hotelSetting?->hotel_name ?? 'Hotel Manager' }}</h5>
            <small class="opacity-75">Guichet Mobile Money & Carte Bancaire (Sandbox)</small>
        </div>
        <div class="card-body p-4 text-center">
            @if(!empty($confirmed) || $billing->status === 'completed')
                <div class="display-1 text-success mb-2">✅</div>
                <h4 class="fw-bold text-success">Paiement Validé !</h4>
                <p class="text-muted small">
                    La transaction <strong>{{ $billing->receipt_number }}</strong> de
                    <strong>{{ number_format($billing->amount_paid, 0, ',', ' ') }} FCFA</strong> a été confirmée.
                    L'écran de la réception vient d'être mis à jour automatiquement.
                </p>
            @else
                <div class="text-muted small text-uppercase fw-bold">Montant à régler</div>
                <div class="display-6 fw-bold text-dark my-2">{{ number_format($billing->amount_paid, 0, ',', ' ') }} F CFA</div>
                <div class="badge bg-light text-dark border mb-4 font-monospace">{{ $billing->receipt_number }}</div>

                <form action="{{ route('ebanking.demo.confirm', $billing->receipt_number) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow">
                        Simuler la validation client (Wave / OM / Visa)
                    </button>
                </form>
            @endif
        </div>
    </div>
</body>
</html>
