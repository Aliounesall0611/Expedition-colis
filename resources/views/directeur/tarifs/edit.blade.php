@extends('layouts.directeur')

@section('title', 'Modifier une zone tarifaire')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-edit fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Modifier la zone tarifaire</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        Zone : <strong>{{ $tarif->nomZone }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages d'erreur --}}
    @if ($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <strong>Des erreurs sont survenues :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-times-circle me-1"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 48px; height: 48px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-globe fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Détails de la zone</h5>
                            <small class="text-muted">Modifie le nom ou la description sans impacter les tarifs déjà définis</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- CORRECTION : Utilisation de $tarif au lieu de $tarif_zone --}}
                    <form method="POST" action="{{ route('directeur.tarifs.update', ['tarif_zone' => $tarif->id]) }}" id="zoneForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-tag me-1" style="color: #ffd078;"></i>
                                Nom de la zone <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-map-marker-alt" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="text"
                                       name="nomZone"
                                       class="form-control @error('nomZone') is-invalid @enderror"
                                       value="{{ old('nomZone', $tarif->nomZone) }}"
                                       required>
                            </div>
                            @error('nomZone')
                                <small class="text-danger">{{ $message }}</small>
                            @else
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                    Utilise un nom explicite pour retrouver rapidement cette zone dans la liste
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-align-left me-1" style="color: #ffd078;"></i>
                                Description
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-file-alt" style="color: #2c1a0a;"></i>
                                </span>
                                <textarea name="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="3"
                                          placeholder="Ex. Zone couvrant tous les quartiers au sein de Bambey ville.">{{ old('description', $tarif->description) }}</textarea>
                            </div>
                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @else
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                    Optionnel, tu peux préciser ici les quartiers, communes ou limites exactes
                                </div>
                            @enderror
                        </div>

                        {{-- Informations supplémentaires sur la zone --}}
                        <div class="alert mb-4" style="background: rgba(255, 208, 120, 0.1); border: none; border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-chart-line fa-2x me-3" style="color: #ffd078;"></i>
                                <div class="small">
                                    <strong class="d-block mb-1">Impact de la modification</strong>
                                    La modification du nom de la zone n'affecte pas les règles tarifaires associées.
                                    Les bureaux liés à cette zone conserveront leur rattachement.
                                </div>
                            </div>
                        </div>

                        {{-- Statistiques rapides (optionnel) --}}
                        @php
                            $nbBureaux = \App\Models\Bureau::where('tarif_zone_id', $tarif->id)->count();
                            $nbRegles = $tarif->regles()->count();
                        @endphp
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="info-card p-3 rounded text-center" style="background: rgba(255, 208, 120, 0.05);">
                                    <i class="fas fa-building fa-2x mb-2" style="color: #ffd078;"></i>
                                    <p class="mb-0 small text-muted">Bureaux rattachés</p>
                                    <p class="fw-bold mb-0 fs-4" style="color: #b8860b;">{{ $nbBureaux }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card p-3 rounded text-center" style="background: rgba(255, 208, 120, 0.05);">
                                    <i class="fas fa-calculator fa-2x mb-2" style="color: #ffd078;"></i>
                                    <p class="mb-0 small text-muted">Règles tarifaires</p>
                                    <p class="fw-bold mb-0 fs-4" style="color: #b8860b;">{{ $nbRegles }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Séparateur --}}
                        <hr class="my-4">

                        {{-- Boutons --}}
                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn px-4" id="submitBtn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-save me-2"></i>Mettre à jour la zone
                                <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 12px !important;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
    }

    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    textarea.form-control {
        resize: vertical;
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .info-card {
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-3px);
        background: rgba(255, 208, 120, 0.12) !important;
    }

    #submitBtn {
        transition: all 0.3s ease;
    }

    #submitBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 208, 120, 0.4);
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .d-flex.justify-content-end {
            flex-direction: column;
            gap: 10px;
        }

        .d-flex.justify-content-end .btn {
            width: 100%;
        }
    }
</style>

@push('scripts')
<script>
    // Loader lors de la soumission
    document.getElementById('zoneForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Auto-capitalisation du nom de la zone
    const nomZoneInput = document.querySelector('input[name="nomZone"]');
    if (nomZoneInput) {
        nomZoneInput.addEventListener('blur', function() {
            if (this.value) {
                this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1);
            }
        });
    }
</script>
@endpush
@endsection
