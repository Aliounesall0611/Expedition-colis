<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Connexion | YONEMAKO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="YONEMAKO, Connexion, Expédition colis, Livraison" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Raleway', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #f5efe0 0%, #fff8f0 100%);
            position: relative;
            overflow-x: hidden;
        }

        /* Image de fond avec overlay - comme sur l'accueil */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset("assets/img/illustrations/hero.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.1;
            z-index: 0;
        }

        /* Dégradé de fond similaire à l'accueil */
        .main-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(245, 239, 224, 0.9) 0%, rgba(255, 248, 240, 0.9) 100%);
        }

        /* Bouton retour à l'accueil */
        .back-home {
            position: fixed;
            top: 25px;
            left: 25px;
            z-index: 1000;
            background: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid #ffd078;
        }

        .back-home i {
            font-size: 1.3rem;
            color: #b8860b;
            transition: all 0.3s ease;
        }

        .back-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            background: #ffd078;
        }

        .back-home:hover i {
            color: #2c1a0a;
        }

        /* Animation de pulsation au survol */
        @keyframes homePulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .back-home:active {
            animation: homePulse 0.3s ease;
        }

        /* Tooltip au survol */
        .back-home::before {
            content: "Retour à l'accueil";
            position: absolute;
            background: #2c1a0a;
            color: white;
            font-size: 0.7rem;
            padding: 5px 10px;
            border-radius: 5px;
            white-space: nowrap;
            left: 55px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            font-family: 'Raleway', sans-serif;
            font-weight: 500;
        }

        .back-home:hover::before {
            opacity: 1;
            visibility: visible;
        }

        /* Carte de connexion - Version divisée en 2 */
        .sub-main-w3 {
            width: 100%;
            max-width: 1000px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bg-content-w3pvt {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-wrap: wrap;
        }

        .bg-content-w3pvt:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.3);
        }

        /* Partie gauche - Formulaire */
        .login-form-section {
            flex: 1;
            padding: 2.5rem;
            background: white;
        }

        /* Partie droite - Image illustrative */
        .login-image-section {
            flex: 1;
            background: linear-gradient(135deg, #ffd078, #ff9f00);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .login-image-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.1"><path fill="white" d="M50,0 L61.8,38.2 L100,38.2 L69.1,61.8 L80.9,100 L50,77.1 L19.1,100 L30.9,61.8 L0,38.2 L38.2,38.2 L50,0 Z"/></svg>');
            background-size: 30px;
            opacity: 0.1;
        }

        .image-content {
            text-align: center;
            color: white;
            z-index: 1;
            animation: slideInRight 0.6s ease-out;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .image-content img {
            max-width: 100%;
            height: auto;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.2));
        }

        .image-content h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .image-content p {
            font-size: 0.9rem;
            opacity: 0.9;
            line-height: 1.5;
        }

        .features-list {
            text-align: left;
            margin-top: 1.5rem;
            list-style: none;
            padding: 0;
        }

        .features-list li {
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
        }

        .features-list li i {
            width: 20px;
            font-size: 1rem;
        }

        /* Logo */
        .top-content-style {
            text-align: center;
            margin-bottom: 2rem;
        }

        .top-content-style img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            border: 3px solid #ffd078;
        }

        .top-content-style img:hover {
            transform: scale(1.05);
        }

        /* Titre */
        .legend {
            font-size: 1.6rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 2rem;
            color: #b8860b;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .legend span {
            font-size: 1.3rem;
            animation: truckMove 1s ease-in-out infinite;
            color: #ffd078;
        }

        @keyframes truckMove {
            0% { transform: translateX(0); }
            50% { transform: translateX(5px); }
            100% { transform: translateX(0); }
        }

        /* Champs de saisie */
        .input {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input input {
            width: 100%;
            padding: 0.9rem 1rem 0.9rem 3rem;
            font-size: 0.95rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            outline: none;
            transition: all 0.3s ease;
            font-family: 'Raleway', sans-serif;
            background: #fefcf8;
        }

        .input input:focus {
            border-color: #ffd078;
            box-shadow: 0 0 0 4px rgba(255, 208, 120, 0.2);
            background: white;
        }

        .input input:hover {
            border-color: #ffd078;
        }

        .input span {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #b8860b;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .input input:focus + span {
            color: #ffd078;
        }

        /* Bouton de connexion */
        .btn.submit {
            width: 100%;
            padding: 0.9rem;
            background: #ffd078;
            border: none;
            border-radius: 12px;
            color: #2c1a0a;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn.submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(255, 208, 120, 0.4);
            background: #ffe09d;
        }

        .btn.submit:active {
            transform: translateY(0);
        }

        /* Lien mot de passe oublié */
        .bottom-text-w3ls {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: #8b7355;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s ease;
        }

        .bottom-text-w3ls:hover {
            color: #ff9f00;
        }

        /* Messages d'erreur */
        .alert-custom {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            color: #92400e;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Lien d'inscription */
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #f0e6d2;
        }

        .register-link a {
            color: #b8860b;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .register-link a:hover {
            color: #ff9f00;
            text-decoration: underline;
        }

        .register-link p {
            color: #8b7355;
            font-size: 0.85rem;
        }

        /* Animation de chargement */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn.submit.loading span:first-child {
            animation: spin 1s linear infinite;
        }

        /* Éléments décoratifs (cercles dorés) */
        .decoration-circle {
            position: fixed;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 208, 120, 0.1) 0%, rgba(255, 208, 120, 0) 70%);
            pointer-events: none;
            z-index: 0;
        }

        .decoration-circle-1 {
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
        }

        .decoration-circle-2 {
            width: 200px;
            height: 200px;
            bottom: -50px;
            left: -50px;
        }

        .decoration-circle-3 {
            width: 150px;
            height: 150px;
            bottom: 30%;
            right: 10%;
        }

        /* Icône oeil pour mot de passe */
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #b8860b;
            z-index: 10;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #ffd078;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sub-main-w3 {
                max-width: 95%;
            }

            .bg-content-w3pvt {
                flex-direction: column;
            }

            .login-form-section {
                padding: 1.8rem;
            }

            .login-image-section {
                padding: 2rem;
                min-height: 250px;
            }

            .legend {
                font-size: 1.4rem;
            }

            .top-content-style img {
                width: 60px;
                height: 60px;
            }

            .image-content h3 {
                font-size: 1.2rem;
            }

            .image-content p {
                font-size: 0.8rem;
            }

            .back-home {
                top: 15px;
                left: 15px;
                width: 40px;
                height: 40px;
            }

            .back-home i {
                font-size: 1.1rem;
            }

            .back-home::before {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .login-form-section {
                padding: 1.5rem;
            }

            .legend {
                font-size: 1.2rem;
            }

            .features-list li {
                font-size: 0.75rem;
            }
        }
    </style>
