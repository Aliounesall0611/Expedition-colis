@php
    use Illuminate\Support\Str;
@endphp
@extends('layouts.convoyeur')

@section('title', 'Détail feuille de route')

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
                                    <i class="fas fa-road fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Feuille de route</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-hashtag me-1"></i>
                                        Référence : <strong>{{ $feuille->reference }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            {{-- BOUTON TÉLÉCHARGER PDF --}}
                            <a href="{{ route('convoyeur.feuilles.download', $feuille) }}"
                               class="btn btn-success">
                                <i class="fas fa-file-pdf me-2"></i>Télécharger PDF
                            </a>
                            <a href="{{ route('convoyeur.feuilles.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Colonne gauche : infos principales --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-info-circle fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" style="color: #b8860b;">Informations générales</h5>
                            <small class="text-muted">Référence, date, état et bureaux</small>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">

                    {{-- Référence + état --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <div class="text-muted small text-uppercase">Référence</div>
                            <div class="fs-4 fw-bold" style="color: #b8860b;">
                                <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                {{ $feuille->reference }}
                            </div>
                        </div>
                        <div>
                            @php
                                $etat = $feuille->etat;
                                $badgeClass = match($etat) {
                                    'PANIFIER' => 'bg-warning',
                                    'EN_COURS' => 'bg-info',
                                    'TERMINER' => 'bg-success',
                                    default => 'bg-secondary'
                                };
                                $badgeIcon = match($etat) {
                                    'PANIFIER' => 'fa-calendar-alt',
                                    'EN_COURS' => 'fa-truck-moving',
                                    'TERMINER' => 'fa-check-circle',
                                    default => 'fa-circle'
                                };
                                $etatLabel = match($etat) {
                                    'PANIFIER' => 'Planifiée',
                                    'EN_COURS' => 'En cours',
                                    'TERMINER' => 'Terminée',
                                    default => $etat
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }} px-3 py-2">
                                <i class="fas {{ $badgeIcon }} me-1"></i>
                                {{ $etatLabel }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    {{-- Date --}}
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-calendar-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Date du trajet</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}
                        </p>
                    </div>

                    {{-- Bureau départ --}}
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-map-marker-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Bureau de départ</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ optional($feuille->bureauDepart)->nom ?? '-' }}
                        </p>
                    </div>

                    {{-- Bureau arrivée --}}
                    <div class="info-item mb-3">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-flag-checkered me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Bureau d'arrivée</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ optional($feuille->bureauArrivee)->nom ?? '-' }}
                        </p>
                    </div>

                    {{-- Contenu / remarques --}}
                    <div class="info-item">
                        <div class="d-flex align-items-center mb-1">
                            <i class="fas fa-file-alt me-2" style="color: #ffd078; width: 20px;"></i>
                            <span class="text-muted small">Contenu / remarques</span>
                        </div>
                        <p class="fw-semibold mb-0 ps-3">
                            {{ $feuille->contenu ?: 'Aucune remarque renseignée.' }}
                        </p>
                    </div>

                    {{-- Boutons d'action supplémentaires --}}
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex gap-2 flex-wrap">
                            @if($feuille->etat === 'PANIFIER')
                                <form action="{{ route('convoyeur.feuilles.demarrer', $feuille) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-play me-2"></i>Démarrer le trajet
                                    </button>
                                </form>
                            @endif

                            @if($feuille->etat === 'EN_COURS')
                                <button type="button"
                                        class="btn btn-danger open-incident-modal"
                                        data-feuille-id="{{ $feuille->id }}"
                                        data-feuille-ref="{{ $feuille->reference }}">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Signaler un incident
                                </button>

                                <form action="{{ route('convoyeur.feuilles.terminer', $feuille) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-check-circle me-2"></i>Terminer le trajet
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : résumé colis --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width: 42px; height: 42px; background: rgba(255, 208, 120, 0.15);">
                                <i class="fas fa-boxes fa-2x" style="color: #ffd078;"></i>
                            </div>
                            <div>
                                <h5 class="mb-0" style="color: #b8860b;">Colis de la feuille</h5>
                                <small class="text-muted">
                                    {{ $feuille->colis->count() }} colis associé(s) à ce trajet
                                </small>
                            </div>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-weight-hanging me-1" style="color: #ffd078;"></i>
                            Poids total : {{ number_format($feuille->colis->sum('poids'), 2) }} kg
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-uppercase">Référence</th>
                                    <th class="small text-uppercase">Contenu</th>
                                    <th class="small text-uppercase">Poids</th>
                                    <th class="small text-uppercase">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feuille->colis as $c)
                                    @php
                                        $statut = $c->statuCourant;
                                        $statutLabel = match($statut) {
                                            'LIVRE_BUREAU' => '📦 Livré au bureau',
                                            'LIVRE_DOMICILE' => '🏠 Livré à domicile',
                                            'EN_EXPEDITION' => '🚚 En transit',
                                            'ENREGISTRE' => '📝 Enregistré',
                                            'ARRIVE_AU_BUREAU_DEST' => '🏢 Arrivé',
                                            'PRET_RETRAIT_BUREAU' => '⏳ Prêt retrait',
                                            'EN_ATTENTE_LIVRAISON_DOM' => '⏳ En attente livraison',
                                            'EN_LIVRAISON_DOM' => '🚚 En livraison',
                                            'ECHEC_LIVRAISON_DOM' => '❌ Échec livraison',
                                            'RETOUR_EN_COURS' => '🔄 Retour en cours',
                                            'RETOURNE_ORIGINE' => '↩️ Retourné à l\'origine',
                                            default => $statut ?? '📌 En attente'
                                        };
                                        $statutClass = match($statut) {
                                            'LIVRE_BUREAU', 'LIVRE_DOMICILE' => 'bg-success',
                                            'EN_EXPEDITION', 'EN_LIVRAISON_DOM' => 'bg-info',
                                            'ENREGISTRE' => 'bg-secondary',
                                            'ARRIVE_AU_BUREAU_DEST', 'PRET_RETRAIT_BUREAU', 'EN_ATTENTE_LIVRAISON_DOM' => 'bg-warning',
                                            'ECHEC_LIVRAISON_DOM' => 'bg-danger',
                                            'RETOUR_EN_COURS' => 'bg-primary',
                                            'RETOURNE_ORIGINE' => 'bg-secondary',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">
                                            <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                            <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                {{ $c->reference }}
                                            </span>
                                        </td>
                                        <td class="small">{{ Str::limit($c->contenu, 40) }}</td>
                                        <td>
                                            <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                <i class="fas fa-weight-hanging me-1"></i>{{ number_format($c->poids, 2) }} kg
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $statutClass }} px-2 py-1">
                                                {{ $statutLabel }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="4" class="text-center py-5">
                                            <i class="fas fa-inbox fa-3x mb-2" style="color: #ffd078;"></i>
                                            <p class="text-muted mb-0">Aucun colis dans cette feuille de route</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($feuille->colis->isNotEmpty())
                    <div class="card-footer bg-white border-0 pt-0 pb-4">
                        <div class="alert" style="background: rgba(255, 208, 120, 0.1); border: none; border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle fa-2x me-3" style="color: #ffd078;"></i>
                                <div class="small">
                                    <strong class="d-block">Récapitulatif</strong>
                                    {{ $feuille->colis->count() }} colis · Poids total : {{ number_format($feuille->colis->sum('poids'), 2) }} kg
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal pour signaler un incident (identique à l'index) --}}
<div class="modal fade" id="incidentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <form id="incidentForm" method="POST">
                @csrf
                <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                    <h5 class="modal-title text-white">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Signaler un incident
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Référence de la feuille</label>
                        <input type="text" id="feuille_reference" class="form-control" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-comment me-1" style="color: #dc3545;"></i>
                            Motif de l'incident <span class="text-danger">*</span>
                        </label>
                        <textarea name="motif_incident"
                                  class="form-control"
                                  rows="4"
                                  required
                                  placeholder="Décrivez l'incident rencontré..."></textarea>
                    </div>
                    <div class="alert alert-light border" style="background: rgba(220, 53, 69, 0.05);">
                        <i class="fas fa-info-circle me-1" style="color: #dc3545;"></i>
                        <small>Ce signalement sera transmis à la direction pour traitement.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Annuler
                    </button>
                    <button type="submit" class="btn" style="background: #dc3545; color: white;">
                        <i class="fas fa-paper-plane me-1"></i>Envoyer le signalement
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

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }

    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .fs-4 {
            font-size: 1.25rem !important;
        }

        .table {
            font-size: 12px;
        }

        .badge {
            font-size: 10px;
        }

        .btn-group {
            flex-direction: column;
            gap: 5px;
        }
    }
</style>

@push('scripts')
<script>
    // Gestion du modal d'incident (identique à l'index)
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('incidentModal');
        const form = document.getElementById('incidentForm');
        const feuilleRefInput = document.getElementById('feuille_reference');

        // Ouvrir le modal
        document.querySelectorAll('.open-incident-modal').forEach(button => {
            button.addEventListener('click', function() {
                const feuilleId = this.getAttribute('data-feuille-id');
                const feuilleRef = this.getAttribute('data-feuille-ref');

                form.action = `/convoyeur/feuilles/${feuilleId}/signaler-incident`;
                feuilleRefInput.value = feuilleRef;

                modal.classList.add('show');
                modal.style.display = 'block';
                document.body.classList.add('modal-open');

                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            });
        });

        // Fermer le modal
        const closeButtons = modal.querySelectorAll('[data-bs-dismiss="modal"], .btn-close');
        closeButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                modal.classList.remove('show');
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');

                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();

                form.reset();
            });
        });

        // Fermer en cliquant à l'extérieur
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.remove('show');
                modal.style.display = 'none';
                document.body.classList.remove('modal-open');
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();
            }
        });
    });
</script>
@endpush
@endsection
