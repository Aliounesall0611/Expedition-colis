<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tarif_zone extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomZone',
        'description',
    ];

    public function bureaux(){
        return $this->hasMany(Bureau::class);
        }
    public function regles(){
        return $this->hasMany(regle_tarif::class,'tarif_zone_id');
        }
}