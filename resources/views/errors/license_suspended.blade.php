<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Licence / Abonnement Suspendu - Hotel Manager</title>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #0f172a; color: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
        .box { max-width: 520px; background: #1e293b; border: 1px solid #334155; border-radius: 18px; padding: 32px; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        .badge { display: inline-block; background: #ef4444; color: #fff; font-weight: 700; padding: 6px 14px; border-radius: 999px; font-size: 0.8rem; margin-bottom: 14px; }
        .code { background: #0f172a; border: 1px dashed #64748b; padding: 10px; border-radius: 10px; font-family: monospace; color: #38bdf8; margin: 16px 0; font-size: 0.9rem; }
        button { background: #3b82f6; color: #fff; border: none; padding: 10px 22px; border-radius: 999px; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <div class="badge">ACCÈS SUSPENDU / LICENCE INVALIDE</div>
        <h2>{{ $hotel?->name ?? 'Établissement non enregistré' }}</h2>
        <p style="color:#cbd5e1; font-size:0.95rem; line-height:1.5;">
            L'accès à votre plateforme de gestion hôtelière est temporairement suspendu (abonnement mensuel arrivé à échéance ou clé de licence locale non valide sur ce serveur).
        </p>
        <div class="code">Empreinte Serveur : {{ $fingerprint }}</div>
        <p style="color:#94a3b8; font-size:0.82rem;">Contactez votre éditeur logiciel pour renouveler votre abonnement ou activer votre clé de licence.</p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>
    </div>
</body>
</html>
