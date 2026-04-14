@extends('layouts.agent')

@section('title', 'Préparer une livraison à domicile')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Préparer une livraison à domicile</h1>

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    <div class="card mt-3">
        <div class="card-body">
            <h5>Colis</h5>
            <p><strong>Référence :</strong> {{ $colis->reference }}</p>
            <p><strong>Contenu :</strong> {{ $colis->contenu }}</p>
            <p><strong>Client :</strong> {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }} ({{ $colis->destinataire_telephone }})</p>

            <hr>

            <form action="{{ route('agent.colis.livraison.store', $colis) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="adresse" class="form-label">Adresse</label>
                    <input type="text" name="adresse" id="adresse"
                           class="form-control @error('adresse') is-invalid @enderror"
                           value="{{ old('adresse') }}" required>
                    @error('adresse')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="repere" class="form-label">Repère (point de repère)</label>
                    <input type="text" name="repere" id="repere"
                           class="form-control @error('repere') is-invalid @enderror"
                           value="{{ old('repere') }}">
                    @error('repere')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="telephoneClient" class="form-label">Téléphone client</label>
                    <input type="text" name="telephoneClient" id="telephoneClient"
                           class="form-control @error('telephoneClient') is-invalid @enderror"
                           value="{{ old('telephoneClient', $colis->destinataire_telephone) }}" required>
                    @error('telephoneClient')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="numId" class="form-label">Numéro d'identification (pièce)</label>
                    <input type="number" name="numId" id="numId"
                           class="form-control @error('numId') is-invalid @enderror"
                           value="{{ old('numId') }}" required>
                    @error('numId')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label">Date de livraison prévue</label>
                    <input type="date" name="date" id="date"
                           class="form-control @error('date') is-invalid @enderror"
                           value="{{ old('date', now()->toDateString()) }}" required>
                    @error('date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="livreur_id" class="form-label">Livreur</label>
                    <select name="livreur_id" id="livreur_id"
                            class="form-control @error('livreur_id') is-invalid @enderror" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($livreurs as $livreur)
                            <option value="{{ $livreur->id }}" {{ old('livreur_id') == $livreur->id ? 'selected' : '' }}>
                                {{ $livreur->user->prenom ?? '' }} {{ $livreur->user->nom ?? '' }}
                                ({{ $livreur->zone_couvert }})
                            </option>
                        @endforeach
                    </select>
                    @error('livreur_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="vehicule_id" class="form-label">Véhicule</label>
                    <select name="vehicule_id" id="vehicule_id"
                            class="form-control @error('vehicule_id') is-invalid @enderror" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach($vehicules as $vehicule)
                            <option value="{{ $vehicule->id }}" {{ old('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
                                {{ $vehicule->immatriculation }} ({{ $vehicule->typeVehicule }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicule_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    Valider la préparation
                </button>
                <a href="{{ route('agent.colis.show', $colis) }}" class="btn btn-secondary ms-2">
                    Annuler
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
