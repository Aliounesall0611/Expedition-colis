@extends('layouts.agent')

@section('title', 'Mon profil')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé --}}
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
                            <i class="fas fa-user-check fa-3x" style="color: #2c1a0a;"></i>
                        </div>
                    </div>

                    <h5 class="mb-1 fw-bold" style="color: #b8860b;">
                        {{ $user->prenom }} {{ $user->nom }}
                    </h5>
                    <p class="mb-2 text-muted small">
                        <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                            <i class="fas fa-user-check me-1"></i>Agent de poste
                        </span>
                    </p>

                    <p class="mb-1 text-muted">
                        <i class="fas fa-envelope me-2" style="color: #ffd078;"></i> {{ $user->email }}
                    </p>

                    @if($user->telephone ?? false)
                        <p class="mb-1 text-muted">
                            <i class="fas fa-phone me-2" style="color: #ffd078;"></i> {{ $user->telephone }}
                        </p>
                    @endif

                    <hr>

                    <div class="text-start small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted"><i class="fas fa-id-badge me-2" style="color: #ffd078;"></i>Identifiant :</span>
                            <span class="fw-semibold">#{{ $user->id }}</span>
                        </div>
                        @if($agentPost && $agentPost->bureau)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted"><i class="fas fa-building me-2" style="color: #ffd078;"></i>Bureau :</span>
                                <span class="fw-semibold">{{ $agentPost->bureau->nom }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted"><i class="fas fa-id-card me-2" style="color: #ffd078;"></i>Matricule :</span>
                                <span class="fw-semibold">{{ $agentPost->matricule }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between">
                            <span class="text-muted"><i class="fas fa-clock me-2" style="color: #ffd078;"></i>Membre depuis :</span>
                            <span class="fw-semibold">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4">
                    <hr>
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-lock me-1" style="color: #ffd078;"></i>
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
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="infos-tab" data-bs-toggle="tab"
                                    data-bs-target="#infos" type="button" role="tab"
                                    aria-controls="infos" aria-selected="true">
                                <i class="fas fa-user-edit me-1" style="color: #ffd078;"></i>
                                Informations personnelles
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab"
                                    data-bs-target="#security" type="button" role="tab"
                                    aria-controls="security" aria-selected="false">
                                <i class="fas fa-lock me-1" style="color: #ffd078;"></i>
                                Sécurité
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4">
                    <div class="tab-content">

                        {{-- Onglet infos personnelles --}}
                        <div class="tab-pane fade show active" id="infos" role="tabpanel" aria-labelledby="infos-tab">
                            <form action="{{ route('agent.profil.update') }}" method="POST" id="infosForm">
                                @csrf
                                @method('PUT')

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Nom</label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                            </span>
                                            <input type="text" name="nom" class="form-control"
                                                   value="{{ old('nom', $user->nom) }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Prénom</label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                            </span>
                                            <input type="text" name="prenom" class="form-control"
                                                   value="{{ old('prenom', $user->prenom) }}" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Email professionnel</label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-envelope" style="color: #2c1a0a;"></i>
                                            </span>
                                            <input type="email" name="email" class="form-control"
                                                   value="{{ old('email', $user->email) }}" required>
                                        </div>
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                            Cette adresse sera utilisée pour les notifications et la connexion.
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Téléphone</label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-phone" style="color: #2c1a0a;"></i>
                                            </span>
                                            <input type="text" name="telephone" class="form-control"
                                                   value="{{ old('telephone', $user->telephone ?? '') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Adresse</label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="background: #ffd078; border: none;">
                                                <i class="fas fa-map-marker-alt" style="color: #2c1a0a;"></i>
                                            </span>
                                            <input type="text" name="adresse" class="form-control"
                                                   value="{{ old('adresse', $user->adresse ?? '') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex justify-content-end">
                                    <button type="submit" class="btn px-4" id="infosSubmitBtn" style="background: #ffd078; color: #2c1a0a;">
                                        <i class="fas fa-save me-2"></i>Enregistrer les modifications
                                        <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="infosSpinner">
                                            <span class="visually-hidden">Chargement...</span>
                                        </div>
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Onglet sécurité (changement de mot de passe) --}}
                        <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                            <form action="{{ route('agent.profil.password.update') }}" method="POST" id="securityForm">
                                @csrf
                                @method('PUT')

                                <div class="alert mb-4" style="background: rgba(255, 208, 120, 0.1); border: none; border-radius: 10px;">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-info-circle fa-2x me-3" style="color: #ffd078;"></i>
                                        <div class="small">
                                            Laissez les champs vides si vous ne souhaitez pas modifier votre mot de passe.
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Mot de passe actuel</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-lock" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="password" name="current_password" class="form-control"
                                               autocomplete="current-password" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nouveau mot de passe</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-key" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control"
                                               autocomplete="new-password" id="password">
                                    </div>
                                    <small class="text-muted">Minimum 8 caractères</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-check-circle" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="password" name="password_confirmation" class="form-control"
                                               autocomplete="new-password">
                                    </div>
                                </div>

                                <div class="mt-4 d-flex justify-content-end">
                                    <button type="submit" class="btn px-4" id="securitySubmitBtn" style="background: #28a745; color: white;">
                                        <i class="fas fa-key me-2"></i>Mettre à jour le mot de passe
                                        <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="securitySpinner">
                                            <span class="visually-hidden">Chargement...</span>
                                        </div>
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div> {{-- .tab-content --}}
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

    .nav-tabs {
        border-bottom: 2px solid #f0f0f0;
    }

    .nav-tabs .nav-link {
        border: none;
        color: #6c757d;
        font-weight: 500;
        padding: 10px 20px;
        transition: all 0.2s ease;
    }

    .nav-tabs .nav-link:hover {
        color: #b8860b;
        background: transparent;
    }

    .nav-tabs .nav-link.active {
        color: #b8860b;
        background: transparent;
        border-bottom: 2px solid #ffd078;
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

    #infosSubmitBtn:hover {
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.4);
    }

    #securitySubmitBtn:hover {
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .nav-tabs .nav-link {
            padding: 8px 12px;
            font-size: 12px;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 8px;
        }
    }
</style>

@push('scripts')
<script>
    // Formulaire infos personnelles
    document.getElementById('infosForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('infosSubmitBtn');
        const spinner = document.getElementById('infosSpinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Formulaire sécurité
    document.getElementById('securityForm')?.addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;

        if (password && password.length < 8) {
            e.preventDefault();
            alert('Le mot de passe doit contenir au moins 8 caractères');
            return;
        }

        const btn = document.getElementById('securitySubmitBtn');
        const spinner = document.getElementById('securitySpinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
