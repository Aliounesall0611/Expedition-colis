@extends('layouts.directeur')

@section('title', 'Ajouter un convoyeur')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Ajouter un convoyeur</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('directeur.convoyeurs.store') }}" method="POST">
                @csrf

                <h5 class="mb-3">Informations du compte</h5>

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control"
                           value="{{ old('prenom') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe provisoire</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <hr>

                <h5 class="mb-3">Informations convoyeur</h5>

                <div class="mb-3">
                    <label class="form-label">Matricule</label>
                    <input type="text" name="matricule" class="form-control"
                           value="{{ old('matricule') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Numéro de permis</label>
                    <input type="text" name="num_permis" class="form-control"
                           value="{{ old('num_permis') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date d’expiration du permis</label>
                    <input type="date" name="exp_permis" class="form-control"
                           value="{{ old('exp_permis') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type de véhicule</label>
                    <input type="text" name="typeVehicule" class="form-control"
                           value="{{ old('typeVehicule') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Immatriculation</label>
                    <input type="text" name="immatriculation" class="form-control"
                           value="{{ old('immatriculation') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('directeur.convoyeurs.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
