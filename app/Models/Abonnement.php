<?php
// app/Models/Abonnement.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abonnement extends Model
{
    use HasFactory;

    protected $fillable = [
        'entreprise_id',
        'type',
        'forfait',
        'montant_ht',
        'montant_ttc',
        'tva',
        'date_debut',
        'date_fin',
        'statut_paiement',
        'reference_paiement',
        'moyen_paiement',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
    ];

    // ========== RELATIONS ==========

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    // ========== SCOPES ==========

    public function scopeActif($query)
    {
        return $query->where('statut_paiement', 'paye')
                     ->where('date_fin', '>=', now());
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut_paiement', 'en_attente');
    }

    // ========== MÉTHODES ==========

    /**
     * Vérifie si l'abonnement est encore valide
     */
    public function estValide(): bool
    {
        return $this->statut_paiement === 'paye' && $this->date_fin->isFuture();
    }

    /**
     * Vérifie si l'abonnement est expiré
     */
    public function estExpire(): bool
    {
        return $this->date_fin->isPast();
    }

    /**
     * Jours restants avant expiration
     */
    public function getJoursRestantsAttribute(): int
    {
        if ($this->estExpire()) {
            return 0;
        }
        return now()->diffInDays($this->date_fin);
    }

    /**
     * Libellé du forfait
     */
    public function getForfaitLibelleAttribute(): string
    {
        return [
            'standard' => 'Standard',
            'business' => 'Business',
            'enterprise' => 'Enterprise',
        ][$this->forfait] ?? 'Standard';
    }
}