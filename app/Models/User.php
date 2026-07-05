<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    const ROLE_DIRECTEUR = 'DIRECTEUR';
    const ROLE_AGENT_POSTE = 'AGENT_POSTE';
    const ROLE_CONVOYEUR = 'CONVOYEUR';
    const ROLE_LIVREUR = 'LIVREUR';

    protected $fillable = [
        'nom',
        'email',
        'prenom',
        'password',
        'role',
    ];

    //roles
    public function directeur(){
        return $this->hasOne(directeur::class);
    }
    public function agentPost(){
        return $this->hasOne(agent_post::class);
    }
    public function convoyeur(){
        return $this->hasOne(convoyeur::class);
    }
    public function livreur(){
        return $this->hasOne(livreur::class);
    }
    public function bureau()
{
    return $this->belongsTo(\App\Models\Bureau::class,'bureau_id');
}

    //historique de satut
    public function historiqueStatut(){
        return $this->hasMany(historiqueStatu::class);
    }

    //Si user est livre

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
}