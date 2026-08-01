<?php
// database/migrations/YYYY_MM_DD_create_cles_api_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cles_api', function (Blueprint $table) {
            $table->id();

            $table->string('nom')->default('Clé par défaut');
            $table->string('cle_publique', 64)->unique(); // API Key
            $table->string('cle_secrete', 128); // Secret Key (chiffré)
            $table->timestamp('dernier_usage_at')->nullable();
            $table->timestamp('expire_at')->nullable();
            $table->boolean('actif')->default(true);

            // Nombre de requêtes autorisées (rate limiting)
            $table->integer('rate_limit')->default(1000); // par heure

            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cles_api');
    }
};
