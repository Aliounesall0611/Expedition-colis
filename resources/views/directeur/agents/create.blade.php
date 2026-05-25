@extends('layouts.directeur')

@section('title', 'Ajouter un agent')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Ajouter un agent</h1>
            <p class="mb-0 text-muted small">
                Créez un nouveau compte agent et affectez-le à un bureau.
            </p>
        </div>

        <a href="{{ route('directeur.agents.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>
            Retour à la liste
        </a>
    </div>

    {{-- Erreurs --}}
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
                    <i class="fas fa-user-tie text-primary"></i>
                </div>
                <div>
                    <h2 class="mb-0 h6">Informations de l’agent</h2>
                    <small class="text-muted">
                        Identité, accès et rattachement au bureau.
                    </small>
                </div>
            </div>
        </div>

        <div class="mt-3 card-body">
            <form action="{{ route('directeur.agents.store') }}" method="POST">
                @csrf

                {{-- Ligne 1 : Nom / Prénom --}}
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Prénom <span class="text-danger">*</span></label>
                        <input type="text" name="prenom"
                               class="form-control @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom') }}" required>
                        @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Ligne 2 : Email / Matricule --}}
                <div class="mt-1 row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Email professionnel <span class="text-danger">*</span></label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required>
                        <div class="form-text">
                            Utilisé pour la connexion et les notifications.
                        </div>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Matricule <span class="text-danger">*</span></label>
                        <input type="text" name="matricule"
                               class="form-control @error('matricule') is-invalid @enderror"
                               value="{{ old('matricule') }}" required>
                        <div class="form-text">
                            Identifiant interne de l’agent (ex : AG-001).
                        </div>
                        @error('matricule')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Mot de passe provisoire --}}
                <div class="mt-3">
                    <label class="form-label">Mot de passe provisoire <span class="text-danger">*</span></label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           value="{{ old('password') }}" required>
                    <div class="form-text">
                        L’agent sera invité à le modifier lors de sa première connexion.
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Bureau affecté --}}
                <div class="mt-3">
                    <label class="form-label">Bureau affecté <span class="text-danger">*</span></label>
                    <select name="bureau_id"
                            class="form-select @error('bureau_id') is-invalid @enderror"
                            required>
                        <option value="">-- Sélectionner un bureau --</option>
                        @foreach ($bureaux as $bureau)
                            <option value="{{ $bureau->id }}"
                                {{ old('bureau_id') == $bureau->id ? 'selected' : '' }}>
                                {{ $bureau->nom }} ({{ $bureau->codeInterne }})
                            </option>
                        @endforeach
                    </select>
                    @error('bureau_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Le bureau déterminera sa zone d’intervention principale.
                    </div>
                </div>

                {{-- Boutons --}}
                <div class="gap-2 mt-4 d-flex justify-content-end">
                    <a href="{{ route('directeur.agents.index') }}" class="border btn btn-light">
                        <i class="fas fa-times me-1"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Enregistrer l’agent
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
