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
    // Choisir le bureau destinataire et les colis à mettre dans le sac
    public function create(Request $request)
    {
        $user      = Auth::user();
        $agentPost = $user->agentPost;
        $bureau    = $agentPost?->bureau;

        if (! $bureau) {
            abort(403, "Aucun bureau associé à votre compte.");
        }

        // Bureau destinataire sélectionné
        $bureauDestId = $request->input('bureau_destinataire_id');

        // Tous les bureaux possibles comme destinataires
        $bureauxDest = Bureau::where('id', '!=', $bureau->id)
            ->orderBy('nom')
            ->get();

        $colis = collect();

        if ($bureauDestId) {
            // Colis ENREGISTRE de ce bureau vers ce bureau destinataire
            $colis = coli::where('bureau_origine_id', $bureau->id)
                ->where('bureau_destinataire_id', $bureauDestId)
                ->where('statuCourant', 'ENREGISTRE')
                ->orderBy('dateCreation', 'desc')
                ->get();
        }

        return view('agent.feuilles.create', [
            'bureauOrigine'       => $bureau,
            'bureauxDest'         => $bureauxDest,
            'colis'               => $colis,
            'bureauDestSelection' => $bureauDestId,
        ]);
    }

    // Création de la feuille de route + attache des colis
    public function store(Request $request)
    {
        $user      = Auth::user();
        $agentPost = $user->agentPost;
        $bureau    = $agentPost?->bureau;

        if (! $bureau) {
            abort(403, "Aucun bureau associé à votre compte.");
        }

        $data = $request->validate([
            // CORRECTION : underscore au lieu de tiret
            'bureau_arrivee_id' => ['required', 'exists:bureaux,id'],
            'colis_ids'         => ['required', 'array'],
            'colis_ids.*'       => ['required', 'exists:colis,id'],
        ]);

        $bureauDest = Bureau::findOrFail($data['bureau_arrivee_id']);

        // Ne prendre que les colis ENREGISTRE de ce bureau vers ce destinataire
        $colis = coli::whereIn('id', $data['colis_ids'])
            ->where('bureau_origine_id', $bureau->id)
            ->where('bureau_destinataire_id', $bureauDest->id)
            ->where('statuCourant', 'ENREGISTRE')
            ->get();

        if ($colis->isEmpty()) {
            return back()->with('error', 'Aucun colis valide sélectionné pour ce sac.');
        }

        // Générer la référence du sac
        $referenceSac = $this->genererReferenceSac($bureau, $bureauDest);

        // Création de la feuille de route
        $feuille = feuilleRoute::create([
            'reference'         => $referenceSac, // nécessite la colonne + fillable
            'reference_colis' => $colis->pluck('reference')->join(', '), // liste des références des colis
            'convoyeur_id'      => null,          // à affecter plus tard
            'bureau_depart_id'  => $bureau->id,
            'bureau_arrivee_id' => $bureauDest->id,
            'date'              => now()->toDateString(),
            'etat'              => 'PANIFIER',
            'contenu'           => 'Colis divers',
            'bureau_exp'        => $bureau->nom,
            'bureau_dest'       => $bureauDest->nom,
        ]);

        // Attacher les colis à la feuille de route (table pivot colis_feuille_route)
        $feuille->colis()->attach($colis->pluck('id')->all());

        // Mettre à jour le statut des colis
        coli::whereIn('id', $colis->pluck('id'))
            ->update(['statuCourant' => 'EN_EXPEDITION']);

        return redirect()
            ->route('agent.dashboard')
            ->with('success', "Feuille de route {$feuille->reference} créée pour {$bureauDest->nom} avec {$colis->count()} colis.");
    }

    //Methode index
    public function index()
{
    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureau    = $agentPost?->bureau;

    if (! $bureau) {
        abort(403, "Aucun bureau associé à votre compte.");
    }

    // Tous les sacs créés depuis CE bureau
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

    // Génération de la référence unique du sac
    private function genererReferenceSac(Bureau $origine, Bureau $dest): string
    {
        $date     = now()->format('Ymd');
        $codeOrig = $origine->codeInterne ?? 'XXX';
        $codeDest = $dest->codeInterne ?? 'YYY';

        $count = feuilleRoute::where('bureau_depart_id', $origine->id)
            ->where('bureau_arrivee_id', $dest->id)
            ->whereDate('date', today())
            ->count();

        $numero = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        // Exemple : SAC-DK-TH-20260407-001
        return "YNM-{$codeOrig}-{$codeDest}-{$date}-{$numero}";
    }
}