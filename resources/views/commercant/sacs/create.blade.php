{{-- resources/views/commercant/sacs/create.blade.php --}}
@php
    use Illuminate\Support\Str;
@endphp

@extends('commercant.layouts.app')

@section('title', 'Créer un sac de colis')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-shopping-bag fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Créer un sac de colis</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-boxes me-1"></i>
                                    Regroupez vos colis dans un sac pour faciliter leur expédition
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('commercant.sacs.index') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="card">
        <div class="card-body">
            @if($colisDisponibles->count() > 0)
                <form action="{{ route('commercant.sacs.store') }}" method="POST" id="sacForm">
                    @csrf

                    <div class="row g-4">
                        {{-- Sélection du bureau destinataire --}}
                        <div class="col-md-4">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0 fw-bold">Informations du sac</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Bureau d'origine</label>
                                        <input type="text" class="form-control" value="{{ $bureauOrigine ? \App\Models\Bureau::find($bureauOrigine)->nom ?? 'N/A' : 'N/A' }}" disabled>
                                        <small class="text-muted">Le bureau de départ est automatiquement défini</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Bureau destinataire <span class="text-danger">*</span></label>
                                        <select name="bureau_destinataire_id" id="bureau_destinataire_id" class="form-select" required>
                                            <option value="">Sélectionner un bureau</option>
                                            @foreach($bureaux as $bureau)
                                                <option value="{{ $bureau->id }}" {{ $bureauDestId == $bureau->id ? 'selected' : '' }}>
                                                    {{ $bureau->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <small>Sélectionnez un bureau destinataire pour voir les colis disponibles.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Sélection des colis --}}
                        <div class="col-md-8">
                            <div class="card border">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-bold">Colis disponibles</h6>
                                    <span id="colisCount" class="badge bg-secondary">0 sélectionné(s)</span>
                                </div>
                                <div class="card-body" style="max-height: 450px; overflow-y: auto;">
                                    @if($colisDisponibles->count() > 0)
                                        @foreach($colisDisponibles as $colis)
                                            <div class="form-check border-bottom py-2">
                                                <input type="checkbox" name="colis_ids[]" value="{{ $colis->id }}"
                                                       class="form-check-input colis-checkbox" id="colis_{{ $colis->id }}">
                                                <label class="form-check-label w-100" for="colis_{{ $colis->id }}">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span class="fw-bold" style="color: #b8860b;">{{ $colis->reference }}</span>
                                                            <br>
                                                            {{-- ✅ CORRECTION : Str::limit fonctionne maintenant --}}
                                                            <small class="text-muted">
                                                                {{ Str::limit($colis->contenu, 30) }} -
                                                                Destinataire: {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}
                                                            </small>
                                                            <br>
                                                            <small class="text-muted">
                                                                <i class="fas fa-flag me-1" style="color: #ffd078;"></i>
                                                                {{ $colis->bureauDestinataire->nom ?? 'N/A' }}
                                                            </small>
                                                        </div>
                                                        <span class="badge bg-primary">{{ number_format($colis->montant, 0, ',', ' ') }} FCFA</span>
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center py-4">
                                            <i class="fas fa-box-open fa-3x mb-3" style="color: #ffd078;"></i>
                                            <p class="text-muted">
                                                @if($bureauDestId)
                                                    Aucun colis disponible pour ce bureau destinataire.
                                                @else
                                                    Sélectionnez un bureau destinataire pour voir les colis disponibles.
                                                @endif
                                            </p>
                                            <a href="{{ route('commercant.colis.create') }}" class="btn btn-sm btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                                                <i class="fas fa-plus-circle me-2"></i>
                                                Créer un colis
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;" id="submitBtn">
                                    <i class="fas fa-save me-2"></i>
                                    Créer le sac
                                </button>
                                <a href="{{ route('commercant.sacs.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>
                                    Annuler
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucun colis disponible</h5>
                    <p class="text-muted">
                        Vous n'avez pas encore de colis enregistrés (statut ENREGISTRE) pour créer un sac.
                    </p>
                    <a href="{{ route('commercant.colis.create') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                        <i class="fas fa-plus-circle me-2"></i>
                        Créer un colis
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mettre à jour le compteur de colis sélectionnés
    const checkboxes = document.querySelectorAll('.colis-checkbox');
    const countBadge = document.getElementById('colisCount');
    const submitBtn = document.getElementById('submitBtn');

    function updateCount() {
        const checked = document.querySelectorAll('.colis-checkbox:checked').length;
        countBadge.textContent = checked + ' sélectionné(s)';

        // Activer/désactiver le bouton submit
        if (submitBtn) {
            submitBtn.disabled = checked === 0;
        }
    }

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', updateCount);
    });

    updateCount();

    // Recharger les colis quand le bureau destinataire change
    const bureauDest = document.getElementById('bureau_destinataire_id');

    bureauDest.addEventListener('change', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('bureau_destinataire_id', this.value);
        window.location.href = url.toString();
    });

    // Vérifier qu'au moins un colis est sélectionné avant de soumettre
    document.getElementById('sacForm').addEventListener('submit', function(e) {
        const checked = document.querySelectorAll('.colis-checkbox:checked').length;
        if (checked === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un colis.');
        }
    });
});
</script>
@endpush
@endsection
