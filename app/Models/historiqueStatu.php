<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class historiqueStatu extends Model
{
    use HasFactory;

    protected $fillable = [
        'colis_id',
        'user_id',
        'ancien_statut',
        'nouveau_statut',
        'commentaire',
        'date',
    ];

    public function colis(){
         return $this->belongsTo(coli::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}