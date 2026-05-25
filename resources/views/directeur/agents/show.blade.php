@extends('layouts.directeur')

@section('title', 'Détails de l’agent')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Détails de l’agent</h1>
            <p class="mb-0 text-muted small">
                Fiche détaillée de l’agent {{ $agent->user->prenom }} {{ $agent->user->nom }}.
            </p>
        </div>

        <div class="gap-2 d-flex">
            <a href="{{ route('directeur.agents.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la liste
            </a>
            <a href="{{ route('directeur.agents.edit', $agent) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-edit me-1"></i>
                Modifier
            </a>
        </div>
    </div>

    <div class="mb-4 row g-4">

        {{-- Colonne gauche : identité --}}
        <div class="col-lg-4">
            <div class="border-0 shadow card h-100">
                <div class="text-center card-body">
                    <div class="mb-3">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 90px; height: 90px; background: rgba(52, 152, 219, 0.08);">
                            <i class="fas fa-user-tie" style="font-size: 2.5rem; color: #3498db;"></i>
                        </div>
                    </div>

                    <h5 class="mb-1">{{ $agent->user->prenom }} {{ $agent->user->nom }}</h5>
                    <p class="mb-2 text-muted small">
                        Matricule :
                        <span class="border badge bg-light text-dark">{{ $agent->matricule }}</span>
                    </p>
                    <p class="mb-1 text-muted small">
                        <i class="fas fa-envelope me-1"></i> {{ $agent->user->email }}
                    </p>

                    <hr>

                    <div class="text-start small text-muted">
                        <p class="mb-1">
                            <i class="fas fa-building me-2 text-secondary"></i>
                            Bureau :
                            <span class="fw-semibold">
                                {{ $agent->bureau->nom ?? 'Non affecté' }}
                            </span>
                        </p>
                        @if($agent->bureau)
                            <p class="mb-1">
                                <i class="fas fa-tag me-2 text-secondary"></i>
                                Code bureau :
                                <span class="fw-semibold">{{ $agent->bureau->codeInterne }}</span>
                            </p>
                        @endif
                        <p class="mb-1">
                            <i class="fas fa-clock me-2 text-secondary"></i>
                            Créé le :
                            <span class="fw-semibold">
                                {{ $agent->created_at ? $agent->created_at->format('d/m/Y H:i') : '-' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : statistiques activité --}}
        <div class="col-lg-8">
            <div class="border-0 shadow card h-100">
                <div class="pb-0 bg-white border-0 card-header">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 38px; height: 38px; background: rgba(0, 0, 0, 0.03);">
                            <i class="fas fa-info-circle text-secondary"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 h6">Activité de l’agent</h2>
                            <small class="text-muted">
                                Nombre de colis traités, livrés, retournés et activité du mois.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="mt-3 card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100 bg-light">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Colis traités</span>
                                    <i class="fas fa-box-open text-secondary"></i>
                                </div>
                                <div class="fs-4 fw-bold">{{ $totalColis }}</div>
                                <div class="text-muted small">
                                    Tous statuts confondus, depuis son arrivée.
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Colis livrés</span>
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div class="fs-4 fw-bold">{{ $colisLivres }}</div>
                                <div class="text-muted small">
                                    Livraisons finalisées avec succès.
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Colis retournés</span>
                                    <i class="fas fa-undo-alt text-danger"></i>
                                </div>
                                <div class="fs-4 fw-bold">{{ $colisRetournes }}</div>
                                <div class="text-muted small">
                                    Retours associés à cet agent.
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Colis ce mois‑ci</span>
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                </div>
                                <div class="fs-4 fw-bold">{{ $colisMois }}</div>
                                <div class="text-muted small">
                                    Depuis le {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}.
                                </div>
                            </div>
                        </div>

                    </div> {{-- row --}}
                </div> {{-- card-body --}}
            </div>
        </div>

    </div> {{-- row g-4 --}}
</div>
@endsection
