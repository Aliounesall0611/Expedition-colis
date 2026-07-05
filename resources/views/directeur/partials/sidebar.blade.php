<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion" style="background: #ffffff; box-shadow: 0 0 30px rgba(255, 208, 120, 0.4), 0 0 60px rgba(255, 208, 120, 0.2), inset 0 -2px 0 rgba(255, 208, 120, 0.1);">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil directeur en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom: 2px solid rgba(255, 208, 120, 0.3); background: linear-gradient(180deg, rgba(255, 208, 120, 0.08) 0%, rgba(255, 208, 120, 0.02) 100%);">
                    {{-- Avatar image --}}
                    <a href="{{ route('directeur.profil.edit') }}"
                       class="d-inline-block"
                       title="Voir mon profil">
                        <img src="{{ asset('dg.png') }}"
                             alt="Photo de profil"
                             class="mb-2 rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 0 20px rgba(255, 208, 120, 0.4), 0 0 40px rgba(255, 208, 120, 0.15); transition: all 0.3s ease;">
                    </a>
                    {{-- Texte avec effet typewriter --}}
                    <div id="directeur-typing"
                         class="fw-bold text-center"
                         style="min-height: 20px; font-size: 0.9rem; color: #2c1810; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">
                        <!-- le texte animé s'écrira ici -->
                    </div>
                </div>
            @endauth

            <div class="nav">
                {{-- Section Statistiques --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">📊 Statistiques</div>
                <a class="nav-link text-dark" href="{{ route('directeur.dashboard') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-chart-line" style="color: #ffd078;"></i></div>
                    Consulter les statistiques
                </a>

                {{-- Section Gestion --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">⚙️ Gestion</div>

                {{-- Gestion Bureaux --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseBureaux" aria-expanded="false" aria-controls="collapseBureaux"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-building" style="color: #ffd078;"></i></div>
                    Gestion Bureaux
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseBureaux" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.bureaux.create') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-plus-circle me-2" style="color: #ffd078;"></i>
                            Ajouter un Bureau
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.bureaux.index') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                            Afficher les Bureaux
                        </a>
                    </nav>
                </div>

                {{-- Gestion Agents --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseAgents" aria-expanded="false" aria-controls="collapseAgents"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-tie" style="color: #ffd078;"></i></div>
                    Gestion Agents
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseAgents" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.agents.create') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-user-plus me-2" style="color: #ffd078;"></i>
                            Ajouter un Agent
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.agents.index') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-users me-2" style="color: #ffd078;"></i>
                            Afficher les agents
                        </a>
                    </nav>
                </div>

                {{-- Gestion Convoyeur --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseConvoyeurs" aria-expanded="false" aria-controls="collapseConvoyeurs"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-truck" style="color: #ffd078;"></i></div>
                    Gestion Convoyeur
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseConvoyeurs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.convoyeurs.create') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-id-badge me-2" style="color: #ffd078;"></i>
                            Ajouter un convoyeur
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.convoyeurs.index') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-people-carry me-2" style="color: #ffd078;"></i>
                            Afficher les convoyeurs
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.feuilles.affectation.index') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-file-signature me-2" style="color: #ffd078;"></i>
                            Feuilles à affecter
                        </a>
                    </nav>
                </div>

                {{-- Gestion Livreur --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseLivreurs" aria-expanded="false" aria-controls="collapseLivreurs"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-motorcycle" style="color: #ffd078;"></i></div>
                    Gestion Livreur
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseLivreurs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.livreur.create') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-user-plus me-2" style="color: #ffd078;"></i>
                            Ajouter un livreur
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.livreur.index') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-motorcycle me-2" style="color: #ffd078;"></i>
                            Afficher les livreurs
                        </a>
                    </nav>
                </div>

                {{-- Gestion Tarif --}}
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse"
                   data-bs-target="#collapseTarif" aria-expanded="false" aria-controls="collapseTarif"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave" style="color: #ffd078;"></i></div>
                    Gestion Tarif
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseTarif" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.tarifs.create') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-map-marked-alt me-2" style="color: #ffd078;"></i>
                            Ajouter une zone
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.tarifs.index') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-th-large me-2" style="color: #ffd078;"></i>
                            Afficher les zones
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.regles.index') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-list-alt me-2" style="color: #ffd078;"></i>
                            Afficher les règles
                        </a>
                    </nav>
                </div>

                {{-- SECTION INCIDENTS --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">⚠️ Incidents</div>

                @php
                    $incidentsEnAttente = \App\Models\Incident::where('statut', 'EN_ATTENTE')->count();
                @endphp
                <a class="nav-link collapsed text-dark" href="#" data-bs-toggle="collapse" data-bs-target="#collapseIncidents" aria-expanded="false" style="position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-exclamation-triangle" style="color: #ffd078;"></i></div>
                    Gestion Incidents
                    @if($incidentsEnAttente > 0)
                        <span class="badge bg-danger ms-2">{{ $incidentsEnAttente }}</span>
                    @endif
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseIncidents" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark" href="{{ route('directeur.incidents.index') }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                            Tous les incidents
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.incidents.index', ['statut' => 'EN_ATTENTE']) }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                            En attente
                            @if($incidentsEnAttente > 0)
                                <span class="badge bg-danger ms-2">{{ $incidentsEnAttente }}</span>
                            @endif
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.incidents.index', ['statut' => 'EN_TRAITEMENT']) }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-spinner me-2" style="color: #ffd078;"></i>
                            En traitement
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.incidents.index', ['statut' => 'RESOLU']) }}" style="transition: all 0.2s ease; position: relative; overflow: hidden;">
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
        margin-left: 8px;
        border-left: 2px solid rgba(255, 208, 120, 0.15);
    }

    .sb-sidenav-menu-nested .nav-link:hover {
        transform: translateX(3px);
        border-left-color: #ffd078;
        box-shadow: 0 2px 15px rgba(255, 208, 120, 0.15);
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
    }

    .rounded-circle:hover {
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

    /* Style des flèches de collapse */
    .sb-sidenav-collapse-arrow {
        margin-left: auto;
        transition: all 0.3s ease;
        color: #d4a050;
    }

    .nav-link.collapsed .sb-sidenav-collapse-arrow {
        transform: rotate(0deg);
    }

    .nav-link:not(.collapsed) .sb-sidenav-collapse-arrow {
        transform: rotate(90deg);
        color: #ffd078;
    }

    /* Animation de pulsation pour le profil */
    @keyframes profilePulse {
        0% { box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(255, 208, 120, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 208, 120, 0); }
    }

    .rounded-circle {
        animation: profilePulse 3s infinite;
    }

    .rounded-circle:hover {
        animation: none;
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

    /* Badge de notification */
    .badge {
        font-size: 10px;
        padding: 3px 8px;
        margin-left: 8px;
        border-radius: 12px;
        background: #ff4444;
        color: white;
        box-shadow: 0 2px 8px rgba(255, 68, 68, 0.3);
    }

    /* Correction de l'affichage des collapse */
    .collapse {
        display: none;
    }

    .collapse.show {
        display: block;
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
    }

    /* Effet de transition pour le texte du profil */
    #directeur-typing {
        color: #2c1810;
        font-weight: 600;
        background: linear-gradient(90deg, #ffd078, #e6b85c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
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
