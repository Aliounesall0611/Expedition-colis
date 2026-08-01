<?php
// app/Models/User.php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    // ========== CONSTANTES POUR LES RÔLES ==========
    const ROLE_DIRECTEUR = 'DIRECTEUR';
    const ROLE_AGENT_POSTE = 'AGENT_POSTE';
    const ROLE_CONVOYEUR = 'CONVOYEUR';
    const ROLE_LIVREUR = 'LIVREUR';
    const ROLE_COMMERCANT = 'COMMERCANT'; // NOUVEAU

    // Liste des rôles valides (pour validation)
    const ROLES = [
        self::ROLE_DIRECTEUR,
        self::ROLE_AGENT_POSTE,
        self::ROLE_CONVOYEUR,
        self::ROLE_LIVREUR,
        self::ROLE_COMMERCANT,
    ];

    protected $fillable = [
        'nom',
        'email',
        'prenom',
        'password',
        'role',
        'telephone',    // Ajouté si vous l'utilisez
        'bureau_id',    // Ajouté
        'entreprise_id', // NOUVEAU
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ========== RELATIONS EXISTANTES ==========

    public function directeur()
    {
        return $this->hasOne(directeur::class);
    }

    public function agentPost()
    {
        return $this->hasOne(agent_post::class);
    }

    public function convoyeur()
    {
        return $this->hasOne(convoyeur::class);
    }

    public function livreur()
    {
        return $this->hasOne(livreur::class);
    }

    public function bureau()
    {
        return $this->belongsTo(Bureau::class, 'bureau_id');
    }

    //historique de statut
    public function historiqueStatut()
    {
        return $this->hasMany(historiqueStatu::class);
    }

    // ========== NOUVELLES RELATIONS POUR LE SYSTÈME PREMIUM ==========

    /**
     * Relation avec l'entreprise (pour les commerçants)
     */
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    /**
     * Les colis expédiés par cet utilisateur (pour les commerçants)
     */
    public function colisExpedies()
    {
        return $this->hasMany(coli::class, 'expediteur_id');
    }

    /**
     * Les notifications de l'utilisateur
     */
    public function notifications()
    {
        return $this->hasMany(NotificationAgent::class, 'user_id');
    }

    // ========== MÉTHODES DE VÉRIFICATION DES RÔLES ==========

    /**
     * Vérifie si l'utilisateur a un rôle spécifique
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Vérifie si l'utilisateur est un commerçant
     */
    public function isCommercant(): bool
    {
        return $this->role === self::ROLE_COMMERCANT;
    }

    /**
     * Vérifie si l'utilisateur est un agent de poste
     */
    public function isAgent(): bool
    {
        return $this->role === self::ROLE_AGENT_POSTE;
    }

    /**
     * Vérifie si l'utilisateur est un directeur
     */
    public function isDirecteur(): bool
    {
        return $this->role === self::ROLE_DIRECTEUR;
    }

    /**
     * Vérifie si l'utilisateur est un convoyeur
     */
    public function isConvoyeur(): bool
    {
        return $this->role === self::ROLE_CONVOYEUR;
    }

    /**
     * Vérifie si l'utilisateur est un livreur
     */
    public function isLivreur(): bool
    {
        return $this->role === self::ROLE_LIVREUR;
    }

    // ========== MÉTHODES POUR LE SYSTÈME PREMIUM ==========

    /**
     * Vérifie si l'utilisateur a un compte Premium
     */
    public function isPremium(): bool
    {
        return $this->entreprise && $this->entreprise->isPremium();
    }

    /**
     * Vérifie si l'utilisateur peut expédier des colis
     */
    public function peutExpedier(): bool
    {
        // Si c'est un commerçant, vérifier son entreprise
        if ($this->isCommercant()) {
            return $this->entreprise && $this->entreprise->peutExpedier();
        }
        // Pour les agents, ils peuvent toujours expédier
        return true;
    }

    /**
     * Vérifie si l'utilisateur peut accéder aux fonctionnalités Premium
     */
    public function peutAccederPremium(): bool
    {
        if (!$this->isCommercant()) {
            return false;
        }
        return $this->entreprise && $this->entreprise->isPremium();
    }

    // ========== ACCESSORS ==========

    /**
     * Obtenir le nom complet
     */
    public function getNomCompletAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    /**
     * Obtenir le rôle en français
     */
    public function getRoleLibelleAttribute(): string
    {
        return [
            'DIRECTEUR' => 'Directeur Régional',
            'AGENT_POSTE' => 'Agent de Poste',
            'CONVOYEUR' => 'Convoyeur',
            'LIVREUR' => 'Livreur',
            'COMMERCANT' => 'Commerçant',
        ][$this->role] ?? 'Inconnu';
    }

    /**
     * Obtenir le statut Premium en français
     */
    public function getStatutPremiumLibelleAttribute(): string
    {
        if (!$this->isCommercant()) {
            return 'Non applicable';
        }
        if (!$this->entreprise) {
            return 'Aucune entreprise';
        }
        return $this->entreprise->statut_libelle;
    }

    /**
     * Vérifier si l'utilisateur est un utilisateur interne (agent, directeur, etc.)
     */
    public function isInterne(): bool
    {
        return in_array($this->role, [
            self::ROLE_DIRECTEUR,
            self::ROLE_AGENT_POSTE,
            self::ROLE_CONVOYEUR,
            self::ROLE_LIVREUR,
        ]);
    }

    /**
     * Vérifier si l'utilisateur est un client externe (commerçant)
     */
    public function isExterne(): bool
    {
        return $this->role === self::ROLE_COMMERCANT;
    }

    // ========== SCOPES ==========

    /**
     * Scope pour les utilisateurs commerçants
     */
    public function scopeCommercants($query)
    {
        return $query->where('role', self::ROLE_COMMERCANT);
    }

    /**
     * Scope pour les utilisateurs Premium
     */
    public function scopePremium($query)
    {
        return $query->whereHas('entreprise', function ($q) {
            $q->where('statut_compte', 'premium_actif')
              ->where('premium_expire_at', '>', now());
        });
    }

    /**
     * Scope pour les utilisateurs actifs (non suspendus)
     */
    public function scopeActifs($query)
    {
        return $query->whereDoesntHave('entreprise', function ($q) {
            $q->where('statut_compte', 'suspendu');
        });
    }

    // ========== AUTRES MÉTHODES ==========

    /**
     * Envoyer la notification de réinitialisation de mot de passe.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Vérifier si l'utilisateur appartient à un bureau spécifique
     */
    public function appartientAuBureau(int $bureauId): bool
    {
        return $this->bureau_id === $bureauId;
    }

    /**
     * Obtenir le bureau de l'utilisateur (pour les agents)
     */
    public function getBureauNomAttribute(): ?string
    {
        return $this->bureau ? $this->bureau->nom : null;
    }

    /**
     * Obtenir l'entreprise de l'utilisateur (pour les commerçants)
     */
    public function getEntrepriseNomAttribute(): ?string
    {
        return $this->entreprise ? $this->entreprise->nom_commercial : null;
    }

    /**
 * Générer un code de parrainage unique
 */
public function genererCodeParrainage()
{
    $this->code_parrainage = 'PAR-' . strtoupper(substr($this->prenom, 0, 2)) . '-' . strtoupper(uniqid());
    $this->save();
    return $this->code_parrainage;
}

/**
 * Vérifier si l'utilisateur a un code de parrainage
 */
public function hasParrainageCode()
{
    return !is_null($this->code_parrainage);
}

/**
 * Obtenir le lien de parrainage
 */
public function getParrainageLink()
{
    if (!$this->code_parrainage) {
        $this->genererCodeParrainage();
    }
    return route('commercant.register', ['code' => $this->code_parrainage]);
}

/**
 * Relation avec les filleuls
 */
public function filleuls()
{
    return $this->hasMany(Parrainage::class, 'parrain_id');
}

/**
 * Relation avec le parrain
 */
public function parrain()
{
    return $this->hasOne(Parrainage::class, 'filleul_id');
}
}