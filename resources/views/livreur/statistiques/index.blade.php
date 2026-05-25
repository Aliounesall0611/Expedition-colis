@extends('layouts.livreur')

@section('title', 'Statistiques')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Statistiques des livraisons ({{ $periode }})</h1>

    <div class="row mt-3">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body">
                    <h5>Total livraisons</h5>
                    <p class="fs-4">{{ $total }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body">
                    <h5>Livrées</h5>
                    <p class="fs-4">{{ $livrees }}</p>
                    <p class="mb-0">Taux succès : {{ $tauxSucces }} %</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-danger">
                <div class="card-body">
                    <h5>En échec</h5>
                    <p class="fs-4">{{ $echecs }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body">
                    <h5>Montant encaissé</h5>
                    <p class="fs-4">{{ number_format($totalEncaisse, 0, ',', ' ') }} F CFA</p>
                    <p class="mb-0">Livraisons COD payées : {{ $codLivreesPayees }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
