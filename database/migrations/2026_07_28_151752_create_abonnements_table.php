<?php
// database/migrations/YYYY_MM_DD_create_abonnements_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abonnements', function (Blueprint $table) {
            $table->id();

            // Type d'abonnement
            $table->enum('type', ['mensuel', 'trimestriel', 'semestriel', 'annuel']);
            $table->string('forfait')->default('standard'); // standard, business, enterprise

            // Montants
            $table->integer('montant_ht'); // Hors taxe
            $table->integer('montant_ttc'); // Toutes taxes comprises (TVA 18%)
            $table->integer('tva')->default(18);

            // Période
            $table->timestamp('date_debut');
            $table->timestamp('date_fin');

            // Paiement
            $table->enum('statut_paiement', ['en_attente', 'paye', 'echoue', 'rembourse'])->default('en_attente');
            $table->string('reference_paiement')->unique()->nullable();
            $table->enum('moyen_paiement', ['orange_money', 'wave', 'virement', 'wallet'])->nullable();

            // Relations
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abonnements');
    }
};
