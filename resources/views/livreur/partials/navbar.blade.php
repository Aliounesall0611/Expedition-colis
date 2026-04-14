<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3" href="{{ route('livreur.dashboard') }}">
        <i class="fas fa-motorcycle me-2"></i>
        YONEMAKO - Livreur
    </a>

    <!-- Sidebar Toggle-->
    <button class="order-1 btn btn-link btn-sm order-lg-0 me-4 me-lg-0" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    {{-- Date du jour --}}
    <span class="navbar-text text-white ms-auto me-3">
        <i class="fas fa-calendar-alt me-1"></i>
        {{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('d F Y') }}
    </span>

    <!--Right side -->
    <ul class="navbar-nav ms-auto me-3 me-lg-4">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user fa-fw"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li>
                    <a class="dropdown-item" href="{{ route('livreur.profil.edit') }}">
                        <i class="fas fa-user fa-fw"></i> Profil
                    </a>
                </li>
                <li><hr class="dropdown-divider" /></li>
                <li>
                    <a class="dropdown-item" href="{{ route('logout') }}">
                        <i class="fas fa-sign-out-alt fa-fw"></i> Logout
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
