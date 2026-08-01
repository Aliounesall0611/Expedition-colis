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
        Schema::table('colis', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            $table->string('adresse_livraison')->nullable()->after('modeRetrait');
            $table->string('repere_livraison')->nullable()->after('adresse_livraison');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('colis', function (Blueprint $table) {
            $table->dropColumn(['adresse_livraison', 'repere_livraison']);
        });
    }
};