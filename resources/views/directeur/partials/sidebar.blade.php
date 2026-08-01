@php
    use Illuminate\Support\Facades\Auth;

    // Statistiques des commerçants
    $totalCommercants = \App\Models\Entreprise::count();
    $commercantsActifs = \App\Models\Entreprise::where('statut_compte', 'premium_actif')->count();
    $nouveauxCommercants = \App\Models\Entreprise::where('created_at', '>=', now()->subDays(7))->count();
    $commercantsSuspendus = \App\Models\Entreprise::where('statut_compte', 'suspendu')->count();
    $incidentsEnAttente = \App\Models\Incident::where('statut', 'EN_ATTENTE')->count();

    // Statistiques des sacs
    $sacsPlanifies = \App\Models\feuilleRoute::where('etat', 'PANIFIER')->count();
    $sacsEnCours = \App\Models\feuilleRoute::where('etat', 'EN_COURS')->count();

    // ✅ TOUTES LES COLLAPSES SONT FERMÉES PAR DÉFAUT
    // La classe 'show' n'est JAMAIS ajoutée automatiquement
    // Seul le clic de l'utilisateur peut les ouvrir
@endphp

<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion" style="background: #ffffff; box-shadow: 0 0 30px rgba(255, 208, 120, 0.4), 0 0 60px rgba(255, 208, 120, 0.2), inset 0 -2px 0 rgba(255, 208, 120, 0.1);">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil directeur en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom: 2px solid rgba(255, 208, 120, 0.3); background: linear-gradient(180deg, rgba(255, 208, 120, 0.08) 0%, rgba(255, 208, 120, 0.02) 100%);">
                    <a href="{{ route('directeur.profil.edit') }}" class="d-inline-block" title="Voir mon profil">
                        <img src="{{ asset('dg.png') }}"
                             alt="Photo de profil"
                             class="mb-2 rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 0 20px rgba(255, 208, 120, 0.4), 0 0 40px rgba(255, 208, 120, 0.15); transition: all 0.3s ease;">
                    </a>
                    <div id="directeur-typing"
                         class="fw-bold text-center"
                         style="min-height: 20px; font-size: 0.9rem; color: #2c1810; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">
                    </div>
                </div>
            @endauth

            <div class="nav">
                {{-- Section Statistiques --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">📊 Statistiques</div>
                <a class="nav-link text-dark {{ request()->routeIs('directeur.dashboard') ? 'active' : '' }}"
                   href="{{ route('directeur.dashboard') }}"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-chart-line" style="color: #ffd078;"></i></div>
                    Consulter les statistiques
                </a>

                {{-- ========================================================= --}}
                {{-- SECTION COMMERCANTS - MISE EN ÉVIDENCE --}}
                {{-- ========================================================= --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">
                    <i class="fas fa-store me-2"></i> 🏪 Commerçants
                </div>

                {{-- Dashboard Commerçants --}}
                <a class="nav-link text-dark {{ request()->routeIs('directeur.commercants.dashboard') ? 'active' : '' }}"
                   href="{{ route('directeur.commercants.dashboard') }}"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-chart-pie" style="color: #ffd078;"></i></div>
                    Dashboard commerçants
                    @if($totalCommercants > 0)
                        <span class="badge bg-primary ms-2">{{ $totalCommercants }}</span>
                    @endif
                </a>

                {{-- Gestion des commerçants --}}
                <a class="nav-link collapsed text-dark {{ request()->routeIs('directeur.commercants.*') ? 'active' : '' }}"
                   href="#" data-bs-toggle="collapse" data-bs-target="#collapseCommercants"
                   aria-expanded="false"
                   aria-controls="collapseCommercants"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden; background: {{ request()->routeIs('directeur.commercants.*') ? 'rgba(255, 208, 120, 0.1)' : 'transparent' }};">
                    <div class="sb-nav-link-icon"><i class="fas fa-users" style="color: #ffd078;"></i></div>
                    Gestion des commerçants
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    @if($nouveauxCommercants > 0)
                        <span class="badge bg-danger ms-2">{{ $nouveauxCommercants }} nouveau(x)</span>
                    @endif
                </a>
                {{-- ✅ TOUJOURS FERMÉ PAR DÉFAUT --}}
                <div class="collapse" id="collapseCommercants" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark {{ request()->routeIs('directeur.commercants.index') ? 'active' : '' }}"
                           href="{{ route('directeur.commercants.index') }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                            Tous les commerçants
                            <span class="badge bg-secondary ms-1">{{ $totalCommercants }}</span>
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.commercants.index', ['statut' => 'premium_actif']) }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-crown me-2" style="color: #ffd078;"></i>
                            Premium actifs
                            @if($commercantsActifs > 0)
                                <span class="badge bg-success ms-1">{{ $commercantsActifs }}</span>
                            @endif
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.commercants.index', ['statut' => 'suspendu']) }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-ban me-2" style="color: #ffd078;"></i>
                            Suspendus
                            @if($commercantsSuspendus > 0)
                                <span class="badge bg-danger ms-1">{{ $commercantsSuspendus }}</span>
                            @endif
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.commercants.index', ['statut' => 'expire']) }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                            Expirés
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.commercants.export') }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-file-export me-2" style="color: #ffd078;"></i>
                            Exporter les données
                        </a>
                    </nav>
                </div>

                {{-- ========================================================= --}}
                {{-- SECTION GESTION DES SACS --}}
                {{-- ========================================================= --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">
                    <i class="fas fa-box me-2"></i> 📦 Sacs & Transport
                </div>

                {{-- Gestion des sacs --}}
                <a class="nav-link collapsed text-dark {{ request()->routeIs('directeur.sacs.*') ? 'active' : '' }}"
                   href="#" data-bs-toggle="collapse" data-bs-target="#collapseSacs"
                   aria-expanded="false"
                   aria-controls="collapseSacs"
                   style="transition: all 0.3s ease; position: relative; overflow: hidden; background: {{ request()->routeIs('directeur.sacs.*') ? 'rgba(255, 208, 120, 0.1)' : 'transparent' }};">
                    <div class="sb-nav-link-icon"><i class="fas fa-sack" style="color: #ffd078;"></i></div>
                    Gestion des sacs
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    @if($sacsPlanifies > 0)
                        <span class="badge bg-warning ms-2">{{ $sacsPlanifies }}</span>
                    @endif
                </a>
                {{-- ✅ TOUJOURS FERMÉ PAR DÉFAUT --}}
                <div class="collapse" id="collapseSacs" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link text-dark {{ request()->routeIs('directeur.sacs.index') ? 'active' : '' }}"
                           href="{{ route('directeur.sacs.index') }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                            Tous les sacs
                            @if($sacsPlanifies + $sacsEnCours > 0)
                                <span class="badge bg-secondary ms-1">{{ $sacsPlanifies + $sacsEnCours }}</span>
                            @endif
                        </a>
                        <a class="nav-link text-dark {{ request()->routeIs('directeur.sacs.create') ? 'active' : '' }}"
                           href="{{ route('directeur.sacs.create') }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-plus-circle me-2" style="color: #ffd078;"></i>
                            Créer un sac
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.sacs.index', ['statut' => 'PANIFIER']) }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                            À planifier
                            @if($sacsPlanifies > 0)
                                <span class="badge bg-warning ms-1">{{ $sacsPlanifies }}</span>
                            @endif
                        </a>
                        <a class="nav-link text-dark" href="{{ route('directeur.sacs.index', ['statut' => 'EN_COURS']) }}"
                           style="transition: all 0.2s ease; position: relative; overflow: hidden;">
                            <i class="fas fa-truck me-2" style="color: #ffd078;"></i>
                            En cours
                            @if($sacsEnCours > 0)
                                <span class="badge bg-info ms-1">{{ $sacsEnCours }}</span>
                            @endif
                        </a>
                    </nav>
                </div>

                {{-- ========================================================= --}}
                {{-- SECTION GESTION (Bureaux, Agents, etc.) --}}
                {{-- ========================================================= --}}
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
