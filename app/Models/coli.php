<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class coli extends Model
{
    protected $table = 'colis';
    protected $casts = [
        'dateCreation' => 'date',
        'dateArriveDest' => 'date',
        'datelimite' => 'date',
        'dateRetrait' => 'date',
        'dateRetourInitie' => 'date',
    ];

    use HasFactory;

    protected $fillable = [
        'reference',
        'expediteur_nom',
        'expediteur_prenom',
        'expediteur_telephone',
        'destinataire_nom',
        'destinataire_prenom',
        'destinataire_telephone',
        'destinataire_type_piece',
        'destinataire_num_piece',
        'contenu',
        'poids',
        'natureColis',
        'statuCourant',
        'dateCreation',
        'dateArriveDest',
        'datelimite',
        'dateRetrait',
        'dateRetourInitie',
        'modeRetrait',
        'modePaiement',
        'statuPaiement',
        'montant',
        'bureau_origine_id',
        'bureau_destinataire_id',
        'feuille_route_id',
        'agent_post_id',
        'livreur_id',
        'expediteur_id',
        'adresse_livraison',
        'repere_livraison',
    ];

    /**
     * Labels pour les types de nature de colis
     */
    public static function natureLabels(): array
    {
        return [
            'COLIS'   => 'Colis',
            'COURIER' => 'Courrier',
        ];
    }

    /**
     * Labels pour les statuts des colis - AJOUT DU NOUVEAU STATUT
     */
    public static function statutLabels(): array
    {
        return [
            'ENREGISTRE'              => 'Enregistré au bureau d\'origine',
            'EN_ATTENTE_EXPEDITION'   => 'En attente d\'expédition', // ← NOUVEAU STATUT
            'EN_EXPEDITION'           => 'En cours d\'acheminement',
            'ARRIVE_AU_BUREAU_DEST'   => 'Arrivé au bureau destinataire',
            'PRET_RETRAIT_BUREAU'     => 'Prêt pour retrait au bureau',
            'EN_ATTENTE_LIVRAISON_DOM'=> 'En attente de préparation de livraison à domicile',
            'EN_LIVRAISON_DOM'        => 'En cours de livraison à domicile',
            'LIVRE_BUREAU'            => 'Retiré au guichet',
            'LIVRE_DOMICILE'          => 'Livré à domicile',
            'ECHEC_LIVRAISON_DOM'     => 'Échec de livraison à domicile',
            'EN_RETOUR_ORIGINE'       => 'En cours de retour vers l\'origine',
            'RETOURNE_ORIGINE'        => 'Retourné au bureau d\'origine',
            'ANNULE'                  => 'Annulé', // ← Ajout du statut annulé
        ];
    }

    /**
     * Labels pour les modes de retrait
     */
    public static function modeRetraitLabels(): array
    {
        return [
            'BUREAU'   => 'Retrait au bureau',
            'DOMICILE' => 'Livraison à domicile',
        ];
    }

    /**
     * Labels pour les modes de paiement
     */
    public static function modePaiementLabels(): array
    {
        return [
            'A_LENVOI'  => 'Payé à l\'envoi',
            'RECEPTION' => 'Paiement à la livraison',
        ];
    }

    /**
     * Labels pour les statuts de paiement
     */
    public static function statutPaiementLabels(): array
    {
        return [
            'PAYE'     => 'Payé',
            'NON_PAYE' => 'Non payé',
        ];
    }

    /**
     * Accesseurs pratiques pour un colis donné
     */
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

    /**
     * Vérifier si le colis peut être mis dans un sac
     */
    public function canBeInSac(): bool
    {
        return $this->statuCourant === 'ENREGISTRE' && is_null($this->feuille_route_id);
    }

    /**
     * Vérifier si le colis est en attente d'expédition
     */
    public function isWaitingForExpedition(): bool
    {
        return $this->statuCourant === 'EN_ATTENTE_EXPEDITION';
    }

    /**
     * Vérifier si le colis est en cours d'expédition
     */
    public function isInExpedition(): bool
    {
        return $this->statuCourant === 'EN_EXPEDITION';
    }

    /**
     * Vérifier si le colis est livré
     */
    public function isDelivered(): bool
    {
        return in_array($this->statuCourant, ['LIVRE_BUREAU', 'LIVRE_DOMICILE']);
    }

    /**
     * Relations
     */
    public function agent()
    {
        return $this->belongsTo(agent_post::class, 'agent_post_id');
    }

    public function bureauOrigine()
    {
        return $this->belongsTo(Bureau::class, 'bureau_origine_id');
    }

    public function bureauDestinataire()
    {
        return $this->belongsTo(Bureau::class, 'bureau_destinataire_id');
    }

    public function expediteur()
    {
        return $this->belongsTo(User::class, 'expediteur_id');
    }

    public function destinataire()
    {
        return $this->belongsTo(User::class, 'destinataire_id');
    }

    public function paiements()
    {
        return $this->hasMany(paiement::class);
    }

    public function historiques()
    {
        return $this->hasMany(historiqueStatu::class, 'coli_id');
    }

    public function livraisonDomicile()
    {
        return $this->hasOne(livraison_domicile::class, 'coli_id', 'id');
    }

    public function feuilleRoute()
    {
        return $this->belongsTo(feuilleRoute::class, 'feuille_route_id');
    }
}
