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
        Schema::create('colis_feuille_route', function (Blueprint $table) {
            $table->foreignId('coli_id')
                  ->constrained('colis')
                  ->cascadeOnDelete();

            $table->foreignId('feuille_route_id')
                  ->constrained('feuille_routes')
                  ->cascadeOnDelete();

            $table->primary(['coli_id', 'feuille_route_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colis_feuille_route');
    }
};