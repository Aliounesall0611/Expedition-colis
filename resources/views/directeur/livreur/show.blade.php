@extends('layouts.directeur')

@section('title', 'Détails du livreur')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Détails du livreur</h1>
            <p class="mb-0 text-muted small">
                Fiche détaillée du livreur {{ $livreur->user->prenom }} {{ $livreur->user->nom }}.
            </p>
        </div>

        <div class="gap-2 d-flex">
            <a href="{{ route('directeur.livreur.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la liste
            </a>
            <a href="{{ route('directeur.livreur.edit', $livreur) }}" class="btn btn-primary btn-sm">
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
                            <i class="fas fa-motorcycle" style="font-size: 2.5rem; color: #3498db;"></i>
                        </div>
                    </div>

                    <h5 class="mb-1">{{ $livreur->user->prenom }} {{ $livreur->user->nom }}</h5>
                    <p class="mb-2 text-muted small">
                        Zone couverte :
                        <span class="border badge bg-light text-dark">{{ $livreur->zone_couvert }}</span>
                    </p>
                    <p class="mb-1 text-muted small">
                        <i class="fas fa-envelope me-1"></i> {{ $livreur->user->email }}
                    </p>

                    <hr>

                    <div class="text-start small text-muted">
                        <p class="mb-1">
                            <i class="fas fa-car-side me-2 text-secondary"></i>
                            Type de véhicule :
                            <span class="fw-semibold">{{ $livreur->typeVehicule }}</span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-weight-hanging me-2 text-secondary"></i>
                            Capacité max :
                            <span class="fw-semibold">{{ $livreur->capaciteMax }} kg</span>
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-clock me-2 text-secondary"></i>
                            Créé le :
                            <span class="fw-semibold">
                                {{ $livreur->created_at ? $livreur->created_at->format('d/m/Y H:i') : '-' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne droite : activité + infos tournées --}}
        <div class="col-lg-8">

            {{-- Activité du livreur --}}
            <div class="mb-3 border-0 shadow card">
                <div class="pb-0 bg-white border-0 card-header">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 38px; height: 38px; background: rgba(0, 0, 0, 0.03);">
                            <i class="fas fa-route text-secondary"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 h6">Activité du livreur</h2>
                            <small class="text-muted">
                                Statistiques globales sur les livraisons à domicile.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="mt-3 card-body">
                    <div class="row g-3">

                        {{-- Total livraisons --}}
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100 bg-light">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Livraisons totales</span>
                                    <i class="fas fa-box-open text-secondary"></i>
                                </div>
                                <div class="fs-4 fw-bold">{{ $totalLivraisons }}</div>
                                <div class="text-muted small">
                                    Toutes les livraisons à domicile prises en charge par ce livreur.
                                </div>
                            </div>
                        </div>

                        {{-- Livraisons réussies --}}
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Livraisons réussies</span>
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div class="fs-4 fw-bold">{{ $livraisonsReussies }}</div>
                                <div class="text-muted small">
                                    Livraisons marquées comme livrées avec succès.
                                </div>
                            </div>
                        </div>

                        {{-- Échecs --}}
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Échecs de livraison</span>
                                    <i class="fas fa-times-circle text-danger"></i>
                                </div>
                                <div class="fs-4 fw-bold">{{ $livraisonsEchec }}</div>
                                <div class="text-muted small">
                                    Tentatives de livraison ayant échoué (absence, adresse, etc.).
                                </div>
                            </div>
                        </div>

                        {{-- Ce mois-ci + taux de réussite --}}
                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small">Livraisons ce mois‑ci</span>
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                </div>
                                <div class="fs-4 fw-bold">{{ $livraisonsMois }}</div>
                                <div class="mb-1 text-muted small">
                                    Depuis le {{ \Carbon\Carbon::now()->startOfMonth()->format('d/m/Y') }}.
                                </div>
                                <div class="small">
                                    Taux de réussite :
                                    <span class="fw-semibold">
                                        {{ $tauxReussite }} %
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Bloc livraisons récentes (optionnel, simple liste) --}}
            @isset($livraisonsRecentes)
                <div class="border-0 shadow card">
                    <div class="pb-0 bg-white border-0 card-header">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width: 38px; height: 38px; background: rgba(0, 0, 0, 0.03);">
                                <i class="fas fa-list-ul text-secondary"></i>
                            </div>
                            <div>
                                <h2 class="mb-0 h6">Dernières livraisons</h2>
                                <small class="text-muted">
                                    Aperçu des dernières tournées réalisées par ce livreur.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 card-body">
                        @if($livraisonsRecentes->isEmpty())
                            <p class="mb-0 text-muted small">
                                Aucune livraison récente à afficher.
                            </p>
                        @else
                            <div class="table-responsive">
                                <table class="table mb-0 align-middle table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Colis</th>
                                            <th>Date</th>
                                            <th>Client</th>
                                            <th>Adresse</th>
                                            <th>État</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($livraisonsRecentes as $liv)
                                            <tr>
                                                <td>{{ $liv->coli->reference ?? '-' }}</td>
                                                <td>{{ $liv->date ? \Carbon\Carbon::parse($liv->date)->format('d/m/Y') : '-' }}</td>
                                                <td>{{ $liv->telephoneClient ?? '-' }}</td>
                                                <td class="text-truncate" style="max-width: 220px;">
                                                    {{ $liv->adresse ?? '-' }}
                                                </td>
                                                <td>
                                                    @php
                                                        $etat = $liv->etat;
                                                        $badgeClass = match($etat) {
                                                            'ASSIGNEE' => 'bg-info text-dark',
                                                            'EN_LIVRAISON' => 'bg-primary',
                                                            'LIVREE' => 'bg-success',
                                                            'ECHEC' => 'bg-danger',
                                                            default => 'bg-secondary'
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $badgeClass }}">{{ $etat }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            @endisset

        </div>

    </div>
</div>
@endsection
