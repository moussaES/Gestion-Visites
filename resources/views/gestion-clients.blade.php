@extends('layouts.app')

@section('title', 'Gestion des Clients')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Page Heading -->
    <header class="flex flex-wrap justify-between gap-4 items-center mb-8">
        <div class="flex min-w-72 flex-col">
            <h1 class="text-gray-900 dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Gestion des Clients</h1>
            <p class="text-gray-500 dark:text-gray-400 text-base font-normal leading-normal mt-1">Ajouter, modifier, et consulter les clients et leurs visites.</p>
        </div>
    </header>
    
    <div class="grid grid-cols-12 gap-6">
        <!-- Left Column: Client List -->
        <div class="col-span-12 lg:col-span-4">
            <div class="bg-white dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-800 h-full">
                <div class="p-4 border-b border-gray-200 dark:border-gray-800">
                    <h2 class="text-gray-900 dark:text-white text-lg font-bold">Liste des Clients</h2>
                </div>
                <div class="p-4">
                    <!-- SearchBar -->
                    <form method="GET" action="{{ route('gestion-clients') }}">
                        @if(request()->filled('client'))
                            <input type="hidden" name="client" value="{{ request('client') }}">
                        @endif
                        <label class="flex flex-col min-w-40 h-11 w-full">
                            <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                                <div class="text-gray-500 dark:text-gray-400 flex bg-gray-100 dark:bg-gray-800 items-center justify-center pl-3.5 rounded-l-lg border-y border-l border-gray-200 dark:border-gray-700">
                                    <span class="material-symbols-outlined">search</span>
                                </div>
                                <input name="search" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-lg text-gray-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border-y border-r border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 focus:border-primary/50 h-full placeholder:text-gray-500 dark:placeholder:text-gray-400 px-3 pl-2 text-sm font-normal leading-normal" placeholder="Rechercher par nom, entreprise..." value="{{ request('search') }}"/>
                            </div>
                        </label>
                    </form>
                    
                    <!-- SingleButton -->
                    <a href="{{ route('clients.create') }}" class="flex w-full mt-4 min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white gap-2 text-sm font-bold leading-normal tracking-[0.015em]">
                        <span class="material-symbols-outlined text-base">add</span>
                        <span class="truncate">Ajouter un Client</span>
                    </a>
                </div>
                
                <!-- Client List -->
                <div class="px-2 pb-2 flex flex-col gap-1 max-h-[calc(100vh-320px)] overflow-y-auto">
                    @forelse($clients as $client)
                        <a href="{{ route('gestion-clients', ['client' => $client->id, 'search' => request('search')]) }}" 
                           class="p-3 rounded-lg cursor-pointer {{ $selectedClient && $client->id == $selectedClient->id ? 'bg-primary/10 dark:bg-primary/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                            <p class="font-semibold text-sm {{ $selectedClient && $client->id == $selectedClient->id ? 'text-primary' : 'text-gray-800 dark:text-gray-200' }}">
                                {{ $client->prenom }} {{ $client->nom }}
                            </p>
                            <p class="text-xs {{ $selectedClient && $client->id == $selectedClient->id ? 'text-primary/80' : 'text-gray-500 dark:text-gray-400' }}">
                                {{ $client->entreprise ?? 'Aucune entreprise' }}
                            </p>
                        </a>
                    @empty
                        <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                            Aucun client trouvé
                        </div>
                    @endforelse
                </div>
                
                <!-- Pagination -->
                @if($clients->hasPages())
                    <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                        {{ $clients->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Right Column: Client Details -->
        <div class="col-span-12 lg:col-span-8">
            @if($selectedClient)
                <div class="bg-white dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-800">
                    <!-- SectionHeader -->
                    <div class="flex justify-between items-center p-4 border-b border-gray-200 dark:border-gray-800">
                        <h2 class="text-gray-900 dark:text-white text-lg font-bold">
                            Détails de {{ $selectedClient->prenom }} {{ $selectedClient->nom }}
                        </h2>
                        <a href="{{ route('clients.edit', $selectedClient) }}" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-9 px-4 bg-primary/10 dark:bg-primary/20 text-primary gap-2 text-sm font-bold leading-normal tracking-[0.015em]">
                            <span class="material-symbols-outlined text-base">edit</span>
                            <span class="truncate">Modifier</span>
                        </a>
                    </div>
                    
                    <!-- Tabs -->
                    <div class="border-b border-gray-200 dark:border-gray-800">
                        <nav aria-label="Tabs" class="flex gap-6 -mb-px px-4">
                            <a class="shrink-0 border-b-2 border-primary px-1 py-3 text-sm font-bold text-primary" href="#">
                                Informations du Client
                            </a>
                            <a class="shrink-0 border-b-2 border-transparent px-1 py-3 text-sm font-medium text-gray-500 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-700 hover:text-gray-700 dark:hover:text-gray-200" href="#">
                                Historique des Visites
                            </a>
                        </nav>
                    </div>
                    
                    <!-- Client Info Form -->
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="nom">Nom</label>
                            <input class="form-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary sm:text-sm" 
                                   id="nom" readonly type="text" value="{{ $selectedClient->nom }}"/>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="prenom">Prénom</label>
                            <input class="form-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary sm:text-sm" 
                                   id="prenom" readonly type="text" value="{{ $selectedClient->prenom }}"/>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="telephone">Téléphone</label>
                            <input class="form-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary sm:text-sm" 
                                   id="telephone" readonly type="tel" value="{{ $selectedClient->telephone ?? 'Non renseigné' }}"/>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="email">Email</label>
                            <input class="form-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary sm:text-sm" 
                                   id="email" readonly type="email" value="{{ $selectedClient->email ?? 'Non renseigné' }}"/>
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="entreprise">Entreprise</label>
                            <input class="form-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary sm:text-sm" 
                                   id="entreprise" readonly type="text" value="{{ $selectedClient->entreprise ?? 'Non renseignée' }}"/>
                        </div>
                        @if($selectedClient->adresse)
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="adresse">Adresse</label>
                                <input class="form-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary sm:text-sm" 
                                       id="adresse" readonly type="text" value="{{ $selectedClient->adresse }}"/>
                            </div>
                        @endif
                        @if($selectedClient->notes)
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300" for="notes">Notes</label>
                                <textarea class="form-input mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-sm focus:border-primary focus:ring-primary sm:text-sm" 
                                          id="notes" readonly rows="3">{{ $selectedClient->notes }}</textarea>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-white dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-800 h-full flex items-center justify-center min-h-[500px]">
                    <div class="text-center p-8">
                        <span class="material-symbols-outlined text-gray-400 text-6xl">group</span>
                        <p class="text-gray-500 dark:text-gray-400 mt-4">Sélectionnez un client pour voir ses détails</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection