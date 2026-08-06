<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vente;
use App\Models\Achat;
use App\Models\Stock;
use App\Models\VenteLigne;
use App\Models\Produit;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RapportExport;

class RapportController extends Controller
{
     public function ventes()
{

    $ventes = Vente::with('client')
        ->orderBy('date_vente','desc')
        ->get();


    $chiffreAffaires = $ventes->sum('montant_total');


    $nombreVentes = $ventes->count();



    return view('rapports.ventes', compact(
        'ventes',
        'chiffreAffaires',
        'nombreVentes'
    ));

}


    public function achats()
{

    $achats = Achat::with('fournisseur')
        ->orderBy('date_achat','desc')
        ->get();


    $totalAchats = $achats->sum('montant_total');


    $nombreAchats = $achats->count();



    return view('rapports.achats', compact(
        'achats',
        'totalAchats',
        'nombreAchats'
    ));

}

  public function stocks()
{

    $produits = Produit::orderBy('stock','asc')->get();


    // Valeur totale du stock
    $valeurStock = $produits->sum(function($produit){

        return $produit->stock * $produit->prix_achat;

    });


    // Produits épuisés
    $produitsEpuises = $produits
        ->where('stock',0)
        ->count();


    // Produits stock faible
    $stockFaible = $produits
        ->filter(function($produit){

            return $produit->stock <= $produit->stock_minimum;

        })
        ->count();



    $nombreProduits = $produits->count();



    return view('rapports.stocks', compact(
        'produits',
        'valeurStock',
        'produitsEpuises',
        'stockFaible',
        'nombreProduits'
    ));

}


public function topProduits()
{
    $topProduits = VenteLigne::select(
            'produit_id',
            \DB::raw('SUM(quantite) as total_quantite'),
            \DB::raw('SUM(sous_total) as chiffre_affaires')
        )
        ->groupBy('produit_id')
        ->orderByDesc('total_quantite')
        ->with('produit')
        ->limit(10)
        ->get();


    return view('rapports.top_produits', compact('topProduits'));
}

public function benefices()
{

    $benefices = VenteLigne::with('produit')
        ->get()
        ->map(function($ligne){

            $prixAchat = $ligne->produit->prix_achat;

            $prixVente = $ligne->prix_unitaire;


            $marge = $prixVente - $prixAchat;


            $benefice = $marge * $ligne->quantite;



            return [
                'produit' => $ligne->produit->nom,
                'quantite' => $ligne->quantite,
                'prix_achat' => $prixAchat,
                'prix_vente' => $prixVente,
                'marge' => $marge,
                'benefice' => $benefice
            ];

        });


    $beneficeTotal = $benefices->sum('benefice');


    return view('rapports.benefices', compact(
        'benefices',
        'beneficeTotal'
    ));

}

public function excel($type)
{

    return Excel::download(
        new RapportExport($type),
        'rapport_'.$type.'.xlsx'
    );

}
public function pdf($type)
{

    switch($type){

        case 'ventes':

            $data = Vente::with('client')
                ->get();

            break;


        case 'achats':

            $data = Achat::with('fournisseur')
                ->get();

            break;


        case 'stocks':

            $data = Produit::all();

            break;


        default:

            abort(404);
    }



    $pdf = PDF::loadView(
        'rapports.pdf',
        compact('data','type')
    );


    return $pdf->download(
        'rapport_'.$type.'.pdf'
    );

}

}
