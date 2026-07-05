@extends('layouts.livreur')

@section('title', "Tournée du jour")

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-route fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Tournée du jour</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ \Carbon\Carbon::parse($date)->locale('fr')->translatedFormat('l d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Messages flash --}}
    @if(session('success'))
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

    {{-- Cartes statistiques du jour --}}
    @if(!$livraisons->isEmpty())
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-boxes fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total livraisons</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $livraisons->count() }}</h3>
                    <small class="text-muted">Colis à livrer aujourd'hui</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">À livrer</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">
                        {{ $livraisons->whereIn('etat', ['ASSIGNEE', 'EN_COURS'])->count() }}
                    </h3>
                    <small class="text-muted">En attente de livraison</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">À encaisser</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">
                        {{ $livraisons->filter(function($l) {
                            return $l->colis && $l->colis->modePaiement === 'RECEPTION' && $l->colis->statuPaiement === 'NON_PAYE';
                        })->count() }}
                    </h3>
                    <small class="text-muted">Paiement à la livraison</small>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($livraisons->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-day fa-4x mb-3" style="color: #ffd078;"></i>
                        <h5 class="text-muted">Aucune livraison prévue</h5>
                        <p class="text-muted mb-0">Aucune livraison n'est prévue pour aujourd'hui.</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                            <span class="fw-semibold">Liste des livraisons</span>
                            <span class="badge ms-2" style="background: #ffd078; color: #2c1a0a;">
                                {{ $livraisons->count() }} livraison(s)
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase">#</th>
                                        <th class="small text-uppercase">Référence</th>
                                        <th class="small text-uppercase">Client</th>
                                        <th class="small text-uppercase">Téléphone</th>
                                        <th class="small text-uppercase">Adresse</th>
                                        <th class="small text-uppercase">État</th>
                                        <th class="small text-uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($livraisons as $livraison)
                                        @php
                                            $colis = $livraison->colis;
                                            $etat = $livraison->etat;
                                            $badgeClass = match($etat) {
                                                'ASSIGNEE' => 'bg-warning',
                                                'EN_COURS' => 'bg-info',
                                                'LIVRE' => 'bg-success',
                                                'ECHEC' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold text-muted small">#{{ $livraison->id }}</td>
                                            <td class="fw-semibold">
                                                <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                                {{ $colis->reference ?? '-' }}
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span>{{ $colis->destinataire_prenom ?? '' }} {{ $colis->destinataire_nom ?? '' }}</span>
                                                    <small class="text-muted">
                                                        <i class="fas fa-id-card me-1" style="color: #ffd078;"></i>
                                                        {{ $colis->destinataire_num_piece ?? 'N/A' }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="fas fa-phone-alt me-1" style="color: #ffd078;"></i>
                                                {{ $livraison->telephoneClient ?? $colis->destinataire_telephone ?? '-' }}
                                            </td>
                                            <td>
                                                <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $livraison->adresse }}">
                                                    {{ Str::limit($livraison->adresse, 30) }}
                                                </span>
                                                @if($livraison->repere)
                                                    <small class="text-muted d-block">(Repère: {{ $livraison->repere }})</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }}">
                                                    <i class="fas {{ $etat === 'ASSIGNEE' ? 'fa-clock' : ($etat === 'EN_COURS' ? 'fa-truck' : ($etat === 'LIVRE' ? 'fa-check-circle' : 'fa-times-circle')) }} me-1"></i>
                                                    {{ $etat }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                {{-- Détails --}}
                                                <a href="{{ route('livreur.livraisons.show', $livraison) }}"
                                                   class="btn btn-sm btn-outline-secondary mb-1"
                                                   title="Voir les détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                {{-- Formulaire livraison --}}
                                                @if($etat !== 'LIVRE' && $etat !== 'ECHEC')
                                                    @if($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE')
                                                        <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST" class="d-inline-block mb-1">
                                                            @csrf
                                                            <div class="input-group input-group-sm mb-1">
                                                                <span class="input-group-text" style="background: #ffd078; color: #2c1a0a;">
                                                                    <i class="fas fa-money-bill-wave"></i>
                                                                </span>
                                                                <input type="number"
                                                                       name="montant_encaisse"
                                                                       class="form-control"
                                                                       style="width: 100px;"
                                                                       value="{{ old('montant_encaisse', $colis->montant) }}"
                                                                       required>
                                                            </div>
                                                            <button type="submit" class="btn btn-sm btn-success w-100"
                                                                    onclick="return confirm('Confirmer le paiement et la livraison de ce colis ?')">
                                                                <i class="fas fa-check-circle me-1"></i>Livrer + encaisser
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST" class="d-inline-block mb-1">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success"
                                                                    onclick="return confirm('Confirmer la livraison de ce colis ?')">
                                                                <i class="fas fa-check-circle me-1"></i>Livrer
                                                            </button>
                                                        </form>
                                                    @endif

                                                    {{-- Marquer échec - Bouton avec data attributes --}}
                                                    <button type="button"
                                                            class="btn btn-sm btn-danger open-echec-modal"
                                                            data-livraison-id="{{ $livraison->id }}"
                                                            data-livraison-ref="{{ $colis->reference ?? 'N/A' }}">
                                                        <i class="fas fa-times-circle me-1"></i>Échec
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Modal unique pour l'échec --}}
<div class="modal fade" id="echecModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form id="echecForm" action="" method="POST">
                @csrf
                <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-exclamation-triangle me-2"></i>Motif de l'échec
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Livraison : <strong id="livraisonRef">-</strong>
                        </div>
                        <label class="form-label fw-semibold">
                            <i class="fas fa-comment me-1" style="color: #dc3545;"></i>
                            Description du motif *
                        </label>
                        <textarea name="motifEchec"
                                  id="motifEchec"
                                  class="form-control"
                                  rows="4"
                                  required
                                  placeholder="Ex: Adresse introuvable, Client absent, Refus du client..."></textarea>
                        <div class="invalid-feedback">
                            Veuillez saisir un motif d'échec.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Annuler
                    </button>
                    <button type="submit" class="btn" style="background: #dc3545; color: white;" id="confirmEchecBtn">
                        <i class="fas fa-paper-plane me-1"></i>Confirmer l'échec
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

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }

    /* Éliminer le clignotement */
    .modal.fade {
        transition: opacity 0.15s ease-out;
    }

    .modal.fade .modal-dialog {
        transition: transform 0.15s ease-out;
    }

    .modal.fade.show {
        opacity: 1;
    }

    .modal.fade.show .modal-dialog {
        transform: translateY(0);
    }

    .modal.fade:not(.show) {
        opacity: 0;
    }

    .modal.fade:not(.show) .modal-dialog {
        transform: translateY(-50px);
    }

    /* Éviter le scrollbar flash */
    .modal-open {
        overflow: hidden !important;
        padding-right: 0 !important;
    }

    body.modal-open {
        overflow: hidden !important;
        position: fixed;
        width: 100%;
    }

    /* Désactiver les animations pour éviter le clignotement */
    .modal.fade .modal-dialog {
        transition: none !important;
    }

    .modal.fade {
        transition: none !important;
    }

    .modal-backdrop.fade {
        transition: none !important;
    }

    /* Amélioration du backdrop */
    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal.show .modal-dialog {
        transform: none !important;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .table {
            font-size: 12px;
        }

        .btn-sm {
            margin-bottom: 4px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Référence unique au modal
    const modalElement = document.getElementById('echecModal');
    const form = document.getElementById('echecForm');
    const motifInput = document.getElementById('motifEchec');
    const livraisonRef = document.getElementById('livraisonRef');

    // Gestionnaire pour ouvrir le modal
    document.querySelectorAll('.open-echec-modal').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const livraisonId = this.dataset.livraisonId;
            const ref = this.dataset.livraisonRef;

            // Mettre à jour l'URL du formulaire
            form.action = `/livreur/livraisons/${livraisonId}/echec`;

            // Mettre à jour la référence affichée
            livraisonRef.textContent = ref;

            // Réinitialiser le formulaire
            form.reset();
            motifInput.classList.remove('is-invalid');

            // Ouvrir le modal proprement
            const modal = new bootstrap.Modal(modalElement, {
                backdrop: 'static',
                keyboard: false
            });
            modal.show();
        });
    });

    // Validation du formulaire
    form.addEventListener('submit', function(e) {
        if (!motifInput.value.trim()) {
            e.preventDefault();
            motifInput.classList.add('is-invalid');
            motifInput.focus();
            return false;
        }

        // Désactiver le bouton pendant l'envoi
        const submitBtn = document.getElementById('confirmEchecBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Traitement...';
    });

    // Supprimer l'erreur lors de la saisie
    motifInput.addEventListener('input', function() {
        if (this.value.trim()) {
            this.classList.remove('is-invalid');
        }
    });

    // Fermeture propre du modal
    modalElement.addEventListener('hidden.bs.modal', function() {
        // Réinitialiser le formulaire
        form.reset();
        motifInput.classList.remove('is-invalid');

        // Réactiver le bouton
        const submitBtn = document.getElementById('confirmEchecBtn');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Confirmer l\'échec';
    });

    // Nettoyer les modals lors du changement de page
    window.addEventListener('beforeunload', function() {
        const instance = bootstrap.Modal.getInstance(modalElement);
        if (instance) {
            instance.hide();
        }
    });
});
</script>
@endsection
