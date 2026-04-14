@extends('layouts.livreur')

@section('title', 'Recherche Un colis')

@section('content')
<div class="container">
    <h1>Recherche de colis</h1>

    @if(session('error'))
        <div class="mt-3 alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('livreur.colis.rechercher') }}" method="GET" class="mt-3">
        <div class="mb-3">
            <label for="reference" class="form-label">Référence colis</label>
            <input type="text" name="reference" id="reference" class="form-control" value="{{ old('reference') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>
</div>
@endsection
