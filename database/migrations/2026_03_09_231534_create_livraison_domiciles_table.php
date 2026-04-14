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
        Schema::create('livraison_domiciles', function (Blueprint $table) {
            $table->id();
             $table->string('adresse');
             $table->string('repere');
             $table->enum('etat',['EN_ATTENTE_AFFECTATION','ASSIGNEE','EN_COURS','LIVRE','ECHEC']);
             $table->string('motifEchec');
             $table->string('telephoneClient');
             $table->integer('numId');
             $table->date('date');

             $table->foreignId('livreur_id')->nullable()->constrained('livreurs')->cascadeOnDelete();
             $table->foreignId('coli_id')->constrained('colis')->cascadeOnDelete();
             $table->foreignId('vehicule_id')->constrained('vehicules')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livraison_domiciles');
    }
};
