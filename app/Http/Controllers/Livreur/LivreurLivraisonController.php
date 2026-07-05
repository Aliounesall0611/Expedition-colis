<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\livraison_domicile;
use App\Models\coli;
use App\Models\paiement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class LivreurLivraisonController extends Controller
{
    /**
     * Gère les périodes et retourne les dates de début et fin
     */
    private function getPeriodeDates(string $periode): array
    {
        $now = Carbon::today();
        $periodeLabel = '';

        [$start, $end, $periodeLabel] = match ($periode) {
            'aujourdhui' => [$now->copy(), $now->copy(), 'Aujourd\'hui'],
            'semaine'    => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek(), 'Cette semaine'],
            'mois'       => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'Ce mois'],
            'annee'      => [$now->copy()->startOfYear(), $now->copy()->endOfYear(), 'Cette année'],
            default      => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), 'Ce mois'],
        };

        return [$start, $end, $periodeLabel];
    }

    /**
     * Récupère les statistiques de base pour un livreur sur une période donnée
     */
    private function getStatistiques($livreurId, $start, $end): array
    {
        $query = livraison_domicile::with('colis')
            ->where('livreur_id', $livreurId)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

        $total = (clone $query)->count();
        $livrees = (clone $query)->where('etat', 'LIVRE')->count();
        $echecs = (clone $query)->where('etat', 'ECHEC')->count();

        $tauxSucces = $total > 0 ? round($livrees / $total * 100, 1) : 0;
        $tauxEchec = $total > 0 ? round($echecs / $total * 100, 1) : 0;

        // Montant encaissé
        $totalEncaisse = (clone $query)
            ->where('etat', 'LIVRE')
            ->sum('montant_encaisse');

        // Livraisons COD payées
        $codLivreesPayees = (clone $query)
            ->where('etat', 'LIVRE')
            ->whereHas('colis', function ($q) {
                $q->where('modePaiement', 'RECEPTION')
                    ->where('statuPaiement', 'PAYE');
            })
            ->count();

        // Performance par zone
        $performanceParZone = (clone $query)
            ->selectRaw('zone_couvert, COUNT(*) as total, SUM(CASE WHEN etat = "LIVRE" THEN 1 ELSE 0 END) as reussies')
            ->join('livreurs', 'livraison_domiciles.livreur_id', '=', 'livreurs.id')
            ->groupBy('zone_couvert')
            ->get()
            ->map(function ($item) {
                return [
                    'zone' => $item->zone_couvert ?? 'Zone inconnue',
                    'total' => $item->total,
                    'reussies' => $item->reussies,
                    'taux' => $item->total > 0 ? round($item->reussies / $item->total * 100, 1) : 0,
                ];
            });

        // Évolution par jour
        $evolutionParJour = (clone $query)
            ->selectRaw('date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('d/m/Y'),
                    'total' => $item->total,
                ];
            });

        return [
            'total' => $total,
            'livrees' => $livrees,
            'echecs' => $echecs,
            'tauxSucces' => $tauxSucces,
            'tauxEchec' => $tauxEchec,
            'totalEncaisse' => $totalEncaisse,
            'codLivreesPayees' => $codLivreesPayees,
            'performanceParZone' => $performanceParZone,
            'evolutionParJour' => $evolutionParJour,
        ];
    }

    /**
     * Vérifie que l'utilisateur a un profil livreur
     */
    private function getLivreurOrFail()
    {
        $user = Auth::user();
        $livreur = $user->livreur;

        if (!$livreur) {
            abort(403, "Aucun profil livreur associé à votre compte.");
        }

        return $livreur;
    }

    /**
     * Vérifie que la livraison appartient bien au livreur
     */
    private function checkLivreurOwnership($livraison, $livreurId)
    {
        if ($livraison->livreur_id !== $livreurId) {
            abort(403, "Cette livraison ne vous appartient pas.");
        }
    }

    /**
     * Tableau de bord - Affiche les statistiques + livraisons du jour
     */
    public function dashboard(Request $request)
    {
        $livreur = $this->getLivreurOrFail();
        $periode = $request->input('periode', 'mois');

        [$start, $end, $periodeLabel] = $this->getPeriodeDates($periode);
        $statistiques = $this->getStatistiques($livreur->id, $start, $end);

        // Récupérer les livraisons du jour
        $aujourdhui = now()->toDateString();
        $livraisonsDuJour = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereDate('date', $aujourdhui)
            ->whereIn('etat', ['ASSIGNEE', 'EN_COURS'])
            ->orderBy('date')
            ->take(5)
            ->get();

        return view('livreur.dashboard', array_merge(
            [
                'periode' => $periodeLabel,
                'livraisonsDuJour' => $livraisonsDuJour,
            ],
            $statistiques
        ));
    }

    /**
     * Voir les statistiques (version améliorée avec graphiques)
     */
    public function statistiques(Request $request)
    {
        $livreur = $this->getLivreurOrFail();
        $periode = $request->input('periode', 'mois');

        [$start, $end, $periodeLabel] = $this->getPeriodeDates($periode);
        $statistiques = $this->getStatistiques($livreur->id, $start, $end);

        return view('livreur.statistiques.index', array_merge(
            ['periode' => $periodeLabel],
            $statistiques
        ));
    }

    /**
     * Tournée du jour
     */
    public function duJour()
    {
        $livreur = $this->getLivreurOrFail();
        $aujourdhui = now()->toDateString();

        $livraisons = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereDate('date', $aujourdhui)
            ->whereIn('etat', ['ASSIGNEE', 'EN_COURS'])
            ->orderBy('date')
            ->get();

        return view('livreur.livraisons.du-jour', [
            'livraisons' => $livraisons,
            'date' => $aujourdhui,
        ]);
    }

    /**
     * Livraisons en cours (tous jours confondus)
     */
    public function enCours()
    {
        $livreur = $this->getLivreurOrFail();

        $livraisons = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereIn('etat', ['ASSIGNEE', 'EN_COURS'])
            ->orderBy('date')
            ->get();

        return view('livreur.livraisons.en-cours', [
            'livraisons' => $livraisons,
        ]);
    }

    /**
     * Historique
     */
    public function historique()
    {
        $livreur = $this->getLivreurOrFail();

        $livraisons = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereIn('etat', ['LIVRE', 'ECHEC'])
            ->orderByDesc('date')
            ->paginate(20);

        return view('livreur.livraisons.historique', [
            'livraisons' => $livraisons,
        ]);
    }

    /**
     * Détail d'une livraison
     */
    public function show(livraison_domicile $livraison)
    {
        $livreur = $this->getLivreurOrFail();
        $this->checkLivreurOwnership($livraison, $livreur->id);

        $livraison->load('colis');

        return view('livreur.livraisons.show', [
            'livraison' => $livraison,
        ]);
    }

    /**
     * Marquer comme livrée
     */
        public function marquerLivree(Request $request, livraison_domicile $livraison)
{
    $livreur = $this->getLivreurOrFail();
    $this->checkLivreurOwnership($livraison, $livreur->id);

    if ($livraison->etat === 'ECHEC') {
        return back()->with('error', "Cette livraison est déjà marquée en échec. Impossible d'encaisser.");
    }

    if (!in_array($livraison->etat, ['ASSIGNEE', 'EN_COURS'])) {
        return back()->with('error', "Cette livraison n'est pas en cours.");
    }

    $colis = $livraison->colis;
    $montantEncaisse = 0; // Initialisation

    // Paiement à la réception si NON_PAYE
    if ($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE') {
        $data = $request->validate([
            'montant_encaisse' => ['required', 'integer', 'min:0'],
        ]);

        if ($data['montant_encaisse'] < $colis->montant) {
            return back()->with('error', "Le montant encaissé est inférieur au montant dû ({$colis->montant} F CFA).");
        }

        $montantEncaisse = $data['montant_encaisse'];

        // Créer l'enregistrement de paiement
        paiement::create([
            'coli_id' => $colis->id,
            'agent_post_id' => null,
            'livreur_id' => $livreur->id,
            'montant' => $montantEncaisse,
            'moyenPaiement' => 'LIQUIDE',
            'typePaiement' => 'A_LA_LIVRAISON',
            'datePaiement' => Carbon::today()->toDateString(),
        ]);

        $colis->update([
            'statuPaiement' => 'PAYE',
        ]);
    } else {
        // Si c'est déjà payé (PREPAYE) ou si c'est un autre mode de paiement
        // On utilise le montant du colis comme montant encaissé
        $montantEncaisse = $colis->montant ?? 0;
    }

    // Mise à jour de la livraison avec le montant encaissé
    $livraison->update([
        'etat' => 'LIVRE',
        'motifEchec' => '',
        'montant_encaisse' => $montantEncaisse, // Important : on met à jour ce champ
        'date_paiement' => now(),
    ]);

    $colis->update([
        'statuCourant' => 'LIVRE_DOMICILE',
    ]);

    return back()->with('success', "Livraison marquée comme livrée.");
}

    /**
     * Marquer comme échec
     */
    public function marquerEchec(Request $request, livraison_domicile $livraison)
    {
        $livreur = $this->getLivreurOrFail();
        $this->checkLivreurOwnership($livraison, $livreur->id);

        if (!in_array($livraison->etat, ['ASSIGNEE', 'EN_COURS'])) {
            return back()->with('error', "Cette livraison n'est pas en cours.");
        }

        $data = $request->validate([
            'motifEchec' => ['required', 'string', 'max:255'],
        ]);

        $colis = $livraison->colis;

        if ($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE') {
            $livraison->update([
                'montant_encaisse' => 0,
                'date_paiement' => null,
            ]);
        }

        $livraison->update([
            'etat' => 'ECHEC',
            'motifEchec' => $data['motifEchec'],
        ]);

        $colis->update([
            'statuCourant' => 'ECHEC_LIVRAISON_DOM',
        ]);

        return back()->with('success', "Livraison marquée en échec. Aucun paiement n'a été enregistré.");
    }

    /**
     * Rechercher un colis pour un livreur
     */
    public function formRecherche()
    {
        return view('livreur.colis.recherche');
    }

    public function rechercher(Request $request)
    {
        $livreur = $this->getLivreurOrFail();

        $data = $request->validate([
            'reference' => ['required', 'string'],
        ]);

        $livraison = livraison_domicile::with('colis')
            ->where('livreur_id', $livreur->id)
            ->whereHas('colis', function ($q) use ($data) {
                $q->where('reference', $data['reference']);
            })
            ->first();

        if (!$livraison) {
            return back()
                ->withInput()
                ->with('error', "Aucune livraison trouvée pour cette référence.");
        }

        return view('livreur.colis.resultat', [
            'livraison' => $livraison,
            'colis' => $livraison->colis,
        ]);
    }
}
