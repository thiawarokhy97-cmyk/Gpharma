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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('cascade');
            $table->string('nom');
            $table->decimal('prix_achat', 10, 2)->unique();
            $table->decimal('prix_vente', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->integer('stock_minimum')->default(0);
             $table->timestamp('date_expiration')->nullable();
            $table->string('image')->nullable();
           

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
