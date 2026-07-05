<?php

namespace App\Http\Controllers;

use App\Models\coli;
use Illuminate\Http\Request;
use App\Models\Bureau;

class PublicTrackingController extends Controller
{

/**
 * Gère la soumission POST du formulaire de recherche (fallback)
 */
public function search(Request $request)
{
    // Rediriger vers la route GET de recherche AJAX
    $reference = $request->input('reference');

    if (!$reference) {
        return redirect()->route('public.tracking.search')
            ->with('error', 'Veuillez saisir une référence.');
    }

    return redirect()->route('public.tracking.rechercher', ['reference' => $reference]);
}
    /**
     * Afficher la page d'accueil avec formulaire de recherche et tarif
     */
    public function searchForm()
    {
        $bureaux = Bureau::orderBy('nom')->get();
        return view('welcome', compact('bureaux'));
    }

    /**
     * Recherche AJAX pour le suivi de colis - Version améliorée
     */
     public function rechercherAjax(Request $request)
    {
        $reference = $request->input('reference');

        $colis = coli::with(['bureauOrigine', 'bureauDestinataire'])
            ->where('reference', $reference)
            ->first();

        // Retourner la vue avec les résultats
        return view('partials.tracking-result', compact('colis', 'reference'));
    }
}
