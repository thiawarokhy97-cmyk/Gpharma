<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $categories = Categorie::all();
        return view('categories.index', compact('categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
    ]);

    $categorie = new Categorie();

   if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images/categories'), $imageName);
        $categorie->image = $imageName;
    }

    $categorie->save();

    return redirect()->route('categories.index');

    Categorie::create([
        'nom' => $request->nom,
        'description' => $request->description,
        'image' => $categorie->image,
    ]);

    return redirect()->route('categories.index')
        ->with('success', 'Catégorie ajoutée');
}
    /**
     * Display the specified resource.
     */
    public function show(Categorie $categorie)
    {
        return view('categories.show', compact('categorie'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(Categorie $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categorie $category)
    {
        $request->validate([
    'nom' => 'required|string|max:255',
    'description' => 'nullable|string',
    'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);

        $category->update($request->only(['nom','description','image']));

        return redirect()->route('categories.index')
                         ->with('success', 'Catégorie mise à jour !');
    }

    /**
     * Remove the specified resource from storage.
     */

     public function destroy(Categorie $category)
    {
        $category->delete();
        return redirect()->route('categories.index')
                         ->with('success', 'Catégorie supprimée !');
    }
   
}
