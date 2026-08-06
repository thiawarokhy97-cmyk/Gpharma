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
        Schema::table('ventes', function (Blueprint $table) {

            // supprimer anciennes colonnes POS simple
            $table->dropForeign(['produit_id']);
            $table->dropColumn(['produit_id', 'quantite', 'prix_vente']);

            // ajouter colonnes POS facture
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('montant_recu', 10, 2)->default(0);
            $table->decimal('monnaie_rendue', 10, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {

            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->integer('quantite');
            $table->integer('prix_vente');

            $table->dropColumn(['total', 'montant_recu', 'monnaie_rendue']);
        });
    }
};
