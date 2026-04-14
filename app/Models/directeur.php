<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class directeur extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'matricule',
        'bureau_id',
        'regle_tarif_id',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    //gestion des personnel
    public function agentPost(){
        return $this->hasMany(agent_post::class);
    }
    public function convoyeur(){
        return $this->hasMany(convoyeur::class);
    }
    public function livreur(){
        return $this->hasMany(livreur::class);
    }

    //creation de bureaux
    public function bureau(){
        return $this->hasMany(Bureau::class);
    }

    //Definition des regles de tarifs
    public function regles(){
        return $this->hasMany(regle_tarif::class);
    }
}
