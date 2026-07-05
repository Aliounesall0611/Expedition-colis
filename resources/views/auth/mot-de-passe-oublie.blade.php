@extends('layouts.public')

@section('title', 'Mot de passe oublié')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="border-0 shadow-lg card">
                <div class="pt-4 bg-transparent border-0 card-header">
                    <h4 class="mb-0" style="color: #b8860b;">
                        <i class="fas fa-key me-2" style="color: #ffd078;"></i>
                        Mot de passe oublié
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <p class="mb-4 text-muted">
                        Entrez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.
                    </p>

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-4">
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
                                       placeholder="exemple@email.com"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="gap-2 d-grid">
                            <button type="submit" class="btn btn-warning btn-lg" style="background: #ffd078; color: #2c1a0a; border: none;">
                                <i class="fas fa-paper-plane me-2"></i>Envoyer le lien
                            </button>
                        </div>

                        <div class="mt-4 text-center">
                            <a href="{{ route('login') }}" class="text-decoration-none" style="color: #b8860b;">
                                <i class="fas fa-arrow-left me-1"></i>Retour à la connexion
                            </a>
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
