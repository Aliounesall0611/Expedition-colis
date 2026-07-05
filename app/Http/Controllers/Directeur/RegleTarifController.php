<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\regle_tarif;
use App\Models\tarif_zone;
use Illuminate\Http\Request;

class RegleTarifController extends Controller
{
    public function index()
    {
        $regles = regle_tarif::with('tarifZone')
            ->orderBy('tarif_zone_id')
            ->orderBy('poidsMin')
            ->paginate(10);

        $zones = tarif_zone::orderBy('nomZone')->get();

        return view('directeur.tarifs.regles.index', compact('regles', 'zones'));
    }

    /**
     * Afficher le formulaire pour créer une règle pour une zone précise.
     * Route: directeur.tarifs.regles.create
     */
    public function create(tarif_zone $tarif_zone)
    {
        return view('directeur.tarifs.regles.create', compact('tarif_zone'));
    }

    /**
     * Enregistrer une nouvelle règle pour une zone.
     * Route: directeur.tarifs.regles.store
     */
    public function store(Request $request, tarif_zone $tarif_zone)
    {
        $data = $request->validate([
            'poidsMin' => ['required', 'numeric', 'min:0'],
            'poidsMax' => ['required', 'numeric', 'gt:poidsMin'],
            'prix'     => ['required', 'numeric', 'min:0'],
        ]);

        $data['tarif_zone_id'] = $tarif_zone->id;

        regle_tarif::create($data);

        // CORRECTION : Rediriger vers la liste des règles au lieu des zones
        return redirect()
            ->route('directeur.regles.index')
            ->with('success', "Règle de tarif enregistrée pour la zone {$tarif_zone->nomZone}.");
    }

    /**
     * Formulaire d'édition d'une règle.
     */
    public function edit(regle_tarif $regle_tarif)
    {
        $zones = tarif_zone::orderBy('nomZone')->get();

        return view('directeur.tarifs.regles.edit', [
            'regle_tarif' => $regle_tarif,
            'zones'       => $zones,
        ]);
    }

    /**
     * Mise à jour d'une règle existante.
     */
    public function update(Request $request, regle_tarif $regle_tarif)
    {
        $data = $request->validate([
            'tarif_zone_id' => ['required', 'exists:tarif_zones,id'],
            'poidsMin'      => ['required', 'numeric', 'min:0'],
            'poidsMax'      => ['required', 'numeric', 'gt:poidsMin'],
            'prix'          => ['required', 'numeric', 'min:0'],
        ]);

        $regle_tarif->update($data);

        // CORRECTION : Rediriger vers la liste des règles au lieu des zones
        return redirect()
            ->route('directeur.regles.index')
            ->with('success', 'Règle de tarif mise à jour avec succès.');
    }

    /**
     * Suppression d'une règle.
     */
    public function destroy(regle_tarif $regle_tarif)
    {
        $regle_tarif->delete();

        // CORRECTION : Rediriger vers la liste des règles au lieu des zones
        return redirect()
            ->route('directeur.regles.index')
            ->with('success', 'Règle de tarif supprimée avec succès.');
    }
}