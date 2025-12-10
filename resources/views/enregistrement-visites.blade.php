@extends('layouts.app')

@section('title', 'Enregistrement des Visites')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Page Heading -->
    <header class="mb-8">
        <h1 class="text-gray-900 dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">
            Enregistrement d'une Visite
        </h1>
        <p class="text-gray-500 dark:text-gray-400 text-base font-normal leading-normal mt-1">
            Enregistrez l'arrivée d'un visiteur
        </p>
    </header>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-green-600 dark:text-green-400">check_circle</span>
                <p class="text-green-800 dark:text-green-400 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-800 p-8">
        <form method="POST" action="{{ route('visites.store') }}" class="space-y-6">
            @csrf

            <!-- Client Selection -->
            <div>
                <label for="client_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Client <span class="text-red-500">*</span>
                </label>
                <select name="client_id" id="client_id" required
                        class="form-select w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:border-primary focus:ring-primary">
                    <option value="">Sélectionnez un client</option>
                    @foreach(\App\Models\Client::orderBy('nom')->get() as $client)
                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->prenom }} {{ $client->nom }} - {{ $client->entreprise ?? 'Particulier' }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Motif -->
            <div>
                <label for="motif" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Motif de la visite <span class="text-red-500">*</span>
                </label>
                <input type="text" name="motif" id="motif" value="{{ old('motif') }}" required
                       placeholder="Ex: Réunion, Livraison, Rendez-vous..."
                       class="form-input w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:border-primary focus:ring-primary">
                @error('motif')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Personne Rencontrée -->
            <div>
                <label for="personne_rencontree" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Personne à rencontrer <span class="text-red-500">*</span>
                </label>
                <input type="text" name="personne_rencontree" id="personne_rencontree" value="{{ old('personne_rencontree') }}" required
                       placeholder="Ex: Jean Dupont, Service Commercial..."
                       class="form-input w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:border-primary focus:ring-primary">
                @error('personne_rencontree')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

           

            <!-- Info Box -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex gap-3">
                    <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">info</span>
                    <div>
                        <p class="text-sm font-medium text-blue-900 dark:text-blue-300">Information</p>
                        <p class="text-sm text-blue-700 dark:text-blue-400 mt-1">
                            L'heure d'arrivée sera automatiquement enregistrée lors de la validation.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-4">
                <button type="submit"
                        class="flex-1 flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors font-bold">
                    <span class="material-symbols-outlined">check</span>
                    Enregistrer la Visite
                </button>
                <a href="{{ route('historique-visites') }}"
                   class="flex items-center justify-center gap-2 px-6 py-3 bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-700 transition-colors font-medium">
                    <span class="material-symbols-outlined">close</span>
                    Annuler
                </a>
            </div>
        </form>
    </div>

    <!-- Quick Add Client Button -->
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Le client n'est pas dans la liste ?</p>
        <button onclick="alert('Fonctionnalité à implémenter')"
                class="inline-flex items-center gap-2 px-4 py-2 text-primary hover:text-primary/80 font-medium">
            <span class="material-symbols-outlined">person_add</span>
            Ajouter un nouveau client
        </button>
    </div>
</div>
@endsection