<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\convoyeur;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;

class ConvoyeurFeuilleRouteController extends Controller
{
    public function index()
    {
        $feuilles = feuilleRoute::with(['bureauDepart', 'bureauArrivee'])
            ->whereNull('convoyeur_id')
            ->where('etat', 'PANIFIER')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return view('directeur.feuilles.affectation.index', [
            'feuilles' => $feuilles,
        ]);
    }

    public function edit(feuilleRoute $feuille)
    {
        if ($feuille->convoyeur_id !== null || $feuille->etat !== 'PANIFIER') {
            abort(403, 'Cette feuille de route est déjà affectée ou en cours.');
        }

        $convoyeurs = convoyeur::with('user')->orderBy('matricule')->get();

        return view('directeur.feuilles.affectation.edit', [
            'feuille'    => $feuille,
            'convoyeurs' => $convoyeurs,
        ]);
    }

    public function update(Request $request, feuilleRoute $feuille)
    {
        if ($feuille->convoyeur_id !== null || $feuille->etat !== 'PANIFIER') {
            abort(403, 'Cette feuille de route est déjà affectée ou en cours.');
        }

        $data = $request->validate([
            'convoyeur_id' => ['required', 'exists:convoyeurs,id'],
        ]);

        $feuille->update([
            'convoyeur_id' => $data['convoyeur_id'],
            'etat'         => 'EN_COURS',
        ]);

        return redirect()
            ->route('directeur.feuilles.affectation.index')
            ->with('success', "Convoyeur affecté à la feuille {$feuille->reference}.");
    }
}