{{-- resources/views/convoyeur/feuilles/index.blade.php --}}
@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.convoyeur')

@section('title', 'Mes sacs')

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
                                <i class="fas fa-truck fa-2x text-white"></i>
                            </div>
                            <div class="text-white">
                                <h1 class="h3 mb-1 fw-bold">Mes sacs</h1>
                                <p class="mb-0 opacity-75">
                                    <i class="fas fa-boxes me-1"></i>
                                    {{ $feuilles->total() }} sacs au total
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded p-3 me-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-clock fa-2x" style="color: #ffd078;"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1">À planifier</h6>
                            <h3 class="fw-bold mb-0" style="color: #b8860b;">{{ $sacsPlanifies ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded p-3 me-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-spinner fa-2x" style="color: #17a2b8;"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1">En cours</h6>
                            <h3 class="fw-bold mb-0" style="color: #17a2b8;">{{ $sacsEnCours ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded p-3 me-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-check-circle fa-2x" style="color: #28a745;"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1">Terminés</h6>
                            <h3 class="fw-bold mb-0" style="color: #28a745;">{{ $sacsTermines ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded p-3 me-3" style="background: rgba(220, 53, 69, 0.15);">
                            <i class="fas fa-exclamation-triangle fa-2x" style="color: #dc3545;"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small text-uppercase mb-1">Incidents</h6>
                            <h3 class="fw-bold mb-0" style="color: #dc3545;">{{ $incidentsEnAttente ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des sacs --}}
    <div class="card">
        <div class="card-header bg-white border-0 pt-4">
            <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                <i class="fas fa-list-ul me-2" style="color: #ffd078;"></i>
                Liste des sacs
            </h6>
        </div>
        <div class="card-body p-0">
            @if($feuilles->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Départ</th>
                                <th>Arrivée</th>
                                <th>Colis</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feuilles as $feuille)
                                <tr>
                                    <td>
                                        <span class="fw-bold" style="color: #b8860b;">{{ $feuille->reference }}</span>
                                    </td>
                                    <td>{{ $feuille->bureauDepart->nom ?? 'N/A' }}</td>
                                    <td>{{ $feuille->bureauArrivee->nom ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $feuille->colis->count() }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $etatColors = [
                                                'PANIFIER' => 'warning',
                                                'EN_COURS' => 'info',
                                                'TERMINER' => 'success',
                                                'INCIDENT' => 'danger',
                                            ];
                                            $etatLabels = [
                                                'PANIFIER' => 'Planifié',
                                                'EN_COURS' => 'En cours',
                                                'TERMINER' => 'Terminé',
                                                'INCIDENT' => '⚠️ Incident',
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $etatColors[$feuille->etat] ?? 'secondary' }}">
                                            {{ $etatLabels[$feuille->etat] ?? $feuille->etat }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $feuille->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 flex-wrap">
                                            <a href="{{ route('convoyeur.feuilles.show', $feuille) }}"
                                               class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            @if($feuille->etat === 'PANIFIER')
                                                <form action="{{ route('convoyeur.feuilles.demarrer', $feuille) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Démarrer la tournée">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if($feuille->etat === 'EN_COURS')
                                                {{-- Bouton Terminer --}}
                                                <form action="{{ route('convoyeur.feuilles.terminer', $feuille) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Terminer la tournée" onclick="return confirm('Êtes-vous sûr de vouloir terminer cette tournée ?')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>

                                                {{-- ✅ Bouton Signaler un incident --}}
                                                <button type="button" class="btn btn-sm btn-danger" title="Signaler un incident"
                                                        data-bs-toggle="modal" data-bs-target="#incidentModal{{ $feuille->id }}">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </button>

                                                {{-- Modal Signalement d'incident --}}
                                                <div class="modal fade" id="incidentModal{{ $feuille->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header" style="background: #dc3545; color: white;">
                                                                <h5 class="modal-title">
                                                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                                                    Signaler un incident
                                                                </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
                                                            </div>
                                                            <form action="{{ route('convoyeur.feuilles.signaler-incident', $feuille) }}" method="POST">
                                                                @csrf
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold">Sac concerné</label>
                                                                        <p class="form-control-plaintext">
                                                                            <span class="fw-bold" style="color: #b8860b;">{{ $feuille->reference }}</span>
                                                                        </p>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="motif_incident" class="form-label fw-bold">Motif de l'incident <span class="text-danger">*</span></label>
                                                                        <textarea name="motif_incident" id="motif_incident" class="form-control" rows="4"
                                                                                  placeholder="Décrivez précisément l'incident..." required minlength="10"></textarea>
                                                                        <small class="text-muted">Minimum 10 caractères</small>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                                    <button type="submit" class="btn btn-danger">
                                                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                                                        Signaler l'incident
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            @if($feuille->etat === 'TERMINER')
                                                <a href="{{ route('convoyeur.feuilles.download', $feuille) }}"
                                                   class="btn btn-sm btn-secondary" title="Télécharger le PDF">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $feuilles->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-truck fa-4x mb-4" style="color: #ffd078;"></i>
                    <h5 class="text-muted">Aucun sac trouvé</h5>
                    <p class="text-muted">Vous n'avez pas encore de sacs assignés.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Incidents récents --}}
    @if(isset($incidents) && $incidents->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white border-0 pt-4">
                    <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                        <i class="fas fa-exclamation-triangle me-2" style="color: #ffd078;"></i>
                        Incidents récents
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Sac</th>
                                    <th>Motif</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($incidents as $incident)
                                    <tr>
                                        <td>
                                            <span class="badge" style="background: rgba(255, 208, 120, 0.15); color: #b8860b;">
                                                {{ $incident->feuilleRoute->reference ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>{{ Str::limit($incident->motif, 50) }}</td>
                                        <td>
                                            @php
                                                $statutBadge = 'secondary';
                                                $statutIcon = 'fa-circle';
                                                if($incident->statut === 'EN_ATTENTE') {
                                                    $statutBadge = 'warning';
                                                    $statutIcon = 'fa-clock';
                                                } elseif($incident->statut === 'TRAITE') {
                                                    $statutBadge = 'info';
                                                    $statutIcon = 'fa-spinner';
                                                } elseif($incident->statut === 'RESOLU') {
                                                    $statutBadge = 'success';
                                                    $statutIcon = 'fa-check-circle';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $statutBadge }} px-2 py-1">
                                                <i class="fas {{ $statutIcon }} me-1" style="font-size: 10px;"></i>
                                                {{ $incident->statut }}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="far fa-calendar-alt me-1" style="color: #ffd078;"></i>
                                            {{ $incident->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td>
                                            <a href="{{ route('convoyeur.incidents.show', $incident) }}"
                                               class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                                                <i class="fas fa-eye"></i>
                                            </a>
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

    {{-- Lien vers la gestion des incidents --}}
    <div class="row mt-3">
        <div class="col-12">
            <div class="text-end">
                <a href="{{ route('convoyeur.incidents.index') }}" class="btn btn-sm btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                    <i class="fas fa-list-ul me-1"></i>
                    Voir tous les incidents
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
