@extends('layouts.agent')

@section('title', 'Livraisons à domicile')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Colis à livrer à domicile</h1>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    @if(! $hasBureau)
        <div class="alert alert-warning mt-3">
            Aucun bureau n'est associé à votre compte agent.
        </div>
    @elseif($colis->isEmpty())
        <div class="alert alert-info mt-3">
            Aucun colis à livrer à domicile pour le moment.
        </div>
    @else
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                    <th>Mode retrait</th>
                    <th>Montant</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($colis as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->reference }}</td>
                        <td>{{ $c->destinataire_prenom }} {{ $c->destinataire_nom }}</td>
                        <td>{{ $c->destinataire_telephone }}</td>
                        <td>{{ $c->statuCourant }}</td>
                        <td>{{ $c->modeRetrait }}</td>
                        <td>{{ number_format($c->montant, 0, ',', ' ') }} F CFA</td>
                        <td>
                            @if($c->modeRetrait === 'DOMICILE' && in_array($c->statuCourant, ['ARRIVE_AU_BUREAU_DEST', 'EN_ATTENTE_LIVRAISON_DOM','EN_LIVRAISON_DOM']))
                                <a href="{{ route('agent.colis.livraison.create', $c) }}" class="btn btn-sm btn-warning">
                                    Préparer la livraison
                                </a>
                            @endif
                            <a href="{{ route('agent.colis.show', $c) }}" class="btn btn-sm btn-primary ms-1">
                                Détails
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
