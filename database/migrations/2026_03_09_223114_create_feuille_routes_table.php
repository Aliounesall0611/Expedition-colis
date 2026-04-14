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
        Schema::create('feuille_routes', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('etat',['PANIFIER','EN_COURS','TERMINER']);
            $table->string('contenu');
            $table->string('reference_colis');
            $table->string('bureau_exp');
            $table->string('bureau_dest');

             $table->foreignId('convoyeur_id')->nullable()->constrained('convoyeurs')->cascadeOnDelete();
             $table->foreignId('bureau_depart_id')->constrained('bureaux')->cascadeOnDelete();
             $table->foreignId('bureau_arrivee_id')->constrained('bureaux')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feuille_routes');
    }
};
