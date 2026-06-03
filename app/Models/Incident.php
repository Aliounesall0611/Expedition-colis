<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    protected $table = 'incidents';

    protected $fillable = [
        'feuille_route_id',
        'convoyeur_id',
        'motif',
        'statut',
        'date_signalement',
        'note_traitement',
        'solution',
        'traite_par',
        'resolu_par',
        'date_traitement',
        'date_resolution'
    ];

    protected $casts = [
        'date_signalement' => 'datetime',
        'date_traitement' => 'datetime',
        'date_resolution' => 'datetime',
    ];

    /**
     * Relation avec la feuille de route
     */
    public function feuilleRoute(): BelongsTo
    {
        return $this->belongsTo(feuilleRoute::class);
    }

    /**
     * Relation avec le convoyeur
     */
    public function convoyeur(): BelongsTo
    {
        return $this->belongsTo(convoyeur::class);
    }

    /**
     * Relation avec l'utilisateur qui a traité l'incident
     */
    public function traitePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traite_par');
    }

    /**
     * Relation avec l'utilisateur qui a résolu l'incident
     */
    public function resoluPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolu_par');
    }
}
