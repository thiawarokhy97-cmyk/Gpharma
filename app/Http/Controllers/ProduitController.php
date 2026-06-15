<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Categorie;
use App\Http\controllers\CategorieController;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::with('categorie')->get();
        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'           => 'required|string|max:255',
            'prix'          => 'required|numeric|min:0',
            'quantite'      => 'required|integer|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'categorie_id'  => 'required|exists:categories,id',
        ]);

        Produit::create($request->all());

        return redirect()->route('produits.index')
                         ->with('success', 'Produit ajouté avec succès !');
    }

    public function show(Produit $produit)
    {
        $mouvements = $produit->mouvements()->latest()->take(10)->get();
        return view('produits.show', compact('produit', 'mouvements'));
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::all();
        return view('produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $request->validate([
            'nom'           => 'required|string|max:255',
            'prix'          => 'required|numeric|min:0',
            'stock_minimum' => 'required|integer|min:0',
            'categorie_id'  => 'required|exists:categories,id',
        ]);

        $produit->update($request->except('quantite')); // On ne modifie pas la qté ici

        return redirect()->route('produits.index')
                         ->with('success', 'Produit mis à jour !');
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('produits.index')
                         ->with('success', 'Produit supprimé !');
    }
}

