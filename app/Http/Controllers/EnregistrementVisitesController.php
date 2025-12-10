<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Visite;
use Carbon\Carbon;

class EnregistrementVisitesController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('nom')->get();
        return view('enregistrement-visites', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'motif' => 'required|string|max:255',
            'personne_rencontree' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ], [
            'client_id.required' => 'Veuillez sélectionner un client',
            'client_id.exists' => 'Le client sélectionné n\'existe pas',
            'motif.required' => 'Le motif de la visite est obligatoire',
            'personne_rencontree.required' => 'La personne à rencontrer est obligatoire',
        ]);

        $visite = Visite::create([
            'client_id' => $validated['client_id'],
            'user_id' => auth()->id(),
            'date_arrivee' => Carbon::now(),
            'motif' => $validated['motif'],
            'personne_rencontree' => $validated['personne_rencontree'],
            'notes' => $validated['notes'] ?? null,
            'statut' => 'EN_COURS'
        ]);

        return redirect()->route('enregistrement-visites')
            ->with('success', 'Visite enregistrée avec succès !');
    }
}