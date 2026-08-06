<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Achat;
use App\Models\AchatLigne;
use App\Models\Produit;
use App\Models\Fournisseur;
use Barryvdh\DomPDF\Facade\Pdf;

class AchatController extends Controller
{
    public function index()
    {
        $achats = Achat::all();
        return view('achats.index', compact('achats'));
    }

    public function create()
    {
         $fournisseurs = Fournisseur::all();
         $produits = Produit::all();

         return view('achats.create', compact('fournisseurs', 'produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_fournisseur' => 'required|exists:fournisseurs,id',
            'produit_id'     => 'required|array',
            'quantite'       => 'required|array',
            'prix_unitaire'  => 'required|array',
        ]);

        $achat = Achat::create([
            'id_fournisseur' => $request->id_fournisseur,
            'date_achat'     => now(),
            'statut'         => 'en_attente',
            'montant_total'  => 0,
        ]);

        $total = 0;

        foreach ($request->produit_id as $i => $produit_id) {

            $qte  = $request->quantite[$i];
            $prix = $request->prix_unitaire[$i];

            $sous_total = $qte * $prix;
            $total += $sous_total;

            AchatLigne::create([
                'achat_id'      => $achat->id,
                'produit_id'    => $produit_id,
                'quantite'      => $qte,
                'prix_unitaire' => $prix,
                'sous_total'    => $sous_total,
            ]);
        }

        $achat->update([
            'montant_total' => $total
        ]);

        return redirect()->route('achats.index')
            ->with('success', 'Achat créé avec succès');
    }

    public function show($id)
    {
        $achat = Achat::with(['lignes.produit', 'fournisseur'])->findOrFail($id);
        return view('achats.show', compact('achat'));
    }

    public function recevoir($id)
    {
        $achat = Achat::with('lignes')->findOrFail($id);

        if ($achat->statut == 'reçu') {
            return back()->with('error', 'Déjà réceptionné');
        }

        foreach ($achat->lignes as $ligne) {
            $produit = Produit::find($ligne->produit_id);
            $produit->stock += $ligne->quantite;
            $produit->save();
        }

        $achat->update(['statut' => 'reçu']);

        return back()->with('success', 'Achat réceptionné');
    }

    public function annuler($id)
    {
        $achat = Achat::with('lignes')->findOrFail($id);

        if ($achat->statut == 'reçu') {
            foreach ($achat->lignes as $ligne) {
                $produit = Produit::find($ligne->produit_id);
                $produit->stock -= $ligne->quantite;
                $produit->save();
            }
        }

        $achat->update(['statut' => 'annulé']);

        return back()->with('success', 'Achat annulé');
    }

    public function pdf($id)
{
    $achat = Achat::with(['lignes.produit', 'fournisseur'])->findOrFail($id);

    $pdf = PDF::loadView('achats.pdf', compact('achat'));

    return $pdf->download('bon_achat_'.$achat->id.'.pdf');
}
}