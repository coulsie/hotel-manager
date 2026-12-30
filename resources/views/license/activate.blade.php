@extends('layouts.app')

@section('title', 'Activation & Licence Logicielle - Hotel Manager')

@section('content')
<div class="container py-4" style="max-width: 720px;">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header text-white p-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
            <h4 class="fw-bold mb-1"><i class="bi bi-key-fill text-warning me-2"></i>Activation & Licence Logicielle</h4>
            <p class="small text-white-50 mb-0">Liaison matérielle sécurisée et synchronisation de votre abonnement Hotel Manager</p>
        </div>

        <div class="card-body p-4 bg-white">
            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 fw-semibold">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-3 fw-semibold">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                </div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="small text-muted text-uppercase fw-bold">Établissement</div>
                        <div class="fw-bold fs-6 text-dark">{{ $hotel?->name ?? 'Non défini' }}</div>
                        <div class="small mt-1">
                            Statut :
                            @if($hotel?->status === 'active')
                                <span class="badge bg-success">ACTIF</span>
                            @else
                                <span class="badge bg-danger">SUSPENDU / EXPIRÉ</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light border h-100">
                        <div class="small text-muted text-uppercase fw-bold">Validité Abonnement</div>
                        <div class="fw-bold fs-6 text-primary">
                            {{ $hotel?->plan_type === 'lifetime' ? 'Licence Perpétuelle' : ($hotel?->expires_at?->format('d/m/Y') ?? 'Non activée') }}
                        </div>
                        <div class="small text-muted mt-1 text-truncate" title="{{ $currentFingerprint }}">
                            ID Machine : <code>{{ substr($currentFingerprint, 0, 18) }}...</code>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('license.activate.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase">Clé de Licence Officielle *</label>
                    <input type="text" name="license_key" class="form-control form-control-lg fw-bold text-uppercase font-monospace"
                           value="{{ old('license_key', $hotel?->license_key) }}"
                           placeholder="Ex : HM-2026-XXXX-XXXX" required>
                    <div class="form-text small">
                        Saisissez la clé reçue par e-mail après votre souscription, puis cliquez sur le bouton ci-dessous pour activer ou actualiser la date d'expiration.
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">Retour</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-arrow-repeat me-1"></i> Activer / Synchroniser la Licence
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection