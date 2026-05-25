@extends('layouts.directeur')


@section('title', 'Mon profil')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4 mb-3">Mon profil</h1>

    {{-- Messages flash --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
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

    <div class="row g-4">

        {{-- Colonne gauche : carte identité --}}
        <div class="col-lg-4">
            <div class="border-0 shadow card h-100">
                <div class="text-center card-body">

                    {{-- Avatar circulaire (placeholder si pas encore géré en BDD) --}}
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 90px; height: 90px; background: rgba(0,0,0,0.03);">
                            <i class="fas fa-user-tie" style="font-size: 2.5rem; color: #e67e22;"></i>
                        </div>
                    </div>

                    <h5 class="mb-1">
                        {{ $user->prenom }} {{ $user->nom }}
                    </h5>
                    <p class="mb-2 text-muted small">
                        Directeur Régionnal
                    </p>

                    <p class="mb-1 text-muted small">
                        <i class="fas fa-envelope me-1"></i> {{ $user->email }}
                    </p>

                    <hr>

                    <div class="text-start small text-muted">
                        <p class="mb-1">
                            <i class="fas fa-id-badge me-2 text-secondary"></i>
                            Identifiant : <span class="fw-semibold">{{ $user->id }}</span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-clock me-2 text-secondary"></i>
                            Membre depuis :
                            <span class="fw-semibold">
                                {{ $user->created_at ? $user->created_at->format('d/m/Y') : '' }}
                            </span>
                        </p>
                        {{-- Ajoute ici d'autres infos si tu veux (dernier login, rôle, etc.) --}}
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : formulaire --}}
        <div class="col-lg-8">
            <div class="border-0 shadow card">
                <div class="pb-0 bg-white border-0 card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="infos-tab" data-bs-toggle="tab"
                                    data-bs-target="#infos" type="button" role="tab"
                                    aria-controls="infos" aria-selected="true">
                                <i class="fas fa-user-edit me-1"></i>
                                Informations personnelles
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab"
                                    data-bs-target="#security" type="button" role="tab"
                                    aria-controls="security" aria-selected="false">
                                <i class="fas fa-lock me-1"></i>
                                Sécurité
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content">

                        {{-- Onglet infos personnelles --}}
                        <div class="tab-pane fade show active" id="infos" role="tabpanel" aria-labelledby="infos-tab">
                            <form action="{{ route('directeur.profil.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nom</label>
                                        <input type="text" name="nom" class="form-control"
                                               value="{{ old('nom', $user->nom) }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Prénom</label>
                                        <input type="text" name="prenom" class="form-control"
                                               value="{{ old('prenom', $user->prenom) }}" required>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Email professionnel</label>
                                        <input type="email" name="email" class="form-control"
                                               value="{{ old('email', $user->email) }}" required>
                                        <div class="form-text">
                                            Cette adresse sera utilisée pour les notifications et la connexion.
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i>
                                        Enregistrer les modifications
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Onglet sécurité (changement de mot de passe) --}}
                        <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                            <form action="{{ route('directeur.profil.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="alert alert-warning small">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Laissez les champs vides si vous ne souhaitez pas modifier votre mot de passe.
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nouveau mot de passe</label>
                                    <input type="password" name="password" class="form-control"
                                           autocomplete="new-password">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Confirmer le mot de passe</label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                           autocomplete="new-password">
                                </div>

                                <div class="mt-4 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="fas fa-key me-1"></i>
                                        Mettre à jour le mot de passe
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
@endsection
