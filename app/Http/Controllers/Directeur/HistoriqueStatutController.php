<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\historiqueStatu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HistoriqueStatutController extends Controller
{
    public function index(Request $request)
    {
        // Récupérer tous les colis avec leurs relations
        $query = coli::with([
            'bureauOrigine',
            'agent',
            'agent.user',
            'historiques' => function ($q) {
                $q->orderBy('date', 'desc')
                  ->orderBy('heure', 'desc')
                  ->limit(1);
            },
            'historiques.user'
        ]);

        // Filtre par référence de colis
        if ($request->filled('reference')) {
            $query->where('reference', 'like', '%' . $request->reference . '%');
        }

        // Filtre par statut actuel du colis
        if ($request->filled('statut')) {
            $query->where('statuCourant', $request->statut);
        }

        // Filtre par bureau d'origine
        if ($request->filled('bureau_id')) {
            $query->where('bureau_origine_id', $request->bureau_id);
        }

        // Filtre par date de création
        if ($request->filled('date_debut')) {
            $query->whereDate('dateCreation', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('dateCreation', '<=', $request->date_fin);
        }

        $colis = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistiques
        $stats = [
            'total_colis' => coli::count(),
            'colis_aujourdhui' => coli::whereDate('dateCreation', today())->count(),
            'par_statut' => coli::select('statuCourant', DB::raw('count(*) as total'))
                ->groupBy('statuCourant')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get(),
            'total_historiques' => historiqueStatu::count(),
        ];

        // Liste des statuts pour le filtre
        $statuts = array_keys(coli::statutLabels());

        // Liste des bureaux pour le filtre
        $bureaux = \App\Models\Bureau::orderBy('nom')->get();

        return view('directeur.historique-statuts.index', compact('colis', 'stats', 'statuts', 'bureaux'));
    }

    // Méthode pour voir l'historique complet d'un colis spécifique
    public function show($id)
    {
        // Récupérer le colis
        $colis = coli::with([
            'bureauOrigine',
            'bureauDestinataire',
            'agent',
            'agent.user',
        ])->findOrFail($id);

        // Récupérer l'historique du colis directement
        $historiques = historiqueStatu::with('user')
            ->where('coli_id', $id)
            ->orderBy('date', 'desc')
            ->orderBy('heure', 'desc')
            ->get();

        // Debug - si vous voulez voir les données
        // dd($historiques);

        return view('directeur.historique-statuts.show', compact('colis', 'historiques'));
    }
}