<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>courier | Landing, Responsive &amp; Business Templatee</title>


    <!-- ===============================================-->
    <!--    Favicons-->
    <!-- ===============================================-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicons/favicon.ico') }}">
    <link rel="manifest" href="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <meta name="msapplication-TileImage" content="{{ asset('assets/img/favicons/courier-icon.jpg') }}">
    <meta name="theme-color" content="#ffffff">


    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link href="{{ asset('assets/css/theme.css') }}" rel="stylesheet" />

  </head>


  <body>

    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="main" id="top">
      <nav class="py-3 navbar navbar-expand-lg navbar-light fixed-top d-block" data-navbar-on-scroll="data-navbar-on-scroll">
        <div class="container"><a class="navbar-brand" href="index.html"><img src="{{ asset('assets/img/gallery/courier-icon.jpg') }}" height="45" alt="logo" /></a><span style="font-weight:bolder;">YONEMAKO</span>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"> </span></button>
          <div class="mt-4 collapse navbar-collapse border-top border-lg-0 mt-lg-0" id="navbarSupportedContent">
            <ul class="pt-2 navbar-nav ms-auto pt-lg-0 font-base">
              <li class="px-2 nav-item"><a class="nav-link" aria-current="page" href="index.html">Accueil</a></li>
              <li class="px-2 nav-item"><a class="nav-link" href="#services">Nos Services</a></li>
              <li class="px-2 nav-item"><a class="nav-link" href="#tracking">Suivre un Colis</a></li>
              <li class="px-2 nav-item"><a class="nav-link" href="#tarif">Tarifs</a></li>
              <li class="px-2 nav-item"><a class="nav-link" href="#findUs">Aide</a></li>
            </ul>
            </div><a class="order-1 btn btn-primary order-lg-0 ms-lg-3" href="{{ route('login') }}">Connexion</a>
          </div>
        </div>
      </nav>
      <section class="pb-0 py-xxl-10" id="home">
        <div class="bg-holder bg-size" style="background-image:url({{ asset('assets/img/gallery/hero-header-bg.png') }});background-position:top center;background-size:cover;">
        </div>
        <!--/.bg-holder-->

        <div class="container">
          <div class="row align-items-center">
            <div class="col-md-5 col-xl-6 col-xxl-7 order-0 order-md-1 text-end"><img class="pt-7 pt-md-0 w-100" src="{{ asset('assets/img/illustrations/hero.png') }}" alt="hero-header" /></div>
            <div class="py-8 text-center col-md-75 col-xl-6 col-xxl-5 text-md-start">
              <h1 class="fw-normal fs-6 fs-xxl-7">Une solution simple pour expédier vos colis.</h1>
              <p class="mb-5 fs-1">Envoyez et suivez vos colis en ligne, <br />de votre bureau jusqu’au domicile de vos clients, en toute sécurité.</p><a class="btn btn-primary me-2" href="#!" role="button">Nos Services<i class="fas fa-arrow-right ms-2"></i></a>
            </div>
          </div>
        </div>
      </section>


      <!-- ============================================-->
      <!-- <section> begin ============================-->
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
                  <div class="pt-5 text-center"><img class="img-fluid" src="{{ asset('assets/img/icons/icons-camion.png') }}" alt="..." />
                    <h5 class="my-4">Expedition de colis</h5>
                  </div>
                  <p>Expédiez ou recevez vos colis de ville en ville en toute sécurité, sous 48 à 72 heures.</p>
                  <div class="my-5 text-center">
                    <div class="d-grid">
                      <button class="btn btn-outline-danger" type="submit">Voir plus</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="pt-4 col-md-4 px-md-2 px-lg-3">
              <div class="card h-100 px-lg-5 card-span">
                <div class="card-body d-flex flex-column justify-content-around">
                  <div class="pt-5 text-center"><img class="img-fluid" src="{{ asset('assets/img/icons/livraison-domicile.png') }}" alt="..." />
                    <h5 class="my-4">Livraison à domicile</h5>
                  </div>
                  <p>Nous livrons vos colis directement à domicile dans toute la ville, en moins de  48heures, avec un suivi à chaque étape.</p>
                  <div class="my-5 text-center">
                    <div class="d-grid">
                      <button class="border-0 btn btn-danger hover-top btn-glow" type="submit">Voir plus</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="pt-4 col-md-4 px-md-2 px-lg-3">
              <div class="card h-100 px-lg-5 card-span">
                <div class="card-body d-flex flex-column justify-content-around">
                  <div class="pt-5 text-center"><img class="img-fluid" src="{{ asset('assets/img/icons/recherche-colis.png') }}" alt="..." />
                    <h5 class="my-4">Suivre vos colis</h5>
                  </div>
                  <p>Vous pouvez rechercher le statut de vos colis en étant client et depuis chez vous via le numero de référence du colis.</p>
                  <div class="my-5 text-center">
                    <div class="d-grid">
                      <button class="btn btn-outline-danger" type="submit">Voir plus</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->




      <!-- ============================================-->
      <!-- <section> begin ============================-->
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
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
        <!--Recherche de colis-->
        <section class="py-5 bg-light" id="tracking">
    <div class="container">
        <h2 class="mb-4 text-center">Suivre un colis</h2>
        <p class="mb-4 text-center">
            Entrez votre numéro de référence pour connaître le statut de votre colis.
        </p>

        <form method="GET" action="">
            <div class="row justify-content-center g-2">
                <div class="col-md-6">
                    <input
                        type="text"
                        name="reference"
                        class="form-control"
                        placeholder="Ex: YN-2026-0001"
                        required
                    >
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Rechercher
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

        <!--Recherche de colis-->
      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="py-7">

        <div class="container-fluid">
          <div class="row flex-center">
            <div class="bg-holder bg-size" style="background-image:url({{ asset('assets/img/gallery/quote.png') }});background-position:top;background-size:auto;margin-left:-270px;margin-top:-45px;">
            </div>
            <!--/.bg-holder-->

            <div class="text-center col-md-8 col-lg-5">
              <h5 class="text-danger">TESTIMONIAL</h5>
              <h2>Our Awesome Clients</h2>
            </div>
          </div>
          <div class="pt-6 carousel slide" id="carouselExampleDark" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active" data-bs-interval="10000">
                <div class="row h-100">
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it. </p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it.</p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Kim Young Jou</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it. .</p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="carousel-item" data-bs-interval="2000">
                <div class="row h-100">
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it. </p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it. </p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Kim Young Jou</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it. .</p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="row h-100">
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it. </p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">“I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it. </p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Kim Young Jou</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mb-3 col-md-4 mb-md-0">
                    <div class="p-3 card h-100 card-span">
                      <div class="card-body">
                        <h5 class="mb-0 text-primary">Fantastic service!</h5>
                        <p class="pt-3 card-text">I purchased a phone from an e-commerce site, and this courier service provider assisted me in getting it delivered to my home. I received my phone within one day, and I was really satisfied with their service when I received it. .</p>
                        <div class="d-xl-flex justify-content-between align-items-center">
                          <div class="mb-3 d-flex align-items-center"><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i><i class="fas fa-star text-primary me-1"></i></div>
                          <div class="d-flex align-items-center"><img class="img-fluid" src="{{ asset('assets/img/icons/avatar.png') }}" alt="" />
                            <div class="flex-1 ms-3">
                              <h6 class="mb-0 fs--1 text-1000 fw-medium">Yves Tanguy</h6>
                              <p class="mb-0 fs--2 fw-normal">Chief Executive, DLF</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="px-3 mt-6 row px-md-0">
              <div class="col-12 position-relative">
                <ol class="carousel-indicators">
                  <li class="active" data-bs-target="#carouselExampleDark" data-bs-slide-to="0"></li>
                  <li data-bs-target="#carouselExampleDark" data-bs-slide-to="1"></li>
                  <li data-bs-target="#carouselExampleDark" data-bs-slide-to="2"></li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->




      <!-- ============================================-->
      <!-- <section> begin ============================-->
   <section class="py-5 bg-light" id="tarif">
    <div class="container">
        <h2 class="mb-4 text-center">Calculer le tarif de votre colis</h2>
        <p class="mb-4 text-center">
            Indiquez les dimensions et le poids de votre colis pour obtenir une estimation avant de vous rendre en agence.
        </p>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <form method="GET" action="">
                    <div class="mb-3">
                        <label class="form-label">Longueur (cm)</label>
                        <input type="number"
                               name="longueur"
                               class="form-control form-control-lg"
                               min="1"
                               required
                               value="{{ old('longueur') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Largeur (cm)</label>
                        <input type="number"
                               name="largeur"
                               class="form-control form-control-lg"
                               min="1"
                               required
                               value="{{ old('largeur') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hauteur (cm)</label>
                        <input type="number"
                               name="hauteur"
                               class="form-control form-control-lg"
                               min="1"
                               required
                               value="{{ old('hauteur') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Poids (kg)</label>
                        <input type="number"
                               step="0.1"
                               name="poids"
                               class="form-control form-control-lg"
                               min="0.1"
                               required
                               value="{{ old('poids') }}">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        Calculer le tarif
                    </button>
                </form>

                @php
                    $tarif_estime = session('tarif_estime');
                @endphp

                @isset($tarif_estime)
                    <div class="mt-4 text-center alert alert-info">
                        Tarif estimé : <strong>{{ $tarif_estime }} FCFA</strong>
                    </div>
                @endisset

                @if ($errors->any())
                    <div class="mt-3 alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

      <!-- <section> close ============================-->
      <!-- ============================================-->




      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section id="findUs">

        <div class="container">
          <div class="row justify-content-center">
            <div class="mb-6 text-center col-md-8 col-lg-5">
              <h5 class="text-danger">Nous trouver</h5>
              <h2>Accédez facilement aux différentes agences du pays pour plus de renseignements!</h2>
            </div>
            <div class="col-12">
              <div class="mb-3 card card-span rounded-2">
                <div class="row">
                  <div class="col-md-6 col-lg-7 d-flex"><img class="w-100 fit-cover rounded-md-start rounded-top rounded-md-top-0" src="{{ asset('assets/img/gallery/map.svg') }}" alt="map" /></div>
                  <div class="col-md-6 col-lg-5 d-flex flex-center">
                    <div class="card-body">
                      <h5>Prenez contact avec nous</h5>
                      <p class="my-4 text-700"> <i class="fas fa-map-marker-alt text-warning me-3"></i><span>2277 Lorem Ave, San Diego, CA 22553</span></p>
                      <p><i class="fas fa-phone-alt text-warning me-3"></i><span class="text-700">Lundi - vendredi: 8 am - 18pm<br/><span class="ps-4">Sunday: 8 am - 15pm  </span></span></p>
                      <p><i class="fas fa-envelope text-warning me-3"> </i><a class="text-700" href="mailto:vctung@outlook.com"> yonemako@gmail.com</a></p>
                      <ul class="mt-5 list-unstyled list-inline">
                        <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i class="fab fa-facebook-square fs-2"></i></a></li>
                        <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i class="fab fa-instagram-square fs-2"></i></a></li>
                        <li class="list-inline-item"><a class="text-decoration-none" href="#!"><i class="fab fa-twitter-square fs-2"></i></a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <div class="text-center">
                <button class="px-5 btn btn-primary" type="submit"><i class="fas fa-phone-alt me-2"></i><a class="text-light" href="tel:123-456789">Call us to delivery +33-XXX-XX-XX</a></button>
              </div>
            </div>
          </div>
        </div>
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->

      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="pt-5 pb-0 bg-900">

        <div class="container">
          <div class="row">
            <div class="mb-4 col-12 col-sm-12 col-lg-6 order-0 order-sm-0"><a class="text-decoration-none" href="#"><img src="{{ asset('assets/img/gallery/courier-icon.jpg') }}" height="51" alt="" />YONEMAKO</a>
              <p class="my-4 text-500">Service d’expédition et de livraison de colis<br />avec suivi en ligne.</p>
            </div>
            <div class="order-2 mb-3 col-6 col-sm-4 col-lg-2 order-sm-1">
              <h5 class="mb-4 lh-lg fw-bold text-light font-sans-serif">Liens utiles</h5>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><a class="text-500" href="#!">Accueil</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Suivre un colis</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Calculer un tarif</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Connexion</a></li>
              </ul>
            </div>
            <div class="order-3 mb-3 col-6 col-sm-4 col-lg-2 order-sm-2">
              <h5 class="mb-4 lh-lg fw-bold text-light font-sans-serif">Services</h5>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><a class="text-500" href="#!">Expedition de colis</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Livraison à domicile</a></li>
                <li class="lh-lg"><a class="text-500" href="#!">Tracking colis</a></li>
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
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->




      <!-- ============================================-->
      <!-- <section> begin ============================-->
      <section class="py-0 bg-1000">

        <div class="container">
          <div class="py-4 row justify-content-md-between justify-content-evenly">
            <div class="d-flex justify-content-between">
            <small>© {{ date('Y') }} Expédition Colis. Tous droits réservés.</small>
            <small>Projet académique – Développement web</small>
        </div>
          </div>
        </div>
        <!-- end of .container-->

      </section>
      <!-- <section> close ============================-->
      <!-- ============================================-->


    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->




    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="{{ asset('vendors/@popperjs/popper.min.js') }}"></script>
    <script src="{{ asset('vendors/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('vendors/is/is.min.js') }}"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=window.scroll"></script>
    <script src="vendors/fontawesome/all.min.js"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>

    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet">
  </body>

</html>
