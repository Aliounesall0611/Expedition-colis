{{-- resources/views/commercant/profil/edit.blade.php --}}

@php
    use Illuminate\Support\Facades\Auth;
@endphp

@extends('commercant.layouts.app')

@section('title', 'Mon profil - YONEMAKO')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête --}}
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
                                <i class="fas fa-edit me-1"></i>
                                Gérez vos informations personnelles et professionnelles
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Informations personnelles --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                        Informations personnelles
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('commercant.profil.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('prenom') is-invalid @enderror"
                                           id="prenom" name="prenom" placeholder="Prénom"
                                           value="{{ old('prenom', Auth::user()->prenom) }}" required>
                                    <label for="prenom">Prénom</label>
                                    @error('prenom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror"
                                           id="nom" name="nom" placeholder="Nom"
                                           value="{{ old('nom', Auth::user()->nom) }}" required>
                                    <label for="nom">Nom</label>
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" placeholder="Email"
                                           value="{{ old('email', Auth::user()->email) }}" required>
                                    <label for="email">Email</label>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="tel" class="form-control @error('telephone') is-invalid @enderror"
                                           id="telephone" name="telephone" placeholder="Téléphone"
                                           value="{{ old('telephone', Auth::user()->telephone) }}" required>
                                    <label for="telephone">Téléphone</label>
                                    @error('telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                                <i class="fas fa-save me-2"></i>
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Informations de l'entreprise --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-building me-2" style="color: #ffd078;"></i>
                        Informations de l'entreprise
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('commercant.profil.entreprise.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('nom_commercial') is-invalid @enderror"
                                           id="nom_commercial" name="nom_commercial" placeholder="Nom commercial"
                                           value="{{ old('nom_commercial', Auth::user()->entreprise->nom_commercial) }}" required>
                                    <label for="nom_commercial">Nom commercial</label>
                                    @error('nom_commercial')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('raison_sociale') is-invalid @enderror"
                                           id="raison_sociale" name="raison_sociale" placeholder="Raison sociale"
                                           value="{{ old('raison_sociale', Auth::user()->entreprise->raison_sociale ?? '') }}">
                                    <label for="raison_sociale">Raison sociale (optionnel)</label>
                                    @error('raison_sociale')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('ninea') is-invalid @enderror"
                                           id="ninea" name="ninea" placeholder="NINEA"
                                           value="{{ old('ninea', Auth::user()->entreprise->ninea ?? '') }}">
                                    <label for="ninea">NINEA (optionnel)</label>
                                    @error('ninea')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('adresse_siege') is-invalid @enderror"
                                           id="adresse_siege" name="adresse_siege" placeholder="Adresse du siège"
                                           value="{{ old('adresse_siege', Auth::user()->entreprise->adresse_siege) }}" required>
                                    <label for="adresse_siege">Adresse du siège</label>
                                    @error('adresse_siege')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="email" class="form-control @error('email_pro') is-invalid @enderror"
                                           id="email_pro" name="email_pro" placeholder="Email professionnel"
                                           value="{{ old('email_pro', Auth::user()->entreprise->email_pro) }}" required>
                                    <label for="email_pro">Email professionnel</label>
                                    @error('email_pro')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="tel" class="form-control @error('telephone_pro') is-invalid @enderror"
                                           id="telephone_pro" name="telephone_pro" placeholder="Téléphone professionnel"
                                           value="{{ old('telephone_pro', Auth::user()->entreprise->telephone_pro) }}" required>
                                    <label for="telephone_pro">Téléphone professionnel</label>
                                    @error('telephone_pro')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                                <i class="fas fa-save me-2"></i>
                                Mettre à jour l'entreprise
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Changement de mot de passe --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-key me-2" style="color: #ffd078;"></i>
                        Changer le mot de passe
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('commercant.profil.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                           id="current_password" name="current_password" placeholder="Mot de passe actuel" required>
                                    <label for="current_password">Mot de passe actuel</label>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                           id="password" name="password" placeholder="Nouveau mot de passe" required>
                                    <label for="password">Nouveau mot de passe</label>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                           id="password_confirmation" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
                                    <label for="password_confirmation">Confirmer le mot de passe</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                                <i class="fas fa-key me-2"></i>
                                Changer le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Statut du compte --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-shield-alt me-2" style="color: #ffd078;"></i>
                        Statut du compte
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <small class="text-muted">Statut</small>
                            <p class="fw-bold">
                                @if(Auth::user()->entreprise->statut_compte === 'premium_actif')
                                    <span class="badge bg-success">
                                        <i class="fas fa-crown me-1"></i> Premium Actif
                                    </span>
                                @elseif(Auth::user()->entreprise->statut_compte === 'premium_essai')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i> Période d'essai
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-user me-1"></i> Gratuit
                                    </span>
                                @endif
                            </p>
                        </div>

                        <div class="col-6">
                            <small class="text-muted">Solde wallet</small>
                            <p class="fw-bold" style="color: #b8860b;">
                                {{ number_format(Auth::user()->entreprise->wallet_balance, 0, ',', ' ') }} FCFA
                            </p>
                        </div>

                        @if(Auth::user()->entreprise->premium_expire_at)
                            <div class="col-12">
                                <small class="text-muted">Date d'expiration Premium</small>
                                <p class="fw-bold">
                                    {{ Auth::user()->entreprise->premium_expire_at->format('d/m/Y') }}
                                    @if(Auth::user()->entreprise->premium_expire_at->isFuture())
                                        <span class="text-success">
                                            ({{ now()->diffInDays(Auth::user()->entreprise->premium_expire_at) }} jours restants)
                                        </span>
                                    @else
                                        <span class="text-danger">(Expiré)</span>
                                    @endif
                                </p>
                            </div>
                        @endif

                        <div class="col-12">
                            <small class="text-muted">Date d'inscription</small>
                            <p class="fw-bold">{{ Auth::user()->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>

                    @if(Auth::user()->entreprise->statut_compte !== 'premium_actif')
                        <div class="mt-3">
                            <a href="{{ route('commercant.abonnement.offres') }}" class="btn btn-primary w-100" style="background: #ffd078; border: none; color: #2c1a0a;">
                                <i class="fas fa-crown me-2"></i>
                                Passer à Premium
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
