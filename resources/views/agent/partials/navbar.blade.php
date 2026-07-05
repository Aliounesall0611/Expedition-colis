<nav class="sb-topnav navbar navbar-expand navbar-dark" style="background: linear-gradient(90deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
    <!-- Navbar Brand -->
    <a class="navbar-brand ps-3" href="{{ route('agent.dashboard') }}" style="transition: all 0.3s ease;">
        <i class="fas fa-shipping-fast me-2" style="color: #ffd078;"></i>
        <span style="font-weight: 600;">YONEMAKO</span>
        <small style="font-size: 0.7rem; opacity: 0.8;">| Agent</small>
    </a>

    <!-- Sidebar Toggle -->
    <button class="btn btn-link btn-sm me-4" id="sidebarToggle" style="color: #ffd078; transition: all 0.3s ease;">
        <i class="fas fa-bars" style="color: white;"></i>
    </button>

    <!-- Date du jour centrée -->
    <div class="d-flex justify-content-center flex-grow-1">
        <div class="text-white navbar-text" style="background: rgba(255, 255, 255, 0.1); padding: 6px 12px; border-radius: 20px;">
            <i class="fas fa-calendar-alt me-1" style="color: #ffd078;"></i>
            <span style="font-weight: 500;">{{ \Carbon\Carbon::now()->locale('fr')->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    <!-- Notifications -->
    @php
        use App\Models\Notification;
        use App\Models\Coli;

        $agentPost = Auth::user()->agentPost;
        $notificationsNonLues = 0;
        $notificationsRecentes = collect();
        $colisUrgents = 0;

        if($agentPost) {
            // Utiliser le modèle Notification (qui pointe vers notifications_agents)
            $notificationsNonLues = Notification::where('agent_post_id', $agentPost->id)
                ->where('is_read', false)
                ->count();

            $notificationsRecentes = Notification::where('agent_post_id', $agentPost->id)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // Alertes pour les badges - colis urgents
            $colisUrgents = Coli::where('bureau_destinataire_id', $agentPost->bureau_id)
                ->where('statuCourant', 'PRET_RETRAIT_BUREAU')
                ->where('datelimite', '<', now())
                ->count();
        }
    @endphp

    <li class="nav-item dropdown me-2">
        <a class="nav-link dropdown-toggle position-relative" href="#" id="notificationsDropdown"
           role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white;">
            <i class="fas fa-bell" style="color: #ffd078;"></i>
            @if($notificationsNonLues > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ $notificationsNonLues > 9 ? '9+' : $notificationsNonLues }}
                    <span class="visually-hidden">Alertes</span>
                </span>
            @elseif($colisUrgents > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ $colisUrgents > 9 ? '9+' : $colisUrgents }}
                    <span class="visually-hidden">Urgent</span>
                </span>
            @endif
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown"
            style="width: 380px; max-height: 450px; overflow-y: auto; background: #2c1a0a; border: 1px solid #ffd078; border-radius: 8px;">
            <li class="dropdown-header py-2" style="background: #ffd078; color: #2c1a0a; border-radius: 8px 8px 0 0;">
                <strong><i class="fas fa-bell me-1"></i>Notifications</strong>
                @if($notificationsNonLues > 0)
                    <span class="badge bg-danger ms-2">{{ $notificationsNonLues }} non lues</span>
                @endif
            </li>

            @if($notificationsRecentes->isEmpty())
                <li class="text-center py-3 text-muted">
                    <i class="fas fa-bell-slash fa-2x mb-2 d-block"></i>
                    Aucune notification
                </li>
            @else
                @foreach($notificationsRecentes as $notif)
                    @php
                        $icon = match($notif->type) {
                            'RETOUR_URGENT' => 'fa-exclamation-triangle text-danger',
                            'DELAI_DEMAIN' => 'fa-clock text-warning',
                            'DELAI_PROCHES' => 'fa-calendar-alt text-info',
                            'RETOUR_INITIE' => 'fa-undo-alt text-primary',
                            'RETOUR_RECU' => 'fa-check-circle text-success',
                            default => 'fa-bell text-info'
                        };
                    @endphp
                    <li>
                        <a class="dropdown-item {{ $notif->is_read ? 'opacity-75' : 'fw-bold' }}"
                           href="{{ $notif->lien ?? '#' }}"
                           style="color: white; border-bottom: 1px solid rgba(255, 208, 120, 0.1); white-space: normal; transition: all 0.2s ease;">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-2">
                                    <i class="fas {{ $icon }} mt-1"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <small class="d-block {{ $notif->is_read ? 'fw-normal' : 'fw-bold' }}">
                                        {{ $notif->title }}
                                    </small>
                                    <small class="text-muted d-block">{{ $notif->message }}</small>
                                    <small class="text-muted d-block mt-1">
                                        <i class="far fa-clock me-1"></i>
                                        {{ $notif->created_at->diffForHumans() }}
                                        @if($notif->is_read)
                                            <span class="badge bg-secondary ms-1">Lu</span>
                                        @else
                                            <span class="badge bg-primary ms-1">Nouveau</span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            @endif

            <li class="dropdown-footer text-center py-2">
                <a href="#" class="small text-decoration-none" style="color: #ffd078;">
                    <i class="fas fa-check-double me-1"></i>Marquer tout comme lu
                </a>
                <span class="mx-1 text-muted">|</span>
                <a href="{{ route('agent.retours.liste') }}" class="small text-decoration-none" style="color: #ffd078;">
                    Voir tous les retours
                </a>
            </li>
        </ul>
    </li>

    <!-- Dropdown Utilisateur -->
    <div class="dropdown me-3 ms-2">
        <button class="btn btn-link dropdown-toggle text-white text-decoration-none d-flex align-items-center gap-2"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                style="transition: all 0.2s ease; padding: 5px 10px; border-radius: 8px;">
            <div class="rounded-circle"
                 style="width: 32px; height: 32px; background: #ffd078; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user fa-sm" style="color: #2c1a0a;"></i>
            </div>
            <span>{{ Auth::user()->prenom ?? 'Agent' }} {{ Auth::user()->nom ?? '' }}</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end"
            style="background: #2c1a0a;
                   border: 1px solid #ffd078;
                   border-top: 3px solid #ffd078;
                   border-radius: 8px;
                   box-shadow: 0 5px 15px rgba(0,0,0,0.3);
                   padding: 8px 0;
                   min-width: 180px;">
            <li>
                <a class="dropdown-item" href="{{ route('agent.profil.edit') }}"
                   style="color: #fff;
                          background: transparent;
                          transition: all 0.2s ease;
                          padding: 10px 20px;
                          font-size: 14px;">
                    <i class="fas fa-user me-2" style="color: #ffd078; width: 18px;"></i>
                    Mon profil
                </a>
            </li>
            <li>
                <hr class="dropdown-divider" style="border-color: #ffd078; opacity: 0.2; margin: 5px 0;">
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('logout') }}"
                   style="color: #fff;
                          background: transparent;
                          transition: all 0.2s ease;
                          padding: 10px 20px;
                          font-size: 14px;">
                    <i class="fas fa-power-off fa-fw me-2" style="color: #ffd078; width: 18px;"></i>
                    Déconnexion
                </a>
            </li>
        </ul>
    </div>
