<?php

namespace App\Http\Controllers;

use App\Models\coli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\paiement;
use Carbon\Carbon;

class AgentDashboardController extends Controller
{
   public function index(){
    $user = Auth::user();
    $agentPost = $user->agentPost;
    $bureau = $agentPost?->bureau;

    if(!$bureau){
        return view('agent.dashboard',[
            'hasBureau'=>false,
        ]);
    }

    $bureauId = $bureau->id;
    $agentPostId = $agentPost->id;

    // Statistiques principales pour les 4 cartes
    $stats = [
        // 1. Colis en attente d'expédition
        'colisEnAttente' => coli::where('bureau_origine_id', $bureauId)
                                ->where('statuCourant', 'ENREGISTRE')
                                ->count(),

        // 2. Colis à retirer (arrivés + prêts)
        'colisARetirer' => coli::where('bureau_destinataire_id', $bureauId)
                               ->whereIn('statuCourant', ['ARRIVE_AU_BUREAU_DEST', 'PRET_RETRAIT_BUREAU'])
                               ->count(),

        // 3. Colis livrés ce mois
        'colisLivresMois' => coli::where('bureau_destinataire_id', $bureauId)
                                 ->where('statuCourant', 'LIVRE_BUREAU')
                                 ->whereMonth('updated_at', now()->month)
                                 ->whereYear('updated_at', now()->year)
                                 ->count(),

        // 4. Montant encaissé ce mois
        'montantMois' => paiement::where('agent_post_id', $agentPostId)
                                  ->whereMonth('datePaiement', now()->month)
                                  ->whereYear('datePaiement', now()->year)
                                  ->sum('montant'),

        // Données pour les graphiques du mois
        'graphColisMois' => $this->getColisDuMois($bureauId),
        'graphPaiementsMois' => $this->getPaiementsDuMois($agentPostId),
        'graphColisParSemaine' => $this->getColisParSemaine($bureauId),
        'graphPaiementsParSemaine' => $this->getPaiementsParSemaine($agentPostId),

        // Statistiques supplémentaires du mois
        'totalColisMois' => $this->getTotalColisMois($bureauId),
        'totalPaiementsMois' => $this->getTotalPaiementsMois($agentPostId),
        'moyenneColisParJour' => $this->getMoyenneColisParJour($bureauId),
        'moyennePaiementsParJour' => $this->getMoyennePaiementsParJour($agentPostId),
    ];

    // Derniers colis pour le tableau
    $derniersColis = coli::where(function ($q) use ($bureauId){
        $q->where('bureau_origine_id', $bureauId)
          ->orWhere('bureau_destinataire_id', $bureauId);
    })
    ->orderBy('created_at', 'desc')
    ->limit(10)
    ->get();

    return view('agent.dashboard', array_merge([
        'hasBureau'=> true,
        'bureau' => $bureau,
        'derniersColis' => $derniersColis,
        'moisActuel' => now()->format('F Y'),
        'joursDansMois' => now()->daysInMonth,
        'jourActuel' => now()->day,
    ], $stats));
   }

   /**
    * Récupère les colis pour chaque jour du mois
    */
   private function getColisDuMois($bureauId)
   {
       $data = [];
       $aujourdhui = now();
       $premierJour = $aujourdhui->copy()->startOfMonth();
       $dernierJour = $aujourdhui->copy()->endOfMonth();

       // Pour chaque jour du mois
       for ($date = $premierJour->copy(); $date <= $dernierJour; $date->addDay()) {
           $data[] = [
               'jour' => $date->format('d'),
               'jourSemaine' => $date->format('D'),
               'total' => coli::where('bureau_origine_id', $bureauId)
                              ->whereDate('dateCreation', $date)
                              ->count(),
           ];
       }

       return $data;
   }

   /**
    * Récupère les paiements pour chaque jour du mois
    */
   private function getPaiementsDuMois($agentPostId)
   {
       $data = [];
       $aujourdhui = now();
       $premierJour = $aujourdhui->copy()->startOfMonth();
       $dernierJour = $aujourdhui->copy()->endOfMonth();

       // Pour chaque jour du mois
       for ($date = $premierJour->copy(); $date <= $dernierJour; $date->addDay()) {
           $data[] = [
               'jour' => $date->format('d'),
               'jourSemaine' => $date->format('D'),
               'montant' => paiement::where('agent_post_id', $agentPostId)
                                     ->whereDate('datePaiement', $date)
                                     ->sum('montant'),
           ];
       }

       return $data;
   }

   /**
    * Récupère les colis par semaine du mois
    */
   private function getColisParSemaine($bureauId)
   {
       $data = [];
       $aujourdhui = now();
       $premierJour = $aujourdhui->copy()->startOfMonth();
       $dernierJour = $aujourdhui->copy()->endOfMonth();

       $semaine = 1;
       for ($date = $premierJour->copy(); $date <= $dernierJour; $date->addWeek()) {
           $finSemaine = $date->copy()->endOfWeek();
           if ($finSemaine > $dernierJour) {
               $finSemaine = $dernierJour->copy();
           }

           $data[] = [
               'semaine' => 'S' . $semaine,
               'debut' => $date->format('d/m'),
               'fin' => $finSemaine->format('d/m'),
               'total' => coli::where('bureau_origine_id', $bureauId)
                              ->whereBetween('dateCreation', [$date, $finSemaine])
                              ->count(),
           ];
           $semaine++;
       }

       return $data;
   }

   /**
    * Récupère les paiements par semaine du mois
    */
   private function getPaiementsParSemaine($agentPostId)
   {
       $data = [];
       $aujourdhui = now();
       $premierJour = $aujourdhui->copy()->startOfMonth();
       $dernierJour = $aujourdhui->copy()->endOfMonth();

       $semaine = 1;
       for ($date = $premierJour->copy(); $date <= $dernierJour; $date->addWeek()) {
           $finSemaine = $date->copy()->endOfWeek();
           if ($finSemaine > $dernierJour) {
               $finSemaine = $dernierJour->copy();
           }

           $data[] = [
               'semaine' => 'S' . $semaine,
               'debut' => $date->format('d/m'),
               'fin' => $finSemaine->format('d/m'),
               'montant' => paiement::where('agent_post_id', $agentPostId)
                                     ->whereBetween('datePaiement', [$date, $finSemaine])
                                     ->sum('montant'),
           ];
           $semaine++;
       }

       return $data;
   }

   /**
    * Total des colis du mois
    */
   private function getTotalColisMois($bureauId)
   {
       return coli::where('bureau_origine_id', $bureauId)
                  ->whereMonth('dateCreation', now()->month)
                  ->whereYear('dateCreation', now()->year)
                  ->count();
   }

   /**
    * Total des paiements du mois
    */
   private function getTotalPaiementsMois($agentPostId)
   {
       return paiement::where('agent_post_id', $agentPostId)
                       ->whereMonth('datePaiement', now()->month)
                       ->whereYear('datePaiement', now()->year)
                       ->sum('montant');
   }

   /**
    * Moyenne des colis par jour
    */
   private function getMoyenneColisParJour($bureauId)
   {
       $total = $this->getTotalColisMois($bureauId);
       $jours = now()->day;
       return $jours > 0 ? round($total / $jours, 1) : 0;
   }

   /**
    * Moyenne des paiements par jour
    */
   private function getMoyennePaiementsParJour($agentPostId)
   {
       $total = $this->getTotalPaiementsMois($agentPostId);
       $jours = now()->day;
       return $jours > 0 ? round($total / $jours, 0) : 0;
   }
}
