<?php
// app/Http/Controllers/Directeur/GestionSacsController.php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\Bureau;
use App\Models\coli;
use App\Models\feuilleRoute;
use App\Models\historiqueStatu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GestionSacsController extends Controller
{
    /**
     * Liste des sacs (feuilles de route)
     */
    public function index(Request $request)
    {
        $query = feuilleRoute::with(['bureauDepart', 'bureauArrivee', 'convoyeur', 'colis']);

        // Filtrer par type de sac
    if ($request->has('type') && $request->type === 'commercant') {
        $query->where('contenu', 'LIKE', '%commerçant%');
    }

        if ($request->has('bureau_depart') && $request->bureau_depart) {
            $query->where('bureau_depart_id', $request->bureau_depart);
        }

        if ($request->has('bureau_arrivee') && $request->bureau_arrivee) {
            $query->where('bureau_arrivee_id', $request->bureau_arrivee);
        }

        $sacs = $query->orderBy('created_at', 'desc')->paginate(20);
        $bureaux = Bureau::orderBy('nom')->get();

        return view('directeur.sacs.index', compact('sacs', 'bureaux'));
    }

    /**
     * Formulaire de création d'un sac
     */
    public function create(Request $request)
    {
        $bureauDepartId = $request->input('bureau_depart_id');
        $bureauArriveeId = $request->input('bureau_arrivee_id');

        // Récupérer les bureaux
        $bureaux = Bureau::orderBy('nom')->get();

        // Récupérer les colis disponibles (ENREGISTRE) pour le bureau de départ sélectionné
        $colisDisponibles = collect();
        if ($bureauDepartId) {
            $colisDisponibles = coli::where('bureau_origine_id', $bureauDepartId)
                ->where('statuCourant', 'ENREGISTRE')
                ->whereNull('feuille_route_id') // Colis pas encore dans un sac
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Récupérer les colis de retour (EN_RETOUR_ORIGINE)
        $colisRetour = collect();
        if ($bureauArriveeId && $bureauDepartId) {
            $colisRetour = coli::where('bureau_destinataire_id', $bureauDepartId)
                ->where('bureau_origine_id', $bureauArriveeId)
                ->where('statuCourant', 'EN_RETOUR_ORIGINE')
                ->whereNull('feuille_route_id')
                ->orderBy('dateRetourInitie', 'desc')
                ->get();
        }

        return view('directeur.sacs.create', compact(
            'bureaux',
            'colisDisponibles',
            'colisRetour',
            'bureauDepartId',
            'bureauArriveeId'
        ));
    }

    /**
     * Enregistrer un nouveau sac - AVEC HISTORIQUE
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'bureau_depart_id' => 'required|exists:bureaux,id',
            'bureau_arrivee_id' => 'required|exists:bureaux,id|different:bureau_depart_id',
            'colis_ids' => 'required|array|min:1',
            'colis_ids.*' => 'exists:colis,id',
            'type_expedition' => 'nullable|in:NORMAL,RETOUR',
        ]);

        $bureauDepart = Bureau::findOrFail($data['bureau_depart_id']);
        $bureauArrivee = Bureau::findOrFail($data['bureau_arrivee_id']);
        $typeExpedition = $data['type_expedition'] ?? 'NORMAL';

        DB::beginTransaction();

        try {
            // Vérifier que les colis sélectionnés sont disponibles
            $colis = coli::whereIn('id', $data['colis_ids'])
                ->where('bureau_origine_id', $bureauDepart->id)
                ->where('statuCourant', 'ENREGISTRE')
                ->whereNull('feuille_route_id')
                ->get();

            if ($colis->isEmpty()) {
                return back()->with('error', 'Aucun colis valide sélectionné.');
            }

            // Générer la référence du sac
            $reference = $this->genererReferenceSac($bureauDepart, $bureauArrivee);

            // Créer la feuille de route
            $feuille = feuilleRoute::create([
                'reference' => $reference,
                'reference_colis' => $colis->pluck('reference')->join(', '),
                'convoyeur_id' => null,
                'bureau_depart_id' => $bureauDepart->id,
                'bureau_arrivee_id' => $bureauArrivee->id,
                'date' => now()->toDateString(),
                'etat' => 'PANIFIER',
                'contenu' => $typeExpedition === 'RETOUR' ? 'RETOUR - Colis en retour' : 'Colis divers',
                'bureau_exp' => $bureauDepart->nom,
                'bureau_dest' => $bureauArrivee->nom,
            ]);

            // Attacher les colis à la feuille de route
            $feuille->colis()->attach($colis->pluck('id'));

            // Mettre à jour chaque colis avec historique
            foreach ($colis as $colisItem) {
                $ancienStatut = $colisItem->statuCourant;

                $colisItem->statuCourant = 'EN_EXPEDITION';
                $colisItem->feuille_route_id = $feuille->id;
                $colisItem->save();

                // ✅ Ajouter l'historique
                $this->ajouterHistorique(
                    $colisItem->id,
                    $ancienStatut,
                    'EN_EXPEDITION',
                    'Colis mis en expédition dans le sac ' . $reference
                );
            }

            DB::commit();

            Log::info('Sac créé par le directeur', [
                'sac_reference' => $reference,
                'nombre_colis' => $colis->count(),
                'bureau_depart' => $bureauDepart->nom,
                'bureau_arrivee' => $bureauArrivee->nom
            ]);

            return redirect()
                ->route('directeur.sacs.show', $feuille)
                ->with('success', "Sac {$reference} créé avec " . $colis->count() . " colis.");

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur création sac', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Erreur lors de la création du sac: ' . $e->getMessage());
        }
    }

    /**
     * Afficher un sac
     */
    public function show(feuilleRoute $sac)
    {
        $sac->load(['bureauDepart', 'bureauArrivee', 'convoyeur', 'colis']);
        return view('directeur.sacs.show', compact('sac'));
    }

     /**
     * Affecter un sac à un convoyeur - AVEC HISTORIQUE
     */
    public function affecterConvoyeur(Request $request, feuilleRoute $sac)
    {
        $data = $request->validate([
            'convoyeur_id' => 'required|exists:convoyeurs,id',
        ]);

        $convoyeur = \App\Models\convoyeur::find($data['convoyeur_id']);
        if (!$convoyeur) {
            return redirect()->back()
                ->with('error', 'Le convoyeur sélectionné n\'existe pas.');
        }

        DB::beginTransaction();

        try {
            // Mettre à jour le sac
            $sac->convoyeur_id = $data['convoyeur_id'];
            $sac->etat = 'EN_COURS';
            $sac->save();

            // Les colis sont déjà en EN_EXPEDITION, on ajoute juste un commentaire
            foreach ($sac->colis as $colisItem) {
                $this->ajouterHistorique(
                    $colisItem->id,
                    $colisItem->statuCourant,
                    $colisItem->statuCourant,
                    'Sac affecté au convoyeur ' . ($convoyeur->user->nom ?? 'N/A') . ' - En cours de transport'
                );
            }

            DB::commit();

            Log::info('Sac affecté au convoyeur', [
                'sac_id' => $sac->id,
                'sac_reference' => $sac->reference,
                'convoyeur_id' => $data['convoyeur_id'],
                'convoyeur_nom' => $convoyeur->user->nom ?? 'N/A'
            ]);

            return redirect()
                ->route('directeur.sacs.show', $sac)
                ->with('success', 'Sac affecté au convoyeur avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur affectation convoyeur', [
                'message' => $e->getMessage(),
                'sac_id' => $sac->id
            ]);

            return redirect()->back()
                ->with('error', 'Erreur lors de l\'affectation: ' . $e->getMessage());
        }
    }

    /**
     * Générer la référence du sac
     */
    private function genererReferenceSac(Bureau $origine, Bureau $dest): string
    {
        $date = now()->format('Ymd');
        $codeOrig = $origine->codeInterne ?? 'XXX';
        $codeDest = $dest->codeInterne ?? 'YYY';

        $count = feuilleRoute::where('bureau_depart_id', $origine->id)
            ->where('bureau_arrivee_id', $dest->id)
            ->whereDate('date', today())
            ->count();

        $numero = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        return "SAC-{$codeOrig}-{$codeDest}-{$date}-{$numero}";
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
     * Obtenir les colis disponibles pour un bureau (AJAX)
     */
    public function getColisDisponibles(Request $request)
    {
        $bureauId = $request->input('bureau_id');

        if (!$bureauId) {
            return response()->json(['colis' => []]);
        }

        $colis = coli::where('bureau_origine_id', $bureauId)
            ->where('statuCourant', 'ENREGISTRE')
            ->whereNull('feuille_route_id')
            ->with(['bureauOrigine', 'bureauDestinataire'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($c) {
                return [
                    'id' => $c->id,
                    'reference' => $c->reference,
                    'contenu' => $c->contenu,
                    'destinataire' => $c->destinataire_prenom . ' ' . $c->destinataire_nom,
                    'montant' => $c->montant,
                    'bureau_dest' => $c->bureauDestinataire->nom ?? 'N/A'
                ];
            });

        return response()->json(['colis' => $colis]);
    }
}