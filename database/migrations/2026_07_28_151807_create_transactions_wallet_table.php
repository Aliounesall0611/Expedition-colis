<?php
// database/migrations/YYYY_MM_DD_create_transactions_wallet_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions_wallet', function (Blueprint $table) {
            $table->id();

            // Montant
            $table->integer('montant'); // Peut être négatif pour les débits
            $table->integer('solde_avant');
            $table->integer('solde_apres');

            // Type
            $table->enum('type', ['credit', 'debit']);
            $table->enum('statut', ['en_attente', 'complete', 'echoue', 'annule'])->default('en_attente');

            // Description
            $table->string('libelle');
            $table->text('description')->nullable();

            // Références
            $table->string('reference_externe')->nullable()->unique(); // Ref Orange Money/Wave
            $table->string('reference_interne')->nullable(); // Pour le suivi interne

            // Relations
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('coli_id')->nullable()->constrained('colis')->nullOnDelete(); // Si lié à un colis spécifique

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions_wallet');
    }
};
