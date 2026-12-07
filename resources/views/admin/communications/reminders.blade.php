@extends('layouts.app')

@section('title', 'Rappels Arrivées J-1 & WhatsApp - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0"><i class="bi bi-whatsapp text-success me-2"></i>Rappels Arrivées J-1 & Communication Client</h1>
        <p class="text-muted small mb-0 mt-1">Relance des arrivées prévues aujourd'hui et demain via WhatsApp et Email</p>
    </div>
    <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3 py-2 fw-bold">
        {{ $upcomingArrivals->count() }} arrivée(s) sous 7 jours
    </span>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark small text-uppercase">
                <tr>
                    <th class="ps-4 py-3">Arrivée</th>
                    <th class="py-3">Réf. & Client</th>
                    <th class="py-3">Chambre & Séjour</th>
                    <th class="text-end py-3">Total / Acompte</th>
                    <th class="text-end py-3">Reste à Payer</th>
                    <th class="text-center py-3">Statut Rappel</th>
                    <th class="text-end pe-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingArrivals as $res)
                    <tr class="{{ $res->is_tomorrow ? 'table-warning' : ($res->is_today ? 'table-info' : '') }}">
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($res->check_in_date)->format('d/m/Y') }}</div>
                            @if($res->is_tomorrow)
                                <span class="badge bg-warning text-dark rounded-pill">DEMAIN (J-1)</span>
                            @elseif($res->is_today)
                                <span class="badge bg-primary rounded-pill">AUJOURD'HUI</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-primary">RES-{{ str_pad($res->id, 5, '0', STR_PAD_LEFT) }}</div>
                            <div class="fw-bold text-dark">{{ $res->customer->full_name ?? 'Client' }}</div>
                            <div class="small text-muted">{{ $res->customer->phone ?? '' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-dark">Ch. {{ $res->room->number ?? '' }}</span>
                            <span class="small text-muted ms-1">({{ $res->nights }} nuit{{ $res->nights > 1 ? 's' : '' }})</span>
                        </td>
                        <td class="text-end small">
                            <div class="fw-bold text-dark">{{ number_format($res->total_amount, 0, ',', ' ') }} F</div>
                            <div class="text-success">Reçu : {{ number_format($res->deposit_paid, 0, ',', ' ') }} F</div>
                        </td>
                        <td class="text-end fw-bold text-danger">
                            {{ number_format(max(0, $res->total_amount - $res->deposit_paid), 0, ',', ' ') }} F
                        </td>
                        <td class="text-center">
                            @if($res->reminder_sent_at)
                                <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3">
                                    Envoyé le {{ \Carbon\Carbon::parse($res->reminder_sent_at)->format('d/m H:i') }}
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">En attente</span>
                            @endif
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ $res->whatsapp_url }}" target="_blank" class="btn btn-sm btn-success rounded-pill fw-bold px-3 me-1">
                                <i class="bi bi-whatsapp me-1"></i> WhatsApp
                            </a>
                            <form action="{{ route('admin.reminders.sent', $res->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3">
                                    <i class="bi bi-envelope-check me-1"></i> Valider Rappel
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-muted">Aucune arrivée confirmée prévue dans les 7 prochains jours.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection