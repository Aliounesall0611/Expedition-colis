@extends('layouts.agent')

@section('title', 'Modifier un colis')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Modifier le colis {{ $coli->reference }}</h1>

    <form action="{{ route('agent.colis.update', $coli) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom destinataire</label>
            <input type="text" name="destinataire_nom" class="form-control"
                   value="{{ old('destinataire_nom', $coli->destinataire_nom) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Prénom destinataire</label>
            <input type="text" name="destinataire_prenom" class="form-control"
                   value="{{ old('destinataire_prenom', $coli->destinataire_prenom) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Numéro destinataire</label>
            <input type="text" name="destinataire_telephone" class="form-control"
                   value="{{ old('destinataire_telephone', $coli->destinataire_telephone) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Contenu du colis</label>
            <input type="text" name="contenu" class="form-control"
                   value="{{ old('contenu', $coli->contenu) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Poids</label>
            <input type="text" name="poids" class="form-control"
                   value="{{ old('poids', $coli->poids) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Nature du colis</label>
            <input type="text" name="natureColis" class="form-control"
                   value="{{ old('natureColis', $coli->natureColis) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Bureau destinataire</label>
            <select name="bureau_destinataire_id" id="bureau_destinataire_id"
                    class="form-select" required>
                <option value="">-- Sélectionner un bureau destinataire --</option>
                @foreach ($bureaux as $bureau)
                    <option value="{{ $bureau->id }}"
                        {{ old('bureau_destinataire_id', $coli->bureau_destinataire_id) == $bureau->id ? 'selected' : '' }}>
                        {{ $bureau->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Mode de retrait</label>
            <select name="modeRetrait" class="form-select">
                <option value="BUREAU"
                    {{ old('modeRetrait', $coli->modeRetrait) == 'BUREAU' ? 'selected' : '' }}>
                    Retrait au bureau
                </option>
                <option value="DOMICILE"
                    {{ old('modeRetrait', $coli->modeRetrait) == 'DOMICILE' ? 'selected' : '' }}>
                    Livraison à domicile
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Mode de paiement</label>
            <select name="modePaiement" class="form-select">
                <option value="A_LENVOI"
                    {{ old('modePaiement', $coli->modePaiement) == 'A_LENVOI' ? 'selected' : '' }}>
                    A l'envoi
                </option>
                <option value="RECEPTION"
                    {{ old('modePaiement', $coli->modePaiement) == 'RECEPTION' ? 'selected' : '' }}>
                    A la réception
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Montant</label>
            <input type="number" step="0.01" name="montant" class="form-control"
                   value="{{ old('montant', $coli->montant) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Statut du paiement</label>
            <select name="statuPaiement" class="form-select">
                <option value="NON_PAYE"
                    {{ old('statuPaiement', $coli->statuPaiement) == 'NON_PAYE' ? 'selected' : '' }}>
                    Non payé
                </option>
                <option value="PAYE"
                    {{ old('statuPaiement', $coli->statuPaiement) == 'PAYE' ? 'selected' : '' }}>
                    Payé
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        <a href="{{ route('agent.colis.show', $coli) }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
