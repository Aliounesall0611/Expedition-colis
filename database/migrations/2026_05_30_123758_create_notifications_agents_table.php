<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications_agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_post_id')->constrained('agent_posts')->onDelete('cascade');
            $table->string('type'); // 'RETOUR_URGENT', 'DELAI_PROCHES', 'RETOUR_INITIE', etc.
            $table->string('title');
            $table->text('message');
            $table->string('lien')->nullable();
            $table->foreignId('coli_id')->nullable()->constrained('colis')->onDelete('cascade');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications_agents');
    }
};