</nav>

<style>
    /* Effet au survol des items */
    .dropdown-item:hover {
        background: linear-gradient(90deg, #4a2c14 0%, #ffd078 100%) !important;
        color: #2c1a0a !important;
        padding-left: 25px !important;
    }

    .dropdown-item:hover i {
        color: #2c1a0a !important;
        transform: scale(1.1);
    }

    /* Animation du dropdown */
    .dropdown-menu {
        animation: slideDown 0.2s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Style de base */
    .navbar-brand {
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        transform: translateX(3px);
        opacity: 0.9;
    }

    /* Sidebar toggle */
    #sidebarToggle {
        transition: all 0.3s ease;
        color: white;
    }

    #sidebarToggle:hover {
        transform: rotate(90deg);
        color: #ffd078 !important;
    }

    /* Dropdown button */
    .dropdown-toggle {
        transition: all 0.2s ease;
        padding: 5px 10px;
        border-radius: 8px;
    }

    .dropdown-toggle:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .dropdown-toggle::after {
        margin-left: 8px;
        color: #ffd078;
    }

    /* Avatar */
    .rounded-circle {
        transition: all 0.2s ease;
    }

    .dropdown-toggle:hover .rounded-circle {
        transform: scale(1.05);
        box-shadow: 0 0 8px rgba(255, 208, 120, 0.5);
    }

    /* Dropdown menu */
    .dropdown-menu {
        border: none;
        border-top: 3px solid #ffd078;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        margin-top: 8px;
        padding: 8px 0;
        min-width: 180px;
    }

    /* Dropdown items */
    .dropdown-item {
        padding: 8px 20px;
        transition: all 0.2s ease;
        font-size: 14px;
    }

    .dropdown-item i {
        width: 18px;
        color: #ffd078;
        transition: all 0.2s ease;
    }

    /* Divider */
    .dropdown-divider {
        margin: 6px 0;
        border-color: #eee;
    }

    /* Badge de notification */
    .position-absolute {
        font-size: 10px;
        padding: 2px 5px;
    }

    /* Animation de pulsation pour la cloche */
    @keyframes bellRing {
        0% { transform: rotate(0deg); }
        10% { transform: rotate(15deg); }
        20% { transform: rotate(-10deg); }
        30% { transform: rotate(5deg); }
        40% { transform: rotate(-5deg); }
        50% { transform: rotate(0deg); }
        100% { transform: rotate(0deg); }
    }

    .fa-bell {
        transition: all 0.3s ease;
    }

    .dropdown-toggle:hover .fa-bell {
        animation: bellRing 0.5s ease;
    }

    /* Scrollbar personnalisée pour les notifications */
    .dropdown-menu::-webkit-scrollbar {
        width: 5px;
    }

    .dropdown-menu::-webkit-scrollbar-track {
        background: #2c1a0a;
        border-radius: 5px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb {
        background: #ffd078;
        border-radius: 5px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .navbar-brand span {
            font-size: 14px;
        }

        .navbar-brand small {
            display: none;
        }

        .dropdown-toggle span {
            display: none;
        }

        .navbar-text {
            font-size: 10px;
        }

        .navbar-text i {
            font-size: 10px;
        }

        .dropdown-menu {
            width: 320px !important;
        }
    }
</style>

<script>
    // Animation au chargement pour la cloche
    document.addEventListener('DOMContentLoaded', function() {
        @if($notificationsNonLues > 0 || $colisUrgents > 0)
            const bellIcon = document.querySelector('.fa-bell');
            if (bellIcon) {
                setTimeout(() => {
                    bellIcon.style.animation = 'bellRing 0.5s ease';
                    setTimeout(() => {
                        bellIcon.style.animation = '';
                    }, 500);
                }, 500);
            }
        @endif
    });
</script>
