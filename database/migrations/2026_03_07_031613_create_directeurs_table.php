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
        Schema::create('directeurs', function (Blueprint $table) {
            $table->id();
            $table->string('maticule');

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bureau_id')->constrained('bureaux')->cascadeOnDelete();
            $table->foreignId('regle_tarif_id')->constrained('regle_tarifs')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('directeurs');
    }
};
