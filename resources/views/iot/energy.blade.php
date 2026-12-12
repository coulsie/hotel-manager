@extends('layouts.app')

@section('title', 'Gestion Énergétique IoT & Climatisation - ' . ($hotelSetting?->hotel_name ?? 'Hotel Manager'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between flex-wrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Gestion Énergétique IoT <span class="text-primary">(Climatisation & Éclairage)</span>
            </h2>
            <p class="text-muted small mb-0">
                Pilotage intelligent des chambres, coupure automatique au check-out et estimation d'économie CIE.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><strong>{{ session('success') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Cartes KPI Énergie -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Clim Active (ON)</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['active_on'] }} <small class="fs-6 fw-normal">chambre(s)</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Mode Éco (26°C)</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['eco_mode'] }} <small class="fs-6 fw-normal">chambre(s)</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #475569 0%, #64748b 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Coupure Totale (OFF)</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ $stats['powered_off'] }} <small class="fs-6 fw-normal">chambre(s)</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-3">
                    <div class="small text-uppercase fw-bold opacity-75">Économie CIE Estimée / Jour</div>
                    <h3 class="fw-bold mb-0 mt-1">{{ number_format($stats['est_daily_savings'], 0, ',', ' ') }} <small class="fs-6 fw-normal">F CFA</small></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-3">
        @foreach($rooms as $room)
            @php
                $acState = $room->ac_power_state ?? 'eco';
                [$cardBorder, $badgeClass, $stateLabel] = match($acState) {
                    'on'  => ['border-primary', 'bg-primary text-white', '❄️ CLIM ACTIVE (' . ($room->target_temperature ?? 21) . '°C)'],
                    'eco' => ['border-warning', 'bg-warning text-dark', '🌿 MODE ÉCO (' . ($room->target_temperature ?? 26) . '°C)'],
                    default => ['border-secondary', 'bg-secondary text-white', '🔌 COUPÉ (OFF)'],
                };
            @endphp
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card border-2 {{ $cardBorder }} shadow-sm rounded-4 h-100">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fw-bold mb-0">Chambre {{ $room->number }}</h5>
                                <span class="badge rounded-pill px-2 {{ $room->status === 'occupied' ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">
                                    {{ strtoupper($room->status) }}
                                </span>
                            </div>
                            <div class="small text-muted mb-2">{{ $room->type }}</div>
                            <div class="mb-3">
                                <span class="badge {{ $badgeClass }} rounded-pill px-3 py-1 fw-bold">{{ $stateLabel }}</span>
                            </div>
                        </div>

                        <form action="{{ route('iot.energy.update', $room->id) }}" method="POST" class="d-flex gap-1 pt-2 border-top">
                            @csrf
                            <button type="submit" name="ac_power_state" value="on" class="btn btn-sm {{ $acState === 'on' ? 'btn-primary' : 'btn-outline-primary' }} w-100 fw-bold">ON</button>
                            <button type="submit" name="ac_power_state" value="eco" class="btn btn-sm {{ $acState === 'eco' ? 'btn-warning' : 'btn-outline-warning' }} w-100 fw-bold">ÉCO</button>
                            <button type="submit" name="ac_power_state" value="off" class="btn btn-sm {{ $acState === 'off' ? 'btn-dark' : 'btn-outline-dark' }} w-100 fw-bold">OFF</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
