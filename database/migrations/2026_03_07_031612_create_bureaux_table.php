<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bureaux', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('region');
            $table->string('adresse');
            $table->string('departement');
            $table->string('codeInterne');
            $table->boolean('actif');

            $table->foreignId('tarif_zone_id')->nullable()->constrained('tarif_zones')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bureaus');
    }
};