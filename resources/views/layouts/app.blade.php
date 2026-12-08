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
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar collapse border-end">
                    <div class="pt-2">
                        <ul class="nav flex-column mb-4 px-2">

                            <!-- 1. PILOTAGE -->

                            @can('voir_dashboard')
                            <li class="nav-item mb-2">
                                <a class="nav-link {{ Request::is('/') ? 'active fw-bold text-primary' : '' }}" href="{{ url('/') }}">
                                    <i class="bi bi-speedometer2 text-primary fs-5 me-2"></i>
                                    <span>Tableau de bord</span>
                                </a>
                            </li>
                            @endcan


                            <!-- DEVIS SALLES & ÉVÉNEMENTS (Site Web) -->
                            @php
                                $pendingEventsCount = \Illuminate\Support\Facades\DB::table('event_inquiries')->where('status', 'pending')->count();
                            @endphp
                            <li class="nav-item mb-2">
                                <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.inquiries.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.inquiries.index') }}">
                                    <i class="bi bi-mic-fill text-warning me-2"></i>
                                    <span>Devis Salles & Événements</span>
                                    @if($pendingEventsCount > 0)
                                        <span class="badge bg-danger rounded-pill ms-auto">{{ $pendingEventsCount }}</span>
                                    @endif
                                </a>
                            </li>

                            <!-- 2. RÉCEPTION & CLIENTS (FRONT-OFFICE) -->
                            @canany(['voir_rack', 'gerer_checkin', 'gerer_crm', 'voir_iot'])
                            <h6 class="sidebar-heading d-flex align-items-center bg-light-indigo mt-2">
                                <i class="bi bi-concierge-bell me-2"></i><span>Réception & Clients</span>
                            </h6>

                            @can('voir_rack')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reservations.rack') ? 'active fw-bold text-primary' : '' }}" href="{{ route('reservations.rack') }}">
                                    <i class="bi bi-grid-3x3-gap-fill text-indigo me-2"></i>
                                    <span>Rack Hôtelier</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_checkin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('checkin.form') ? 'active fw-bold text-primary' : '' }}" href="{{ route('checkin.form') }}">
                                    <i class="bi bi-person-plus-fill text-primary me-2"></i>
                                    <span>Attribution / Check-in</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reservations.index') ? 'active fw-bold text-primary' : '' }}" href="{{ route('reservations.index') }}">
                                    <i class="bi bi-calendar2-check-fill text-primary me-2"></i>
                                    <span>Réservations Futures</span>
                                </a>
                            </li>
                            @endcan
                            @can('gerer_checkin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('public.booking.*') ? 'active fw-bold text-primary' : '' }}"
                                href="{{ route('public.booking.index') }}"
                                target="_blank"
                                title="Ouvrir la page publique de réservation client">
                                    <i class="bi bi-globe2 text-info me-2"></i>
                                    <span>Site Web (Résa en ligne)</span>
                                    <i class="bi bi-box-arrow-up-right small ms-auto text-muted"></i>
                                </a>
                            </li>
                            @endcan


                            @can('gerer_crm')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('crm.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('crm.index') }}">
                                    <i class="bi bi-person-lines-fill text-primary me-2"></i>
                                    <span>Fichier Clients & VIP</span>
                                </a>
                            </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reminders.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.reminders.index') }}">
                            <i class="bi bi-whatsapp text-success me-2"></i>
                            <span>Rappels Arrivées J-1</span>
                        </a>
                    </li>
                            @endcan

                            @can('voir_iot')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('iot.logs.index') ? 'active fw-bold text-primary' : '' }}" href="{{ route('iot.logs.index') }}">
                                    <i class="bi bi-broadcast-pin text-indigo me-2"></i>
                                    <span>Suivi des Cartes RFID</span>
                                </a>
                            </li>
                            @endcan
                            @endcanany

                            <!-- 3. HÉBERGEMENT & GOUVERNANCE -->
                            @canany(['voir_chambres', 'gerer_menage'])
                            <h6 class="sidebar-heading d-flex align-items-center bg-light-indigo mt-3">
                                <i class="bi bi-building me-2"></i><span>Hébergement & Ménage</span>
                            </h6>

                            @can('voir_chambres')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('rooms.status') ? 'active fw-bold text-primary' : '' }}" href="{{ route('rooms.status') }}">
                                    <i class="bi bi-door-closed-fill text-teal me-2"></i>
                                    <span>État des Chambres</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_menage')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('housekeeping.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('housekeeping.index') }}">
                                    <i class="bi bi-stars text-primary me-2"></i>
                                    <span>Gouvernance / Ménage</span>
                                </a>
                            </li>
                            @endcan

                            @can('voir_chambres')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('room.directory.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('room.directory.qrcodes') }}">
                                    <i class="bi bi-qr-code-scan text-primary me-2"></i>
                                    <span>QR Codes & Room Service</span>
                                </a>
                            </li>
                            @endcan
                            @endcanany

                            <!-- 4. RESTAURATION, SERVICES & STOCKS -->
                            @canany(['gerer_restauration', 'gerer_services', 'gerer_activites', 'gerer_stock'])
                            <h6 class="sidebar-heading d-flex align-items-center bg-light-amber mt-3">
                                <i class="bi bi-cup-hot-fill me-2"></i><span>Restauration & Extras</span>
                            </h6>

                            @can('gerer_restauration')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('orders.create') ? 'active fw-bold text-primary' : '' }}" href="{{ route('orders.create') }}">
                                    <i class="bi bi-egg-fried text-warning me-2"></i>
                                    <span>Prise de Commande</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_services')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('services.index') ? 'active fw-bold text-primary' : '' }}" href="{{ route('services.index') }}">
                                    <i class="bi bi-droplet-half text-info me-2"></i>
                                    <span>Pressing & Lavage Auto</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_activites')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('activities.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('activities.index') }}">
                                    <i class="bi bi-water text-primary me-2"></i>
                                    <span>Activités & Loisirs</span>
                                </a>
                            </li>
                            @endcan
                            @can('gerer_conferences')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('conferences.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('conferences.index') }}">
                                    <i class="bi bi-easel2-fill text-indigo me-2"></i>
                                    <span>Salles de Reunion & Conférence</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('conferences.planning') ? 'active fw-bold text-primary' : '' }}" href="{{ route('conferences.planning') }}">
                                    <i class="bi bi-calendar3-week text-success me-2"></i>
                                    <span>Planning Unifié des Salles</span>
                                </a>
                            </li>
                            @endcan
                            @can('gerer_stock')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('stock.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('stock.index') }}">
                                    <i class="bi bi-box-seam-fill text-primary me-2"></i>
                                    <span>Stocks & Économat</span>
                                </a>
                            </li>
                            @endcan
                            @endcanany

                            <!-- 5. CULTURE & BILLETTERIE -->
                            @can('gerer_billetterie')
                            <h6 class="sidebar-heading d-flex align-items-center bg-light-pink mt-3">
                                <i class="bi bi-music-note-beamed me-2"></i><span>Culture & Billetterie</span>
                            </h6>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('bookings.shows.form') ? 'active fw-bold text-primary' : '' }}" href="{{ route('bookings.shows.form') }}">
                                    <i class="bi bi-ticket-perforated-fill text-danger me-2"></i>
                                    <span>Émettre un Billet</span>
                                </a>
                            </li>

                            <li class="nav-item mb-2">
                                <a class="nav-link {{ Request::routeIs('tickets.scanner') ? 'active' : '' }}" href="{{ route('tickets.scanner') }}">
                                    <i class="bi bi-qr-code-scan text-indigo"></i>
                                    <span>Contrôle d'Accès (Scan)</span>
                                </a>
                            </li>
                            @endcan

                            <!-- 6. FINANCE & COMPTABILITÉ -->
                            @canany(['gerer_encours', 'voir_grand_livre', 'gerer_depenses', 'voir_rapport_z'])
                            <h6 class="sidebar-heading d-flex align-items-center bg-light-emerald mt-3">
                                <i class="bi bi-cash-stack me-2"></i><span>Finance & Comptabilité</span>
                            </h6>

                            @can('gerer_encours')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('billing.index') ? 'active fw-bold text-primary' : '' }}" href="{{ route('billing.index') }}">
                                    <i class="bi bi-calculator-fill text-success me-2"></i>
                                    <span>Encours & Factures</span>
                                </a>
                            </li>
                            @endcan

                            @can('voir_grand_livre')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('billing.payments') ? 'active fw-bold text-primary' : '' }}" href="{{ route('billing.payments') }}">
                                    <i class="bi bi-cash-coin text-emerald me-2"></i>
                                    <span>Grand Livre des Recettes</span>
                                </a>
                            </li>
                            @endcan

                            @can('gerer_depenses')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active fw-bold text-danger' : '' }}" href="{{ route('expenses.index') }}">
                                    <i class="bi bi-wallet2 text-danger me-2"></i>
                                    <span>Dépenses & Petite Caisse</span>
                                </a>
                            </li>
                            @endcan

                            @can('voir_rapport_z')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('billing.daily.close') ? 'active fw-bold text-primary' : '' }}" href="{{ route('billing.daily.close') }}">
                                    <i class="bi bi-safe2-fill text-teal me-2"></i>
                                    <span>Clôture Caisse (Rapport Z)</span>
                                </a>
                            </li>
                            @endcan
                            @endcanany

                            <!-- 7. RESSOURCES HUMAINES & ADMINISTRATION -->
                            @canany(['gerer_rh', 'configurer_salles'])
                            <h6 class="sidebar-heading d-flex align-items-center bg-light-slate mt-3">
                                <i class="bi bi-gear-fill me-2"></i><span>Administration & RH</span>
                            </h6>

                            @can('gerer_rh')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('hr.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('hr.index') }}">
                                    <i class="bi bi-people-fill text-primary me-2"></i>
                                    <span>Planning RH & Pointage</span>
                                </a>
                            </li>
                            @endcan

                                                       @can('configurer_salles')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.rooms.create') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.rooms.create') }}">
                                    <i class="bi bi-door-open text-primary me-2"></i>
                                    <span>Paramétrage Chambres</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.gallery.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.gallery.index') }}">
                                    <i class="bi bi-images text-info me-2"></i>
                                    <span>Galerie & Album Hôtel</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.menu.create') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.menu.create') }}">
                                    <i class="bi bi-journal-text text-primary me-2"></i>
                                    <span>Carte & Menu Restau</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.shows.index') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.shows.index') }}">
                                    <i class="bi bi-building-fill text-primary me-2"></i>
                                    <span>Salles de Spectacle</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.events.index') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.events.index') }}">
                                    <i class="bi bi-calendar-event-fill text-orange me-2"></i>
                                    <span>Grilles & Concerts</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.users.index') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.users.index') }}">
                                    <i class="bi bi-shield-lock-fill text-indigo me-2"></i>
                                    <span>Utilisateurs & Rôles</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('settings.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('settings.edit') }}">
                                    <i class="bi bi-qr-code-scan text-success me-2"></i>
                                    <span>Paramètres Hôtel & FNE</span>
                                </a>
                            </li>

                            @role('admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.security.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.security.index') }}">
                                    <i class="bi bi-shield-lock-fill text-warning me-2"></i>
                                    <span>Sécurité & Rôles</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.audit.*') ? 'active fw-bold text-primary' : '' }}" href="{{ route('admin.audit.logs') }}">
                                    <i class="bi bi-activity text-danger me-2"></i>
                                    <span>Journal d'Audit</span>
                                </a>
                            </li>
                            @endrole
                            @endcan
                            @endcanany

                            <!-- Déconnexion sécurisée -->
                            <li class="nav-item mt-4 border-top pt-3 px-1">
                                <form action="{{ route('logout') }}" method="POST" id="logout-form" class="d-none">
                                    @csrf
                                </form>
                                <a class="nav-link fw-bold rounded-3 bg-light-danger text-danger d-flex align-items-center justify-content-center" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-left fs-5 me-2"></i>
                                    <span>Déconnexion</span>
                                </a>
                            </li>
                        </ul>
                    </div>
            </nav>

            <!-- ZONE PRINCIPALE : Injection dynamique des vues de l'application -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="main-card-container">
                    @yield('content')
                </div>

                <footer class="text-center text-muted small mt-4 pb-2 d-print-none">
                    <strong>{{ $hotelSetting?->hotel_name ?? 'Hotel Manager Resort' }}</strong> • Système de Gestion Hôtelière, Restauration, Billetterie & Sécurité IoT
                </footer>
            </main>
        </div>
    </div>

</body>
</html>
