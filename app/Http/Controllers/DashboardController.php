<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visite;
use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Dates importantes
        $aujourdhui = Carbon::today();
        $debutSemaine = Carbon::now()->startOfWeek();
        $finSemaine = Carbon::now()->endOfWeek();
        $debutMois = Carbon::now()->startOfMonth();
        $finMois = Carbon::now()->endOfMonth();

        // Statistiques principales
        $stats = [
            'visiteurs_actuels' => Visite::where('statut', 'EN_COURS')->count(),
            'visites_aujourdhui' => Visite::whereDate('date_arrivee', $aujourdhui)->count(),
            'visites_semaine' => Visite::whereBetween('date_arrivee', [$debutSemaine, $finSemaine])->count(),
            'visites_mois' => Visite::whereBetween('date_arrivee', [$debutMois, $finMois])->count(),
            'total_clients' => Client::count(),
            'nouveaux_clients_mois' => Client::whereBetween('created_at', [$debutMois, $finMois])->count(),
            'taux_conversion' => $this->calculerTauxConversion(),
        ];

        // Comparaison avec la période précédente
        $stats['visites_aujourdhui_evolution'] = $this->calculerEvolution(
            Visite::whereDate('date_arrivee', $aujourdhui)->count(),
            Visite::whereDate('date_arrivee', $aujourdhui->copy()->subDay())->count()
        );

        $stats['visites_semaine_evolution'] = $this->calculerEvolution(
            $stats['visites_semaine'],
            Visite::whereBetween('date_arrivee', [
                $debutSemaine->copy()->subWeek(),
                $finSemaine->copy()->subWeek()
            ])->count()
        );

        // Données pour le graphique mensuel (12 derniers mois)
        $visitesMensuelles = Visite::selectRaw('MONTH(date_arrivee) as mois, YEAR(date_arrivee) as annee, COUNT(*) as total')
            ->where('date_arrivee', '>=', Carbon::now()->subMonths(12))
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get()
            ->map(function($item) {
                return [
                    'mois' => $this->getNomMois($item->mois),
                    'total' => $item->total,
                    'mois_numero' => $item->mois
                ];
            });

        // Données pour le graphique hebdomadaire
        $visitesHebdomadaires = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $visitesHebdomadaires[] = [
                'jour' => $date->format('D'),
                'date' => $date->format('d/m'),
                'total' => Visite::whereDate('date_arrivee', $date)->count()
            ];
        }

        // Top 5 des clients les plus actifs (ce mois)
        $topClients = Client::withCount(['visites' => function($query) use ($debutMois, $finMois) {
                $query->whereBetween('date_arrivee', [$debutMois, $finMois]);
            }])
            ->having('visites_count', '>', 0)
            ->orderBy('visites_count', 'desc')
            ->limit(5)
            ->get();

        // Visites récentes (5 dernières)
        $visitesRecentes = Visite::with(['client', 'user'])
            ->orderBy('date_arrivee', 'desc')
            ->limit(5)
            ->get();

        // Répartition par statut
        $repartitionStatuts = Visite::selectRaw('statut, COUNT(*) as total')
            ->whereBetween('date_arrivee', [$debutMois, $finMois])
            ->groupBy('statut')
            ->get()
            ->mapWithKeys(function($item) {
                return [$item->statut => $item->total];
            });

        // Durée moyenne des visites (en minutes)
        $dureeeMoyenne = Visite::whereNotNull('date_sortie')
            ->whereBetween('date_arrivee', [$debutMois, $finMois])
            ->get()
            ->map(function($visite) {
                return $visite->date_arrivee->diffInMinutes($visite->date_sortie);
            })
            ->avg();

        $stats['duree_moyenne'] = round($dureeeMoyenne ?? 0);

        // Heure de pointe (heure avec le plus de visites)
        $heureDePinte = Visite::selectRaw('HOUR(date_arrivee) as heure, COUNT(*) as total')
            ->whereBetween('date_arrivee', [$debutMois, $finMois])
            ->groupBy('heure')
            ->orderBy('total', 'desc')
            ->first();

        $stats['heure_pointe'] = $heureDePinte ? $heureDePinte->heure . 'h' : 'N/A';

        return view('dashboard', compact(
            'stats',
            'visitesMensuelles',
            'visitesHebdomadaires',
            'topClients',
            'visitesRecentes',
            'repartitionStatuts'
        ));
    }

   // Calculer le taux de conversion (visites terminées / total visites)
     
    private function calculerTauxConversion()
    {
        $totalVisites = Visite::count();
        $visitesTerminees = Visite::where('statut', 'TERMINEE')->count();
        
        return $totalVisites > 0 ? round(($visitesTerminees / $totalVisites) * 100, 1) : 0;
    }

  // Calculer l'évolution en pourcentage
     
    private function calculerEvolution($actuel, $precedent)
    {
        if ($precedent == 0) {
            return $actuel > 0 ? 100 : 0;
        }
        
        return round((($actuel - $precedent) / $precedent) * 100, 1);
    }

   // Obtenir le nom du mois en français
     
    private function getNomMois($numero)
    {
        $mois = [
            1 => 'Jan', 2 => 'Fév', 3 => 'Mar', 4 => 'Avr',
            5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Aoû',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Déc'
        ];
        
        return $mois[$numero] ?? '';
    }
}