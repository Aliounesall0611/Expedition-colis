@extends('layouts.agent')

@section('title', 'Confirmer le retrait du colis')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Confirmer le retrait</h1>

    <div class="mt-3 card">
        <div class="card-body">
            <h5>Informations du colis</h5>

            <p><strong>Référence :</strong> {{ $colis->reference }}</p>
            <p><strong>Contenu :</strong> {{ $colis->contenu }}</p>
            <p><strong>Poids :</strong> {{ $colis->poids }} kg</p>

            <hr>
            <h5>Destinataire</h5>
            <p><strong>Nom complet :</strong> {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</p>
            <p><strong>Téléphone :</strong> {{ $colis->destinataire_telephone }}</p>

            <hr>
            <h5>Bureaux</h5>
            <p><strong>Origine :</strong> {{ optional($colis->bureauOrigine)->nom ?? '-' }}</p>
            <p><strong>Destinataire :</strong> {{ optional($colis->bureauDestinataire)->nom ?? '-' }}</p>

            <hr>
            <h5>Paiement</h5>
            <p><strong>Montant :</strong> {{ number_format($colis->montant, 0, ',', ' ') }} F CFA</p>
            <p><strong>Mode de paiement :</strong> {{ $colis->modePaiement }}</p>
            <p><strong>Statut paiement :</strong> {{ $colis->statuPaiement }}</p>

            <hr>
            <form action="{{ route('agent.colis.retirer', $colis) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">
                    Confirmer la remise au destinataire
                </button>
                <a href="{{ route('agent.colis.retrait.form') }}" class="btn btn-secondary ms-2">
                    Nouvelle recherche
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
