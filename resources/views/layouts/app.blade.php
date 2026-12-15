<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $hotelSetting?->hotel_name ?? 'Hotel Manager')</title>
    <!-- Chargement de Bootstrap & Chart.js via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-size: .875rem;
            padding-top: 60px;
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        /* Navbar Haute Moderne avec Dégradé Indigo / Bleu Nuit */
        .navbar-custom {
            height: 60px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e3a8a 100%);
            box-shadow: 0 4px 15px rgba(30, 27, 75, 0.25);
        }
        .navbar-brand {
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: rgba(255, 255, 255, 0.08);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.2s;
        }
        .navbar-brand:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        /* Menu Latéral Propre & Coloré */
        .sidebar {
            position: fixed;
            top: 60px;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 16px 0 24px 0;
            background-color: #ffffff !important;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.05);
            overflow-y: auto;
        }

        /* Barre de défilement fine pour le menu */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .sidebar .nav-link {
            font-weight: 600;
            color: #475569;
            padding: 0.65rem 1.1rem;
            margin: 3px 10px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            transition: all 0.2s ease-in-out;
        }
        .sidebar .nav-link i {
            font-size: 1.15rem;
            margin-right: 10px;
            transition: transform 0.2s, color 0.2s;
        }
        .sidebar .nav-link:hover {
            color: #2563eb;
            background-color: #eff6ff;
            transform: translateX(3px);
        }
        .sidebar .nav-link:hover i {
            transform: scale(1.12);
        }

        /* État Actif Éclatant (Dégradé Bleu Royal / Indigo) */
        .sidebar .nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
            font-weight: 700;
        }
        .sidebar .nav-link.active i {
            color: #fde047 !important; /* Jaune doré éclatant sur le fond bleu */
        }

        /* Titres de sections thématiques (Headings) */
        .sidebar-heading {
            font-size: 0.72rem;
            letter-spacing: 0.8px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 0.5rem 1rem;
            margin: 1.2rem 10px 0.4rem 10px;
            border-radius: 8px;
            border-left: 4px solid currentColor;
        }

        /* Arrière-plans et couleurs thématiques par pôle */
        .bg-light-indigo  { background-color: #eef2ff; color: #4338ca !important; }
        .bg-light-amber   { background-color: #fef3c7; color: #b45309 !important; }
        .bg-light-emerald { background-color: #d1fae5; color: #047857 !important; }
        .bg-light-pink    { background-color: #fce7f3; color: #be185d !important; }
        .bg-light-slate   { background-color: #f1f5f9; color: #334155 !important; }

        /* Bouton de déconnexion */
        .bg-light-danger { background-color: #fee2e2; color: #b91c1c !important; transition: all 0.2s; }
        .bg-light-danger:hover { background-color: #fecaca !important; color: #991b1b !important; }

        /* Palette d'icônes individuelles */
        .text-indigo  { color: #4f46e5 !important; }
        .text-teal    { color: #0d9488 !important; }
        .text-purple  { color: #7c3aed !important; }
        .text-orange  { color: #ea580c !important; }
        .text-emerald { color: #10b981 !important; }

        /* Conteneur principal */
        main {
            padding-top: 24px;
            padding-bottom: 40px;
        }
        .main-card-container {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            padding: 24px;
            min-height: 82vh;
        }
    </style>
</head>
<body>

    <!-- Barre supérieure -->
      <header class="navbar navbar-dark fixed-top navbar-custom flex-md-nowrap p-0">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 text-white text-truncate" href="{{ url('/') }}" title="{{ $hotelSetting?->hotel_name ?? 'Hotel Manager' }}">
            @if(!empty($hotelSetting?->logo_url))
                <img src="{{ $hotelSetting->logo_url }}" alt="Logo" class="rounded me-2 bg-white p-1" style="height: 34px; width: 34px; object-fit: contain;">
            @else
                <i class="bi bi-building-fill-check text-warning me-2 fs-4"></i>
            @endif
            <span class="text-truncate">{{ strtoupper($hotelSetting?->hotel_name ?? 'HOTEL MANAGER') }}</span>
        </a>

        <!-- Bouton menu mobile -->
        <button class="navbar-toggler position-absolute d-md-none collapsed border-0 me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Menu" style="right: 120px;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Affichage dynamique de l'utilisateur et de son rôle -->
        <div class="navbar-nav ms-auto pe-4">
            <div class="nav-item text-nowrap d-flex align-items-center gap-2">
                @auth
                    @php
                        $userRole = Auth::user()->roles->first()->name ?? 'Employé';
                    @endphp
                    <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-person-circle text-primary me-1"></i> {{ Auth::user()->name }}
                        <span class="badge bg-primary text-white rounded-pill ms-1 text-uppercase" style="font-size: 0.65rem;">{{ $userRole }}</span>
                    </span>
                @endauth
            </div>
        </div>
    </header>


    <div class="container-fluid">
        <div class="row">
            <!-- Menu latéral -->
            <!-- Menu latéral sécurisé par permissions -->
        @php
            $navSetting = \App\Models\HotelSetting::current();
            $pendingEventsCount = \Illuminate\Support\Facades\DB::table('event_inquiries')->where('status', 'pending')->count();
        @endphp

        <style>
            #sidebarMenu {
                background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
                box-shadow: 2px 0 15px rgba(15, 23, 42, 0.04);
            }
            #sidebarMenu .sidebar-section-badge {
                font-size: 0.70rem;
                font-weight: 800;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                padding: 0.48rem 0.75rem;
                border-radius: 0.65rem;
                margin-top: 0.9rem;
                margin-bottom: 0.4rem;
                display: flex;
                align-items: center;
                color: #ffffff;
                box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
            }
            #sidebarMenu .nav-link {
                color: #334155;
                font-weight: 500;
                font-size: 0.86rem;
                padding: 0.48rem 0.65rem;
                margin-bottom: 0.2rem;
                border-radius: 0.65rem;
                display: flex;
                align-items: center;
                transition: all 0.2s ease;
            }
            #sidebarMenu .nav-link:hover {
                background-color: #eef2ff;
                color: #1e40af;
                transform: translateX(3px);
            }
            #sidebarMenu .nav-link.active {
                background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
                color: #ffffff !important;
                font-weight: 700;
                box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
            }
            #sidebarMenu .nav-link.active .icon-pill {
                background: rgba(255, 255, 255, 0.22) !important;
                color: #ffffff !important;
            }
            #sidebarMenu .icon-pill {
                width: 28px;
                height: 28px;
                border-radius: 0.5rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin-right: 0.6rem;
                font-size: 0.92rem;
                flex-shrink: 0;
                transition: all 0.2s ease;
            }
        </style>

        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse border-end">
            @php
                $isSuperAdmin = auth()->check() && is_null(auth()->user()->hotel_id);

                // Détection automatique de la section ouverte selon la route active
                $isReceptionActive = request()->routeIs('reservations.*', 'checkin.*', 'concierge.*', 'admin.reminders.*', 'crm.*', 'companies.*', 'police.*', 'iot.logs.*');
                $isRoomsActive     = request()->routeIs('rooms.*', 'housekeeping.*', 'iot.energy.*', 'room.directory.*');
                $isRestauActive    = request()->routeIs('orders.*', 'conferences.*', 'admin.inquiries.*', 'services.*', 'activities.*', 'stock.*');
                $isCultureActive   = request()->routeIs('bookings.shows.*', 'tickets.scanner');
                $isFinanceActive   = request()->routeIs('billing.*', 'expenses.*');
                $isAdminActive     = request()->routeIs('hr.*', 'admin.rooms.*', 'pricing.*', 'admin.menu.*', 'admin.shows.*', 'admin.events.*', 'admin.gallery.*', 'settings.*', 'admin.users.*', 'admin.security.*', 'admin.audit.*');
            @endphp

            <div class="pt-3 pb-4 px-2">

                <!-- IDENTITÉ DYNAMIQUE DE L'ÉTABLISSEMENT OU DE L'ÉDITEUR SAAS -->
                <div class="p-2 mb-3 rounded-4 border bg-white shadow-sm d-flex align-items-center gap-2">
                    @if($navSetting->logo_url)
                        <img src="{{ $navSetting->logo_url }}" alt="Logo" class="rounded-3 border flex-shrink-0" style="width: 38px; height: 38px; object-fit: contain;">
                    @else
                        <div class="rounded-3 text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                            style="width: 38px; height: 38px; background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);">
                            <i class="bi {{ $isSuperAdmin ? 'bi-globe2' : 'bi-building-fill' }}"></i>
                        </div>
                    @endif
                    <div class="overflow-hidden">
                        <div class="fw-bold text-dark text-truncate" style="font-size: 0.85rem;">{{ $navSetting->hotel_name }}</div>
                        <span class="badge {{ $isSuperAdmin ? 'bg-primary-subtle text-primary border-primary-subtle' : 'bg-success-subtle text-success border-success-subtle' }} border" style="font-size: 0.65rem;">
                            <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem;"></i>{{ $isSuperAdmin ? 'Éditeur SaaS' : 'En ligne' }}
                        </span>
                    </div>
                </div>

                <ul class="nav flex-column">

                    @if($isSuperAdmin)
                        <!-- ========================================================= -->
                        <!-- MENU DÉDIÉ SUPER-ADMINISTRATEUR SAAS                      -->
                        <!-- ========================================================= -->
                        <div class="sidebar-section-badge" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                            <i class="bi bi-globe2 me-2 text-warning"></i><span>Pilotage SaaS & Licences</span>
                        </div>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('superadmin.hotels.*') ? 'active' : '' }}" href="{{ route('superadmin.hotels.index') }}">
                                <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-buildings-fill"></i></span>
                                <span>Tour de Contrôle Hôtels</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">
                                <span class="icon-pill bg-success-subtle text-success"><i class="bi bi-sliders"></i></span>
                                <span>Paramètres Société & FNE</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('public.booking.index') }}" target="_blank">
                                <span class="icon-pill bg-info-subtle text-info"><i class="bi bi-box-arrow-up-right"></i></span>
                                <span>Vitrine Publique Hôtels</span>
                            </a>
                        </li>
                    @else
                        <!-- ========================================================= -->
                        <!-- MENU OPÉRATIONNEL MULTI-PÔLES (ÉQUIPE HÔTEL)              -->
                        <!-- ========================================================= -->

                        <!-- 1. PILOTAGE -->
                        @can('voir_dashboard')
                        <li class="nav-item mb-1">
                            <a class="nav-link {{ Request::is('/') || request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-speedometer2"></i></span>
                                <span>Tableau de bord</span>
                            </a>
                        </li>
                        @endcan

                        <!-- 2. RÉCEPTION & CLIENTS -->
                        @canany(['voir_rack', 'gerer_checkin', 'gerer_crm', 'voir_iot'])
                        <button type="button" class="sidebar-section-badge w-100 border-0 d-flex align-items-center justify-content-between text-start"
                                data-bs-toggle="collapse" data-bs-target="#menuReception" aria-expanded="{{ $isReceptionActive ? 'true' : 'false' }}"
                                style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); cursor: pointer;">
                            <span><i class="bi bi-concierge-bell me-2 text-warning"></i>Réception & Clients</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <div class="collapse {{ $isReceptionActive ? 'show' : '' }}" id="menuReception">
                            @can('voir_rack')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reservations.rack') ? 'active' : '' }}" href="{{ route('reservations.rack') }}">
                                    <span class="icon-pill" style="background:#e0e7ff; color:#4338ca;"><i class="bi bi-grid-3x3-gap-fill"></i></span>
                                    <span>Rack Hôtelier</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_checkin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('checkin.form') ? 'active' : '' }}" href="{{ route('checkin.form') }}">
                                    <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-person-plus-fill"></i></span>
                                    <span>Attribution / Check-in</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reservations.index') ? 'active' : '' }}" href="{{ route('reservations.index') }}">
                                    <span class="icon-pill bg-info-subtle text-info"><i class="bi bi-calendar2-check-fill"></i></span>
                                    <span>Réservations Futures</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('public.booking.*') ? 'active' : '' }}"
                                   href="{{ route('public.booking.index', ['hotel' => auth()->user()->hotel_id]) }}" target="_blank">
                                    <span class="icon-pill" style="background:#cffafe; color:#0891b2;"><i class="bi bi-globe2"></i></span>
                                    <span>Site Web (Résa)</span>
                                    <i class="bi bi-box-arrow-up-right small ms-auto opacity-75"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('concierge.lost_found.*') ? 'active' : '' }}" href="{{ route('concierge.lost_found.index') }}">
                                    <span class="icon-pill bg-warning-subtle text-warning-emphasis"><i class="bi bi-bag-check"></i></span>
                                    <span>Objets Trouvés & Bagages</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_crm')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.reminders.*') ? 'active' : '' }}" href="{{ route('admin.reminders.index') }}">
                                    <span class="icon-pill bg-success-subtle text-success"><i class="bi bi-whatsapp"></i></span>
                                    <span>Rappels Arrivées J-1</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('crm.*') ? 'active' : '' }}" href="{{ route('crm.index') }}">
                                    <span class="icon-pill" style="background:#f3e8ff; color:#7e22ce;"><i class="bi bi-person-lines-fill"></i></span>
                                    <span>Fichier Clients & VIP</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}" href="{{ route('companies.index') }}">
                                    <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-building-check"></i></span>
                                    <span>Entreprises & Factures B2B</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('police.register') ? 'active' : '' }}" href="{{ route('police.register') }}">
                                    <span class="icon-pill bg-danger-subtle text-danger"><i class="bi bi-shield-slash"></i></span>
                                    <span>Livre de Police</span>
                                </a>
                            </li>
                            @endcan

                            @can('voir_iot')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('iot.logs.index') ? 'active' : '' }}" href="{{ route('iot.logs.index') }}">
                                    <span class="icon-pill" style="background:#e0e7ff; color:#3730a3;"><i class="bi bi-broadcast-pin"></i></span>
                                    <span>Suivi Cartes RFID</span>
                                </a>
                            </li>
                            @endcan
                        </div>
                        @endcanany

                        <!-- 3. HÉBERGEMENT, MÉNAGE & ÉNERGIE -->
                        @canany(['voir_chambres', 'gerer_menage'])
                        <button type="button" class="sidebar-section-badge w-100 border-0 d-flex align-items-center justify-content-between text-start"
                                data-bs-toggle="collapse" data-bs-target="#menuRooms" aria-expanded="{{ $isRoomsActive ? 'true' : 'false' }}"
                                style="background: linear-gradient(135deg, #0d9488 0%, #0891b2 100%); cursor: pointer;">
                            <span><i class="bi bi-building me-2 text-warning"></i>Hébergement & Ménage</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <div class="collapse {{ $isRoomsActive ? 'show' : '' }}" id="menuRooms">
                            @can('voir_chambres')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('rooms.status') ? 'active' : '' }}" href="{{ route('rooms.status') }}">
                                    <span class="icon-pill" style="background:#ccfbf1; color:#0f766e;"><i class="bi bi-door-closed-fill"></i></span>
                                    <span>État des Chambres</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_menage')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('housekeeping.*') ? 'active' : '' }}" href="{{ route('housekeeping.index') }}">
                                    <span class="icon-pill bg-info-subtle text-info"><i class="bi bi-stars"></i></span>
                                    <span>Gouvernance / Ménage</span>
                                </a>
                            </li>
                            @endcan

                            @can('voir_chambres')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('iot.energy.*') ? 'active' : '' }}" href="{{ route('iot.energy.index') }}">
                                    <span class="icon-pill bg-warning-subtle text-warning-emphasis"><i class="bi bi-lightning-charge"></i></span>
                                    <span>Énergie IoT & Clim</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.directory.*') ? 'active' : '' }}" href="{{ route('room.directory.qrcodes') }}">
                                    <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-qr-code-scan"></i></span>
                                    <span>QR Codes & Room Service</span>
                                </a>
                            </li>
                            @endcan
                        </div>
                        @endcanany

                        <!-- 4. RESTAURATION, ESPACES & SERVICES -->
                        @canany(['gerer_restauration', 'gerer_services', 'gerer_activites', 'gerer_conferences', 'gerer_stock'])
                        <button type="button" class="sidebar-section-badge w-100 border-0 d-flex align-items-center justify-content-between text-start"
                                data-bs-toggle="collapse" data-bs-target="#menuRestau" aria-expanded="{{ $isRestauActive ? 'true' : 'false' }}"
                                style="background: linear-gradient(135deg, #d97706 0%, #ea580c 100%); cursor: pointer;">
                            <span><i class="bi bi-cup-hot-fill me-2 text-white"></i>Restauration & Espaces</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <div class="collapse {{ $isRestauActive ? 'show' : '' }}" id="menuRestau">
                            @can('gerer_restauration')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('orders.create') ? 'active' : '' }}" href="{{ route('orders.create') }}">
                                    <span class="icon-pill bg-warning-subtle text-warning"><i class="bi bi-egg-fried"></i></span>
                                    <span>Prise de Commande</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_conferences')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('conferences.index', 'conferences.create', 'conferences.edit', 'conferences.show') ? 'active' : '' }}" href="{{ route('conferences.index') }}">
                                    <span class="icon-pill" style="background:#e0e7ff; color:#4338ca;"><i class="bi bi-easel2-fill"></i></span>
                                    <span>Salles Réunion & Conférence</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('conferences.planning') ? 'active' : '' }}" href="{{ route('conferences.planning') }}">
                                    <span class="icon-pill bg-success-subtle text-success"><i class="bi bi-calendar3-week"></i></span>
                                    <span>Planning Unifié des Salles</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}" href="{{ route('admin.inquiries.index') }}">
                                    <span class="icon-pill bg-warning-subtle text-warning"><i class="bi bi-mic-fill"></i></span>
                                    <span>Devis Salles & Événements</span>
                                    @if(isset($pendingEventsCount) && $pendingEventsCount > 0)
                                        <span class="badge bg-danger rounded-pill ms-auto">{{ $pendingEventsCount }}</span>
                                    @endif
                                </a>
                            </li>
                            @endcan

                            @can('gerer_services')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('services.index') ? 'active' : '' }}" href="{{ route('services.index') }}">
                                    <span class="icon-pill bg-info-subtle text-info"><i class="bi bi-droplet-half"></i></span>
                                    <span>Pressing & Lavage Auto</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_activites')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}" href="{{ route('activities.index') }}">
                                    <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-water"></i></span>
                                    <span>Activités & Loisirs</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_stock')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}">

                                    <span class="icon-pill" style="background:#ffedd5; color:#c2410c;"><i class="bi bi-box-seam-fill"></i></span>
                                    <span>Stocks & Économat</span>
                                </a>
                            </li>
                            @endcan
                        </div>
                        @endcanany

                        <!-- 5. CULTURE & BILLETTERIE -->
                        @canany(['gerer_billetterie', 'scanner_billets'])
                        <button type="button" class="sidebar-section-badge w-100 border-0 d-flex align-items-center justify-content-between text-start"
                                data-bs-toggle="collapse" data-bs-target="#menuCulture" aria-expanded="{{ $isCultureActive ? 'true' : 'false' }}"
                                style="background: linear-gradient(135deg, #db2777 0%, #9333ea 100%); cursor: pointer;">
                            <span><i class="bi bi-music-note-beamed me-2 text-warning"></i>Culture & Billetterie</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <div class="collapse {{ $isCultureActive ? 'show' : '' }}" id="menuCulture">
                            @can('gerer_billetterie')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('bookings.shows.form') ? 'active' : '' }}" href="{{ route('bookings.shows.form') }}">
                                    <span class="icon-pill bg-danger-subtle text-danger"><i class="bi bi-ticket-perforated-fill"></i></span>
                                    <span>Émettre un Billet</span>
                                </a>
                            </li>
                            @endcan

                            @canany(['gerer_billetterie', 'scanner_billets'])
                            <li class="nav-item">
                                <a class="nav-link {{ Request::routeIs('tickets.scanner') ? 'active' : '' }}" href="{{ route('tickets.scanner') }}">
                                    <span class="icon-pill" style="background:#f3e8ff; color:#7e22ce;"><i class="bi bi-qr-code-scan"></i></span>
                                    <span>Contrôle d'Accès (Scan)</span>
                                </a>
                            </li>
                            @endcanany
                        </div>
                        @endcanany

                        <!-- 6. FINANCE, FNE & COMPTABILITÉ -->
                        @canany(['gerer_encours', 'voir_grand_livre', 'gerer_depenses', 'voir_rapport_z'])
                        <button type="button" class="sidebar-section-badge w-100 border-0 d-flex align-items-center justify-content-between text-start"
                                data-bs-toggle="collapse" data-bs-target="#menuFinance" aria-expanded="{{ $isFinanceActive ? 'true' : 'false' }}"
                                style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); cursor: pointer;">
                            <span><i class="bi bi-cash-stack me-2 text-warning"></i>Finance & FNE (DGI)</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <div class="collapse {{ $isFinanceActive ? 'show' : '' }}" id="menuFinance">
                            @can('gerer_encours')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('billing.index') ? 'active' : '' }}" href="{{ route('billing.index') }}">
                                    <span class="icon-pill bg-success-subtle text-success"><i class="bi bi-calculator-fill"></i></span>
                                    <span>Encours & Factures FNE</span>
                                </a>
                            </li>
                            @endcan

                            @can('voir_grand_livre')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('billing.payments') ? 'active' : '' }}" href="{{ route('billing.payments') }}">
                                    <span class="icon-pill" style="background:#d1fae5; color:#047857;"><i class="bi bi-cash-coin"></i></span>
                                    <span>Grand Livre des Recettes</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_depenses')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
                                    <span class="icon-pill bg-danger-subtle text-danger"><i class="bi bi-wallet2"></i></span>
                                    <span>Dépenses & Petite Caisse</span>
                                </a>
                            </li>
                            @endcan

                            @can('voir_rapport_z')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('billing.daily.close') ? 'active' : '' }}" href="{{ route('billing.daily.close') }}">
                                    <span class="icon-pill" style="background:#ccfbf1; color:#0f766e;"><i class="bi bi-safe2-fill"></i></span>
                                    <span>Clôture Caisse (Rapport Z)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('billing.tax.report') ? 'active' : '' }}" href="{{ route('billing.tax.report') }}">
                                    <span class="icon-pill bg-success-subtle text-success"><i class="bi bi-bank2"></i></span>
                                    <span>Déclaration Fiscale DGI</span>
                                </a>
                            </li>
                            @endcan
                        </div>
                        @endcanany

                        <!-- 7. ADMINISTRATION, RH & CONFIGURATION HÔTEL -->
                        @canany(['gerer_rh', 'configurer_salles'])
                        <button type="button" class="sidebar-section-badge w-100 border-0 d-flex align-items-center justify-content-between text-start"
                                data-bs-toggle="collapse" data-bs-target="#menuAdmin" aria-expanded="{{ $isAdminActive ? 'true' : 'false' }}"
                                style="background: linear-gradient(135deg, #1e293b 0%, #475569 100%); cursor: pointer;">
                            <span><i class="bi bi-gear-fill me-2 text-info"></i>Administration & RH</span>
                            <i class="bi bi-chevron-down small"></i>
                        </button>
                        <div class="collapse {{ $isAdminActive ? 'show' : '' }}" id="menuAdmin">
                            @can('gerer_rh')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hr.index') ? 'active' : '' }}" href="{{ route('hr.index') }}">
                                    <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-people-fill"></i></span>
                                    <span>Planning & Pointage</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hr.payroll.*') ? 'active' : '' }}" href="{{ route('hr.payroll.index') }}">
                                    <span class="icon-pill bg-success-subtle text-success"><i class="bi bi-cash-coin"></i></span>
                                    <span>RH, Avances & Paie</span>
                                </a>
                            </li>
                            @endcan

                            @can('configurer_salles')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.rooms.create') ? 'active' : '' }}" href="{{ route('admin.rooms.create') }}">
                                    <span class="icon-pill bg-info-subtle text-info"><i class="bi bi-door-open"></i></span>
                                    <span>Paramétrage Chambres</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pricing.yield.*') ? 'active' : '' }}" href="{{ route('pricing.yield.index') }}">
                                    <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-graph-up-arrow"></i></span>
                                    <span>Tarification Dynamique</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.menu.create') ? 'active' : '' }}" href="{{ route('admin.menu.create') }}">
                                    <span class="icon-pill bg-warning-subtle text-warning"><i class="bi bi-journal-text"></i></span>
                                    <span>Carte & Menu Restau</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.shows.index') ? 'active' : '' }}" href="{{ route('admin.shows.index') }}">
                                    <span class="icon-pill" style="background:#fce7f3; color:#be185d;"><i class="bi bi-building-fill"></i></span>
                                    <span>Salles de Spectacle</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.events.index') ? 'active' : '' }}" href="{{ route('admin.events.index') }}">
                                    <span class="icon-pill bg-danger-subtle text-danger"><i class="bi bi-calendar-event-fill"></i></span>
                                    <span>Grilles & Concerts</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}">
                                    <span class="icon-pill" style="background:#cffafe; color:#0891b2;"><i class="bi bi-images"></i></span>
                                    <span>Galerie & Album Hôtel</span>
                                </a>
                            </li>
                            @endcan

                            @role('admin')
                            @php
                                $pendingResetsCount = \App\Models\User::where('hotel_id', auth()->user()->hotel_id)
                                    ->where('password_reset_requested', true)
                                    ->count();
                            @endphp
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">
                                    <span class="icon-pill bg-success-subtle text-success"><i class="bi bi-sliders"></i></span>
                                    <span>Paramètres Hôtel & FNE</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                    <span class="icon-pill bg-primary-subtle text-primary"><i class="bi bi-person-badge-fill"></i></span>
                                    <span>Personnel & Matricules</span>
                                    @if($pendingResetsCount > 0)
                                        <span class="badge bg-danger rounded-pill ms-auto shadow-sm" title="{{ $pendingResetsCount }} demande(s) de réinitialisation">
                                            {{ $pendingResetsCount }}
                                        </span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.security.*') ? 'active' : '' }}" href="{{ route('admin.security.index') }}">
                                    <span class="icon-pill bg-warning-subtle text-warning"><i class="bi bi-shield-lock-fill"></i></span>
                                    <span>Sécurité & Habilitations</span>
                                    @if($pendingResetsCount > 0)
                                        <span class="badge bg-danger rounded-pill ms-auto shadow-sm">!</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}" href="{{ route('admin.audit.logs') }}">
                                    <span class="icon-pill bg-danger-subtle text-danger"><i class="bi bi-activity"></i></span>
                                    <span>Journal d'Audit</span>
                                </a>
                            </li>
                            @endrole
                        </div>
                        @endcanany
                    @endif

                    <!-- MON MOT DE PASSE & DÉCONNEXION SÉCURISÉE -->
                    <li class="nav-item mt-4 border-top pt-3 px-1">
                        <a class="nav-link fw-bold rounded-3 justify-content-center text-dark shadow-sm mb-2 {{ request()->routeIs('password.change.form') ? 'active' : '' }}"
                           style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);"
                           href="{{ route('password.change.form') }}">
                            <i class="bi bi-key-fill fs-5 me-2"></i>
                            <span>Mon Mot de Passe</span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" id="logout-form" class="d-none">
                            @csrf
                        </form>
                        <a class="nav-link fw-bold rounded-3 justify-content-center text-white shadow-sm"
                           style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);"
                           href="#"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-left fs-5 me-2"></i>
                            <span>Déconnexion</span>
                        </a>
                    </li>

                </ul>
            </div>


        </nav>



            <!-- ZONE PRINCIPALE : Injection dynamique des vues de l'application -->
            <!-- ZONE PRINCIPALE : Injection dynamique des vues de l'application -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                @if(session('superadmin_impersonator_id'))
                    <div class="alert alert-danger d-flex flex-wrap justify-content-between align-items-center rounded-4 shadow-sm border-0 mb-3 py-2 px-3 d-print-none">
                        <div class="small fw-bold">
                            <i class="bi bi-headset me-2"></i>MODE ASSISTANCE SUPER-ADMIN ACTIF — Vous intervenez actuellement sur : <span class="text-decoration-underline">{{ session('impersonated_hotel_name') }}</span>
                        </div>
                        <form action="{{ route('superadmin.leave_impersonate') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold">
                                <i class="bi bi-box-arrow-left me-1"></i> Quitter et revenir au Super-Admin
                            </button>
                        </form>
                    </div>
                @endif
                <div class="main-card-container">
                    @yield('content')
                </div>

                <footer class="text-center text-muted small mt-4 pb-2 d-print-none">
                    <strong>{{ $hotelSetting?->hotel_name ?? \App\Models\HotelSetting::current()->hotel_name ?? 'Hotel Manager Resort' }}</strong> • Système de Gestion Hôtelière, Restauration, Billetterie & Sécurité IoT
                </footer>

            </main>
        </div>
    </div>

</body>
</html>
