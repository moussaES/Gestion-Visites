@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-primary text-white py-4 rounded-top-4">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bi bi-key fs-3 me-3"></i>
                        <h1 class="h4 mb-0 fw-bold">{{ __('Réinitialiser le mot de passe') }}</h1>
                    </div>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                <i class="bi bi-envelope me-2"></i>{{ __('Adresse Email') }}
                            </label>
                            <input id="email" type="email" 
                                   class="form-control form-control-lg py-3 @error('email') is-invalid @enderror" 
                                   name="email" value="{{ $email ?? old('email') }}" 
                                   required autocomplete="email" autofocus
                                   placeholder="exemple@email.com">
                            @error('email')
                                <div class="invalid-feedback d-flex align-items-center">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">
                                <i class="bi bi-lock me-2"></i>{{ __('Nouveau mot de passe') }}
                            </label>
                            <input id="password" type="password" 
                                   class="form-control form-control-lg py-3 @error('password') is-invalid @enderror" 
                                   name="password" required autocomplete="new-password"
                                   placeholder="Entrez votre nouveau mot de passe">
                            @error('password')
                                <div class="invalid-feedback d-flex align-items-center">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                            <div class="form-text mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                {{ __('Minimum 8 caractères avec des chiffres et lettres.') }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold">
                                <i class="bi bi-lock-fill me-2"></i>{{ __('Confirmer le mot de passe') }}
                            </label>
                            <input id="password-confirm" type="password" 
                                   class="form-control form-control-lg py-3" 
                                   name="password_confirmation" required autocomplete="new-password"
                                   placeholder="Confirmez votre nouveau mot de passe">
                        </div>

                        <div class="d-grid gap-3 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold rounded-3">
                                <i class="bi bi-arrow-clockwise me-2"></i>
                                {{ __('Réinitialiser le mot de passe') }}
                            </button>
                            
                            <div class="text-center mt-3">
                                <a href="{{ route('login') }}" class="btn btn-outline-secondary rounded-3">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    {{ __('Retour à la connexion') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted small">
                    <i class="bi bi-shield-lock me-1"></i>
                    {{ __('Votre sécurité est notre priorité. Utilisez un mot de passe fort et unique.') }}
                </p>
            </div>
        </div>
    </div>
</div>


@endsection