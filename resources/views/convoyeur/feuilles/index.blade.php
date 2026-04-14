@extends('layouts.convoyeur')

@section('title', 'Mes feuilles de route')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">
        Mes feuilles de route
        @if(isset($convoyeur))
            <small class="text-muted">
                {{-- adapte selon les colonnes de ton modèle Convoyeur / User --}}
                ({{ $convoyeur->user->nom }} {{ ($convoyeur->user->prenom ) }})
            </small>
        @endif
    </h1>

    <ol class="mb-4 breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('agent.dashboard') }}">Tableau de bord</a></li>
        <li class="breadcrumb-item active">Feuilles de route</li>
    </ol>

    @if($feuilles->isEmpty())
        <div class="alert alert-info">
            Aucune feuille de route trouvée pour ce convoyeur.
        </div>
    @else
        <div class="card mb-4">
            <div class="card-header">
                <i class="me-1 fas fa-road"></i>
                Liste de mes feuilles de route
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Bureau départ</th>
                            <th>Bureau arrivée</th>
                            <th>Date</th>
                            <th>État</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feuilles as $feuille)
                            <tr>
                                <td>{{ $feuille->reference }}</td>
                                <td>{{ $feuille->bureauDepart->nom ?? '-' }}</td>
                                <td>{{ $feuille->bureauArrivee->nom ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}</td>
                                <td>{{ $feuille->etat }}</td>
                                <td>
                                    {{-- détail --}}
                                    <a href="{{ route('convoyeur.feuilles.show', $feuille) }}"
                                       class="btn btn-sm btn-primary">
                                        Détails
                                    </a>

                                    {{-- démarrer / terminer selon l'état --}}
                                    @if($feuille->etat === 'EN_ATTENTE')
                                        <form action="{{ route('convoyeur.feuilles.demarrer', $feuille) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                Démarrer
                                            </button>
                                        </form>
                                    @elseif($feuille->etat === 'EN_COURS')
                                        <form action="{{ route('convoyeur.feuilles.terminer', $feuille) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                Terminer
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
