<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vente;
use App\Models\VenteLigne;
use App\Models\Produit;
use App\Models\Client;
use Barryvdh\DomPDF\Facade\Pdf;


class VenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $ventes = Vente::with('client')->get();

    return view('ventes.index', compact('ventes'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $clients = Client::all();
         $produits = Produit::all();

         return view('ventes.create', compact('clients', 'produits'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
     
    $vente = Vente::create([
        'client_id' => $request->client_id,
        'total' => $request->total,
        'montant_recu' => $request->montant_recu,
        'monnaie_rendue' => $request->montant_recu - $request->total,
        'statut' => 'payee',
        'date_vente' => now(),
    ]);

    foreach ($request->produit_id as $key => $produitId) {

    $vente->lignes()->create([
        'produit_id' => $produitId,
        'quantite' => $request->quantite[$key],
        'prix_unitaire' => $request->prix_unitaire[$key],
        'sous_total' => $request->sous_total[$key],
    ]);

    Produit::find($produitId)
        ->decrement('stock', $request->quantite[$key]);
}

    return redirect()->route('ventes.show', $vente->id);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vente = Vente::with('lignes.produit')->findOrFail($id);
        return view('ventes.show', compact('vente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function rembourser($id)
{
    $vente = Vente::with('lignes')->findOrFail($id);

    return view('ventes.rembourser', compact('vente'));
}

public function effectuerRemboursement($id)
{
    $vente = Vente::with('lignes')->findOrFail($id);


    foreach($vente->lignes as $ligne){

        $produit = $ligne->produit;

        // remettre le stock
        $produit->stock += $ligne->quantite;

        $produit->save();
    }


    $vente->statut = "remboursee";
    $vente->save();


    return redirect()
        ->route('ventes.index')
        ->with('success','Vente remboursée et stock ajusté');
}

    public function annuler($id)
{
    $vente = Vente::with('lignes.produit')->findOrFail($id);

    $vente->update(['statut' => 'annulee']);

    foreach ($vente->lignes as $ligne) {
        $ligne->produit->increment('stock', $ligne->quantite);
    }

    return back();
}
     public function pdf($id)
{
    $vente = Vente::with(['lignes.produit', 'client'])->findOrFail($id);

    $pdf = PDF::loadView('ventes.pdf', compact('vente'));

    return $pdf->download('bon_commande_'.$vente->id.'.pdf');
}

}
