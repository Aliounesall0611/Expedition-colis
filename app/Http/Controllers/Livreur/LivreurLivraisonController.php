<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\livraison_domicile;
use App\Models\coli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Models\paiement;

class LivreurLivraisonController extends Controller
{
    //Voir les statistiques
  public function statistiques(Request $request)
{
    $user    = Auth::user();
    $livreur = $user->livreur;

    if (! $livreur) {
        abort(403, "Aucun profil livreur associé à votre compte.");
    }

    $periode = $request->input('periode', 'mois'); // 'jour', 'semaine', 'mois'

    $now = Carbon::today(); // on travaille en dates

    [$start, $end] = match ($periode) {
        'jour'    => [$now->copy(), $now->copy()],
        'semaine' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
        'mois'    => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
        default   => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
    };

    $query = livraison_domicile::with('colis')
        ->where('livreur_id', $livreur->id)
        ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

    $total   = (clone $query)->count();
    $livrees = (clone $query)->where('etat', 'LIVRE')->count();
    $echecs  = (clone $query)->where('etat', 'ECHEC')->count();

    $tauxSucces = $total > 0 ? round($livrees / $total * 100, 1) : 0;

    $totalEncaisse = (clone $query)
        ->whereNotNull('date_paiement')
        ->sum('montant_encaisse');

    $codLivreesPayees = (clone $query)
        ->whereHas('colis', function ($q) {
            $q->where('modePaiement', 'RECEPTION')
              ->where('statuPaiement', 'PAYE');
        })
        ->count();

    return view('livreur.statistiques.index', [
        'periode'          => $periode,
        'start'            => $start->toDateString(),
        'end'              => $end->toDateString(),
        'total'            => $total,
        'livrees'          => $livrees,
        'echecs'           => $echecs,
        'tauxSucces'       => $tauxSucces,
        'totalEncaisse'    => $totalEncaisse,
        'codLivreesPayees' => $codLivreesPayees,
    ]);
}

    // Tournée du jour
    public function duJour()
    {
        $user = Auth::user();
        $livreur = $user->livreur;

        if (! $livreur) {
            abort(403, "Aucun profil livreur associé à votre compte.");
        }

        $aujourdhui = now()->toDateString();

        $livraisons = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereDate('date', $aujourdhui)
            ->whereIn('etat', ['ASSIGNEE', 'EN_COURS'])
            ->orderBy('date')
            ->get(); // [web:1882]

        return view('livreur.livraisons.du-jour', [
            'livraisons' => $livraisons,
            'date'       => $aujourdhui,
        ]);
    }

    // Livraisons en cours (tous jours confondus)
    public function enCours()
    {
        $user = Auth::user();
        $livreur = $user->livreur;

        if (! $livreur) {
            abort(403, "Aucun profil livreur associé à votre compte.");
        }

        $livraisons = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereIn('etat', ['ASSIGNEE', 'EN_COURS'])
            ->orderBy('date')
            ->get(); // [web:1882]

        return view('livreur.livraisons.en-cours', [
            'livraisons' => $livraisons,
        ]);
    }

    // Historique
    public function historique()
    {
        $user = Auth::user();
        $livreur = $user->livreur;

        if (! $livreur) {
            abort(403, "Aucun profil livreur associé à votre compte.");
        }

        $livraisons = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereIn('etat', ['LIVRE', 'ECHEC'])
            ->orderByDesc('date')
            ->paginate(20); // [web:1887]

        return view('livreur.livraisons.historique', [
            'livraisons' => $livraisons,
        ]);
    }

    // Détail d'une livraison
    public function show(livraison_domicile $livraison)
    {
        $user = Auth::user();
        $livreur = $user->livreur;

        if (! $livreur || $livraison->livreur_id !== $livreur->id) {
            abort(403, "Cette livraison ne vous appartient pas.");
        }

        $livraison->load('colis');

        return view('livreur.livraisons.show', [
            'livraison' => $livraison,
        ]);
    }

