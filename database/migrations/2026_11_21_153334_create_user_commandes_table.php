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
        Schema::create('user_commandes', function (Blueprint $table) {
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_commande');
            $table->foreign('id_user')->references('id_user')->on('User')->onDelete('cascade');
            $table->foreign('id_commande')->references('id_commande')->on('commandes')->onDelete('cascade');
            $table->primary(['id_user','id_commande']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_commandes');
    }
};
