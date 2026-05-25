@extends('layouts.directeur')

@section('title', 'Zones tarifaires')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1 h3">Zones tarifaires</h1>
            <p class="mb-0 text-muted small">
                Gère les zones utilisées pour appliquer les tarifs de livraison par périmètre géographique.
            </p>
        </div>
        <a href="{{ route('directeur.tarifs.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>
            Nouvelle zone
        </a>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="mt-2 alert alert-success">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Carte liste des zones --}}
    <div class="mb-4 border-0 shadow card">
        <div class="bg-white border-0 card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                         style="width: 40px; height: 40px; background: rgba(52, 152, 219, 0.08);">
                        <i class="fas fa-map-marked-alt text-primary"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 h6">Liste des zones</h2>
                        <small class="text-muted">
                            Consulte, modifie ou supprime les zones tarifaires existantes.
                        </small>
                    </div>
                </div>
                {{-- Placeholder éventuel pour futur filtre/search --}}
            </div>
        </div>

        <div class="pt-0 card-body">
            <div class="mt-3 table-responsive">
                <table class="table mb-0 align-middle table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 25%;">Zone</th>
                            <th style="width: 45%;">Description</th>
                            <th class="text-center" style="width: 30%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($zones as $zone)
                            <tr>
                                {{-- Nom de la zone + petit badge ID --}}
                                <td>
                                    <div class="fw-semibold">{{ $zone->nomZone }}</div>
                                    <div class="text-muted small">
                                        ID #{{ $zone->id }}
                                    </div>
                                </td>

                                {{-- Description tronquée --}}
                                <td>
                                    @if($zone->description)
                                        <span class="text-muted small d-block text-truncate" style="max-width: 450px;">
                                            {{ $zone->description }}
                                        </span>
                                    @else
                                        <span class="text-muted small fst-italic">Aucune description renseignée</span>
                                    @endif
                                </td>

                                {{-- Actions avec icônes --}}
                                <td class="text-center">
                                    <div class="gap-2 d-flex justify-content-center">

                                        {{-- Détails de la zone --}}
                                        <a href="{{ route('directeur.tarifs.show', $zone->id) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Détails de la zone">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        {{-- Modifier la zone --}}
                                        <a href="{{ route('directeur.tarifs.edit', $zone->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Modifier la zone">
                                            <i class="fas fa-pen-to-square"></i>
                                        </a>

                                        {{-- Ajouter des règles tarifaires --}}
                                        <a href="{{ route('directeur.tarifs.regles.create', $zone->id) }}"
                                           class="btn btn-sm btn-outline-success"
                                           title="Ajouter une règle tarifaire">
                                            <i class="fas fa-plus-circle"></i>
                                        </a>

                                        {{-- Supprimer la zone --}}
                                        <form action="{{ route('directeur.tarifs.destroy', $zone->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Supprimer cette zone et toutes ses règles associées ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Supprimer la zone">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Aucune zone tarifaire pour le moment.
                                    <a href="{{ route('directeur.tarifs.create') }}">Créer une première zone</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(method_exists($zones, 'links'))
                <div class="mt-3">
                    {{ $zones->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
