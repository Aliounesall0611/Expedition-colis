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
        Schema::create('convoyeurs', function (Blueprint $table) {
            $table->id();
            //attributs sprecifiques
            $table->string('matricule');
            $table->string('num_permis')->nullable();
            $table->date('exp_permis')->nullable();
            $table->string('typeVehicule');
            $table->string('immatriculation');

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
        Schema::dropIfExists('convoyeurs');
    }
};
