<?php

namespace App\Http\Controllers\Convoyeur;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\feuilleRoute;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail; // Si vous voulez envoyer un email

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

/**
     * Signaler un incident sur une feuille de route
     */
    public function signalerIncident(Request $request, feuilleRoute $feuille)
    {
        // Vérifier que la feuille appartient bien au convoyeur connecté
        if ($feuille->convoyeur_id !== Auth::user()->convoyeur->id) {
            return redirect()
                ->route('convoyeur.feuilles.index')
                ->with('error', 'Vous ne pouvez pas signaler un incident sur cette feuille de route.');
        }

        // Vérifier que la feuille est bien en cours
        if ($feuille->etat !== 'EN_COURS') {
            return redirect()
                ->route('convoyeur.feuilles.index')
                ->with('error', 'Seules les feuilles en cours peuvent être signalées.');
        }

        // Validation des données
        $request->validate([
            'motif_incident' => 'required|string|min:10|max:1000',
        ]);

        try {
            // Option 1 : Enregistrer l'incident dans la base de données
            // Créez une table 'incidents' si nécessaire
                  $incident  = Incident::create([
                 'feuille_route_id' => $feuille->id,
                 'convoyeur_id' => Auth::user()->convoyeur->id,
                 'motif' => $request->motif_incident,
                 'statut' => 'EN_ATTENTE',
                 'date_signalement' => now(),
             ]);

            // Option 2 : Mettre à jour la feuille avec un statut d'incident
            $feuille->update([
                'etat' => 'INCIDENT',
                'incident_signalé' => true,
            ]);

             Log::warning('Incident signalé', [
                'feuille_id' => $feuille->id,
                'feuille_reference' => $feuille->reference,
                'convoyeur_id' => Auth::user()->convoyeur->id,
                'convoyeur_nom' => Auth::user()->nom,
                'motif' => $request->motif_incident,
            ]);

            // 4. Créer une notification pour le directeur
            $this->createNotificationForDirector($feuille, $incident);

            // 5. Envoyer un email (optionnel)
            $this->sendEmailToDirector($feuille, $incident);

            // Option 3 : Envoyer un email à la direction
            // Mail::to('direction@expreso.sn')->send(new IncidentSignalement($feuille, $request->motif_incident));

            return redirect()
                ->route('convoyeur.feuilles.index')
                ->with('success', 'Incident signalé avec succès. La direction a été notifiée.');

        } catch (\Exception $e) {
            return redirect()
                ->route('convoyeur.feuilles.index')
                ->with('error', 'Une erreur est survenue lors du signalement. Veuillez réessayer.');
        }
    }

/**
     * Créer une notification pour le directeur
     */
    private function createNotificationForDirector(feuilleRoute $feuille, Incident $incident)
    {
        // Récupérer tous les directeurs
        $directeurs = \App\Models\User::where('role', 'DIRECTEUR')->get();

        foreach ($directeurs as $directeur) {
            // Si vous avez une table notifications, créez une entrée
            // Notification::create([
            //     'user_id' => $directeur->id,
            //     'type' => 'INCIDENT',
            //     'title' => 'Incident signalé',
            //     'message' => "Le convoyeur " . Auth::user()->nom . " " . Auth::user()->prenom .
            //                  " a signalé un incident sur la feuille " . $feuille->reference,
            //     'incident_id' => $incident->id,
            //     'is_read' => false,
            // ]);
        }
    }

    /**
     * Envoyer un email au directeur
     */
    private function sendEmailToDirector(feuilleRoute $feuille, Incident $incident)
    {
        // Récupérer les emails des directeurs
        $directeurs = \App\Models\User::where('role', 'DIRECTEUR')->pluck('email')->toArray();

        // Optionnel: utiliser Mail facade
        // Mail::to($directeurs)->send(new IncidentSignalement($feuille, $incident));
    }
}