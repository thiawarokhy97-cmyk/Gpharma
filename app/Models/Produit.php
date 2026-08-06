<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categorie;
use App\Models\VenteLigne;
use App\Models\Produit;
use App\Models\Vente;


class Produit extends Model
{
    protected $fillable = [
        'nom',
        'prix_achat',
        'prix_vente',
        'stock',
        'stock_minimum',
        'date_expiration',
        'image',
        'action',
        'categorie_id'
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }
}