@extends('layouts.directeur')

@section('title', 'Détails zone tarifaire')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1 h3">Zone tarifaire : {{ $tarif_zone->nomZone }}</h1>
            <p class="mb-0 text-muted small">
                Visualise les informations de la zone et les règles tarifaires associées.
            </p>
        </div>
        <div class="gap-2 d-flex">
            <a href="{{ route('directeur.tarifs.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Retour à la liste
            </a>
            <a href="{{ route('directeur.tarifs.edit', ['tarif_zone' => $tarif_zone->id]) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-pen-to-square me-1"></i>
                Modifier
            </a>
        </div>
    </div>

    {{-- Bloc résumé de la zone --}}
    <div class="mb-4 row g-4">

        {{-- Carte infos principales --}}
        <div class="col-lg-5">
            <div class="border-0 shadow card h-100">
                <div class="pb-0 bg-white border-0 card-header">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 42px; height: 42px; background: rgba(52, 152, 219, 0.1);">
                            <i class="fas fa-map-marker-alt text-primary"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 h6">Informations générales</h2>
                            <small class="text-muted">
                                Détails d’identification de la zone tarifaire.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="mt-3 card-body">
                    <dl class="mb-2 row">
                        <dt class="col-sm-4">Nom de la zone</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $tarif_zone->nomZone }}</dd>

                        <dt class="col-sm-4">Description</dt>
                        <dd class="col-sm-8">
                            @if($tarif_zone->description)
                                {{ $tarif_zone->description }}
                            @else
                                <span class="text-muted fst-italic">Aucune description renseignée</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4">Identifiant</dt>
                        <dd class="col-sm-8">#{{ $tarif_zone->id }}</dd>

                        <dt class="col-sm-4">Créée le</dt>
                        <dd class="col-sm-8">
                            {{ $tarif_zone->created_at ? $tarif_zone->created_at->format('d/m/Y H:i') : '-' }}
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Carte statistiques règles --}}
        <div class="col-lg-7">
            <div class="border-0 shadow card h-100">
                <div class="pb-0 bg-white border-0 card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width: 42px; height: 42px; background: rgba(46, 204, 113, 0.1);">
                                <i class="fas fa-balance-scale text-success"></i>
                            </div>
                            <div>
                                <h2 class="mb-0 h6">Résumé des règles tarifaires</h2>
                                <small class="text-muted">
                                    Vue globale sur la couverture poids / prix de la zone.
                                </small>
                            </div>
                        </div>
                        <a href="{{ route('directeur.tarifs.regles.create', ['tarif_zone' => $tarif_zone->id]) }}"
                           class="btn btn-sm btn-outline-success">
                            <i class="fas fa-plus-circle me-1"></i>
                            Ajouter une règle
                        </a>
                    </div>
                </div>

                <div class="mt-3 card-body">
                    <div class="row g-3">
                        {{-- Nombre de règles --}}
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 h-100 bg-light">
                                <div class="mb-1 text-muted small">Nombre de règles</div>
                                <div class="fs-4 fw-bold">{{ $nombreRegles }}</div>
                                <div class="text-muted small">
                                    Règles de tarification définies pour cette zone.
                                </div>
                            </div>
                        </div>

                        {{-- Plage de poids --}}
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="mb-1 text-muted small">Plage de poids</div>
                                @if($nombreRegles > 0)
                                    <div class="fs-6 fw-bold">
                                        {{ $poidsMin }} kg – {{ $poidsMax }} kg
                                    </div>
                                    <div class="text-muted small">
                                        Couverture globale en fonction du poids.
                                    </div>
                                @else
                                    <div class="text-muted small fst-italic">
                                        Aucune règle définie.
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Plage de prix --}}
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 h-100">
                                <div class="mb-1 text-muted small">Plage de prix</div>
                                @if($nombreRegles > 0)
                                    <div class="fs-6 fw-bold">
                                        {{ number_format($prixMin, 0, ',', ' ') }} – {{ number_format($prixMax, 0, ',', ' ') }} FCFA
                                    </div>
                                    <div class="text-muted small">
                                        Tarifs minimum et maximum appliqués.
                                    </div>
                                @else
                                    <div class="text-muted small fst-italic">
                                        Aucune règle définie.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($nombreRegles === 0)
                        <div class="mt-3 mb-0 alert alert-info small">
                            <i class="fas fa-info-circle me-1"></i>
                            Aucune règle n’est encore configurée pour cette zone.
                            Clique sur <strong>“Ajouter une règle”</strong> pour commencer.
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Tableau des règles tarifaires --}}
    <div class="mb-4 border-0 shadow card">
        <div class="pb-0 bg-white border-0 card-header">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 40px; height: 40px; background: rgba(0, 0, 0, 0.04);">
                    <i class="fas fa-list-ul text-secondary"></i>
                </div>
                <div>
                    <h2 class="mb-0 h6">Règles tarifaires de la zone</h2>
                    <small class="text-muted">
                        Détail des tranches de poids et des prix appliqués.
                    </small>
                </div>
            </div>
        </div>

        <div class="mt-3 card-body">
            @if($tarif_zone->regles->isEmpty())
                <p class="mb-0 text-muted small">
                    Aucune règle tarifaire définie pour cette zone pour le moment.
                </p>
            @else
                <div class="table-responsive">
                    <table class="table mb-0 align-middle table-sm table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Poids min (kg)</th>
                                <th>Poids max (kg)</th>
                                <th>Prix (FCFA)</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tarif_zone->regles as $regle)
                                <tr>
                                    <td>{{ $regle->id }}</td>
                                    <td>{{ $regle->poidsMin }}</td>
                                    <td>{{ $regle->poidsMax }}</td>
                                    <td>{{ number_format($regle->prix, 0, ',', ' ') }}</td>
                                    <td class="text-center">
                                        <div class="gap-2 d-flex justify-content-center">
                                            {{-- Modifier la règle --}}
                                            <a href="{{ route('directeur.regles.edit', $regle->id) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="Modifier la règle">
                                                <i class="fas fa-pen-to-square"></i>
                                            </a>

                                            {{-- Supprimer la règle --}}
                                            <form action="{{ route('directeur.regles.destroy', $regle->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Supprimer cette règle tarifaire ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" type="submit" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
