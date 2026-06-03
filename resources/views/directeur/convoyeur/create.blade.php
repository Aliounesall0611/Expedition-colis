@extends('layouts.directeur')

@section('title', 'Ajouter un convoyeur')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-truck-moving fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Ajouter un convoyeur</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-plus-circle me-1"></i>
                                        Créez un nouveau compte convoyeur et renseignez ses informations
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.convoyeurs.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages d'erreur --}}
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

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 48px; height: 48px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-truck fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations du convoyeur</h5>
                            <small class="text-muted">Identité, compte utilisateur et informations de conduite</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('directeur.convoyeurs.store') }}" method="POST" id="convoyeurForm">
                        @csrf

                        {{-- Bloc 1 : Informations du compte --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                <i class="fas fa-user-circle me-2"></i>Compte utilisateur
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                                        Nom <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="text" name="nom"
                                               class="form-control @error('nom') is-invalid @enderror"
                                               value="{{ old('nom') }}" required>
                                    </div>
                                    @error('nom')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-user me-1" style="color: #ffd078;"></i>
                                        Prénom <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="text" name="prenom"
                                               class="form-control @error('prenom') is-invalid @enderror"
                                               value="{{ old('prenom') }}" required>
                                    </div>
                                    @error('prenom')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-envelope me-1" style="color: #ffd078;"></i>
                                        Email professionnel <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-envelope" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="email" name="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email') }}" required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        Utilisé pour la connexion et les notifications
                                    </div>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-lock me-1" style="color: #ffd078;"></i>
                                        Mot de passe provisoire <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-key" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="password" name="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               required>
                                        <button type="button" class="btn" style="background: #ffd078; color: #2c1a0a;" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        Le convoyeur devra le modifier à sa première connexion
                                    </div>
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- Bloc 2 : Informations convoyeur --}}
                        <div class="mb-4">
                            <h6 class="text-uppercase mb-3" style="color: #b8860b;">
                                <i class="fas fa-id-card me-2"></i>Profil convoyeur
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-qrcode me-1" style="color: #ffd078;"></i>
                                        Matricule <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-id-badge" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="text" name="matricule"
                                               class="form-control @error('matricule') is-invalid @enderror"
                                               value="{{ old('matricule') }}" required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        Identifiant interne du convoyeur (ex : CV-001)
                                    </div>
                                    @error('matricule')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-id-card me-1" style="color: #ffd078;"></i>
                                        Numéro de permis <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-address-card" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="text" name="num_permis"
                                               class="form-control @error('num_permis') is-invalid @enderror"
                                               value="{{ old('num_permis') }}" required>
                                    </div>
                                    @error('num_permis')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                        Date d'expiration du permis <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-calendar-times" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="date" name="exp_permis"
                                               class="form-control @error('exp_permis') is-invalid @enderror"
                                               value="{{ old('exp_permis') }}" required>
                                    </div>
                                    @error('exp_permis')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-truck me-1" style="color: #ffd078;"></i>
                                        Type de véhicule <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-car" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="text" name="typeVehicule"
                                               class="form-control @error('typeVehicule') is-invalid @enderror"
                                               value="{{ old('typeVehicule') }}" required>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                        Exemple : Moto, Camionnette, Camion 3T, etc.
                                    </div>
                                    @error('typeVehicule')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-plate me-1" style="color: #ffd078;"></i>
                                        Immatriculation <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-car-side" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="text" name="immatriculation"
                                               class="form-control @error('immatriculation') is-invalid @enderror"
                                               value="{{ old('immatriculation') }}" required>
                                    </div>
                                    @error('immatriculation')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Séparateur --}}
                        <hr class="my-4">

                        {{-- Boutons --}}
                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('directeur.convoyeurs.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn px-4" id="submitBtn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-save me-2"></i>Enregistrer le convoyeur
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
    const passwordInput = document.querySelector('input[name="password"]');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    }

    // Loader lors de la soumission
    document.getElementById('convoyeurForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Génération automatique du matricule (optionnel)
    const nomInput = document.querySelector('input[name="nom"]');
    const matriculeInput = document.querySelector('input[name="matricule"]');

    if (nomInput && matriculeInput) {
        nomInput.addEventListener('blur', function() {
            if (!matriculeInput.value) {
                const nom = this.value.trim().toUpperCase().substring(0, 3);
                const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
                matriculeInput.value = `CV-${nom}-${random}`;
            }
        });
    }
</script>
@endpush
@endsection
