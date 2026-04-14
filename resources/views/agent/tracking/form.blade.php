@extends('layouts.agent')

@section('title', 'Tracking colis')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Traquer un colis</h1>

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('agent.tracking.rechercher') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="reference" class="form-label">Référence du colis</label>
                    <input type="text" name="reference" id="reference"
                           class="form-control @error('reference') is-invalid @enderror"
                           value="{{ old('reference') }}" required>
                    @error('reference')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Rechercher
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