</head>

<body>
    <!-- Bouton retour à l'accueil -->
    <a href="{{ url('/') }}" class="back-home" title="Retour à l'accueil">
        <i class="fas fa-home"></i>
    </a>

    <!-- Éléments décoratifs -->
    <div class="decoration-circle decoration-circle-1"></div>
    <div class="decoration-circle decoration-circle-2"></div>
    <div class="decoration-circle decoration-circle-3"></div>

    <div class="main-bg">
        <div class="sub-main-w3">
            <div class="bg-content-w3pvt">
                <!-- Partie gauche : Formulaire de connexion -->
                <div class="login-form-section">
                    <div class="top-content-style">
                        <img src="{{ asset('logo-transport.png') }}" alt="YONEMAKO Logo" />
                    </div>

                    <!-- Affichage des erreurs -->
                    @if($errors->any())
                        <div class="alert-custom">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert-custom">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="post" id="loginForm">
                        @csrf
                        <p class="legend">
                            Connexion
                            <span class="fas fa-truck"></span>
                        </p>

                        <div class="input">
                            <input type="email" placeholder="Adresse email" name="email" required value="{{ old('email') }}" />
                            <span class="fas fa-envelope"></span>
                        </div>

                        <div class="input" style="position: relative;">
                            <input type="password" placeholder="Mot de passe" name="password" required id="password" />
                            <span class="fas fa-lock"></span>
                            <span class="password-toggle" id="togglePassword">
                                <i class="far fa-eye-slash"></i>
                            </span>
                        </div>

                        <button type="submit" class="btn submit" id="submitBtn">
                            <span class="fas fa-sign-in-alt"></span>
                            <span>Se connecter</span>
                        </button>

                        <div class="register-link">
    <p>
        Vous êtes un commerçant ?
        <a href="{{ route('commercant.register') }}" style="color: #b8860b; font-weight: 600;">
            Créer un compte commerçant
        </a>
    </p>
</div>
                    </form>

                    <a href="{{ route('password.request') }}" class="bottom-text-w3ls">
                        <i class="fas fa-key"></i> Mot de passe oublié ?
                    </a>

                </div>

                <!-- Partie droite : Image illustrative -->
                <div class="login-image-section">
                    <div class="image-content">
                        <img src="{{ asset('assurer-vos-colis.jpg') }}" alt="Livraison" style="width: 200px;">

                        <h3>Bienvenue chez YONEMAKO</h3>
                        <p>Votre partenaire de confiance pour l'expédition et la livraison de colis au Sénégal.</p>

                        <ul class="features-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Livraison express sous 48h</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Suivi en temps réel</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Service client disponible 7j/7</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Assurance colis incluse</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Animation de chargement du bouton
        document.getElementById('loginForm')?.addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = '<span class="fas fa-spinner"></span><span>Connexion en cours...</span>';
                submitBtn.disabled = true;
            }
        });

        // Toggle mot de passe
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        if (togglePassword && password) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="far fa-eye-slash"></i>' : '<i class="far fa-eye"></i>';
            });
        }

        // Animation des éléments décoratifs au scroll
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const circles = document.querySelectorAll('.decoration-circle');
            circles.forEach((circle, index) => {
                circle.style.transform = `translateY(${scrolled * 0.05 * (index + 1)}px)`;
            });
        });
    </script>
</body>

</html>
