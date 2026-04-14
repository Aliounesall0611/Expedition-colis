@extends('layouts.directeur')

@section('title', 'Modifier un livreur')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Modifier un livreur</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-4 card">
        <div class="card-body">
            <form action="{{ route('directeur.livreur.update', $livreur->id) }}" method="POST">
                @csrf
                @method('PUT')

                <h5 class="mb-3">Informations du compte</h5>

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom', $livreur->user->nom) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="prenom" class="form-control"
                           value="{{ old('prenom', $livreur->user->prenom) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $livreur->user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe (laisser vide pour ne pas changer)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <hr>

                <h5 class="mb-3">Informations livreur</h5>

                <div class="mb-3">
                    <label class="form-label">Zone couverte</label>
                    <input type="text" name="zone_couvert" class="form-control"
                           value="{{ old('zone_couvert', $livreur->zone_couvert) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type de véhicule</label>
                    <input type="text" name="typeVehicule" class="form-control"
                           value="{{ old('typeVehicule', $livreur->typeVehicule) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Capacite maximal</label>
                    <input type="text" name="capaciteMax" class="form-control"
                           value="{{ old('capaciteMax', $livreur->capaciteMax) }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <a href="{{ route('directeur.livreur.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection
