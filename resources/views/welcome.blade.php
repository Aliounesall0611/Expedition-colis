<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>YONEMAKO</title>

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicons/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <meta name="msapplication-TileImage" content="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <meta name="theme-color" content="#ffffff">

    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet" />

    <style>

        /* Animations */
    @keyframes floatBubble {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(30px, -30px) scale(1.1); }
    }

    @keyframes floatIcon {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }

    /* Effet de survol sur les boutons */
    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 208, 120, 0.4) !important;
    }

    .btn-outline-light:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: #fff;
    }

        /* ============================================ */
        /* EFFET DE SURVOL STYLÉ POUR LES ONGLETS DU MENU */
        /* ============================================ */
        .nav-link {
            position: relative;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem;
            border-radius: 8px !important;
            font-weight: 500 !important;
            overflow: hidden !important;
            z-index: 1 !important;
        }

        /* Effet de fond glissant */
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: linear-gradient(135deg, #ffd078, #ff9f00);
            transition: height 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: -1;
            border-radius: 8px;
        }

        /* Effet de soulignement élégant */
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #ffd078, #ff9f00, #ffd078);
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 3px;
        }

        /* Survol principal */
        .nav-link:hover {
            color: #2c1a0a !important;
            transform: translateY(-2px);
            text-shadow: 0 0 8px rgba(255, 208, 120, 0.5);
        }

        .nav-link:hover::before {
            height: 100%;
        }

        .nav-link:hover::after {
            width: 80%;
        }

        /* Animation de pulsation légère au survol */
        @keyframes gentlePulseNav {
            0% { box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4); }
            70% { box-shadow: 0 0 0 8px rgba(255, 208, 120, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 208, 120, 0); }
        }

        .nav-link:hover {
            animation: gentlePulseNav 0.8s ease-out;
        }

        /* Effet spécial pour le lien actif */
        .nav-link.active {
            background: linear-gradient(135deg, #ffd078, #ff9f00);
            color: #2c1a0a !important;
            box-shadow: 0 4px 15px rgba(255, 208, 120, 0.3);
        }

        .nav-link.active::before {
            display: none;
        }

        .nav-link.active::after {
            background: #2c1a0a;
            height: 3px;
            width: 60%;
        }

        /* Icônes animées au survol */
        .nav-link i {
            transition: transform 0.3s ease, margin-right 0.3s ease;
            display: inline-block;
        }

        .nav-link:hover i {
            transform: translateX(3px) scale(1.1);
        }

        /* Effet de ripple au clic */
        .nav-link:active {
            transform: scale(0.96);
            transition: transform 0.1s;
        }

        /* ============================================ */
        /* OMBRE DYNAMIQUE SUR LA BARRE DE NAVIGATION */
        /* ============================================ */
        .navbar {
            transition: all 0.3s ease-in-out;
            background-color: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
        }

        /* État normal - ombre légère */
        .navbar.navbar-scrolled {
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12), 0 2px 5px rgba(0, 0, 0, 0.05) !important;
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
            background-color: rgba(255, 255, 255, 1) !important;
        }

        /* Style des boutons de service avec effet au survol uniquement */
