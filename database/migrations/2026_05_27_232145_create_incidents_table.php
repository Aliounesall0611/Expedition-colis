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
        Schema::create('incidents', function (Blueprint $table) {
          $table->id();
            $table->foreignId('feuille_route_id')->constrained('feuille_routes')->onDelete('cascade');
            $table->foreignId('convoyeur_id')->constrained('convoyeurs')->onDelete('cascade');
            $table->text('motif');
            $table->enum('statut', ['EN_ATTENTE', 'EN_TRAITEMENT', 'RESOLU'])->default('EN_ATTENTE');
            $table->timestamp('date_signalement');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};