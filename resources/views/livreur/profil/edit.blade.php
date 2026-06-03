@extends('layouts.livreur')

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
    @if(session('success'))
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

    @if($errors->any())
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
                            <i class="fas fa-motorcycle fa-3x" style="color: #2c1a0a;"></i>
                        </div>
                    </div>

                    <h4 class="mb-1 fw-bold" style="color: #b8860b;">
                        {{ $user->prenom }} {{ $user->nom }}
                    </h4>
                    <p class="mb-2">
                        <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-motorcycle me-1"></i>Livreur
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
            {{-- Informations personnelles --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-user-edit fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations personnelles</h5>
                            <small class="text-muted">Modifiez vos informations de connexion</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('livreur.profil.update') }}" method="POST" id="profilForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user me-1" style="color: #ffd078;"></i>Nom
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="nom" class="form-control"
                                           value="{{ old('nom', $user->nom) }}" required>
                                </div>
                                @error('nom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user me-1" style="color: #ffd078;"></i>Prénom
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="prenom" class="form-control"
                                           value="{{ old('prenom', $user->prenom) }}" required>
                                </div>
                                @error('prenom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-phone me-1" style="color: #ffd078;"></i>Téléphone
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-phone" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="telephone" class="form-control"
                                           value="{{ old('telephone', $user->telephone) }}">
                                </div>
                                @error('telephone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-1" style="color: #ffd078;"></i>Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-envelope" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control"
                                           value="{{ old('email', $user->email) }}" required>
                                </div>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end">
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

            {{-- Informations livreur --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-truck fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Profil livreur</h5>
                            <small class="text-muted">Informations professionnelles</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('livreur.profil.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>Zone couverte
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-location-dot" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="zone_couvert" class="form-control"
                                           value="{{ old('zone_couvert', optional($livreur)->zone_couvert) }}">
                                </div>
                                @error('zone_couvert')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-truck me-1" style="color: #ffd078;"></i>Type de véhicule
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-car" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text" name="typeVehicule" class="form-control"
                                           value="{{ old('typeVehicule', optional($livreur)->typeVehicule) }}">
                                </div>
                                @error('typeVehicule')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i>Capacité max (kg)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-balance-scale" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="number" step="0.1" name="capaciteMax" class="form-control"
                                           value="{{ old('capaciteMax', optional($livreur)->capaciteMax) }}">
                                </div>
                                @error('capaciteMax')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn px-4" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-save me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Mot de passe --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-lock fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Sécurité</h5>
                            <small class="text-muted">Modifiez votre mot de passe</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('livreur.profil.password.update') }}" method="POST" id="passwordForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-key me-1" style="color: #ffd078;"></i>Mot de passe actuel
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-lock" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            @error('current_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-key me-1" style="color: #ffd078;"></i>Nouveau mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-key" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control" id="password" required>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-check-circle me-1" style="color: #ffd078;"></i>Confirmer le mot de passe
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-check-circle" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="alert mt-3" style="background: rgba(255, 208, 120, 0.1); border: none; border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle fa-2x me-3" style="color: #ffd078;"></i>
                                <div class="small">
                                    <strong class="d-block">Conseil de sécurité</strong>
                                    Utilisez un mot de passe d'au moins 8 caractères avec lettres, chiffres et symboles.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn px-4" id="passwordBtn" style="background: #dc3545; color: white;">
                                <i class="fas fa-key me-2"></i>Changer le mot de passe
                                <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="passwordSpinner">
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

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    #submitBtn:hover {
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.4);
    }

    #passwordBtn:hover {
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }
    }
</style>

@push('scripts')
<script>
    // Loader formulaire profil
    document.getElementById('profilForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Loader formulaire mot de passe
    document.getElementById('passwordForm')?.addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        if (password && password.length < 8) {
            e.preventDefault();
            alert('Le mot de passe doit contenir au moins 8 caractères.');
            return false;
        }

        const btn = document.getElementById('passwordBtn');
        const spinner = document.getElementById('passwordSpinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
