<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\livraison_domicile;
use App\Models\livreur;
use App\Models\vehicule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ColisEchecController extends Controller
{
    // Liste des colis en échec DOM pour le bureau destinataire
    public function index()
{
    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureau    = $agentPost?->bureau;

    if (! $bureau) {
        // ici on définit bien hasBureau = false
        $hasBureau = false;

        return view('agent.colis.echecs-dom', [
            'colis'      => collect(),
            'hasBureau'  => $hasBureau,
            'bureau'     => null,
            'livreurs'   => collect(),
            'vehicules'  => collect(),
        ]);
    }

    $hasBureau = true;

    $colis = coli::with('livraisonDomicile')
        ->where('bureau_destinataire_id', $bureau->id)
        ->where('statuCourant', 'ECHEC_LIVRAISON_DOM')
        ->get();

    $livreurs  = livreur::with('user')->orderBy('id')->get();
    $vehicules = vehicule::where('actif', true)->orderBy('immatriculation')->get();

    return view('agent.colis.echecs-dom', compact('colis', 'hasBureau', 'bureau', 'livreurs', 'vehicules'));
}

    // 1) Basculer en PRET_RETRAIT_BUREAU
    public function marquerPretRetrait(coli $colis)
    {
        $user      = Auth::user();
        $agentPost = $user->agentPost;
        $bureau    = $agentPost?->bureau;

        if (! $bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau.");
        }

        if ($colis->statuCourant !== 'ECHEC_LIVRAISON_DOM') {
            return back()->with('error', "Ce colis n'est pas en échec de livraison domicile.");
        }

        $colis->update([
            'statuCourant' => 'PRET_RETRAIT_BUREAU',
        ]);

        return back()->with('success', "Le colis est maintenant disponible pour retrait au bureau.");
    }

    // 2) Marquer en EN_RETOUR_ORIGINE
    public function marquerRetourOrigine(coli $colis)
    {
        $user      = Auth::user();
        $agentPost = $user->agentPost;
        $bureau    = $agentPost?->bureau;

        //Le colis doit appartenir a ce bureau destinataire
        if (! $bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau.");
        }

        //On autorise le retour soit apres echec livraison, soit depuis le bureau ( apres 7 jours)
        if (! in_array($colis->statuCourant, ['ECHEC_LIVRAISON_DOM', 'PRET_RETRAIT_BUREAU', 'ARRIVE_AU_BUREAU_DEST'])) {
        return back()->with('error', "Ce colis ne peut pas être mis en retour depuis ce statut.");
         }

        if ($colis->statuCourant !== 'ECHEC_LIVRAISON_DOM') {
            return back()->with('error', "Ce colis n'est pas en échec de livraison domicile.");
        }

        $colis->update([
            'statuCourant' => 'EN_RETOUR_ORIGINE',
        ]);

        return back()->with('success', "Le colis est marqué en retour vers le bureau d'origine.");
    }

    // 3) Reprogrammer une nouvelle livraison domicile
    public function reprogrammerLivraisonDomicile(Request $request, coli $colis)
    {
        $user      = Auth::user();
        $agentPost = $user->agentPost;
        $bureau    = $agentPost?->bureau;

        if (! $bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau destinataire.");
        }

        if ($colis->statuCourant !== 'ECHEC_LIVRAISON_DOM') {
            return back()->with('error', "Ce colis n'est pas en échec de livraison domicile.");
        }

        $data = $request->validate([
            'adresse'         => ['required', 'string', 'max:255'],
            'repere'          => ['nullable', 'string', 'max:255'],
            'telephoneClient' => ['required', 'string', 'max:50'],
            'numId'           => ['required', 'integer'],
            'date'            => ['required', 'date'],
            'livreur_id'      => ['required', 'exists:livreurs,id'],
            'vehicule_id'     => ['required', 'exists:vehicules,id'],
        ]);

        // Créer une nouvelle livraison_domicile pour ce colis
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

        // Remettre le colis dans un statut de livraison en cours
        $colis->update([
            'statuCourant' => 'EN_LIVRAISON_DOM',
        ]);

        return back()->with('success', "Nouvelle livraison à domicile reprogrammée pour le colis {$colis->reference}.");
    }
}