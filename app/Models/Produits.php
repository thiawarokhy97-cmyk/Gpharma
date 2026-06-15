<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produits extends Model
{
    protected $fillable = [
        'nom',
        'SKU',
        'prix',
        'stock',
        'cat_id',
        'fournisseur_id',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'cat_id');
    }
}