<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class coli extends Model
{
    protected $table = 'colis';
    protected $dates = ['dateCreation', 'dateArriveDest', 'datelimite'];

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

    public static function natureLabels(): array
    {
        return [
            'COLIS'   => 'Colis',
            'COURIER' => 'Courrier',
        ];
    }

    public static function statutLabels(): array
    {
        return [
            'ENREGISTRE'              => 'Enregistré au bureau d’origine',
            'EN_EXPEDITION'           => 'En cours d’acheminement',
            'ARRIVE_AU_BUREAU_DEST'   => 'Arrivé au bureau destinataire',
            'PRET_RETRAIT_BUREAU'     => 'Prêt pour retrait au bureau',
            'EN_ATTENTE_LIVRAISON_DOM'=> 'En attente de préparation de livraison à domicile',
            'EN_LIVRAISON_DOM'        => 'En cours de livraison à domicile',
            'LIVRE_BUREAU'            => 'Retiré au guichet',
            'LIVRE_DOMICILE'          => 'Livré à domicile',
            'ECHEC_LIVRAISON_DOM'     => 'Échec de livraison à domicile',
            'EN_RETOUR_ORIGINE'       => 'En cours de retour vers l’origine',
            'RETOURNE_ORIGINE'        => 'Retourné au bureau d’origine',
        ];
    }

    public static function modeRetraitLabels(): array
    {
        return [
            'BUREAU'   => 'Retrait au bureau',
            'DOMICILE' => 'Livraison à domicile',
        ];
    }

    public static function modePaiementLabels(): array
    {
        return [
            'A_LENVOI'  => 'Payé à l’envoi',
            'RECEPTION' => 'Paiement à la livraison',
        ];
    }

    public static function statutPaiementLabels(): array
    {
        return [
            'PAYE'     => 'Payé',
            'NON_PAYE' => 'Non payé',
        ];
    }

    // Accessors pratiques pour un colis donné
    public function getNatureColisLabelAttribute(): string
    {
        $map = self::natureLabels();
        return $map[$this->natureColis] ?? $this->natureColis;
    }

    public function getStatuCourantLabelAttribute(): string
    {
        $map = self::statutLabels();
        return $map[$this->statuCourant] ?? $this->statuCourant;
    }

    public function getModeRetraitLabelAttribute(): string
    {
        $map = self::modeRetraitLabels();
        return $map[$this->modeRetrait] ?? $this->modeRetrait;
    }

    public function getModePaiementLabelAttribute(): string
    {
        $map = self::modePaiementLabels();
        return $map[$this->modePaiement] ?? $this->modePaiement;
    }

    public function getStatuPaiementLabelAttribute(): string
    {
        $map = self::statutPaiementLabels();
        return $map[$this->statuPaiement] ?? $this->statuPaiement;
    }

    public function agent()
    {
        return $this->belongsTo(agent_post::class, 'agent_post_id');
    }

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
