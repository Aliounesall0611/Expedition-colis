<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class livreur extends Model
{
    use HasFactory;

    protected $fillable = [
        'zone_couvert',
        'typeVehicule',
        'capaciteMax',
        'user_id',
        'vehicule_id',
        'directeur_id',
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
    public function paiements(){
        return $this->hasMany(paiement::class);
        }
    public function livraisonsDomicile(){
        return $this->hasMany(livraison_domicile::class,'livreur_id');
        }
}
