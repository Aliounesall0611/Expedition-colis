<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\tarif_zone;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    /**
     * Liste des zones tarifaires.
     */
    public function index()
    {
        // On liste les zones, éventuellement paginées
        $zones = tarif_zone::orderBy('nomZone')->paginate(10);

        return view('directeur.tarifs.index', compact('zones'));
    }

    /**
     * Formulaire de création d'une nouvelle zone.
     */
    public function create()
    {
        return view('directeur.tarifs.create');
    }

    /**
     * Enregistrement d'une nouvelle zone.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomZone'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        tarif_zone::create($data);

        return redirect()
            ->route('directeur.tarifs.index')
            ->with('success', 'Zone tarifaire créée avec succès.');
    }

    /**
     * Formulaire d'édition d'une zone.
     */
    public function edit(tarif_zone $tarif_zone)
    {
        $tarif = $tarif_zone;

        return view('directeur.tarifs.edit', compact('tarif'));
    }


    /**
     * Mise à jour d'une zone.
     */
    public function update(Request $request, tarif_zone $tarif)
    {
        $data = $request->validate([
            'nomZone'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $tarif->update($data);

        return redirect()
            ->route('directeur.tarifs.index')
            ->with('success', 'Zone tarifaire mise à jour avec succès.');
    }

    /**
     * Suppression d'une zone (et de ses règles liées grâce au cascadeOnDelete).
     */
     public function destroy(tarif_zone $tarif)
{
    try {
        // Vérifier si la zone a des règles associées
        if ($tarif->regles()->count() > 0) {
            $tarif->regles()->delete();
        }

        // Supprimer la zone
        $tarif->delete();

        return redirect()
            ->route('directeur.tarifs.index')
            ->with('success', 'Zone tarifaire supprimée avec succès.');

    } catch (\Exception $e) {
        return redirect()
            ->route('directeur.tarifs.index')
            ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
    }
}

    public function show(tarif_zone $tarif_zone)
{
    // Charge les règles tarifaires associées
    $tarif_zone->load('regles');

    // Quelques données dérivées utiles pour la vue
    $nombreRegles = $tarif_zone->regles->count();

    // Exemple : bornes min / max sur le poids ou le prix (à adapter selon tes colonnes)
    $poidsMin = $tarif_zone->regles->min('poidsMin');
    $poidsMax = $tarif_zone->regles->max('poidsMax');

    $prixMin = $tarif_zone->regles->min('prix');
    $prixMax = $tarif_zone->regles->max('prix');

    return view('directeur.tarifs.show', compact(
        'tarif_zone',
        'nombreRegles',
        'poidsMin',
        'poidsMax',
        'prixMin',
        'prixMax'
    ));
}
}
