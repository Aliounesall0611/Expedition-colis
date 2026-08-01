@php
    use Illuminate\Support\Str;
    use App\Models\coli;
    use App\Models\Notification;

    // ✅ Récupérer les notifications pour le badge
    $agentPost = auth()->user()->agentPost;
    $notificationsNonLues = 0;
    if($agentPost) {
        $notificationsNonLues = Notification::where('agent_post_id', $agentPost->id)
            ->where('is_read', false)
            ->count();
    }
@endphp

<div id="layoutSidenav_nav">
    <nav class="shadow-lg sb-sidenav accordion sb-sidenav-light" id="sidenavAccordion" style="background: #ffffff; box-shadow: 0 0 30px rgba(255, 208, 120, 0.4), 0 0 60px rgba(255, 208, 120, 0.2), inset 0 -2px 0 rgba(255, 208, 120, 0.1);">
        <div class="sb-sidenav-menu">

            {{-- Bloc profil agent en haut du menu --}}
            @auth
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom: 2px solid rgba(255, 208, 120, 0.3); background: linear-gradient(180deg, rgba(255, 208, 120, 0.08) 0%, rgba(255, 208, 120, 0.02) 100%);">
                    {{-- Avatar image --}}
                    <a href="{{ route('agent.profil.edit') }}"
                       class="d-inline-block"
                       title="Voir mon profil">
                        <img src="{{ asset('agent.png') }}"
                             alt="Photo de profil"
                             class="mb-2 rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 0 20px rgba(255, 208, 120, 0.4), 0 0 40px rgba(255, 208, 120, 0.15); transition: all 0.3s ease;">
                    </a>
                    {{-- Texte avec effet typewriter --}}
                    <div id="agent-typing"
                         class="fw-bold text-center"
                         style="min-height: 20px; font-size: 0.9rem; color: #2c1810; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">
                        <!-- le texte animé s'écrira ici -->
                    </div>
                </div>
            @endauth

            <div class="nav">
                {{-- Section identite --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">👤 Agent de poste</div>
                <a class="nav-link text-dark" href="{{ route('agent.dashboard') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt" style="color: #ffd078;"></i></div>
                    Tableau de bord
                    @if($notificationsNonLues > 0)
                        <span class="badge bg-danger ms-2">{{ $notificationsNonLues }}</span>
                    @endif
                </a>

                {{-- section colis --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">📦 Colis</div>

                {{-- Sac / feuille de route recu --}}
                <a class="nav-link text-dark" href="{{ route('agent.feuilles.reception.form') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-box-open" style="color: #ffd078;"></i></div>
                    Enregistrer un sac reçu
                </a>

                {{-- Préparer un sac à l'envoi --}}
                <a class="nav-link text-dark" href="{{ route('agent.feuilles.create') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-plus-circle" style="color: #ffd078;"></i></div>
                    Préparer un sac de colis
                </a>

                <a class="nav-link text-dark" href="{{ route('agent.feuilles.index') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-folder-open" style="color: #ffd078;"></i></div>
                    Mes sacs de colis
                </a>

                {{-- Liste des colis --}}
                <a class="nav-link text-dark" href="{{ route('agent.colis.index') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-list" style="color: #ffd078;"></i></div>
                    Liste des colis
                </a>

                {{-- Enregistrer une expedition(creation colis au guichet) --}}
                <a class="nav-link text-dark" href="{{ route('agent.colis.create') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-paper-plane" style="color: #ffd078;"></i></div>
                    Enregistrer une expédition
                </a>

                {{-- Enregistrer une reception(remise au client au bureau) --}}
                <a class="nav-link text-dark" href="{{ route('agent.colis.retrait.form') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-inbox" style="color: #ffd078;"></i></div>
                    Enregistrer une réception
                </a>

                {{-- Gestion des retours --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">🔄 Retours</div>
                <a class="nav-link text-dark" href="{{ route('agent.retours.liste') }}" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-undo-alt" style="color: #ffd078;"></i></div>
                    Gestion des retours
                </a>

                {{-- Section tarifaction --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">💰 Tarifaction</div>
                <a href="{{ route('agent.tarif.calcul.form') }}" class="nav-link text-dark" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-calculator" style="color: #ffd078;"></i></div>
                    Calculer un tarif
                </a>

                {{-- Section Tracking --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">📍 Tracking</div>
                <a href="{{ route('agent.tracking.form') }}" class="nav-link text-dark" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-search-location" style="color: #ffd078;"></i></div>
                    Traquer un colis
                </a>

                {{-- Section Livraison --}}
                <div class="sb-sidenav-menu-heading" style="color: #d4a050; font-weight: 700; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">🚚 Livraison</div>
                <a href="{{ route('agent.colis.livraison.index') }}" class="nav-link text-dark" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-truck" style="color: #ffd078;"></i></div>
                    Préparer une livraison
                </a>

                <a href="{{ route('agent.colis.echecs_domicile') }}" class="nav-link text-dark" style="transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="sb-nav-link-icon"><i class="fas fa-exclamation-triangle" style="color: #ffd078;"></i></div>
                    Colis en échec de livraison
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
    #agent-typing {
        color: #2c1810;
        font-weight: 600;
        background: linear-gradient(90deg, #ffd078, #e6b85c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<script>
    // Effet typewriter pour le nom de l'agent
    document.addEventListener('DOMContentLoaded', function() {
        // ✅ CORRECTION : Utiliser auth()->user() au lieu de Auth::user()
        const agentName = "{{ auth()->user()->prenom ?? 'Agent' }} {{ auth()->user()->nom ?? '' }}";
        const typingElement = document.getElementById('agent-typing');

        if (typingElement && agentName && agentName.trim() !== '' && agentName.trim() !== 'Agent') {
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
        } else if (typingElement) {
            typingElement.innerHTML = 'Agent';
        }
    });
</script>
