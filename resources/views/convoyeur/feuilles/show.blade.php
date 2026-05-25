@extends('layouts.convoyeur')

@section('title', 'Détail feuille de route')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête + fil d’ariane --}}
    <div class="mt-4 mb-2 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1 h3">
                Feuille de route {{ $feuille->reference }}
            </h1>
            <p class="mb-0 text-muted small">
                Détails du trajet et des colis transportés.
            </p>
        </div>
        <a href="{{ route('convoyeur.feuilles.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>
            Retour à la liste
        </a>
    </div>

    <ol class="mb-4 breadcrumb">
        <li class="breadcrumb-item active">{{ $feuille->reference }}</li>
    </ol>

    <div class="mb-4 row g-4">

        {{-- Colonne gauche : infos principales --}}
        <div class="col-lg-5">
            <div class="border-0 shadow card h-100">
                <div class="bg-white border-0 card-header">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 40px; height: 40px; background: rgba(0, 0, 0, 0.04);">
                            <i class="fas fa-route text-primary"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 h6">Informations générales</h2>
                            <small class="text-muted">
                                Référence, date, état et bureaux.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    {{-- Référence + état --}}
                    <div class="mb-3 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small">Référence</div>
                            <div class="fs-5 fw-semibold">
                                {{ $feuille->reference }}
                            </div>
                        </div>
                        <div>
                            @if($feuille->etat === 'PANIFIER')
                                <span class="border badge bg-secondary-subtle text-secondary border-secondary-subtle">
                                    <i class="fas fa-calendar-alt me-1"></i> Planifiée
                                </span>
                            @elseif($feuille->etat === 'EN_COURS')
                                <span class="border badge bg-warning-subtle text-warning border-warning-subtle">
                                    <i class="fas fa-truck-moving me-1"></i> En cours
                                </span>
                            @elseif($feuille->etat === 'TERMINER')
                                <span class="border badge bg-success-subtle text-success border-success-subtle">
                                    <i class="fas fa-check-circle me-1"></i> Terminée
                                </span>
                            @else
                                <span class="border badge bg-light text-muted">
                                    {{ $feuille->etat }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    {{-- Date --}}
                    <div class="mb-2 row">
                        <div class="col-5 text-muted small">Date du trajet :</div>
                        <div class="col-7 fw-semibold">
                            {{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}
                        </div>
                    </div>

                    {{-- Bureaux --}}
                    <div class="mb-2 row">
                        <div class="col-5 text-muted small">Bureau départ :</div>
                        <div class="col-7 fw-semibold">
                            {{ optional($feuille->bureauDepart)->nom ?? '-' }}
                        </div>
                    </div>
                    <div class="mb-2 row">
                        <div class="col-5 text-muted small">Bureau arrivée :</div>
                        <div class="col-7 fw-semibold">
                            {{ optional($feuille->bureauArrivee)->nom ?? '-' }}
                        </div>
                    </div>

                    {{-- Contenu / remarques --}}
                    <div class="mb-2 row">
                        <div class="col-5 text-muted small">Contenu / remarques :</div>
                        <div class="col-7 fw-semibold">
                            {{ $feuille->contenu ?: 'Aucune remarque renseignée.' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Colonne droite : résumé colis --}}
        <div class="col-lg-7">
            <div class="border-0 shadow card h-100">
                <div class="bg-white border-0 card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                 style="width: 40px; height: 40px; background: rgba(52, 152, 219, 0.12);">
                                <i class="fas fa-boxes text-primary"></i>
                            </div>
                            <div>
                                <h2 class="mb-0 h6">Colis de la feuille</h2>
                                <small class="text-muted">
                                    {{ $feuille->colis->count() }} colis associé(s) à ce trajet.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-0 card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Référence colis</th>
                                    <th>Contenu</th>
                                    <th class="text-nowrap">Poids</th>
                                    <th class="text-nowrap">Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feuille->colis as $c)
                                    <tr>
                                        <td class="fw-semibold">
                                            <span class="border badge bg-light text-dark">
                                                {{ $c->reference }}
                                            </span>
                                        </td>
                                        <td>{{ $c->contenu }}</td>
                                        <td>{{ $c->poids }} kg</td>
                                        <td>
                                            @if($c->statuCourant === 'LIVRE')
                                                <span class="border badge bg-success-subtle text-success border-success-subtle">
                                                    <i class="fas fa-check me-1"></i> Livré
                                                </span>
                                            @elseif($c->statuCourant === 'EN_TRANSIT')
                                                <span class="border badge bg-warning-subtle text-warning border-warning-subtle">
                                                    <i class="fas fa-shipping-fast me-1"></i> En transit
                                                </span>
                                            @elseif($c->statuCourant === 'EN_ATTENTE')
                                                <span class="border badge bg-secondary-subtle text-secondary border-secondary-subtle">
                                                    <i class="fas fa-clock me-1"></i> En attente
                                                </span>
                                            @else
                                                <span class="border badge bg-light text-muted">
                                                    {{ $c->statuCourant ?? '-' }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-3 text-center text-muted small">
                                            Aucun colis dans cette feuille de route.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </div>



</div>
@endsection
