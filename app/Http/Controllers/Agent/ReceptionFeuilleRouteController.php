<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\coli;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $feuilles = feuilleRoute::with(['convoyeur.user'])
            ->where('bureau_arrivee_id',$bureauId)
            ->where('etat','EN_COURS')
            ->orderBy('date','asc')
            ->get();

        $feuillePrincipale = $feuilles->first() ?: null;

        return view('agent.feuilles.reception',[
            'hasBureau' => true,
            'feuilles' => $feuilles,
            'feuillePrincipale' => $feuillePrincipale,
            'bureau'=>$bureau,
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
            'feuille_route_id'=>['required','exists:feuille_routes,id'],
        ]);

        $feuille = feuilleRoute::where('id',$data['feuille_route_id'])
            ->where('bureau_arrivee_id',$bureauId)
            ->where('etat','EN_COURS')
            ->firstOrFail();

        $colisIds = $feuille->colis()->pluck('colis.id');

        // Vérifier si c'est un retour ou une expédition normale
        $isRetour = false;
        $colisTest = coli::whereIn('id', $colisIds)->first();
        if($colisTest && $colisTest->statuCourant === 'EN_RETOUR_ORIGINE') {
            $isRetour = true;
        }

        if($isRetour) {
            // Retour vers bureau d'origine
            coli::whereIn('id', $colisIds)
                ->update([
                    'statuCourant' => 'ARRIVE_AU_BUREAU_DEST',
                    'dateArriveDest' => now()->toDateString(),
                ]);
        } else {
            // Expédition normale
            coli::whereIn('id', $colisIds)
                ->where('bureau_destinataire_id', $bureauId)
                ->update([
                    'statuCourant' => 'ARRIVE_AU_BUREAU_DEST',
                    'dateArriveDest' => now()->toDateString(),
                ]);
        }

        $feuille->etat = 'TERMINER';
        $feuille->save();

        return redirect()
            ->route('agent.feuilles.reception.form')
            ->with('success','Feuille de route enregistrée, colis mis à jour.');
    }

    /**
     * Confirmer la réception d'un colis retourné au bureau d'origine
     * Cette méthode est appelée après réception du sac
     */
    public function confirmerReceptionRetour(coli $colis)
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

        // Marquer le colis comme définitivement retourné à l'origine
        $colis->update([
            'statuCourant' => 'RETOURNE_ORIGINE',
            'dateRetourInitie' => $colis->dateRetourInitie, // conserver la date d'initiation
        ]);

        return redirect()
            ->route('agent.colis.index')
            ->with('success', "Le colis retourné {$colis->reference} a été réceptionné avec succès.");
    }
}