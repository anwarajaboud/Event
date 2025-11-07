<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participant', function (Blueprint $table) {
            $table->id('id_Participant');
            $table->foreignId('id_user')->constrained('utilisateur', 'id_user')->onDelete('cascade');
            $table->foreignId('id_event')->constrained('evenement', 'id_event')->onDelete('cascade');
            $table->timestamps();
            // Adding a unique constraint to prevent duplicate participations
            $table->unique(['id_user', 'id_event']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participant');
    }
};