@extends('layouts.directeur')

@section('title', 'Liste des livreurs')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Liste des livreurs</h1>
            <p class="mb-0 text-muted small">
                Vue d’ensemble des livreurs et de leurs zones de couverture.
            </p>
        </div>

        <a href="{{ route('directeur.livreur.create') }}" class="btn btn-primary">
            <i class="fas fa-motorcycle me-1"></i>
            Nouveau livreur
        </a>
    </div>

    {{-- Message succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <div class="mb-4 border-0 shadow-sm card">
        <div class="p-0 card-body">
            <div class="table-responsive">
                <table class="table mb-0 align-middle table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Zone couverte</th>
                            <th>Type véhicule</th>
                            <th>Capacité max (kg)</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($livreur as $liv)
                            <tr>
                                <td class="fw-semibold">{{ $liv->user->nom }}</td>
                                <td>{{ $liv->user->prenom }}</td>
                                <td>{{ $liv->user->email }}</td>
                                <td>{{ $liv->zone_couvert }}</td>
                                <td>{{ $liv->typeVehicule }}</td>
                                <td>
                                    <span class="border badge bg-light text-dark">
                                        {{ $liv->capaciteMax }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="gap-2 d-inline-flex align-items-center">

                                        {{-- Détails --}}
                                        <a href="{{ route('directeur.livreur.show', $liv) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Voir les détails">
                                            <i class="fas fa-eye fa-fw"></i>
                                        </a>

                                        {{-- Modifier --}}
                                        <a href="{{ route('directeur.livreur.edit', $liv) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Modifier ce livreur">
                                            <i class="fas fa-edit fa-fw"></i>
                                        </a>

                                        {{-- Supprimer --}}
                                        <form action="{{ route('directeur.livreur.destroy', $liv) }}"
                                              method="POST"
                                              class="p-0 m-0 d-inline-block"
                                              onsubmit="return confirm('Supprimer ce livreur ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer ce livreur">
                                                <i class="fas fa-trash-alt fa-fw"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-muted">
                                    Aucun livreur pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-3 d-flex justify-content-center">
                {{ $livreur->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
