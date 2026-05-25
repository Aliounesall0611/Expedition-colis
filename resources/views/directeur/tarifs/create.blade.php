@extends('layouts.directeur')

@section('title', 'Ajouter une zone tarifaire')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1 h3">Nouvelle zone tarifaire</h1>
            <p class="mb-0 text-muted small">
                Crée une zone pour organiser tes tarifs de livraison par périmètre géographique.
            </p>
        </div>
        <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>
            Retour à la liste
        </a>
    </div>

    {{-- Messages d'erreur --}}
    @if ($errors->any())
        <div class="mt-2 alert alert-danger">
            <div class="d-flex">
                <div class="me-2">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <strong>Des erreurs sont survenues :</strong>
                    <ul class="mt-1 mb-0">
                        @foreach ($errors->all() as $error)
                            <li class="small">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Carte formulaire --}}
    <div class="mt-4 mb-4 border-0 shadow-sm card">
        <div class="pb-0 bg-white border-0 card-header">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 40px; height: 40px; background: rgba(52, 152, 219, 0.1);">
                    <i class="fas fa-map-marker-alt text-primary"></i>
                </div>
            <div>
                    <h2 class="mb-0 h6">Informations sur la zone</h2>
                    <small class="text-muted">
                        Renseigne le nom et une courte description de la zone tarifaire.
                    </small>
                </div>
            </div>
        </div>

        <div class="mt-3 card-body">
            <form method="POST" action="{{ route('directeur.tarifs.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nom de la zone <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="nomZone"
                        class="form-control @error('nomZone') is-invalid @enderror"
                        value="{{ old('nomZone') }}"
                        placeholder="Ex. Bambey centre, Dakar banlieue, Zone rurale..."
                        required
                    >
                    @error('nomZone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @else
                        <small class="text-muted">
                            Choisis un nom clair pour identifier facilement cette zone dans les tarifs.
                        </small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="3"
                        placeholder="Ex. Zone couvrant tous les quartiers au sein de Bambey ville."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @else
                        <small class="text-muted">
                            Optionnel, mais utile pour préciser les quartiers ou communes inclus.
                        </small>
                    @enderror
                </div>

                <div class="gap-2 mt-4 d-flex justify-content-end">
                    <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-outline-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Enregistrer la zone
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
