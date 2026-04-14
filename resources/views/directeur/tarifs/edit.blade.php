@extends('layouts.directeur')

@section('title', 'Modifier une zone tarifaire')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Modifier la zone : {{ $tarif_zone->nomZone }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <div class="card mt-3 mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('directeur.tarifs.update', $tarif_zone->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nom de la zone</label>
                    <input type="text" name="nomZone" class="form-control"
                           value="{{ old('nomZone', $tarif_zone->nomZone) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">
                        {{ old('description', $tarif_zone->description) }}
                    </textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Mettre à jour
                </button>
                <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-secondary">
                    Retour
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
