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
        Schema::create('user_roles', function (Blueprint $table) {
            $table->unsignedInteger('id_role');
            $table->unsignedInteger('id_user');
            $table->foreign('id_role')->references('id_role')->on('Roles')->onDelete('cascade');
            $table->foreign('id_user')->references('id_user')->on('User')->onDelete('cascade');
            $table->primary(['id_role','id_user']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_roles');
    }
};
