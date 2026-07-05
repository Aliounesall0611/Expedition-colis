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
 * Version améliorée avec gestion des retours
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
            ->where('bureau_origine_id', $bureauDestId) // Le bureau d'origine est le bureau destinataire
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
 * Version améliorée avec gestion des retours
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
        'type_expedition'   => ['nullable', 'in:NORMAL,RETOUR'],
    ]);

    $bureauDest = Bureau::findOrFail($data['bureau_arrivee_id']);
    $typeExpedition = $data['type_expedition'] ?? 'NORMAL';

    // Séparer les colis normaux des colis de retour
    $colisNormaux = coli::whereIn('id', $data['colis_ids'])
        ->where('bureau_origine_id', $bureau->id)
        ->where('bureau_destinataire_id', $bureauDest->id)
        ->where('statuCourant', 'ENREGISTRE')
        ->get();

    $colisRetour = coli::whereIn('id', $data['colis_ids'])
        ->where('bureau_destinataire_id', $bureau->id)
        ->where('bureau_origine_id', $bureauDest->id)
        ->where('statuCourant', 'EN_RETOUR_ORIGINE')
        ->get();

    if ($colisNormaux->isEmpty() && $colisRetour->isEmpty()) {
        return back()->with('error', 'Aucun colis valide sélectionné pour ce sac.');
    }

    // Déterminer le contenu du sac
    $contenu = 'Colis divers';
    if ($colisRetour->isNotEmpty()) {
        $contenu = 'RETOUR - Colis en retour vers origine';
    }

    // Générer la référence du sac
    $referenceSac = $this->genererReferenceSac($bureau, $bureauDest, $colisRetour->isNotEmpty());

    // Création de la feuille de route
    $feuille = feuilleRoute::create([
        'reference'         => $referenceSac,
        'reference_colis'   => $colisNormaux->pluck('reference')->merge($colisRetour->pluck('reference'))->join(', '),
        'convoyeur_id'      => null,
        'bureau_depart_id'  => $bureau->id,
        'bureau_arrivee_id' => $bureauDest->id,
        'date'              => now()->toDateString(),
        'etat'              => 'PANIFIER',
        'contenu'           => $contenu,
        'bureau_exp'        => $bureau->nom,
        'bureau_dest'       => $bureauDest->nom,
    ]);

    // Attacher les colis à la feuille de route
    $tousColisIds = $colisNormaux->pluck('id')->merge($colisRetour->pluck('id'))->all();
    $feuille->colis()->attach($tousColisIds);

    // Mettre à jour le statut des colis normaux
    if ($colisNormaux->isNotEmpty()) {
        coli::whereIn('id', $colisNormaux->pluck('id'))
            ->update(['statuCourant' => 'EN_EXPEDITION']);
    }

    // Les colis de retour restent en EN_RETOUR_ORIGINE
    // Ils seront mis à jour lors de la réception du sac

    $message = "Feuille de route {$feuille->reference} créée pour {$bureauDest->nom} avec " . count($tousColisIds) . " colis.";
    if ($colisRetour->isNotEmpty()) {
        $message .= " (" . $colisRetour->count() . " colis en retour)";
    }

    return redirect()
        ->route('agent.feuilles.index')
        ->with('success', $message);
}

    /**
 * Liste des sacs (feuilles de route) du bureau
 */
public function index()
{
    $user = Auth::user();
    $agentPost = $user->agentPost;
    $bureau = $agentPost?->bureau;
    $bureauId = $bureau?->id;

    if (!$bureauId) {
        return view('agent.feuilles.index', [
            'hasBureau' => false,
            'feuilles' => collect(),
            'bureau' => null,
            'sacsCrees' => 0,
            'sacsRecus' => 0,
        ]);
    }

    // ✅ Récupérer les FEUILLES DE ROUTE (SACS) et non les colis
    $feuilles = feuilleRoute::where('bureau_depart_id', $bureauId)
        ->orWhere('bureau_arrivee_id', $bureauId)
        ->with(['bureauDepart', 'bureauArrivee', 'convoyeur', 'colis'])
        ->orderBy('created_at', 'desc')
        ->orderBy('id', 'desc')
        ->paginate(15);

    // Statistiques des sacs
    $sacsCrees = feuilleRoute::where('bureau_depart_id', $bureauId)->count();
    $sacsRecus = feuilleRoute::where('bureau_arrivee_id', $bureauId)->count();

    return view('agent.feuilles.index', [
        'hasBureau' => true,
        'bureau' => $bureau,
        'feuilles' => $feuilles,
        'sacsCrees' => $sacsCrees,
        'sacsRecus' => $sacsRecus,
    ]);
}

    /**
 * Génération de la référence unique du sac
 */
private function genererReferenceSac(Bureau $origine, Bureau $dest, bool $estRetour = false): string
{
    $date = now()->format('Ymd');
    $codeOrig = $origine->codeInterne ?? 'XXX';
    $codeDest = $dest->codeInterne ?? 'YYY';
    $prefix = $estRetour ? 'RET' : 'SAC';

    $count = feuilleRoute::where('bureau_depart_id', $origine->id)
        ->where('bureau_arrivee_id', $dest->id)
        ->whereDate('date', today())
        ->where('contenu', $estRetour ? 'LIKE' : 'NOT LIKE', '%RETOUR%')
        ->count();

    $numero = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

    return "{$prefix}-{$codeOrig}-{$codeDest}-{$date}-{$numero}";
}
}