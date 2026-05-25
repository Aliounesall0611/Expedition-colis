@extends('layouts.directeur')

@section('title', 'Modifier un convoyeur')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Modifier un convoyeur</h1>
            <p class="mb-0 text-muted small">
                Mettez à jour les informations du convoyeur et de son compte utilisateur.
            </p>
        </div>

        <a href="{{ route('directeur.convoyeurs.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>
            Retour à la liste
        </a>
    </div>

    {{-- Erreurs globales --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mt-1 mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <div class="mb-4 border-0 shadow-sm card">
        <div class="pb-0 bg-white border-0 card-header">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 42px; height: 42px; background: rgba(46, 204, 113, 0.1);">
                    <i class="fas fa-truck-moving text-success"></i>
                </div>
                <div>
                    <h2 class="mb-0 h6">Informations du convoyeur</h2>
                    <small class="text-muted">
                        Modifiez les données du profil convoyeur et de son compte.
                    </small>
                </div>
            </div>
        </div>

        <div class="mt-3 card-body">
            <form action="{{ route('directeur.convoyeurs.update', $convoyeur) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Bloc 1 : Compte utilisateur --}}
                <h6 class="mb-3 text-uppercase text-muted small">Compte utilisateur</h6>

                <div class="row g-3">
                    {{-- Nom --}}
                    <div class="col-md-6">
                        <label class="form-label">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom', $convoyeur->user->nom) }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Prénom --}}
                    <div class="col-md-6">
                        <label class="form-label">Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom', $convoyeur->user->prenom) }}" required>
                        @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-1 row g-3">
                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="form-label">Email professionnel <span class="text-danger">*</span></label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $convoyeur->user->email) }}" required>
                        <div class="form-text">
                            Utilisé pour la connexion et les notifications.
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Mot de passe (optionnel) --}}
                    <div class="col-md-6">
                        <label class="form-label">
                            Mot de passe (laisser vide pour ne pas changer)
                        </label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                {{-- Bloc 2 : Infos convoyeur --}}
                <h6 class="mb-3 text-uppercase text-muted small">Profil convoyeur</h6>

                <div class="row g-3">
                    {{-- Matricule --}}
                    <div class="col-md-6">
                        <label class="form-label">Matricule <span class="text-danger">*</span></label>
                        <input type="text" name="matricule"
                               class="form-control @error('matricule') is-invalid @enderror"
                               value="{{ old('matricule', $convoyeur->matricule) }}" required>
                        <div class="form-text">
                            Identifiant interne du convoyeur (ex : CV-001).
                        </div>
                        @error('matricule')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Numéro de permis --}}
                    <div class="col-md-6">
                        <label class="form-label">Numéro de permis <span class="text-danger">*</span></label>
                        <input type="text" name="num_permis"
                               class="form-control @error('num_permis') is-invalid @enderror"
                               value="{{ old('num_permis', $convoyeur->num_permis) }}" required>
                        @error('num_permis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-1 row g-3">
                    {{-- Date d’expiration du permis --}}
                    <div class="col-md-6">
                        <label class="form-label">Date d’expiration du permis <span class="text-danger">*</span></label>
                        <input type="date" name="exp_permis"
                               class="form-control @error('exp_permis') is-invalid @enderror"
                               value="{{ old('exp_permis', $convoyeur->exp_permis) }}" required>
                        @error('exp_permis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Type de véhicule --}}
                    <div class="col-md-6">
                        <label class="form-label">Type de véhicule <span class="text-danger">*</span></label>
                        <input type="text" name="typeVehicule"
                               class="form-control @error('typeVehicule') is-invalid @enderror"
                               value="{{ old('typeVehicule', $convoyeur->typeVehicule) }}" required>
                        <div class="form-text">
                            Exemple : Moto, Camionnette, Camion 3T, etc.
                        </div>
                        @error('typeVehicule')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Immatriculation --}}
                <div class="mt-3">
                    <label class="form-label">Immatriculation <span class="text-danger">*</span></label>
                    <input type="text" name="immatriculation"
                           class="form-control @error('immatriculation') is-invalid @enderror"
                           value="{{ old('immatriculation', $convoyeur->immatriculation) }}" required>
                    @error('immatriculation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Boutons --}}
                <div class="gap-2 mt-4 d-flex justify-content-end">
                    <a href="{{ route('directeur.convoyeurs.index') }}" class="border btn btn-light">
                        <i class="fas fa-times me-1"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Mettre à jour le convoyeur
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
