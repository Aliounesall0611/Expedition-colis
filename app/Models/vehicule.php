<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vehicule extends Model
{
    use HasFactory;

    protected $fillable = [
        'immatriculation',
        'typeVehicule',
        'capaciteMax',
        'actif'
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function convoyeurs(){
        return $this->hasMany(convoyeur::class);
    }
    public function livreurs(){
        return $this->hasMany(livreur::class);
    }
    public function livraisonsDomicile(){
        return $this->hasMany(livraison_domicile::class);
    }
}