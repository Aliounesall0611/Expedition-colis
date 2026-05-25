<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil convoyeur en haut du menu --}}
@auth
    <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom">
        {{-- Avatar image cliquable vers profil convoyeur --}}
        <a href="{{ route('convoyeur.profil.edit') }}"
           class="d-inline-block"
           title="Voir mon profil">
            <img
                src="{{ asset('convoyeur.png') }}" {{-- ou une image générique --}}
                alt="Photo de profil convoyeur"
                class="mb-2"
                style="width: 185px; height: 200px; object-fit: cover; cursor: pointer;"
            >
        </a>

        {{-- Texte avec effet typewriter --}}
        <div id="convoyeur-typing"
             class="text-dark fw-bold"
             style="min-height: 20px; font-size: 0.9rem;">
            <!-- le texte animé s'écrira ici -->
        </div>
    </div>
@endauth

            <div class="nav">
                {{-- Section tableau de bord --}}
                <div class="sb-sidenav-menu-heading text-muted">Tableau de bord</div>
                <a class="text-dark nav-link" href="{{ route('convoyeur.dashboard') }}">
                    <div class="text-dark sb-nav-link-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    Vue d’ensemble
                </a>

                {{-- Section feuilles de route --}}
                <div class="sb-sidenav-menu-heading text-muted">Feuilles de route</div>

                {{-- Mes feuilles de route --}}
                <a class="text-dark nav-link" href="{{ route('convoyeur.feuilles.index') }}">
                    <div class="text-dark sb-nav-link-icon">
                        <i class="fas fa-road"></i>
                    </div>
                    Mes feuilles de route
                </a>

                {{-- Détail rapide des feuilles (optionnel, si tu ajoutes d’autres pages) --}}
                {{--
                <a class="text-dark nav-link" href="{{ route('convoyeur.colis.index') }}">
                    <div class="text-dark sb-nav-link-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    Colis de mes sacs
                </a>
                --}}

    </nav>
</div>
