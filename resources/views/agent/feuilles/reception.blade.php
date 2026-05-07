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
        @if ($feuilles->isEmpty())
            <div class="mt-3 alert alert-info">
                Aucune feuille de route en cours à livrer pour votre bureau.
            </div>
        @else

            {{-- 1) Bloc "sac à enregistrer maintenant" --}}
            @if(!empty($feuillePrincipale))
                <div class="mt-3 mb-4 card border-primary">
                    <div class="card-header bg-primary text-white">
                        Sac à enregistrer maintenant
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Référence sac :</strong>
                            {{ $feuillePrincipale->reference_colis ?? $feuillePrincipale->id }}
                        </p>
                        <p>
                            <strong>Trajet :</strong>
                            {{ $feuillePrincipale->bureau_exp }} → {{ $feuillePrincipale->bureau_dest }}
                        </p>
                        <p>
                          <strong>Convoyeur :</strong>
                              {{ $feuillePrincipale->convoyeur->user->prenom ?? '' }}
                                {{ $feuillePrincipale->convoyeur->user->nom ?? '' }}
                        </p>
                        <p>
                            <strong>Date :</strong>
                            {{ \Carbon\Carbon::parse($feuillePrincipale->date)->format('d/m/Y') }}
                        </p>

                        <form action="{{ route('agent.feuilles.reception.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="feuille_route_id" value="{{ $feuillePrincipale->id }}">
                            <button type="submit" class="btn btn-success">
                                Confirmer la réception de ce sac
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- 2) Ton formulaire existant avec le select, pour choisir un autre sac si besoin --}}
            <div class="mt-3 mb-4 card">
                <div class="card-body">
                    <form action="{{ route('agent.feuilles.reception.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Feuille de route à enregistrer</label>
                            <select name="feuille_route_id" class="form-select" required>
                                <option value="">-- Sélectionner une feuille de route --</option>
                                @foreach ($feuilles as $feuille)
                                    <option value="{{ $feuille->id }}"
                                        @if(!empty($feuillePrincipale) && $feuille->id === $feuillePrincipale->id)
                                            selected
                                        @endif
                                    >
                                        {{ $feuille->reference_colis }} -
                                        {{ $feuille->bureau_exp }} → {{ $feuille->bureau_dest }}
                                        ({{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Confirmer la réception du sac sélectionné
                        </button>
                    </form>
                </div>
            </div>

        @endif
    @endif
</div>
@endsection
