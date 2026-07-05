@extends('layouts.public')

@section('title', 'Réinitialiser le mot de passe')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="border-0 shadow-lg card">
                <div class="pt-4 bg-transparent border-0 card-header">
                    <h4 class="mb-0" style="color: #b8860b;">
                        <i class="fas fa-lock me-2" style="color: #ffd078;"></i>
                        Réinitialiser le mot de passe
                    </h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Adresse email</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border-color: #ffd078;">
                                    <i class="fas fa-envelope" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Nouveau mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border-color: #ffd078;">
                                    <i class="fas fa-lock" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Minimum 8 caractères</small>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-bold">Confirmer le mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: #ffd078; border-color: #ffd078;">
                                    <i class="fas fa-check-circle" style="color: #2c1a0a;"></i>
                                </span>
                                <input type="password"
                                       class="form-control"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required>
                            </div>
                        </div>

                        <div class="gap-2 d-grid">
                            <button type="submit" class="btn btn-warning btn-lg" style="background: #ffd078; color: #2c1a0a; border: none;">
                                <i class="fas fa-save me-2"></i>Réinitialiser le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 12px !important;
        transition: all 0.3s ease;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(255, 208, 120, 0.3) !important;
    }
    .form-control:focus {
        border-color: #ffd078;
        box-shadow: 0 0 0 0.2rem rgba(255, 208, 120, 0.25);
    }
</style>
@endpush
