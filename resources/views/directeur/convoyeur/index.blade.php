@extends('layouts.directeur')

@section('title', 'Liste des convoyeurs')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Liste des convoyeurs</h1>
            <p class="mb-0 text-muted small">
                Vue d’ensemble des convoyeurs et de leurs informations de conduite.
            </p>
        </div>

        <a href="{{ route('directeur.convoyeurs.create') }}" class="btn btn-primary">
            <i class="fas fa-truck-moving me-1"></i>
            Nouveau convoyeur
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
                            <th>Numéro permis</th>
                            <th>Expiration permis</th>
                            <th>Type véhicule</th>
                            <th>Immatriculation</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($convoyeurs as $convoyeur)
                            <tr>
                                <td class="fw-semibold">{{ $convoyeur->user->nom }}</td>
                                <td>{{ $convoyeur->user->prenom }}</td>
                                <td>{{ $convoyeur->user->email }}</td>
                                <td>
                                    <span class="border badge bg-light text-dark">
                                        {{ $convoyeur->matricule }}
                                    </span>
                                </td>
                                <td>{{ $convoyeur->num_permis }}</td>
                                <td>{{ $convoyeur->exp_permis }}</td>
                                <td>{{ $convoyeur->typeVehicule }}</td>
                                <td>{{ $convoyeur->immatriculation }}</td>
                                <td class="text-end">
                                    <div class="gap-2 d-inline-flex align-items-center">

                                        {{-- Détails --}}
                                        <a href="{{ route('directeur.convoyeurs.show', $convoyeur) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Voir les détails">
                                            <i class="fas fa-eye fa-fw"></i>
                                        </a>

                                        {{-- Modifier --}}
                                        <a href="{{ route('directeur.convoyeurs.edit', $convoyeur) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Modifier ce convoyeur">
                                            <i class="fas fa-edit fa-fw"></i>
                                        </a>

                                        {{-- Supprimer --}}
                                        <form action="{{ route('directeur.convoyeurs.destroy', $convoyeur) }}"
                                              method="POST"
                                              class="p-0 m-0 d-inline-block"
                                              onsubmit="return confirm('Supprimer ce convoyeur ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer ce convoyeur">
                                                <i class="fas fa-trash-alt fa-fw"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-4 text-center text-muted">
                                    Aucun convoyeur pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-3">
                {{ $convoyeurs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
