<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Supprimer la contrainte enum pour la colonne statuCourant
        // Note: SQLite ne stocke pas le type enum, il le stocke comme TEXT
        // Donc on peut simplement modifier la colonne en TEXT

        Schema::table('colis', function (Blueprint $table) {
            // SQLite stocke les enums comme TEXT, on peut simplement changer le type
            // Mais SQLite ne supporte pas directement le changement de type
            // On va donc utiliser une approche différente

            // Créer une nouvelle colonne
            $table->string('statuCourant_new')->nullable();
        });

        // Copier les données
        DB::statement("UPDATE colis SET statuCourant_new = statuCourant");

        // Supprimer l'ancienne colonne
        Schema::table('colis', function (Blueprint $table) {
            $table->dropColumn('statuCourant');
        });

        // Renommer la nouvelle colonne
        Schema::table('colis', function (Blueprint $table) {
            $table->renameColumn('statuCourant_new', 'statuCourant');
        });

        // Mettre à jour les données existantes
        DB::statement("UPDATE colis SET statuCourant = 'EN_ATTENTE_EXPEDITION' WHERE statuCourant = 'ENREGISTRE' AND feuille_route_id IS NOT NULL");
    }

    public function down(): void
    {
        // Revenir en arrière
        Schema::table('colis', function (Blueprint $table) {
            $table->string('statuCourant_old')->nullable();
        });

        DB::statement("UPDATE colis SET statuCourant_old = statuCourant");

        Schema::table('colis', function (Blueprint $table) {
            $table->dropColumn('statuCourant');
        });

        Schema::table('colis', function (Blueprint $table) {
            $table->enum('statuCourant', [
                'ENREGISTRE',
                'EN_EXPEDITION',
                'ARRIVE_AU_BUREAU_DEST',
                'PRET_RETRAIT_BUREAU',
                'EN_ATTENTE_LIVRAISON_DOM',
                'EN_LIVRAISON_DOM',
                'LIVRE_BUREAU',
                'LIVRE_DOMICILE',
                'ECHEC_LIVRAISON_DOM',
                'EN_RETOUR_ORIGINE',
                'RETOURNE_ORIGINE',
            ])->default('ENREGISTRE');
        });

        DB::statement("UPDATE colis SET statuCourant = statuCourant_old WHERE statuCourant_old IS NOT NULL");

        Schema::table('colis', function (Blueprint $table) {
            $table->dropColumn('statuCourant_old');
        });
    }
};
