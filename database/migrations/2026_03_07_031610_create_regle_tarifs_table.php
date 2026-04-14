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
        Schema::create('regle_tarifs', function (Blueprint $table) {
            $table->id();
            $table->float('poidsMin');
            $table->float('poidsMax');
            $table->double('prix');

             $table->foreignId('tarif_zone_id')->constrained('tarif_zones')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regle_tarifs');
    }
};