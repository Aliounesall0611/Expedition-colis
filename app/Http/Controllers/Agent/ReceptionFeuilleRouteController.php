<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReceptionFeuilleRouteController extends Controller
{
public function create(){
    $user = Auth::user();
    $agentPost = $user->agentPost;
    $bureau = $agentPost?->bureau;
   // $bureau = $user->bureau; //relation belongsTo Bureau sur User
    $bureauId = $bureau?->id; // on prend l'ID reel du bureau

    //Recuperer le bureau de l'agent
   // $bureauId = $user-> codeInterne ?? null;

    if(! $bureauId){
        return view('agent.feuilles.reception',[
            'hasBureau' => false,
            'feuilles' => collect(),
            'feuillePrincipale' => null,
        ]);
    }

    //Les feuilles de routes EN_COURS qui arrivent dans son bureau
    $feuilles = feuilleRoute::with(['convoyeur.user'])
                              ->where('bureau_arrivee_id',$bureauId)
                              ->where('etat','EN_COURS')
                              ->orderBy('date','asc')
                              ->get();

    $feuillePrincipale = $feuilles->first() ?: null; //celle qu'on met en avant

    return view('agent.feuilles.reception',[
        'hasBureau' => true,
        'feuilles' => $feuilles,
        'feuillePrincipale' => $feuillePrincipale,
    ]);
}

    public function store(Request $request){
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;
        $bureauId = $bureau?->id;

        if(!$bureauId){
            return redirect()
                    ->route('agent.feuilles.reception.form')
                    ->with('error','Aucun bureau associé à votre compte.');
        }

        $data = $request->validate([
            'feuille_route_id'=>['required','exists:feuille_routes,id'],
            ]);

        //Verifier que la feuile de route comcerne bien ce bureau
        $feuille = feuilleRoute::where('id',$data['feuille_route_id'])
                    ->where('bureau_arrivee_id',$bureauId)
                    ->where('etat','EN_COURS')
                    ->firstOrFail();

         //Mettre a jour les colis lies a cette feuille de route
         //Recuperer les IDs des colis lies via la table pivot
         $colisIds = $feuille->colis()->pluck('colis.id');

         //Mettre a jour uniquement ces colis pour ce bureau
          coli::whereIn('id', $colisIds)
                 ->where('bureau_destinataire_id', $bureauId)
                 ->update([
                     'statuCourant'   => 'ARRIVE_AU_BUREAU_DEST',
                     'dateArriveDest' => now()->toDateString(),
                    ]);

         //Mettre a jour l'etat de la feuille de route
         $feuille->etat = 'TERMINER';
         $feuille->save();

         // Debug rapide
         // dd($feuille->fresh()->etat);



         return redirect()
                    ->route('agent.feuilles.reception.form')
                    ->with('success','Feuille de route enregistrée comme livrée, colis marqués " arrivés au bureau".');
    }
}
