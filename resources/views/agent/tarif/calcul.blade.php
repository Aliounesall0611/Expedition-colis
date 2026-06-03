@extends('layouts.agent')

@section('title', 'Calculer un tarif')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-coins fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Calculer un tarif d'expédition</h1>
                            @isset($bureauOrigine)
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-building me-1"></i>
                                    Bureau d'origine : <strong>{{ $bureauOrigine->nom }}</strong>
                                </p>
                            @endisset
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages d'erreur --}}
    @if(session('error'))
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    @if(! $hasBureau)
        <div class="row">
            <div class="col-12">
                <div class="alert alert-warning border-0 shadow-sm">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Aucun bureau n'est associé à votre compte agent.
                </div>
            </div>
        </div>
    @else
        <div class="row g-4">
            {{-- Formulaire de calcul --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4">
                        <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                            <i class="fas fa-sliders-h me-2"></i>Paramètres d'expédition
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('agent.tarif.calcul') }}" method="POST" id="tarifForm">
                            @csrf

                            {{-- Bureau d'origine (lecture seule) --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                    Bureau d'origine
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; border: none;">
                                        <i class="fas fa-building" style="color: #2c1a0a;"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control bg-light"
                                           value="{{ $bureauOrigine->nom }}"
                                           disabled>
                                </div>
                            </div>

                            {{-- Bureau destinataire --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-flag-checkered me-1" style="color: #ffd078;"></i>
                                    Bureau destinataire <span class="text-danger">*</span>
                                </label>
                                <select name="bureau_destinataire_id"
                                        id="bureau_destinataire_id"
                                        class="form-select form-select-lg @error('bureau_destinataire_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Sélectionnez un bureau --</option>
                                    @foreach($bureaux as $b)
                                        <option value="{{ $b->id }}"
                                            {{ (old('bureau_destinataire_id', $inputs['bureau_destinataire_id'] ?? null) == $b->id) ? 'selected' : '' }}>
                                            {{ $b->nom }} ({{ $b->codeInterne ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('bureau_destinataire_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                {{-- Poids --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i>
                                        Poids (kg) <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="background: #ffd078; border: none;">
                                            <i class="fas fa-balance-scale" style="color: #2c1a0a;"></i>
                                        </span>
                                        <input type="number"
                                               step="0.01"
                                               min="0.01"
                                               name="poids"
                                               id="poids"
                                               class="form-control form-control-lg @error('poids') is-invalid @enderror"
                                               value="{{ old('poids', $inputs['poids'] ?? null) }}"
                                               placeholder="Ex: 2.5"
                                               required>
                                    </div>
                                    @error('poids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Nature du colis --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-box me-1" style="color: #ffd078;"></i>
                                        Nature du colis <span class="text-danger">*</span>
                                    </label>
                                    <select name="natureColis"
                                            id="natureColis"
                                            class="form-select form-select-lg @error('natureColis') is-invalid @enderror"
                                            required>
                                        <option value="">-- Sélectionnez --</option>
                                        <option value="COLIS"
                                            {{ old('natureColis', $inputs['natureColis'] ?? '') === 'COLIS' ? 'selected' : '' }}>
                                            📦 Colis
                                        </option>
                                        <option value="COURIER"
                                            {{ old('natureColis', $inputs['natureColis'] ?? '') === 'COURIER' ? 'selected' : '' }}>
                                            ✉️ Courrier
                                        </option>
                                    </select>
                                    @error('natureColis')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-3">
                                <button type="submit" class="btn btn-lg" id="calculBtn" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 100%); color: white;">
                                    <i class="fas fa-calculator me-2"></i>
                                    Calculer le tarif
                                    <div class="spinner-border spinner-border-sm ms-2 d-none" role="status" id="spinner">
                                        <span class="visually-hidden">Chargement...</span>
                                    </div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Section résultat et informations --}}
            <div class="col-lg-5">
                {{-- Résultat du calcul --}}
                @if(! is_null($montant))
                    <div class="card border-0 shadow-sm mb-4" style="border-top: 4px solid #ffd078;">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <div class="rounded-circle d-inline-flex p-3 mb-2" style="background: rgba(255, 208, 120, 0.15);">
                                    <i class="fas fa-money-bill-wave fa-2x" style="color: #ffd078;"></i>
                                </div>
                            </div>
                            <span class="badge mb-2" style="background: #ffd078; color: #2c1a0a;">
                                <i class="fas fa-check-circle me-1"></i>Résultat de la simulation
                            </span>
                            <h5 class="text-muted mb-2">Montant à payer</h5>
                            <h2 class="mb-3 fw-bold" style="color: #b8860b;">
                                {{ number_format($montant, 0, ',', ' ') }}
                                <small class="fs-6 text-muted">F CFA</small>
                            </h2>
                            <hr>
                            <div class="text-start small text-muted">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i> De :</span>
                                    <span class="fw-semibold">{{ $bureauOrigine->nom }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-flag-checkered me-1" style="color: #ffd078;"></i> Vers :</span>
                                    <span class="fw-semibold">
                                        {{ optional($bureaux->firstWhere('id', $inputs['bureau_destinataire_id'] ?? null))->nom ?? '—' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i> Poids :</span>
                                    <span class="fw-semibold">{{ $inputs['poids'] ?? '-' }} kg</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-box me-1" style="color: #ffd078;"></i> Nature :</span>
                                    <span class="fw-semibold">
                                        @if(($inputs['natureColis'] ?? '') === 'COLIS')
                                            📦 Colis
                                        @elseif(($inputs['natureColis'] ?? '') === 'COURIER')
                                            ✉️ Courrier
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Barème indicatif --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4">
                        <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                            <i class="fas fa-chart-line me-2"></i>Barème indicatif
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span><i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i> 0 - 5 kg</span>
                                <span class="fw-semibold">1 000 - 5 000 F CFA</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span><i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i> 5 - 10 kg</span>
                                <span class="fw-semibold">5 000 - 8 000 F CFA</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span><i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i> 10 - 20 kg</span>
                                <span class="fw-semibold">8 000 - 12 000 F CFA</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i> + 20 kg</span>
                                <span class="fw-semibold">Sur devis</span>
                            </div>
                        </div>
                        <hr>
                        <div class="small text-muted">
                            <i class="fas fa-info-circle me-1" style="color: #ffd078;"></i>
                            Les tarifs varient selon la zone géographique et la nature du colis.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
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

    .form-control:focus, .form-select:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(44, 26, 10, 0.3);
    }

    .btn:active {
        transform: translateY(0);
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 208, 120, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(255, 208, 120, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(255, 208, 120, 0);
        }
    }

    .btn {
        animation: pulse 2s infinite;
    }

    .btn:hover {
        animation: none;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .display-4 {
            font-size: 2rem;
        }
    }
</style>

@push('scripts')
<script>
    document.getElementById('tarifForm').addEventListener('submit', function() {
        const btn = document.getElementById('calculBtn');
        const spinner = document.getElementById('spinner');
        btn.disabled = true;
        spinner.classList.remove('d-none');
    });
</script>
@endpush
@endsection
