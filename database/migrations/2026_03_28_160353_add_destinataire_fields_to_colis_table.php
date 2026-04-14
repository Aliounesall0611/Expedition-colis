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
        Schema::table('colis', function (Blueprint $table) {
            $table->string('destinataire_nom')->after('reference');
            $table->string('destinataire_prenom')->after('destinataire_nom');
            $table->string('destinataire_telephone')->after('destinataire_prenom');
          //  $table->string('destinataire_IDCard')->after('destinataire_telephone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('colis', function (Blueprint $table) {
             $table->dropColumn([
                'destinataire_nom',
                'destinataire_prenom',
                'destinataire_telephone',
            //    'destinataire_IDCard',
            ]);
        });
    }
};