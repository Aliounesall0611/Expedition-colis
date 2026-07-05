@extends('layouts.livreur')

@section('title', "Détail livraison #{$livraison->id}")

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
                                    <i class="fas fa-truck fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Détail de la livraison</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-hashtag me-1"></i>
                                        Livraison #{{ $livraison->id }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ url()->previous() }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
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

    {{-- Définition des libellés --}}
    @php
        $etatLibelles = [
            'EN_ATTENTE_AFFECTATION' => 'En attente d\'affectation',
            'ASSIGNEE' => 'Assignée',
            'EN_COURS' => 'En cours de livraison',
            'LIVRE' => 'Livrée avec succès',
            'ECHEC' => 'Échec de livraison',
        ];

        $etatCouleurs = [
            'EN_ATTENTE_AFFECTATION' => 'secondary',
            'ASSIGNEE' => 'primary',
            'EN_COURS' => 'info',
            'LIVRE' => 'success',
            'ECHEC' => 'danger',
        ];

        $etatIcones = [
            'EN_ATTENTE_AFFECTATION' => 'fa-clock',
            'ASSIGNEE' => 'fa-check-circle',
            'EN_COURS' => 'fa-truck',
            'LIVRE' => 'fa-check-circle',
            'ECHEC' => 'fa-times-circle',
        ];

        $statutColisLibelles = [
            'LIVRE_DOMICILE' => 'Livré à domicile',
            'ECHEC_LIVRAISON_DOM' => 'Échec de livraison',
            'EN_LIVRAISON_DOM' => 'En cours de livraison',
        ];

        $modePaiementLibelles = [
            'PREPAYE' => 'Prépayé',
            'RECEPTION' => 'Paiement à la réception',
        ];

        $statutPaiementLibelles = [
            'PAYE' => 'Payé',
            'NON_PAYE' => 'Non payé',
        ];
    @endphp

    <div class="row g-4">
        {{-- Colonne gauche : Informations livraison --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-info-circle fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations livraison</h5>
                            <small class="text-muted">Détails de la livraison à effectuer</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-hashtag me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">ID livraison</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">#{{ $livraison->id }}</p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-calendar-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Date prévue</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ \Carbon\Carbon::parse($livraison->date)->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-map-marker-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Adresse</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">{{ $livraison->adresse }}</p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-location-dot me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Repère</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">{{ $livraison->repere ?: '-' }}</p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-phone-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Téléphone client</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            <a href="tel:{{ $livraison->telephoneClient }}" class="text-decoration-none">
                                {{ $livraison->telephoneClient }}
                            </a>
                        </p>
                    </div>

                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-tag me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">État</span>
                        </div>
                        <div class="ps-3">
                            <span class="badge bg-{{ $etatCouleurs[$livraison->etat] ?? 'secondary' }} px-3 py-2">
                                <i class="fas {{ $etatIcones[$livraison->etat] ?? 'fa-circle' }} me-1"></i>
                                {{ $etatLibelles[$livraison->etat] ?? $livraison->etat }}
                            </span>
                        </div>
                    </div>

                    @if($livraison->etat === 'ECHEC')
                        <div class="info-item">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-comment me-2" style="color: #dc3545; width: 20px;"></i>
                                <span class="text-muted small">Motif de l'échec</span>
                            </div>
                            <div class="alert alert-danger mt-1 mb-0" style="background: rgba(220, 53, 69, 0.1); border: none;">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                {{ $livraison->motifEchec }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Colonne droite : Informations colis --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-box fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations colis</h5>
                            <small class="text-muted">Détails du colis associé</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($livraison->colis)
                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-qrcode me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Référence</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                    {{ $livraison->colis->reference }}
                                </span>
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-tag me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Contenu</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">{{ $livraison->colis->contenu }}</p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-money-bill-wave me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Montant</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3" style="color: #b8860b;">
                                {{ number_format($livraison->colis->montant, 0, ',', ' ') }} F CFA
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-credit-card me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Mode de paiement</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                @php
                                    $modePaiement = $livraison->colis->modePaiement;
                                    $badgePaiementClass = $modePaiement === 'PREPAYE' ? 'bg-primary' : 'bg-warning';
                                @endphp
                                <span class="badge {{ $badgePaiementClass }}">
                                    {{ $modePaiementLibelles[$modePaiement] ?? $modePaiement }}
                                </span>
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-check-circle me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Statut paiement</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                @php
                                    $statuPaiement = $livraison->colis->statuPaiement;
                                    $badgeStatutClass = $statuPaiement === 'PAYE' ? 'bg-success' : 'bg-danger';
                                @endphp
                                <span class="badge {{ $badgeStatutClass }}">
                                    {{ $statutPaiementLibelles[$statuPaiement] ?? $statuPaiement }}
                                </span>
                            </p>
                        </div>

                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-truck me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Statut colis</span>
                            </div>
                            <div class="ps-3">
                                @php
                                    $statutColis = $livraison->colis->statuCourant;
                                    $badgeColisClass = match($statutColis) {
                                        'LIVRE_DOMICILE' => 'bg-success',
                                        'ECHEC_LIVRAISON_DOM' => 'bg-danger',
                                        'EN_LIVRAISON_DOM' => 'bg-info',
                                        default => 'bg-secondary'
                                    };
                                    $statutLibelle = $statutColisLibelles[$statutColis] ?? $statutColis;
                                @endphp
                                <span class="badge {{ $badgeColisClass }}">
                                    {{ $statutLibelle }}
                                </span>
                            </div>
                        </div>

                        @php
                            $client = $livraison->colis;
                        @endphp
                        <div class="info-item mb-3">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-user me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">Destinataire</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $client->destinataire_prenom ?? '' }} {{ $client->destinataire_nom ?? '' }}
                            </p>
                        </div>

                        <div class="info-item">
                            <div class="d-flex align-items-center mb-1">
                                <i class="fas fa-id-card me-2" style="color: #ffd078; width: 20px;"></i>
                                <span class="text-muted small">N° pièce d'identité</span>
                            </div>
                            <p class="fw-semibold mb-0 ps-3">
                                {{ $client->destinataire_num_piece ?? '-' }}
                            </p>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-box-open fa-3x mb-2" style="color: #ffd078;"></i>
                            <p class="text-muted mb-0">Aucun colis lié à cette livraison.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    @if(in_array($livraison->etat, ['ASSIGNEE', 'EN_COURS']))
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-cogs fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Actions</h5>
                            <small class="text-muted">Gestion de la livraison</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-3">
                        @if($livraison->colis && $livraison->colis->modePaiement === 'RECEPTION' && $livraison->colis->statuPaiement === 'NON_PAYE')
                            <button type="button"
                                    class="btn px-4"
                                    style="background: #28a745; color: white;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#livrerModal">
                                <i class="fas fa-money-bill-wave me-2"></i>Livrer et encaisser
                            </button>
                        @else
                            <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn px-4" style="background: #28a745; color: white;"
                                        onclick="return confirm('Confirmer la livraison de ce colis ?')">
                                    <i class="fas fa-check-circle me-2"></i>Marquer comme livrée
                                </button>
                            </form>
                        @endif

                        <button type="button"
                                class="btn btn-danger px-4"
                                data-bs-toggle="modal"
                                data-bs-target="#echecModal">
                            <i class="fas fa-times-circle me-2"></i>Marquer en échec
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Modal pour encaissement + livraison --}}
    @if($livraison->etat !== 'LIVRE' && $livraison->etat !== 'ECHEC')
        @if($livraison->colis && $livraison->colis->modePaiement === 'RECEPTION' && $livraison->colis->statuPaiement === 'NON_PAYE')
        <div class="modal fade" id="livrerModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <form action="{{ route('livreur.livraisons.livree', $livraison) }}" method="POST">
                        @csrf
                        <div class="modal-header" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                            <h5 class="modal-title text-white">
                                <i class="fas fa-money-bill-wave me-2"></i>Encaissement et livraison
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Référence colis</label>
                                <input type="text" class="form-control" value="{{ $livraison->colis->reference }}" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Montant à encaisser (F CFA)</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #ffd078; color: #2c1a0a;">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </span>
                                    <input type="number"
                                           name="montant_encaisse"
                                           class="form-control"
                                           min="{{ $livraison->colis->montant }}"
                                           value="{{ $livraison->colis->montant }}"
                                           required>
                                </div>
                                <small class="text-muted">Le montant minimum est de {{ number_format($livraison->colis->montant, 0, ',', ' ') }} FCFA</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn" style="background: #28a745; color: white;">
                                <i class="fas fa-check-circle me-1"></i>Confirmer livraison
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        {{-- Modal pour motif d'échec --}}
        <div class="modal fade" id="echecModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <form action="{{ route('livreur.livraisons.echec', $livraison) }}" method="POST">
                        @csrf
                        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                            <h5 class="modal-title text-white">
                                <i class="fas fa-exclamation-triangle me-2"></i>Motif de l'échec
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-comment me-1" style="color: #dc3545;"></i>
                                    Description du motif *
                                </label>
                                <textarea name="motifEchec"
                                          class="form-control"
                                          rows="4"
                                          required
                                          placeholder="Ex: Adresse introuvable, Client absent, Refus du client..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn" style="background: #dc3545; color: white;">
                                <i class="fas fa-paper-plane me-1"></i>Confirmer l'échec
                            </button>
                        </div>
                    </form>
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

    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }

    .badge {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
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
    // Gestion des modals si Bootstrap ne fonctionne pas
    document.addEventListener('DOMContentLoaded', function() {
        // Modal livraison
        const livrerBtn = document.querySelector('[data-bs-target="#livrerModal"]');
        if (livrerBtn && typeof bootstrap === 'undefined') {
            livrerBtn.addEventListener('click', function() {
                document.getElementById('livrerModal').style.display = 'block';
                document.body.classList.add('modal-open');
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            });
        }

        // Modal échec
        const echecBtn = document.querySelector('[data-bs-target="#echecModal"]');
        if (echecBtn && typeof bootstrap === 'undefined') {
            echecBtn.addEventListener('click', function() {
                document.getElementById('echecModal').style.display = 'block';
                document.body.classList.add('modal-open');
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            });
        }

        // Fermeture modals
        document.querySelectorAll('.btn-close, .btn-outline-secondary').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.modal').forEach(modal => {
                    modal.style.display = 'none';
                });
                document.body.classList.remove('modal-open');
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();
            });
        });
    });
</script>
@endpush
@endsection
