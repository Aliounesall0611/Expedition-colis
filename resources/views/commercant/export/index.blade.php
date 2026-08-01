{{-- resources/views/commercant/export/index.blade.php --}}
@extends('commercant.layouts.app')

@section('title', 'Exporter mes données - YONEMAKO')

@section('content')
<div class="container-fluid px-0">

    {{-- En-tête --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #2c1a0a 0%, #4a2c14 50%, #ffd078 100%);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-4">
                            <i class="fas fa-file-export fa-2x text-white"></i>
                        </div>
                        <div class="text-white">
                            <h1 class="h3 mb-1 fw-bold">Exporter mes données</h1>
                            <p class="mb-0 opacity-75">
                                <i class="fas fa-info-circle me-1"></i>
                                Téléchargez vos données dans différents formats
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Export Colis --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle p-4 d-inline-block mb-3" style="background: rgba(255, 208, 120, 0.15);">
                        <i class="fas fa-boxes fa-3x" style="color: #ffd078;"></i>
                    </div>
                    <h5 class="fw-bold">Mes colis</h5>
                    <p class="text-muted small">Exportez la liste complète de vos colis</p>

                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('commercant.exports.colis.excel') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-file-excel me-2"></i>
                            Excel (.xlsx)
                        </a>
                        <a href="{{ route('commercant.exports.colis.csv') }}" class="btn btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                            <i class="fas fa-file-csv me-2"></i>
                            CSV (.csv)
                        </a>
                        <a href="{{ route('commercant.exports.colis.html') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-file-code me-2"></i>
                            HTML (.html)
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Export Transactions --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle p-4 d-inline-block mb-3" style="background: rgba(255, 208, 120, 0.15);">
                        <i class="fas fa-exchange-alt fa-3x" style="color: #ffd078;"></i>
                    </div>
                    <h5 class="fw-bold">Mes transactions</h5>
                    <p class="text-muted small">Exportez l'historique de vos transactions</p>

                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('commercant.exports.transactions.excel') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-file-excel me-2"></i>
                            Excel (.xlsx)
                        </a>
                        <a href="{{ route('commercant.exports.transactions.csv') }}" class="btn btn-outline-primary" style="border-color: #ffd078; color: #b8860b;">
                            <i class="fas fa-file-csv me-2"></i>
                            CSV (.csv)
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Export Statistiques --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle p-4 d-inline-block mb-3" style="background: rgba(255, 208, 120, 0.15);">
                        <i class="fas fa-chart-bar fa-3x" style="color: #ffd078;"></i>
                    </div>
                    <h5 class="fw-bold">Statistiques</h5>
                    <p class="text-muted small">Exportez vos statistiques d'activité</p>

                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('commercant.exports.statistiques.pdf') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-file-pdf me-2"></i>
                            PDF (.pdf)
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Export API --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle p-4 d-inline-block mb-3" style="background: rgba(255, 208, 120, 0.15);">
                        <i class="fas fa-code fa-3x" style="color: #ffd078;"></i>
                    </div>
                    <h5 class="fw-bold">API</h5>
                    <p class="text-muted small">Accédez à vos données via l'API</p>

                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('commercant.api.keys') }}" class="btn btn-primary" style="background: #ffd078; border: none; color: #2c1a0a;">
                            <i class="fas fa-key me-2"></i>
                            Gérer les clés API
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations supplémentaires --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-info" style="background: #fff8f0; border-left: 4px solid #ffd078 !important;">
                        <h6 class="fw-bold" style="color: #b8860b;">
                            <i class="fas fa-info-circle me-2" style="color: #ffd078;"></i>
                            Informations
                        </h6>
                        <ul class="mb-0 text-muted small">
                            <li>Les exports sont générés en temps réel avec les dernières données</li>
                            <li>Le format Excel (.xlsx) est recommandé pour une lecture facilitée</li>
                            <li>Le format CSV est compatible avec la plupart des logiciels de tableur</li>
                            <li>Les exports sont disponibles uniquement pour les comptes Premium</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
