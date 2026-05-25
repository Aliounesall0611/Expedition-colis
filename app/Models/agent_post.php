<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class agent_post extends Model
{
    use HasFactory;

    protected $fillable=[
        'user_id',
        'bureau_id',
        'matricule',
        'bureau_affecte',
        'directeur_id',
    ];

    public function colis()
{
    return $this->hasMany(coli::class, 'agent_post_id');
}

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function directeur(){
        return $this->belongsTo(directeur::class);
    }
    public function bureau(){
        return $this->belongsTo(Bureau::class);
    }
    public function paiement(){
        return $this->hasMany(paiement::class);
    }

}
