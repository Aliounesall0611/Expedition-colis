<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class regle_tarif extends Model
{
    use HasFactory;

    protected $fillable = [
        'poidsMin',
        'poidsMax',
        'prix',
        'tarif_zone_id'
    ];

    public function tarifZone(){
        return $this->belongsTo(tarif_zone::class);
    }
}
