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
        <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/[email protected]/font/bootstrap-icons.css">
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        @stack('styles')
    </head>
    <body class="sb-nav-fixed">

        {{-- Navbar --}}
        @include('agent.partials.navbar')

    <div id="layoutSidenav">
        {{-- SIDEBAR --}}
        @include('agent.partials.sidebar')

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

    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('panel/js/datatables-simple-demo.js') }}"></script>
    @stack('scripts')

    @auth
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('agent-typing');
    if (!el) return;

    const userName = @json(auth()->user()->prenom . ' ' . auth()->user()->nom);

    const messages = [
        `Bienvenue, ${userName}`,
        `Tableau de bord Agent`,
        `Bonne gestion de vos colis !`
    ];

    let messageIndex = 0;
    let charIndex = 0;
    let deleting = false;

    const typingSpeed   = 80;
    const deletingSpeed = 40;
    const pauseEnd      = 1200;
    const pauseStart    = 400;

    function type() {
        const current = messages[messageIndex];

        if (!deleting) {
            el.textContent = current.substring(0, charIndex + 1);
            charIndex++;

            if (charIndex === current.length) {
                deleting = true;
                setTimeout(type, pauseEnd);
                return;
            }
        } else {
            el.textContent = current.substring(0, charIndex - 1);
            charIndex--;

            if (charIndex === 0) {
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

// Version simplifiée - seulement la fonction pour tout marquer comme lu
window.markAllNotificationsAsRead = function() {
    fetch('{{ route("agent.notifications.mark-all-read") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Erreur:', error));
};
</script>
@endauth
</body>
</html>
