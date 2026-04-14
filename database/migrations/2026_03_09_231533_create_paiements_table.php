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
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->double('montant');
            $table->date('datePaiement');
            $table->enum('moyenPaiement',['WAVE','ORANGE_MONEY','LIQUIDE']);
            $table->enum('typePaiement',['A_LENVOI','A_LA_LIVRAISON',]);

            $table->foreignId('agent_post_id')->constrained('agent_posts')->cascadeOnDelete();
            $table->foreignId('livreur_id')->constrained('livreurs')->cascadeOnDelete();
            $table->foreignId('coli_id')->constrained('colis')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};