<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = [
        'nom',
        'slug',
        'description',
        'parent_id',
        'image',
    ];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'cat_id');
    }
    
}
