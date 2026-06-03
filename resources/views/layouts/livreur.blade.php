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
        @include('livreur.partials.navbar')

    <div id="layoutSidenav">
        {{-- SIDEBAR --}}
        @include('livreur.partials.sidebar')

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
                           <span class="text-muted">Interface agent. v1.0.0</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('panel/js/scripts.js') }}"></script>

    {{-- Chart.js uniquement si nécessaire --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('panel/assets/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('panel/assets/demo/chart-bar-demo.js') }}"></script> --}}

    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('panel/js/datatables-simple-demo.js') }}"></script>
    @stack('scripts')

    @auth
      <script>
    // Effet typewriter pour le nom du livreur
    document.addEventListener('DOMContentLoaded', function() {
        const prenom = "{{ Auth::user()->prenom ?? '' }}";
        const nom = "{{ Auth::user()->nom ?? '' }}";
        const livreurName = prenom && nom ? `${prenom} ${nom}` : (prenom || nom || 'Livreur');

        const typingElement = document.getElementById('livreur-typing');

        // Messages professionnels à afficher en boucle
        const messages = [
            `Bonjour, ${livreurName}`,
            ` Prêt pour la tournée !`,
        ];

        if (typingElement) {
            let messageIndex = 0;
            let charIndex = 0;
            let deleting = false;

            const typingSpeed = 80;      // vitesse d'écriture
            const deletingSpeed = 40;    // vitesse d'effacement
            const pauseEnd = 2000;       // pause après phrase complète
            const pauseStart = 500;      // pause avant nouvelle phrase

            function type() {
                const currentMessage = messages[messageIndex];

                if (!deleting) {
                    // Écriture progressive
                    typingElement.textContent = currentMessage.substring(0, charIndex + 1);
                    charIndex++;

                    if (charIndex === currentMessage.length) {
                        // Phrase terminée
                        deleting = true;
                        setTimeout(type, pauseEnd);
                        return;
                    }
                } else {
                    // Effacement progressif
                    typingElement.textContent = currentMessage.substring(0, charIndex - 1);
                    charIndex--;

                    if (charIndex === 0) {
                        // Phrase effacée, passage à la suivante
                        deleting = false;
                        messageIndex = (messageIndex + 1) % messages.length;
                        setTimeout(type, pauseStart);
                        return;
                    }
                }

                setTimeout(type, deleting ? deletingSpeed : typingSpeed);
            }

            // Démarrer l'animation
            type();
        }
    });
</script>
    @endauth
</body>
</html>
