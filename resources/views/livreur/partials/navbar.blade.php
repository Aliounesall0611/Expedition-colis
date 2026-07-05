<nav class="shadow-lg sb-topnav navbar navbar-expand navbar-dark" style="background: linear-gradient(90deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3" href="{{ route('livreur.dashboard') }}" style="transition: all 0.3s ease;">
        <i class="fas fa-shipping-fast me-2" style="color: #ffd078;"></i>
        <span style="font-weight: 600;">YONEMAKO</span>
        <small style="font-size: 0.7rem; opacity: 0.8;">| Livreur</small>
    </a>

    <!-- Sidebar Toggle-->
    <button class="order-1 btn btn-link btn-sm order-lg-0 me-4 me-lg-0" id="sidebarToggle" style="color: #ffd078; transition: all 0.3s ease;">
        <i class="fas fa-bars"></i>
    </button>

    {{-- Date du jour centrée --}}
    <div class="d-flex justify-content-center flex-grow-1">
        <div class="text-white navbar-text" style="background: rgba(255, 255, 255, 0.1); padding: 6px 12px; border-radius: 20px;">
            <i class="fas fa-calendar-alt me-1" style="color: #ffd078;"></i>
            <span style="font-weight: 500;">{{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    <!-- Dropdown Utilisateur -->
    <div class="dropdown me-3 ms-2">
        <button class="btn btn-link dropdown-toggle text-white text-decoration-none d-flex align-items-center gap-2"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                style="transition: all 0.2s ease; padding: 5px 10px; border-radius: 8px;">
            <div class="rounded-circle"
                 style="width: 32px; height: 32px; background: #ffd078; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user fa-sm" style="color: #2c1a0a;"></i>
            </div>
            <span>{{ Auth::user()->prenom ?? 'Livreur' }} {{ Auth::user()->nom ?? '' }}</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end"
            style="background: #2c1a0a;
                   border: 1px solid #ffd078;
                   border-top: 3px solid #ffd078;
                   border-radius: 8px;
                   box-shadow: 0 5px 15px rgba(0,0,0,0.3);
                   padding: 8px 0;
                   min-width: 180px;">
            <li>
                <a class="dropdown-item" href="{{ route('livreur.profil.edit') }}"
                   style="color: #fff;
                          background: transparent;
                          transition: all 0.2s ease;
                          padding: 10px 20px;
                          font-size: 14px;">
                    <i class="fas fa-user me-2" style="color: #ffd078; width: 18px;"></i>
                    Mon profil
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('livreur.livraisons.du_jour') }}"
                   style="color: #fff;
                          background: transparent;
                          transition: all 0.2s ease;
                          padding: 10px 20px;
                          font-size: 14px;">
                    <i class="fas fa-truck me-2" style="color: #ffd078; width: 18px;"></i>
                    Mes livraisons
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('livreur.statistiques') }}"
                   style="color: #fff;
                          background: transparent;
                          transition: all 0.2s ease;
                          padding: 10px 20px;
                          font-size: 14px;">
                    <i class="fas fa-chart-bar me-2" style="color: #ffd078; width: 18px;"></i>
                    Mes statistiques
                </a>
            </li>
            <li>
                <hr class="dropdown-divider" style="border-color: #ffd078; opacity: 0.2; margin: 5px 0;">
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('logout') }}"
                   style="color: #fff;
                          background: transparent;
                          transition: all 0.2s ease;
                          padding: 10px 20px;
                          font-size: 14px;">
                    <i class="fas fa-power-off fa-fw me-2" style="color: #ffd078; width: 18px;"></i>
                    Déconnexion
                </a>
            </li>
        </ul>
    </div>
</nav>

<style>
    /* Effet au survol des items */
    .dropdown-item:hover {
        background: linear-gradient(90deg, #4a2c14 0%, #ffd078 100%) !important;
        color: #2c1a0a !important;
        padding-left: 25px !important;
    }

    .dropdown-item:hover i {
        color: #2c1a0a !important;
        transform: scale(1.1);
    }

    /* Animation du dropdown */
    .dropdown-menu {
        animation: slideDown 0.2s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Style de base */
    .navbar-brand {
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        transform: translateX(3px);
        opacity: 0.9;
    }

    .navbar-brand i {
        transition: all 0.2s ease;
    }

    .navbar-brand:hover i {
        transform: scale(1.1);
        text-shadow: 0 0 5px rgba(255, 208, 120, 0.8);
    }

    /* Sidebar toggle */
    #sidebarToggle {
        transition: all 0.3s ease;
        color: white;
    }

    #sidebarToggle:hover {
        transform: rotate(90deg);
        color: #ffd078 !important;
    }

    /* Dropdown button */
    .dropdown-toggle {
        transition: all 0.2s ease;
        padding: 5px 10px;
        border-radius: 8px;
    }

    .dropdown-toggle:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .dropdown-toggle::after {
        margin-left: 8px;
        color: #ffd078;
        transition: transform 0.2s ease;
    }

    .dropdown-toggle:hover::after {
        transform: translateY(2px);
    }

    /* Avatar */
    .rounded-circle {
        transition: all 0.2s ease;
    }

    .dropdown-toggle:hover .rounded-circle {
        transform: scale(1.05);
        box-shadow: 0 0 8px rgba(255, 208, 120, 0.5);
    }

    /* Animation de la date */
    .navbar-text {
        transition: all 0.3s ease;
    }

    .navbar-text:hover {
        background: rgba(255, 208, 120, 0.2) !important;
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .navbar-brand span {
            font-size: 14px;
        }

        .navbar-brand small {
            display: none;
        }

        .dropdown-toggle span {
            display: none;
        }

        .navbar-text {
            font-size: 10px;
            padding: 4px 8px !important;
        }

        .navbar-text i {
            font-size: 10px;
        }

        .dropdown-menu {
            min-width: 160px !important;
        }

        .dropdown-menu .dropdown-item {
            font-size: 12px;
            padding: 8px 12px;
        }
    }
</style>