.service-btn {
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.service-btn:hover {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
}

.service-btn:active {
    transform: translateY(0);
}

/* Effet de ripple au clic */
.service-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.service-btn:active::before {
    width: 300px;
    height: 300px;
}

/* Animation des modales */
.modal.fade .modal-dialog {
    transform: scale(0.8);
    transition: transform 0.3s ease-out;
}

.modal.show .modal-dialog {
    transform: scale(1);
}

.modal-content {
    border: none;
    border-radius: 15px;
    overflow: hidden;
}

.modal-header {
    border-bottom: none;
}

.modal-footer {
    border-top: none;
    background-color: #f8f9fa;
}

        /* Animation de l'ombre au scroll */
        @keyframes shadowFadeIn {
            from {
                box-shadow: 0 0 0 rgba(0, 0, 0, 0);
            }
            to {
                box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12), 0 2px 5px rgba(0, 0, 0, 0.05);
            }
        }

        @keyframes shadowFadeOut {
            from {
                box-shadow: 0 5px 25px rgba(0, 0, 0, 0.12), 0 2px 5px rgba(0, 0, 0, 0.05);
            }
            to {
                box-shadow: 0 0 0 rgba(0, 0, 0, 0);
            }
        }

        .navbar.navbar-scrolled {
            animation: shadowFadeIn 0.3s ease-out forwards;
        }

        /* Ombre supplémentaire pour un effet plus prononcé au scroll profond */
        .navbar.navbar-scrolled-deep {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15), 0 3px 8px rgba(0, 0, 0, 0.08) !important;
            background-color: rgba(255, 255, 255, 1) !important;
        }

        /* Version mobile - ajustements */
        @media (max-width: 991px) {
            .nav-link {
                margin: 0.25rem 0;
                text-align: center;
            }

            .nav-link::before {
                border-radius: 8px;
            }

            .nav-link:hover::after {
                width: 40%;
            }

            .navbar.navbar-scrolled {
                padding-top: 0.3rem !important;
                padding-bottom: 0.3rem !important;
            }
        }

        /* Animation d'entrée au chargement de la page */
        .navbar-nav .nav-item {
            opacity: 0;
            transform: translateY(-20px);
            animation: navItemFadeIn 0.5s ease forwards;
        }

        @keyframes navItemFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar-nav .nav-item:nth-child(1) { animation-delay: 0.1s; }
        .navbar-nav .nav-item:nth-child(2) { animation-delay: 0.2s; }
        .navbar-nav .nav-item:nth-child(3) { animation-delay: 0.3s; }
        .navbar-nav .nav-item:nth-child(4) { animation-delay: 0.4s; }
        .navbar-nav .nav-item:nth-child(5) { animation-delay: 0.5s; }

        /* Style du scroll au survol du menu */
        .navbar-nav {
            scroll-behavior: smooth;
        }

        /* Effet de brillance sur le logo au scroll */
        .navbar.navbar-scrolled .navbar-brand img {
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
            transition: filter 0.3s ease;
        }

        /* Transition du bouton de connexion */
        .navbar.navbar-scrolled .btn-primary {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .navbar.navbar-scrolled .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .alert-light {
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animation du titre */
        .animated-title {
            animation: gradientShift 3s linear infinite;
            display: inline-block;
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% center;
            }
            100% {
                background-position: 200% center;
            }
        }

        /* Animation de pulsation du bouton */
        @keyframes gentlePulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4);
            }
            50% {
                transform: scale(1.02);
                box-shadow: 0 5px 15px rgba(255, 208, 120, 0.3);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4);
            }
        }

        #searchBtn {
            transition: all 0.3s ease;
            animation: gentlePulse 2s infinite;
        }

        #searchBtn:hover {
            animation: none;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 208, 120, 0.4);
        }

        /* Typewriter effect pour le placeholder */
        @keyframes typingPulse {
            0% { border-left-color: #ffd078; }
            50% { border-left-color: #2c1a0a; }
            100% { border-left-color: #ffd078; }
        }

        .search-typing {
            animation: typingPulse 1s infinite;
        }

        /* Animation de chargement */
        @keyframes loadingSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #ffd078;
            border-top-color: #2c1a0a;
            border-radius: 50%;
            animation: loadingSpin 0.8s linear infinite;
        }

        /* Animation de la carte de résultat */
        .result-card {
            transition: all 0.3s ease;
            animation: fadeInUp 0.5s ease-out;
        }

        /* Animation pour le calcul de tarif */
        @keyframes gentlePulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4);
            }
            50% {
                transform: scale(1.02);
                box-shadow: 0 5px 15px rgba(255, 208, 120, 0.3);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4);
            }
        }

        #calculerBtn {
            transition: all 0.3s ease;
            animation: gentlePulse 2s infinite;
        }

        #calculerBtn:hover {
            animation: none;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 208, 120, 0.4);
        }

        .resultat-appear {
            animation: fadeInUp 0.5s ease-out;
        }

        .form-control:focus, .form-select:focus {
            border-color: #ffd078;
            box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
        }

        .form-select, .form-control {
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-select:focus, .form-control:focus {
            border-color: #ffd078;
            box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
        }

        .form-check-input:checked {
            background-color: #ffd078;
            border-color: #ffd078;
        }

        .form-check-input:focus {
            border-color: #ffd078;
            box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
        }

        .result-card {
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .info-card {
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .hover-card {
            transition: all 0.3s ease-in-out !important;
        }

        .hover-card:hover {
            transform: translateY(-10px) !important;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
        }

        .counter-box {
            animation: countUp 0.5s ease-out;
        }

        @keyframes countUp {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>

  </head>

  <body>

    <main class="main" id="top">
      <nav class="py-3 navbar navbar-expand-lg navbar-light fixed-top d-block" data-navbar-on-scroll="data-navbar-on-scroll" id="mainNavbar">
        <div class="container">
          <a class="navbar-brand" href="index.html">
            <img src="{{ asset('logo-transport.png') }}" height="45" alt="logo" />
          </a>
          <span style="font-weight:bolder;">YONEMAKO</span>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="mt-4 collapse navbar-collapse border-top border-lg-0 mt-lg-0" id="navbarSupportedContent">
            <ul class="pt-2 navbar-nav ms-auto pt-lg-0 font-base">
              <li class="px-2 nav-item">
                <a class="nav-link" aria-current="page" href="#home">
                  <i class="fas fa-home me-1"></i>Accueil
                </a>
              </li>
              <li class="px-2 nav-item">
                <a class="nav-link" href="#services">
                  <i class="fas fa-concierge-bell me-1"></i>Nos Services
                </a>
              </li>
              <li class="px-2 nav-item">
                <a class="nav-link" href="#tracking">
                  <i class="fas fa-search-location me-1"></i>Suivre un Colis
                </a>
              </li>
              <li class="px-2 nav-item">
                <a class="nav-link" href="#tarif">
                  <i class="fas fa-tags me-1"></i>Tarifs
                </a>
              </li>
            </ul>
          </div>
          <a class="order-1 btn btn-primary order-lg-0 ms-lg-3" href="{{ route('login') }}">Connexion</a>

        </div>
      </nav>

      <!-- Rest of your content remains exactly the same -->
      <section class="pb-0 py-xxl-10" id="home">
        <div class="bg-holder bg-size" style="background-image:url({{ asset('assets/img/gallery/hero-header-bg.png') }});background-position:top center;background-size:cover;">
        </div>

        <div class="container">
          <div class="row align-items-center">
            <div class="col-md-5 col-xl-6 col-xxl-7 order-0 order-md-1 text-end"><img class="pt-7 pt-md-0 w-100" src="{{ asset('assets/img/illustrations/hero.png') }}" alt="hero-header" /></div>
            <div class="py-8 text-center col-md-75 col-xl-6 col-xxl-5 text-md-start">
              <h1 class="fw-normal fs-6 fs-xxl-7">Une solution simple pour expédier vos colis.</h1>
              <p class="mb-5 fs-1">Envoyez et suivez vos colis en ligne, <br />de votre bureau jusqu’au domicile de vos clients, en toute sécurité.</p><a class="btn btn-primary me-2" href="#services" role="button">Nos Services<i class="fas fa-arrow-right ms-2"></i></a>
            </div>
          </div>
        </div>
      </section>

<!-- Services section -->
<section class="py-7" id="services" container-xl="container-xl">
  <div class="container">
    <div class="row justify-content-center">
      <div class="mb-3 text-center col-md-8 col-lg-5">
        <h5 class="text-danger">SERVICES</h5>
        <h2>Nos services pour vous</h2>
      </div>
    </div>
    <div class="row h-100 justify-content-center">
      <div class="pt-4 col-md-4 px-md-2 px-lg-3">
        <div class="card h-100 px-lg-5 card-span">
          <div class="card-body d-flex flex-column justify-content-around">
            <div class="pt-5 text-center">
              <img class="img-fluid" src="{{ asset('assets/img/icons/icons-camion.png') }}" alt="..." />
              <h5 class="my-4">Expedition de colis</h5>
            </div>
            <p>Expédiez ou recevez vos colis de ville en ville en toute sécurité, sous 48 à 72 heures.</p>
            <div class="my-5 text-center">
              <div class="d-grid">
                <button class="btn btn-outline-danger service-btn" data-bs-toggle="modal" data-bs-target="#modalExpedition" type="button">
                  Voir plus <i class="fas fa-arrow-right ms-2"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="pt-4 col-md-4 px-md-2 px-lg-3">
        <div class="card h-100 px-lg-5 card-span">
          <div class="card-body d-flex flex-column justify-content-around">
            <div class="pt-5 text-center">
              <img class="img-fluid" src="{{ asset('assets/img/icons/livraison-domicile.png') }}" alt="..." />
              <h5 class="my-4">Livraison à domicile</h5>
            </div>
            <p>Nous livrons vos colis directement à domicile dans toute la ville, en moins de 48 heures, avec un suivi à chaque étape.</p>
            <div class="my-5 text-center">
              <div class="d-grid">
                <button class="btn btn-outline-danger service-btn" data-bs-toggle="modal" data-bs-target="#modalLivraison" type="button">
                  Voir plus <i class="fas fa-arrow-right ms-2"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="pt-4 col-md-4 px-md-2 px-lg-3">
        <div class="card h-100 px-lg-5 card-span">
          <div class="card-body d-flex flex-column justify-content-around">
            <div class="pt-5 text-center">
              <img class="img-fluid" src="{{ asset('assets/img/icons/recherche-colis.png') }}" alt="..." />
              <h5 class="my-4">Suivre vos colis</h5>
            </div>
            <p>Vous pouvez rechercher le statut de vos colis en étant client et depuis chez vous via le numero de référence du colis.</p>
            <div class="my-5 text-center">
              <div class="d-grid">
                <button class="btn btn-outline-danger service-btn" data-bs-toggle="modal" data-bs-target="#modalSuivi" type="button">
                  Voir plus <i class="fas fa-arrow-right ms-2"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================ -->
<!-- ESPACE COMMERCANT - BANNIÈRE PUBLICITAIRE -->
<!-- ============================================ -->
<section class="py-5" id="espace-commercant" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 30%, #ffd078 80%, #ff9f00 100%); position: relative; overflow: hidden;">
    <!-- Effet de fond animé -->
    <div style="position: absolute; top: -50%; right: -20%; width: 500px; height: 500px; background: rgba(255, 208, 120, 0.1); border-radius: 50%; animation: floatBubble 8s ease-in-out infinite;"></div>
    <div style="position: absolute; bottom: -30%; left: -10%; width: 300px; height: 300px; background: rgba(255, 255, 255, 0.05); border-radius: 50%; animation: floatBubble 6s ease-in-out infinite reverse;"></div>

    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center">
            <div class="col-lg-7 text-white">
                <div class="mb-3">
                    <span class="badge" style="background: rgba(255, 255, 255, 0.2); color: #ffd078; padding: 0.5rem 1rem; font-size: 0.8rem;">
                        <i class="fas fa-store me-2"></i>NOUVEAU
                    </span>
                </div>
                <h2 class="display-4 fw-bold mb-3 text-white" style="text-shadow: 0 2px 10px #ffd078;">
                    <i class="fas fa-store me-2" style="color: #ffd078;"></i>
                    Espace Commerçant
                </h2>
                <p class="lead mb-4" style="font-size: 1.2rem; opacity: 0.9;">
                    Gérez vos expéditions en toute autonomie.
                    <br class="d-none d-md-block">
                    Créez, suivez et gérez vos colis depuis votre espace dédié.
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle p-2 me-2" style="background: rgba(255, 208, 120, 0.2);">
                                <i class="fas fa-boxes text-white"></i>
                            </div>
                            <span style="color: rgba(255,255,255,0.9);">Gestion simplifiée des colis</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle p-2 me-2" style="background: rgba(255, 208, 120, 0.2);">
                                <i class="fas fa-wallet text-white"></i>
                            </div>
                            <span style="color: rgba(255,255,255,0.9);">Paiement en ligne sécurisé</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle p-2 me-2" style="background: rgba(255, 208, 120, 0.2);">
                                <i class="fas fa-truck text-white"></i>
                            </div>
                            <span style="color: rgba(255,255,255,0.9);">Suivi en temps réel</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle p-2 me-2" style="background: rgba(255, 208, 120, 0.2);">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <span style="color: rgba(255,255,255,0.9);">Statistiques et rapports</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('commercant.register') }}" class="btn btn-lg" style="background: #ffd078; color: #2c1a0a; padding: 0.75rem 2rem; border-radius: 50px; font-weight: 600; box-shadow: 0 4px 15px rgba(255, 208, 120, 0.3); transition: all 0.3s ease;">
                        <i class="fas fa-user-plus me-2"></i>Créer un compte commerçant
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-lg btn-outline-light" style="border-radius: 50px; padding: 0.75rem 2rem; font-weight: 600;">
                        <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <div style="position: relative;">
                    <div class="rounded-circle" style="width: 300px; height: 300px; background: rgba(255, 208, 120, 0.15); margin: 0 auto; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(255, 208, 120, 0.2);">
                        <div style="text-align: center;">
                            <i class="fas fa-store fa-5x" style="color: #ffd078;"></i>
                            <div class="mt-3">
                                <span class="badge" style="background: #ffd078; color: #2c1a0a; font-size: 0.9rem; padding: 0.5rem 1.5rem;">
                                    <i class="fas fa-crown me-1"></i> Premium
                                </span>
                            </div>
                            <div class="mt-2">
                                <span style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">+ de 500 commerçants</span>
                            </div>
                        </div>
                    </div>
                    <!-- Petites icônes flottantes -->
                    <div style="position: absolute; top: -20px; right: 20px; animation: floatIcon 3s ease-in-out infinite;">
                        <div class="rounded-circle p-3" style="background: #ffd078; box-shadow: 0 4px 15px rgba(255, 208, 120, 0.3);">
                            <i class="fas fa-box-open" style="color: #2c1a0a;"></i>
                        </div>
                    </div>
                    <div style="position: absolute; bottom: 10px; left: -10px; animation: floatIcon 4s ease-in-out infinite reverse;">
                        <div class="rounded-circle p-3" style="background: #ffd078; box-shadow: 0 4px 15px rgba(255, 208, 120, 0.3);">
                            <i class="fas fa-truck" style="color: #2c1a0a;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

      <!-- Stats section -->
      <section class="pb-0 pt-7">
        <div class="container">
          <div class="row">
            <div class="mb-5 col-6 col-lg">
              <div class="text-center"><img src="{{ asset('assets/img/icons/icons-agence.png') }}" alt="..." />
                <h1 class="mt-4 text-primary">12+</h1>
                <h5 class="text-800">Agences</h5>
              </div>
            </div>
            <div class="mb-5 col-6 col-lg">
              <div class="text-center"><img src="{{ asset('assets/img/icons/icons-agent.png') }}" alt="..." />
                <h1 class="mt-4 text-primary">12+</h1>
                <h5 class="text-800">Agents</h5>
              </div>
            </div>
            <div class="mb-5 col-6 col-lg">
              <div class="text-center"><img src="{{ asset('assets/img/icons/icons-convoyeur.png') }}" alt="..." />
                <h1 class="mt-4 text-primary">6+</h1>
                <h5 class="text-800">Convoyeurs</h5>
              </div>
            </div>
            <div class="mb-5 col-6 col-lg">
              <div class="text-center"><img src="{{ asset('assets/img/icons/icons-livreur.png') }}" alt="..." />
                <h1 class="mt-4 text-primary">15+</h1>
                <h5 class="text-800">Livreurs</h5>
              </div>
            </div>
            <div class="mb-5 col-6 col-lg">
              <div class="text-center"><img src="{{ asset('assets/img/icons/icons-colis.png') }}" alt="..." />
                <h1 class="mt-4 text-primary">130+</h1>
                <h5 class="text-800">Colis</h5>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Tracking section -->
      <section class="py-5" id="tracking" style="background: linear-gradient(135deg, #f5efe0 0%, #fff8f0 100%);">
        <div class="container">
          <div class="text-center mb-5">
            <div class="d-flex justify-content-center mb-3">
              <div class="rounded-circle bg-white shadow-sm p-3" style="width: 70px; height: 70px;">
                <i class="fas fa-search-location fa-2x" style="color: #ffd078;"></i>
              </div>
            </div>
            <h2 class="mb-2 fw-bold" style="background: linear-gradient(90deg, #b8860b, #ffd078, #b8860b); background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; display: inline-block;">
              <i class="fas fa-search-location me-2"></i>Suivre un colis
            </h2>
            <p class="text-muted">
              Entrez votre numéro de référence pour connaître le statut de votre colis
            </p>
          </div>

          <div class="row justify-content-center">
            <div class="col-lg-8">
              <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4 p-lg-5">
                  <div class="row g-2 align-items-end">
                    <div class="col-md-8">
                      <label class="form-label fw-semibold" style="color: #b8860b;">
                        <i class="fas fa-hashtag me-1" style="color: #ffd078;"></i>
                        Référence du colis
                      </label>
                      <div class="input-group">
                        <span class="input-group-text" style="background: #ffd078; border: none;">
                          <i class="fas fa-box" style="color: #2c1a0a;"></i>
                        </span>
                        <input type="text"
                               id="reference"
                               class="form-control form-control-lg"
                               placeholder="Ex: YNM-DK-0001"
                               autocomplete="off">
                      </div>
                      <div class="form-text mt-2">
                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                        Saisissez la référence exacte de votre colis
                      </div>
                    </div>
                    <div class="col-md-4">
                      <button type="button" class="btn btn-lg w-100" id="searchBtn" style="background: #ffd078; color: #2c1a0a; border: none; height: 48px;">
                        <i class="fas fa-search me-2"></i>Rechercher
                      </button>
                    </div>
                  </div>

                  <div id="loader" class="text-center mt-4" style="display: none;">
                    <div class="spinner-border" style="color: #ffd078;" role="status">
                      <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="text-muted mt-2">Recherche en cours...</p>
                  </div>

                  <div id="resultContainer" class="mt-4" style="display: none;"></div>

                  <div id="errorMessage" class="mt-4" style="display: none;">
                    <div class="alert alert-danger border-0 shadow-sm">
                      <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                          <strong>Colis non trouvé</strong><br>
                          <span id="errorText"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

   <!-- Testimonials section avec carrousel -->
<section class="py-7" id="testimonials" style="background: linear-gradient(135deg, #f5efe0 0%, #fff8f0 100%);">
  <div class="container">
    <div class="text-center mb-5">
      <div class="d-inline-block p-3 rounded-circle bg-white shadow-sm mb-3">
        <i class="fas fa-users fa-2x" style="color: #ffd078;"></i>
      </div>
      <h5 class="text-danger fw-bold">ILS NOUS FONT CONFIANCE</h5>
      <h2 class="fw-bold" style="color: #b8860b;">Ce que disent nos clients</h2>
      <p class="text-muted">Plus de 1000 clients satisfaits à travers le Sénégal</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <!-- Témoignage 1 -->
            <div class="carousel-item active">
              <div class="card border-0 shadow-lg rounded-4 mx-auto" style="max-width: 800px;">
                <div class="card-body p-5 text-center">
                  <div class="mb-4">
                    <div class="d-inline-block rounded-circle bg-warning bg-opacity-10 p-3">
                      <i class="fas fa-quote-left fa-2x" style="color: #ffd078;"></i>
                    </div>
                  </div>
                  <p class="card-text mb-4" style="font-style: italic; font-size: 1rem; line-height: 1.6;">
                    "J'ai reçu mon colis en seulement 48h ! Le suivi en ligne est très pratique, j'ai pu suivre mon colis à chaque étape."
                  </p>
                  <div class="text-warning mb-3">
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                  </div>
                  <div class="d-flex align-items-center justify-content-center">
                    <img src="{{ asset('female.webp') }}" alt="Client" class="rounded-circle me-3" width="50" height="50" style="object-fit: cover;">
                    <div class="text-start">
                      <h6 class="mb-0 fw-bold">Marième Diop</h6>
                      <small class="text-muted">Cliente depuis 2024</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Témoignage 2 -->
            <div class="carousel-item">
              <div class="card border-0 shadow-lg rounded-4 mx-auto" style="max-width: 800px;">
                <div class="card-body p-5 text-center">
                  <div class="mb-4">
                    <div class="d-inline-block rounded-circle bg-warning bg-opacity-10 p-3">
                      <i class="fas fa-quote-left fa-2x" style="color: #ffd078;"></i>
                    </div>
                  </div>
                  <p class="card-text mb-4" style="font-style: italic; font-size: 1rem; line-height: 1.6;">
                    "Service impeccable ! Mes colis arrivent toujours en parfait état. Le personnel est très professionnel et à l'écoute."
                  </p>
                  <div class="text-warning mb-3">
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                  </div>
                  <div class="d-flex align-items-center justify-content-center">
                    <img src="{{ asset('male1.jpg') }}" alt="Client" class="rounded-circle me-3" width="50" height="50" style="object-fit: cover;">
                    <div class="text-start">
                      <h6 class="mb-0 fw-bold">Abdoulaye Sow</h6>
                      <small class="text-muted">Client professionnel</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Témoignage 3 -->
            <div class="carousel-item">
              <div class="card border-0 shadow-lg rounded-4 mx-auto" style="max-width: 800px;">
                <div class="card-body p-5 text-center">
                  <div class="mb-4">
                    <div class="d-inline-block rounded-circle bg-warning bg-opacity-10 p-3">
                      <i class="fas fa-quote-left fa-2x" style="color: #ffd078;"></i>
                    </div>
                  </div>
                  <p class="card-text mb-4" style="font-style: italic; font-size: 1rem; line-height: 1.6;">
                    "Le service client est réactif et très aidant. J'ai eu un souci avec mon colis et ils ont tout résolu rapidement."
                  </p>
                  <div class="text-warning mb-3">
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                    <i class="fas fa-star fa-sm"></i>
                  </div>
                  <div class="d-flex align-items-center justify-content-center">
                    <img src="{{ asset('female.webp') }}" alt="Client" class="rounded-circle me-3" width="50" height="50" style="object-fit: cover;">
                    <div class="text-start">
                      <h6 class="mb-0 fw-bold">Fatou Ndiaye</h6>
                      <small class="text-muted">E-commerçante</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Boutons de navigation -->
          <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev" style="width: 5%;">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true" style="background-color: #ffd078 !important;"></span>
            <span class="visually-hidden">Précédent</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next" style="width: 5%;">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true" style="background-color: #ffd078 !important;"></span>
            <span class="visually-hidden">Suivant</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Statistiques -->
    <div class="row mt-5 pt-3">
      <div class="col-12">
        <div class="bg-white rounded-4 p-4 shadow-sm">
          <div class="row text-center">
            <div class="col-md-3 mb-3 mb-md-0">
              <div class="counter-box">
                <div class="display-6 fw-bold" style="color: #b8860b; font-size: 1.75rem;">
                  <span class="counter">98</span>%
                </div>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">Satisfaction client</p>
              </div>
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
              <div class="counter-box">
                <div class="display-6 fw-bold" style="color: #b8860b; font-size: 1.75rem;">
                  <span class="counter">24</span>/7
                </div>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">Support disponible</p>
              </div>
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
              <div class="counter-box">
                <div class="display-6 fw-bold" style="color: #b8860b; font-size: 1.75rem;">
                  <span class="counter">1000</span>+
                </div>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">Colis livrés</p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="counter-box">
                <div class="display-6 fw-bold" style="color: #b8860b; font-size: 1.75rem;">
                  <span class="counter">48</span>h
                </div>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">Livraison express</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

      <!-- Tarif section -->
      <section class="py-5" id="tarif" style="background: linear-gradient(135deg, #f5efe0 0%, #fff8f0 100%);">
        <div class="container">
          <div class="text-center mb-5">
            <div class="d-inline-block p-3 rounded-circle bg-white shadow-sm mb-3">
              <i class="fas fa-calculator fa-2x" style="color: #ffd078;"></i>
            </div>
            <h2 class="fw-bold" style="color: #b8860b;">Simulation de tarif</h2>
            <p class="text-muted">Estimez instantanément le coût de votre expédition</p>
          </div>

          <div class="row justify-content-center">
            <div class="col-lg-8">
              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-lg-5">
                  <form id="tarifForm" class="needs-validation" novalidate>
                    @csrf

                    @php
                        if(!isset($bureaux)) {
                            $bureaux = \App\Models\Bureau::orderBy('nom')->get();
                        }
                    @endphp

                    <div class="mb-4">
                      <label class="form-label fw-semibold" style="color: #b8860b;">
                        <i class="fas fa-map-marker-alt me-2" style="color: #ffd078;"></i>
                        Bureau d'origine
                      </label>
                      <select name="origine_id" id="origine_id" class="form-select form-select-lg" required>
                        <option value="">-- Sélectionnez un bureau --</option>
                        @foreach($bureaux as $bureau)
                          <option value="{{ $bureau->id }}">
                            {{ $bureau->nom }}
                          </option>
                        @endforeach
                      </select>
                    </div>

                    <div class="mb-4">
                      <label class="form-label fw-semibold" style="color: #b8860b;">
                        <i class="fas fa-flag-checkered me-2" style="color: #ffd078;"></i>
                        Bureau de destination
                      </label>
                      <select name="destination_id" id="destination_id" class="form-select form-select-lg" required>
                        <option value="">-- Sélectionnez un bureau --</option>
                        @foreach($bureaux as $bureau)
                          <option value="{{ $bureau->id }}">
                            {{ $bureau->nom }}
                          </option>
                        @endforeach
                      </select>
                    </div>

                    <div class="mb-4">
                      <label class="form-label fw-semibold" style="color: #b8860b;">
                        <i class="fas fa-weight-hanging me-2" style="color: #ffd078;"></i>
                        Poids (kg)
                      </label>
                      <div class="input-group">
                        <input type="number"
                               step="0.1"
                               min="0.1"
                               name="poids"
                               id="poids"
                               class="form-control form-control-lg"
                               placeholder="Exemple : 2.5"
                               required>
                        <span class="input-group-text" style="background: #ffd078; color: #2c1a0a;">
                          kg
                        </span>
                      </div>
                      <div class="form-text">Minimum 0.1 kg</div>
                    </div>

                    <div class="mb-4">
                      <label class="form-label fw-semibold" style="color: #b8860b;">
                        <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                        Type de colis
                      </label>
                      <div class="d-flex gap-3">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="type_colis" id="colisStandard" value="COLIS" checked>
                          <label class="form-check-label" for="colisStandard">
                            📦 Colis standard
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="type_colis" id="courrier" value="COURIER">
                          <label class="form-check-label" for="courrier">
                            ✉️ Courrier
                          </label>
                        </div>
                      </div>
                      <div class="form-text">Le courrier bénéficie d'un tarif préférentiel</div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100" id="calculerBtn" style="background: #ffd078; border: none; color: #2c1a0a;">
                      <i class="fas fa-calculator me-2"></i>Calculer le tarif
                      <span id="calculerSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                    </button>

                    <div id="resultatTarif" class="mt-4" style="display: none;">
                      <div class="alert border-0 p-4" style="background: #fff8f0; border-left: 4px solid #ffd078 !important;">
                        <div class="d-flex align-items-center">
                          <div class="me-3">
                            <div class="rounded-circle bg-white p-2">
                              <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                            </div>
                          </div>
                          <div>
                            <small class="text-muted text-uppercase">Tarif estimé</small>
                            <div>
                              <span id="tarifMontant" class="fw-bold" style="font-size: 2rem; color: #b8860b;">0</span>
                              <span class="fw-bold" style="font-size: 1.2rem;"> F CFA</span>
                            </div>
                            <small class="text-muted">
                              <i class="fas fa-route me-1"></i>
                              <span id="trajetInfo"></span>
                            </small>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div id="errorMessage" class="mt-3" style="display: none;">
                      <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <span id="errorText"></span>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Footer -->
      <section class="pt-5 pb-0 bg-900">
        <div class="container">
          <div class="row">
            <div class="mb-4 col-12 col-sm-12 col-lg-6 order-0 order-sm-0"><a class="text-decoration-none" href="#"><img src="{{ asset('logo-transport.png') }}" height="51" alt="" />YONEMAKO</a>
              <p class="my-4 text-500">Service d’expédition et de livraison de colis<br />avec suivi en ligne.</p>
            </div>
            <div class="order-2 mb-3 col-6 col-sm-4 col-lg-2 order-sm-1">
              <h5 class="mb-4 lh-lg fw-bold text-light font-sans-serif">Liens utiles</h5>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><a class="text-500" href="#home">Accueil</a></li>
                <li class="lh-lg"><a class="text-500" href="#tracking">Suivre un colis</a></li>
                <li class="lh-lg"><a class="text-500" href="#tarif">Calculer un tarif</a></li>
                <li class="lh-lg"><a class="text-500" href="{{ route('login') }}">Connexion</a></li>
              </ul>
            </div>
            <div class="order-3 mb-3 col-6 col-sm-4 col-lg-2 order-sm-2">
              <h5 class="mb-4 lh-lg fw-bold text-light font-sans-serif">Services</h5>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><a class="text-500" href="#services">Expedition de colis</a></li>
                <li class="lh-lg"><a class="text-500" href="#services">Livraison à domicile</a></li>
                <li class="lh-lg"><a class="text-500" href="#tracking">Tracking colis</a></li>
              </ul>
            </div>
            <div class="order-3 mb-3 col-6 col-sm-4 col-lg-2 order-sm-2">
              <h5 class="mb-4 lh-lg fw-bold text-light font-sans-serif">Contact</h5>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><a class="text-500" href="#!">Agence principale</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Bambey, Sénégal</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Tel :+221-33-xxx-xx-xx</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Email:yonemako@gmail.com</a></li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      <section class="py-0 bg-1000">
        <div class="container">
          <div class="py-4 row justify-content-md-between justify-content-evenly">
            <div class="d-flex justify-content-between">
              <small class="text-white-50">© {{ date('Y') }} Expédition Colis. Tous droits réservés.</small>
              <small class="text-white-50">Projet académique – Développement web UADB</small>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Modal Expédition de colis -->
<div class="modal fade" id="modalExpedition" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #ffd078, #ff9f00);">
        <h5 class="modal-title fw-bold">
          <i class="fas fa-truck me-2"></i>Expédition de colis
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-4">
          <img src="{{ asset('assets/img/icons/icons-camion.png') }}" alt="Expedition" style="width: 80px;">
        </div>
        <h4 class="text-center mb-3">Service d'expédition rapide et sécurisé</h4>
        <div class="row">
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Livraison sous 48-72h</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Assurance colis incluse</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Suivi en temps réel</li>
            </ul>
          </div>
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Emballage professionnel</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Tarifs dégressifs</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Service client 7j/7</li>
            </ul>
          </div>
        </div>
        <div class="alert alert-warning mt-3">
          <i class="fas fa-info-circle me-2"></i>
          <strong>Information :</strong> Pour les colis de plus de 30kg, contactez notre service commercial.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Livraison à domicile -->
<div class="modal fade" id="modalLivraison" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #ffd078, #ff9f00);">
        <h5 class="modal-title fw-bold">
          <i class="fas fa-home me-2"></i>Livraison à domicile
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-4">
          <img src="{{ asset('assets/img/icons/livraison-domicile.png') }}" alt="Livraison" style="width: 80px;">
        </div>
        <h4 class="text-center mb-3">Livraison directe à votre porte</h4>
        <div class="row">
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Livraison express -48h</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Créneau horaire personnalisé</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Livreur dédié</li>
            </ul>
          </div>
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Notification SMS/Email</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Livraison le samedi</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Réexpédition possible</li>
            </ul>
          </div>
        </div>
        <div class="alert alert-info mt-3">
          <i class="fas fa-clock me-2"></i>
          <strong>Horaires de livraison :</strong> Lundi au Vendredi 8h-18h, Samedi 8h-13h
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Suivi de colis -->
<div class="modal fade" id="modalSuivi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #ffd078, #ff9f00);">
        <h5 class="modal-title fw-bold">
          <i class="fas fa-search-location me-2"></i>Suivi de colis
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-4">
          <img src="{{ asset('assets/img/icons/recherche-colis.png') }}" alt="Suivi" style="width: 80px;">
        </div>
        <h4 class="text-center mb-3">Suivez vos colis en temps réel</h4>
        <div class="row">
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Statut en direct</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Notifications automatiques</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Historique des trajets</li>
            </ul>
          </div>
          <div class="col-md-6">
            <ul class="list-unstyled">
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Localisation GPS</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Preuve de livraison</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Service client 24/7</li>
            </ul>
          </div>
        </div>
        <div class="mt-3 p-3 bg-light rounded">
          <div class="d-flex align-items-center">
            <div class="me-3">
              <i class="fas fa-mobile-alt fa-2x" style="color: #ffd078;"></i>
            </div>
            <div>
              <strong>Application mobile disponible</strong><br>
              <small>Téléchargez notre app pour suivre vos colis où que vous soyez</small>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

    <script src="{{ asset('vendors/@popperjs/popper.min.js') }}"></script>
    <script src="{{ asset('vendors/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('vendors/is/is.min.js') }}"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=window.scroll"></script>
    <script src="vendors/fontawesome/all.min.js"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>

    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet">

    <script>
      // ============================================
      // OMBRE DYNAMIQUE SUR LA BARRE DE NAVIGATION
      // ============================================
      document.addEventListener('DOMContentLoaded', function() {
          const navbar = document.getElementById('mainNavbar');
          let lastScrollY = window.scrollY;

          function handleNavbarShadow() {
              const currentScrollY = window.scrollY;

              // Ajouter ou retirer la classe en fonction du défilement
              if (currentScrollY > 50) {
                  if (!navbar.classList.contains('navbar-scrolled')) {
                      navbar.classList.add('navbar-scrolled');
                  }
                  // Ajouter une ombre plus prononcée après 200px de défilement
                  if (currentScrollY > 200) {
                      navbar.classList.add('navbar-scrolled-deep');
                  } else {
                      navbar.classList.remove('navbar-scrolled-deep');
                  }
              } else {
                  navbar.classList.remove('navbar-scrolled');
                  navbar.classList.remove('navbar-scrolled-deep');
              }

              lastScrollY = currentScrollY;
          }

          // Écouter l'événement de défilement
          window.addEventListener('scroll', handleNavbarShadow);

          // Appel initial pour vérifier la position au chargement
          handleNavbarShadow();

          // ============================================
          // SUIVI DE COLIS
          // ============================================
          const searchBtn = document.getElementById('searchBtn');
          const referenceInput = document.getElementById('reference');
          const resultContainer = document.getElementById('resultContainer');
          const loader = document.getElementById('loader');

          if (searchBtn && referenceInput) {
              function searchColis() {
                  const reference = referenceInput.value.trim();

                  if (!reference) {
                      showError('Veuillez saisir une référence de colis');
                      return;
                  }

                  if (loader) loader.style.display = 'block';
                  if (resultContainer) {
                      resultContainer.style.display = 'none';
                      resultContainer.innerHTML = '';
                  }

                  fetch(`/suivi/rechercher?reference=${encodeURIComponent(reference)}`, {
                      method: 'GET',
                      headers: {
                          'X-Requested-With': 'XMLHttpRequest',
                          'Accept': 'text/html, application/json'
                      }
                  })
                  .then(response => response.text())
                  .then(html => {
                      if (loader) loader.style.display = 'none';
                      if (resultContainer) {
                          resultContainer.innerHTML = html;
                          resultContainer.style.display = 'block';
                          resultContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                      }
                  })
                  .catch(error => {
                      if (loader) loader.style.display = 'none';
                      console.error('Erreur:', error);
                      showError('Une erreur est survenue. Veuillez réessayer.');
                  });
              }

              function showError(message) {
                  const errorDiv = document.getElementById('errorMessage');
                  const errorText = document.getElementById('errorText');

                  if (errorText) errorText.innerHTML = message;
                  if (errorDiv) {
                      errorDiv.style.display = 'block';
                      if (resultContainer) resultContainer.style.display = 'none';
                      errorDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });

                      setTimeout(() => {
                          errorDiv.style.display = 'none';
                      }, 5000);
                  }
              }

              searchBtn.addEventListener('click', searchColis);
              referenceInput.addEventListener('keypress', function(e) {
                  if (e.key === 'Enter') searchColis();
              });
          }

          // ============================================
          // EFFET TYPEWRITER POUR LE PLACEHOLDER
          // ============================================
          const input = document.getElementById('reference');
          if (input) {
              const examples = ['YNM-DK-001-0001', 'YNM-BBY-0001-0001', 'YNM-DK-002-0005'];
              let exampleIndex = 0;
              let charIndex = 0;
              let isDeleting = false;

              function typeExample() {
                  const currentExample = examples[exampleIndex];

                  if (!isDeleting) {
                      input.placeholder = currentExample.substring(0, charIndex + 1);
                      charIndex++;

                      if (charIndex === currentExample.length) {
                          isDeleting = true;
                          setTimeout(typeExample, 2000);
                          return;
                      }
                  } else {
                      input.placeholder = currentExample.substring(0, charIndex - 1);
                      charIndex--;

                      if (charIndex === 0) {
                          isDeleting = false;
                          exampleIndex = (exampleIndex + 1) % examples.length;
                          setTimeout(typeExample, 500);
                          return;
                      }
                  }

                  setTimeout(typeExample, isDeleting ? 50 : 100);
              }

              typeExample();
          }

          // ============================================
          // CALCUL DE TARIF
          // ============================================
          const form = document.getElementById('tarifForm');
          if (form) {
              const resultatDiv = document.getElementById('resultatTarif');
              const errorDiv = document.getElementById('errorMessage');
              const tarifMontant = document.getElementById('tarifMontant');
              const trajetInfo = document.getElementById('trajetInfo');
              const calculerBtn = document.getElementById('calculerBtn');
              const calculerSpinner = document.getElementById('calculerSpinner');
              const origineSelect = document.getElementById('origine_id');
              const destinationSelect = document.getElementById('destination_id');

              let allDestinationOptions = [];
              if (destinationSelect) {
                  allDestinationOptions = Array.from(destinationSelect.options);
              }

              if (origineSelect && destinationSelect) {
                  origineSelect.addEventListener('change', function() {
                      const origineId = this.value;
                      destinationSelect.innerHTML = '<option value="">-- Sélectionnez un bureau --</option>';

                      allDestinationOptions.forEach(option => {
                          if (option.value && option.value !== origineId) {
                              destinationSelect.appendChild(option.cloneNode(true));
                          }
                      });
                  });
              }

              function showTarifError(message) {
                  if (!errorDiv) return;
                  errorDiv.style.display = 'block';
                  const errorText = document.getElementById('errorText');
                  if (errorText) errorText.innerHTML = message;
                  if (resultatDiv) resultatDiv.style.display = 'none';
                  errorDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });

                  setTimeout(() => {
                      errorDiv.style.display = 'none';
                  }, 5000);
              }

              form.addEventListener('submit', function(e) {
                  e.preventDefault();

                  const origineId = origineSelect?.value;
                  const destinationId = destinationSelect?.value;
                  const poids = document.getElementById('poids')?.value;
                  const typeColis = document.querySelector('input[name="type_colis"]:checked')?.value;

                  if (!origineId || !destinationId || !poids) {
                      showTarifError('Veuillez remplir tous les champs obligatoires');
                      return;
                  }

                  if (poids < 0.1) {
                      showTarifError('Le poids minimum est de 0.1 kg');
                      return;
                  }

                  if (calculerBtn) calculerBtn.disabled = true;
                  if (calculerSpinner) calculerSpinner.classList.remove('d-none');
                  if (resultatDiv) resultatDiv.style.display = 'none';
                  if (errorDiv) errorDiv.style.display = 'none';

                  fetch('{{ route("public.tarif.calculer") }}', {
                      method: 'POST',
                      headers: {
                          'X-CSRF-TOKEN': '{{ csrf_token() }}',
                          'Content-Type': 'application/json',
                          'Accept': 'application/json'
                      },
                      body: JSON.stringify({
                          origine_id: origineId,
                          destination_id: destinationId,
                          poids: poids,
                          type_colis: typeColis
                      })
                  })
                  .then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          if (tarifMontant) {
                              tarifMontant.textContent = new Intl.NumberFormat('fr-FR').format(data.montant);
                          }
                          if (trajetInfo) {
                              trajetInfo.textContent = `${data.origine} → ${data.destination}`;
                          }
                          if (resultatDiv) {
                              resultatDiv.style.display = 'block';
                              resultatDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
                          }
                      } else {
                          showTarifError(data.message || 'Erreur lors du calcul');
                      }
                  })
                  .catch(error => {
                      console.error('Erreur:', error);
                      showTarifError('Une erreur est survenue. Veuillez réessayer.');
                  })
                  .finally(() => {
                      if (calculerBtn) calculerBtn.disabled = false;
                      if (calculerSpinner) calculerSpinner.classList.add('d-none');
                  });
              });
          }

          // Animation des compteurs
          const counters = document.querySelectorAll('.counter');
          const speed = 200;

          const animateCounter = (counter) => {
              const target = parseInt(counter.innerText);
              let count = 0;
              const increment = target / speed;

              const updateCount = () => {
                  if(count < target) {
                      count += increment;
                      counter.innerText = Math.ceil(count);
                      setTimeout(updateCount, 10);
                  } else {
                      counter.innerText = target;
                  }
              }

              updateCount();
          }

          const observer = new IntersectionObserver((entries) => {
              entries.forEach(entry => {
                  if(entry.isIntersecting) {
                      counters.forEach(counter => {
                          if(counter.innerText !== '0') {
                              animateCounter(counter);
                          }
                      });
                      observer.unobserve(entry.target);
                  }
              });
          }, { threshold: 0.5 });

          const statsSection = document.querySelector('.bg-white.rounded-4');
          if(statsSection) observer.observe(statsSection);

          // Défilement fluide pour les ancres
          document.querySelectorAll('a[href^="#"]').forEach(anchor => {
              anchor.addEventListener('click', function (e) {
                  e.preventDefault();
                  const target = document.querySelector(this.getAttribute('href'));
                  if (target) {
                      target.scrollIntoView({
                          behavior: 'smooth',
                          block: 'start'
                      });
                  }
              });
          });
      });

<!-- Ajoutez ce JavaScript pour gérer l'affichage -->
function toggleDetails(id) {
    const element = document.getElementById(id);
    if (element.style.display === 'none' || !element.style.display) {
        element.style.display = 'block';
    } else {
        element.style.display = 'none';
    }
}
    </script>
  </body>

</html>
