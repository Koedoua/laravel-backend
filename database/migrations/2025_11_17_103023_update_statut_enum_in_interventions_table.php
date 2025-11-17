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
    Schema::table('interventions', function (Blueprint $table) {
        $table->enum('statut', ['en_attente', 'en_cours', 'preuve_fournie', 'termine'])
              ->default('en_attente')
              ->change();
    });
}

public function down(): void
{
    Schema::table('interventions', function (Blueprint $table) {
        $table->enum('statut', ['en_attente', 'en_cours', 'termine'])
              ->default('en_attente')
              ->change();
    });
}

};
