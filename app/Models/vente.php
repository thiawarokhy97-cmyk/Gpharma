<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;
use App\Models\VenteLigne;  
use App\Models\Produit;
use App\Models\Vente;
class vente extends Model
{
    protected $fillable = [
        'client_id',
        'total',
        'montant_recu',
        'monnaie_rendue',
        'statut',
        'date_vente'
    ];

     public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function lignes()
{
    return $this->hasMany(VenteLigne::class);
}
}
