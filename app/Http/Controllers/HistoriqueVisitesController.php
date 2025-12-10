<?php

namespace App\Http\Controllers;

use App\Models\Visite;
use App\Models\Client;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HistoriqueVisitesController extends Controller
{
    public function index(Request $request)
    {
        $query = Visite::with('client');
        
        // Filtres de recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('client', function($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('prenom', 'LIKE', "%{$search}%");
            });
        }
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('date_debut')) {
            $query->whereDate('date_arrivee', '>=', $request->date_debut);
        }
        
        if ($request->filled('date_fin')) {
            $query->whereDate('date_arrivee', '<=', $request->date_fin);
        }
        
        $visites = $query->orderBy('date_arrivee', 'desc')->paginate(15);
        
        return view('historique-visites', compact('visites'));
    }

    public function create()
    {
        $clients = Client::orderBy('nom')->get();
        return view('visites.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'motif' => 'required|string|max:255',
            'personne_rencontree' => 'required|string|max:255',
        ]);

        $visite = Visite::create([
            'client_id' => $validated['client_id'],
            'user_id' => auth()->id(),
            'date_arrivee' => Carbon::now(),
            'motif' => $validated['motif'],
            'personne_rencontree' => $validated['personne_rencontree'],
            'statut' => 'EN_COURS'
        ]);

        return redirect()->route('historique-visites')
            ->with('success', 'Visite enregistrée avec succès.');
    }

    public function enregistrerDepart($id)
    {
        $visite = Visite::findOrFail($id);
        $visite->update([
            'date_sortie' => Carbon::now(),
            'statut' => 'TERMINEE'
        ]);

        return back()->with('success', 'Départ enregistré avec succès.');
    }

    public function enCours()
    {
        $visitesEnCours = Visite::with('client')
            ->where('statut', 'EN_COURS')
            ->orderBy('date_arrivee', 'desc')
            ->get();
            
        return view('visites.en-cours', compact('visitesEnCours'));
    }
}