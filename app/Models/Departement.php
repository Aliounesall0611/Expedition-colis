<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $fillable = [
        'nom',
        'region_id',
    ];

    public function region()
{
    return $this->belongsTo(Region::class);
}

public function bureaux()
{
    return $this->hasMany(Bureau::class);
}

}