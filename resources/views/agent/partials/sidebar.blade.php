<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                {{-- Section identite --}}
                <div class="sb-sidenav-menu-heading">Agent de poste</div>
                <a class="nav-link" href="{{ route('agent.dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Tableau de bord
                </a>
                {{-- section colis --}}
                <div class="sb-sidenav-menu-heading">Colis</div>
                {{-- Sac / feuille de route recu --}}
                <a class="nav-link" href="{{ route('agent.feuilles.reception.form') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                    Enregistrer un sac reçu
                </a>
                {{-- Préparer un sac à l'envoi --}}
                <a class="nav-link" href="{{ route('agent.feuilles.create') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-plus-circle text-success"></i></div>
                 Préparer un sac de colis
                </a>
                <a class="nav-link" href="{{ route('agent.feuilles.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-folder-open"></i></div>
                 Mes sacs / feuilles de route
                 </a>

                {{-- Liste des colis --}}
                <a class="nav-link" href="{{ route('agent.colis.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-list"></i></div>
                    Liste des colis
                </a>

                {{-- Enregistrer une expedition(creation colis au guichet) --}}
                <a class="nav-link" href="{{ route('agent.colis.create') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
                    Enregister une expédition
                </a>

                {{-- Enregistrer une reception(remise au client au bureau) --}}
                <a class="nav-link" href="{{ route('agent.colis.retrait.form') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-inbox"></i></div>
                    Enregister une réception
                </a>

                {{-- Section tarifaction --}}
                <div class="sb-sidenav-menu-heading">Tarifaction</div>
                <a href="{{ route('agent.tarif.calcul.form') }}" class="nav-link">
                    <div class="sb-nav-link-icon"><i class="fas fa-calculator"></i></div>
                    Calculer un tarif
                </a>

                {{-- Section Tracking --}}
                <div class="sb-sidenav-menu-heading">Tracking</div>
                <a href="{{ route('agent.tracking.form') }}" class="nav-link">
                    <div class="sb-nav-link-icon"><i class="fas fa-search-location"></i></div>
                    Traquer un colis
                </a>

                {{-- Section Livraison --}}
                <div class="sb-sidenav-menu-heading">Livraison</div>
                <a href="{{ route('agent.colis.livraison.index') }}" class="nav-link"><div class="sb-nav-link-icon"><i class="fas fa-truck"></i></div>
                    Préparer une livraison
                </a>

                <a href="{{ route('agent.colis.echecs_domicile') }}" class="nav-link">
                <div class="sb-nav-link-icon"><i class="fas fa-exclamation-triangle"></i></div>
                 Colis en échec de livraison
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
