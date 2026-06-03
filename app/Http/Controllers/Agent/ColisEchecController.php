<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\livraison_domicile;
use App\Models\livreur;
use App\Models\vehicule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $colis = coli::with('livraisonDomicile')
            ->where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'ECHEC_LIVRAISON_DOM')
            ->get();

        $livreurs = livreur::with('user')->orderBy('id')->get();
        $vehicules = vehicule::where('actif', true)->orderBy('immatriculation')->get();

        return view('agent.colis.echecs-dom', compact('colis', 'bureau', 'livreurs', 'vehicules'));
    }

     /**
     * Liste des colis à retourner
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
                'hasBureau' => false
            ]);
        }

        // Colis non retirés avec date limite dépassée
        $colisARetourner = coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'PRET_RETRAIT_BUREAU')
            ->where('datelimite', '<', Carbon::today())
            ->get();

        // Retours déjà initiés
        $retoursEnCours = coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'EN_RETOUR_ORIGINE')
            ->get();

        return view('agent.retours.index', compact('colisARetourner', 'retoursEnCours', 'bureau'));
    }

    /**
 * Formulaire pour initier un retour
 */
public function formInitierRetour(coli $colis)
{
    $user = Auth::user();
    $agentPost = $user->agentPost;
    $bureau = $agentPost?->bureau;

    if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
        abort(403, "Ce colis n'appartient pas à votre bureau.");
    }

    $motifs = [
        'NON_RETIRE_BUREAU' => '🏢 Non retiré au bureau (délai dépassé)',
        'ECHEC_LIVRAISON_DOMICILE' => '🏠 Échec de livraison à domicile',
        'REFUS_CLIENT' => '❌ Refus du client',
        'ADRESSE_INEXACTE' => '📍 Adresse inexacte',
        'CLIENT_ABSENT' => '🚪 Client absent après plusieurs tentatives',
        'AUTRE' => '📝 Autre motif'
    ];

    return view('agent.retours.initier', compact('colis', 'motifs'));
}

    /**
 * Initier un retour de colis
 */
public function initierRetour(Request $request, coli $colis)
{
    $user = Auth::user();
    $agentPost = $user->agentPost;
    $bureau = $agentPost?->bureau;

    if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
        abort(403, "Ce colis n'appartient pas à votre bureau.");
    }

    $data = $request->validate([
        'motif_retour' => ['required', 'string', 'max:255'],
        'commentaire' => ['nullable', 'string', 'max:500'],
    ]);

    $colis->update([
        'statuCourant' => 'EN_RETOUR_ORIGINE',
        'dateRetourInitie' => now(),
    ]);

    return redirect()
        ->route('agent.retours.liste')
        ->with('success', "Le retour du colis {$colis->reference} a été initié avec succès.");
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
     * Marquer comme retour à l'origine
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

        $colis->update(['statuCourant' => 'EN_RETOUR_ORIGINE']);

        return back()->with('success', "Le colis est marqué en retour vers le bureau d'origine.");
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

        if ($colis->statuCourant !== 'EN_RETOUR_ORIGINE') {
            return back()->with('error', "Ce colis n'est pas en cours de retour.");
        }

        $colis->update(['statuCourant' => 'RETOURNE_ORIGINE']);

        return redirect()
            ->route('agent.colis.show', $colis)
            ->with('success', "Le colis {$colis->reference} a été réceptionné au bureau d'origine.");
    }
}
