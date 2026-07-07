@extends('layouts.directeur')

@section('title', 'Historique du colis ' . $colis->reference)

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
                                    <i class="fas fa-box-open fa-2x"></i>
                                </div>
                                <div>
                                    <h1 class="h3 mb-1 fw-bold">Historique du colis</h1>
                                    <p class="mb-0 opacity-75">
                                        <i class="fas fa-tag me-1"></i>
                                        Référence : <span class="fw-bold">{{ $colis->reference }}</span>
                                        <span class="mx-2">|</span>
                                        <i class="fas fa-circle me-1" style="color: #ffd078;"></i>
                                        Statut actuel : <span class="fw-bold">{{ $colis->statuCourant }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('directeur.historique-statuts.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations du colis --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffd078;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 208, 120, 0.15);">
                            <i class="fas fa-box fa-2x" style="color: #ffd078;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Référence</h6>
                    <h5 class="fw-bold mb-0" style="color: #b8860b;">{{ $colis->reference }}</h5>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(40, 167, 69, 0.15);">
                            <i class="fas fa-tag fa-2x" style="color: #28a745;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Statut actuel</h6>
                    <h5 class="fw-bold mb-0" style="color: #28a745;">
                        <span class="badge bg-warning text-dark">{{ $colis->statuCourant }}</span>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #17a2b8;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(23, 162, 184, 0.15);">
                            <i class="fas fa-building fa-2x" style="color: #17a2b8;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Bureau origine</h6>
                    <h5 class="fw-bold mb-0" style="color: #17a2b8;">
                        {{ $colis->bureauOrigine->nom ?? 'Non défini' }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="rounded p-3" style="background: rgba(255, 193, 7, 0.15);">
                            <i class="fas fa-user fa-2x" style="color: #ffc107;"></i>
                        </div>
                    </div>
                    <h6 class="text-muted text-uppercase small mb-2">Agent</h6>
                    <h5 class="fw-bold mb-0" style="color: #ffc107;">
                        @if($colis->agent && $colis->agent->user)
                            {{ $colis->agent->user->prenom ?? '' }} {{ $colis->agent->user->nom ?? '' }}
                        @else
                            Non défini
                        @endif
                    </h5>
                </div>
            </div>
        </div>
    </div>

    {{-- Chronologie des statuts --}}
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="text-uppercase mb-0" style="color: #b8860b;">
                            <i class="fas fa-clock me-2" style="color: #ffd078;"></i>
                            Chronologie des statuts
                        </h6>
                        <span class="badge bg-light text-dark">
                            {{ $historiques->count() }} changements
                        </span>
                    </div>
                </div>
                <div class="card-body">

                    @if($historiques->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-4x mb-3" style="color: #ffd078;"></i>
                            <h5 class="text-muted">Aucun historique</h5>
                            <p class="text-muted mb-0">Aucun changement de statut n'a été enregistré pour ce colis.</p>
                        </div>
                    @else
                        <div class="timeline">
                            @foreach($historiques as $historique)
                                <div class="timeline-item">
                                    <div class="timeline-marker
                                        @if($loop->first) bg-warning
                                        @elseif($historique->statut === $colis->statuCourant) bg-success
                                        @else bg-secondary
                                        @endif">
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                                            <div>
                                                <h6 class="mb-1">
                                                    <span class="badge" style="background: #ffd078; color: #2c1a0a;">
                                                        {{ $historique->statut }}
                                                    </span>
                                                    @if($loop->first)
                                                        <span class="badge bg-success ms-2">Dernier</span>
                                                    @endif
                                                </h6>
                                                @if($historique->commentaire)
                                                    <p class="mb-0 text-muted small">
                                                        <i class="fas fa-comment me-1"></i>
                                                        {{ $historique->commentaire }}
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark">
                                                    <i class="far fa-calendar-alt me-1"></i>
                                                    {{ \Carbon\Carbon::parse($historique->date)->format('d/m/Y') }}
                                                </span>
                                                <span class="badge bg-light text-dark ms-1">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ \Carbon\Carbon::parse($historique->heure)->format('H:i') }}
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-user me-1"></i>
                                                    @if($historique->user)
                                                        {{ $historique->user->prenom ?? '' }} {{ $historique->user->nom ?? '' }}
                                                    @else
                                                        Système
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bouton retour --}}
    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('directeur.historique-statuts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à la liste des colis
            </a>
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

    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e0e0e0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 25px;
        padding-left: 50px;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: 12px;
        top: 5px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 2px #e0e0e0;
        z-index: 1;
    }

    .timeline-marker.bg-warning {
        background: #ffc107;
        box-shadow: 0 0 0 2px #ffc107;
    }

    .timeline-marker.bg-success {
        background: #28a745;
        box-shadow: 0 0 0 2px #28a745;
    }

    .timeline-marker.bg-secondary {
        background: #6c757d;
        box-shadow: 0 0 0 2px #6c757d;
    }

    .timeline-content {
        background: #f8f9fa;
        padding: 15px 20px;
        border-radius: 8px;
        border-left: 4px solid #ffc107;
    }

    .timeline-item:last-child .timeline-content {
        border-left-color: #28a745;
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem !important;
        }

        .timeline-item {
            padding-left: 40px;
        }

        .timeline-marker {
            left: 8px;
            width: 12px;
            height: 12px;
        }

        .timeline-content {
            padding: 12px 15px;
        }
    }
</style>
@endsection
