@extends('layouts.convoyeur')

@section('title', 'Détail feuille de route')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Détail de la feuille de route</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('convoyeur.dashboard') }}">Tableau de bord</a></li>
        <li class="breadcrumb-item"><a href="{{ route('convoyeur.feuilles.index') }}">Mes feuilles de route</a></li>
        <li class="breadcrumb-item active">{{ $feuille->reference }}</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            Informations générales
        </div>
        <div class="card-body">
            <p><strong>Référence :</strong> {{ $feuille->reference }}</p>
            <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}</p>
            <p><strong>État :</strong> {{ $feuille->etat }}</p>
            <p><strong>Bureau départ :</strong> {{ optional($feuille->bureauDepart)->nom ?? '-' }}</p>
            <p><strong>Bureau arrivée :</strong> {{ optional($feuille->bureauArrivee)->nom ?? '-' }}</p>
            <p><strong>Contenu / remarques :</strong> {{ $feuille->contenu }}</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            Colis dans cette feuille de route
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Référence colis</th>
                            <th>Contenu</th>
                            <th>Poids</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feuille->colis as $c)
                            <tr>
                                <td>{{ $c->reference }}</td>
                                <td>{{ $c->contenu }}</td>
                                <td>{{ $c->poids }} kg</td>
                                <td>{{ $c->statuCourant ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center p-3">
                                    Aucun colis dans cette feuille de route.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="{{ route('convoyeur.feuilles.index') }}" class="btn btn-secondary">
        Retour à la liste
    </a>
</div>
@endsection
