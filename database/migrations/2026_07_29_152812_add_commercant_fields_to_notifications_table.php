<?php
// database/migrations/YYYY_MM_DD_add_commercant_fields_to_notifications_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('notifications_agents', function (Blueprint $table) {
            // Nouveaux champs pour les commerçants
            if (!Schema::hasColumn('notifications_agents', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('notifications_agents', 'entreprise_id')) {
                $table->foreignId('entreprise_id')->nullable()->after('user_id')->constrained('entreprises')->nullOnDelete();
            }

            if (!Schema::hasColumn('notifications_agents', 'action_url')) {
                $table->string('action_url')->nullable()->after('lien');
            }

            if (!Schema::hasColumn('notifications_agents', 'action_label')) {
                $table->string('action_label')->nullable()->after('action_url');
            }

            if (!Schema::hasColumn('notifications_agents', 'data')) {
                $table->json('data')->nullable()->after('action_label');
            }

            if (!Schema::hasColumn('notifications_agents', 'scheduled_at')) {
                $table->timestamp('scheduled_at')->nullable()->after('data');
            }

            // Ajouter des index pour les performances
            $table->index(['user_id', 'is_read']);
            $table->index(['agent_post_id', 'is_read']);
            $table->index(['type']);
            $table->index(['scheduled_at']);
        });
    }

    public function down()
    {
        Schema::table('notifications_agents', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['entreprise_id']);

            $table->dropColumn([
                'user_id',
                'entreprise_id',
                'action_url',
                'action_label',
                'data',
                'scheduled_at',
            ]);
        });
    }
};