<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('quartiers', function (Blueprint $table) {
        $table->id();
        $table->string('nom')->unique(); // juste le nom du quartier
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('quartiers');
}

};
