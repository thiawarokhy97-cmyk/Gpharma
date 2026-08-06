<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Models\Produit;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $produits = Produit::all();
        $alertes = Produit::whereColumn('stock', '<=', 'stock_minimum')->get();
        return view('produits.index', compact('produits', 'alertes'));

    }

    /**
     * Show the form for creating a new resource.
     */
    
    public function create()
    {
        return view('produits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required',
        'categorie_id' => 'required|exists:categories,id',
        'prix_achat' => 'nullable|numeric',
        'prix_vente' => 'nullable|numeric',
        'stock' => 'nullable|integer',
        'stock_minimum' => 'nullable|integer',
        'date_expiration' => 'nullable|date',
        'image' => 'nullable|image',
    ]);

    $imageName = null;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images/produits'), $imageName);
    }

    Produit::create([
        'nom' => $request->nom,
        'categorie_id' => $request->categorie_id, // 🔥 IMPORTANT
        'prix_achat' => $request->prix_achat,
        'prix_vente' => $request->prix_vente,
        'stock' => $request->stock,
        'stock_minimum' => $request->stock_minimum,
        'date_expiration' => $request->date_expiration,
        'image' => $imageName,
    ]);

    return redirect()->route('produits.index');
}
    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }
   

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(Produit $produit)
    {
        return view('produits.edit', compact('produit'));
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, Produit $produit)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prix_vente' => 'nullable|numeric',
        'stock' => 'nullable|integer',
        'stock_minimum' => 'nullable|integer',
        'date_expiration' => 'nullable|date',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $produit->update([
        'nom' => $request->nom,
        'prix_vente' => $request->prix_vente,
        'stock' => $request->stock,
        'stock_minimum' => $request->stock_minimum,
        'date_expiration' => $request->date_expiration,
    ]);

    return redirect()->route('produits.index')
                     ->with('success', 'Produit mis à jour !');
}
    /**
     * Remove the specified resource from storage.
     */

   public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')
                         ->with('success', 'Produit supprimé !');
    }
    public function alertes()
{
    $produits = Produit::whereColumn('stock', '<=', 'stock_minimum')->get();

    return view('produits.alertes', compact('produits'));
}
   
}
