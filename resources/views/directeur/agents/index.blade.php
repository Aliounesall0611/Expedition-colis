@extends('layouts.directeur')

@section('title', 'Liste des agents')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Liste des agents</h1>
            <p class="mb-0 text-muted small">
                Vue d’ensemble des agents et de leur bureau d’affectation.
            </p>
        </div>

        <a href="{{ route('directeur.agents.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-1"></i>
            Nouvel agent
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

    <div class="mb-4 border-0 shadow card">
        <div class="p-0 card-body">
            <div class="table-responsive">
                <table class="table mb-0 align-middle table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Matricule</th>
                            <th>Bureau affecté</th>
                            <th>Code interne bureau</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agents as $agent)
                            <tr>
                                <td class="fw-semibold">{{ $agent->user->nom }}</td>
                                <td>{{ $agent->user->prenom }}</td>
                                <td>{{ $agent->user->email }}</td>
                                <td>
                                    <span class="border badge bg-light text-dark">
                                        {{ $agent->matricule }}
                                    </span>
                                </td>
                                <td>{{ $agent->bureau->nom ?? '-' }}</td>
                                <td>{{ $agent->bureau->codeInterne ?? '-' }}</td>
                                <td class="text-end">
                                    <div class="gap-2 d-inline-flex align-items-center">

                                        {{-- Détails --}}
                                        <a href="{{ route('directeur.agents.show', $agent) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Voir les détails">
                                            <i class="fas fa-eye fa-fw"></i>
                                        </a>

                                        {{-- Modifier --}}
                                        <a href="{{ route('directeur.agents.edit', $agent) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Modifier cet agent">
                                            <i class="fas fa-edit fa-fw"></i>
                                        </a>

                                        {{-- Supprimer --}}
                                        <form action="{{ route('directeur.agents.destroy', $agent) }}"
                                              method="POST"
                                              class="p-0 m-0 d-inline-block"
                                              onsubmit="return confirm('Supprimer cet agent ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer cet agent">
                                                <i class="fas fa-trash-alt fa-fw"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-muted">
                                    Aucun agent pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-3">
                {{ $agents->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
