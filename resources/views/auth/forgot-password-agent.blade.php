<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation Mot de Passe - {{ $hotelSetting?->hotel_name ?? 'Hotel Manager' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
    </style>
</head>
<body class="p-3">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 460px; width: 100%;">
        <div class="card-header text-white text-center py-4 border-0" style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);">
            <div class="mb-2">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">
                    <i class="bi bi-key-fill me-1"></i> SÉCURITÉ COMPTE AGENT
                </span>
            </div>
            <h4 class="fw-bold mb-1">Mot de passe oublié ?</h4>
            <p class="small opacity-75 mb-0">Vérifiez votre identité avec votre Matricule et votre Email</p>
        </div>

        <div class="card-body p-4 bg-white">
            @if($errors->any())
                <div class="alert alert-danger border-0 rounded-3 small mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.forgot.update') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="matricule" class="form-label small fw-bold text-uppercase text-secondary">Numéro Matricule *</label>
                    <input type="text"
                        id="matricule"
                        name="matricule"
                        value="{{ old('matricule') }}"
                        maxlength="50"
                        autocomplete="off"
                        class="form-control form-control-lg font-monospace fw-bold text-uppercase"
                        placeholder="Ex: MAT-001"
                        required
                        autofocus>
                </div>


                <div class="mb-4">
                    <label for="email" class="form-label small fw-bold text-uppercase text-secondary">Adresse Email Professionnelle *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control" placeholder="agent@hotel.ci" required>
                </div>

                <button type="submit" class="btn btn-warning w-100 rounded-pill py-2 fw-bold shadow-sm mb-3 text-dark">
                    <i class="bi bi-send-fill me-1"></i> Demander la réinitialisation à l'Admin
                </button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="small text-decoration-none fw-semibold text-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Retour à la page de connexion
                    </a>
                </div>
            </form>

        </div>
    </div>
</body>
</html>
