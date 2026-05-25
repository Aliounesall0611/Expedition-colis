@extends('layouts.directeur')

@section('title', 'Détails du convoyeur')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Détails du convoyeur</h1>
            <p class="mb-0 text-muted small">
                Fiche détaillée du convoyeur {{ $convoyeur->user->prenom }} {{ $convoyeur->user->nom }}.
            </p>
        </div>

        <div class="gap-2 d-flex">
            <a href="{{ route('directeur.convoyeurs.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la liste
            </a>
            <a href="{{ route('directeur.convoyeurs.edit', $convoyeur) }}" class="btn btn-primary btn-sm">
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
                             style="width: 90px; height: 90px; background: rgba(46, 204, 113, 0.08);">
                            <i class="fas fa-truck-moving" style="font-size: 2.5rem; color: #2ecc71;"></i>
                        </div>
                    </div>

                    <h5 class="mb-1">{{ $convoyeur->user->prenom }} {{ $convoyeur->user->nom }}</h5>
                    <p class="mb-2 text-muted small">
                        Matricule :
                        <span class="border badge bg-light text-dark">{{ $convoyeur->matricule }}</span>
                    </p>
                    <p class="mb-1 text-muted small">
                        <i class="fas fa-envelope me-1"></i> {{ $convoyeur->user->email }}
                    </p>

                    <hr>

                    <div class="text-start small text-muted">
                        <p class="mb-1">
                            <i class="fas fa-id-card me-2 text-secondary"></i>
                            Numéro de permis :
                            <span class="fw-semibold">{{ $convoyeur->num_permis }}</span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-calendar-alt me-2 text-secondary"></i>
                            Expiration permis :
                            <span class="fw-semibold">
                                {{ $convoyeur->exp_permis ? \Carbon\Carbon::parse($convoyeur->exp_permis)->format('d/m/Y') : '-' }}
                            </span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-clock me-2 text-secondary"></i>
                            Créé le :
                            <span class="fw-semibold">
                                {{ $convoyeur->created_at ? $convoyeur->created_at->format('d/m/Y H:i') : '-' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : infos véhicule / activité future --}}
        <div class="col-lg-8">
            <div class="mb-3 border-0 shadow card">
                <div class="pb-0 bg-white border-0 card-header">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 38px; height: 38px; background: rgba(0, 0, 0, 0.03);">
                            <i class="fas fa-car-side text-secondary"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 h6">Véhicule principal</h2>
                            <small class="text-muted">
                                Informations sur le type de véhicule et l’immatriculation.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="mt-3 card-body">
                    <div class="mb-2 row">
                        <div class="col-sm-4 text-muted small">Type de véhicule :</div>
                        <div class="col-sm-8 fw-semibold">
                            {{ $convoyeur->typeVehicule }}
                        </div>
                    </div>

                    <div class="mb-2 row">
                        <div class="col-sm-4 text-muted small">Immatriculation :</div>
                        <div class="col-sm-8 fw-semibold">
                            {{ $convoyeur->immatriculation }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bloc activité future --}}
            <div class="mt-3 card-body">
    <div class="row g-3">

        {{-- Total feuilles de route --}}
        <div class="col-md-6">
            <div class="p-3 border rounded-3 h-100 bg-light">
                <div class="mb-1 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Feuilles de route</span>
                    <i class="fas fa-route text-secondary"></i>
                </div>
                <div class="fs-4 fw-bold">{{ $totalFeuilles }}</div>
                <div class="text-muted small">
                    Nombre total de feuilles de route assignées à ce convoyeur.
                </div>
            </div>
        </div>

        {{-- Feuilles en cours --}}
        <div class="col-md-6">
            <div class="p-3 border rounded-3 h-100">
                <div class="mb-1 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">En cours</span>
                    <i class="fas fa-truck-moving text-primary"></i>
                </div>
                <div class="fs-4 fw-bold">{{ $feuillesEnCours }}</div>
                <div class="text-muted small">
                    Feuilles de route actuellement actives / en circulation.
                </div>
            </div>
        </div>

        {{-- Feuilles terminées --}}
        <div class="col-md-6">
            <div class="p-3 border rounded-3 h-100">
                <div class="mb-1 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Terminées</span>
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="fs-4 fw-bold">{{ $feuillesTerminees }}</div>
                <div class="text-muted small">
                    Feuilles de route clôturées avec succès.
                </div>
            </div>
        </div>

        {{-- Feuilles de ce mois-ci --}}
        <div class="col-md-6">
            <div class="p-3 border rounded-3 h-100">
                <div class="mb-1 d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Ce mois‑ci</span>
                    <i class="fas fa-calendar-alt text-warning"></i>
                </div>
                <div class="fs-4 fw-bold">{{ $feuillesMois }}</div>
                <div class="text-muted small">
                    Depuis le {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}.
                </div>
            </div>
        </div>

    </div>
</div>
        </div>

    </div>
</div>
@endsection
