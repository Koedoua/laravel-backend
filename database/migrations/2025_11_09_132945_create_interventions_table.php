<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('signalement_id')
                  ->constrained('signalements')
                  ->cascadeOnDelete();

            $table->foreignId('brigade_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('responsable_id')
                  ->nullable()
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Champs métier
            $table->dateTime('date_intervention')->nullable();
            $table->string('photo_preuve')->nullable(); // preuve ajoutée par le responsable
            $table->text('commentaire')->nullable();    // commentaire du responsable
            $table->enum('validation', ['valide', 'rejete'])->nullable();
            $table->enum('statut', ['en_attente', 'en_cours', 'termine'])->default('en_attente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
