@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-primary text-white py-4 rounded-top-4">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="bi bi-envelope-check fs-3 me-3"></i>
                        <h1 class="h4 mb-0 fw-bold">{{ __('Vérifiez votre adresse email') }}</h1>
                    </div>
                </div>

                <div class="card-body p-5">
                    @if (session('resent'))
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                            <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                            <div>
                                {{ __('Un nouveau lien de vérification a été envoyé à votre adresse email.') }}
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="text-center mb-4">
                        <div class="mb-4">
                            <i class="bi bi-envelope-exclamation text-primary display-1"></i>
                        </div>
                        
                        <p class="lead text-muted mb-4">
                            {{ __('Avant de continuer, veuillez vérifier votre boîte email pour le lien de vérification.') }}
                        </p>
                        
                        <div class="alert alert-info bg-light border rounded-3 mb-4">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-info-circle text-info me-2 mt-1"></i>
                                <p class="mb-0">{{ __("Si vous n'avez pas reçu l'email") }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-3">
                        <form method="POST" action="{{ route('verification.resend') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold rounded-3">
                                <i class="bi bi-send-check me-2"></i>
                                {{ __('Cliquez ici pour en demander un autre') }}
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-3">
                                <i class="bi bi-house-door me-2"></i>
                                {{ __('Retour à l\'accueil') }}
                            </a>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top text-center">
                        <p class="text-muted small mb-2">{{ __('Vous rencontrez des problèmes ?') }}</p>
                        <a href="{{ route('contact') }}" class="text-decoration-none link-primary">
                            <i class="bi bi-headset me-1"></i>
                            {{ __('Contactez le support') }}
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted small">
                    <i class="bi bi-shield-check me-1"></i>
                    {{ __('La vérification email protège votre compte et garantit votre sécurité.') }}
                </p>
            </div>
        </div>
    </div>
</div>


@endsection