    // Marquer comme livrée
    public function marquerLivree(Request $request, livraison_domicile $livraison)
    {
        //Empechement de l'encaissement si la livraison est deja en echec
        if ($livraison->etat === 'ECHEC') {
        return back()->with('error', "Cette livraison est déjà marquée en échec. Impossible d'encaisser.");
        }

        $user = Auth::user();
        $livreur = $user->livreur;

        if (! $livreur || $livraison->livreur_id !== $livreur->id) {
            abort(403, "Cette livraison ne vous appartient pas.");
        }

        if (! in_array($livraison->etat, ['ASSIGNEE', 'EN_COURS'])) {
            return back()->with('error', "Cette livraison n'est pas en cours.");
        }

        $colis = $livraison->colis;

        //Paiement à la réception si NON_PAYE...
        if ($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE') {
        $data = $request->validate([
            'montant_encaisse' => ['required', 'integer', 'min:0'],
        ]);

        if ($data['montant_encaisse'] < $colis->montant) {
            return back()->with('error', "Le montant encaissé est inférieur au montant dû ({$colis->montant} F CFA).");
        }

        //Creer l'enregistrement de paiement, cote livreur
        paiement::create([
            'coli_id'       => $colis->id,
            'agent_post_id' => null,
            'livreur_id'    => $livreur->id,
            'montant'       => $data['montant_encaisse'],
            'moyenPaiement' => 'LIQUIDE',           // à adapter plus tard si besoin
            'typePaiement'  => 'A_LA_LIVRAISON',    // pour distinguer des paiements A_LENVOI
            'datePaiement'  => Carbon::today()->toDateString(),
        ]);

        // Tracer l'encaissement sur la livraison
        $livraison->update([
            'montant_encaisse' => $data['montant_encaisse'],
            'date_paiement'    => now(),
        ]);

        // Marquer le colis comme PAYE
        $colis->update([
            'statuPaiement' => 'PAYE',
        ]);

        }

        // Mise à jour des statuts
        $livraison->update([
            'etat'       => 'LIVRE',
            'motifEchec' => '',
        ]);

        $colis->update([
            'statuCourant' => 'LIVRE_DOMICILE',
        ]);

        return back()->with('success', "Livraison marquée comme livrée.");
    }

    // Marquer comme échec
    public function marquerEchec(Request $request, livraison_domicile $livraison)
    {
        $user = Auth::user();
        $livreur = $user->livreur;

        if (! $livreur || $livraison->livreur_id !== $livreur->id) {
            abort(403, "Cette livraison ne vous appartient pas.");
        }

        if (! in_array($livraison->etat, ['ASSIGNEE', 'EN_COURS'])) {
            return back()->with('error', "Cette livraison n'est pas en cours.");
        }

        $data = $request->validate([
            'motifEchec' => ['required', 'string', 'max:255'],
        ]);

        //Mettre a jour le colis

        $colis = $livraison->colis;

        //Si paiemment a la reception et pas encore paye => on s'assure qu'il n'y a pas e paiement
        if($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE'){
            // si jamais un montant_encaisse avait été mis par erreur, on le remet à zéro
        $livraison->montant_encaisse = 0;
        $livraison->date_paiement    = null;
        $livraison->save();
        }

        //Marquer l'echec sur la livraison
        $livraison->update([
            'etat'       => 'ECHEC',
            'motifEchec' => $data['motifEchec'],
        ]);

        //Mettre le colis en echec de livraison a domicile
        $colis->update([
            'statuCourant' => 'ECHEC_LIVRAISON_DOM',
        ]);

        return back()->with('success', "Livraison marquée en échec. Aucun paiement n'a été enregistré.");
    }

    //Rechercher un colis pour un livreur
    public function formRecherche()
    {
        return view('livreur.colis.recherche');
    }

    public function rechercher(Request $request)
    {
        $user    = Auth::user();
        $livreur = $user->livreur;

        if (! $livreur) {
            abort(403, "Aucun profil livreur associé à votre compte.");
        }

        $data = $request->validate([
            'reference' => ['required', 'string'],
        ]);

        // option 1 : chercher le colis lié à une de SES livraisons
        $livraison = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereHas('colis', function ($q) use ($data) {
                $q->where('reference', $data['reference']);
            })
            ->first();

        if (! $livraison) {
            return back()
                ->withInput()
                ->with('error', "Aucune livraison trouvée pour cette référence.");
        }

        return view('livreur.colis.resultat', [
            'livraison' => $livraison,
            'colis'     => $livraison->colis,
        ]);
    }
}
