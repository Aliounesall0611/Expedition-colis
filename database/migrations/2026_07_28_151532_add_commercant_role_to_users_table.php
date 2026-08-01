<?php
// database/migrations/YYYY_MM_DD_add_commercant_role_to_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Pour SQLite, on utilise une approche différente
        Schema::table('users', function (Blueprint $table) {
            // On ajoute simplement la colonne entreprise_id
            $table->foreignId('entreprise_id')->nullable()->after('bureau_id');
        });

        // Au lieu de modifier l'enum, on ajoute une nouvelle colonne
        // On garde l'ancienne colonne role mais on change le type en string simple
        Schema::table('users', function (Blueprint $table) {
            // Créer une colonne temporaire pour le role
            $table->string('role_new')->nullable();
        });

        // Copier les données existantes
        DB::statement('UPDATE users SET role_new = role');

        // Supprimer l'ancienne colonne
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        // Renommer la nouvelle colonne
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_new', 'role');
        });

        // Maintenant on peut ajouter le nouveau rôle dans les données
        // On va modifier les valeurs directement dans la base
        // Le nouveau rôle sera 'COMMERCANT'

        // Note: Avec SQLite, on ne peut pas définir de contrainte ENUM
        // On va gérer la validation dans le code Laravel
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['entreprise_id']);
            $table->dropColumn('entreprise_id');
        });

        // Revenir à l'ancien système
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_temp')->nullable();
        });

        DB::statement('UPDATE users SET role_temp = role');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('AGENT_POSTE');
        });

        DB::statement('UPDATE users SET role = role_temp');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role_temp');
        });
    }
};