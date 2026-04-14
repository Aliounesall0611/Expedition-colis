@extends('layouts.livreur')

@section('title', 'Résultat recherche colis')

@section('content')
<div class="container mt-4">
    <h1>Résultat de la recherche</h1>

    <div class="mt-3 card">
        <div class="card-header">
            Colis {{ $colis->reference }}
        </div>
        <div class="card-body">
            <h5 class="card-title">
                Destinataire : {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}
            </h5>
            <p class="card-text">
                <strong>Téléphone :</strong> {{ $colis->destinataire_telephone }}<br>
                <strong>Contenu :</strong> {{ $colis->contenu }}<br>
                <strong>Poids :</strong> {{ $colis->poids }} kg<br>
                <strong>Mode retrait :</strong> {{ $colis->modeRetrait }}<br>
                <strong>Mode paiement :</strong> {{ $colis->modePaiement }} ({{ $colis->statuPaiement }})<br>
                <strong>Montant :</strong> {{ number_format($colis->montant, 0, ',', ' ') }} F CFA
            </p>

            <hr>

            <h5>Livraison à domicile</h5>
            <p class="card-text">
                <strong>Adresse :</strong> {{ $livraison->adresse }}<br>
                <strong>Repère :</strong> {{ $livraison->repere ?: '-' }}<br>
                <strong>Téléphone client :</strong> {{ $livraison->telephoneClient }}<br>
                <strong>Date prévue :</strong> {{ $livraison->date }}<br>
                <strong>État :</strong> {{ $livraison->etat }}<br>
                @if($livraison->etat === 'ECHEC' && $livraison->motifEchec)
                    <strong>Motif échec :</strong> {{ $livraison->motifEchec }}<br>
                @endif
            </p>

            <a href="{{ route('livreur.dashboard') }}" class="btn btn-secondary">
                Retour au tableau de bord
            </a>
            <a href="{{ route('livreur.livraisons.show', $livraison) }}" class="btn btn-primary ms-2">
                Voir la livraison
            </a>
        </div>
    </div>
</div>
@endsection
