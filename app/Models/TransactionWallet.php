<?php
// app/Models/TransactionWallet.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionWallet extends Model
{
    use HasFactory;

    protected $table = 'transactions_wallet';

    protected $fillable = [
        'entreprise_id',
        'montant',
        'solde_avant',
        'solde_apres',
        'type',
        'statut',
        'libelle',
        'description',
        'reference_externe',
        'reference_interne',
        'coli_id',
    ];

    // ========== RELATIONS ==========

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    public function colis()
    {
        return $this->belongsTo(Coli::class, 'coli_id');
    }

    // ========== SCOPES ==========

    public function scopeCredits($query)
    {
        return $query->where('type', 'credit');
    }

    public function scopeDebits($query)
    {
        return $query->where('type', 'debit');
    }

    public function scopeCompletes($query)
    {
        return $query->where('statut', 'complete');
    }

    // ========== MÉTHODES ==========

    /**
     * Formater le montant
     */
    public function getMontantFormateAttribute(): string
    {
        $montant = abs($this->montant);
        $signe = $this->montant > 0 ? '+' : '-';
        return $signe . ' ' . number_format($montant, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Type de transaction en français
     */
    public function getTypeLibelleAttribute(): string
    {
        return [
            'credit' => 'Crédit',
            'debit' => 'Débit',
        ][$this->type] ?? 'Inconnu';
    }
}
