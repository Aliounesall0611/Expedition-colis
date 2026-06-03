@extends('layouts.directeur')

@section('title', 'Détails de l\'incident')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="text-white">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Détails de l'incident</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-hashtag me-1"></i>
                                        Incident #{{ $incident->id }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.incidents.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Colonne gauche : Informations principales --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-info-circle fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations générales</h5>
                            <small class="text-muted">Détails du signalement</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">

                    {{-- Statut --}}
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-tag me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Statut</span>
                        </div>
                        <div class="ps-3">
                            @if($incident->statut === 'EN_ATTENTE')
                                <span class="badge bg-warning px-3 py-2">
                                    <i class="fas fa-clock me-1"></i> En attente
                                </span>
                            @elseif($incident->statut === 'EN_TRAITEMENT')
                                <span class="badge bg-info px-3 py-2">
                                    <i class="fas fa-spinner fa-spin me-1"></i> En traitement
                                </span>
                            @else
                                <span class="badge bg-success px-3 py-2">
                                    <i class="fas fa-check-circle me-1"></i> Résolu
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Date de signalement --}}
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-calendar-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Date du signalement</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ $incident->date_signalement ? $incident->date_signalement->format('d/m/Y H:i') : '-' }}
                        </p>
                    </div>

                    {{-- Date de traitement --}}
                    @if($incident->date_traitement)
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-user-check me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Date de traitement</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ $incident->date_traitement ? \Carbon\Carbon::parse($incident->date_traitement)->format('d/m/Y H:i') : '-' }}
                        </p>
                    </div>
                    @endif

                    {{-- Date de résolution --}}
                    @if($incident->date_resolution)
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-check-circle me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Date de résolution</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ $incident->date_resolution ? \Carbon\Carbon::parse($incident->date_resolution)->format('d/m/Y H:i') : '-' }}
                        </p>
                    </div>
                    @endif

                    {{-- Traité par --}}
                    @if($incident->traite_par)
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-user-tie me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Traité par</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ $incident->traitePar ? $incident->traitePar->nom . ' ' . $incident->traitePar->prenom : '-' }}
                        </p>
                    </div>
                    @endif

                    {{-- Résolu par --}}
                    @if($incident->resolu_par)
                    <div class="info-item">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-user-graduate me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Résolu par</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ $incident->resoluPar ? $incident->resoluPar->nom . ' ' . $incident->resoluPar->prenom : '-' }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Colonne droite : Informations feuille de route et convoyeur --}}
        <div class="col-lg-7">
            {{-- Feuille de route concernée --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-road fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Feuille de route concernée</h5>
                            <small class="text-muted">Informations sur le trajet</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-hashtag me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Référence</span>
                                </div>
                                <p class="fw-semibold mb-0 ps-3">
                                    {{ $incident->feuilleRoute->reference ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-calendar me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Date du trajet</span>
                                </div>
                                <p class="fw-semibold mb-0 ps-3">
                                    {{ $incident->feuilleRoute ? \Carbon\Carbon::parse($incident->feuilleRoute->date)->format('d/m/Y') : '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-map-marker-alt me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Bureau départ</span>
                                </div>
                                <p class="fw-semibold mb-0 ps-3">
                                    {{ $incident->feuilleRoute->bureauDepart->nom ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-flag-checkered me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Bureau arrivée</span>
                                </div>
                                <p class="fw-semibold mb-0 ps-3">
                                    {{ $incident->feuilleRoute->bureauArrivee->nom ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Convoyeur --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-user-tie fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Convoyeur</h5>
                            <small class="text-muted">Informations sur le convoyeur ayant signalé</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-user me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Nom complet</span>
                                </div>
                                <p class="fw-semibold mb-0 ps-3">
                                    {{ $incident->convoyeur->user->nom ?? '-' }} {{ $incident->convoyeur->user->prenom ?? '' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-envelope me-2" style="color: #ffd078;"></i>
                                    <span class="text-muted small">Email</span>
                                </div>
                                <p class="fw-semibold mb-0 ps-3">
                                    <a href="mailto:{{ $incident->convoyeur->user->email ?? '' }}" class="text-decoration-none">
                                        {{ $incident->convoyeur->user->email ?? '-' }}
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Motif de l'incident --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-comment-alt fa-2x" style="color: #dc3545;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Motif de l'incident</h5>
                            <small class="text-muted">Description détaillée</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="alert" style="background: rgba(220, 53, 69, 0.05); border-left: 4px solid #dc3545;">
                        <p class="mb-0">{{ $incident->motif }}</p>
                    </div>
                </div>
            </div>

            {{-- Solution (si résolu) --}}
            @if($incident->solution)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Solution apportée</h5>
                            <small class="text-muted">Actions correctives</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="alert" style="background: rgba(40, 167, 69, 0.05); border-left: 4px solid #28a745;">
                        <p class="mb-0">{{ $incident->solution }}</p>
                    </div>
                </div>
            </div>
            @endif

            {{-- Actions --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-cogs fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Actions</h5>
                            <small class="text-muted">Gestion de l'incident</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-3">
                        @if($incident->statut === 'EN_ATTENTE')
                            <button type="button" class="btn px-4" style="background: #17a2b8; color: white;" data-bs-toggle="modal" data-bs-target="#traiterModal">
                                <i class="fas fa-play me-2"></i>Prendre en charge
                            </button>
                        @endif

                        @if($incident->statut === 'EN_TRAITEMENT')
                            <button type="button" class="btn px-4" style="background: #28a745; color: white;" data-bs-toggle="modal" data-bs-target="#resoudreModal">
                                <i class="fas fa-check-circle me-2"></i>Marquer comme résolu
                            </button>
                        @endif

                        <a href="{{ route('directeur.incidents.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-times me-2"></i>Fermer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal : Prendre en charge --}}
<div class="modal fade" id="traiterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="{{ route('directeur.incidents.traiter', $incident) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-play me-2"></i>Prendre en charge l'incident
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Note de traitement (optionnel)</label>
                        <textarea name="note_traitement" class="form-control" rows="3" placeholder="Ajoutez une note..."></textarea>
                    </div>
                    <div class="alert alert-light border" style="background: rgba(23, 162, 184, 0.05);">
                        <i class="fas fa-info-circle me-1"></i>
                        <small>L'incident sera marqué comme "En traitement" et vous serez responsable de sa résolution.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn" style="background: #17a2b8; color: white;">Confirmer</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal : Résoudre --}}
<div class="modal fade" id="resoudreModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form action="{{ route('directeur.incidents.resoudre', $incident) }}" method="POST" id="resoudreForm">
                @csrf
                @method('PUT')
                <div class="modal-header" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-check-circle me-2"></i>Résoudre l'incident
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Solution apportée <span class="text-danger">*</span></label>
                        <textarea name="solution" class="form-control" rows="4" required placeholder="Décrivez la solution apportée..."></textarea>
                    </div>
                    <div class="alert alert-light border" style="background: rgba(40, 167, 69, 0.05);">
                        <i class="fas fa-info-circle me-1"></i>
                        <small>L'incident sera marqué comme "Résolu" et la solution sera enregistrée.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn" style="background: #28a745; color: white;" id="btnResoudre">
                        <i class="fas fa-check-circle me-1"></i>Confirmer la résolution
                    </button>
                </div>
            </form>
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

    .info-item {
        transition: all 0.2s ease;
        padding: 8px;
        border-radius: 8px;
    }

    .info-item:hover {
        background: rgba(255, 208, 120, 0.05);
    }

    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .d-flex.flex-wrap.gap-3 {
            flex-direction: column;
        }

        .d-flex.flex-wrap.gap-3 .btn {
            width: 100%;
        }
    }
</style>

@push('scripts')
<script>
    // Script optionnel pour la gestion des modals
    document.addEventListener('DOMContentLoaded', function() {
        // Animation au survol des info-items
        const infoItems = document.querySelectorAll('.info-item');
        infoItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
    });
     // Ajouter ce script pour gérer la soumission du formulaire
    document.getElementById('resoudreForm')?.addEventListener('submit', function(e) {
        const btn = document.getElementById('btnResoudre');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Traitement...';
    });
</script>
@endpush
@endsection
