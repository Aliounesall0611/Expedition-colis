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

            // Référence métier du colis
            $table->string('reference');

            /**
             * Informations EXPÉDITEUR (simples champs texte, pas forcément liés à un user)
             */
            $table->string('expediteur_nom');
            $table->string('expediteur_prenom');
            $table->string('expediteur_telephone');

            /**
             * Informations DESTINATAIRE (pour le contact et l’affichage)
             */
            $table->string('destinataire_nom');
            $table->string('destinataire_prenom');
            $table->string('destinataire_telephone');

            /**
             * Sécurité : identité du destinataire au retrait
             */
            $table->string('destinataire_type_piece')->nullable(); // ex: CNI, PASSEPORT
            $table->string('destinataire_num_piece')->nullable();

            /**
             * Détails du colis
             */
            $table->string('contenu');
            $table->float('poids');

            $table->enum('natureColis', [
                'COLIS',
                'COURIER',
            ]);

            $table->enum('statuCourant', [
                'ENREGISTRE',
                'EN_EXPEDITION',
                'ARRIVE_AU_BUREAU_DEST',
                'PRET_RETRAIT_BUREAU',
                'EN_ATTENTE_LIVRAISON_DOM',
                'EN_LIVRAISON_DOM',
                'LIVRE_BUREAU',
                'LIVRE_DOMICILE',
                'ECHEC_LIVRAISON_DOM',
                'EN_RETOUR_ORIGINE',
                'RETOURNE_ORIGINE',
            ]);

            $table->enum('modeRetrait', ['BUREAU', 'DOMICILE']);
            $table->enum('modePaiement', ['A_LENVOI', 'RECEPTION']);
            $table->enum('statuPaiement', ['PAYE', 'NON_PAYE']);

            /**
             * Dates de cycle de vie
             */
            $table->date('dateCreation');
            $table->date('dateArriveDest');
            $table->date('datelimite');
            $table->date('dateRetrait')->nullable();
            $table->date('dateRetourInitie')->nullable();

            /**
             * Montant à encaisser
             */
            $table->integer('montant')->default(0);

            /**
             * Clés étrangères principales
             */
            $table->foreignId('bureau_origine_id')
                ->constrained('bureaux')
                ->cascadeOnDelete();

            $table->foreignId('bureau_destinataire_id')
                ->constrained('bureaux')
                ->cascadeOnDelete();

            // feuille_route "directe" éventuellement (tu as aussi la pivot colis_feuille_route)
            $table->foreignId('feuille_route_id')
                ->nullable()
                ->constrained('feuille_routes')
                ->cascadeOnDelete();

            /**
             * Relations supplémentaires (cohérentes avec ton modèle)
             */

            // Agent de bureau qui a enregistré le colis
            $table->foreignId('agent_post_id')
                ->nullable()
                ->constrained('agent_posts')
                ->nullOnDelete();

            // Si tu utilises vraiment ces relations vers users :
            $table->foreignId('expediteur_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('destinataire_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Livreur associé au colis (pour une livraison à domicile par exemple)
             $table->foreignId('livreur_id')
             ->nullable()
             ->constrained('livreurs')
             ->nullOnDelete();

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
