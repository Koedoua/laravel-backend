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
        Schema::create('interventions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('signalement_id')->constrained('signalements')->cascadeOnDelete();
    $table->foreignId('brigade_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('responsable_id')->nullable()->constrained('users')->cascadeOnDelete();
    $table->dateTime('date_intervention')->nullable();
    $table->string('photo_preuve')->nullable();
    $table->text('commentaire')->nullable(); //  ajouté
    $table->enum('validation', ['valide', 'rejete'])->nullable();
    $table->enum('statut', ['en_attente', 'en_cours', 'termine'])->default('en_attente');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
