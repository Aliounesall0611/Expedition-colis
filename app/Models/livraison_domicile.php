<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class livraison_domicile extends Model
{
    use HasFactory;

     protected $fillable = [
        'coli_id',
        'livreur_id',
        'vehicule_id',
        'adresse',
        'repere',
        'telephoneClient',
        'etat',
        'numId',
        'motifEchec',
        'date',
    ];

    /**
     * Accesseur pour le libellé lisible de l'état
     */
    public function getEtatLabelAttribute()
    {
        return match ($this->etat) {
            'EN_ATTENTE_AFFECTATION' => '⏳ En attente d\'affectation',
            'ASSIGNEE' => '📋 Assignée',
            'EN_COURS' => '🚚 En cours de livraison',
            'LIVRE' => '✅ Livrée',
            'ECHEC' => '❌ Échec de livraison',
            default => $this->etat,
        };
    }

    /**
     * Accesseur pour le libellé lisible avec badge
     */
    public function getEtatBadgeAttribute()
    {
        return match ($this->etat) {
            'EN_ATTENTE_AFFECTATION' => '<span class="badge bg-secondary"><i class="fas fa-clock me-1"></i>En attente d\'affectation</span>',
            'ASSIGNEE' => '<span class="badge bg-primary"><i class="fas fa-check-circle me-1"></i>Assignée</span>',
            'EN_COURS' => '<span class="badge bg-info"><i class="fas fa-truck me-1"></i>En cours</span>',
            'LIVRE' => '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Livrée</span>',
            'ECHEC' => '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Échec</span>',
            default => '<span class="badge bg-secondary">' . $this->etat . '</span>',
        };
    }

    public function colis(){
        return $this->belongsTo(coli::class,'coli_id','id');
    }
    public function livreur(){
        return $this->belongsTo(livreur::class,'livreur_id');
    }
    public function vehicule(){
        return $this->belongsTo(vehicule::class,'vehicule_id');
    }
}