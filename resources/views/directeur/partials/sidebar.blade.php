<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion" style="background: linear-gradient(180deg, #2c1a0a 0%, #4a2c14 50%, #1a0f05 100%);">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil directeur en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom-color: #ffd078 !important;">
                    {{-- Avatar image --}}
                    <a href="{{ route('directeur.profil.edit') }}"
                       class="d-inline-block"
                       title="Voir mon profil">
                        <img src="{{ asset('dg.png') }}"
                             alt="Photo de profil"
                             class="mb-2 rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 2px 10px rgba(255, 208, 120, 0.3); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    </a>
                    {{-- Texte avec effet typewriter --}}
                    <div id="directeur-typing"
                         class="text-white fw-bold text-center"
                         style="min-height: 20px; font-size: 0.9rem;">
                        <!-- le texte animé s'écrira ici -->
                    </div>
                </div>
            @endauth

            <div class="nav">
                {{-- Section Statistiques --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">📊 Statistiques</div>
                <a class="nav-link text-white" href="{{ route('directeur.dashboard') }}" style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-chart-line" style="color: #ffd078;"></i></div>
                    Consulter les statistiques
                </a>

                {{-- Section Gestion --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">⚙️ Gestion</div>

                {{-- Gestion Bureaux --}}
                <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseBureaux" aria-expanded="false" aria-controls="collapseBureaux"
                   style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-building" style="color: #ffd078;"></i></div>
                    Gestion Bureaux
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseBureaux" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-white" href="{{ route('directeur.bureaux.create') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-plus-circle me-2" style="color: #ffd078;"></i>
                            Ajouter un Bureau
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.bureaux.index') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                            Afficher les Bureaux
                        </a>
                    </nav>
                </div>

                {{-- Gestion Agents --}}
                <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseAgents" aria-expanded="false" aria-controls="collapseAgents"
                   style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-tie" style="color: #ffd078;"></i></div>
                    Gestion Agents
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseAgents" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-white" href="{{ route('directeur.agents.create') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-user-plus me-2" style="color: #ffd078;"></i>
                            Ajouter un Agent
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.agents.index') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-users me-2" style="color: #ffd078;"></i>
                            Afficher les agents
                        </a>
                    </nav>
                </div>

                {{-- Gestion Convoyeur --}}
                <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseConvoyeurs" aria-expanded="false" aria-controls="collapseConvoyeurs"
                   style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-truck" style="color: #ffd078;"></i></div>
                    Gestion Convoyeur
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseConvoyeurs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-white" href="{{ route('directeur.convoyeurs.create') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-id-badge me-2" style="color: #ffd078;"></i>
                            Ajouter un convoyeur
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.convoyeurs.index') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-people-carry me-2" style="color: #ffd078;"></i>
                            Afficher les convoyeurs
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.feuilles.affectation.index') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-file-signature me-2" style="color: #ffd078;"></i>
                            Feuilles à affecter
                        </a>
                    </nav>
                </div>

                {{-- Gestion Livreur --}}
                <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseLivreurs" aria-expanded="false" aria-controls="collapseLivreurs"
                   style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-motorcycle" style="color: #ffd078;"></i></div>
                    Gestion Livreur
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseLivreurs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-white" href="{{ route('directeur.livreur.create') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-user-plus me-2" style="color: #ffd078;"></i>
                            Ajouter un livreur
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.livreur.index') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-motorcycle me-2" style="color: #ffd078;"></i>
                            Afficher les livreurs
                        </a>
                    </nav>
                </div>

                {{-- Gestion Tarif --}}
                <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseTarif" aria-expanded="false" aria-controls="collapseTarif"
                   style="transition: all 0.3s ease;">
                    <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave" style="color: #ffd078;"></i></div>
                    Gestion Tarif
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseTarif" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-white" href="{{ route('directeur.tarifs.create') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-map-marked-alt me-2" style="color: #ffd078;"></i>
                            Ajouter une zone
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.tarifs.index') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-th-large me-2" style="color: #ffd078;"></i>
                            Afficher les zones
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.regles.index') }}" style="transition: all 0.2s ease;">
                            <i class="fas fa-list-alt me-2" style="color: #ffd078;"></i>
                            Afficher les règles
                        </a>
                    </nav>
                </div>

                {{-- SECTION INCIDENTS --}}
                <div class="sb-sidenav-menu-heading" style="color: #ffd078;">⚠️ Incidents</div>

                @php
                    $incidentsEnAttente = \App\Models\Incident::where('statut', 'EN_ATTENTE')->count();
                @endphp
                <a class="nav-link collapsed text-white" href="#" data-bs-toggle="collapse" data-bs-target="#collapseIncidents" aria-expanded="false">
                    <div class="sb-nav-link-icon"><i class="fas fa-exclamation-triangle" style="color: #ffd078;"></i></div>
                    Gestion Incidents
                    @if($incidentsEnAttente > 0)
                        <span class="badge bg-danger ms-2">{{ $incidentsEnAttente }}</span>
                    @endif
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseIncidents" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-white" href="{{ route('directeur.incidents.index') }}">
                            <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                            Tous les incidents
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.incidents.index', ['statut' => 'EN_ATTENTE']) }}">
                            <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                            En attente
                            @if($incidentsEnAttente > 0)
                                <span class="badge bg-danger ms-2">{{ $incidentsEnAttente }}</span>
                            @endif
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.incidents.index', ['statut' => 'EN_TRAITEMENT']) }}">
                            <i class="fas fa-spinner me-2" style="color: #ffd078;"></i>
                            En traitement
                        </a>
                        <a class="nav-link text-white" href="{{ route('directeur.incidents.index', ['statut' => 'RESOLU']) }}">
                            <i class="fas fa-check-circle me-2" style="color: #ffd078;"></i>
                            Résolus
                        </a>
                    </nav>
                </div>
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
    }

    .rounded-circle:hover {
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

    /* Style des flèches de collapse */
    .sb-sidenav-collapse-arrow {
        margin-left: auto;
        transition: transform 0.2s ease;
    }

    .nav-link.collapsed .sb-sidenav-collapse-arrow {
        transform: rotate(0deg);
    }

    .nav-link:not(.collapsed) .sb-sidenav-collapse-arrow {
        transform: rotate(90deg);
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

    /* Badge de notification */
    .badge {
        font-size: 10px;
        padding: 2px 6px;
        margin-left: 8px;
    }

    /* Correction de l'affichage des collapse */
    .collapse {
        display: none;
    }

    .collapse.show {
        display: block;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sb-sidenav .nav-link {
            font-size: 12px;
        }

        .sb-sidenav-menu-heading {
            font-size: 10px;
        }
    }
</style>

<script>
    // Effet typewriter pour le nom du directeur
    document.addEventListener('DOMContentLoaded', function() {
        const directeurName = "{{ Auth::user()->prenom ?? 'Directeur' }} {{ Auth::user()->nom ?? '' }}";
        const typingElement = document.getElementById('directeur-typing');

        if (typingElement && directeurName && directeurName.trim() !== '') {
            let i = 0;
            typingElement.innerHTML = '';

            function typeWriter() {
                if (i < directeurName.length) {
                    typingElement.innerHTML += directeurName.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            }

            typeWriter();
        } else if (typingElement) {
            typingElement.innerHTML = 'Directeur';
        }
    });

    // Gestion manuelle des collapses (alternative si Bootstrap ne fonctionne pas)
    document.addEventListener('DOMContentLoaded', function() {
        const collapseLinks = document.querySelectorAll('.nav-link.collapsed[data-bs-toggle="collapse"]');

        collapseLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('data-bs-target');
                const target = document.querySelector(targetId);

                if (target) {
                    target.classList.toggle('show');
                    this.classList.toggle('collapsed');
                }
            });
        });
    });
</script>
