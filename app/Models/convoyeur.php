<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class convoyeur extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricule',
        'num_permis',
        'exp_permis',
        'typeVehicule',
        'immatriculation',
        'user_id',
        'vehicule_id',
        'directeur_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function directeur(){
        return $this->belongsTo(directeur::class);
    }
    public function vehicule(){
        return $this->belongsTo(vehicule::class);
    }
    public function feuilleRoute(){
        return $this->hasMany(feuilleRoute::class);
    }
}