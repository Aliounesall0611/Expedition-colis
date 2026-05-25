@extends('layouts.convoyeur')

@section('title', 'Mes feuilles de route')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1 h3">
                Mes feuilles de route
            </h1>
            <p class="mb-0 text-muted small">
                Suivi de l’ensemble de tes trajets planifiés, en cours et terminés.
            </p>
        </div>
    </div>

    @if($feuilles->isEmpty())
        <div class="border-0 shadow-sm alert alert-info">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 36px; height: 36px; background: rgba(52, 152, 219, 0.12);">
                    <i class="fas fa-info-circle text-primary"></i>
                </div>
                <div>
                    <strong>Aucune feuille de route trouvée.</strong>
                    <div class="small text-muted">
                        Dès qu’une feuille te sera affectée, elle apparaîtra automatiquement ici.
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="mb-4 border-0 shadow-sm card">
            <div class="bg-white border-0 card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 38px; height: 38px; background: rgba(0, 0, 0, 0.04);">
                            <i class="fas fa-road text-secondary"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 h6">Liste de mes feuilles de route</h2>
                            <small class="text-muted">
                                {{ $feuilles->count() }} feuille(s) de route assignée(s).
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-0 card-body">
                <div class="mt-3 table-responsive">
                    <table id="datatablesSimple" class="table mb-0 align-middle table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="text-nowrap">Référence</th>
                                <th class="text-nowrap">Bureau départ</th>
                                <th class="text-nowrap">Bureau arrivée</th>
                                <th class="text-nowrap">Date</th>
                                <th class="text-nowrap">État</th>
                                <th class="text-center text-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feuilles as $feuille)
                                <tr>
                                    <td class="fw-semibold">
                                        <span class="border badge bg-light text-dark">
                                            {{ $feuille->reference }}
                                        </span>
                                    </td>
                                    <td>{{ $feuille->bureauDepart->nom ?? '-' }}</td>
                                    <td>{{ $feuille->bureauArrivee->nom ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($feuille->date)->format('d/m/Y') }}</td>
                                    <td>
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
                                    </td>
                                    <td class="text-center">
                                        {{-- Détail --}}
                                        <a href="{{ route('convoyeur.feuilles.show', $feuille) }}"
                                           class="btn btn-sm btn-outline-primary me-1"
                                           title="Voir les détails">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- Démarrer / terminer selon l'état --}}
                                        @if($feuille->etat === 'PANIFIER')
                                            <form action="{{ route('convoyeur.feuilles.demarrer', $feuille) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-sm btn-success"
                                                        title="Démarrer la feuille de route">
                                                    <i class="fas fa-play"></i>
                                                </button>
                                            </form>
                                        @elseif($feuille->etat === 'EN_COURS')
                                            <form action="{{ route('convoyeur.feuilles.terminer', $feuille) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-sm btn-warning"
                                                        title="Terminer la feuille de route">
                                                    <i class="fas fa-flag-checkered"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
