@extends('layouts.agent')

@section('title', 'Détail du colis')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Détail du colis {{ $coli->reference }}</h1>

    @if(session('success'))
        <div class="mt-2 alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('agent.colis.index') }}" class="mb-3 btn btn-secondary">Retour à la liste</a>


        @if($coli->statuCourant === 'ENREGISTRE')
        <a href="{{ route('agent.colis.edit', $coli) }}" class="mb-3 btn btn-primary">Modifier</a>

        <form action="{{ route('agent.colis.destroy', $coli) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Voulez-vous vraiment supprimer ce colis ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="mb-3 btn btn-danger">Supprimer</button>
        </form>
    @endif

    <div class="card">
        <div class="card-body">
            <p><strong>Référence :</strong> {{ $coli->reference }}</p>
            <p><strong>Contenu :</strong> {{ $coli->contenu }}</p>
            <p><strong>Poids :</strong> {{ $coli->poids }} kg</p>
            <p><strong>Statut courant :</strong> {{ $coli->statuCourant }}</p>
            <p><strong>Bureau origine :</strong> {{ optional($coli->bureauOrigine)->nom }}</p>
            <p><strong>Bureau destinataire :</strong> {{ optional($coli->bureauDestinataire)->nom }}</p>
            <p><strong>Prénom destinataire :</strong>{{ $coli->destinataire_prenom }}</p>
            <p><strong>Nom destinataire :</strong>{{ $coli->destinataire_nom }}</p>
            <p><strong>Numéro du destinataire :</strong>{{ $coli->destinataire_telephone }}</p>
             <p><strong>Date de création :</strong> {{ $coli->dateCreation }}</p>
             <p><strong>Date arrivée destinataire :</strong> {{ $coli->dateArriveDest }}</p>
             <p><strong>Date limite:</strong> {{ $coli->datelimite }}</p>
             <p><strong>Mode de retrait :</strong> {{ $coli->modeRetrait }}</p>
             <p><strong>Mode de paiement :</strong> {{ $coli->modePaiement }}</p>
             <p><strong>Statut de paiement :</strong> {{ $coli->statuPaiement }}</p>
             <p><strong>Montant :</strong> {{ $coli->montant }} F CFA</p>

        </div>
    </div>
</div>
@endsection
