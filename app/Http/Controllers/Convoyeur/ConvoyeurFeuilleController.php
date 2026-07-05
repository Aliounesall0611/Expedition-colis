<?php

namespace App\Http\Controllers\Convoyeur;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\feuilleRoute;
use App\Models\Incident;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
// use SimpleSoftwareIO\QrCode\Facades\QrCode; // COMMENTÉ POUR ÉVITER L'ERREUR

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

         // Récupérer les incidents du convoyeur connecté
         $incidents = Incident::where('convoyeur_id', $convoyeur->id)
             ->orderByDesc('created_at')
             ->get();

         // Compter les incidents par statut
         $incidentsEnAttente = $incidents->where('statut', 'EN_ATTENTE')->count();
         $incidentsTraites = $incidents->where('statut', 'TRAITE')->count();
         $incidentsResolus = $incidents->where('statut', 'RESOLU')->count();
         $totalIncidents = $incidents->count();

         return view('convoyeur.feuilles.index',[
            'convoyeur' => $convoyeur,
            'feuilles' => $feuilles,
            'incidents' => $incidents,
            'incidentsEnAttente' => $incidentsEnAttente,
            'incidentsTraites' => $incidentsTraites,
            'incidentsResolus' => $incidentsResolus,
            'totalIncidents' => $totalIncidents,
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
        $feuille->load(['bureauDepart', 'bureauArrivee', 'colis']);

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
        $feuille->etat = 'TERMINER';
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
            $incident = Incident::create([
                'feuille_route_id' => $feuille->id,
                'convoyeur_id' => Auth::user()->convoyeur->id,
                'motif' => $request->motif_incident,
                'statut' => 'EN_ATTENTE',
                'date_signalement' => now(),
            ]);

            // Mettre à jour la feuille avec un statut d'incident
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
     * Télécharger la feuille de route en PDF (SANS QR CODE)
     */
    public function download(feuilleRoute $feuille)
    {
        $user = Auth::user();
        $convoyeur = $user->convoyeur;

        // Vérifier que le convoyeur a accès à cette feuille
        if (!$convoyeur || $feuille->convoyeur_id !== $convoyeur->id) {
            abort(403, 'Vous n\'avez pas accès à cette feuille de route.');
        }

        // Charger les relations
        $feuille->load(['bureauDepart', 'bureauArrivee', 'colis']);

        // PAS DE QR CODE - On passe null
        $qrCode = null;

        // Calculer les statistiques des colis
        $totalColis = $feuille->colis->count();
        $poidsTotal = $feuille->colis->sum('poids');

        // Compter les colis par statut
        $colisStatuts = [
            'LIVRE' => $feuille->colis->whereIn('statuCourant', ['LIVRE_BUREAU', 'LIVRE_DOMICILE'])->count(),
            'EN_TRANSIT' => $feuille->colis->where('statuCourant', 'EN_EXPEDITION')->count(),
            'EN_ATTENTE' => $feuille->colis->whereIn('statuCourant', ['ENREGISTRE', 'ARRIVE_AU_BUREAU_DEST', 'PRET_RETRAIT_BUREAU'])->count(),
        ];

        // Générer le PDF avec toutes les données
        $pdf = Pdf::loadView('convoyeur.feuilles.pdf', compact(
            'feuille',
            'convoyeur',
            'qrCode',
            'totalColis',
            'poidsTotal',
            'colisStatuts'
        ));

        // Télécharger le PDF
        return $pdf->download('feuille-route-' . $feuille->reference . '.pdf');
    }
}
