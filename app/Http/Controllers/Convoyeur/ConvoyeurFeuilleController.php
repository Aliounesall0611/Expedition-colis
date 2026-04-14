<?php

namespace App\Http\Controllers\Convoyeur;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConvoyeurFeuilleController extends Controller
{
    //Lister les feuilles de routes du convoyeur connecter
    public function index(){
        //Recuperation de l'utilisateur actuel
        $user = Auth::user();
        //acceder aux relation Eloquent
        $convoyeur = $user->convoyeur;
        //Tester si l'utilisateur connecter n'as de profil convoyeur
        if(!$convoyeur){
           abort(403,"Aucun profil convoyeur associe a ce compte.");
         }

         $feuilles = feuilleRoute::with(['bureauDepart','bureauArrivee'])
         ->where('convoyeur_id',$convoyeur->id)
         ->orderByDesc('date')
         ->orderByDesc('id')
         ->get();

         return view('convoyeur.feuilles.index',[
            'convoyeur'=>$convoyeur,
            'feuilles'=>$feuilles,
         ]);
    }

    //Detail d'une feuille de route
    public function show(feuilleRoute $feuille)
{
    $user = Auth::user();
    $convoyeur = $user->convoyeur;

    if (! $convoyeur || $feuille->convoyeur_id !== $convoyeur->id) {
        abort(403, "Cette feuille de route ne vous appartient pas.");
    }

    // Charger les relations nécessaires (bureaux + colis)
    $feuille->load(['bureauDepart', 'bureauArrivee', 'colis']); // [web:1718][web:1755]

    return view('convoyeur.feuilles.show', [
        'convoyeur' => $convoyeur,
        'feuille'   => $feuille,
    ]);
}


    //Commencer une tournee
        public function demarrer(feuilleRoute $feuille)
{
    $user = Auth::user();
    $convoyeur = $user->convoyeur;

    if (! $convoyeur || $feuille->convoyeur_id !== $convoyeur->id) {
        abort(403);
    }

    $feuille->etat = 'EN_COURS';
    $feuille->save();

    return redirect()->route('convoyeur.feuilles.index')
        ->with('success', 'Tournée démarrée.');
}

    //Terminer une tournee
    public function terminer(feuilleRoute $feuille)
{
    $user = Auth::user();
    $convoyeur = $user->convoyeur;

    // Sécurité : le convoyeur doit être connecté
    // et la feuille doit lui appartenir
    if (! $convoyeur || $feuille->convoyeur_id !== $convoyeur->id) {
        abort(403, "Cette feuille de route ne vous appartient pas.");
    }

    // Mettre à jour l'état
    $feuille->etat = 'EN_COURS'; // ou 'TERMINE', 'CLOTUREE' selon ce que tu utilises
    $feuille->save();

    //Recuperer les Ids des colis liees via la table pivot
    $colisIds = $feuille->colis()->pluck('colis.id');

    //Si aucun colis, on ne fait rien de plus
    if($colisIds->isEmpty()){
        return redirect()
        ->route('convoyeur.feuilles.index')
        ->with('success', 'Tournée terminée avec succès. Aucun colis associé à cette feuille de route.');
    }

    //Mettre à jour les colis associés à la feuille de route
    coli::whereIn('id',$colisIds)->update([
        'statuCourant' => 'ARRIVE_AU_BUREAU_DEST',
        'dateArriveDest'=>now()->toDateString(),
    ]);//Mise a jour en masse des colis liees

    // Redirection + message
    return redirect()
        ->route('convoyeur.feuilles.index')
        ->with('success', 'Tournée terminée avec succès,colis marqués comme arrivés au bureau de destinataire.');
}
}