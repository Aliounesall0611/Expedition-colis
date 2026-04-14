@extends('layouts.directeur')

@section('title', 'Dashboard')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Dashboard</h1>
    <ol class="mb-4 breadcrumb">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>

    {{-- Cartes --}}
    <div class="row">
        {{-- tu peux garder tes 4 cards ici, adaptées à tes stats --}}
        {{-- ... code des cards que tu avais déjà ... --}}
    </div>

    {{-- Graphiques --}}
    <div class="row">
        <div class="col-xl-6">
            <div class="mb-4 card">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i>
                    Area Chart Example
                </div>
                <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="mb-4 card">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Bar Chart Example
                </div>
                <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
            </div>
        </div>
    </div>

    {{-- Table DataTable si tu veux la garder pour un listing --}}
    {{-- ... ton tableau existant ou remplacé plus tard par les colis / bureaux ... --}}
</div>
@endsection
