<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class livraison_domicile extends Model
{
    use HasFactory;

     protected $fillable = [
        'coli_id',
        'livreur_id',
        'vehicule_id',
        'adresse',
        'repere',
        'telephoneClient',
        'etat',
        'numId',
        'motifEchec',
        'date',
    ];

    public function colis(){
        return $this->belongsTo(coli::class,'coli_id','id');
    }
    public function livreur(){
        return $this->belongsTo(livreur::class,'livreur_id');
    }
    public function vehicule(){
        return $this->belongsTo(vehicule::class,'vehicule_id');
    }
}
