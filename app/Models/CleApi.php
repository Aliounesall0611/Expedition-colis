<?php
// app/Models/CleApi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CleApi extends Model
{
    use HasFactory;

    protected $table = 'cles_api';

    protected $fillable = [
        'entreprise_id',
        'nom',
        'cle_publique',
        'cle_secrete',
        'dernier_usage_at',
        'expire_at',
        'actif',
        'rate_limit',
    ];

    protected $casts = [
        'dernier_usage_at' => 'datetime',
        'expire_at' => 'datetime',
        'actif' => 'boolean',
    ];

    // ========== RELATIONS ==========

    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    // ========== MÉTHODES ==========

    /**
     * Générer une nouvelle clé API
     */
    public static function genererNouvelleCle(int $entrepriseId, string $nom = 'Clé par défaut'): self
    {
        return self::create([
            'entreprise_id' => $entrepriseId,
            'nom' => $nom,
            'cle_publique' => bin2hex(random_bytes(32)),
            'cle_secrete' => bin2hex(random_bytes(64)),
            'actif' => true,
            'rate_limit' => 1000,
        ]);
    }

    /**
     * Vérifier si la clé est encore valide
     */
    public function estValide(): bool
    {
        return $this->actif && ($this->expire_at === null || $this->expire_at->isFuture());
    }

    /**
     * Enregistrer un usage
     */
    public function enregistrerUsage(): void
    {
        $this->dernier_usage_at = now();
        $this->save();
    }
}
