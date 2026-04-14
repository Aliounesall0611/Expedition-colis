<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class coli extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'destinataire_nom',
        'destinataire_prenom',
        'destinataire_telephone',
        'contenu',
        'poids',
        'natureColis',
        'statuCourant',
        'dateCreation',
        'dateArriveDest',
        'datelimite',
        'modeRetrait',
        'modePaiement',
        'statuPaiement',
        'bureau_origine_id',
        'bureau_destinataire_id',
        'feuille_route_id',
        'montant',
    ];

    public function bureauOrigine(){
        return $this->belongsTo(Bureau::class, 'bureau_origine_id');
        }
    public function bureauDestinataire(){
        return $this->belongsTo(Bureau::class, 'bureau_destinataire_id');
        }
    public function expediteur(){
        return $this->belongsTo(User::class, 'expediteur_id');
        }
    public function destinataire(){
        return $this->belongsTo(User::class, 'destinataire_id');
        }
    public function paiements(){
        return $this->hasMany(paiement::class);
        }
    public function historiques(){
        return $this->hasMany(historiqueStatu::class);
        }

    public function livraisonDomicile(){
        return $this->hasOne(livraison_domicile::class, 'coli_id','id');
        }
    public function feuillesRoute(){
        return $this->belongsToMany(feuilleRoute::class, 'colis_feuille_route');
    }
}
