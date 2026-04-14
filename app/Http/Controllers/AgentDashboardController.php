<?php

namespace App\Http\Controllers;

use App\Models\coli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\paiement;

class AgentDashboardController extends Controller
{
   public function index(){
    $user = Auth::user();
    $agentPost = $user->agentPost;
    $bureau = $agentPost?->bureau;

    //Recuperation de l'id du bureau et verifiaction si l'agent est affecter a un bureau
   // $bureauId = $user->bureau_id ?? null;

    //Verification
    if(!$bureau){
        //Si l'agent n'est pas relié à un bureau, on affiche juste un message
        return view('agent.dashboard',[
            'hasBureau'=>false,
        ]);
    }

    $bureauId = $bureau->id;

    //Colis enregistres aujourd'hui par ce bureau(c-a-d le bureau origine)
    $colisAujourdHui = coli::where('bureau_origine_id',$bureauId)
                            ->whereDate('dateCreation',today())
                            ->count();

    //Colis enregistres ce mois-ci par ce bureau
    $colisMois = coli::where('bureau_origine_id',$bureauId)
                    ->whereMonth('dateCreation',now()->month)
                    ->whereYear('dateCreation',now()->year)
                    ->count();

    //Colis en attente  d'expedition (ENREGISTRE) depuis ce bureau
    $colisEnAttenteExpedition = coli::where('bureau_origine_id',$bureauId)
                                        ->where('statuCourant','ENREGISTRE')
                                        ->count();

    //Colis arriver dans ce bureau(destinataire)
    $colisArrives = coli::where('bureau_destinataire_id',$bureauId)
                        ->where('statuCourant','ARRIVE_AU_BUREAU_DEST')
                        ->count();

     //colis retires au bureau (LIVRE_BUREAU) pour ce bureau
     $colisLivreBureau = coli::where('bureau_destinataire_id',$bureauId)
                            ->where('statuCourant','LIVRE_BUREAU')
                            ->count();

    //Historique recent : derniers colis de ce bureau
    $derniersColis = coli::where(function ($q) use ($bureauId){
        $q->where('bureau_origine_id',$bureauId)
          ->orWhere('bureau_destinataire_id',$bureauId);
    })
      ->orderBy('created_at','desc')
      ->limit(10)
      ->get();

      $agentPostId = $agentPost->id;
      //Montant encaisser aujourd'hui par cet agent/bureau
      $montantPayeAujourdHui = paiement::where('agent_post_id', $agentPostId)
    ->whereDate('datePaiement', today())
    ->sum('montant');

    // Montant encaissé ce mois-ci
$montantPayeMois = paiement::where('agent_post_id', $agentPostId)
    ->whereMonth('datePaiement', now()->month)
    ->whereYear('datePaiement', now()->year)
    ->sum('montant');

// Derniers paiements encaissés
$derniersPaiements = paiement::where('agent_post_id', $agentPostId)
    ->with('colis')
    ->orderBy('datePaiement', 'desc')
    ->limit(10)
    ->get();


      return view('agent.dashboard',[
        'hasBureau'=> true,
        'bureau' => $bureau,
        'colisAujourdHui'=> $colisAujourdHui,
        'colisMois'=>$colisMois,
        'colisEnAttenteExp' => $colisEnAttenteExpedition,
        'colisArrives' => $colisArrives,
        'colisLivreBureau' => $colisLivreBureau,
        'derniersColis' => $derniersColis,
        'montantPayeAujourdHui' => $montantPayeAujourdHui,
        'montantPayeMois'=>$montantPayeMois,
        'derniersPaiements'=>$derniersPaiements,
      ]);

      //Tous ces variables ici presents sont importants pour l'affichage des statistiques d'un bureau de poste
   }
}
