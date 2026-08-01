<?php
// app/Http/Controllers/Convoyeur/ConvoyeurFeuilleController.php

namespace App\Http\Controllers\Convoyeur;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\feuilleRoute;
use App\Models\Incident;
use App\Models\historiqueStatu;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
// use SimpleSoftwareIO\QrCode\Facades\QrCode; // COMMENTÉ POUR ÉVITER L'ERREUR

class ConvoyeurFeuilleController extends Controller
{
    /**
     * Lister les feuilles de routes du convoyeur connecté
     */
    public function index()
    {
        // Récupération de l'utilisateur actuel
        $user = Auth::user();

        // Accéder aux relations Eloquent
        $convoyeur = $user->convoyeur;

        // Tester si l'utilisateur connecté n'a pas de profil convoyeur
        if (!$convoyeur) {
            abort(403, "Aucun profil convoyeur associé à ce compte.");
        }

        // ✅ Utiliser paginate() au lieu de get() pour avoir la pagination
        $feuilles = feuilleRoute::with(['bureauDepart', 'bureauArrivee', 'colis'])
            ->where('convoyeur_id', $convoyeur->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(15); // ← paginate() au lieu de get()

        // Récupérer les incidents du convoyeur connecté
        $incidents = Incident::where('convoyeur_id', $convoyeur->id)
            ->orderByDesc('created_at')
            ->get();

        // Compter les incidents par statut
        $incidentsEnAttente = $incidents->where('statut', 'EN_ATTENTE')->count();
        $incidentsTraites = $incidents->where('statut', 'TRAITE')->count();
        $incidentsResolus = $incidents->where('statut', 'RESOLU')->count();
        $totalIncidents = $incidents->count();

        // Statistiques des sacs
        $sacsPlanifies = feuilleRoute::where('convoyeur_id', $convoyeur->id)
            ->where('etat', 'PANIFIER')
            ->count();

        $sacsEnCours = feuilleRoute::where('convoyeur_id', $convoyeur->id)
            ->where('etat', 'EN_COURS')
            ->count();

        $sacsTermines = feuilleRoute::where('convoyeur_id', $convoyeur->id)
            ->where('etat', 'TERMINER')
            ->count();

        return view('convoyeur.feuilles.index', [
            'convoyeur' => $convoyeur,
            'feuilles' => $feuilles,
            'incidents' => $incidents,
            'incidentsEnAttente' => $incidentsEnAttente,
            'incidentsTraites' => $incidentsTraites,
            'incidentsResolus' => $incidentsResolus,
            'totalIncidents' => $totalIncidents,
            'sacsPlanifies' => $sacsPlanifies,
            'sacsEnCours' => $sacsEnCours,
            'sacsTermines' => $sacsTermines,
        ]);
    }

    /**
     * Détail d'une feuille de route
     */
    public function show(feuilleRoute $feuille)
    {
        $user = Auth::user();
        $convoyeur = $user->convoyeur;

        if (!$convoyeur || $feuille->convoyeur_id !== $convoyeur->id) {
            abort(403, "Cette feuille de route ne vous appartient pas.");
        }

        // Charger les relations nécessaires (bureaux + colis)
        $feuille->load(['bureauDepart', 'bureauArrivee', 'colis']);

        return view('convoyeur.feuilles.show', [
            'convoyeur' => $convoyeur,
            'feuille'   => $feuille,
        ]);
    }

    /**
     * Commencer une tournée
     */
    public function demarrer(feuilleRoute $feuille)
    {
        $user = Auth::user();
        $convoyeur = $user->convoyeur;

        if (!$convoyeur || $feuille->convoyeur_id !== $convoyeur->id) {
            abort(403);
        }

        $feuille->etat = 'EN_COURS';
        $feuille->save();

        return redirect()->route('convoyeur.feuilles.index')
            ->with('success', 'Tournée démarrée.');
    }

    /**
     * Terminer une tournée - AVEC HISTORIQUE
     */
    public function terminer(feuilleRoute $feuille)
    {
        $user = Auth::user();
        $convoyeur = $user->convoyeur;

        if (!$convoyeur || $feuille->convoyeur_id !== $convoyeur->id) {
            abort(403, "Cette feuille de route ne vous appartient pas.");
        }

        DB::beginTransaction();

        try {
            // Mettre à jour l'état de la feuille
            $feuille->etat = 'TERMINER';
            $feuille->save();

            // Récupérer les colis liés via la table pivot
            $colis = $feuille->colis;

            if ($colis->isEmpty()) {
                DB::commit();
                return redirect()
                    ->route('convoyeur.feuilles.index')
                    ->with('success', 'Tournée terminée avec succès. Aucun colis associé.');
            }

            // Mettre à jour chaque colis avec historique
            foreach ($colis as $colisItem) {
                $ancienStatut = $colisItem->statuCourant;

                $colisItem->statuCourant = 'ARRIVE_AU_BUREAU_DEST';
                $colisItem->dateArriveDest = now()->toDateString();
                $colisItem->save();

                // ✅ Ajouter l'historique
                $this->ajouterHistorique(
                    $colisItem->id,
                    $ancienStatut,
                    'ARRIVE_AU_BUREAU_DEST',
                    'Colis arrivé au bureau destinataire suite à la tournée ' . $feuille->reference
                );
            }

            DB::commit();

            Log::info('Tournée terminée', [
                'feuille_id' => $feuille->id,
                'feuille_reference' => $feuille->reference,
                'convoyeur_id' => $convoyeur->id,
                'nombre_colis' => $colis->count()
            ]);

            return redirect()
                ->route('convoyeur.feuilles.index')
                ->with('success', 'Tournée terminée avec succès, ' . $colis->count() . ' colis arrivés au bureau destinataire.');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur lors de la terminaison de la tournée', [
                'message' => $e->getMessage(),
                'feuille_id' => $feuille->id
            ]);

            return redirect()
                ->route('convoyeur.feuilles.index')
                ->with('error', 'Erreur lors de la terminaison de la tournée: ' . $e->getMessage());
        }
    }

    /**
     * Ajouter un historique de statut
     */
    private function ajouterHistorique($coliId, $ancienStatut, $nouveauStatut, $commentaire = null)
    {
        try {
            historiqueStatu::create([
                'coli_id' => $coliId,
                'user_id' => Auth::id(),
                'statut' => $nouveauStatut,
                'commentaire' => $commentaire,
                'date' => now()->toDateString(),
                'heure' => now()->format('H:i:s'),
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur ajout historique', [
                'message' => $e->getMessage(),
                'coli_id' => $coliId
            ]);
        }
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
