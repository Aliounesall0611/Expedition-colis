@extends('layouts.livreur')

@section('title', 'Mes statistiques')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Mes statistiques</h1>

    <form method="GET" class="mt-3 mb-3 d-flex">
        <label class="me-2">Période :</label>
        <select name="periode" class="w-auto form-select me-2" onchange="this.form.submit()">
            <option value="jour" {{ $periode === 'jour' ? 'selected' : '' }}>Aujourd'hui</option>
            <option value="semaine" {{ $periode === 'semaine' ? 'selected' : '' }}>Cette semaine</option>
            <option value="mois" {{ $periode === 'mois' ? 'selected' : '' }}>Ce mois-ci</option>
        </select>
        <span class="align-self-center">du {{ $start }} au {{ $end }}</span>
    </form>

    <div class="row">
        <div class="mb-3 col-md-3">
            <div class="text-white card bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Livraisons totales</h5>
                    <p class="card-text display-6">{{ $total }}</p>
                </div>
            </div>
        </div>

        <div class="mb-3 col-md-3">
            <div class="text-white card bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Livraisons réussies</h5>
                    <p class="card-text display-6">{{ $livrees }}</p>
                    <small>Taux de succès : {{ $tauxSucces }} %</small>
                </div>
            </div>
        </div>

        <div class="mb-3 col-md-3">
            <div class="text-white card bg-danger h-100">
                <div class="card-body">
                    <h5 class="card-title">Échecs</h5>
                    <p class="card-text display-6">{{ $echecs }}</p>
                </div>
            </div>
        </div>

        <div class="mb-3 col-md-3">
            <div class="text-white card bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title">Total encaissé </h5>
                    <p class="card-text display-6">
                        {{ number_format($totalEncaisse, 0, ',', ' ') }} F CFA
                    </p>
                    <small>Livraisons payées : {{ $codLivreesPayees }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
