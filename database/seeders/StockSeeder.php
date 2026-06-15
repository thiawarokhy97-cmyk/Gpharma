<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\categorie;
use App\Models\produits;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des catégories
        $categorie1 = Categorie::create([
            'nom' => 'Médicaments',
            'statut' => 'actif',
            'description' => 'Catégorie pour les médicaments',
            'image' => 'medicaments.jpg',
            'date_creation' => now(),
        ]);
        $categorie2 = Categorie::create([
            'nom' => 'Compléments alimentaires',
            'statut' => 'actif',
            'description' => 'Catégorie pour les compléments alimentaires',
            'image' => 'complements.jpg',
            'date_creation' => now(),
        ]);
        $categorie3 = Categorie::create([
            'nom' => 'Soins de la peau',
            'statut' => 'actif',
            'description' => 'Catégorie pour les soins de la peau',
            'image' => 'soins_peau.jpg',
            'date_creation' => now(),
        ]);
        // Créer des produits
        Produits::create([
            'nom' => 'Paracétamol',
            'code' => 'PARA123',
            'description' => 'Médicament pour soulager la douleur et réduire la fièvre',
            'stock_min' => 50,
            'stock_max' => 100,
            'date_creation' => now(),
            'image' => 'paracetamol.jpg',
            'id_categorie' => $categorie1->id,

        ]);
        Produits::create([
            'id_categorie' => $categorie2->id,
            'nom' => 'Vitamine C',
            'code' => 'VITC456',
            'description' => 'Complément alimentaire pour renforcer le système immunitaire',
            'stock_min' => 30,
            'stock_max' => 50,
             'date_creation' => now(),
             'image' => 'vitamine_c.jpg',
            
        ]);
        Produits::create([
            'nom' => 'Crème hydratante',
            'code' => 'CREME789',
            'description' => 'Crème pour hydrater la peau',
            'stock_min' => 10,
            'stock_max' => 30,
            'date_creation' => now(),
            'image' => 'creme_hydratante.jpg',
            'id_categorie' => $categorie3->id,
        ]);
    }
}
