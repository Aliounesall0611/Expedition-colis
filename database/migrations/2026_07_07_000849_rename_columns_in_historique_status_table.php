<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Pour SQLite, on doit parfois recréer la table
        // Mais on va d'abord essayer une approche plus douce

        // 1. Vérifier si la table a des données
        $hasData = \DB::table('historique_status')->exists();

        if ($hasData) {
            // Si des données existent, on ajoute la colonne avec une valeur par défaut
            Schema::table('historique_status', function (Blueprint $table) {
                // Ajouter la colonne avec une valeur par défaut
                $table->string('statut')->default('INITIAL')->after('heure');
            });
        } else {
            // Si la table est vide, on peut procéder normalement
            Schema::table('historique_status', function (Blueprint $table) {
                $table->dropColumn(['ancien_status', 'nouveau_status']);
                $table->string('statut')->nullable()->after('heure');
            });
        }

        // Supprimer les anciennes colonnes si elles existent encore
        Schema::table('historique_status', function (Blueprint $table) {
            if (Schema::hasColumn('historique_status', 'ancien_status')) {
                $table->dropColumn('ancien_status');
            }
            if (Schema::hasColumn('historique_status', 'nouveau_status')) {
                $table->dropColumn('nouveau_status');
            }
        });
    }

    public function down()
    {
        Schema::table('historique_status', function (Blueprint $table) {
            // Supprimer la colonne statut
            if (Schema::hasColumn('historique_status', 'statut')) {
                $table->dropColumn('statut');
            }

            // Rétablir les colonnes
            if (!Schema::hasColumn('historique_status', 'ancien_status')) {
                $table->string('ancien_status')->nullable();
            }
            if (!Schema::hasColumn('historique_status', 'nouveau_status')) {
                $table->string('nouveau_status')->nullable();
            }
        });
    }
};
