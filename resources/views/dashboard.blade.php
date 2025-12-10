@extends('layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Page Heading -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div class="flex flex-col gap-1">
            <h1 class="text-3xl font-black leading-tight tracking-tight text-gray-900 dark:text-white">
                Tableau de Bord
            </h1>
            <p class="text-base font-normal text-gray-500 dark:text-gray-400">
                Aperçu des visites clients et des tendances - {{ now()->format('d/m/Y') }}
            </p>
        </div>
        
        <!-- Quick Actions -->
        <a href="{{ route('enregistrement-visites') }}" 
           class="flex items-center justify-center gap-2 rounded-lg bg-primary h-10 px-4 text-white text-sm font-bold hover:bg-primary/90 transition-colors">
            <span class="material-symbols-outlined text-base">add</span>
            <span>Nouvelle Visite</span>
        </a>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Visiteurs Actuels -->
        <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600 dark:text-green-400">visibility</span>
                </div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Visiteurs Actuels</p>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['visiteurs_actuels'] }}</p>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">En ce moment</p>
        </div>
        
        <!-- Visites du Jour -->
        <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">today</span>
                </div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Visites du Jour</p>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['visites_aujourdhui'] }}</p>
            <p class="text-sm font-medium {{ $stats['visites_aujourdhui_evolution'] >= 0 ? 'text-green-600 dark:text-green-500' : 'text-red-600 dark:text-red-500' }}">
                {{ $stats['visites_aujourdhui_evolution'] >= 0 ? '+' : '' }}{{ $stats['visites_aujourdhui_evolution'] }}% vs hier
            </p>
        </div>
        
        <!-- Visites de la Semaine -->
        <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600 dark:text-purple-400">calendar_month</span>
                </div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Cette Semaine</p>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['visites_semaine'] }}</p>
            <p class="text-sm font-medium {{ $stats['visites_semaine_evolution'] >= 0 ? 'text-green-600 dark:text-green-500' : 'text-red-600 dark:text-red-500' }}">
                {{ $stats['visites_semaine_evolution'] >= 0 ? '+' : '' }}{{ $stats['visites_semaine_evolution'] }}% vs semaine dernière
            </p>
        </div>
        
        <!-- Taux de Conversion -->
        <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600 dark:text-orange-400">percent</span>
                </div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Taux de Conversion</p>
            </div>
            <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['taux_conversion'] }}%</p>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Visites terminées</p>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Clients -->
        <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800 rounded-xl">
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-400">Total Clients</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_clients'] }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/20 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-indigo-600 dark:text-indigo-400">group</span>
            </div>
        </div>

        <!-- Nouveaux Clients -->
        <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800 rounded-xl">
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-400">Nouveaux (mois)</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['nouveaux_clients_mois'] }}</p>
            </div>
            <div class="w-12 h-12 bg-teal-100 dark:bg-teal-900/20 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-teal-600 dark:text-teal-400">person_add</span>
            </div>
        </div>

        <!-- Durée Moyenne -->
        <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800 rounded-xl">
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-400">Durée Moyenne</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['duree_moyenne'] }} min</p>
            </div>
            <div class="w-12 h-12 bg-pink-100 dark:bg-pink-900/20 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-pink-600 dark:text-pink-400">schedule</span>
            </div>
        </div>

        <!-- Heure de Pointe -->
        <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-900/50 border border-gray-200 dark:border-gray-800 rounded-xl">
            <div>
                <p class="text-sm text-gray-600 dark:text-gray-400">Heure de Pointe</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['heure_pointe'] }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/20 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-amber-600 dark:text-amber-400">alarm</span>
            </div>
        </div>
    </div>
    
    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Tendance sur 7 jours -->
        <div class="lg:col-span-2 flex flex-col gap-4 rounded-xl border border-gray-200 dark:border-gray-800 p-6 bg-white dark:bg-gray-900/50">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-base font-bold text-gray-900 dark:text-white">Visites des 7 derniers jours</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Évolution journalière</p>
                </div>
            </div>
            <div class="h-64">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
        
        <!-- Répartition par Statut -->
        <div class="flex flex-col gap-4 rounded-xl border border-gray-200 dark:border-gray-800 p-6 bg-white dark:bg-gray-900/50">
            <p class="text-base font-bold text-gray-900 dark:text-white">Statut des Visites (Mois)</p>
            <div class="h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Clients & Recent Visits -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Clients -->
        <div class="bg-white dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Top 5 Clients (ce mois)</h3>
            <div class="space-y-3">
                @forelse($topClients as $client)
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary text-sm">person</span>
                            </div>
                            <div>
                                <p class="font-medium text-sm text-gray-900 dark:text-white">
                                    {{ $client->prenom }} {{ $client->nom }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $client->entreprise ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-primary">{{ $client->visites_count }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">visites</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 dark:text-gray-400 py-4">Aucune visite ce mois</p>
                @endforelse
            </div>
        </div>

        <!-- Visites Récentes -->
        <div class="bg-white dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Visites Récentes</h3>
                <a href="{{ route('historique-visites') }}" 
                   class="text-sm text-primary hover:text-primary/80 font-medium">
                    Voir tout →
                </a>
            </div>
            <div class="space-y-3">
                @forelse($visitesRecentes as $visite)
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-sm">badge</span>
                            </div>
                            <div>
                                <p class="font-medium text-sm text-gray-900 dark:text-white">
                                    {{ $visite->client->prenom }} {{ $visite->client->nom }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $visite->date_arrivee->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>
                        @if($visite->statut === 'EN_COURS')
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                                En cours
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300">
                                Terminée
                            </span>
                        @endif
                    </div>
                @empty
                    <p class="text-center text-gray-500 dark:text-gray-400 py-4">Aucune visite récente</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Configuration globale
    Chart.defaults.color = document.documentElement.classList.contains('dark') ? '#9CA3AF' : '#6B7280';
    Chart.defaults.borderColor = document.documentElement.classList.contains('dark') ? '#374151' : '#E5E7EB';

    // Graphique hebdomadaire
    const weeklyData = @json($visitesHebdomadaires);
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(weeklyCtx, {
        type: 'line',
        data: {
            labels: weeklyData.map(d => d.date),
            datasets: [{
                label: 'Visites',
                data: weeklyData.map(d => d.total),
                borderColor: '#135bec',
                backgroundColor: 'rgba(19, 91, 236, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: document.documentElement.classList.contains('dark') ? '#1F2937' : '#FFFFFF',
                    titleColor: document.documentElement.classList.contains('dark') ? '#F9FAFB' : '#111827',
                    bodyColor: document.documentElement.classList.contains('dark') ? '#F9FAFB' : '#111827',
                    borderColor: document.documentElement.classList.contains('dark') ? '#374151' : '#E5E7EB',
                    borderWidth: 1,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Graphique de statut (Donut)
    const statusData = @json($repartitionStatuts);
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['En cours', 'Terminées', 'Annulées'],
            datasets: [{
                data: [
                    statusData.EN_COURS || 0,
                    statusData.TERMINEE || 0,
                    statusData.ANNULEE || 0
                ],
                backgroundColor: [
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>
@endpush