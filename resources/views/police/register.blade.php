@extends('layouts.app')

@section('title', 'Registre de Police Réglementaire - ' . ($setting->hotel_name ?? 'Hotel Manager'))

@section('content')
<style>
    @media print {
        @page { size: A4 landscape; margin: 10mm; }
        .no-print, #sidebarMenu, .navbar { display: none !important; }
        main { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #94a3b8 !important; }
        table { font-size: 10.5px !important; }
    }
</style>

<div class="container-fluid py-3">
    <!-- En-tête Écran -->
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2 no-print">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-shield-shaded text-dark me-2"></i>Registre de Police <span class="text-primary">(Livre des Voyageurs)</span>
            </h2>
            <p class="text-muted small mb-0">
                Conformité réglementaire Sûreté Nationale / DST Côte d'Ivoire — Traçabilité chronologique des entrées et sorties.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reservations.index') }}" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
                <i class="bi bi-calendar-check me-1"></i> Réservations
            </a>
            <button type="button" onclick="window.print()" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-printer-fill me-1"></i> Imprimer le Registre (A4 Paysage)
            </button>
        </div>
    </div>

    <!-- Cartes Synthèse -->
    <div class="row g-3 mb-4 no-print">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #0f172a 0%, #334155 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Voyageurs sur la Période</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['total_entries'] }} <small class="fs-6 fw-normal">fiche(s)</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Actuellement en Chambre</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['in_house'] }} <small class="fs-6 fw-normal">présent(s)</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Nationaux (Côte d'Ivoire)</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['ivorian'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Voyageurs Étrangers</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['foreign'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres de contrôle Police -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
        <div class="card-body p-3">
            <form action="{{ route('police.register') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Du *</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold mb-1">Au *</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Situation Séjour</label>
                    <select name="status" class="form-select form-select-sm fw-semibold">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Tous les séjours de la période</option>
                        <option value="in_house" {{ $status === 'in_house' ? 'selected' : '' }}>Clients actuellement en chambre (Check-in)</option>
                        <option value="arrivals" {{ $status === 'arrivals' ? 'selected' : '' }}>Arrivées du jour / période</option>
                        <option value="departures" {{ $status === 'departures' ? 'selected' : '' }}>Départs du jour / période</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Recherche (Nom, CNI/Passeport, Ch.)</label>
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Nom, n° pièce, nationalité...">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill fw-bold">
                        <i class="bi bi-search me-1"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Registre Réglementaire A4 -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-0 text-uppercase">
                    REGISTRE OFFICIEL DES VOYAGEURS — {{ $setting->hotel_name }}
                </h6>
                <small class="text-white-50">
                    {{ $setting->address ?? 'Abidjan, Côte d\'Ivoire' }} • Tél : {{ $setting->phone }} • Période du {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                </small>
            </div>
            <span class="badge bg-warning text-dark rounded-pill px-3 fw-bold">
                {{ $entries->count() }} enregistrement(s)
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 small">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem;">
                        <tr>
                            <th class="ps-3">N° Ordre</th>
                            <th>Date Arrivée</th>
                            <th>Ch.</th>
                            <th>Nom & Prénoms du Voyageur</th>
                            <th>Nationalité</th>
                            <th>Nature & N° Pièce</th>
                            <th>Téléphone / Adresse</th>
                            <th>Provenance → Destination</th>
                            <th>Date Départ</th>
                            <th class="text-center pe-3 no-print">Fiche</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $res)
                            <tr>
                                <td class="ps-3 font-monospace fw-bold text-primary">
                                    #{{ str_pad((string) $res->id, 5, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="text-nowrap fw-semibold">
                                    {{ $res->check_in_date->format('d/m/Y') }}
                                </td>
                                <td class="fw-bold text-center">
                                    {{ $res->room->number ?? '—' }}
                                </td>
                                <td class="fw-bold text-dark text-uppercase">
                                    {{ $res->customer->full_name ?? 'Client N/A' }}
                                </td>
                                <td>
                                    {{ $res->customer->nationality ?? 'Ivoirienne' }}
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border me-1">{{ $res->customer->id_type ?? 'CNI' }}</span>
                                    <span class="font-monospace fw-bold">{{ $res->customer->id_card_number ?: 'Non renseigné' }}</span>
                                </td>
                                <td>
                                    <div>{{ $res->customer->phone ?? '—' }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $res->customer->address ?? '' }}</div>
                                </td>
                                <td>
                                    <span class="text-muted">De :</span> <strong>{{ $res->provenance ?: '—' }}</strong><br>
                                    <span class="text-muted">À :</span> <strong>{{ $res->destination ?: '—' }}</strong>
                                </td>
                                <td class="text-nowrap">
                                    {{ $res->check_out_date->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    @if($res->status === 'checked_in')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">En séjour</span>
                                    @elseif($res->status === 'checked_out')
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2">Sorti</span>
                                    @else
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2">Confirmé</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3 text-nowrap no-print">
                                    <a href="{{ url('/reservations/' . $res->id . '/police-form') }}" target="_blank"
                                       class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-bold"
                                       title="Imprimer la Fiche de Police individuelle">
                                        <i class="bi bi-printer-fill me-1"></i> Fiche
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="bi bi-shield-x fs-2 d-block mb-2 text-secondary"></i>
                                    Aucun voyageur enregistré sur cette période.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Signatures de clôture du registre (visible à l'impression) -->
    <div class="row mt-4 pt-3 small text-center d-none d-print-flex">
        <div class="col-6">
            <div class="fw-bold mb-5">Visa de la Direction de l'Établissement</div>
            <div class="text-muted border-top pt-2 mx-4">(Cachet & Signature)</div>
        </div>
        <div class="col-6">
            <div class="fw-bold mb-5">Visa des Services de Police / DST</div>
            <div class="text-muted border-top pt-2 mx-4">(Contrôle réglementaire)</div>
        </div>
    </div>
</div>
@endsection

