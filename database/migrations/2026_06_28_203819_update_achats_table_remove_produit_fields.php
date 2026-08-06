<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::table('achats', function (Blueprint $table) {

        // 1. supprimer la clé étrangère d'abord
        $table->dropForeign(['id_produit']);

        // 2. ensuite supprimer les colonnes
        $table->dropColumn([
            'id_produit',
            'quantite',
            'prix_unitaire'
        ]);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('achats', function (Blueprint $table) {

            // rollback si besoin
            $table->foreignId('id_produit')->nullable();
            $table->integer('quantite')->nullable();
            $table->decimal('prix_unitaire', 10, 2)->nullable();
        });
    }
};
