<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class paiement extends Model
{
    use HasFactory;

     protected $fillable = [
        'coli_id',
        'agent_post_id', // ou user_id / livreur_id selon ta structure
        'livreur_id',
        'montant',
        'moyenPaiement',
        'typePaiement',
        'datePaiement',
    ];


    public function colis(){
        //namespace complet + clés explicites
        return $this->belongsTo(\App\Models\coli::class, 'coli_id', 'id');
        }
    public function agentPost(){
        return $this->belongsTo(\App\Models\agent_post::class); } // si tu as agent_post_id
    public function livreur(){
        return $this->belongsTo(\App\Models\livreur::class); }   // si tu as livreur_id
}