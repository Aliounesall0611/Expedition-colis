{{-- resources/views/directeur/sacs/create.blade.php --}}
@extends('layouts.directeur')

@section('title', 'Créer un sac')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                                <i class="fas fa-sack fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Créer un nouveau sac</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-boxes me-1"></i>
                                    Regroupez les colis dans un sac pour le transport
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('directeur.sacs.index') }}" class="btn btn-light fw-bold" style="border-radius: 50px; padding: 0.5rem 1.5rem;">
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
            <form action="{{ route('directeur.sacs.store') }}" method="POST" id="sacForm">
                @csrf

                <div class="row g-4">
                    {{-- Sélection des bureaux --}}
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-header bg-light">
                                <h6 class="mb-0 fw-bold">Informations du sac</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Bureau de départ</label>
                                    <select name="bureau_depart_id" id="bureau_depart_id" class="form-select" required>
                                        <option value="">Sélectionner un bureau</option>
                                        @foreach($bureaux as $bureau)
                                            <option value="{{ $bureau->id }}" {{ $bureauDepartId == $bureau->id ? 'selected' : '' }}>
                                                {{ $bureau->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Bureau d'arrivée</label>
                                    <select name="bureau_arrivee_id" id="bureau_arrivee_id" class="form-select" required>
                                        <option value="">Sélectionner un bureau</option>
                                        @foreach($bureaux as $bureau)
                                            <option value="{{ $bureau->id }}" {{ $bureauArriveeId == $bureau->id ? 'selected' : '' }}>
                                                {{ $bureau->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Type d'expédition</label>
                                    <select name="type_expedition" class="form-select">
                                        <option value="NORMAL">Normal</option>
                                        <option value="RETOUR">Retour</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sélection des colis --}}
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold">Colis disponibles</h6>
                                <span id="colisCount" class="badge bg-secondary">0 sélectionné(s)</span>
                            </div>
                            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                <div id="colisList">
                                    @if($colisDisponibles->count() > 0)
                                        @foreach($colisDisponibles as $colis)
                                            <div class="form-check border-bottom py-2">
                                                <input type="checkbox" name="colis_ids[]" value="{{ $colis->id }}"
                                                       class="form-check-input colis-checkbox" id="colis_{{ $colis->id }}">
                                                <label class="form-check-label w-100" for="colis_{{ $colis->id }}">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span class="fw-bold">{{ $colis->reference }}</span>
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ $colis->contenu }} -
                                                                Destinataire: {{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}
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
                                            <p class="text-muted">Aucun colis disponible pour ce bureau de départ.</p>
                                        </div>
                                    @endif
                                </div>

                                {{-- Colis de retour --}}
                                @if($colisRetour->count() > 0)
                                    <div class="mt-3">
                                        <h6 class="text-warning">🔄 Colis en retour</h6>
                                        @foreach($colisRetour as $colis)
                                            <div class="form-check border-bottom py-2">
                                                <input type="checkbox" name="colis_ids[]" value="{{ $colis->id }}"
                                                       class="form-check-input colis-checkbox" id="colis_{{ $colis->id }}">
                                                <label class="form-check-label w-100" for="colis_{{ $colis->id }}">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span class="fw-bold">{{ $colis->reference }}</span>
                                                            <br>
                                                            <small class="text-muted">
                                                                <span class="text-warning">RETOUR</span> -
                                                                {{ $colis->contenu }}
                                                            </small>
                                                        </div>
                                                        <span class="badge bg-warning">{{ number_format($colis->montant, 0, ',', ' ') }} FCFA</span>
                                                    </div>
                                                </label>
                                            </div>
                                        @endforeach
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
                            <button type="submit" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                                <i class="fas fa-save me-2"></i>
                                Créer le sac
                            </button>
                            <a href="{{ route('directeur.sacs.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>
                                Annuler
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mettre à jour le compteur de colis sélectionnés
    const checkboxes = document.querySelectorAll('.colis-checkbox');
    const countBadge = document.getElementById('colisCount');

    function updateCount() {
        const checked = document.querySelectorAll('.colis-checkbox:checked').length;
        countBadge.textContent = checked + ' sélectionné(s)';
    }

    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('change', updateCount);
    });

    updateCount();

    // Recharger les colis quand le bureau de départ change
    const bureauDepart = document.getElementById('bureau_depart_id');
    const bureauArrivee = document.getElementById('bureau_arrivee_id');

    function loadColis() {
        const departId = bureauDepart.value;
        const arriveeId = bureauArrivee.value;

        if (departId && arriveeId) {
            window.location.href = '{{ route("directeur.sacs.create") }}?bureau_depart_id=' + departId + '&bureau_arrivee_id=' + arriveeId;
        }
    }

    bureauDepart.addEventListener('change', loadColis);
    bureauArrivee.addEventListener('change', loadColis);
});
</script>
@endpush
@endsection
