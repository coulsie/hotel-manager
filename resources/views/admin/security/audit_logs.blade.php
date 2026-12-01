@extends('layouts.app')

@section('title', "Journal d'Audit - Hotel Manager")

@section('content')
<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0"><i class="bi bi-activity text-danger me-2"></i>Journal d'Audit & Traçabilité</h1>
        <p class="text-muted small mb-0 mt-1">Historique des opérations sensibles, encaissements et tentatives d'accès bloquées</p>
    </div>
    <a href="{{ route('admin.security.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold"><i class="bi bi-shield-lock me-1"></i> Rôles & Permissions</a>
</div>

<form method="GET" class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
    <div class="row g-2 align-items-center">
        <div class="col-md-4">
            <select name="module" class="form-select rounded-pill">
                <option value="">Tous les modules</option>
                @foreach($modules as $mod)
                    <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control rounded-pill" placeholder="Rechercher utilisateur, reçu, action...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary rounded-pill fw-bold w-100">Filtrer</button>
            <a href="{{ route('admin.audit.logs') }}" class="btn btn-light rounded-pill border">Reset</a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-dark text-uppercase">
                <tr>
                    <th class="ps-4 py-3">Date & Heure</th>
                    <th class="py-3">Utilisateur (Rôle)</th>
                    <th class="py-3">Module</th>
                    <th class="py-3">Action</th>
                    <th class="py-3">Cible</th>
                    <th class="py-3">Détails</th>
                    <th class="pe-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr class="{{ str_contains($log->action, 'SUPPRESSION') || str_contains($log->action, 'REFUSEE') ? 'table-danger' : '' }}">
                        <td class="ps-4 text-nowrap fw-semibold">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td><div class="fw-bold text-dark">{{ $log->user_name }}</div><span class="badge bg-secondary-subtle text-dark border rounded-pill">{{ $log->user_role }}</span></td>
                        <td><span class="badge bg-primary-subtle text-primary rounded-pill">{{ $log->module }}</span></td>
                        <td class="fw-bold">{{ $log->action }}</td>
                        <td class="fw-semibold text-dark">{{ $log->target_label }}</td>
                        <td class="text-muted">{{ $log->details }}</td>
                        <td class="pe-4 text-muted font-monospace">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">Aucune trace enregistrée pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="p-3 bg-light border-top">{{ $logs->links() }}</div>
    @endif
</div>
@endsection