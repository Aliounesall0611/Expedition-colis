@extends('layouts.directeur')

@section('title', 'Modifier un livreur')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Modifier un livreur</h1>
            <p class="mb-0 text-muted small">
                Mettez à jour les informations du livreur et de son compte utilisateur.
            </p>
        </div>

        <a href="{{ route('directeur.livreur.index') }}" class="btn btn-outline-secondary btn-sm">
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
                     style="width: 42px; height: 42px; background: rgba(52, 152, 219, 0.1);">
                    <i class="fas fa-motorcycle text-primary"></i>
                </div>
                <div>
                    <h2 class="mb-0 h6">Informations du livreur</h2>
                    <small class="text-muted">
                        Modifiez les données du profil livreur et de son compte.
                    </small>
                </div>
            </div>
        </div>

        <div class="mt-3 card-body">
            <form action="{{ route('directeur.livreur.update', $livreur) }}" method="POST">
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
                               value="{{ old('nom', $livreur->user->nom) }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Prénom --}}
                    <div class="col-md-6">
                        <label class="form-label">Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom', $livreur->user->prenom) }}" required>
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
                               value="{{ old('email', $livreur->user->email) }}" required>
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

                {{-- Bloc 2 : Profil livreur --}}
                <h6 class="mb-3 text-uppercase text-muted small">Profil livreur</h6>

                <div class="row g-3">
                    {{-- Zone couverte --}}
                    <div class="col-md-6">
                        <label class="form-label">Zone couverte <span class="text-danger">*</span></label>
                        <input type="text" name="zone_couvert"
                               class="form-control @error('zone_couvert') is-invalid @enderror"
                               value="{{ old('zone_couvert', $livreur->zone_couvert) }}" required>
                        <div class="form-text">
                            Exemple : Dakar Plateau, Rufisque, Thiès Nord, etc.
                        </div>
                        @error('zone_couvert')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Type de véhicule --}}
                    <div class="col-md-6">
                        <label class="form-label">Type de véhicule <span class="text-danger">*</span></label>
                        <input type="text" name="typeVehicule"
                               class="form-control @error('typeVehicule') is-invalid @enderror"
                               value="{{ old('typeVehicule', $livreur->typeVehicule) }}" required>
                        <div class="form-text">
                            Exemple : Moto, Scooter, Voiture, Camionnette, etc.
                        </div>
                        @error('typeVehicule')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Capacité maximale --}}
                <div class="mt-3">
                    <label class="form-label">Capacité maximale (kg) <span class="text-danger">*</span></label>
                    <input type="number" step="0.1" min="0"
                           name="capaciteMax"
                           class="form-control @error('capaciteMax') is-invalid @enderror"
                           value="{{ old('capaciteMax', $livreur->capaciteMax) }}" required>
                    <div class="form-text">
                        Poids total maximum des colis qu’il peut transporter en une tournée.
                    </div>
                    @error('capaciteMax')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Boutons --}}
                <div class="gap-2 mt-4 d-flex justify-content-end">
                    <a href="{{ route('directeur.livreur.index') }}" class="border btn btn-light">
                        <i class="fas fa-times me-1"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Mettre à jour le livreur
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
