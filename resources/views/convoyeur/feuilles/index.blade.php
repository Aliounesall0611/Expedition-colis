@extends('layouts.convoyeur')

@section('title', 'Mes feuilles de route')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- En-tête avec dégradé orange --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-road fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Mes feuilles de route</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-truck-moving me-1"></i>
                                Suivi de l'ensemble de tes trajets planifiés, en cours et terminés
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cartes statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-calendar-alt fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Total feuilles</h6>
                    <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $feuilles->count() }}</h3>
                    <small class="text-muted">Feuilles assignées</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-truck-moving fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">En cours</h6>
                    <h3 class="fw-bold mb-0" style="color: #17a2b8;">
                        {{ $feuilles->where('etat', 'EN_COURS')->count() }}
                    </h3>
                    <small class="text-muted">Trajets en cours</small>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Terminées</h6>
                    <h3 class="fw-bold mb-0" style="color: #28a745;">
                        {{ $feuilles->where('etat', 'TERMINER')->count() }}
                    </h3>
                    <small class="text-muted">Trajets complétés</small>
                </div>
            </div>
        </div>

        {{-- Carte INCIDENTS --}}
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc3545;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-exclamation-triangle fa-2x" style="color: #dc3545;"></i>
                        </div>
                        @if($incidentsEnAttente > 0)
                            <span class="badge bg-danger rounded-pill">
                                {{ $incidentsEnAttente }} en attente
                            </span>
                        @endif
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Incidents</h6>
                    <h3 class="fw-bold mb-0" style="color: #dc3545;">
                        {{ $totalIncidents }}
                    </h3>
                    <small class="text-muted">
                        <i class="fas fa-circle text-warning me-1" style="font-size: 8px;"></i>
                        {{ $incidentsEnAttente }} en attente
                        @if($incidentsTraites > 0)
                            <br><i class="fas fa-circle text-info me-1" style="font-size: 8px;"></i>
                            {{ $incidentsTraites }} traités
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- Section des incidents récents --}}
    @if($totalIncidents > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>
                            <span class="fw-semibold">Mes incidents signalés</span>
                        </div>
                        <a href="{{ route('convoyeur.incidents.index') }}" class="btn btn-sm btn-outline-danger">
                            Voir tous <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Feuille</th>
                                    <th>Motif</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($incidents->take(5) as $incident)
                                    @php
                                        $statutBadge = match($incident->statut) {
                                            'EN_ATTENTE' => 'bg-warning',
                                            'TRAITE' => 'bg-info',
                                            'RESOLU' => 'bg-success',
                                            default => 'bg-secondary'
                                        };
                                        $statutIcon = match($incident->statut) {
                                            'EN_ATTENTE' => 'fa-clock',
                                            'TRAITE' => 'fa-spinner',
                                            'RESOLU' => 'fa-check-circle',
                                            default => 'fa-circle'
                                        };
                                    @endphp
                                    <tr>
                                        <td>#{{ $incident->id }}</td>
                                        <td>
                                            <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                {{ $incident->feuilleRoute->reference ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>{{ Str::limit($incident->motif, 50) }}</td>
                                        <td>
                                            <span class="badge {{ $statutBadge }} px-2 py-1">
                                                <i class="fas {{ $statutIcon }} me-1" style="font-size: 10px;"></i>
                                                {{ $incident->statut }}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="far fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                            {{ $incident->created_at->format('d/m/Y H:i') }}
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

    @if($feuilles->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-road fa-4x mb-3" style="color: #ffd078;"></i>
                        <h5 class="text-muted">Aucune feuille de route</h5>
                        <p class="text-muted mb-0">
                            Dès qu'une feuille te sera affectée, elle apparaîtra automatiquement ici.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                                <span class="fw-semibold">Liste de mes feuilles de route</span>
                            </div>
                            <div class="text-muted small">
                                Total : {{ $feuilles->count() }} feuille(s)
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small text-uppercase">Référence</th>
                                        <th class="small text-uppercase">Bureau départ</th>
                                        <th class="small text-uppercase">Bureau arrivée</th>
                                        <th class="small text-uppercase">Date</th>
                                        <th class="small text-uppercase">État</th>
                                        <th class="text-center small text-uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($feuilles as $feuille)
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
                                        <tr>
                                            <td class="fw-semibold">
                                                <i class="fas fa-box me-2" style="color: #ffd078;"></i>
                                                <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                    {{ $feuille->reference }}
                                                </span>
                                            </td>
                                            <td>
                                                <i class="fas fa-map-marker-alt me-1" style="color: #ffd078;"></i>
                                                {{ $feuille->bureauDepart->nom ?? '-' }}
                                            </td>
                                            <td>
                                                <i class="fas fa-flag-checkered me-1" style="color: #ffd078;"></i>
                                                {{ $feuille->bureauArrivee->nom ?? '-' }}
                                            </td>
                                            <td>
                                                <i class="far fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                                {{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeClass }} px-2 py-1">
                                                    <i class="fas {{ $badgeIcon }} me-1" style="font-size: 10px;"></i>
                                                    {{ $etatLabel }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('convoyeur.feuilles.show', $feuille) }}"
                                                       class="btn btn-sm btn-outline-secondary"
                                                       title="Voir les détails">
                                                        <i class="fas fa-eye"></i>
                                                    </a>

                                                    {{-- BOUTON TÉLÉCHARGER PDF --}}
                                                    <a href="{{ route('convoyeur.feuilles.download', $feuille) }}"
                                                       class="btn btn-sm btn-outline-primary"
                                                       title="Télécharger la feuille de route PDF">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>

                                                    @if($feuille->etat === 'PANIFIER')
                                                        <form action="{{ route('convoyeur.feuilles.demarrer', $feuille) }}"
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm" style="background: #28a745; color: white;" title="Démarrer le trajet">
                                                                <i class="fas fa-play"></i>
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if($feuille->etat === 'EN_COURS')
                                                        <button type="button"
                                                                class="btn btn-sm btn-danger open-incident-modal"
                                                                data-feuille-id="{{ $feuille->id }}"
                                                                data-feuille-ref="{{ $feuille->reference }}"
                                                                title="Signaler un incident">
                                                            <i class="fas fa-exclamation-triangle"></i>
                                                        </button>
                                                    @endif
                                                </div>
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

{{-- Modal pour signaler un incident --}}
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

    .table tbody tr {
        transition: background-color 0.2s;
    }

    .table tbody tr:hover {
        background-color: rgba(255, 208, 120, 0.05);
    }

    .btn-group .btn {
        margin: 0 2px;
        border-radius: 6px;
    }

    .btn-outline-secondary:hover {
        background-color: #ffd078;
        border-color: #ffd078;
        color: #2c1a0a;
    }

    .btn-outline-primary:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }

    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .btn-group {
            flex-direction: column;
            gap: 5px;
        }

        .btn-group .btn {
            margin: 0;
        }

        .table {
            font-size: 12px;
        }

        .badge {
            font-size: 10px;
        }
    }
</style>

@push('scripts')
<script>
    // Gestion du modal d'incident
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
