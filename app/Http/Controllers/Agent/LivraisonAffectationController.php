<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\livraison_domicile;
use App\Models\Livreur;
use Illuminate\Http\Request;

class LivraisonAffectationController extends Controller
{
    /**
     * Liste des livraisons sans livreur (à affecter) + liste des livreurs disponibles.
     */
    public function index()
    {
       // Livraisons à domicile non encore affectées
        $livraisons = livraison_domicile::with('colis')
            ->whereNull('livreur_id')
            ->whereHas('colis', function ($q) {
                $q->where('modeRetrait', 'DOMICILE');
            })
            ->whereIn('etat', ['EN_ATTENTE_AFFECTATION']) // adapte à tes statuts
            ->orderBy('date')
            ->get();

        // Tous les livreurs (ou filtrés par zone/bureau)
        $livreurs = Livreur::with('user')->get();

        return view('agent.livraison.a-affecter', compact('livraisons', 'livreurs'));
    }

    /**
     * Affecter une livraison à un livreur.
     */
    public function affecter(Request $request, livraison_domicile $livraison)
    {
        $data = $request->validate([
            'livreur_id' => ['required', 'exists:livreurs,id'],
        ]);

        //Mettre a jour de la livraison
        $livraison->update([
            'livreur_id' => $data['livreur_id'],
            'etat'     => 'ASSIGNEE', // ou 'ASSIGNEE', selon ta logique
        ]);

        return back()->with('success', 'Livraison affectée au livreur avec succès.');
    }
}
