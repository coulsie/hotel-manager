@extends('layouts.app')

@section('title', 'Planning Unifié des Salles & Espaces - Hotel Manager')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-2 pb-3 mb-4 border-bottom gap-3">
    <div>
        <h1 class="h2 fw-bold text-dark mb-0">
            <i class="bi bi-calendar3-week text-primary me-2"></i>Planning Unifié des Salles & Espaces
        </h1>
        <p class="text-muted small mb-0 mt-1">
            Occupation horaire en temps réel : Salles de concert, Séminaires, Réunions, Coworking & Restaurant
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('conferences.index') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-plus-circle-fill me-1"></i> Nouvelle Réservation Salle
        </a>
        <a href="{{ route('admin.events.create') }}" class="btn btn-outline-danger rounded-pill px-4 fw-bold shadow-sm">
            <i class="bi bi-music-note-beamed me-1"></i> Programmer un Concert
        </a>
    </div>
</div>

<!-- 1. CARTES DE SYNTHÈSE DU JOUR -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-white" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
            <div class="card-body p-3">
                <div class="small text-uppercase fw-bold opacity-75">Réunions & Séminaires</div>
                <h3 class="fw-bold mb-0">{{ $stats['bookings_day'] }} <small class="fs-6 fw-normal">créneau(x)</small></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-white" style="background: linear-gradient(135deg, #db2777 0%, #9333ea 100%);">
            <div class="card-body p-3">
                <div class="small text-uppercase fw-bold opacity-75">Concerts & Spectacles</div>
                <h3 class="fw-bold mb-0">{{ $stats['concerts_day'] }} <small class="fs-6 fw-normal">événement(s)</small></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-white" style="background: linear-gradient(135deg, #059669 0%, #047857 100%);">
            <div class="card-body p-3">
                <div class="small text-uppercase fw-bold opacity-75">Salles & Espaces Actifs</div>
                <h3 class="fw-bold mb-0">{{ $stats['conference_count'] + $showVenues->count() }} <small class="fs-6 fw-normal">espaces</small></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-white" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body p-3">
                <div class="small text-uppercase fw-bold opacity-75">Tables Restaurant Occupées</div>
                <h3 class="fw-bold mb-0">{{ $stats['tables_occupied'] }} / {{ $stats['tables_total'] }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- 2. BARRE DE NAVIGATION DATE & FILTRE CATÉGORIE -->
<div class="card border-primary-subtle shadow-sm rounded-4 mb-4" style="background-color: #f8fafc;">
    <div class="card-body p-3">
        <form action="{{ route('conferences.planning') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="date" class="form-label fw-bold small text-uppercase text-primary">Date du planning :</label>
                <div class="input-group">
                    <a href="{{ route('conferences.planning', ['date' => \Carbon\Carbon::parse($selectedDate)->subDay()->toDateString(), 'category' => $category]) }}"
                       class="btn btn-outline-primary" title="Jour précédent"><i class="bi bi-chevron-left"></i></a>
                    <input type="date" name="date" id="date" class="form-control fw-bold text-center"
                           value="{{ $selectedDate }}" onchange="this.form.submit()">
                    <a href="{{ route('conferences.planning', ['date' => \Carbon\Carbon::parse($selectedDate)->addDay()->toDateString(), 'category' => $category]) }}"
                       class="btn btn-outline-primary" title="Jour suivant"><i class="bi bi-chevron-right"></i></a>
                </div>
            </div>

            <div class="col-md-5">
                <label for="category" class="form-label fw-bold small text-uppercase text-primary">Filtrer par type d'espace :</label>
                <select name="category" id="category" class="form-select fw-semibold" onchange="this.form.submit()">
                    <option value="all" {{ $category === 'all' ? 'selected' : '' }}>🏢 Tous les espaces (Salles, Concerts & Restaurant)</option>
                    <option value="seminaire" {{ $category === 'seminaire' ? 'selected' : '' }}>🎤 Salles de Séminaire</option>
                    <option value="reunion" {{ $category === 'reunion' ? 'selected' : '' }}>🤝 Salles de Réunion</option>
                    <option value="coworking" {{ $category === 'coworking' ? 'selected' : '' }}>💻 Espaces Coworking</option>
                    <option value="concert" {{ $category === 'concert' ? 'selected' : '' }}>🎵 Salles de Concert & Spectacles</option>
                    <option value="restaurant" {{ $category === 'restaurant' ? 'selected' : '' }}>🍽️ Espace Restaurant & Bar</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <a href="{{ route('conferences.planning', ['date' => now()->toDateString(), 'category' => $category]) }}"
                   class="btn btn-outline-dark w-100 fw-bold rounded-pill">
                    📅 Aujourd'hui
                </a>
            </div>
        </form>
    </div>
</div>

<!-- 3. GRILLE HORAIRE DES SALLES (RÉUNION, SÉMINAIRE, COWORKING & CONCERTS) -->
@if($category !== 'restaurant')
<div class="card border-0 shadow rounded-4 overflow-hidden mb-5">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
         style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
        <span>
            <i class="bi bi-clock-history text-warning me-2"></i>
            Grille Horaire du {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l d F Y') }} (08h00 – 23h00)
        </span>
        <div class="d-flex gap-2 small">
            <span class="badge bg-success-subtle text-success border border-success">Libre</span>
            <span class="badge bg-primary text-white">Réunion / Séminaire</span>
            <span class="badge bg-info text-dark">Coworking</span>
            <span class="badge bg-danger text-white">Concert / Spectacle</span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0 text-center" style="min-width: 1150px;">
                <thead class="table-light small">
                    <tr>
                        <th class="text-start ps-3" style="width: 220px;">Salle / Espace</th>
                        @foreach($hours as $h)
                            <th style="width: 60px;">{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}h</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    {{-- A. Salles de Réunion, Séminaire & Coworking --}}
                    @foreach($conferenceSpaces as $space)
                        @if($category === 'all' || $category === $space->category)
                            @php
                                $bookingsForSpace = $spaceBookings->get($space->id, collect());
                            @endphp
                            <tr>
                                <td class="text-start ps-3 bg-light">
                                    <div class="fw-bold text-dark">{{ $space->name }}</div>
                                    <span class="badge {{ $space->category === 'coworking' ? 'bg-info text-dark' : ($space->category === 'seminaire' ? 'bg-primary' : 'bg-secondary') }}" style="font-size: 0.68rem;">
                                        {{ strtoupper($space->category) }} • {{ $space->capacity }} pl.
                                    </span>
                                </td>

                                @foreach($hours as $h)
                                    @php
                                        $slotStart = sprintf('%02d:00:00', $h);
                                        $slotEnd   = sprintf('%02d:00:00', $h + 1);
                                        $activeBookings = $bookingsForSpace->filter(fn ($b) => $b->start_time < $slotEnd && $b->end_time > $slotStart);
                                    @endphp

                                    @if($activeBookings->isNotEmpty())
                                        @if($space->category === 'coworking')
                                            @php
                                                $usedSeats = $activeBookings->sum('attendees');
                                                $freeSeats = max(0, $space->capacity - $usedSeats);
                                            @endphp
                                            <td class="{{ $freeSeats === 0 ? 'bg-danger text-white' : 'bg-info-subtle text-dark' }} p-1"
                                                title="{{ $usedSeats }}/{{ $space->capacity }} postes occupés">
                                                <small class="fw-bold d-block" style="font-size: 0.7rem;">{{ $usedSeats }}/{{ $space->capacity }}</small>
                                            </td>
                                        @else
                                            @php $b = $activeBookings->first(); @endphp
                                            <td class="bg-primary text-white p-1"
                                                title="{{ $b->client_name }} ({{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }})">
                                                <small class="fw-bold d-block text-truncate" style="max-width: 55px; font-size: 0.68rem;">
                                                    {{ $b->client_name }}
                                                </small>
                                            </td>
                                        @endif
                                    @else
                                        <td class="bg-success-subtle text-success p-1" title="Créneau libre ({{ sprintf('%02d:00', $h) }} - {{ sprintf('%02d:00', $h + 1) }})">
                                            <a href="{{ route('conferences.index') }}" class="text-success text-decoration-none d-block" style="font-size: 0.72rem;">+</a>
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @endif
                    @endforeach

                    {{-- B. Salles de Concert & Spectacles --}}
                    @if($category === 'all' || $category === 'concert')
                        @foreach($showVenues as $venue)
                            @php
                                $venueEvents = $eventsByVenue->get($venue->id, collect());
                            @endphp
                            <tr>
                                <td class="text-start ps-3 bg-light">
                                    <div class="fw-bold text-dark">{{ $venue->title }}</div>
                                    <span class="badge bg-danger text-white" style="font-size: 0.68rem;">
                                        SALLE SPECTACLE • {{ $venue->total_capacity }} pl.
                                    </span>
                                </td>

                                @foreach($hours as $h)
                                    @php
                                        $matchedEvent = $venueEvents->first(function ($ev) use ($h) {
                                            $evHour = (int) \Carbon\Carbon::parse($ev->performance_date)->format('H');
                                            // Bloque 1h de préparation avant le concert et 3h de spectacle
                                            return $h >= max(8, $evHour - 1) && $h <= min(22, $evHour + 3);
                                        });
                                    @endphp

                                    @if($matchedEvent)
                                        <td class="bg-danger text-white p-1"
                                            title="Concert : {{ $matchedEvent->title }} ({{ \Carbon\Carbon::parse($matchedEvent->performance_date)->format('H:i') }})">
                                            <small class="fw-bold d-block text-truncate" style="max-width: 55px; font-size: 0.68rem;">
                                                🎵 {{ $matchedEvent->title }}
                                            </small>
                                        </td>
                                    @else
                                        <td class="bg-success-subtle text-success p-1" title="Salle libre">
                                            <a href="{{ route('admin.events.create') }}" class="text-success text-decoration-none d-block" style="font-size: 0.72rem;">+</a>
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- 4. OCCUPATION EN TEMPS RÉEL DE L'ESPACE RESTAURANT & BAR -->
@if($category === 'all' || $category === 'restaurant')
<div class="card border-0 shadow rounded-4 overflow-hidden mb-5">
    <div class="card-header text-white fw-bold py-3 px-4 d-flex justify-content-between align-items-center"
         style="background: linear-gradient(135deg, #b45309 0%, #d97706 100%);">
        <span><i class="bi bi-cup-hot-fill text-warning me-2"></i>État des Tables — Restaurant & Bar Piscine</span>
        <a href="{{ route('orders.create') }}" class="btn btn-sm btn-light rounded-pill fw-bold px-3">
            + Prendre une commande
        </a>
    </div>
    <div class="card-body p-4 bg-white">
        <div class="row g-3">
            @forelse($restaurantTables as $table)
                @php
                    $isOccupied = $table->status === 'occupied';
                @endphp
                <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                    <div class="p-3 rounded-4 border text-center h-100 {{ $isOccupied ? 'bg-danger-subtle border-danger' : 'bg-success-subtle border-success' }}">
                        <div class="fw-bold fs-6 text-dark">{{ $table->number }}</div>
                        <div class="small text-muted mb-2">{{ $table->capacity ?? 4 }} couverts</div>
                        <span class="badge {{ $isOccupied ? 'bg-danger' : 'bg-success' }} rounded-pill px-3">
                            {{ $isOccupied ? 'Occupée' : 'Libre' }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted small py-3">Aucune table configurée.</div>
            @endforelse
        </div>
    </div>
</div>
@endif
@endsection
