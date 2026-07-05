<?php

namespace App\Http\Controllers\Convoyeur;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncidentController extends Controller
{
    /**
     * Liste des incidents du convoyeur connecté
     */
    public function index()
    {
        $user = Auth::user();
        $convoyeur = $user->convoyeur;

        if (!$convoyeur) {
            abort(403, "Aucun profil convoyeur associé à ce compte.");
        }

        $incidents = Incident::where('convoyeur_id', $convoyeur->id)
            ->with('feuilleRoute')
            ->orderByDesc('created_at')
            ->paginate(15);

        $incidentsEnAttente = Incident::where('convoyeur_id', $convoyeur->id)
            ->where('statut', 'EN_ATTENTE')
            ->count();

        $incidentsTraites = Incident::where('convoyeur_id', $convoyeur->id)
            ->where('statut', 'TRAITE')
            ->count();

        $incidentsResolus = Incident::where('convoyeur_id', $convoyeur->id)
            ->where('statut', 'RESOLU')
            ->count();

        return view('convoyeur.incidents.index', compact(
            'incidents',
            'incidentsEnAttente',
            'incidentsTraites',
            'incidentsResolus'
        ));
    }

    /**
     * Détail d'un incident
     */
    public function show(Incident $incident)
    {
        $user = Auth::user();
        $convoyeur = $user->convoyeur;

        if (!$convoyeur || $incident->convoyeur_id !== $convoyeur->id) {
            abort(403, "Cet incident ne vous appartient pas.");
        }

        $incident->load('feuilleRoute', 'feuilleRoute.bureauDepart', 'feuilleRoute.bureauArrivee');

        return view('convoyeur.incidents.show', compact('incident'));
    }

    /**
     * Liste des incidents d'une feuille spécifique
     */
    public function feuilleIncidents(feuilleRoute $feuille)
    {
        $user = Auth::user();
        $convoyeur = $user->convoyeur;

        if (!$convoyeur || $feuille->convoyeur_id !== $convoyeur->id) {
            abort(403, "Cette feuille ne vous appartient pas.");
        }

        $incidents = Incident::where('feuille_route_id', $feuille->id)
            ->where('convoyeur_id', $convoyeur->id)
            ->orderByDesc('created_at')
            ->get();

        return view('convoyeur.incidents.feuille', compact('feuille', 'incidents'));
    }
}
