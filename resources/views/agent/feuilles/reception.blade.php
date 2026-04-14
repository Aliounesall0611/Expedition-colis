@extends('layouts.agent')

@section('title', 'Réception d\'une feuille de route')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Réception d'un sac de colis / feuille de route</h1>

    @if (session('success'))
        <div class="mt-3 alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-3 alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="mt-3 alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (! $hasBureau)
        <div class="mt-3 alert alert-warning">
            Aucun bureau n'est associé à votre compte. Veuillez contacter l'administrateur.
        </div>
    @else
        <div class="mt-3 mb-4 card">
            <div class="card-body">
                @if ($feuilles->isEmpty())
                    <p>Aucune feuille de route en cours à livrer pour votre bureau.</p>
                @else
                    <form action="{{ route('agent.feuilles.reception.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Feuille de route à enregistrer</label>
                            <select name="feuille_route_id" class="form-select" required>
                                <option value="">-- Sélectionner une feuille de route --</option>
                                @foreach ($feuilles as $feuille)
                                    <option value="{{ $feuille->id }}">
                                        {{-- Affiche ce qui t'est le plus utile --}}
                                        {{ $feuille->reference_colis }} -
                                        {{ $feuille->bureau_exp }} → {{ $feuille->bureau_dest }}
                                        ({{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Confirmer la réception du sac
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
