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
        Schema::create('agent_posts', function (Blueprint $table) {
            $table->id();
            //attributs specifiques a l'agent
            $table->string('matricule')->unique();
            $table->string('bureau_affecte');

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bureau_id')->constrained('bureaux')->cascadeOnDelete();
           $table->foreignId('directeur_id')->nullable()->constrained('directeurs')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_posts');
    }
};