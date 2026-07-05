<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion" style="background: #ffffff; box-shadow: 0 0 30px rgba(255, 208, 120, 0.4), 0 0 60px rgba(255, 208, 120, 0.2), inset 0 -2px 0 rgba(255, 208, 120, 0.1);">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil livreur en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom: 2px solid rgba(255, 208, 120, 0.3); background: linear-gradient(180deg, rgba(255, 208, 120, 0.08) 0%, rgba(255, 208, 120, 0.02) 100%);">
                    <a href="{{ route('livreur.profil.edit') }}" class="d-inline-block" title="Voir mon profil">
                        <img src="{{ asset('livreur.webp') }}"
                             alt="Photo de profil"
                             class="mb-2 rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 0 20px rgba(255, 208, 120, 0.4), 0 0 40px rgba(255, 208, 120, 0.15); transition: all 0.3s ease;">
                    </a>
                    <div id="livreur-typing"
                         class="fw-bold text-center"
                         style="min-height: 20px; font-size: 0.9rem; color: #2c1810; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">
                        <!-- le texte animé s'écrira ici -->
                    </div>
                </div>
            @endauth

            <div class="nav">
                {{-- Section Tableau de bord --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">📊 Tableau de bord</div>
                <a class="nav-link text-dark" href="{{ route('livreur.statistiques') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-chart-line" style="color: #ffd078;"></i></div>
                    Mes statistiques
                </a>

                {{-- Section Livraisons --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">📦 Livraisons</div>

                <a class="nav-link text-dark" href="{{ route('livreur.livraisons.du_jour') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-route" style="color: #ffd078;"></i></div>
                    Tournée du jour
                </a>

                <a class="nav-link text-dark" href="{{ route('livreur.livraisons.en_cours') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-motorcycle" style="color: #ffd078;"></i></div>
                    Livraisons en cours
                </a>

                <a class="nav-link text-dark" href="{{ route('livreur.livraisons.historique') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-history" style="color: #ffd078;"></i></div>
                    Historique des livraisons
                </a>

                {{-- Section Colis --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">🔍 Colis</div>

                <a class="nav-link text-dark" href="{{ route('livreur.colis.recherche') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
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

    /* Style pour les liens du sidebar - Fond blanc avec effets orange */
    .sb-sidenav .nav-link {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 8px;
        margin: 4px 8px;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        background: transparent;
        position: relative;
        overflow: hidden;
        color: #2c1810 !important;
    }

    .sb-sidenav .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, rgba(255, 208, 120, 0.15), rgba(255, 208, 120, 0.05));
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 0;
        border-radius: 8px;
    }

    .sb-sidenav .nav-link:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 20px rgba(255, 208, 120, 0.3), 0 1px 5px rgba(255, 208, 120, 0.15);
        background: linear-gradient(90deg, rgba(255, 208, 120, 0.12), rgba(255, 208, 120, 0.03));
    }

    .sb-sidenav .nav-link:hover::before {
        left: 0;
    }

    .sb-sidenav .nav-link:hover .sb-nav-link-icon i {
        transform: scale(1.1) rotate(-5deg);
        text-shadow: 0 0 20px rgba(255, 208, 120, 0.4);
    }

    /* Effet de glow sur le hover */
    .sb-sidenav .nav-link:hover::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 208, 120, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: glowPulse 0.6s ease;
        pointer-events: none;
    }

    @keyframes glowPulse {
        0% { transform: scale(0.8); opacity: 0.3; }
        50% { transform: scale(1.2); opacity: 0.6; }
        100% { transform: scale(1); opacity: 0.4; }
    }

    .sb-sidenav .nav-link.active {
        background: linear-gradient(90deg, rgba(255, 208, 120, 0.2), rgba(255, 208, 120, 0.08));
        color: #d4a050 !important;
        font-weight: 600;
        box-shadow: 0 0 30px rgba(255, 208, 120, 0.15), inset 0 0 30px rgba(255, 208, 120, 0.05);
        border-right: 3px solid #ffd078;
    }

    .sb-sidenav .nav-link.active i {
        color: #ffd078 !important;
        text-shadow: 0 0 30px rgba(255, 208, 120, 0.3);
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
        letter-spacing: 2px;
        font-weight: 700;
        margin-top: 1rem;
        padding: 0.5rem 1rem;
        color: #d4a050;
        text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);
        position: relative;
    }

    .sb-sidenav-menu-heading::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 16px;
        right: 16px;
        height: 1px;
        background: linear-gradient(90deg, rgba(255, 208, 120, 0.3), transparent);
    }

    /* Animation pour l'avatar */
    .rounded-circle {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        animation: profilePulse 3s infinite;
    }

    .rounded-circle:hover {
        animation: none;
        transform: scale(1.08) rotate(-3deg);
        box-shadow: 0 8px 40px rgba(255, 208, 120, 0.5), 0 0 80px rgba(255, 208, 120, 0.15) !important;
        border-color: #e6b85c !important;
    }

    /* Effet de brillance au survol des icônes */
    .sb-nav-link-icon {
        margin-right: 8px;
        width: 24px;
        text-align: center;
        flex-shrink: 0;
    }

    .sb-nav-link-icon i {
        transition: all 0.3s ease;
        font-size: 14px;
        color: #ffd078;
    }

    /* Animation de pulsation pour le profil */
    @keyframes profilePulse {
        0% { box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(255, 208, 120, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 208, 120, 0); }
    }

    /* Scrollbar personnalisée */
    .sb-sidenav-menu::-webkit-scrollbar {
        width: 5px;
    }

    .sb-sidenav-menu::-webkit-scrollbar-track {
        background: #f8f4f0;
        border-radius: 10px;
    }

    .sb-sidenav-menu::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #ffd078, #e6b85c);
        border-radius: 10px;
    }

    .sb-sidenav-menu::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #e6b85c, #d4a050);
    }

    /* Ombre latérale pour le sidebar */
    #layoutSidenav_nav {
        box-shadow: 4px 0 40px rgba(255, 208, 120, 0.15), 2px 0 20px rgba(255, 208, 120, 0.08);
    }

    /* Effet de brillance globale du sidebar */
    .sb-sidenav {
        position: relative;
    }

    .sb-sidenav::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(ellipse at top right, rgba(255, 208, 120, 0.05), transparent 50%);
        pointer-events: none;
        z-index: 0;
    }

    .sb-sidenav > * {
        position: relative;
        z-index: 1;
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

        .card-stats:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(255, 208, 120, 0.4), 0 1px 8px rgba(255, 208, 120, 0.2) !important;
        }
    }

    /* Effet de transition pour le texte du profil */
    #livreur-typing {
        color: #2c1810;
        font-weight: 600;
        background: linear-gradient(90deg, #ffd078, #e6b85c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<script>
    // Effet typewriter pour le nom du livreur
    document.addEventListener('DOMContentLoaded', function() {
        const livreurName = "{{ Auth::user()->prenom ?? 'Livreur' }} {{ Auth::user()->nom ?? '' }}";
        const typingElement = document.getElementById('livreur-typing');

        if (typingElement && livreurName && livreurName.trim() !== '') {
            let i = 0;
            typingElement.innerHTML = '';

            function typeWriter() {
                if (i < livreurName.length) {
                    typingElement.innerHTML += livreurName.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            }

            typeWriter();
        } else if (typingElement) {
            typingElement.innerHTML = 'Livreur';
        }
    });
</script>
