<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion" style="background: linear-gradient(180deg, #2c1a0a 0%, #4a2c14 50%, #1a0f05 100%);">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil livreur en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom-color: #ffd078 !important;">
                    <a href="{{ route('livreur.profil.edit') }}" class="d-inline-block" title="Voir mon profil">
                        <img src="{{ asset('livreur.webp') }}"
                             alt="Photo de profil"
                             class="mb-2 rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 2px 10px rgba(255, 208, 120, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    </a>
                    <div id="livreur-typing"
                         class="text-white fw-bold"
                         style="min-height: 20px; font-size: 0.9rem;">
                        <!-- le texte animé s'écrira ici -->
                    </div>
                </div>
            @endauth

            <div class="nav">
                {{-- Section Tableau de bord --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">📊 Tableau de bord</div>
                <a class="nav-link text-white" href="{{ route('livreur.statistiques') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-chart-line" style="color: #ffd078;"></i></div>
                    Mes statistiques
                </a>

                {{-- Section Livraisons --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">📦 Livraisons</div>

                <a class="nav-link text-white" href="{{ route('livreur.livraisons.du_jour') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-route" style="color: #ffd078;"></i></div>
                    Tournée du jour
                </a>

                <a class="nav-link text-white" href="{{ route('livreur.livraisons.en_cours') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-motorcycle" style="color: #ffd078;"></i></div>
                    Livraisons en cours
                </a>

                <a class="nav-link text-white" href="{{ route('livreur.livraisons.historique') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-history" style="color: #ffd078;"></i></div>
                    Historique des livraisons
                </a>

                {{-- Section Colis --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">🔍 Colis</div>

                <a class="nav-link text-white" href="{{ route('livreur.colis.recherche') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-search" style="color: #ffd078;"></i></div>
                    Rechercher un colis
                </a>
            </div>
        </div>
    </nav>
</div>

<style>
    /* Reset et corrections */
    .sb-sidenav-menu {
        overflow-y: auto;
        height: calc(100vh - 100px);
    }

    /* Style pour les liens du sidebar */
    .sb-sidenav .nav-link {
        transition: all 0.3s ease;
        border-radius: 8px;
        margin: 4px 8px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
    }

    .sb-sidenav .nav-link:hover {
        background: rgba(255, 208, 120, 0.15);
        transform: translateX(5px);
    }

    .sb-sidenav .nav-link.active {
        background: linear-gradient(90deg, #ffd078 0%, #ffc844 100%);
        color: #2c1a0a !important;
    }

    .sb-sidenav .nav-link.active i {
        color: #2c1a0a !important;
    }

    /* Style pour les liens imbriqués */
    .sb-sidenav-menu-nested .nav-link {
        padding-left: 35px !important;
    }

    .sb-sidenav-menu-nested .nav-link:hover {
        transform: translateX(3px);
    }

    /* Style des headings */
    .sb-sidenav-menu-heading {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        margin-top: 1rem;
        padding: 0.5rem 1rem;
    }

    /* Animation pour l'avatar */
    .rounded-circle {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: profilePulse 2s infinite;
    }

    .rounded-circle:hover {
        animation: none;
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(255, 208, 120, 0.5);
    }

    /* Effet de brillance au survol des icônes */
    .sb-nav-link-icon {
        margin-right: 8px;
        width: 24px;
        text-align: center;
    }

    .sb-nav-link-icon i {
        transition: all 0.3s ease;
    }

    .nav-link:hover .sb-nav-link-icon i {
        transform: scale(1.1);
        text-shadow: 0 0 5px rgba(255, 208, 120, 0.5);
    }

    /* Animation de pulsation pour le profil */
    @keyframes profilePulse {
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

    /* Scrollbar personnalisée */
    .sb-sidenav-menu::-webkit-scrollbar {
        width: 5px;
    }

    .sb-sidenav-menu::-webkit-scrollbar-track {
        background: #2c1a0a;
    }

    .sb-sidenav-menu::-webkit-scrollbar-thumb {
        background: #ffd078;
        border-radius: 10px;
    }

    .sb-sidenav-menu::-webkit-scrollbar-thumb:hover {
        background: #ffc844;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sb-sidenav .nav-link {
            font-size: 12px;
        }

        .sb-sidenav-menu-heading {
            font-size: 10px;
        }

        .rounded-circle {
            width: 70px !important;
            height: 70px !important;
        }
    }
</style>
