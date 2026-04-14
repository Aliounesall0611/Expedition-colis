@extends('layouts.agent')

@section('title', 'Détails tracking')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Détails du colis</h1>

    <div class="card mt-3">
        <div class="card-body">

            {{-- Informations générales --}}
            <h5>Informations générales</h5>
            <p><strong>Référence :</strong> {{ $colis->reference }}</p>
            <p><strong>Statut courant :</strong> {{ $colis->statuCourant }}</p>
            <p><strong>Nature :</strong> {{ $colis->natureColis }}</p>
            <p><strong>Poids :</strong> {{ $colis->poids }} kg</p>

            {{-- Bureaux --}}
            <hr>
            <h5>Bureaux</h5>
            <p><strong>Bureau d'origine :</strong> {{ optional($colis->bureauOrigine)->nom ?? '-' }}</p>
            <p><strong>Bureau destinataire :</strong> {{ optional($colis->bureauDestinataire)->nom ?? '-' }}</p>

            {{-- Expéditeur (la personne qui a déposé le colis) --}}
            <hr>
            <h5>Expéditeur</h5>
            <p>
                <strong>Nom complet :</strong>
                {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}
            </p>
            <p><strong>Téléphone :</strong> {{ $colis->destinataire_telephone }}</p>

            {{-- Paiement --}}
            <hr>
            <h5>Paiement</h5>
            <p><strong>Montant :</strong> {{ number_format($colis->montant, 0, ',', ' ') }} F CFA</p>
            <p><strong>Mode de paiement :</strong> {{ $colis->modePaiement }}</p>
            <p><strong>Statut paiement :</strong> {{ $colis->statuPaiement }}</p>
        </div>
    </div>
</div>
@endsection
