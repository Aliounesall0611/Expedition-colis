<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Inscription Commerçant | YONEMAKO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Raleway', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #f5efe0 0%, #fff8f0 100%);
            position: relative;
            overflow-x: hidden;
        }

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
            opacity: 0.05;
            z-index: 0;
        }

        .main-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(245, 239, 224, 0.95) 0%, rgba(255, 248, 240, 0.95) 100%);
        }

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
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 2px solid #ffd078;
        }

        .back-home i { color: #b8860b; transition: all 0.3s ease; }
        .back-home:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); background: #ffd078; }
        .back-home:hover i { color: #2c1a0a; }

        .sub-main-w3 {
            width: 100%;
            max-width: 1000px;
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .bg-content-w3pvt {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            display: flex;
            flex-wrap: wrap;
        }

        .register-form-section {
            flex: 1.5;
            padding: 2.5rem;
            background: white;
        }

        .register-image-section {
            flex: 1;
            background: linear-gradient(135deg, #ffd078, #ff9f00);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .register-image-section::before {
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

        .image-content { text-align: center; color: white; z-index: 1; }
        .image-content img { max-width: 100%; height: auto; margin-bottom: 1.5rem; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2)); }
        .image-content h3 { font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; }
        .image-content p { font-size: 0.9rem; opacity: 0.9; line-height: 1.5; }

        .top-content-style { text-align: center; margin-bottom: 1.5rem; }
        .top-content-style img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: 3px solid #ffd078;
        }

        .legend {
            font-size: 1.4rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1.5rem;
            color: #b8860b;
        }

        .input {
            position: relative;
            margin-bottom: 1.2rem;
        }

        .input input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 3rem;
            font-size: 0.9rem;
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

        .input span {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #b8860b;
            font-size: 1.1rem;
        }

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

        .register-link a:hover { color: #ff9f00; text-decoration: underline; }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #b8860b;
            z-index: 10;
        }

        .password-toggle:hover { color: #ffd078; }

        @media (max-width: 768px) {
            .sub-main-w3 { max-width: 95%; }
            .bg-content-w3pvt { flex-direction: column; }
            .register-form-section { padding: 1.5rem; }
            .register-image-section { padding: 2rem; min-height: 200px; }
            .back-home { top: 15px; left: 15px; width: 40px; height: 40px; }
        }

        @media (max-width: 480px) {
            .register-form-section { padding: 1.2rem; }
            .legend { font-size: 1.2rem; }
        }

        .form-check-input:checked {
            background-color: #ffd078;
            border-color: #ffd078;
        }

        .form-check-input:focus {
            border-color: #ffd078;
            box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
        }
    </style>
</head>
<body>
    <a href="{{ url('/') }}" class="back-home" title="Retour à l'accueil">
        <i class="fas fa-home"></i>
    </a>

    <div class="main-bg">
        <div class="sub-main-w3">
            <div class="bg-content-w3pvt">
                <!-- Partie gauche : Formulaire d'inscription -->
                <div class="register-form-section">
                    <div class="top-content-style">
                        <img src="{{ asset('logo-transport.png') }}" alt="YONEMAKO Logo" />
                    </div>

                    @if($errors->any())
                        <div class="alert-custom">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert-custom" style="background: #d1fae5; border-left-color: #10b981; color: #065f46;">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('commercant.register.post') }}">
                        @csrf
                        <p class="legend">
                            <i class="fas fa-store me-2"></i>Espace Commerçant
                        </p>

                        <div class="row g-2">
                            <div class="col-md-6">
                                <div class="input">
                                    <input type="text" placeholder="Prénom" name="prenom" value="{{ old('prenom') }}" required />
                                    <span class="fas fa-user"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input">
                                    <input type="text" placeholder="Nom" name="nom" value="{{ old('nom') }}" required />
                                    <span class="fas fa-user"></span>
                                </div>
                            </div>
                        </div>

                        <div class="input">
                            <input type="email" placeholder="Email professionnel" name="email" value="{{ old('email') }}" required />
                            <span class="fas fa-envelope"></span>
                        </div>

                        <div class="input">
                            <input type="tel" placeholder="Téléphone" name="telephone" value="{{ old('telephone') }}" required />
                            <span class="fas fa-phone"></span>
                        </div>

                        <div class="input">
                            <input type="text" placeholder="Nom commercial de l'entreprise" name="nom_commercial" value="{{ old('nom_commercial') }}" required />
                            <span class="fas fa-building"></span>
                        </div>

                        <div class="input">
                            <input type="text" placeholder="Adresse du siège" name="adresse_siege" value="{{ old('adresse_siege') }}" required />
                            <span class="fas fa-map-marker-alt"></span>
                        </div>

                        <div class="input">
                            <input type="text" placeholder="NINEA (optionnel)" name="ninea" value="{{ old('ninea') }}" />
                            <span class="fas fa-id-card"></span>
                        </div>

                        <div class="input" style="position: relative;">
                            <input type="password" placeholder="Mot de passe (min 8 caractères)" name="password" id="password" required />
                            <span class="fas fa-lock"></span>
                            <span class="password-toggle" id="togglePassword">
                                <i class="far fa-eye-slash"></i>
                            </span>
                        </div>

                        <div class="input" style="position: relative;">
                            <input type="password" placeholder="Confirmer le mot de passe" name="password_confirmation" id="password_confirmation" required />
                            <span class="fas fa-lock"></span>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="conditions" name="conditions" value="1" required>
                                <label class="form-check-label" for="conditions" style="font-size: 0.85rem; color: #6c757d;">
                                    J'accepte les <a href="#" style="color: #b8860b;">conditions d'utilisation</a>
                                    et la <a href="#" style="color: #b8860b;">politique de confidentialité</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn submit" id="submitBtn">
                            <i class="fas fa-user-plus me-2"></i> Créer mon compte
                        </button>
                    </form>

                    <div class="register-link">
                        <p>
                            Vous avez déjà un compte ?
                            <a href="{{ route('commercant.login') }}">Connectez-vous</a>
                        </p>
                        <p>
                            <a href="{{ route('login') }}" style="font-size: 0.8rem; color: #8b7355;">
                                <i class="fas fa-arrow-left me-1"></i> Connexion pour les agents
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Partie droite : Image illustrative -->
                <div class="register-image-section">
                    <div class="image-content">
                        <img src="{{ asset('assurer-vos-colis.jpg') }}" alt="Livraison" style="width: 180px;">
                        <h3>Devenez commerçant</h3>
                        <p>Expédiez vos colis en toute simplicité et profitez d'avantages exclusifs</p>
                        <ul class="list-unstyled text-start mt-3" style="font-size: 0.85rem; color: rgba(255,255,255,0.9);">
                            <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Suivi en temps réel</li>
                            <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Tarifs préférentiels</li>
                            <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Tableau de bord personnalisé</li>
                            <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Export de données</li>
                            <li class="mb-2"><i class="fas fa-check-circle me-2"></i>Gestion multi-agents</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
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

         // CORRECTION : Utiliser l'événement submit du formulaire
    document.getElementById('registerForm')?.addEventListener('submit', function(e) {
        const btn = document.getElementById('submitBtn');
        if (btn) {
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Création en cours...';
            btn.disabled = true;
        }
        // IMPORTANT : Ne pas faire e.preventDefault() ici
    });
    </script>
</body>
</html>
