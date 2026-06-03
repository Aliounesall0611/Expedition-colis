@extends('layouts.convoyeur')

@section('title', 'Incident signalé')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm text-center p-5">
                <div class="mb-4">
                    <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center mx-auto"
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-danger mb-3">Incident signalé</h3>
                <p class="text-muted mb-4">
                    Votre signalement a bien été enregistré. La direction va prendre les mesures nécessaires.
                </p>
                <div class="alert alert-light border">
                    <strong>Feuille concernée :</strong> {{ $feuille->reference }}<br>
                    <strong>Motif :</strong> {{ $motif }}
                </div>
                <a href="{{ route('convoyeur.feuilles.index') }}" class="btn" style="background: #ffd078; color: #2c1a0a;">
                    <i class="fas fa-arrow-left me-2"></i>Retour à mes feuilles
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
