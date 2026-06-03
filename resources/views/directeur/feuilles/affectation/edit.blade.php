@extends('layouts.directeur')

@section('title', 'Affecter un convoyeur')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-truck-ramp-box fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Affecter un convoyeur</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-route me-1"></i>
                                Feuille : {{ $feuille->reference }}
                            </p>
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
                            <strong>Veuillez corriger les erreurs suivantes :</strong>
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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 48px; height: 48px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-info-circle fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations de la feuille de route</h5>
                            <small class="text-muted">Détails du trajet et de la feuille à affecter</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- Informations de la feuille --}}
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-map-marker-alt me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Bureau de départ</span>
                                </div>
                                <p class="fw-semibold mb-0">
                                    <i class="fas fa-building me-1"></i>
                                    {{ optional($feuille->bureauDepart)->nom ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-flag-checkered me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Bureau d'arrivée</span>
                                </div>
                                <p class="fw-semibold mb-0">
                                    <i class="fas fa-building me-1"></i>
                                    {{ optional($feuille->bureauArrivee)->nom ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-calendar-alt me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Date du trajet</span>
                                </div>
                                <p class="fw-semibold mb-0">
                                    <i class="far fa-calendar me-1"></i>
                                    {{ $feuille->date ? \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') : '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded" style="background: rgba(255, 208, 120, 0.05);">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-boxes me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Référence</span>
                                </div>
                                <p class="fw-semibold mb-0">
                                    <i class="fas fa-hashtag me-1"></i>
                                    {{ $feuille->reference }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Formulaire d'affectation --}}
                    <form method="POST" action="{{ route('directeur.feuilles.affectation.update', $feuille) }}" id="affectationForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-user-tie me-1" style="color: #ffd078;"></i>
                                Choisir un convoyeur <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border: none;">
                                    <i class="fas fa-truck-moving" style="color: #2c1a0a;"></i>
                                </span>
                                <select name="convoyeur_id" class="form-select @error('convoyeur_id') is-invalid @enderror" required>
                                    <option value="">-- Sélectionner un convoyeur --</option>
                                    @foreach($convoyeurs as $c)
                                        <option value="{{ $c->id }}" {{ old('convoyeur_id') == $c->id ? 'selected' : '' }}>
                                            🚚 {{ $c->user->nom }} {{ $c->user->prenom }} ({{ $c->matricule }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('convoyeur_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <div class="form-text mt-2">
                                <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                                Seuls les convoyeurs disponibles apparaissent dans la liste
                            </div>
                        </div>

                        {{-- Séparateur --}}
                        <hr class="my-4">

                        {{-- Boutons --}}
                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('directeur.feuilles.affectation.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn px-4" id="submitBtn" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-check-circle me-2"></i>Valider l'affectation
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

    .info-card {
        transition: all 0.2s ease;
        height: 100%;
    }

    .info-card:hover {
        background: rgba(255, 208, 120, 0.12) !important;
        transform: translateX(5px);
    }

    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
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
    document.getElementById('affectationForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });

    // Validation avant soumission
    document.getElementById('affectationForm')?.addEventListener('submit', function(e) {
        const select = document.querySelector('select[name="convoyeur_id"]');
        if (!select || !select.value) {
            e.preventDefault();
            alert('Veuillez sélectionner un convoyeur');
            return false;
        }
    });
</script>
@endpush
@endsection
