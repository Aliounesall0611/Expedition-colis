<?php

namespace App\Http\Controllers;

use App\Models\Bureau;
use Illuminate\Http\Request;

class PublicTarifController extends Controller
{
    /**
     * Afficher le formulaire de calcul de tarif
     */
    public function index()
    {
        $bureaux = Bureau::orderBy('nom')->get();
        return view('public.tarif.index', compact('bureaux'));
    }

    /**
     * Calculer le tarif via AJAX
     */
    public function calculer(Request $request)
    {
        $data = $request->validate([
            'origine_id' => ['required', 'exists:bureaux,id'],
            'destination_id' => ['required', 'exists:bureaux,id'],
            'poids' => ['required', 'numeric', 'min:0.01'],
            'type_colis' => ['nullable', 'in:COLIS,COURIER'],
        ]);

        $origine = Bureau::find($data['origine_id']);
        $destination = Bureau::find($data['destination_id']);

        // Calcul du tarif
        $montant = $this->calculerPrix($origine, $destination, $data['poids'], $data['type_colis'] ?? 'COLIS');

        return response()->json([
            'success' => true,
            'montant' => $montant,
            'origine' => $origine->nom,
            'destination' => $destination->nom,
        ]);
    }

    /**
     * Calcul du prix (à adapter selon vos règles)
     */
    private function calculerPrix($origine, $destination, float $poids, string $typeColis): float
    {
        // Tarif de base selon la zone du bureau destinataire
        $zone = $destination->tarifZone;

        if (!$zone) {
            $prixBase = 1000;
        } else {
            $regle = $zone->regles()
                ->where('poidsMin', '<=', $poids)
                ->where('poidsMax', '>=', $poids)
                ->first();

            $prixBase = $regle ? $regle->prix : 1000;
        }

        // Coefficient pour le type de colis (courrier = +25%)
        $coef = ($typeColis === 'COURIER') ? 1.25 : 1.0;

        return round($prixBase * $coef);
    }
}
