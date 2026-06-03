<nav class="shadow-lg sb-topnav navbar navbar-expand navbar-dark" style="background: linear-gradient(90deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3" href="{{ route('directeur.dashboard') }}" style="transition: all 0.3s ease;">
        <i class="fas fa-shipping-fast me-2" style="color: #ffd078;"></i>
        <span style="font-weight: 600;">YONEMAKO</span>
    </a>

    <!-- Sidebar Toggle-->
    <button class="order-1 btn btn-link btn-sm order-lg-0 me-4 me-lg-0" id="sidebarToggle" style="color: #ffd078; transition: all 0.3s ease;">
        <i class="fas fa-bars"></i>
    </button>

    {{-- Date du jour --}}
    <div class="ms-auto d-flex align-items-center">
        <div class="text-white navbar-text" style="background: rgba(255, 255, 255, 0.1); padding: 6px 12px; border-radius: 20px;">
            <i class="fas fa-calendar-alt me-1" style="color: #ffd078;"></i>
            <span style="font-weight: 500;">{{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    <!-- Right side - Dropdown utilisateur -->
    <ul class="navbar-nav ms-auto me-3 me-lg-4">
        {{-- NOTIFICATIONS D'INCIDENTS --}}
        @php
            $incidentsEnAttente = \App\Models\Incident::where('statut', 'EN_ATTENTE')->count();
        @endphp
        <li class="nav-item dropdown me-2">
            <a class="nav-link dropdown-toggle position-relative" href="#" id="notificationsDropdown"
               role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white;">
                <i class="fas fa-bell" style="color: #ffd078;"></i>
                @if($incidentsEnAttente > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ $incidentsEnAttente }}
                        <span class="visually-hidden">Alertes</span>
                    </span>
                @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown"
                style="width: 350px; max-height: 400px; overflow-y: auto; background: #2c1a0a; border: 1px solid #ffd078;">
                <li class="dropdown-header bg-light py-2" style="background: #ffd078; color: #2c1a0a;">
                    <strong><i class="fas fa-bell me-1"></i>Notifications</strong>
                </li>
                @php
                    $notificationsRecentes = \App\Models\Incident::where('statut', 'EN_ATTENTE')
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                @forelse($notificationsRecentes as $notification)
                    <li>
                        <a class="dropdown-item" href="{{ route('directeur.incidents.show', $notification) }}"
                           style="color: white; border-bottom: 1px solid rgba(255, 208, 120, 0.2); white-space: normal;">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-danger mt-1"></i>
                                </div>
                                <div class="flex-grow-1 ms-2">
                                    <small class="fw-bold d-block">Nouvel incident signalé</small>
                                    <small class="text-muted d-block text-truncate" style="max-width: 200px;">{{ Str::limit($notification->motif, 50) }}</small>
                                    <small class="text-muted d-block mt-1">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="text-center py-3 text-muted">
                        <i class="fas fa-bell-slash fa-2x mb-2 d-block"></i>
                        Aucune notification
                    </li>
                @endforelse
                <li class="dropdown-footer text-center py-2">
                    <a href="{{ route('directeur.incidents.index') }}" class="small text-decoration-none" style="color: #ffd078;">
                        Voir tous les incidents
                    </a>
                </li>
            </ul>
        </li>

        {{-- Menu utilisateur --}}
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" id="navbarDropdown" href="#"
               role="button" data-bs-toggle="dropdown" aria-expanded="false" style="transition: all 0.3s ease;">
                <div class="rounded-circle" style="width: 32px; height: 32px; background: #ffd078; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user fa-sm" style="color: #2c1a0a;"></i>
                </div>
                <span class="d-none d-md-inline">{{ Auth::user()->prenom ?? 'Directeur' }} {{ Auth::user()->nom ?? '' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" style="background: #2c1a0a; border: 1px solid #ffd078; border-top: 3px solid #ffd078; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                <li>
                    <a class="dropdown-item" href="{{ route('directeur.profil.edit') }}" style="color: #fff; background: transparent; transition: all 0.2s ease; padding: 10px 20px;">
                        <i class="fas fa-user fa-fw me-2" style="color: #ffd078;"></i>
                        Mon profil
                    </a>
                </li>
                <li><hr class="dropdown-divider" style="border-color: #ffd078; opacity: 0.3;"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('logout') }}" style="color: #fff; background: transparent; transition: all 0.2s ease; padding: 10px 20px;">
                        <i class="fas fa-power-off fa-fw me-2" style="color: #ffd078;"></i>
                        Déconnexion
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>

<style>
    /* Reset et corrections */
    .navbar-nav {
        display: flex;
        align-items: center;
        flex-direction: row;
    }

    .nav-item {
        list-style: none;
    }

    .dropdown-menu {
        position: absolute;
        z-index: 1000;
    }

    /* Animation pour le brand */
    .navbar-brand {
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        transform: translateX(5px);
        text-shadow: 0 0 10px rgba(255, 208, 120, 0.5);
    }

    /* Animation pour le toggle button */
    #sidebarToggle {
        transition: all 0.3s ease;
    }

    #sidebarToggle:hover {
        transform: rotate(90deg);
        color: #ffd078 !important;
    }

    /* Animation pour l'avatar utilisateur */
    .nav-link .rounded-circle {
        transition: all 0.3s ease;
    }

    .nav-link:hover .rounded-circle {
        transform: scale(1.1);
        box-shadow: 0 0 10px rgba(255, 208, 120, 0.5);
    }

    /* Style des items du dropdown */
    .dropdown-item {
        transition: all 0.2s ease;
        padding: 8px 20px;
        font-size: 14px;
        white-space: nowrap;
    }

    .dropdown-item:hover {
        background: linear-gradient(90deg, #4a2c14 0%, #ffd078 100%);
        color: #2c1a0a !important;
        padding-left: 25px;
    }

    .dropdown-item:hover i {
        color: #2c1a0a !important;
        transform: scale(1.1);
    }

    /* Animation de la date */
    .navbar-text {
        transition: all 0.3s ease;
    }

    .navbar-text:hover {
        background: rgba(255, 208, 120, 0.2) !important;
        transform: translateY(-2px);
    }

    /* Animation du dropdown */
    .dropdown-menu {
        animation: fadeInDown 0.2s ease;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Animation de pulsation pour l'icône utilisateur */
    @keyframes userPulse {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(255, 208, 120, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(255, 208, 120, 0);
        }
    }

    .nav-link .rounded-circle {
        animation: userPulse 2s infinite;
    }

    .nav-link:hover .rounded-circle {
        animation: none;
    }

    /* Effet de brillance au survol */
    .navbar-brand i {
        transition: all 0.2s ease;
    }

    .navbar-brand:hover i {
        transform: scale(1.1);
        text-shadow: 0 0 5px rgba(255, 208, 120, 0.8);
    }

    /* Flèche du dropdown personnalisée */
    .dropdown-toggle::after {
        color: #ffd078;
        transition: transform 0.2s ease;
    }

    .dropdown-toggle:hover::after {
        transform: translateY(2px);
    }

    /* Positionnement correct du dropdown de notification */
    .dropdown-menu-end {
        right: 0;
        left: auto;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .navbar-brand span {
            font-size: 14px;
        }

        .navbar-text {
            font-size: 10px;
            padding: 4px 8px !important;
        }

        .navbar-text i {
            font-size: 10px;
        }

        .dropdown-toggle span {
            display: none;
        }

        .dropdown-menu {
            position: absolute;
            right: 0;
            left: auto;
        }
    }
</style>

<script>
    // Gestion manuelle du dropdown (alternative si Bootstrap ne fonctionne pas)
    document.addEventListener('DOMContentLoaded', function() {
        // Pour le dropdown utilisateur
        const dropdownToggle = document.querySelector('#navbarDropdown');
        const dropdownMenu = document.querySelector('.dropdown-menu:not([aria-labelledby="notificationsDropdown"])');

        if (dropdownToggle && dropdownMenu && typeof bootstrap === 'undefined') {
            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });

            document.addEventListener('click', function(e) {
                if (!dropdownToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.remove('show');
                }
            });
        }

        // Pour le dropdown des notifications
        const notifToggle = document.querySelector('#notificationsDropdown');
        const notifMenu = document.querySelector('[aria-labelledby="notificationsDropdown"]');

        if (notifToggle && notifMenu && typeof bootstrap === 'undefined') {
            notifToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                notifMenu.classList.toggle('show');
            });

            document.addEventListener('click', function(e) {
                if (!notifToggle.contains(e.target) && !notifMenu.contains(e.target)) {
                    notifMenu.classList.remove('show');
                }
            });
        }
    });
</script>
