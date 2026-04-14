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
        Schema::table('livraison_domiciles', function (Blueprint $table) {
            $table->integer('montant_encaisse')->default(0);
            $table->timestamp('date_paiement')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('livraison_domiciles', function (Blueprint $table) {
            $table->dropColumn(['montant_encaisse', 'date_paiement']);
        });
    }
};
