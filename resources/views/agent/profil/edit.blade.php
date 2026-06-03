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
                                Gérez vos informations personnelles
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
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger border-0 shadow-sm">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-edit me-2"></i>Informations personnelles
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('agent.profil.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nom</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="nom"
                                           class="form-control @error('nom') is-invalid @enderror"
                                           value="{{ old('nom', $user->nom) }}"
                                           required>
                                </div>
                                @error('nom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Prénom</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-user" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           name="prenom"
                                           class="form-control @error('prenom') is-invalid @enderror"
                                           value="{{ old('prenom', $user->prenom) }}"
                                           required>
                                </div>
                                @error('prenom')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Adresse email</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-envelope" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}"
                                       required>
                            </div>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-phone" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="tel"
                                       name="telephone"
                                       class="form-control @error('telephone') is-invalid @enderror"
                                       value="{{ old('telephone', $user->telephone) }}">
                            </div>
                            @error('telephone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nouveau mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-lock" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Laisser vide pour ne pas changer">
                            </div>
                            <small class="text-muted">Minimum 8 caractères</small>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirmation mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-check-circle" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control">
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('agent.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-save me-1"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-building me-2"></i>Informations bureau
                    </h6>
                </div>
                <div class="card-body">
                    @if($agentPost && $agentPost->bureau)
                        <div class="text-center mb-3">
                            <div class="rounded-circle bg-light p-3 d-inline-flex mb-2">
                                <i class="fas fa-building fa-2x" style="color: #ffd078;"></i>
                            </div>
                            <h5>{{ $agentPost->bureau->nom }}</h5>
                            <p class="text-muted small">Code: {{ $agentPost->bureau->codeInterne ?? '-' }}</p>
                            <p class="text-muted small">Matricule: {{ $agentPost->matricule }}</p>
                        </div>
                        <hr>
                        <div class="small">
                            <p class="mb-1">
                                <strong><i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i> Bureau affecté :</strong><br>
                                {{ $agentPost->bureau_affecte }}
                            </p>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-building fa-3x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Aucun bureau associé</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Informations sur le rôle --}}
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-shield-alt me-2"></i>Informations compte
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Rôle :</strong>
                        <span class="badge ms-2" style="background: #ffd078; color: #2c1a0a;">
                            @switch($user->role)
                                @case('DIRECTEUR')
                                    <i class="fas fa-user-tie me-1"></i>Directeur
                                    @break
                                @case('AGENT_POSTE')
                                    <i class="fas fa-user-check me-1"></i>Agent de poste
                                    @break
                                @case('CONVOYEUR')
                                    <i class="fas fa-truck me-1"></i>Convoyeur
                                    @break
                                @case('LIVREUR')
                                    <i class="fas fa-motorcycle me-1"></i>Livreur
                                    @break
                                @default
                                    {{ $user->role }}
                            @endswitch
                        </span>
                    </div>
                    <div>
                        <strong>Membre depuis :</strong><br>
                        <small>{{ $user->created_at->format('d/m/Y') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
