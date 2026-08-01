<?php
// database/migrations/YYYY_MM_DD_create_parrainages_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('parrainages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parrain_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('filleul_id')->constrained('users')->onDelete('cascade');
            $table->string('code_parrainage')->unique();
            $table->integer('recompense')->default(0);
            $table->enum('statut', ['en_attente', 'valide', 'recompense'])->default('en_attente');
            $table->timestamp('date_validation')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('code_parrainage')->unique()->nullable()->after('role');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('code_parrainage');
        });
        Schema::dropIfExists('parrainages');
    }
};
