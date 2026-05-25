<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>@yield('title','Espace de travail')</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{ asset('panel/css/styles.css') }}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        @stack('styles')
    </head>
    <body class="sb-nav-fixed">

        {{-- Navbar --}}
        @include('directeur.partials.navbar')

    <div id="layoutSidenav">
        {{-- SIDEBAR --}}
        @include('directeur.partials.sidebar')

        <div id="layoutSidenav_content">
            <main>
                @yield('content')
            </main>

            {{-- FOOTER --}}
            <footer class="py-4 mt-auto bg-light">
                <div class="px-4 container-fluid">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">&copy; {{ date('Y') }} Yonemako-Système de gestion d'expédition de colis. Tous droits réservés.</div>
                        <div>
                           <span class="text-muted">Interface directeur. v1.0.0</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

  <!-- UNE SEULE FOIS Chart.js v2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>

<!-- Test de chargement -->
<script>
    console.log("Chart.js version :", typeof Chart !== 'undefined' ? Chart.version : "NON CHARGÉ");
</script>

<!-- Autres librairies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

<!-- Vos scripts personnalisés -->
<script src="{{ asset('panel/js/scripts.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Démos de graphiques (assurez-vous qu'ils utilisent Chart.js v2)

<script src="{{ asset('panel/assets/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('panel/assets/demo/chart-bar-demo.js') }}"></script>
-->
<script src="{{ asset('panel/js/datatables-simple-demo.js') }}"></script>

@stack('scripts')

    @auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('directeur-typing');
    if (!el) return;

    // On récupère le nom du directeur depuis Laravel
    const userName = @json(auth()->user()->prenom . ' ' . auth()->user()->nom);

    // Textes à afficher en boucle
    const messages = [
        `Bienvenue, ${userName}`,
        `Tableau de bord directeur`,
        `Bonne gestion !`
    ];

    let messageIndex = 0;
    let charIndex = 0;
    let deleting = false;

    const typingSpeed   = 80;   // vitesse d'écriture (ms par lettre)
    const deletingSpeed = 40;   // vitesse d'effacement
    const pauseEnd      = 1200; // pause quand la phrase est complète
    const pauseStart    = 400;  // pause avant de commencer la suivante

    function type() {
        const current = messages[messageIndex];

        if (!deleting) {
            // écriture
            el.textContent = current.substring(0, charIndex + 1);
            charIndex++;

            if (charIndex === current.length) {
                // phrase terminée -> on attend un peu avant d'effacer
                deleting = true;
                setTimeout(type, pauseEnd);
                return;
            }
        } else {
            // effacement
            el.textContent = current.substring(0, charIndex - 1);
            charIndex--;

            if (charIndex === 0) {
                // phrase complètement effacée -> message suivant
                deleting = false;
                messageIndex = (messageIndex + 1) % messages.length;
                setTimeout(type, pauseStart);
                return;
            }
        }

        setTimeout(type, deleting ? deletingSpeed : typingSpeed);
    }

    type();
});
</script>
@endauth
</body>
</html>
