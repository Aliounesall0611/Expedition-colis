<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bureau extends Model
{
    use HasFactory;

    protected $table = 'bureaux';

    protected $fillable = [
        'nom',
        'region_id',
        'adresse',
        'departement_id',
        'codeInterne',
        'actif',
        'tarif_zone_id',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    public function tarifZone(){
        return $this->belongsTo(tarif_zone::class);
        }
    public function agentsPost(){
        return $this->hasMany(agent_post::class);
        }
    public function colisOrigine(){
        return $this->hasMany(coli::class, 'bureau_origine_id');
        }
    public function colisDestination(){
        return $this->hasMany(coli::class, 'bureau_destination_id');
        }

    public function departement(){
        return $this->belongsTo(Departement::class);
    }
}