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
        Schema::create('administrers', function (Blueprint $table) {
            $table->unsignedInteger('id_bloc');
            $table->unsignedInteger('id_vaccin');
            $table->foreign('id_bloc')->references('id_bloc')->on('Blocs')->onDelete('cascade');
            $table->foreign('id_vaccin')->references('id_vaccin')->on('Vaccins')->onDelete('cascade');
            $table->primary(['id_bloc','id_vaccin']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('administrers');
    }
};
