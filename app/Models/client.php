<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class client extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'adresse',
        'telephone',
        'email',
        'statut',
    ];

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'client_id');
    }
    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

}
