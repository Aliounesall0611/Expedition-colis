@extends('layouts.agent')

@section('title', 'Retrait de colis')

@section('content')
<div class="px-4 container-fluid">
    <h1 class="mt-4">Retrait de colis au guichet</h1>

    @if(session('error'))
        <div class="mt-3 alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="mt-3 card">
        <div class="card-body">
            <form action="{{ route('agent.colis.retrait.rechercher') }}" method="POST">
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
