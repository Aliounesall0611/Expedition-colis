<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion" style="background: linear-gradient(180deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil agent en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom-color: #ffd078 !important;">
                    {{-- Avatar image --}}
                    <a href="{{ route('agent.profil.edit') }}"
                       class="d-inline-block"
                       title="Voir mon profil">
                        <img src="{{ asset('agent.png') }}"
                             alt="Photo de profil"
                             class="mb-2 rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 2px 10px rgba(255, 208, 120, 0.3);">
                    </a>
                    {{-- Texte avec effet typewriter --}}
                    <div id="agent-typing"
                         class="text-white fw-bold"
                         style="min-height: 20px; font-size: 0.9rem;">
                        <!-- le texte animé s'écrira ici -->
                    </div>
                </div>
            @endauth

            <div class="nav">
                {{-- Section identite --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">Agent de poste</div>
                <a class="nav-link text-white" href="{{ route('agent.dashboard') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt" style="color: #ffd078;"></i></div>
                    Tableau de bord
                </a>

                {{-- section colis --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">Colis</div>

                {{-- Sac / feuille de route recu --}}
                <a class="nav-link text-white" href="{{ route('agent.feuilles.reception.form') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-box-open" style="color: #ffd078;"></i></div>
                    Enregistrer un sac reçu
                </a>

                {{-- Préparer un sac à l'envoi --}}
                <a class="nav-link text-white" href="{{ route('agent.feuilles.create') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-plus-circle" style="color: #ffd078;"></i></div>
                    Préparer un sac de colis
                </a>

                <a class="nav-link text-white" href="{{ route('agent.feuilles.index') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-folder-open" style="color: #ffd078;"></i></div>
                    Mes sacs de colis
                </a>

                {{-- Liste des colis --}}
                <a class="nav-link text-white" href="{{ route('agent.colis.index') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-list" style="color: #ffd078;"></i></div>
                    Liste des colis
                </a>

                {{-- Enregistrer une expedition(creation colis au guichet) --}}
                <a class="nav-link text-white" href="{{ route('agent.colis.create') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-paper-plane" style="color: #ffd078;"></i></div>
                    Enregistrer une expédition
                </a>

                {{-- Enregistrer une reception(remise au client au bureau) --}}
                <a class="nav-link text-white" href="{{ route('agent.colis.retrait.form') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-inbox" style="color: #ffd078;"></i></div>
                    Enregistrer une réception
                </a>

                {{-- Gestion des retours --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">🔄 Retours</div>
                <a class="nav-link text-white" href="{{ route('agent.retours.liste') }}" style="transition: all 0.3s ease;">
                 <div class="sb-nav-link-icon"><i class="fas fa-undo-alt" style="color: #ffd078;"></i></div>
                    Gestion des retours
                    </a>

                {{-- Section tarifaction --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">Tarifaction</div>
                <a href="{{ route('agent.tarif.calcul.form') }}" class="nav-link text-white" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-calculator" style="color: #ffd078;"></i></div>
                    Calculer un tarif
                </a>

                {{-- Section Tracking --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">Tracking</div>
                <a href="{{ route('agent.tracking.form') }}" class="nav-link text-white" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-search-location" style="color: #ffd078;"></i></div>
                    Traquer un colis
                </a>

                {{-- Section Livraison --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">Livraison</div>
                <a href="{{ route('agent.colis.livraison.index') }}" class="nav-link text-white" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-truck" style="color: #ffd078;"></i></div>
                    Préparer une livraison
                </a>

                <a href="{{ route('agent.colis.echecs_domicile') }}" class="nav-link text-white" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-exclamation-triangle" style="color: #ffd078;"></i></div>
                    Colis en échec de livraison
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
    }

    .sb-sidenav .nav-link:hover {
        background: rgba(255, 208, 120, 0.2);
        transform: translateX(5px);
        padding-left: 20px;
    }

    .sb-sidenav .nav-link.active {
        background: linear-gradient(90deg, #ffd078 0%, #ffc844 100%);
        color: #2c1a0a !important;
    }

    .sb-sidenav .nav-link.active i {
        color: #2c1a0a !important;
    }

    /* Animation pour l'avatar */
    .rounded-circle {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .rounded-circle:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(255, 208, 120, 0.5);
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

    /* Effet de brillance au survol des icônes */
    .sb-nav-link-icon i {
        transition: all 0.3s ease;
    }

    .nav-link:hover .sb-nav-link-icon i {
        transform: scale(1.1);
        text-shadow: 0 0 5px rgba(255, 208, 120, 0.5);
    }
</style>

<script>
    // Effet typewriter pour le nom de l'agent
    document.addEventListener('DOMContentLoaded', function() {
        const agentName = "{{ Auth::user()->name ?? 'Agent' }}";
        const typingElement = document.getElementById('agent-typing');

        if (typingElement && agentName) {
            let i = 0;
            typingElement.innerHTML = '';

            function typeWriter() {
                if (i < agentName.length) {
                    typingElement.innerHTML += agentName.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            }

            typeWriter();
        }
    });
</script>
