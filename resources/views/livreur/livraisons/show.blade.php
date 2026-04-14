@extends('layouts.livreur')

@section('title', "Détail livraison #{$livraison->id}")

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Détail de la livraison</h1>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    <div class="card mt-3">
        <div class="card-body">
            <h5>Informations livraison</h5>
            <p><strong>ID livraison :</strong> {{ $livraison->id }}</p>
            <p><strong>Date prévue :</strong> {{ $livraison->date }}</p>
            <p><strong>Adresse :</strong> {{ $livraison->adresse }}</p>
            <p><strong>Repère :</strong> {{ $livraison->repere ?: '-' }}</p>
            <p><strong>Téléphone client :</strong> {{ $livraison->telephoneClient }}</p>
            <p><strong>État :</strong> {{ $livraison->etat }}</p>
            @if($livraison->etat === 'ECHEC')
                <p><strong>Motif échec :</strong> {{ $livraison->motifEchec }}</p>
            @endif

            <hr>

            <h5>Colis</h5>
            @if($livraison->colis)
                <p><strong>Référence :</strong> {{ $livraison->colis->reference }}</p>
                <p><strong>Contenu :</strong> {{ $livraison->colis->contenu }}</p>
                <p><strong>Montant :</strong> {{ number_format($livraison->colis->montant, 0, ',', ' ') }} F CFA</p>
                <p><strong>Statut colis :</strong> {{ $livraison->colis->statuCourant }}</p>
            @else
                <p>Aucun colis lié.</p>
            @endif

            <hr>

            @if(in_array($livraison->etat, ['ASSIGNEE','EN_COURS']))
                <div class="d-flex">
                    <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST" class="me-2">
                        @csrf
                        <button type="submit" class="btn btn-success"
                                onclick="return confirm('Confirmer la livraison de ce colis ?')">
                            Marquer comme livrée
                        </button>
                    </form>

                    <form action="{{ route('livreur.livraisons.echec', $livraison) }}" method="POST"
                          onsubmit="return askMotifEchec(this);">
                        @csrf
                        <input type="hidden" name="motifEchec" value="">
                        <button type="submit" class="btn btn-danger">
                            Marquer en échec
                        </button>
                    </form>
                </div>
            @endif

            <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Retour</a>
        </div>
    </div>
</div>

<script>
function askMotifEchec(form) {
    const motif = prompt("Motif de l'échec de livraison :");
    if (!motif) return false;
    form.querySelector('input[name="motifEchec"]').value = motif;
    return true;
}
</script>
@endsection
