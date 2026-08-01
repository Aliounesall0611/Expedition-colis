<?php
// app/Http/Controllers/Commercant/SacController.php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\Bureau;
use App\Models\coli;
use App\Models\feuilleRoute;
use App\Models\historiqueStatu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SacController extends Controller
{
    /**
     * Liste des sacs du commerçant
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $entreprise = $user->entreprise;

        // Récupérer les colis du commerçant qui sont dans des sacs
        $colisIds = coli::where('expediteur_id', $user->id)
            ->whereNotNull('feuille_route_id')
            ->pluck('feuille_route_id')
            ->unique();

        $sacs = feuilleRoute::whereIn('id', $colisIds)
            ->with(['bureauDepart', 'bureauArrivee', 'convoyeur', 'colis'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistiques
        $stats = [
            'total' => $sacs->total(),
            'en_attente' => feuilleRoute::whereIn('id', $colisIds)->where('etat', 'PANIFIER')->count(),
            'en_cours' => feuilleRoute::whereIn('id', $colisIds)->where('etat', 'EN_COURS')->count(),
            'termines' => feuilleRoute::whereIn('id', $colisIds)->where('etat', 'TERMINER')->count(),
        ];

        return view('commercant.sacs.index', compact('sacs', 'stats'));
    }

    /**
     * Formulaire de création d'un sac
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $entreprise = $user->entreprise;

        // Vérifier si le compte peut expédier
        if (!$entreprise->peutExpedier()) {
            return redirect()->route('commercant.dashboard')
                ->with('error', 'Votre compte ne peut pas expédier. Vérifiez votre solde.');
        }

        // Récupérer le bureau de l'utilisateur (ou le bureau par défaut)
        $bureauOrigine = $user->bureau_id ?? 1;

        // Récupérer les colis disponibles du commerçant (ENREGISTRE et sans feuille_route_id)
        $colisDisponibles = coli::where('expediteur_id', $user->id)
            ->where('statuCourant', 'ENREGISTRE')
            ->whereNull('feuille_route_id')
            ->orderBy('created_at', 'desc')
            ->get();

        // Récupérer les bureaux disponibles
        $bureaux = Bureau::where('id', '!=', $bureauOrigine)
            ->orderBy('nom')
            ->get();

        // Sélection du bureau destinataire
        $bureauDestId = $request->input('bureau_destinataire_id');

        // Filtrer les colis par bureau destinataire si sélectionné
        if ($bureauDestId) {
            $colisDisponibles = $colisDisponibles->where('bureau_destinataire_id', $bureauDestId);
        }

        return view('commercant.sacs.create', compact(
            'colisDisponibles',
            'bureaux',
            'bureauDestId',
            'bureauOrigine'
        ));
    }

    /**
     * Enregistrer un nouveau sac
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $entreprise = $user->entreprise;

        // Vérifier si le compte peut expédier
        if (!$entreprise->peutExpedier()) {
            return redirect()->route('commercant.dashboard')
                ->with('error', 'Votre compte ne peut pas expédier. Vérifiez votre solde.');
        }

        $data = $request->validate([
            'bureau_destinataire_id' => 'required|exists:bureaux,id',
            'colis_ids' => 'required|array|min:1',
            'colis_ids.*' => 'exists:colis,id',
        ]);

        $bureauOrigine = $user->bureau_id ?? 1;
        $bureauDest = Bureau::findOrFail($data['bureau_destinataire_id']);

        DB::beginTransaction();

        try {
            // Vérifier que les colis sélectionnés appartiennent bien au commerçant
            $colis = coli::whereIn('id', $data['colis_ids'])
                ->where('expediteur_id', $user->id)
                ->where('statuCourant', 'ENREGISTRE')
                ->whereNull('feuille_route_id')
                ->get();

            if ($colis->isEmpty()) {
                return back()->with('error', 'Aucun colis valide sélectionné.');
            }

            // Vérifier que tous les colis vont au même bureau destinataire
            $bureauxDest = $colis->pluck('bureau_destinataire_id')->unique();
            if ($bureauxDest->count() > 1) {
                return back()->with('error', 'Tous les colis doivent avoir le même bureau destinataire.');
            }

            // Générer la référence du sac
            $reference = $this->genererReferenceSac($user, $bureauOrigine, $bureauDest);

            // Créer la feuille de route
            $feuille = feuilleRoute::create([
                'reference' => $reference,
                'reference_colis' => $colis->pluck('reference')->join(', '),
                'convoyeur_id' => null,
                'bureau_depart_id' => $bureauOrigine,
                'bureau_arrivee_id' => $bureauDest->id,
                'date' => now()->toDateString(),
                'etat' => 'PANIFIER',
                'contenu' => 'Colis commerçant - ' . $entreprise->nom_commercial,
                'bureau_exp' => Bureau::find($bureauOrigine)->nom ?? 'N/A',
                'bureau_dest' => $bureauDest->nom,
            ]);

            // Attacher les colis à la feuille de route
            $feuille->colis()->attach($colis->pluck('id'));

            // Mettre à jour les colis
            foreach ($colis as $colisItem) {
                $ancienStatut = $colisItem->statuCourant;

                $colisItem->feuille_route_id = $feuille->id;
                $colisItem->statuCourant = 'EN_ATTENTE_EXPEDITION';
                $colisItem->save();

                // ✅ Ajouter l'historique
                $this->ajouterHistorique(
                    $colisItem->id,
                    $ancienStatut,
                    'EN_ATTENTE_EXPEDITION',
                    'Colis mis en attente d\'expédition dans le sac ' . $reference
                );
            }

            DB::commit();

            Log::info('Sac créé par le commerçant', [
                'user_id' => $user->id,
                'entreprise' => $entreprise->nom_commercial,
                'sac_reference' => $reference,
                'nombre_colis' => $colis->count()
            ]);

            return redirect()
                ->route('commercant.sacs.show', $feuille)
                ->with('success', "Sac {$reference} créé avec " . $colis->count() . " colis. En attente d'affectation par le directeur.");

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur création sac', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id
            ]);

            return back()->with('error', 'Erreur lors de la création du sac: ' . $e->getMessage());
        }
    }

    /**
     * Afficher un sac
     */
    public function show(feuilleRoute $sac)
    {
        $user = Auth::user();

        // Vérifier que le sac contient des colis du commerçant
        $colisIds = $sac->colis()->pluck('colis.id');
        $hasAccess = coli::whereIn('id', $colisIds)
            ->where('expediteur_id', $user->id)
            ->exists();

        if (!$hasAccess) {
            abort(403, 'Vous n\'avez pas accès à ce sac.');
        }

        $sac->load(['bureauDepart', 'bureauArrivee', 'convoyeur', 'colis']);

        return view('commercant.sacs.show', compact('sac'));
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
     * Générer la référence du sac
     */
    private function genererReferenceSac($user, $bureauOrigine, $bureauDest)
    {
        $date = now()->format('Ymd');
        $codeOrig = Bureau::find($bureauOrigine)->codeInterne ?? 'XXX';
        $codeDest = $bureauDest->codeInterne ?? 'YYY';
        $prefix = 'SAC-COM';

        $count = feuilleRoute::where('bureau_depart_id', $bureauOrigine)
            ->where('bureau_arrivee_id', $bureauDest->id)
            ->whereDate('date', today())
            ->count();

        $numero = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        return "{$prefix}-{$codeOrig}-{$codeDest}-{$date}-{$numero}";
    }

    /**
     * Obtenir les colis disponibles par bureau (AJAX)
     */
    public function getColisDisponibles(Request $request)
    {
        $user = Auth::user();
        $bureauDestId = $request->input('bureau_destinataire_id');

        $query = coli::where('expediteur_id', $user->id)
            ->where('statuCourant', 'ENREGISTRE')
            ->whereNull('feuille_route_id');

        if ($bureauDestId) {
            $query->where('bureau_destinataire_id', $bureauDestId);
        }

        $colis = $query->with('bureauDestinataire')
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
