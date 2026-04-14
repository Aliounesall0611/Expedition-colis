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
        Schema::table('bureaux', function (Blueprint $table) {
            if (Schema::hasColumn('bureaux', 'ville')) {
                $table->dropColumn('ville');
            }
            if (Schema::hasColumn('bureaux', 'region')) {
                $table->dropColumn('region');
            }
            if (Schema::hasColumn('bureaux', 'departement')) {
                $table->dropColumn('departement');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bureaux', function (Blueprint $table) {
            $table->string('ville')->nullable(false);
            $table->string('region')->nullable(false);
            $table->string('departement')->nullable(false);
        });
    }
};
