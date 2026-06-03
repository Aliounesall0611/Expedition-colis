<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion" style="background: linear-gradient(180deg, #2c1a0a 0%, #4a2c14 50%, #1a0f05 100%);">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil convoyeur en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom-color: #ffd078 !important;">
                    {{-- Avatar image cliquable vers profil convoyeur --}}
                    <a href="{{ route('convoyeur.profil.edit') }}"
                       class="d-inline-block"
                       title="Voir mon profil">
                        <img src="{{ asset('convoyeur.png') }}"
                             alt="Photo de profil convoyeur"
                             class="mb-2 rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 2px 10px rgba(255, 208, 120, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    </a>

                    {{-- Texte avec effet typewriter --}}
                    <div id="convoyeur-typing"
                         class="text-white fw-bold text-center"
                         style="min-height: 20px; font-size: 0.9rem;">
                        <!-- le texte animé s'écrira ici -->
                    </div>
                </div>
            @endauth

            <div class="nav">
                {{-- Section tableau de bord --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">📊 Tableau de bord</div>
                <a class="nav-link text-white" href="{{ route('convoyeur.dashboard') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt" style="color: #ffd078;"></i></div>
                    Vue d'ensemble
                </a>

                {{-- Section feuilles de route --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">📋 Feuilles de route</div>

                {{-- Mes feuilles de route --}}
                <a class="nav-link text-white" href="{{ route('convoyeur.feuilles.index') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-road" style="color: #ffd078;"></i></div>
                    Mes feuilles de route
                </a>

                {{-- Section profil (optionnelle) --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">👤 Mon compte</div>
                <a class="nav-link text-white" href="{{ route('convoyeur.profil.edit') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-circle" style="color: #ffd078;"></i></div>
                    Mon profil
                </a>

            </div>
        </div>
    </nav>
</div>

<style>
    /* Style pour les liens du sidebar */
    .sb-sidenav .nav-link {
        transition: all 0.3s ease;
        border-radius: 8px;
        margin: 4px 8px;
        padding: 10px 12px;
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
    }

    .rounded-circle:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(255, 208, 120, 0.5);
    }

    /* Effet de brillance au survol des icônes */
    .sb-nav-link-icon i {
        transition: all 0.3s ease;
        width: 20px;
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

    .rounded-circle {
        animation: profilePulse 2s infinite;
    }

    .rounded-circle:hover {
        animation: none;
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

    /* Badge de notification optionnel */
    .nav-link .badge {
        background: #ffd078;
        color: #2c1a0a;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 10px;
        margin-left: 8px;
    }
</style>

<script>
    // Effet typewriter pour le nom du convoyeur
    document.addEventListener('DOMContentLoaded', function() {
        const convoyeurName = "{{ Auth::user()->prenom ?? 'Convoyeur' }} {{ Auth::user()->nom ?? '' }}";
        const typingElement = document.getElementById('convoyeur-typing');

        if (typingElement && convoyeurName && convoyeurName.trim() !== '') {
            let i = 0;
            typingElement.innerHTML = '';

            function typeWriter() {
                if (i < convoyeurName.length) {
                    typingElement.innerHTML += convoyeurName.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            }

            typeWriter();
        } else if (typingElement) {
            typingElement.innerHTML = 'Convoyeur';
        }
    });
</script>
