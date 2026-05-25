<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">

             {{-- Bloc profil directeur en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom">
                    {{-- Avatar image --}}
                       <a href="{{ route('directeur.profil.edit') }}"
           class="d-inline-block"
           title="Voir mon profil">
            <img
                src="{{ asset('dg.png') }}"
                alt="Photo de profil"
                class="mb-2 rounded-circle"
                style="width: 60px; height: 60px; object-fit: cover; cursor: pointer;"
            >
        </a>
                    {{-- Texte avec effet typewriter --}}
                    <div id="directeur-typing"
                         class="text-dark fw-bold"
                         style="min-height: 20px; font-size: 0.9rem;">
                        <!-- le texte animé s'écrira ici -->
                    </div>
                </div>
            @endauth

            <div class="nav">
                <div class="sb-sidenav-menu-heading text-muted">Statistiques</div>
                <a class="nav-link text-dark" href="{{ route('directeur.dashboard') }}">
                    <div class="sb-nav-link-icon text-dark"><i class="fas fa-columns"></i></div>
                    Consulter les statistiques
                </a>

                <div class="sb-sidenav-menu-heading text-muted">Gestion</div>

                {{-- Gestion Bureaux --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseBureaux" aria-expanded="false" aria-controls="collapseBureaux">
                    <div class="sb-nav-link-icon text-dark"><i class="fas fa-building"></i></div>
                    Gestion Bureaux
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseBureaux" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.bureaux.create') }}">
                            <i class="fas fa-plus-circle me-2"></i>
                            Ajouter un Bureau
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.bureaux.index') }}">
                             <i class="fas fa-list-ul me-2"></i>Afficher les Bureaux</a>
                    </nav>
                </div>

                {{-- Gestion Agents --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseAgents" aria-expanded="false" aria-controls="collapseAgents">
                    <div class="sb-nav-link-icon text-dark"><i class="fas fa-user-tie"></i></div>
                    Gestion Agents
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseAgents" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.agents.create') }}">
                            <i class="fas fa-user-plus me-2"></i>Ajouter un Agent</a>
                        <a class="nav-link text-dark" href="{{ route('directeur.agents.index') }}">
                             <i class="fas fa-users me-2"></i>Afficher les agents</a>
                    </nav>
                </div>

                {{-- Gestion Convoyeur --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseConvoyeurs" aria-expanded="false" aria-controls="collapseConvoyeurs">
                    <div class="sb-nav-link-icon text-dark"><i class="fas fa-truck-loading"></i></div>
                    Gestion Convoyeur
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseConvoyeurs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.convoyeurs.create') }}">
                             <i class="fas fa-id-badge me-2"></i>Ajouter un convoyeur</a>
                        <a class="nav-link text-dark" href="{{ route('directeur.convoyeurs.index') }}">
                            <i class="fas fa-people-carry me-2"></i>Afficher les convoyeurs</a>
                        <a class="nav-link text-dark" href="{{ route('directeur.feuilles.affectation.index') }}">
                            <i class="fas fa-file-signature me-2"></i>Feuilles à affecter</a>
                    </nav>
                </div>

                {{-- Gestion Livreur --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseLivreurs" aria-expanded="false" aria-controls="collapseLivreurs">
                    <div class="sb-nav-link-icon text-dark"><i class="fas fa-motorcycle"></i></div>
                    Gestion Livreur
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseLivreurs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.livreur.create') }}">
                            <i class="fas fa-user-plus me-2"></i>Ajouter un livreur</a>
                        <a class="nav-link text-dark" href="{{ route('directeur.livreur.index') }}">
                            <i class="fas fa-motorcycle me-2"></i>Afficher les livreurs</a>
                    </nav>
                </div>

                {{-- Gestion Tarif --}}
<a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
   data-bs-target="#collapseTarif" aria-expanded="false" aria-controls="collapseTarif">
    <div class="sb-nav-link-icon text-dark"><i class="fas fa-money-bill"></i></div>
    Gestion Tarif
    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
</a>
<div class="collapse" id="collapseTarif" data-bs-parent="#sidenavAccordion">
    <nav class="sb-sidenav-menu-nested nav">
        {{-- Zones tarifaires --}}
        <a class="nav-link text-dark" href="{{ route('directeur.tarifs.create') }}">
            <i class="fas fa-map-marked-alt me-2"></i>
            Ajouter une zone
        </a>
        <a class="nav-link text-dark" href="{{ route('directeur.tarifs.index') }}">
            <i class="fas fa-th-large me-2"></i>
            Afficher les zones
        </a>

        {{-- Règles de tarif (liste globale) --}}
        <a class="nav-link text-dark" href="{{ route('directeur.regles.index') }}">
            <i class="fas fa-list-alt me-2"></i>
            Afficher les règles
        </a>
    </nav>
</div>
</div>
        </div>
     </nav>
</div>
