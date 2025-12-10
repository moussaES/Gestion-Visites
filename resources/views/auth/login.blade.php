@extends('layouts.auth')

@section('title', 'Connexion')

@section('content')
<div class="relative flex h-auto min-h-screen w-full flex-col bg-background-light dark:bg-background-dark overflow-x-hidden">
    <div class="layout-container flex h-full grow flex-col">
        <div class="flex flex-1 items-center justify-center p-4 sm:p-6 lg:p-8">
            <div class="flex w-full max-w-md flex-col items-center justify-center gap-6 rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-6 shadow-sm sm:p-8">
                <!-- Logo -->
                <div class="flex flex-col items-center gap-3">
                    <div class="w-16 h-16 bg-primary rounded-xl flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-4xl">business</span>
                    </div>
                    <div class="text-center">
                        <h1 class="text-2xl font-black text-gray-900 dark:text-white">Gestion des Visites</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Connectez-vous à votre compte</p>
                    </div>
                </div>

                <!-- Error Messages -->
                @if($errors->any())
                    <div class="w-full bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-red-600 dark:text-red-400">error</span>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-red-800 dark:text-red-400">Erreur de connexion</p>
                                <ul class="mt-2 space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li class="text-sm text-red-700 dark:text-red-400">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('status'))
                    <div class="w-full bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-green-600 dark:text-green-400">check_circle</span>
                            <p class="text-sm text-green-800 dark:text-green-400">{{ session('status') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="w-full space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Adresse Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-gray-400">email</span>
                            </div>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   value="{{ old('email') }}"
                                   required 
                                   autofocus
                                   autocomplete="email"
                                   class="form-input block w-full pl-10 rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary focus:ring-primary"
                                   placeholder="votreemail@example.com">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Mot de passe
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="material-symbols-outlined text-gray-400">lock</span>
                            </div>
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   required
                                   autocomplete="current-password"
                                   class="form-input block w-full pl-10 rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:border-primary focus:ring-primary"
                                   placeholder="••••••••">
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" 
                                   name="remember" 
                                   id="remember" 
                                   {{ old('remember') ? 'checked' : '' }}
                                   class="rounded border-gray-300 dark:border-gray-700 text-primary focus:ring-primary">
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">Se souvenir de moi</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" 
                               class="text-sm font-medium text-primary hover:text-primary/80">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors font-bold">
                        <span class="material-symbols-outlined">login</span>
                        Se connecter
                    </button>
                </form>

                <!-- Register Link -->
                @if (Route::has('register'))
                    <div class="w-full text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Pas encore de compte ?
                            <a href="{{ route('register') }}" 
                               class="font-medium text-primary hover:text-primary/80">
                                Créer un compte
                            </a>
                        </p>
                    </div>
                @endif

               
            </div>
        </div>
    </div>
</div>
@endsection