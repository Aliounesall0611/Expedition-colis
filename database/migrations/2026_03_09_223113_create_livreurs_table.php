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
        Schema::create('livreurs', function (Blueprint $table) {
            $table->id();
            //Attriuts specifiques
            $table->string('zone_couvert');
            $table->string('typeVehicule');
            $table->string('capaciteMax');

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vehicule_id')->nullable()->constrained('vehicules');
            $table->foreignId('directeur_id')->nullable()->constrained('directeurs')->nullOnDelete();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livreurs');
    }
};