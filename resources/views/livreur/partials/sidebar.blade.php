<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">

                {{-- Tableau de bord --}}
                <div class="sb-sidenav-menu-heading">Tableau de bord</div>
                <a class="nav-link" href="{{ route('livreur.statistiques') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>
                    Mes statistiques
                </a>

                {{-- Tournées / livraisons --}}
                <div class="sb-sidenav-menu-heading">Livraisons</div>

                <a class="nav-link" href="{{ route('livreur.livraisons.du_jour') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-route"></i></div>
                    Tournée du jour
                </a>

                <a class="nav-link" href="{{ route('livreur.livraisons.en_cours') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-motorcycle"></i></div>
                    Livraisons en cours
                </a>

                <a class="nav-link" href="{{ route('livreur.livraisons.historique') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-history"></i></div>
                    Historique des livraisons
                </a>

                {{-- Option : colis --}}
                <div class="sb-sidenav-menu-heading">Colis</div>
                <a class="nav-link" href="{{ route('livreur.colis.recherche') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-search"></i></div>
                    Rechercher un colis
                </a>

            </div>
        </div>

        <div class="mb-4 d-flex justify-content-between align-items-center">
            @auth
                <h6 class="mt-4">
                    Bienvenue, {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
                </h6>
            @endauth
        </div>
    </nav>
</div>
