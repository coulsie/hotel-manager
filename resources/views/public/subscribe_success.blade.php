<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    
    <title>Licence Activée — Téléchargement Hotel Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light py-5">
<div class="container" style="max-width: 680px;">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-success text-white p-4 text-center">
            <i class="bi bi-patch-check-fill display-4"></i>
            <h3 class="fw-bold mt-2 mb-1">Souscription Validée & Licence Générée !</h3>
            <p class="small mb-0 opacity-75">Reçu N° {{ $payment->receipt_number }} • Valide jusqu'au {{ $hotel->expires_at?->format('d/m/Y') }}</p>
        </div>

        <div class="card-body p-4 p-md-5 bg-white">
            <div class="p-4 rounded-4 border border-primary-subtle bg-primary-subtle bg-opacity-10 text-center mb-4">
                <div class="small text-uppercase fw-bold text-primary mb-1">Votre Clé de Licence Officielle (À conserver)</div>
                <div class="fs-3 fw-bold font-monospace text-dark user-select-all">{{ $hotel->license_key }}</div>
                <div class="small text-muted mt-2">
                    Identifiant Directeur : <strong>{{ $hotel->email }}</strong> • Mot de passe provisoire : <code>{{ $tempPassword }}</code>
                </div>
            </div>

            @if($hotel->deployment_mode === 'local')
                <div class="p-4 rounded-4 border bg-light text-center mb-4">
                    <h5 class="fw-bold text-dark mb-2"><i class="bi bi-cloud-arrow-down-fill text-primary me-2"></i>Télécharger le Package Serveur Local</h5>
                    <p class="small text-muted mb-3">
                        Ce lien sécurisé est personnel et valable 7 jours. Décompressez l'archive sur le PC de la réception et lancez <code>INSTALLER_SERVEUR_HOTEL.ps1</code>.
                    </p>
                    <a href="{{ $downloadUrl }}" class="btn btn-primary btn-lg rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-file-earmark-zip-fill me-2"></i>Télécharger HotelManager-Setup.zip
                    </a>
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between gap-2 pt-2">
                <a href="{{ route('superadmin.payments.receipt', $payment->id) }}" target="_blank" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">
                    <i class="bi bi-printer me-1"></i> Imprimer mon Reçu / FNE
                </a>
                <a href="{{ route('login') }}" class="btn btn-success rounded-pill px-4 fw-bold">
                    Accéder à mon Espace <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>