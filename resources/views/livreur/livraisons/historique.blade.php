@extends('layouts.livreur')

@section('title', "Historique des livraisons")

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Historique des livraisons</h1>

    @if($livraisons->isEmpty())
        <div class="alert alert-info mt-3">
            Aucun historique de livraison.
        </div>
    @else
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Référence colis</th>
                    <th>Client</th>
                    <th>Adresse</th>
                    <th>État</th>
                    <th>Motif échec</th>
                    <th>Date prévue</th>
                </tr>
            </thead>
            <tbody>
                @foreach($livraisons as $livraison)
                    <tr>
                        <td>{{ $livraison->id }}</td>
                        <td>{{ $livraison->colis->reference ?? '-' }}</td>
                        <td>{{ $livraison->colis->destinataire_prenom ?? '' }} {{ $livraison->colis->destinataire_nom ?? '' }}</td>
                        <td>{{ $livraison->adresse }}</td>
                        <td>{{ $livraison->etat }}</td>
                        <td>{{ $livraison->etat === 'ECHEC' ? $livraison->motifEchec : '-' }}</td>
                        <td>{{ $livraison->date }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $livraisons->links() }}
        </div>
    @endif
</div>
@endsection
