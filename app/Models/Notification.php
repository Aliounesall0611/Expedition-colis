<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $table = 'notifications_agents';

    protected $fillable = [
        'agent_post_id',
        'type',
        'title',
        'message',
        'lien',
        'coli_id',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function agentPost(): BelongsTo
    {
        return $this->belongsTo(agent_post::class);
    }

    public function colis(): BelongsTo
    {
        return $this->belongsTo(coli::class);
    }
}