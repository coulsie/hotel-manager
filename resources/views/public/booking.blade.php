<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation en Ligne — {{ config('hotel.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $biCss = 'https://cdn.' . 'jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css';
    @endphp
    <link rel="stylesheet" href="{{ $biCss }}" media="print" onload="this.media='all'">

    <style>
        :root {
            --hotel-navy: #0f172a;
            --hotel-blue: #1e3a8a;
            --hotel-gold: #d97706;
            --hotel-gold-light: #fef3c7;
        }
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #1e293b;
        }
        .navbar-hotel {
            background-color: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(8px);
        }
        .hero-resort {
            background: linear-gradient(125deg, #0f172a 0%, #1e293b 55%, #1e3a8a 100%);
            color: #ffffff;
            padding: 4.5rem 0 6.5rem 0;
            position: relative;
        }
        .gold-badge {
            background: rgba(245, 158, 11, 0.16);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.35);
        }
        .search-floating {
            margin-top: -3.8rem;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.14);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .room-showcase {
            border-radius: 18px;
            transition: all 0.25s ease;
            background: #ffffff;
        }
        .room-showcase:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 35px rgba(15, 23, 42, 0.1) !important;
        }
        .room-img-wrapper {
            height: 220px;
            overflow: hidden;
            position: relative;
            background-color: #0f172a;
        }
        .room-img-wrapper img {
            transition: transform 0.4s ease;
        }
        .room-showcase:hover .room-img-wrapper img {
            transform: scale(1.05);
        }
        .amenity-pill {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 0.76rem;
            padding: 4px 10px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .footer-hotel {
            background-color: #0f172a;
            color: #cbd5e1;
        }
    </style>
</head>
<body>

    <!-- Barre de Navigation Vitrine -->
   <!-- Barre de Navigation Vitrine -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-hotel sticky-top py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('public.booking.index') }}">
                <span class="bg-warning text-dark rounded-3 px-2 py-1"><i class="bi bi-building-fill"></i></span>
                <span>{{ strtoupper(config('hotel.name')) }}</span>
            </a>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <a href="#resultats" class="btn btn-link text-light text-decoration-none btn-sm d-none d-md-inline">Nos Chambres</a>
                <a href="#galerie" class="btn btn-link text-light text-decoration-none btn-sm d-none d-md-inline">Album & Espaces</a>
                <a href="#localisation" class="btn btn-link text-light text-decoration-none btn-sm d-none d-md-inline">Accès & Plan</a>
                <a href="{{ route('public.booking.manage') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-ticket-perforated me-1"></i> Ma Réservation
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-person-badge me-1"></i> Espace Staff
                </a>
            </div>
        </div>
    </nav>

    <!-- Bannière d'Accueil -->
    <header class="hero-resort">
        <div class="container text-center">
            <span class="badge gold-badge rounded-pill px-3 py-2 mb-3 fw-semibold">
                <i class="bi bi-stars me-1"></i> HOSPITALITÉ & ÉLÉGANCE • {{ strtoupper(config('hotel.city')) }}, {{ strtoupper(config('hotel.country')) }}
            </span>
            <h1 class="display-5 fw-bold mb-3">Votre séjour d'exception commence ici</h1>
            <p class="lead text-light opacity-75 mx-auto mb-4" style="max-width: 680px;">
                Découvrez nos chambres et suites climatisées, notre restaurant gastronomique, notre piscine extérieure et nos espaces de conférence.
            </p>

            <!-- Points de réassurance -->
            <div class="d-flex justify-content-center flex-wrap gap-4 small text-light opacity-90">
                <span><i class="bi bi-check-circle-fill text-warning me-1"></i> Confirmation immédiate</span>
                <span><i class="bi bi-wallet2 text-warning me-1"></i> Paiement à l'arrivée ou Mobile Money</span>
                <span><i class="bi bi-wifi text-warning me-1"></i> Wi-Fi Fibre Haut Débit</span>
                <span><i class="bi bi-clock-history text-warning me-1"></i> Réception 24h/24</span>
            </div>
        </div>
    </header>

    <main class="container pb-5">

        <!-- Moteur de Recherche Flottant -->
        <div class="card bg-white search-floating p-4 mb-5">
            <form action="{{ route('public.booking.index') }}#resultats" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-uppercase text-secondary">
                        <i class="bi bi-calendar-event text-primary me-1"></i> Arrivée
                    </label>
                    <input type="date" id="checkInInput" name="check_in_date" class="form-control form-control-lg fs-6 fw-semibold" min="{{ date('Y-m-d') }}" value="{{ $checkIn }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-uppercase text-secondary">
                        <i class="bi bi-calendar-check text-primary me-1"></i> Départ
                    </label>
                    <input type="date" id="checkOutInput" name="check_out_date" class="form-control form-control-lg fs-6 fw-semibold" min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ $checkOut }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small text-uppercase text-secondary">
                        <i class="bi bi-gem text-primary me-1"></i> Catégorie
                    </label>
                    <select name="type" class="form-select form-select-lg fs-6 fw-semibold">
                        <option value="">Toutes les chambres</option>
                        <option value="Standard" {{ request('type') === 'Standard' ? 'selected' : '' }}>🛏️ Chambre Standard</option>
                        <option value="Double" {{ request('type') === 'Double' ? 'selected' : '' }}>👥 Chambre Double / Twin</option>
                        <option value="Luxe" {{ request('type') === 'Luxe' ? 'selected' : '' }}>✨ Chambre Luxe</option>
                        <option value="Suite Junior" {{ request('type') === 'Suite Junior' ? 'selected' : '' }}>👑 Suite Junior</option>
                        <option value="Suite VIP" {{ request('type') === 'Suite VIP' ? 'selected' : '' }}>💎 Suite VIP</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg fs-6 w-100 fw-bold rounded-pill shadow-sm py-2.5">
                        <i class="bi bi-search me-2"></i>Voir les tarifs ({{ $nights }} nuit{{ $nights > 1 ? 's' : '' }})
                    </button>
                </div>
            </form>
        </div>

        <!-- Alertes & Confirmation de Réservation -->
        @if(session('event_sent'))
            <div class="alert alert-success border-0 rounded-4 shadow-sm p-4 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('event_sent') }}
            </div>
        @endif

        @if(session('booking_confirmed'))
            @php $conf = session('booking_confirmed'); @endphp
            <div class="card border-0 border-start border-5 border-success shadow-sm rounded-4 p-4 mb-5 bg-white">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-success-subtle text-success rounded-circle p-3 me-3">
                            <i class="bi bi-check-lg fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Réservation Confirmée ! Référence : <span class="text-success">{{ $conf['reference'] }}</span></h5>
                            <p class="text-muted small mb-0">Merci <strong>{{ $conf['client'] }}</strong>, votre chambre est bloquée dans notre planning.</p>
                        </div>
                    </div>
                    <span class="badge bg-success rounded-pill px-3 py-2">Statut : Confirmée</span>
                </div>
                <div class="row g-3 bg-light rounded-3 p-3 small fw-semibold">
                    <div class="col-md-4"><span class="text-muted">Hébergement :</span> <span class="text-dark">{{ $conf['room'] }}</span></div>
                    <div class="col-md-4"><span class="text-muted">Période :</span> <span class="text-dark">Du {{ $conf['check_in'] }} au {{ $conf['check_out'] }} ({{ $conf['nights'] }} nuit(s))</span></div>
                    <div class="col-md-4 text-md-end"><span class="text-muted">Montant Total :</span> <span class="text-success fs-6">{{ $conf['total'] }}</span></div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ================================================================= -->
        <!-- SECTION 1 : CHAMBRES & SUITES DISPONIBLES                         -->
        <!-- ================================================================= -->
        <section id="resultats" class="pt-2 mb-5">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
                <div>
                    <span class="text-uppercase text-primary fw-bold small">Hébergement</span>
                    <h3 class="fw-bold text-dark mb-0">Chambres & Suites Disponibles</h3>
                    <small class="text-muted">Séjour du {{ \Carbon\Carbon::parse($checkIn)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($checkOut)->format('d/m/Y') }}</small>
                </div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 fs-6">
                    {{ $availableRooms->count() }} disponible(s) • {{ $nights }} nuit{{ $nights > 1 ? 's' : '' }}
                </span>
            </div>

            <div class="row g-4">
                @forelse($availableRooms as $room)
                    @php
                        $stayTotal = (float) $room->price_per_night * $nights;
                        $roomImageUrl = $room->image ? asset('storage/' . ltrim($room->image, '/')) : null;
                        $typeLower = strtolower((string) $room->type);

                        $amenities = match(true) {
                            str_contains($typeLower, 'vip') => [
                                ['icon' => 'bi-house-heart', 'label' => 'Salon privé & Canapé'],
                                ['icon' => 'bi-laptop', 'label' => 'Bureau exécutif'],
                                ['icon' => 'bi-tv', 'label' => 'TV Smart 55"'],
                                ['icon' => 'bi-cup-hot', 'label' => 'Machine Expresso'],
                            ],
                            str_contains($typeLower, 'suite') => [
                                ['icon' => 'bi-door-open', 'label' => 'Coin Salon détente'],
                                ['icon' => 'bi-laptop', 'label' => 'Table & Bureau'],
                                ['icon' => 'bi-tv', 'label' => 'TV Écran Plat'],
                                ['icon' => 'bi-snow', 'label' => 'Climatisation'],
                            ],
                            str_contains($typeLower, 'luxe') => [
                                ['icon' => 'bi-star', 'label' => 'Lit King Size'],
                                ['icon' => 'bi-laptop', 'label' => 'Bureau & Fauteuil'],
                                ['icon' => 'bi-tv', 'label' => 'TV Câblée'],
                                ['icon' => 'bi-wifi', 'label' => 'Wi-Fi Fibre'],
                            ],
                            str_contains($typeLower, 'double') => [
                                ['icon' => 'bi-people', 'label' => '2 Lits / Grand Lit'],
                                ['icon' => 'bi-tv', 'label' => 'TV Écran Plat'],
                                ['icon' => 'bi-snow', 'label' => 'Climatisation'],
                                ['icon' => 'bi-wifi', 'label' => 'Wi-Fi Gratuit'],
                            ],
                            default => [
                                ['icon' => 'bi-bed', 'label' => 'Lit Double Confort'],
                                ['icon' => 'bi-laptop', 'label' => 'Table Bureau'],
                                ['icon' => 'bi-tv', 'label' => 'Télévision'],
                                ['icon' => 'bi-snow', 'label' => 'Climatisation'],
                            ],
                        };
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100 room-showcase overflow-hidden">
                            <div class="room-img-wrapper">
                                @if($roomImageUrl)
                                    <img src="{{ $roomImageUrl }}"
                                         alt="{{ $room->number }}"
                                         class="w-100 h-100"
                                         loading="lazy"
                                         decoding="async"
                                         style="object-fit: cover;">
                                @endif
                                <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill">
                                    {{ $room->number }}
                                </span>
                                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                                    {{ strtoupper($room->type) }}
                                </span>
                            </div>

                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        @foreach($amenities as $am)
                                            <span class="amenity-pill">
                                                <i class="bi {{ $am['icon'] }} text-primary"></i> {{ $am['label'] }}
                                            </span>
                                        @endforeach
                                    </div>

                                    <div class="border-top border-bottom py-3 my-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-muted d-block" style="font-size: 0.78rem;">Tarif nuitée</span>
                                            <span class="fw-bold text-dark fs-5">{{ number_format($room->price_per_night, 0, ',', ' ') }} F</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="text-muted d-block" style="font-size: 0.78rem;">Total ({{ $nights }} nuit{{ $nights > 1 ? 's' : '' }})</span>
                                            <span class="fw-bold text-primary fs-5">{{ number_format($stayTotal, 0, ',', ' ') }} F</span>
                                        </div>
                                    </div>
                                </div>

                                <button type="button"
                                        class="btn btn-primary w-100 rounded-pill fw-bold py-2.5 shadow-sm select-room-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#bookingModal"
                                        data-room-id="{{ $room->id }}"
                                        data-room-label="{{ $room->number }} ({{ strtoupper($room->type) }})"
                                        data-stay-total="{{ number_format($stayTotal, 0, ',', ' ') }} F CFA"
                                        data-deposit-amount="{{ number_format($room->price_per_night, 0, ',', ' ') }} F CFA">
                                    <i class="bi bi-calendar-check me-1"></i> Réserver cette chambre
                                </button>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning border-0 rounded-4 p-4 text-center shadow-sm bg-white">
                            <i class="bi bi-calendar-x fs-2 text-warning d-block mb-2"></i>
                            <h6 class="fw-bold">Aucune chambre libre sur cette sélection</h6>
                            <p class="small text-muted mb-0">Essayez de modifier vos dates ou de sélectionner « Toutes les chambres ».</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- SECTION 2 : GALERIE ALBUM & INFRASTRUCTURES DE L'HÔTEL            -->
        <!-- ================================================================= -->
        <section id="galerie" class="pt-4 border-top">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
                <div>
                    <span class="text-uppercase text-primary fw-bold small">Visite Virtuelle</span>
                    <h3 class="fw-bold text-dark mb-1">Découvrez nos Espaces & Infrastructures</h3>
                    <p class="text-muted small mb-0">Restaurant, piscine, salles de conférence, coworking et salle de spectacle</p>
                </div>

                <div class="d-flex flex-wrap gap-2" id="galleryFilters">
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold active" data-filter="all">Tout voir</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" data-filter="chambres">🛏️ Chambres</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" data-filter="restaurant">🍽️ Restaurant</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" data-filter="piscine">🏊 Piscine</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" data-filter="salles">🎤 Salles Pro</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" data-filter="spectacle">🎟️ Spectacles</button>
                </div>
            </div>

            <div class="row g-3" id="hotelGalleryGrid">
                @forelse($galleryItems ?? [] as $item)
                 @php
                        $imgUrl = asset('storage/' . ltrim((string) $item->image, '/'));
                    @endphp
                    <div class="col-sm-6 col-md-4 col-lg-3 gallery-item" data-category="{{ $item->category }}">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 room-showcase"
                             style="cursor: pointer;"
                             data-bs-toggle="modal"
                             data-bs-target="#lightboxModal"
                             data-img="{{ $imgUrl }}"
                             data-title="{{ $item->title }}"
                             data-desc="{{ $item->description }}">
                            <div class="position-relative" style="height: 180px; overflow: hidden;">
                                <img src="{{ $imgUrl }}"
                                     alt="{{ $item->title }}"
                                     class="w-100 h-100"
                                     loading="lazy"
                                     decoding="async"
                                     style="object-fit: cover;">
                                <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2 rounded-pill px-2 py-1 small">
                                    <i class="bi bi-arrows-fullscreen"></i>
                                </span>
                            </div>
                            <div class="card-body p-3">
                                <h6 class="fw-bold text-dark mb-1 small">{{ $item->title }}</h6>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">{{ $item->description }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border rounded-4 text-center text-muted small">
                            Aucune photo publiée dans l'album pour le moment.
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
           <!-- 1. Bannière Devis Salles Pro & Événements (ici, à l'intérieur de <main>) -->
        <div class="card border-0 bg-dark text-white rounded-4 p-4 mt-4 shadow-sm">
            ...
        </div>
    </main>

    <!-- ================================================================= -->
    <!-- SECTION LOCALISATION & ITINÉRAIRE D'ACCÈS (ABIDJAN)               -->
    <!-- ================================================================= -->
       @php
        $lat = (float) config('hotel.lat', 5.3250);
        $lng = (float) config('hotel.lng', -4.0200);
        $minLng = $lng - 0.025;
        $maxLng = $lng + 0.025;
        $minLat = $lat - 0.020;
        $maxLat = $lat + 0.020;

        $mapEmbedUrl   = 'https://www.' . 'openstreetmap.' . "org/export/embed.html?bbox={$minLng}%2C{$minLat}%2C{$maxLng}%2C{$maxLat}&layer=mapnik&marker={$lat}%2C{$lng}";
        $googleMapsDir = 'https://www.' . 'google.' . "com/maps/dir/?api=1&destination={$lat},{$lng}";
    @endphp

    <section id="localisation" class="container my-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="row g-0">
                <div class="col-lg-5 p-4 p-md-5 d-flex flex-column justify-content-between bg-light">
                    <div>
                        <span class="text-uppercase text-primary fw-bold small">Accès & Situation</span>
                        <h3 class="fw-bold text-dark mt-1 mb-3">Nous rejoindre à {{ config('hotel.city') }}</h3>
                        <p class="text-muted small mb-4">
                            Idéalement situé à {{ config('hotel.city') }}, notre établissement vous accueille dans un cadre calme, sécurisé et facile d'accès.
                        </p>

                        <ul class="list-unstyled small mb-4">
                            <li class="d-flex align-items-start gap-2 mb-3">
                                <i class="bi bi-geo-alt-fill text-danger fs-5"></i>
                                <div>
                                    <strong class="text-dark d-block">Adresse</strong>
                                    <span class="text-muted">{{ config('hotel.address') }} — {{ config('hotel.city') }}, {{ config('hotel.country') }}</span>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2 mb-3">
                                <i class="bi bi-signpost-split-fill text-primary fs-5"></i>
                                <div>
                                    <strong class="text-dark d-block">Accès & Transport</strong>
                                    <span class="text-muted">{{ config('hotel.access_note') }}</span>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-p-circle-fill text-success fs-5"></i>
                                <div>
                                    <strong class="text-dark d-block">Stationnement & Sécurité</strong>
                                    <span class="text-muted">Parking privé gratuit et surveillé 24h/24 pour nos clients</span>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ $googleMapsDir }}" target="_blank" rel="noopener" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-sign-turn-right-fill me-1"></i> Lancer l'itinéraire GPS
                        </a>
                    </div>
                </div>

                <div class="col-lg-7" style="min-height: 320px;">
                    <iframe
                        src="{{ $mapEmbedUrl }}"
                        width="100%"
                        height="100%"
                        style="border:0; min-height: 320px;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Carte d'accès {{ config('hotel.name') }}">
                    </iframe>
                </div>
            </div>
        </div>
    </section>



    <!-- Pied de Page -->
    <footer class="footer-hotel py-4 mt-5">
        <div class="container">
            <div class="row align-items-center g-3 small">
                <div class="col-md-6">
                    <span class="fw-bold text-white"><i class="bi bi-building-fill text-warning me-2"></i>HOTEL MANAGER RESORT</span>
                    <span class="d-block text-secondary mt-1">Abidjan, Côte d'Ivoire • Check-in dès 14h00 • Check-out jusqu'à 12h00</span>
                </div>
                <div class="col-md-6 text-md-end text-secondary">
                    <span><i class="bi bi-telephone-fill text-warning me-1"></i> +225 07 00 00 00 00</span>
                    <span class="mx-2">•</span>
                    <span><i class="bi bi-envelope-fill text-warning me-1"></i> reservation@hotelmanager.ci</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modale de finalisation de réservation -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <form action="{{ route('public.booking.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="room_id" id="modalRoomId">
                    <input type="hidden" name="check_in_date" value="{{ $checkIn }}">
                    <input type="hidden" name="check_out_date" value="{{ $checkOut }}">

                    <div class="modal-header bg-light border-0 rounded-top-4">
                        <h5 class="modal-title fw-bold text-dark">
                            <i class="bi bi-calendar2-check text-primary me-2"></i>Finaliser ma réservation
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="p-3 bg-primary-subtle rounded-3 mb-3 small">
                            <div class="fw-bold text-primary fs-6" id="modalRoomTitle"></div>
                            <div class="text-dark">Du {{ \Carbon\Carbon::parse($checkIn)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($checkOut)->format('d/m/Y') }} ({{ $nights }} nuit(s))</div>
                            <div class="fw-bold text-dark mt-1">Montant Total : <span id="modalStayTotal"></span></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nom & Prénoms *</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Ex: Kouassi Jean-Marc" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Téléphone / WhatsApp *</label>
                                <input type="text" name="phone" class="form-control" placeholder="+225 07 00 00 00 00" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="client@email.com">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Ville / Pays de provenance</label>
                                <input type="text" name="provenance" class="form-control" placeholder="Ex: Bouaké / Paris">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Destination</label>
                                <input type="text" name="destination" class="form-control" placeholder="Ex: Abidjan">
                            </div>
                        </div>
                        <!-- Choix du mode de règlement / Acompte Mobile Money -->
                        <div class="border rounded-3 p-3 bg-light mb-3">
                            <label class="form-label small fw-bold text-dark d-block mb-2">
                                <i class="bi bi-wallet2 text-primary me-1"></i> Mode de règlement *
                            </label>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_option" id="payOnArrival" value="on_arrival" checked>
                                <label class="form-check-label small fw-semibold" for="payOnArrival">
                                    Règlement intégral à l'arrivée à la réception
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_option" id="payMobileMoney" value="mobile_money">
                                <label class="form-check-label small fw-semibold text-primary" for="payMobileMoney">
                                    Verser un acompte Mobile Money (1ère nuit : <span id="modalDepositAmount" class="fw-bold"></span>)
                                </label>
                            </div>

                            <!-- Détails Mobile Money (affiché uniquement si coché) -->
                            <div id="momoDetailsBox" class="mt-3 pt-3 border-top d-none">

                                <div class="alert alert-warning py-2 px-3 small mb-2">
                                    <strong>Numéros Marchands {{ config('hotel.name') }} :</strong><br>
                                    • <strong>Wave / Orange Money :</strong> <span class="fw-bold">{{ config('hotel.orange_number') }}</span><br>
                                    • <strong>MTN MoMo :</strong> <span class="fw-bold">{{ config('hotel.mtn_number') }}</span><br>
                                    • <strong>Moov Money :</strong> <span class="fw-bold">{{ config('hotel.moov_number') }}</span>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-5">
                                        <label class="form-label small fw-bold">Opérateur *</label>
                                        <select name="momo_operator" id="momoOperator" class="form-select form-select-sm">
                                            <option value="">Choisir...</option>
                                            <option value="Wave">🌊 Wave</option>
                                            <option value="Orange Money">🟠 Orange Money</option>
                                            <option value="MTN MoMo">🟡 MTN MoMo</option>
                                            <option value="Moov Money">🔵 Moov Money</option>
                                        </select>
                                    </div>
                                    <div class="col-md-7">
                                        <label class="form-label small fw-bold">ID / Réf. Transaction SMS *</label>
                                        <input type="text" name="momo_reference" id="momoReference" class="form-control form-control-sm" placeholder="Ex: CI261130.1045.A9821">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-bold">Demandes particulières (Optionnel)</label>
                            <textarea name="special_requests" class="form-control" rows="2" placeholder="Heure d'arrivée estimée, lit bébé, transfert aéroport..."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-check-lg me-1"></i> Confirmer la réservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modale Lightbox Plein Écran pour l'Album -->
    <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark text-white border-0 rounded-4 overflow-hidden shadow-lg">
                <div class="modal-header border-0 py-2 px-3">
                    <h6 class="modal-title fw-bold" id="lightboxTitle"></h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body p-0 text-center bg-black">
                    <img id="lightboxImage" src="" alt="" class="img-fluid" style="max-height: 75vh; object-fit: contain;">
                </div>
                <div class="modal-footer border-0 py-2 px-3 justify-content-start">
                    <small class="text-light opacity-75" id="lightboxDesc"></small>
                </div>
            </div>
        </div>
    </div>

   
    @php
        $waDomain = 'https://wa' . '.me/';
        $waPhone  = config('hotel.manager_whatsapp');
        $waText   = rawurlencode("Bonjour " . config('hotel.name') . ", je souhaite avoir des informations pour une réservation.");
        $waUrl    = $waDomain . $waPhone . '?text=' . $waText;
    @endphp


    <!-- Bannière Devis Salles Pro & Contact WhatsApp (alignés côte à côte sans chevauchement) -->
    <div class="container my-4">
        <div class="card border-0 bg-dark text-white rounded-4 p-4 shadow-sm">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <span class="badge bg-warning text-dark rounded-pill px-3 mb-2">ESPACES PRO & ASSISTANCE</span>
                    <h4 class="fw-bold mb-1">Vous organisez un séminaire, une réunion ou un spectacle ?</h4>
                    <p class="text-light opacity-75 small mb-0">Privatisez nos salles équipées sur mesure ou discutez en direct avec notre réception.</p>
                </div>
                <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
                    <button type="button" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#eventInquiryModal">
                        <i class="bi bi-calendar-plus me-1"></i> Demander un devis salle
                    </button>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-success fw-bold rounded-pill px-4 py-2 shadow-sm">
                        <i class="bi bi-whatsapp me-1"></i> Réception WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modale Demande de Devis Salle / Événement -->
    <div class="modal fade" id="eventInquiryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <form action="{{ route('public.event.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-light border-0 rounded-top-4">
                        <h5 class="modal-title fw-bold text-dark"><i class="bi bi-mic-fill text-primary me-2"></i>Demande de Devis Salle / Événement</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-2 mb-3">
                            <div class="col-md-7">
                                <label class="form-label small fw-bold">Espace souhaité *</label>
                                <select name="space_type" class="form-select" required>
                                    <option value="Salle de Conférence & Séminaire">🎤 Salle de Conférence & Séminaire</option>
                                    <option value="Espace Coworking & Réunions">💻 Espace Coworking & Réunions</option>
                                    <option value="Salle de Spectacle & Concerts">🎟️ Salle de Spectacle & Concerts</option>
                                    <option value="Espace Piscine / Réception Privée">🥂 Espace Piscine / Réception Privée</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-bold">Participants *</label>
                                <input type="number" name="guests_count" class="form-control" min="1" value="30" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Date prévue *</label>
                                <input type="date" name="event_date" class="form-control" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Entreprise / Organisation</label>
                                <input type="text" name="company_name" class="form-control" placeholder="Optionnel">
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Votre Nom & Prénoms *</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Téléphone / WhatsApp *</label>
                                <input type="text" name="phone" class="form-control" placeholder="+225 07 00 00 00 00" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-bold">Besoins spécifiques (Sonorisation, traiteur, pause café...)</label>
                            <textarea name="details" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Envoyer ma demande</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Remplissage fiable via l'événement d'ouverture de la modale Bootstrap
            const bookingModal = document.getElementById('bookingModal');
            if (bookingModal) {
                bookingModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    if (!button) return;

                    document.getElementById('modalRoomId').value = button.getAttribute('data-room-id') || '';
                    document.getElementById('modalRoomTitle').textContent = button.getAttribute('data-room-label') || '';
                    document.getElementById('modalStayTotal').textContent = button.getAttribute('data-stay-total') || '';

                    const depositEl = document.getElementById('modalDepositAmount');
                    if (depositEl) {
                        depositEl.textContent = button.getAttribute('data-deposit-amount') || '';
                    }
                });

                // Sécurité avant soumission du formulaire
                const bookingForm = bookingModal.querySelector('form');
                if (bookingForm) {
                    bookingForm.addEventListener('submit', function (e) {
                        if (!document.getElementById('modalRoomId').value) {
                            e.preventDefault();
                            alert('Veuillez sélectionner une chambre avant de confirmer.');
                        }
                    });
                }
            }

            // 2. Gestion de l'affichage Mobile Money (Wave / Orange / MTN / Moov)
            const payOnArrival   = document.getElementById('payOnArrival');
            const payMobileMoney = document.getElementById('payMobileMoney');
            const momoBox        = document.getElementById('momoDetailsBox');
            const momoOperator   = document.getElementById('momoOperator');
            const momoReference  = document.getElementById('momoReference');

            function toggleMomoBox() {
                if (payMobileMoney && payMobileMoney.checked) {
                    momoBox.classList.remove('d-none');
                    momoOperator.required = true;
                    momoReference.required = true;
                } else if (momoBox) {
                    momoBox.classList.add('d-none');
                    momoOperator.required = false;
                    momoReference.required = false;
                }
            }

            if (payOnArrival && payMobileMoney) {
                payOnArrival.addEventListener('change', toggleMomoBox);
                payMobileMoney.addEventListener('change', toggleMomoBox);
            }

            // 3. Mise à jour automatique de la date de départ minimum (+1 jour)
            const checkInInput  = document.getElementById('checkInInput');
            const checkOutInput = document.getElementById('checkOutInput');

            if (checkInInput && checkOutInput) {
                checkInInput.addEventListener('change', function () {
                    if (!this.value) return;
                    const nextDay = new Date(this.value);
                    nextDay.setDate(nextDay.getDate() + 1);
                    const yyyy = nextDay.getFullYear();
                    const mm   = String(nextDay.getMonth() + 1).padStart(2, '0');
                    const dd   = String(nextDay.getDate()).padStart(2, '0');
                    const minOut = `${yyyy}-${mm}-${dd}`;

                    checkOutInput.min = minOut;
                    if (checkOutInput.value <= this.value) {
                        checkOutInput.value = minOut;
                    }
                });
            }

            // 4. Filtrage de la galerie album par catégorie
            document.querySelectorAll('#galleryFilters button').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.querySelectorAll('#galleryFilters button').forEach(b => {
                        b.classList.remove('btn-primary', 'active');
                        b.classList.add('btn-outline-secondary');
                    });
                    this.classList.remove('btn-outline-secondary');
                    this.classList.add('btn-primary', 'active');

                    const filter = this.dataset.filter;
                    document.querySelectorAll('.gallery-item').forEach(card => {
                        card.style.display = (filter === 'all' || card.dataset.category === filter) ? '' : 'none';
                    });
                });
            });

            // 5. Ouverture en grand format (Lightbox)
            const lightboxModal = document.getElementById('lightboxModal');
            if (lightboxModal) {
                lightboxModal.addEventListener('show.bs.modal', function (event) {
                    const card = event.relatedTarget;
                    if (!card) return;

                    document.getElementById('lightboxImage').src = card.getAttribute('data-img') || '';
                    document.getElementById('lightboxTitle').textContent = card.getAttribute('data-title') || '';
                    document.getElementById('lightboxDesc').textContent = card.getAttribute('data-desc') || '';
                });
            }
        });
    </script>


</body>
</html>
