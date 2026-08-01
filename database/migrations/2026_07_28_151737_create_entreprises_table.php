<?php
// database/migrations/YYYY_MM_DD_create_entreprises_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();

            // Identité de l'entreprise
            $table->string('nom_commercial');
            $table->string('raison_sociale')->nullable();
            $table->string('ninea')->nullable()->unique();
            $table->string('email_pro')->unique();
            $table->string('telephone_pro');
            $table->string('adresse_siege');

            // Gestion du compte
            $table->enum('statut_compte', [
                'gratuit',
                'premium_essai',
                'premium_actif',
                'suspendu',
                'expire'
            ])->default('gratuit');

            $table->timestamp('premium_debut_at')->nullable();
            $table->timestamp('premium_expire_at')->nullable();

            // Wallet
            $table->integer('wallet_balance')->default(0); // en FCFA

            // Logos et images
            $table->string('logo')->nullable();

            // Configuration
            $table->json('preferences')->nullable(); // Pour stocker les préférences

            // Relations
            $table->foreignId('gerant_id')->constrained('users')->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes(); // Pour archiver proprement
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entreprises');
    }
};