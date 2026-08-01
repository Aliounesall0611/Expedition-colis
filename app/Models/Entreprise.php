<?php
// app/Models/Entreprise.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entreprise extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom_commercial',
        'raison_sociale',
        'ninea',
        'email_pro',
        'telephone_pro',
        'adresse_siege',
        'statut_compte',
        'premium_debut_at',
        'premium_expire_at',
        'wallet_balance',
        'logo',
        'preferences',
        'gerant_id',
    ];

    protected $casts = [
        'preferences' => 'array',
        'premium_debut_at' => 'datetime',
        'premium_expire_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========== RELATIONS ==========

    public function gerant()
    {
        return $this->belongsTo(User::class, 'gerant_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class);
    }

    public function transactions()
    {
        return $this->hasMany(TransactionWallet::class);
    }

    public function clesApi()
    {
        return $this->hasMany(CleApi::class);
    }

    // ========== MÉTHODES ==========

    /**
     * Vérifie si l'entreprise a un compte Premium actif
     */
    public function isPremium(): bool
    {
        return $this->statut_compte === 'premium_actif'
               && $this->premium_expire_at
               && $this->premium_expire_at->isFuture();
    }

    /**
     * Vérifie si l'entreprise est en période d'essai
     */
    public function isEnEssai(): bool
    {
        return $this->statut_compte === 'premium_essai';
    }

    /**
     * Vérifie si le compte est actif (peut faire des opérations)
     */
    public function isActif(): bool
    {
        return in_array($this->statut_compte, ['gratuit', 'premium_essai', 'premium_actif']);
    }

    /**
     * Débite le wallet
     */
    public function debiterWallet(int $montant, string $description = null, int $coliId = null): bool
    {
        if ($this->wallet_balance < $montant) {
            throw new \Exception('Solde insuffisant dans le wallet.');
        }

        $soldeAvant = $this->wallet_balance;
        $this->wallet_balance -= $montant;
        $this->save();

        TransactionWallet::create([
            'entreprise_id' => $this->id,
            'montant' => -$montant,
            'solde_avant' => $soldeAvant,
            'solde_apres' => $this->wallet_balance,
            'type' => 'debit',
            'statut' => 'complete',
            'libelle' => 'Débit wallet',
            'description' => $description,
            'coli_id' => $coliId,
        ]);

        return true;
    }

    /**
     * Crédite le wallet
     */
    public function crediterWallet(int $montant, string $description = null, string $referenceExterne = null): bool
    {
        $soldeAvant = $this->wallet_balance;
        $this->wallet_balance += $montant;
        $this->save();

        TransactionWallet::create([
            'entreprise_id' => $this->id,
            'montant' => $montant,
            'solde_avant' => $soldeAvant,
            'solde_apres' => $this->wallet_balance,
            'type' => 'credit',
            'statut' => 'complete',
            'libelle' => 'Crédit wallet',
            'description' => $description,
            'reference_externe' => $referenceExterne,
        ]);

        return true;
    }

    /**
     * Obtenir le solde formaté
     */
    public function getSoldeFormateAttribute(): string
    {
        return number_format($this->wallet_balance, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Obtenir le statut du compte en français
     */
    public function getStatutLibelleAttribute(): string
    {
        return [
            'gratuit' => 'Gratuit',
            'premium_essai' => 'Premium (Essai)',
            'premium_actif' => 'Premium Actif',
            'suspendu' => 'Suspendu',
            'expire' => 'Expiré',
        ][$this->statut_compte] ?? 'Inconnu';
    }

    /**
     * Vérifier si le compte peut expédier des colis
     */
    public function peutExpedier(): bool
    {
        return $this->isActif() && $this->wallet_balance >= 0;
    }
}
