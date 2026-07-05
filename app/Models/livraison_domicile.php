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
 * Liste des états avec leurs libellés
 */
public static function getEtatsListe()
{
    return [
        'EN_ATTENTE_AFFECTATION' => 'En attente d\'affectation',
        'ASSIGNEE' => 'Assignée',
        'EN_COURS' => 'En cours de livraison',
        'LIVRE' => 'Livrée avec succès',
        'ECHEC' => 'Échec de livraison',
    ];
}

/**
 * Obtenir le libellé d'un état
 */
public static function getEtatLibelle($etat)
{
    return self::getEtatsListe()[$etat] ?? $etat;
}

/**
 * Obtenir la couleur d'un état
 */
public static function getEtatCouleur($etat)
{
    return match ($etat) {
        'EN_ATTENTE_AFFECTATION' => 'secondary',
        'ASSIGNEE' => 'primary',
        'EN_COURS' => 'info',
        'LIVRE' => 'success',
        'ECHEC' => 'danger',
        default => 'secondary'
    };
}

/**
 * Obtenir l'icône d'un état
 */
public static function getEtatIcone($etat)
{
    return match ($etat) {
        'EN_ATTENTE_AFFECTATION' => 'fa-clock',
        'ASSIGNEE' => 'fa-check-circle',
        'EN_COURS' => 'fa-truck',
        'LIVRE' => 'fa-check-circle',
        'ECHEC' => 'fa-times-circle',
        default => 'fa-circle'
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