<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('historique_status', function (Blueprint $table) {
            // Supprimer les anciennes colonnes
            $table->dropColumn(['ancien_status', 'nouveau_status']);

            // Ajouter la nouvelle colonne
            $table->string('statut')->after('heure');
        });
    }

    public function down()
    {
        Schema::table('historique_status', function (Blueprint $table) {
            // Rétablir les colonnes
            $table->string('ancien_status')->nullable();
            $table->string('nouveau_status')->nullable();

            // Supprimer la colonne statut
            $table->dropColumn('statut');
        });
    }
};
