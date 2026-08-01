<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class historiqueStatu extends Model
{
    use HasFactory;

    protected $table = 'historique_status';

    protected $fillable = [
        'coli_id',
        'user_id',
        'statut',
        'commentaire',
        'date',
        'heure',
    ];

    // Relation avec le colis (modèle Coli)
    public function colis(){
        return $this->belongsTo(coli::class, 'coli_id');
    }
    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
}
