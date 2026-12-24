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
        Schema::create('ligne_commande', function (Blueprint $table) {

            $table->unsignedInteger('id_commande');

            $table->unsignedInteger('id_produit');

            $table->unsignedInteger('quantite');

            $table->decimal('prix_unitaire', 10,2);

            $table->timestamps();

            $table->primary(['id_commande', 'id_produit']);

            $table->foreign('id_commande')->references('id_commande')->on('commandes')->onDelete('cascade');

            $table->foreign('id_produit')->references('id_produit')->on('produits')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ligne_commande');
    }
};
