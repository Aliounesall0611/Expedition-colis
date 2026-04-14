@extends('layouts.livreur')

@section('title', 'Mon profil')

@section('content')
<div class="container">
    <h1>Mon profil</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Infos de base --}}
    <form action="{{ route('livreur.profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <h4>Informations personnelles</h4>

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $user->nom) }}">
            @error('nom') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $user->prenom) }}">
            @error('prenom') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $user->telephone) }}">
            @error('telephone') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <h4>Profil livreur</h4>

        <div class="mb-3">
            <label>Zone couverte</label>
            <input type="text" name="zone_couvert" class="form-control"
                   value="{{ old('zone_couvert', optional($livreur)->zone_couvert) }}">
            @error('zone_couvert') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Type de véhicule</label>
            <input type="text" name="typeVehicule" class="form-control"
                   value="{{ old('typeVehicule', optional($livreur)->typeVehicule) }}">
            @error('typeVehicule') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Capacité max</label>
            <input type="text" name="capaciteMax" class="form-control"
                   value="{{ old('capaciteMax', optional($livreur)->capaciteMax) }}">
            @error('capaciteMax') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>

    <hr>

    {{-- Mot de passe --}}
    <form action="{{ route('livreur.profil.password.update') }}" method="POST" class="mt-4">
        @csrf
        @method('PUT')

        <h4>Mot de passe</h4>

        <div class="mb-3">
            <label>Mot de passe actuel</label>
            <input type="password" name="current_password" class="form-control">
            @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Nouveau mot de passe</label>
            <input type="password" name="password" class="form-control">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-warning">Changer le mot de passe</button>
    </form>
</div>
@endsection
