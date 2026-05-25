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
        @include('convoyeur.partials.navbar')

    <div id="layoutSidenav">
        {{-- SIDEBAR --}}
        @include('convoyeur.partials.sidebar')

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
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const el = document.getElementById('convoyeur-typing');
        if (!el) return;

        const messages = [
            "Bienvenue, convoyeur",
            "Suivez vos feuilles de route",
            "Assurez le bon acheminement des colis !"
        ];

        let messageIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        const typingSpeed = 80;      // vitesse de frappe
        const pauseBetween = 1500;   // pause entre deux phrases

        function type() {
            const current = messages[messageIndex];
            const visibleText = current.substring(0, charIndex);

            el.textContent = visibleText;

            if (!isDeleting && charIndex < current.length) {
                charIndex++;
                setTimeout(type, typingSpeed);
            } else if (isDeleting && charIndex > 0) {
                charIndex--;
                setTimeout(type, typingSpeed / 2);
            } else {
                // Changement d'état (fin de mot ou fin de suppression)
                if (!isDeleting) {
                    isDeleting = true;
                    setTimeout(type, pauseBetween);
                } else {
                    isDeleting = false;
                    messageIndex = (messageIndex + 1) % messages.length;
                    setTimeout(type, typingSpeed);
                }
            }
        }

        type();
    });
</script>

@stack('scripts')
</body>
</html>
