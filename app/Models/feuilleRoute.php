<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class feuilleRoute extends Model
{
    use HasFactory;

     protected $table = 'feuille_routes';

    protected $fillable = [
        'reference',
        'reference_colis',
        'convoyeur_id',
        'bureau_depart_id',
        'bureau_arrivee_id',
        'date',
        'etat',
        'contenu',
        'bureau_exp',
        'bureau_dest',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    /**
     * Accesseur pour le libellé lisible de l'état
     */
    public function getEtatLabelAttribute()
    {
        return match ($this->etat) {
            'PANIFIER' => 'Planifié',
            'EN_COURS' => 'En cours de transport',
            'TERMINER' => 'Terminé',
            default => $this->etat,
        };
    }

    /**
     * Accesseur pour la date formatée
     */
    public function getDateFormattedAttribute()
    {
        return $this->date ? $this->date->format('d/m/Y') : '-';
    }

    public function convoyeur(){
        return $this->belongsTo(convoyeur::class,'convoyeur_id');
    }
    public function bureauDepart(){
        return $this->belongsTo(Bureau::class, 'bureau_depart_id');
    }
    public function bureauArrivee(){
        return $this->belongsTo(Bureau::class, 'bureau_arrivee_id');
    }
    public function colis(){
        return $this->belongsToMany(coli::class, 'colis_feuille_route');
    }
}
