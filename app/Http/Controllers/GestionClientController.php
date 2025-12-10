<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class GestionClientController extends Controller
{
    // Afficher la liste des clients
     
    public function index(Request $request)
    {
        $query = Client::query();
        
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        
        $clients = $query->orderBy('nom')->paginate(15);
        
        $selectedClient = null;
        if ($request->filled('client')) {
            $selectedClient = Client::find($request->client);
        } elseif ($clients->count() > 0) {
            $selectedClient = $clients->first();
        }
        
        return view('gestion-clients', compact('clients', 'selectedClient'));
    }

   
     // Afficher le formulaire de création
     
    public function create()
    {
        return view('clients.create');
    }

      // Enregistrer un nouveau client
     
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:clients,email',
            'entreprise' => 'nullable|string|max:255',
            'adresse' => 'nullable|string',
            'notes' => 'nullable|string',
        ], [
            'nom.required' => 'Le nom est obligatoire',
            'prenom.required' => 'Le prénom est obligatoire',
            'email.email' => 'L\'email doit être valide',
            'email.unique' => 'Cet email est déjà utilisé',
        ]);

        $client = Client::create($validated);

        return redirect()->route('gestion-clients', ['client' => $client->id])
            ->with('success', 'Client ajouté avec succès !');
    }

    // Afficher le formulaire d'édition
     
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

   // Mettre à jour un client
     
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'entreprise' => 'nullable|string|max:255',
            'adresse' => 'nullable|string',
            'notes' => 'nullable|string',
        ], [
            'nom.required' => 'Le nom est obligatoire',
            'prenom.required' => 'Le prénom est obligatoire',
            'email.email' => 'L\'email doit être valide',
            'email.unique' => 'Cet email est déjà utilisé',
        ]);

        $client->update($validated);

        return redirect()->route('gestion-clients', ['client' => $client->id])
            ->with('success', 'Client modifié avec succès !');
    }

   // Supprimer un client
     
    public function destroy(Client $client)
    {
        try {
            $client->delete();
            return redirect()->route('gestion-clients')
                ->with('success', 'Client supprimé avec succès !');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression du client.');
        }
    }
}