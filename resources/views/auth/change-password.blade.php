@extends('layouts.app')

@section('title', 'Sécurité - Modifier mon mot de passe')

@section('content')
<div class="container py-4" style="max-width: 520px;">
    @if(session('warning'))
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 p-3">
            <div class="d-flex align-items-center">
                <i class="bi bi-shield-exclamation fs-3 text-warning me-3"></i>
                <div>
                    <strong class="d-block">Action requise : Première connexion</strong>
                    <span class="small">{{ session('warning') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header text-white py-3 px-4 border-0" style="background: linear-gradient(135deg, #1e3a8a 0%, #4f46e5 100%);">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-shield-lock-fill text-warning me-2"></i>Définir mon Mot de Passe Personnel
            </h5>
        </div>

        <div class="card-body p-4 bg-white">
            <div class="mb-3 p-3 rounded-3 bg-light border small text-muted">
                Compte connecté : <strong class="text-dark">{{ auth()->user()->name }}</strong>
                @if(auth()->user()->matricule)
                    • Matricule : <span class="badge bg-dark text-warning font-monospace">{{ auth()->user()->matricule }}</span>
                @endif
            </div>

            <form action="{{ route('password.change.update') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="current_password" class="form-label small fw-bold text-uppercase text-dark">
                        Mot de passe actuel (ou provisoire) *
                    </label>
                    <input type="password" id="current_password" name="current_password"
                           class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-bold text-uppercase text-dark">
                        Nouveau mot de passe personnel *
                    </label>
                    <input type="password" id="password" name="password"
                           class="form-control" placeholder="Minimum 6 caractères" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small fw-bold text-uppercase text-dark">
                        Confirmer le nouveau mot de passe *
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" placeholder="Répétez le nouveau mot de passe" required>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    @if(!auth()->user()->must_change_password)
                        <a href="{{ route('dashboard') }}" class="btn btn-light rounded-pill px-4 fw-semibold">Annuler</a>
                    @else
                        <span></span>
                    @endif

                    <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Valider mon mot de passe
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
