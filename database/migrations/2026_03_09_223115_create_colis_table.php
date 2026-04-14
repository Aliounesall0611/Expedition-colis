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
        Schema::create('colis', function (Blueprint $table) {
            $table->id();
            $table->string('reference');
            $table->string('contenu');
            $table->float('poids');
            $table->enum('natureColis',['COLIS','COURIER']);
            $table->enum('statuCourant',['ENREGISTRE','EN_EXPEDITION','ARRIVE_AU_BUREAU_DEST','PRET_RETRAIT_BUREAU','EN_ATTENTE_LIVRAISON_DOM','EN_LIVRAISON_DOM','LIVRE_BUREAU','LIVRE_DOMICILE','ECHEC_LIVRAISON_DOM','EN_RETOUR_ORIGINE','RETOURNE_ORIGINE']);
            $table->enum('modeRetrait',['BUREAU','DOMICILE']);
            $table->date('dateCreation');
            $table->date('dateArriveDest');
            $table->date('datelimite');
            $table->enum('modePaiement',['A_LENVOI','RECEPTION']);
            $table->enum('statuPaiement',['PAYE','NON_PAYE']);

            $table->foreignId('bureau_origine_id')->constrained('bureaux')->cascadeOnDelete();
            $table->foreignId('bureau_destinataire_id')->constrained('bureaux')->cascadeOnDelete();
            $table->foreignId('feuille_route_id')->constrained('feuille_routes')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colis');
    }
};
