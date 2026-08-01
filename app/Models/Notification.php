<?php
// app/Models/Notification.php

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
        'read_at',
        // Nouveaux champs pour les commerçants
        'user_id',
        'entreprise_id',
        'action_url',
        'action_label',
        'data',
        'scheduled_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'scheduled_at' => 'datetime',
        'data' => 'array',
    ];

    // ========== RELATIONS EXISTANTES ==========

    public function agentPost(): BelongsTo
    {
        return $this->belongsTo(agent_post::class);
    }

    public function colis(): BelongsTo
    {
        return $this->belongsTo(coli::class);
    }

    // ========== NOUVELLES RELATIONS ==========

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class);
    }

    // ========== SCOPES ==========

    /**
     * Filtrer les notifications non lues
     */
    public function scopeNonLues($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Filtrer les notifications lues
     */
    public function scopeLues($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Filtrer par type
     */
    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Filtrer pour un utilisateur spécifique
     */
    public function scopePourUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Filtrer pour un commerçant (agent)
     */
    public function scopePourAgent($query, $agentPostId)
    {
        return $query->where('agent_post_id', $agentPostId);
    }

    /**
     * Filtrer les notifications planifiées
     */
    public function scopePlanifiees($query)
    {
        return $query->whereNotNull('scheduled_at')
                     ->where('scheduled_at', '>', now());
    }

    /**
     * Filtrer les notifications à envoyer
     */
    public function scopeAEnvoyer($query)
    {
        return $query->whereNotNull('scheduled_at')
                     ->where('scheduled_at', '<=', now())
                     ->where('is_read', false);
    }

    // ========== MÉTHODES ==========

    /**
     * Marquer comme lue
     */
    public function marquerCommeLue()
    {
        $this->is_read = true;
        $this->read_at = now();
        $this->save();
        return $this;
    }

    /**
     * Marquer comme non lue
     */
    public function marquerCommeNonLue()
    {
        $this->is_read = false;
        $this->read_at = null;
        $this->save();
        return $this;
    }

    /**
     * Vérifier si la notification est lue
     */
    public function estLue(): bool
    {
        return $this->is_read;
    }

    /**
     * Vérifier si la notification est planifiée
     */
    public function estPlanifiee(): bool
    {
        return !is_null($this->scheduled_at) && $this->scheduled_at->isFuture();
    }

    /**
     * Obtenir l'icône en fonction du type
     */
    public function getIconeAttribute(): string
    {
        return [
            'system' => 'fa-server',
            'payment' => 'fa-credit-card',
            'premium' => 'fa-crown',
            'delivery' => 'fa-truck',
            'admin' => 'fa-user-shield',
            'RETOUR_URGENT' => 'fa-exclamation-triangle',
            'DELAI_PROCHES' => 'fa-clock',
            'RETOUR_INITIE' => 'fa-undo',
            'LIVRAISON_TERMINEE' => 'fa-check-circle',
            'ECHEC_LIVRAISON' => 'fa-times-circle',
        ][$this->type] ?? 'fa-bell';
    }

    /**
     * Obtenir la couleur en fonction du type
     */
    public function getCouleurAttribute(): string
    {
        return [
            'system' => '#6c757d',
            'payment' => '#28a745',
            'premium' => '#ffd078',
            'delivery' => '#17a2b8',
            'admin' => '#6610f2',
            'RETOUR_URGENT' => '#dc3545',
            'DELAI_PROCHES' => '#ffc107',
            'RETOUR_INITIE' => '#ff9f00',
            'LIVRAISON_TERMINEE' => '#28a745',
            'ECHEC_LIVRAISON' => '#dc3545',
        ][$this->type] ?? '#6c757d';
    }

    // ========== MÉTHODES STATIQUES ==========

    /**
     * Créer une notification pour un commerçant
     */
    public static function createForCommercant($userId, $data): self
    {
        return self::create([
            'user_id' => $userId,
            'entreprise_id' => $data['entreprise_id'] ?? null,
            'type' => $data['type'] ?? 'system',
            'title' => $data['title'],
            'message' => $data['message'],
            'action_url' => $data['action_url'] ?? null,
            'action_label' => $data['action_label'] ?? null,
            'lien' => $data['action_url'] ?? null, // Compatibilité avec l'ancien système
            'data' => $data['data'] ?? null,
            'scheduled_at' => $data['scheduled_at'] ?? null,
            'coli_id' => $data['coli_id'] ?? null,
        ]);
    }

    /**
     * Créer une notification pour un agent
     */
    public static function createForAgent($agentPostId, $data): self
    {
        return self::create([
            'agent_post_id' => $agentPostId,
            'type' => $data['type'] ?? 'system',
            'title' => $data['title'],
            'message' => $data['message'],
            'lien' => $data['lien'] ?? null,
            'coli_id' => $data['coli_id'] ?? null,
            'is_read' => false,
        ]);
    }

    /**
     * Envoyer une notification à plusieurs commerçants
     */
    public static function sendToCommercants($userIds, $data): int
    {
        $notifications = [];
        $now = now();

        foreach ($userIds as $userId) {
            $notifications[] = [
                'user_id' => $userId,
                'entreprise_id' => $data['entreprise_id'] ?? null,
                'type' => $data['type'] ?? 'system',
                'title' => $data['title'],
                'message' => $data['message'],
                'action_url' => $data['action_url'] ?? null,
                'action_label' => $data['action_label'] ?? null,
                'lien' => $data['action_url'] ?? null,
                'data' => json_encode($data['data'] ?? null),
                'scheduled_at' => $data['scheduled_at'] ?? null,
                'coli_id' => $data['coli_id'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return self::insert($notifications) ? count($notifications) : 0;
    }

    /**
     * Envoyer une notification à plusieurs agents
     */
    public static function sendToAgents($agentPostIds, $data): int
    {
        $notifications = [];
        $now = now();

        foreach ($agentPostIds as $agentPostId) {
            $notifications[] = [
                'agent_post_id' => $agentPostId,
                'type' => $data['type'] ?? 'system',
                'title' => $data['title'],
                'message' => $data['message'],
                'lien' => $data['lien'] ?? null,
                'coli_id' => $data['coli_id'] ?? null,
                'is_read' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        return self::insert($notifications) ? count($notifications) : 0;
    }
}