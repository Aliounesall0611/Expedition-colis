{{-- resources/views/commercant/layouts/app.blade.php --}}
@php
    use Illuminate\Support\Facades\Auth;
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Espace Commerçant - Expedition Colis')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @stack('styles')
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar" style="background: linear-gradient(180deg, #2c1a0a 0%, #1a0f06 100%); min-height: 100vh; color: white; position: sticky; top: 0;">

                <!-- Logo -->
                <div class="px-3 pt-3 pb-2 d-flex flex-column align-items-center border-bottom" style="border-bottom: 2px solid rgba(255, 208, 120, 0.3); background: linear-gradient(180deg, rgba(255, 208, 120, 0.08) 0%, rgba(255, 208, 120, 0.02) 100%);">
                    <a href="{{ route('commercant.dashboard') }}"
                       class="d-inline-block"
                       title="Retour au tableau de bord">
                        <img src="{{ asset('entreprise.png') }}"
                             alt="YONEMAKO"
                             class="mb-2 rounded-circle"
                             style="width: 80px; height: 80px; object-fit: cover; cursor: pointer; border: 3px solid #ffd078; box-shadow: 0 0 20px rgba(255, 208, 120, 0.4), 0 0 40px rgba(255, 208, 120, 0.15); transition: all 0.3s ease;">
                    </a>
                    <h4 class="fw-bold mb-0" style="color: #ffd078; font-size: 1.2rem; text-shadow: 0 1px 2px rgba(255, 208, 120, 0.2);">
                        YONEMAKO
                    </h4>
                    <small class="text-white-50" style="font-size: 0.75rem; opacity: 0.7;">Espace Commerçant</small>
                </div>

                <!-- Navigation -->
                <nav class="nav flex-column p-3">
                    <a href="{{ route('commercant.dashboard') }}"
                       class="nav-link {{ request()->routeIs('commercant.dashboard') ? 'active' : '' }}"
                       style="color: rgba(255,255,255,.7); padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.25rem; transition: all 0.3s;">
                        <i class="fas fa-chart-pie me-2" style="width: 20px;"></i> Tableau de bord
                    </a>

                    <a href="{{ route('commercant.colis.index') }}"
                       class="nav-link {{ request()->routeIs('commercant.colis.index') ? 'active' : '' }}"
                       style="color: rgba(255,255,255,.7); padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.25rem; transition: all 0.3s;">
                        <i class="fas fa-boxes me-2" style="width: 20px;"></i> Mes colis
                    </a>

                    <a href="{{ route('commercant.colis.create') }}"
                       class="nav-link {{ request()->routeIs('commercant.colis.create') ? 'active' : '' }}"
                       style="color: rgba(255,255,255,.7); padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.25rem; transition: all 0.3s;">
                        <i class="fas fa-plus-circle me-2" style="width: 20px;"></i> Nouveau colis
                    </a>

                    <a href="{{ route('commercant.sacs.index') }}"
   class="nav-link {{ request()->routeIs('commercant.sacs.*') ? 'active' : '' }}"
   style="color: rgba(255,255,255,.7); padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.25rem; transition: all 0.3s;">
    <i class="fas fa-sack me-2" style="width: 20px;"></i> Mes sacs
</a>

                    <a href="{{ route('commercant.wallet.index') }}"
                       class="nav-link {{ request()->routeIs('commercant.wallet.*') ? 'active' : '' }}"
                       style="color: rgba(255,255,255,.7); padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.25rem; transition: all 0.3s;">
                        <i class="fas fa-wallet me-2" style="width: 20px;"></i> Mon Wallet
                    </a>

                    <a href="{{ route('commercant.abonnement.offres') }}"
                       class="nav-link {{ request()->routeIs('commercant.abonnement.*') ? 'active' : '' }}"
                       style="color: rgba(255,255,255,.7); padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.25rem; transition: all 0.3s;">
                        <i class="fas fa-crown me-2" style="width: 20px;"></i> Abonnement Premium
                    </a>

                    <a href="{{ route('commercant.profil.edit') }}"
                       class="nav-link {{ request()->routeIs('commercant.profil.*') ? 'active' : '' }}"
                       style="color: rgba(255,255,255,.7); padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.25rem; transition: all 0.3s;">
                        <i class="fas fa-user me-2" style="width: 20px;"></i> Mon profil
                    </a>

                    <hr style="border-color: rgba(255, 208, 120, 0.1);">

                    <form action="{{ route('commercant.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="nav-link text-danger"
                                style="background: none; border: none; width: 100%; text-align: left; padding: 0.75rem 1rem; border-radius: 8px; transition: all 0.3s;">
                            <i class="fas fa-sign-out-alt me-2" style="width: 20px;"></i> Déconnexion
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10" style="background: #f8f5f0; min-height: 100vh;">
                <!-- Top Bar -->
                <div class="p-3" style="background: white; border-bottom: 1px solid rgba(255, 208, 120, 0.2);">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle me-3 p-2" style="background: rgba(255, 208, 120, 0.15);">
                                <i class="fas fa-user-circle fa-2x" style="color: #ffd078;"></i>
                            </div>
                            <div>
                                @php
                                    $user = auth()->user();
                                @endphp
                                <h6 class="mb-0 fw-bold" style="color: #2c1a0a;">
                                    {{ $user->prenom ?? '' }} {{ $user->nom ?? 'Utilisateur' }}
                                </h6>
                                <small class="text-muted">
                                    <i class="fas fa-building me-1"></i>
                                    {{ $user->entreprise->nom_commercial ?? 'Aucune entreprise' }}
                                </small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            @if(auth()->user()->entreprise)
                                <div class="px-3 py-2 rounded" style="background: rgba(255, 208, 120, 0.1); border: 1px solid rgba(255, 208, 120, 0.2);">
                                    <i class="fas fa-wallet me-2" style="color: #ffd078;"></i>
                                    <span class="fw-bold" style="color: #2c1a0a;">
                                        {{ number_format(auth()->user()->entreprise->wallet_balance ?? 0, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>
                            @endif

                            <!-- DROPDOWN DE NOTIFICATIONS -->
                            <div class="dropdown">
                                <a class="nav-link position-relative" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #2c1a0a; padding: 0;">
                                    <i class="fas fa-bell fa-lg"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="unreadBadge" style="font-size: 0.6rem; display: none;">
                                        0
                                    </span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notificationsDropdown" style="width: 380px; max-height: 500px; overflow: hidden;">
                                    <div class="text-center p-3" id="notificationLoading">
                                        <div class="spinner-border spinner-border-sm" style="color: #ffd078;" role="status">
                                            <span class="visually-hidden">Chargement...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @php
                                $isPremium = auth()->user()->entreprise && auth()->user()->entreprise->isPremium();
                            @endphp
                            @if($isPremium)
                                <span class="px-3 py-2 rounded fw-bold"
                                      style="background: linear-gradient(135deg, #ffd078, #f0a500); color: #2c1a0a;">
                                    <i class="fas fa-crown me-1"></i> PREMIUM
                                </span>
                            @else
                                <a href="{{ route('commercant.abonnement.offres') }}"
                                   class="btn btn-sm fw-bold"
                                   style="background: linear-gradient(135deg, #ffd078, #f0a500); color: #2c1a0a; border: none; border-radius: 8px;">
                                    <i class="fas fa-crown me-1"></i> Passer Premium
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Messages Flash -->
                <div class="container-fluid p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert"
                             style="border-left: 4px solid #28a745;">
                            <i class="fas fa-check-circle me-2" style="color: #28a745;"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert"
                             style="border-left: 4px solid #dc3545;">
                            <i class="fas fa-exclamation-circle me-2" style="color: #dc3545;"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert"
                             style="border-left: 4px solid #dc3545;">
                            <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Contenu Principal -->
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* Styles globaux du thème */
        .sidebar .nav-link:hover {
            background: rgba(255, 208, 120, 0.1);
            color: #ffd078 !important;
        }

        .sidebar .nav-link.active {
            background: rgba(255, 208, 120, 0.15);
            color: #ffd078 !important;
            border-right: 3px solid #ffd078;
        }

        .card {
            border-radius: 12px !important;
            border: none !important;
            box-shadow: 0 2px 10px rgba(44, 26, 10, 0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(255, 208, 120, 0.3), 0 2px 10px rgba(255, 208, 120, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #ffd078, #f0a500);
            border: none;
            color: #2c1a0a;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 208, 120, 0.4);
            color: #2c1a0a;
        }

        .btn-outline-primary {
            border: 2px solid #ffd078;
            color: #2c1a0a;
            font-weight: 600;
        }

        .btn-outline-primary:hover {
            background: #ffd078;
            border-color: #ffd078;
            color: #2c1a0a;
        }

        .badge-premium {
            background: linear-gradient(135deg, #ffd078, #f0a500);
            color: #2c1a0a;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-weight: 600;
        }

        .stat-card {
            border-left: 4px solid #ffd078;
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(44, 26, 10, 0.06);
            transition: all 0.3s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(255, 208, 120, 0.3);
        }

        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #2c1a0a;
        }

        .stat-card .stat-label {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(255, 208, 120, 0.15);
            color: #ffd078;
            font-size: 1.5rem;
        }

        .table thead th {
            background: rgba(255, 208, 120, 0.08);
            color: #2c1a0a;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #ffd078;
        }

        .table tbody tr {
            transition: background-color 0.2s;
        }

        .table tbody tr:hover {
            background-color: rgba(255, 208, 120, 0.05);
        }

        .form-control:focus, .form-select:focus {
            border-color: #ffd078;
            box-shadow: 0 0 0 0.25rem rgba(255, 208, 120, 0.25);
        }

        .form-floating label {
            color: #6c757d;
        }

        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: #ffd078;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed !important;
                width: 280px !important;
                left: -280px !important;
                transition: left 0.3s ease;
                z-index: 1050;
            }

            .sidebar.show {
                left: 0 !important;
            }

            .col-md-10 {
                width: 100% !important;
            }

            .dropdown-menu {
                position: fixed !important;
                top: 60px !important;
                left: 10px !important;
                right: 10px !important;
                width: auto !important;
                max-width: 100% !important;
            }
        }
    </style>

    @stack('scripts')

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ==========================================
        // GESTION DES NOTIFICATIONS
        // ==========================================

        const dropdown = document.getElementById('notificationsDropdown');
        const menu = document.querySelector('#notificationsDropdown + .dropdown-menu');
        const loading = document.getElementById('notificationLoading');
        const badge = document.getElementById('unreadBadge');

        // Charger les notifications au clic
        if (dropdown) {
            dropdown.addEventListener('click', function(e) {
                if (menu && menu.querySelector('#notificationLoading')) {
                    chargerNotifications();
                }
            });
        }

        function chargerNotifications() {
            if (!loading) return;
            loading.innerHTML = '<div class="spinner-border spinner-border-sm" style="color: #ffd078;" role="status"><span class="visually-hidden">Chargement...</span></div>';

            fetch("/commercant/notifications/latest")
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderNotifications(data);
                    } else {
                        loading.innerHTML = '<p class="text-muted">Erreur de chargement</p>';
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    loading.innerHTML = '<p class="text-muted">Erreur de chargement</p>';
                });
        }

        function renderNotifications(data) {
            const notifications = data.notifications || [];
            const unreadCount = data.unread_count || 0;

            if (notifications.length > 0) {
                let html = `
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom" style="background: #f8f9fa;">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-bell me-2" style="color: #ffd078;"></i>
                            Notifications
                            <span class="badge ms-2" style="background: #ffd078; color: #2c1a0a;">${unreadCount}</span>
                        </h6>
                        ${unreadCount > 0 ?
                            `<button class="btn btn-sm btn-link text-decoration-none" onclick="marquerToutLu()" style="color: #b8860b;">Tout marquer comme lu</button>` :
                            ''
                        }
                    </div>
                    <div style="max-height: 350px; overflow-y: auto;">`;

                notifications.forEach(notification => {
                    const isUnread = !notification.is_read;
                    html += `
                        <div class="dropdown-item notification-item p-3 border-bottom ${isUnread ? 'bg-light' : ''}"
                             style="border-left: 4px solid ${isUnread ? '#ffd078' : 'transparent'};"
                             onclick="window.location.href='${notification.lien || '#'}'">
                            <div class="d-flex align-items-start gap-2">
                                <div class="flex-shrink-0 mt-1">
                                    <i class="fas ${notification.icone || 'fa-bell'} fa-lg" style="color: ${notification.couleur || '#6c757d'};"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <small class="fw-bold ${isUnread ? 'text-dark' : 'text-muted'}">${notification.title}</small>
                                        ${isUnread ? '<span class="badge bg-primary" style="font-size: 0.5rem;">Nouveau</span>' : ''}
                                    </div>
                                    <p class="mb-0 small text-muted">${notification.message.substring(0, 60)}${notification.message.length > 60 ? '...' : ''}</p>
                                    <small class="text-muted" style="font-size: 0.6rem;">
                                        ${new Date(notification.created_at).toLocaleDateString('fr-FR')}
                                    </small>
                                </div>
                                ${isUnread ?
                                    `<button class="btn btn-sm btn-link p-0 text-muted" onclick="event.stopPropagation(); marquerLu(${notification.id})">
                                        <i class="fas fa-check-circle"></i>
                                    </button>` :
                                    ''
                                }
                            </div>
                        </div>
                    `;
                });

                html += `
                    </div>
                    <div class="p-2 text-center border-top">
                        <a href="/commercant/notifications"
                           class="text-decoration-none small" style="color: #b8860b;">
                            Voir toutes les notifications
                            <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                `;

                menu.innerHTML = html;
            } else {
                menu.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-bell fa-3x mb-2" style="color: #ffd078;"></i>
                        <p class="text-muted mb-0">Aucune notification</p>
                    </div>
                `;
            }

            updateBadge(unreadCount);
        }

        function updateBadge(count) {
            if (badge) {
                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
            }
        }

        window.marquerLu = function(id) {
            fetch("/commercant/notifications/" + id + "/mark-read", {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    chargerNotifications();
                    fetchUnreadCount();
                }
            })
            .catch(error => console.error('Erreur:', error));
        };

        window.marquerToutLu = function() {
            fetch("/commercant/notifications/mark-all-read", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    chargerNotifications();
                    fetchUnreadCount();
                }
            })
            .catch(error => console.error('Erreur:', error));
        };

        function fetchUnreadCount() {
            fetch("/commercant/notifications/count-unread")
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateBadge(data.count);
                    }
                })
                .catch(error => console.error('Erreur:', error));
        }

        setInterval(fetchUnreadCount, 30000);
        fetchUnreadCount();

        const sidebar = document.querySelector('.sidebar');
        const toggler = document.querySelector('.navbar-toggler');
        if (toggler) {
            toggler.addEventListener('click', function() {
                sidebar.classList.toggle('show');
            });
        }
    });
    </script>
</body>
</html>
