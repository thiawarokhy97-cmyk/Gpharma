<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AchatLigne extends Model
{
    protected $fillable = [
    'achat_id',
    'produit_id',
    'quantite',
    'prix_unitaire',
    'sous_total',
];
public function produit()
{
    return $this->belongsTo(Produit::class, 'produit_id');
   
}
}