<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Achat;

class fournisseur extends Model
{
    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'email',
        'statut'
       
    ];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'id_fournisseur');
    }

    
    public function achats()
    {
        return $this->hasMany(Achat::class, 'id_fournisseur');
    }
}
