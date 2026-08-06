<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fournisseur;
use App\Models\Achat;

class FournisseurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $fournisseurs = Fournisseur::all();
       return view('fournisseurs.index', compact('fournisseurs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fournisseurs = fournisseur::all();
        return view('fournisseurs.create', compact('fournisseurs'));
    }

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    $request->validate([
        'nom'        => 'required|string|max:255',
        'email'      => 'required|email|unique:fournisseurs,email',
        'adresse'    => 'nullable|string|max:255',
        'telephone'  => 'nullable|string|max:20',
        'statut'     => 'nullable|string|max:255',
    ]);

    Fournisseur::create([
        'nom'        => $request->nom,
        'email'      => $request->email,
        'adresse'    => $request->adresse,
        'telephone'  => $request->telephone,
        'statut'     => $request->statut ?? 'Actif',
    ]);

    return redirect()->route('fournisseurs.index')
        ->with('success', 'Fournisseur ajouté avec succès.');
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
        $fournisseur = fournisseur::find($id);
        return view('fournisseurs.edit', compact('fournisseur'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $request->validate([
        'nom'       => 'required|string|max:255',
        'email'     => 'required|email|unique:fournisseurs,email,' . $id,
        'adresse'   => 'nullable|string|max:255',
        'telephone' => 'nullable|string|max:20',
        'statut'    => 'nullable|string|max:255',
    ]);

    $fournisseur = Fournisseur::findOrFail($id);

    $fournisseur->update([
        'nom'       => $request->nom,
        'email'     => $request->email,
        'adresse'   => $request->adresse,
        'telephone' => $request->telephone,
        'statut'    => $request->statut,
    ]);

    return redirect()->route('fournisseurs.index')
        ->with('success', 'Fournisseur modifié avec succès.');
}

    /**
     * Remove the specified resource from storage.
     */
    

    public function destroy(string $id)
    {
        $fournisseur = fournisseur::findOrFail($id);
         if ($fournisseur->achats()->exists()) {
            
            $fournisseur->actif = false;
            $fournisseur->save();
    
            return redirect()
                ->route('fournisseurs.index')
                ->with('success', 'Le fournisseur a été désactivé.');
        }

            $fournisseur->delete();

            return redirect()
                ->route('fournisseurs.index')
                ->with('success', 'Le fournisseur a été supprimé.');
            }

    public function historique($id)
{
    $fournisseur = Fournisseur::findOrFail($id);
    $achats = $fournisseur->achats()->with('produit')->get();

    return view('fournisseurs.historique', compact('fournisseur', 'achats'));
}
    public function achats()
    {
        return $this->hasMany(Achat::class);
    }
}

       
    