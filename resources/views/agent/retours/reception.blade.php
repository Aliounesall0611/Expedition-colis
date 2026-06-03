@extends('layouts.agent')

@section('title', 'Réception des retours')

@section('content')
<div class="px-4 py-4 container-fluid">

    {{-- En-tête --}}
    <div class="mb-4 row">
        <div class="col-12">
            <div class="border-0 shadow-sm card" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="p-4 card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-3 bg-white bg-opacity-25 rounded-circle me-4">
                            <i class="text-white fas fa-undo-alt fa-2x"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="mb-1 h3 fw-bold">Réception des retours</h1>
                            <p class="mb-0 opacity-75">
                                Colis retournés arrivés au bureau d'origine
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="border-0 shadow-sm card">
                <div class="pt-4 bg-white border-0 card-header">
                    <h6 class="mb-0 text-uppercase" style="color: #b8860b;">
                        <i class="fas fa-list-ul me-2"></i>Colis retournés à réceptionner
                    </h6>
                </div>
                <div class="p-0 card-body">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Référence</th>
                                    <th>Destinataire original</th>
                                    <th>Bureau de retour</th>
                                    <th>Date retour</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($retours as $colis)
                                <tr>
                                    <td class="fw-semibold">{{ $colis->reference }}</td>
                                    <td>{{ $colis->destinataire_prenom }} {{ $colis->destinataire_nom }}</td>
                                    <td>{{ optional($colis->bureauDestinataire)->nom }}</td>
                                    <td>{{ $colis->dateRetourInitie?->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-info">En attente de réception</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('agent.colis.confirmer-reception-retour', $colis) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-check-circle me-1"></i>Réceptionner
                                            </button>
                                        </form>
                                    </td>
                                </td>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-muted">
                                        Aucun colis retourné à réceptionner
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
