<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class IncidentController extends Controller
{
    /**
     * Afficher la liste des incidents
     */
    public function index(Request $request)
    {
        $query = Incident::with(['feuilleRoute', 'convoyeur.user']);

        // Filtre par statut
        if ($request->has('statut') && $request->statut !== 'all') {
            $query->where('statut', $request->statut);
        }

        // Filtre par période
        if ($request->has('date_range') && $request->date_range !== 'all') {
            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('date_signalement', today());
                    break;
                case 'week':
                    $query->whereBetween('date_signalement', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('date_signalement', now()->month);
                    break;
            }
        }

        $incidents = $query->orderBy('created_at', 'desc')->paginate(15);

        $stats = [
            'total' => Incident::count(),
            'en_attente' => Incident::where('statut', 'EN_ATTENTE')->count(),
            'en_traitement' => Incident::where('statut', 'EN_TRAITEMENT')->count(),
            'resolus' => Incident::where('statut', 'RESOLU')->count(),
        ];

        return view('directeur.incidents.index', compact('incidents', 'stats'));
    }

    /**
     * Afficher les détails d'un incident
     */
    public function show(Incident $incident)
    {
        $incident->load(['feuilleRoute.bureauDepart', 'feuilleRoute.bureauArrivee', 'convoyeur.user']);
        return view('directeur.incidents.show', compact('incident'));
    }

    /**
     * Marquer un incident comme "En traitement"
     */
    public function traiter(Request $request, Incident $incident)
    {
        // Vérifier que l'incident est en attente
        if ($incident->statut !== 'EN_ATTENTE') {
            return redirect()
                ->route('directeur.incidents.show', $incident)
                ->with('error', 'Cet incident ne peut pas être traité car il n\'est plus en attente.');
        }

        try {
            $incident->update([
                'statut' => 'EN_TRAITEMENT',
            ]);

            // Ajouter une note de traitement
            if ($request->filled('note_traitement')) {
                $incident->note_traitement = $request->note_traitement;
                $incident->traite_par = Auth::id();
                $incident->date_traitement = now();
                $incident->save();
            }

            // Log l'action
            Log::info('Incident marqué en traitement', [
                'incident_id' => $incident->id,
                'traite_par' => Auth::user()->nom . ' ' . Auth::user()->prenom,
                'note' => $request->note_traitement
            ]);

            return redirect()
                ->route('directeur.incidents.show', $incident)
                ->with('success', 'L\'incident a été marqué comme "En traitement".');

        } catch (\Exception $e) {
            Log::error('Erreur lors du traitement de l\'incident: ' . $e->getMessage());
            return redirect()
                ->route('directeur.incidents.show', $incident)
                ->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Marquer un incident comme "Résolu"
     */
    public function resoudre(Request $request, Incident $incident)
    {
         if ($incident->statut !== 'EN_TRAITEMENT' && $incident->statut !== 'EN_ATTENTE') {
            return redirect()->back()->with('error', 'Cet incident ne peut pas être résolu.');
        }

        $request->validate([
            'solution' => 'required|string|min:10|max:1000',
        ]);

        $incident->update([
            'statut' => 'RESOLU',
            'solution' => $request->solution,
            'resolu_par' => Auth::id(),
            'date_resolution' => now(),
        ]);

        Log::info('Incident résolu', [
            'incident_id' => $incident->id,
            'resolu_par' => Auth::user()->nom . ' ' . Auth::user()->prenom,
            'solution' => $request->solution
        ]);

        return redirect()->route('directeur.incidents.show', $incident)
            ->with('success', 'Incident marqué comme "Résolu".');
    }

    /**
     * Supprimer un incident (soft delete ou hard delete selon besoin)
     */
    public function destroy(Incident $incident)
    {
        try {
            $incident->delete();

            Log::info('Incident supprimé', [
                'incident_id' => $incident->id,
                'supprime_par' => Auth::user()->nom . ' ' . Auth::user()->prenom
            ]);

            return redirect()
                ->route('directeur.incidents.index')
                ->with('success', 'L\'incident a été supprimé.');

        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression de l\'incident: ' . $e->getMessage());
            return redirect()
                ->route('directeur.incidents.index')
                ->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }

    /**
     * Exporter les incidents (CSV)
     */
    public function export(Request $request)
    {
        $query = Incident::with(['feuilleRoute', 'convoyeur.user']);

        if ($request->has('statut') && $request->statut !== 'all') {
            $query->where('statut', $request->statut);
        }

        $incidents = $query->get();

        $filename = 'incidents_' . date('Y-m-d_His') . '.csv';

        $handle = fopen('php://temp', 'w+');

        // En-têtes CSV
        fputcsv($handle, [
            'ID',
            'Date signalement',
            'Référence feuille',
            'Convoyeur',
            'Motif',
            'Statut',
            'Solution',
            'Date résolution'
        ]);

        foreach ($incidents as $incident) {
            fputcsv($handle, [
                $incident->id,
                $incident->date_signalement?->format('d/m/Y H:i'),
                $incident->feuilleRoute?->reference,
                $incident->convoyeur?->user?->nom . ' ' . $incident->convoyeur?->user?->prenom,
                $incident->motif,
                $incident->statut,
                $incident->solution,
                $incident->date_resolution?->format('d/m/Y H:i')
            ]);
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return response($csvContent, 200)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Statistiques détaillées des incidents
     */
    public function statistiques()
    {
        $stats = [
            'par_statut' => [
                'EN_ATTENTE' => Incident::where('statut', 'EN_ATTENTE')->count(),
                'EN_TRAITEMENT' => Incident::where('statut', 'EN_TRAITEMENT')->count(),
                'RESOLU' => Incident::where('statut', 'RESOLU')->count(),
            ],
            'par_mois' => Incident::selectRaw('DATE_FORMAT(date_signalement, "%Y-%m") as mois, COUNT(*) as total')
                ->groupBy('mois')
                ->orderBy('mois', 'desc')
                ->limit(6)
                ->get(),
            'taux_resolution' => [
                'total' => Incident::count(),
                'resolus' => Incident::where('statut', 'RESOLU')->count(),
                'pourcentage' => Incident::count() > 0
                    ? round((Incident::where('statut', 'RESOLU')->count() / Incident::count()) * 100, 1)
                    : 0
            ]
        ];

        return response()->json($stats);
    }
}
