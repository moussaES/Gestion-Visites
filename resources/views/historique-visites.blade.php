@extends('layouts.app')

@section('title', 'Historique des Visites')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Page Heading -->
    <header class="flex flex-wrap justify-between gap-4 items-center mb-8">
        <div class="flex min-w-72 flex-col">
            <h1 class="text-gray-900 dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">
                Historique des Visites
            </h1>
            <p class="text-gray-500 dark:text-gray-400 text-base font-normal leading-normal mt-1">
                Consultez l'historique complet des visites clients.
            </p>
        </div>
        <a href="{{ route('enregistrement-visites') }}" 
           class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white gap-2 text-sm font-bold leading-normal tracking-[0.015em]">
            <span class="material-symbols-outlined text-base">add</span>
            <span class="truncate">Nouvelle Visite</span>
        </a>
    </header>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-800 p-6 mb-6">
        <form method="GET" action="{{ route('historique-visites') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rechercher</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nom du client..." 
                       class="form-input w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <!-- Statut -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Statut</label>
                <select name="statut" 
                        class="form-select w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
                    <option value="">Tous les statuts</option>
                    <option value="EN_COURS" {{ request('statut') == 'EN_COURS' ? 'selected' : '' }}>En cours</option>
                    <option value="TERMINEE" {{ request('statut') == 'TERMINEE' ? 'selected' : '' }}>Terminée</option>
                    <option value="ANNULEE" {{ request('statut') == 'ANNULEE' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>

            <!-- Date début -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date début</label>
                <input type="date" name="date_debut" value="{{ request('date_debut') }}" 
                       class="form-input w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <!-- Date fin -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date fin</label>
                <input type="date" name="date_fin" value="{{ request('date_fin') }}" 
                       class="form-input w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
            </div>

            <!-- Buttons -->
            <div class="md:col-span-4 flex gap-2">
                <button type="submit" 
                        class="flex items-center justify-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                    <span class="material-symbols-outlined text-base">search</span>
                    Filtrer
                </button>
                <a href="{{ route('historique-visites') }}" 
                   class="flex items-center justify-center gap-2 px-4 py-2 bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-700 transition-colors">
                    <span class="material-symbols-outlined text-base">refresh</span>
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Visites Table -->
    <div class="bg-white dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            Client
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            Arrivée
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            Sortie
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            Motif
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            Personne Rencontrée
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            Statut
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900/50 divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse($visites as $visite)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center mr-3">
                                        <span class="material-symbols-outlined text-primary">person</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $visite->client->prenom }} {{ $visite->client->nom }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $visite->client->entreprise ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $visite->date_arrivee->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $visite->date_sortie ? $visite->date_sortie->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                {{ $visite->motif }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                {{ $visite->personne_rencontree }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($visite->statut === 'EN_COURS')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                                        En cours
                                    </span>
                                @elseif($visite->statut === 'TERMINEE')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300">
                                        Terminée
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400">
                                        Annulée
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if($visite->statut === 'EN_COURS')
                                    <form method="POST" action="{{ route('visites.depart', $visite->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="text-primary hover:text-primary/80 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-base">logout</span>
                                            Départ
                                        </button>
                                    </form>
                                @else
                                    <button class="text-gray-400 cursor-not-allowed" disabled>
                                        Terminée
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <span class="material-symbols-outlined text-gray-400 text-6xl">history</span>
                                <p class="text-gray-500 dark:text-gray-400 mt-4">Aucune visite trouvée</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($visites->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
                {{ $visites->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection