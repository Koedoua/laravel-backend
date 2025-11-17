<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('signalements', function (Blueprint $table) {
        $table->id();
        $table->string('titre');
        $table->text('description');
        $table->string('photo')->nullable();
        $table->string('localisation')->nullable();
        $table->enum('statut', ['en_attente', 'en_cours', 'termine'])->default('en_attente');
        $table->dateTime('date_signalement')->nullable();
        $table->foreignId('utilisateur_id')->constrained('users')->cascadeOnDelete(); // qui a signalé
        $table->string('quartier')->nullable(); //
        $table->boolean('is_anonyme')->default(false);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('signalements');
}

};
