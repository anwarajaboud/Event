<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('utilisateur', function (Blueprint $table) {
        $table->id('id_user');
        $table->string('Nom');
        $table->string('Prenom');
        $table->string('Email')->unique();
        $table->string('password');
        $table->string('role')->default('user');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
