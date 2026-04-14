<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Statistiques</div>
                <a class="nav-link" href="{{ route('directeur.dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                    Consulter les statistiques
                </a>

                <div class="sb-sidenav-menu-heading">Gestion</div>

                {{-- Gestion Bureaux --}}
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseBureaux" aria-expanded="false" aria-controls="collapseBureaux">
                    <div class="sb-nav-link-icon"><i class="fas fa-building"></i></div>
                    Gestion Bureaux
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseBureaux" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{{ route('directeur.bureaux.create') }}">Ajouter un Bureau</a>
                        <a class="nav-link" href="{{ route('directeur.bureaux.index') }}">Afficher les Bureaux</a>
                    </nav>
                </div>

                {{-- Gestion Agents --}}
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseAgents" aria-expanded="false" aria-controls="collapseAgents">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-tie"></i></div>
                    Gestion Agents
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseAgents" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{{ route('directeur.agents.create') }}">Ajouter un Agent</a>
                        <a class="nav-link" href="{{ route('directeur.agents.index') }}">Afficher les agents</a>
                    </nav>
                </div>

                {{-- Gestion Convoyeur --}}
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseConvoyeurs" aria-expanded="false" aria-controls="collapseConvoyeurs">
                    <div class="sb-nav-link-icon"><i class="fas fa-truck-loading"></i></div>
                    Gestion Convoyeur
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseConvoyeurs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{{ route('directeur.convoyeurs.create') }}">Ajouter un convoyeur</a>
                        <a class="nav-link" href="{{ route('directeur.convoyeurs.index') }}">Afficher les convoyeurs</a>
                        <a class="nav-link" href="{{ route('directeur.feuilles.affectation.index') }}">Feuilles à affecter</a>
                    </nav>
                </div>

                {{-- Gestion Livreur --}}
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseLivreurs" aria-expanded="false" aria-controls="collapseLivreurs">
                    <div class="sb-nav-link-icon"><i class="fas fa-motorcycle"></i></div>
                    Gestion Livreur
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseLivreurs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="{{ route('directeur.livreur.create') }}">Ajouter un livreur</a>
                        <a class="nav-link" href="{{ route('directeur.livreur.index') }}">Afficher les livreurs</a>
                    </nav>
                </div>

                {{-- Gestion Tarif --}}
<a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
   data-bs-target="#collapseTarif" aria-expanded="false" aria-controls="collapseTarif">
    <div class="sb-nav-link-icon"><i class="fas fa-money-bill"></i></div>
    Gestion Tarif
    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse" id="collapseTarif" data-bs-parent="#sidenavAccordion">
    <nav class="sb-sidenav-menu-nested nav">
        {{-- Zones tarifaires --}}
        <a class="nav-link" href="{{ route('directeur.tarifs.create') }}">
            Ajouter une zone
        </a>
        <a class="nav-link" href="{{ route('directeur.tarifs.index') }}">
            Afficher les zones
        </a>

        {{-- Règles de tarif (liste globale) --}}
        <a class="nav-link" href="{{ route('directeur.regles.index') }}">
            Afficher les règles
        </a>
    </nav>
</div>


            </div>
        </div>
   <!--     <div class="sb-sidenav-footer">
            <div class="small">Connectez en tant que:</div>
            Start Bootstrap
        </div> -->
       <div class="mb-4 d-flex justify-content-between align-items-center">
    @auth
        <h6 class="mt-4">
            Bienvenue, {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
        </h6>
    @endauth
</div>

    </nav>
</div>
