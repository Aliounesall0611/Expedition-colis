@extends('layouts.convoyeur')

@section('title', 'Mon profil')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-user-circle fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Mon profil</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-id-card me-1"></i>
                                Gérez vos informations personnelles et sécurisez votre compte
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages flash --}}
    @if (session('success'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <strong>Veuillez corriger les erreurs suivantes :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-times-circle me-1"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">

        {{-- Colonne gauche : carte identité --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    {{-- Avatar --}}
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #ffd078 0%, #ffc844 100%);">
                            <i class="fas fa-user-tie fa-3x" style="color: #2c1a0a;"></i>
                        </div>
                    </div>

                    <h4 class="mb-1 fw-bold" style="color: #b8860b;">
                        {{ $user->prenom }} {{ $user->nom }}
                    </h4>
                    <p class="mb-2">
                        <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-truck-moving me-1"></i>Convoyeur
                        </span>
                    </p>

                    <p class="mb-3">
                        <i class="fas fa-envelope me-2" style="color: #ffd078;"></i>
                        <a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a>
                    </p>

                    <hr>

                    <div class="text-start">
                        <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                            <i class="fas fa-info-circle me-2"></i>Informations
                        </h6>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-calendar-plus me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Membre depuis</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}
                            </p>
                        </div>

                        <div class="info-item">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-user-clock me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Dernière mise à jour</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4">
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1" style="color: #ffd078;"></i>
                            Compte sécurisé
                        </small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : formulaire --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 48px; height: 48px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-edit fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations personnelles</h5>
                            <small class="text-muted">Modifiez vos informations de connexion</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('convoyeur.profil.update') }}" method="POST" id="profilForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                                    Nom
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="nom" class="form-control"
                                           value="{{ old('nom', $user->nom) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                                    Prénom
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="prenom" class="form-control"
                                           value="{{ old('prenom', $user->prenom) }}" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-1" style="color: #ffd078;"></i>
                                    Email professionnel
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-envelope" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control"
                                           value="{{ old('email', $user->email) }}" required>
                                </div>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                    Cette adresse sera utilisée pour la connexion et les notifications
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-lock me-1" style="color: #ffd078;"></i>
                                Nouveau mot de passe
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-key" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Laissez vide pour ne pas changer"
                                       id="password">
                                <button type="button" class="btn" style="background: #ffd078; color: #2c1a0a;" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                Minimum 8 caractères
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-check-circle me-1" style="color: #ffd078;"></i>
                                Confirmer le mot de passe
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-check-circle" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control"
                                       placeholder="Confirmer le nouveau mot de passe">
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('convoyeur.dashboard') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn px-4" id="submitBtn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-save me-2"></i>Enregistrer
                                <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px !important;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }

    .info-item {
        transition: all 0.2s ease;
        padding: 8px;
        border-radius: 8px;
    }

    .info-item:hover {
        background: rgba(255, 208, 120, 0.05);
    }

    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    #submitBtn {
        transition: all 0.3s ease;
    }

    #submitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.4);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .d-flex.justify-content-end {
            flex-direction: column;
            gap: 10px;
        }

        .d-flex.justify-content-end .btn {
            width: 100%;
        }
    }
</style>

@push('scripts')
<script>
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    }

    // Loader lors de la soumission
    document.getElementById('profilForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Validation du mot de passe
    document.getElementById('profilForm')?.addEventListener('submit', function(e) {
        const password = passwordInput?.value;
        if (password && password.length > 0 && password.length < 8) {
            e.preventDefault();
            alert('Le mot de passe doit contenir au moins 8 caractères.');
            return false;
        }
    });
</script>
@endpush
@endsection
