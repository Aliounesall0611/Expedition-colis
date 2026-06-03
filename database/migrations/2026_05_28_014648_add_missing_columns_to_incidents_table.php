<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Ajouter la colonne solution si elle n'existe pas
            if (!Schema::hasColumn('incidents', 'solution')) {
                $table->text('solution')->nullable();
            }

            // Ajouter la colonne resolu_par si elle n'existe pas
            if (!Schema::hasColumn('incidents', 'resolu_par')) {
                $table->foreignId('resolu_par')->nullable()->constrained('users')->nullOnDelete();
            }

            // Ajouter la colonne date_resolution si elle n'existe pas
            if (!Schema::hasColumn('incidents', 'date_resolution')) {
                $table->timestamp('date_resolution')->nullable();
            }

            // Ajouter la colonne traite_par si elle n'existe pas
            if (!Schema::hasColumn('incidents', 'traite_par')) {
                $table->foreignId('traite_par')->nullable()->constrained('users')->nullOnDelete();
            }

            // Ajouter la colonne date_traitement si elle n'existe pas
            if (!Schema::hasColumn('incidents', 'date_traitement')) {
                $table->timestamp('date_traitement')->nullable();
            }

            // Ajouter la colonne note_traitement si elle n'existe pas
            if (!Schema::hasColumn('incidents', 'note_traitement')) {
                $table->text('note_traitement')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn([
                'solution',
                'resolu_par',
                'date_resolution',
                'traite_par',
                'date_traitement',
                'note_traitement'
            ]);
        });
    }
};
