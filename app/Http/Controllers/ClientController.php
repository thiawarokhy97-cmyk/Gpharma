<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Vente;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        return view('clients.index', compact('clients'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::all();
        return view('clients.create', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'nom'        => 'required|string|max:255',
        'prenom'        => 'required|string|max:255',
        'email'      => 'required|email|unique:clients,email',
        'adresse'    => 'nullable|string|max:255',
        'telephone'  => 'nullable|string|max:20',
        'statut'     => 'nullable|string|max:255',
    ]);

    client::create([
        'nom'        => $request->nom,
        'prenom'     => $request->prenom,
        'email'      => $request->email,
        'adresse'    => $request->adresse,
        'telephone'  => $request->telephone,
        'statut'     => $request->statut ?? 'Actif',
    ]);

    return redirect()->route('clients.index')
        ->with('success', 'Client ajouté avec succès.');
}
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $client = Client::find($id);
        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'nom'       => 'required|string|max:255',
        'prenom'       => 'required|string|max:255',
        'email'     => 'required|email|unique:clients,email,' . $id,
        'adresse'   => 'nullable|string|max:255',
        'telephone' => 'nullable|string|max:20',
        'statut'    => 'nullable|string|max:255',
    ]);

    $client = Client::findOrFail($id);

    $client->update([
        'nom'       => $request->nom,
        'prenom'       => $request->prenom,
        'email'     => $request->email,
        'adresse'   => $request->adresse,
        'telephone' => $request->telephone,
        'statut'    => $request->statut,
    ]);

    return redirect()->route('clients.index')
        ->with('success', 'Client modifié avec succès.');
}
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $client = Client::find($id);
        if ($client->ventes()->exists()) {
            return redirect()->route('clients.index')
                             ->with('error', 'Impossible de supprimer ce client car il a des ventes associées.');
        }

        $client->delete();
        return redirect()->route('clients.index')
                         ->with('success', 'Client supprimé avec succès !');
    }
    public function historique($id)
{
    $client = Client::findOrFail($id);

    $ventes = $client->ventes()
                     ->with('lignes.produit')
                     ->get();

    return view('clients.historique', compact('client', 'ventes'));
}
}

