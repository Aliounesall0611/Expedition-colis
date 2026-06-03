<nav class="shadow-lg sb-topnav navbar navbar-expand navbar-dark" style="background: linear-gradient(90deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3" href="{{ route('livreur.dashboard') }}" style="transition: all 0.3s ease;">
        <i class="fas fa-shipping-fast me-2" style="color: #ffd078;"></i>
        <span style="font-weight: 600;">YONEMAKO</span>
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

    <!-- Right side - Dropdown utilisateur -->
    <ul class="navbar-nav ms-auto me-3 me-lg-4">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" id="navbarDropdown" href="#" role="button"
               data-bs-toggle="dropdown" aria-expanded="false" style="transition: all 0.3s ease;">
                <div class="rounded-circle" style="width: 32px; height: 32px; background: #ffd078; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user fa-sm" style="color: #2c1a0a;"></i>
                </div>
                <span class="d-none d-md-inline">{{ Auth::user()->prenom ?? 'Livreur' }} {{ Auth::user()->nom ?? '' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" style="background: #2c1a0a; border: 1px solid #ffd078; border-top: 3px solid #ffd078; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                <li>
                    <a class="dropdown-item" href="{{ route('livreur.profil.edit') }}" style="color: #fff; background: transparent; transition: all 0.2s ease; padding: 10px 20px;">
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

    /* Centrage de la date */
    .flex-grow-1 {
        flex: 1 1 auto;
    }

    .justify-content-center {
        justify-content: center !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .navbar-brand span {
            font-size: 14px;
        }

        .navbar-brand small {
            display: none;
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
    }
</style>

<script>
    // Gestion manuelle du dropdown (alternative si Bootstrap ne fonctionne pas)
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownToggle = document.querySelector('#navbarDropdown');
        const dropdownMenu = document.querySelector('.dropdown-menu');

        if (dropdownToggle && dropdownMenu && typeof bootstrap === 'undefined') {
            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                dropdownMenu.classList.toggle('show');
            });

            // Fermer le menu en cliquant ailleurs
            document.addEventListener('click', function(e) {
                if (!dropdownToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.remove('show');
                }
            });
        }
    });
</script>
