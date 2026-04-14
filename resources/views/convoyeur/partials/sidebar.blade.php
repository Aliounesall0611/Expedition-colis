<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                {{-- Section identité --}}
                <div class="sb-sidenav-menu-heading">Convoyeur</div>
                <a class="nav-link" href="{{ route('convoyeur.dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Tableau de bord
                </a>

                {{-- Feuilles de route --}}
                <div class="sb-sidenav-menu-heading">Feuilles de route</div>
                <a class="nav-link" href="{{ route('convoyeur.feuilles.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-road"></i></div>
                    Mes feuilles de route
                </a>

                {{-- (Optionnel) Colis des feuilles de route --}}
                {{-- <a class="nav-link" href="{{ route('convoyeur.colis.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div>
                    Colis de mes sacs
                </a> --}}
            </div>
        </div>

        <div class="mb-4 d-flex justify-content-between align-items-center">
            @auth
                <h6 class="mt-4 px-3">
                    Bienvenue, {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
                </h6>
            @endauth
        </div>
    </nav>
</div>
