<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class feuilleRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'reference_colis',
        'convoyeur_id',
        'bureau_depart_id',
        'bureau_arrivee_id',
        'date',
        'etat',
        'contenu',
        'bureau_exp',
        'bureau_dest',
    ];

    public function convoyeur(){
        return $this->belongsTo(convoyeur::class);
    }
    public function bureauDepart(){
        return $this->belongsTo(Bureau::class, 'bureau_depart_id');
    }
    public function bureauArrivee(){
        return $this->belongsTo(Bureau::class, 'bureau_arrivee_id');
    }
    public function colis(){
        return $this->belongsToMany(coli::class, 'colis_feuille_route');
    }
}