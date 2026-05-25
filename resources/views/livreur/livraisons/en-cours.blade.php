@extends('layouts.livreur')

@section('title', "Livraisons en cours")

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Livraisons en cours</h1>

    @if ($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    @if($livraisons->isEmpty())
        <div class="alert alert-info mt-3">
            Aucune livraison en cours.
        </div>
    @else
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Référence colis</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>État</th>
                    <th>Date prévue</th>
                    <th>Montant à encaisser</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($livraisons as $livraison)
                    <tr>
                        <td>{{ $livraison->id }}</td>
                        <td>{{ $livraison->colis->reference ?? '-' }}</td>
                        <td>{{ $livraison->colis->destinataire_prenom ?? '' }} {{ $livraison->colis->destinataire_nom ?? '' }}</td>
                        <td>{{ $livraison->telephoneClient }}</td>
                        <td>{{ $livraison->adresse }}</td>
                        <td>{{ $livraison->etat }}</td>
                        <td>{{ $livraison->date }}</td>
                        <td>
    @if($livraison->colis->modePaiement === 'RECEPTION' && $livraison->colis->statuPaiement === 'NON_PAYE')
        {{ number_format($livraison->colis->montant, 0, ',', ' ') }} F CFA
    @else
        -
    @endif
</td>
                        <td class="d-flex">
                            <a href="{{ route('livreur.livraisons.show', $livraison) }}" class="btn btn-sm btn-primary me-1">
                                Détails
                            </a>

                            <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST" class="me-1 d-flex">
    @csrf

    @if($livraison->colis->modePaiement === 'RECEPTION' && $livraison->colis->statuPaiement === 'NON_PAYE')
        <input type="number"
               name="montant_encaisse"
               class="form-control form-control-sm me-1"
               style="width: 110px;"
               min="{{ $livraison->colis->montant }}"
               value="{{ $livraison->colis->montant }}"
               required>
    @endif

    <button type="submit" class="btn btn-sm btn-success"
            onclick="return confirm('Confirmer la livraison de ce colis ?')">
        Livrée
    </button>
</form>

                            <form action="{{ route('livreur.livraisons.echec', $livraison) }}" method="POST"
                                  onsubmit="return askMotifEchec(this);">
                                @csrf
                                <input type="hidden" name="motifEchec" value="">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Échec
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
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
