<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReceptionFeuilleRouteController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;
        $bureauId = $bureau?->id;

        if(!$bureauId){
            return view('agent.feuilles.reception',[
                'hasBureau' => false,
                'feuilles' => collect(),
                'feuillePrincipale' => null,
                'bureau'=>null,
            ]);
        }

        // Récupérer toutes les feuilles en cours vers ce bureau
        $feuilles = feuilleRoute::with(['convoyeur.user', 'colis'])
            ->where('bureau_arrivee_id', $bureauId)
            ->where('etat', 'EN_COURS')
            ->orderBy('date', 'asc')
            ->get();

        // Charger le nombre de colis pour chaque feuille
        foreach ($feuilles as $feuille) {
            $feuille->colis_count = $feuille->colis()->count();
        }

        $feuillePrincipale = $feuilles->first() ?: null;

        return view('agent.feuilles.reception',[
            'hasBureau' => true,
            'feuilles' => $feuilles,
            'feuillePrincipale' => $feuillePrincipale,
            'bureau' => $bureau,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;
        $bureauId = $bureau?->id;

        if(!$bureauId){
            return redirect()
                ->route('agent.feuilles.reception.form')
                ->with('error','Aucun bureau associé à votre compte.');
        }

        $data = $request->validate([
            'feuille_route_id' => ['required', 'exists:feuille_routes,id'],
            'est_retour' => ['nullable', 'boolean'],
        ]);

        $feuille = feuilleRoute::where('id', $data['feuille_route_id'])
            ->where('bureau_arrivee_id', $bureauId)
            ->where('etat', 'EN_COURS')
            ->firstOrFail();

        try {
            DB::beginTransaction();

            $colisIds = $feuille->colis()->pluck('colis.id');

            // Vérifier si c'est un retour ou une expédition normale
            $estRetour = $data['est_retour'] ?? false;

            // Si ce n'est pas spécifié, on détermine automatiquement
            if (!$estRetour) {
                $colisTest = coli::whereIn('id', $colisIds)->first();
                if ($colisTest && $colisTest->statuCourant === 'EN_RETOUR_ORIGINE') {
                    $estRetour = true;
                }
            }

            if ($estRetour) {
                // RETOUR vers bureau d'origine
                // Les colis arrivent au bureau d'origine
                coli::whereIn('id', $colisIds)
                    ->where('bureau_origine_id', $bureauId)
                    ->update([
                        'statuCourant' => 'ARRIVE_AU_BUREAU_DEST',
                        'dateArriveDest' => now()->toDateString(),
                    ]);

                $message = 'Feuille de route réceptionnée. Les colis en retour sont maintenant disponibles au bureau d\'origine.';
            } else {
                // EXPÉDITION NORMALE
                coli::whereIn('id', $colisIds)
                    ->where('bureau_destinataire_id', $bureauId)
                    ->update([
                        'statuCourant' => 'ARRIVE_AU_BUREAU_DEST',
                        'dateArriveDest' => now()->toDateString(),
                    ]);

                $message = 'Feuille de route réceptionnée avec succès. Les colis sont maintenant disponibles.';
            }

            // Marquer la feuille comme terminée
            $feuille->etat = 'TERMINER';
            $feuille->save();

            DB::commit();

            return redirect()
                ->route('agent.feuilles.reception.form')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('agent.feuilles.reception.form')
                ->with('error', 'Erreur lors de la réception : ' . $e->getMessage());
        }
    }

    /**
     * Confirmer la réception d'un colis retourné au bureau d'origine
     * Cette méthode est appelée après réception du sac
     */
    public function confirmerReceptionRetour(Request $request, coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        // Vérifier que le colis appartient au bureau d'origine
        if (!$bureau || $colis->bureau_origine_id !== $bureau->id) {
            return back()->with('error', "Ce colis n'appartient pas à votre bureau d'origine.");
        }

        // Vérifier que le colis est en retour
        if ($colis->statuCourant !== 'ARRIVE_AU_BUREAU_DEST') {
            return back()->with('error', "Ce colis n'est pas en attente de réception.");
        }

        // Vérifier que c'est bien un retour
        if (is_null($colis->dateRetourInitie)) {
            return back()->with('error', "Ce colis n'est pas un retour.");
        }

        try {
            DB::beginTransaction();

            // Marquer le colis comme définitivement retourné à l'origine
            $colis->update([
                'statuCourant' => 'RETOURNE_ORIGINE',
            ]);

            // Vérifier si tous les colis du sac sont réceptionnés
            if ($colis->feuilleRoute) {
                $tousRecus = $colis->feuilleRoute->colis->every(function($c) {
                    return $c->statuCourant === 'RETOURNE_ORIGINE';
                });

                if ($tousRecus) {
                    $colis->feuilleRoute->update([
                        'etat' => 'TERMINER',
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('agent.retours.liste')
                ->with('success', "Le colis retourné {$colis->reference} a été réceptionné avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', "Erreur lors de la réception : " . $e->getMessage());
        }
    }

    /**
     * Réceptionner un colis retourné individuellement (depuis la liste des retours)
     */
    public function recevoirColisRetourne(coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_origine_id !== $bureau->id) {
            abort(403, "Ce colis n'appartient pas à votre bureau.");
        }

        if ($colis->statuCourant !== 'ARRIVE_AU_BUREAU_DEST' || is_null($colis->dateRetourInitie)) {
            return back()->with('error', "Ce colis n'est pas un retour en attente de réception.");
        }

        $colis->update([
            'statuCourant' => 'RETOURNE_ORIGINE',
        ]);

        return redirect()
            ->route('agent.retours.liste')
            ->with('success', "Le colis retourné {$colis->reference} a été réceptionné.");
    }
}