<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    
    <title>Souscrire à Hotel Manager — Cloud SaaS & Serveur Local</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('public.subscribe.form') }}">
            <i class="bi bi-building-check text-warning me-2"></i>{{ strtoupper($editorSetting->hotel_name ?? 'HOTEL MANAGER SAAS') }}
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-semibold">Connexion Espace Client</a>
    </div>
</nav>

<div class="container py-5" style="max-width: 920px;">
    <div class="text-center mb-4">
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold mb-2">DÉPLOIEMENT IMMÉDIAT • CONFORME FNE DGI-CI</span>
        <h1 class="fw-bold text-dark">Souscrivez & Téléchargez Hotel Manager</h1>
        <p class="text-muted">Choisissez votre mode de déploiement, réglez en ligne par Mobile Money ou Carte Bancaire, et recevez instantanément votre clé de licence.</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger rounded-4 border-0 shadow-sm">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5 bg-white">
            <form method="POST" action="{{ route('public.subscribe.initiate') }}">
                @csrf
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-1-circle-fill me-2"></i>Informations de votre Établissement</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nom de l'Hôtel / Résidence *</label>
                        <input type="text" name="hotel_name" class="form-control" required placeholder="Ex : Hôtel Prestige Abidjan">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Ville / Pays *</label>
                        <input type="text" name="city" class="form-control" required placeholder="Ex : Abidjan, Côte d'Ivoire">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Nom du Directeur / Gérant *</label>
                        <input type="text" name="admin_name" class="form-control" required placeholder="Nom complet">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">E-mail (Identifiant & Reçu FNE) *</label>
                        <input type="email" name="email" class="form-control" required placeholder="direction@hotel.ci">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Téléphone / WhatsApp *</label>
                        <input type="text" name="phone" class="form-control" required placeholder="+225 07 00 00 00 00">
                    </div>
                </div>

                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-2-circle-fill me-2"></i>Formule & Durée d'Abonnement</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Mode de Déploiement *</label>
                        <select name="deployment_mode" class="form-select fw-bold" required>
                            <option value="cloud">☁️ Cloud SaaS Hébergé (100 000 F/mois)</option>
                            <option value="local">🖥️ Serveur Local Wi-Fi Téléchargeable (125 000 F/mois)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Durée de Souscription *</label>
                        <select name="months_count" class="form-select fw-bold" required>
                            <option value="1">1 Mois (Tarif standard)</option>
                            <option value="3">3 Mois (Trimestriel)</option>
                            <option value="6">6 Mois (-10 % de remise)</option>
                            <option value="12" selected>12 Mois (-15 % de remise)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Devise de Règlement *</label>
                        <select name="currency_code" class="form-select fw-bold" required>
                            <option value="XOF" selected>🇨🇮 Franc CFA (XOF)</option>
                            <option value="EUR">🇪🇺 Euro (EUR €)</option>
                            <option value="USD">🇺🇸 Dollar US (USD $)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-bold shadow">
                    <i class="bi bi-shield-lock-fill me-2"></i>Continuer vers le Paiement Sécurisé
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>