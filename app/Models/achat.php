<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Fournisseur;
use App\Models\Produit;

class achat extends Model
{
    protected $fillable = [
    'id_fournisseur',
    'date_achat',
    'statut',
    'montant_total',
];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }

    public function fournisseur()
    {
        return $this->belongsTo(fournisseur::class, 'id_fournisseur');
    }

    public function lignes()
{
    return $this->hasMany(AchatLigne::class);
}
    
}
