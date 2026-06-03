<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Pour SQLite, il faut recréer la colonne statuCourant
        // On ajoute une nouvelle colonne temporaire
        Schema::table('colis', function (Blueprint $table) {
            $table->enum('statuCourant_new', [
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
            ])->nullable()->after('statuCourant');
        });

        // Copier les données existantes
        DB::statement('UPDATE colis SET statuCourant_new = statuCourant');

        // Supprimer l'ancienne colonne
        Schema::table('colis', function (Blueprint $table) {
            $table->dropColumn('statuCourant');
        });

        // Renommer la nouvelle colonne
        Schema::table('colis', function (Blueprint $table) {
            $table->renameColumn('statuCourant_new', 'statuCourant');
        });
    }

    public function down(): void
    {
        // Revenir en arrière si nécessaire
    }
};
