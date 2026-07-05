<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\livraison_domicile;
use App\Models\livreur;
use App\Models\vehicule;
use App\Models\feuilleRoute;
use App\Models\Bureau; // AJOUTER CETTE LIGNE
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ColisEchecController extends Controller
{
    /**
     * Liste des colis en échec de livraison domicile
     */
    public function index()
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            return view('agent.colis.echecs-dom', [
                'colis' => collect(),
                'hasBureau' => false,
                'bureau' => null,
                'livreurs' => collect(),
                'vehicules' => collect(),
            ]);
        }

        $colis = coli::with(['livraisonDomicile', 'bureauOrigine', 'bureauDestinataire'])
            ->where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'ECHEC_LIVRAISON_DOM')
            ->get();

        $livreurs = livreur::with('user')->orderBy('id')->get();
        $vehicules = vehicule::where('actif', true)->orderBy('immatriculation')->get();

        return view('agent.colis.echecs-dom', compact('colis', 'bureau', 'livreurs', 'vehicules') + ['hasBureau' => true]);
    }

    /**
     * Formulaire pour initier un retour (version simplifiée avec modal)
     */
    public function formInitierRetour(coli $colis)
    {
        return response()->json([
            'success' => true,
            'colis' => $colis->load(['bureauOrigine', 'bureauDestinataire', 'livraisonDomicile'])
        ]);
    }

    /**
     * Initier un retour de colis - Utilise votre système de feuilles de route existant
     */
    public function initierRetour(Request $request, coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau.");
        }

        // Vérifier que le colis est bien en échec
        if ($colis->statuCourant !== 'ECHEC_LIVRAISON_DOM') {
            return back()->with('error', "Ce colis n'est pas en échec de livraison.");
        }

        $data = $request->validate([
            'motif_retour' => ['required', 'string', 'max:255'],
            'commentaire' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::beginTransaction();

            // 1. Charger les relations si ce n'est pas déjà fait
            $colis->load(['bureauOrigine', 'bureauDestinataire']);

            // 2. Mettre à jour le statut du colis en EN_RETOUR_ORIGINE
            $colis->update([
                'statuCourant' => 'EN_RETOUR_ORIGINE',
                'dateRetourInitie' => now(),
            ]);

            // 3. Vérifier s'il existe déjà une feuille de route pour ce bureau d'origine
            // avec des colis en retour
            $feuilleExistante = feuilleRoute::where('bureau_depart_id', $bureau->id)
                ->where('bureau_arrivee_id', $colis->bureau_origine_id)
                ->where('etat', 'PANIFIER')
                ->where('contenu', 'LIKE', '%RETOUR%')
                ->first();

            if ($feuilleExistante) {
                // Ajouter le colis à la feuille existante
                $feuilleExistante->colis()->attach($colis->id);

                // Mettre à jour la référence des colis
                $references = $feuilleExistante->colis()->pluck('reference')->implode(', ');
                $feuilleExistante->update([
                    'reference_colis' => $references,
                ]);

                DB::commit();

                return redirect()
                    ->route('agent.retours.liste')
                    ->with('success', "Le colis {$colis->reference} a été ajouté au sac de retour existant N° {$feuilleExistante->reference}.");
            }

            // 4. Créer une nouvelle feuille de route pour le retour
            $referenceSac = $this->genererReferenceSacRetour($bureau, $colis->bureauOrigine);

            $feuille = feuilleRoute::create([
                'reference' => $referenceSac,
                'reference_colis' => $colis->reference,
                'convoyeur_id' => null,
                'bureau_depart_id' => $bureau->id,
                'bureau_arrivee_id' => $colis->bureau_origine_id,
                'date' => now()->toDateString(),
                'etat' => 'PANIFIER',
                'contenu' => 'RETOUR - Colis en retour vers origine',
                'bureau_exp' => $bureau->nom,
                'bureau_dest' => $colis->bureauOrigine->nom,
            ]);

            // Attacher le colis à la feuille de route
            $feuille->colis()->attach($colis->id);

            DB::commit();

            return redirect()
                ->route('agent.retours.liste')
                ->with('success', "Le retour du colis {$colis->reference} a été initié. Sac de retour N° {$referenceSac} créé.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', "Erreur lors de l'initiation du retour : " . $e->getMessage());
        }
    }

    /**
     * Générer une référence unique pour un sac de retour
     */
    private function genererReferenceSacRetour(Bureau $origine, Bureau $dest): string
    {
        $date = now()->format('Ymd');
        $codeOrig = $origine->codeInterne ?? 'XXX';
        $codeDest = $dest->codeInterne ?? 'YYY';

        // Compter les sacs de retour du jour
        $count = feuilleRoute::where('bureau_depart_id', $origine->id)
            ->where('bureau_arrivee_id', $dest->id)
            ->whereDate('date', today())
            ->where('contenu', 'LIKE', '%RETOUR%')
            ->count();

        $numero = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        return "RET-{$codeOrig}-{$codeDest}-{$date}-{$numero}";
    }

    /**
     * Marquer comme prêt pour retrait au bureau
     */
    public function marquerPretRetrait(coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau.");
        }

        if ($colis->statuCourant !== 'ECHEC_LIVRAISON_DOM') {
            return back()->with('error', "Ce colis n'est pas en échec de livraison domicile.");
        }

        $colis->update(['statuCourant' => 'PRET_RETRAIT_BUREAU']);

        return back()->with('success', "Le colis est maintenant disponible pour retrait au bureau.");
    }

    /**
     * Reprogrammer une livraison domicile
     */
    public function reprogrammerLivraisonDomicile(Request $request, coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau.");
        }

        if ($colis->statuCourant !== 'ECHEC_LIVRAISON_DOM') {
            return back()->with('error', "Ce colis n'est pas en échec de livraison domicile.");
        }

        $data = $request->validate([
            'adresse'         => ['required', 'string', 'max:255'],
            'repere'          => ['nullable', 'string', 'max:255'],
            'telephoneClient' => ['required', 'string', 'max:50'],
            'numId'           => ['required', 'string', 'max:100'],
            'date'            => ['required', 'date'],
            'livreur_id'      => ['required', 'exists:livreurs,id'],
            'vehicule_id'     => ['required', 'exists:vehicules,id'],
        ]);

        livraison_domicile::create([
            'adresse'         => $data['adresse'],
            'repere'          => $data['repere'] ?? '',
            'etat'            => 'ASSIGNEE',
            'motifEchec'      => '',
            'telephoneClient' => $data['telephoneClient'],
            'numId'           => $data['numId'],
            'date'            => $data['date'],
            'livreur_id'      => $data['livreur_id'],
            'coli_id'         => $colis->id,
            'vehicule_id'     => $data['vehicule_id'],
        ]);

        $colis->update(['statuCourant' => 'EN_LIVRAISON_DOM']);

        return back()->with('success', "Nouvelle livraison reprogrammée pour le colis {$colis->reference}.");
    }

    /**
     * Liste des retours
     */
    public function listeRetours()
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            return view('agent.retours.index', [
                'colisARetourner' => collect(),
                'retoursEnCours' => collect(),
                'retoursArrives' => collect(),
                'sacsRetour' => collect(),
                'sacsPlanifies' => collect(),
                'hasBureau' => false,
                'bureau' => null,
            ]);
        }

        // 1. Colis à retourner (date limite dépassée)
        $colisARetourner = coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'PRET_RETRAIT_BUREAU')
            ->where('datelimite', '<', Carbon::today())
            ->with(['bureauOrigine'])
            ->get();

        // 2. Retours déjà initiés (en cours vers l'origine)
        $retoursEnCours = coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'EN_RETOUR_ORIGINE')
            ->with(['bureauOrigine', 'bureauDestinataire'])
            ->get();

        // 3. Retours arrivés au bureau d'origine (à réceptionner)
        $retoursArrives = coli::where('bureau_origine_id', $bureau->id)
            ->where('statuCourant', 'ARRIVE_AU_BUREAU_DEST')
            ->whereNotNull('dateRetourInitie')
            ->with(['bureauDestinataire', 'bureauOrigine'])
            ->get();

        // 4. Sacs de retour en cours de transport
        $sacsRetour = feuilleRoute::where('bureau_depart_id', $bureau->id)
            ->where('contenu', 'LIKE', '%RETOUR%')
            ->where('etat', 'EN_COURS')
            ->with(['colis', 'bureauArrivee', 'convoyeur'])
            ->get();

        // 5. Sacs de retour planifiés (en attente de convoyeur)
        $sacsPlanifies = feuilleRoute::where('bureau_depart_id', $bureau->id)
            ->where('contenu', 'LIKE', '%RETOUR%')
            ->where('etat', 'PANIFIER')
            ->with(['colis', 'bureauArrivee'])
            ->get();

        return view('agent.retours.index', compact(
            'colisARetourner',
            'retoursEnCours',
            'retoursArrives',
            'sacsRetour',
            'sacsPlanifies',
            'bureau'
        ) + ['hasBureau' => true]);
    }

    /**
     * Marquer un colis comme retourné à l'origine (pour le bureau d'origine)
     */
    public function marquerRetourneOrigine(coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_origine_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau d'origine.");
        }

        if ($colis->statuCourant !== 'ARRIVE_AU_BUREAU_DEST') {
            return back()->with('error', "Ce colis n'est pas en attente de réception.");
        }

        $colis->update([
            'statuCourant' => 'RETOURNE_ORIGINE',
        ]);

        return redirect()
            ->route('agent.retours.liste')
            ->with('success', "Le colis {$colis->reference} a été réceptionné au bureau d'origine.");
    }

    /**
     * Afficher les retours reçus
     */
    public function retoursRecus()
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            return view('agent.retours.recus', [
                'retours' => collect(),
                'hasBureau' => false,
                'bureau' => null,
            ]);
        }

        $retours = coli::where('bureau_origine_id', $bureau->id)
            ->where('statuCourant', 'RETOURNE_ORIGINE')
            ->with(['bureauDestinataire', 'bureauOrigine'])
            ->orderBy('dateRetourInitie', 'desc')
            ->get();

        return view('agent.retours.recus', compact('retours', 'bureau') + ['hasBureau' => true]);
    }

    /**
     * Marquer un colis en retour (méthode simplifiée pour compatibilité)
     */
    public function marquerRetourOrigine(coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau.");
        }

        if (!in_array($colis->statuCourant, ['ECHEC_LIVRAISON_DOM', 'PRET_RETRAIT_BUREAU'])) {
            return back()->with('error', "Ce colis ne peut pas être mis en retour depuis ce statut.");
        }

        $colis->update([
            'statuCourant' => 'EN_RETOUR_ORIGINE',
            'dateRetourInitie' => now(),
        ]);

        return back()->with('success', "Le colis est marqué en retour vers le bureau d'origine.");
    }
}