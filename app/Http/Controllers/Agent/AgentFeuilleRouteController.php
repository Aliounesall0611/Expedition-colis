<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Bureau;
use App\Models\coli;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentFeuilleRouteController extends Controller
{
    /**
     * Choisir le bureau destinataire et les colis à mettre dans le sac
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            abort(403, "Aucun bureau associé à votre compte.");
        }

        $bureauDestId = $request->input('bureau_destinataire_id');

        // Tous les bureaux possibles comme destinataires
        $bureauxDest = Bureau::where('id', '!=', $bureau->id)
            ->orderBy('nom')
            ->get();

        $colis = collect();
        $colisRetour = collect();

        if ($bureauDestId) {
            // 1. Colis ENREGISTRE de ce bureau vers ce bureau destinataire (expédition normale)
            $colis = coli::where('bureau_origine_id', $bureau->id)
                ->where('bureau_destinataire_id', $bureauDestId)
                ->where('statuCourant', 'ENREGISTRE')
                ->orderBy('dateCreation', 'desc')
                ->get();

            // 2. Colis EN_RETOUR_ORIGINE de ce bureau (retours à renvoyer)
            $colisRetour = coli::where('bureau_destinataire_id', $bureau->id)
                ->where('statuCourant', 'EN_RETOUR_ORIGINE')
                ->orderBy('dateRetourInitie', 'desc')
                ->get();
        }

        return view('agent.feuilles.create', [
            'bureauOrigine'       => $bureau,
            'bureauxDest'         => $bureauxDest,
            'colis'               => $colis,
            'colisRetour'         => $colisRetour,
            'bureauDestSelection' => $bureauDestId,
        ]);
    }

    /**
     * Création de la feuille de route + attache des colis
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            abort(403, "Aucun bureau associé à votre compte.");
        }

        $data = $request->validate([
            'bureau_arrivee_id' => ['required', 'exists:bureaux,id'],
            'colis_ids'         => ['required', 'array'],
            'colis_ids.*'       => ['required', 'exists:colis,id'],
        ]);

        $bureauDest = Bureau::findOrFail($data['bureau_arrivee_id']);

        // Séparer les colis normaux des colis de retour
        $colisNormaux = coli::whereIn('id', $data['colis_ids'])
            ->where('bureau_origine_id', $bureau->id)
            ->where('bureau_destinataire_id', $bureauDest->id)
            ->where('statuCourant', 'ENREGISTRE')
            ->get();

        $colisRetour = coli::whereIn('id', $data['colis_ids'])
            ->where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'EN_RETOUR_ORIGINE')
            ->get();

        if ($colisNormaux->isEmpty() && $colisRetour->isEmpty()) {
            return back()->with('error', 'Aucun colis valide sélectionné pour ce sac.');
        }

        // Générer la référence du sac
        $referenceSac = $this->genererReferenceSac($bureau, $bureauDest);

        // Création de la feuille de route
        $feuille = feuilleRoute::create([
            'reference'         => $referenceSac,
            'reference_colis'   => $colisNormaux->pluck('reference')->merge($colisRetour->pluck('reference'))->join(', '),
            'convoyeur_id'      => null,
            'bureau_depart_id'  => $bureau->id,
            'bureau_arrivee_id' => $bureauDest->id,
            'date'              => now()->toDateString(),
            'etat'              => 'PANIFIER',
            'contenu'           => 'Colis divers',
            'bureau_exp'        => $bureau->nom,
            'bureau_dest'       => $bureauDest->nom,
        ]);

        // Attacher les colis à la feuille de route
        $tousColisIds = $colisNormaux->pluck('id')->merge($colisRetour->pluck('id'))->all();
        $feuille->colis()->attach($tousColisIds);

        // Mettre à jour le statut des colis
        if ($colisNormaux->isNotEmpty()) {
            coli::whereIn('id', $colisNormaux->pluck('id'))
                ->update(['statuCourant' => 'EN_EXPEDITION']);
        }

        // Les colis de retour restent en EN_RETOUR_ORIGINE jusqu'à réception du sac
        // Ils seront mis à jour lors de la réception du sac

        return redirect()
            ->route('agent.feuilles.index')
            ->with('success', "Feuille de route {$feuille->reference} créée pour {$bureauDest->nom} avec " . count($tousColisIds) . " colis.");
    }

    /**
     * Liste des sacs
     */
    public function index()
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            abort(403, "Aucun bureau associé à votre compte.");
        }

        $feuilles = feuilleRoute::with(['bureauDepart', 'bureauArrivee', 'convoyeur'])
            ->where('bureau_depart_id', $bureau->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return view('agent.feuilles.index', [
            'bureau'   => $bureau,
            'feuilles' => $feuilles,
        ]);
    }

    /**
     * Génération de la référence unique du sac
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
}
