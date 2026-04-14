@extends('layouts.livreur')

@section('title', "Tournée du jour")

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Tournée du jour - {{ $date }}</h1>

    @if(session('success'))
        <div class="mt-3 alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mt-3 alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($livraisons->isEmpty())
        <div class="mt-3 alert alert-info">
            Aucune livraison prévue pour aujourd'hui.
        </div>
    @else
        <table class="table mt-3 table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Référence colis</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>État</th>
                    <th>Date prévue</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($livraisons as $livraison)
                    @php $colis = $livraison->colis; @endphp
                    <tr>
                        <td>{{ $livraison->id }}</td>
                        <td>{{ $colis->reference ?? '-' }}</td>
                        <td>{{ $colis->destinataire_prenom ?? '' }} {{ $colis->destinataire_nom ?? '' }}</td>
                        <td>{{ $livraison->telephoneClient }}</td>
                        <td>{{ $livraison->adresse }}</td>
                        <td>{{ $livraison->etat }}</td>
                        <td>{{ $livraison->date }}</td>
                        <td class="d-flex">

                            {{-- Détails --}}
                            <a href="{{ route('livreur.livraisons.show', $livraison) }}" class="btn btn-sm btn-primary me-1">
                                Détails
                            </a>

                            {{-- Marquer livrée (avec gestion paiement si RECEPTION / NON_PAYE) --}}
                            @if($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE')
                                <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST" class="me-1">
                                    @csrf

                                    <div class="input-group input-group-sm me-1">
                                        <span class="input-group-text">Encaisse (F CFA)</span>
                                        <input type="number"
                                               name="montant_encaisse"
                                               class="form-control @error('montant_encaisse') is-invalid @enderror"
                                               value="{{ old('montant_encaisse', $colis->montant) }}"
                                               required>
                                    </div>
                                    @error('montant_encaisse')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror

                                    <button type="submit" class="mt-1 btn btn-sm btn-success"
                                            onclick="return confirm('Confirmer le paiement et la livraison de ce colis ?')">
                                        Livrée + payée
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST" class="me-1">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success"
                                            onclick="return confirm('Confirmer la livraison de ce colis ?')">
                                        Livrée
                                    </button>
                                </form>
                            @endif

                            {{-- Marquer échec --}}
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
