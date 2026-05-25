@extends('layouts.directeur')

@section('title', 'Liste des bureaux')

@section('content')
<div class="px-4 container-fluid">

    {{-- En-tête --}}
    <div class="mt-4 mb-3 d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1 h3">Liste des bureaux</h1>
            <p class="mb-0 text-muted small">
                Vue d’ensemble des bureaux du réseau, avec leur statut et zone tarifaire associée.
            </p>
        </div>

        <a href="{{ route('directeur.bureaux.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i>
            Nouveau bureau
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
                            <th>Région</th>
                            <th>Département</th>
                            <th>Code interne</th>
                            <th class="text-center">Actif</th>
                            <th>Zone tarifaire</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bureaux as $bureau)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $bureau->nom }}
                                </td>
                                <td>{{ optional(optional($bureau->departement)->region)->nom ?? '-' }}</td>
                                <td>{{ optional($bureau->departement)->nom ?? '-' }}</td>
                                <td><span class="border badge bg-light text-dark">{{ $bureau->codeInterne }}</span></td>
                                <td class="text-center">
                                    @if($bureau->actif)
                                        <span class="border badge bg-success-subtle text-success border-success-subtle">
                                            <i class="fas fa-check-circle me-1"></i> Actif
                                        </span>
                                    @else
                                        <span class="border badge bg-secondary-subtle text-secondary border-secondary-subtle">
                                            <i class="fas fa-pause-circle me-1"></i> Inactif
                                        </span>
                                    @endif
                                </td>
                                <td>{{ optional($bureau->tarifZone)->nomZone ?? '-' }}</td>
                                <td class="text-end">
                                    <div class="gap-2 d-inline-flex align-items-center">

                                        {{-- Détails --}}
                                        <a href="{{ route('directeur.bureaux.show', $bureau) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Voir les détails">
                                            <i class="fas fa-eye fa-fw"></i>
                                        </a>

                                        {{-- Modifier --}}
                                        <a href="{{ route('directeur.bureaux.edit', $bureau) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Modifier ce bureau">
                                            <i class="fas fa-edit fa-fw"></i>
                                        </a>

                                        {{-- Supprimer --}}
                                        <form action="{{ route('directeur.bureaux.destroy', $bureau) }}"
                                              method="POST"
                                              onsubmit="return confirm('Supprimer ce bureau ?');"
                                              class="p-0 m-0 d-inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer ce bureau">
                                                <i class="fas fa-trash-alt fa-fw"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-muted">
                                    Aucun bureau pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="p-3">
                {{ $bureaux->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
