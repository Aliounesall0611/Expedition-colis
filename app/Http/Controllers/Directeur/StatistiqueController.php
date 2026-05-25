<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\coli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatistiqueController extends Controller
{
    public function index(Request $request){
        // 1) Période choisie pour "colis par date"
        $periode = $request->input('periode', 'last_10_days');

        switch ($periode) {
            case 'last_10_days':
                $start = Carbon::today()->subDays(9);   // aujourd'hui + 9 jours en arrière
                $end   = Carbon::today();
                break;

            case 'this_month':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                break;

            case 'last_month':
                $start = Carbon::now()->subMonthNoOverflow()->startOfMonth();
                $end   = Carbon::now()->subMonthNoOverflow()->endOfMonth();
                break;

            case 'this_year':
                $start = Carbon::now()->startOfYear();
                $end   = Carbon::now()->endOfYear();
                break;

            case 'last_year':
                $start = Carbon::now()->subYear()->startOfYear();
                $end   = Carbon::now()->subYear()->endOfYear();
                break;

            default:
                $start = Carbon::today()->subDays(9);
                $end   = Carbon::today();
                break;
        }

        //Total de colis
        $totalColis = coli::count();

        //Repartition par statut coutant
        $parStatut = coli::select('statuCourant',DB::raw('count(*) as total'))
                    ->groupBy('statuCourant')
                    ->get();

        //Repartition par mode de retrait
        $parModeRetrait = coli::select('modeRetrait',DB::raw('count(*) as total'))
                           ->groupBy('modeRetrait')
                           ->get();

        //Repartition par mode de paiement
        $parModePaiement = coli::select('modePaiement',DB::raw('count(*) as total'))
                           ->groupBy('modePaiement')
                           ->get();

        //Repartition par statut de paiement
        $parStatutPaiement = coli::select('statuPaiement',DB::raw('count(*) as total'))
                           ->groupBy('statuPaiement')
                           ->get();

        //Colis par date de creation(par jour,recent d'abord)
        $colisParDate = coli::select('dateCreation',DB::raw('count(*) as total'))
                        ->whereBetween('dateCreation',[$start,$end])
                        ->groupBy('dateCreation')
                        ->orderBy('dateCreation','desc')
                        ->limit(10)
                        ->get();

        //Colis créés aujourd'hui et ce mois-ci
        $colisAujourdHui =  coli::whereDate('dateCreation',today())->count();
        $colisMois = coli::whereMonth('dateCreation',now()->month())
                            ->whereYear('dateCreation',now()->year)
                            ->count();

        //Colis retournés (en retour ou deja retournes)
        $colisRetournes = coli::whereIn('statuCourant',[
            'EN_RETOUR_ORIGINE',
            'RETOURNE_ORIGINE',
        ])->count();

        //Calcul du taux de retour en %
        $tauxRetour = $totalColis > 0 ? round(($colisRetournes / $totalColis) * 100, 2) : 0 ;

        return view('directeur.statistiques.index',compact(
            'totalColis',
            'parStatut',
            'parModeRetrait',
            'parModePaiement',
            'parStatutPaiement',
            'colisParDate',
            'colisAujourdHui',
            'colisMois',
            'colisRetournes',
            'tauxRetour',
            'periode',
        ));
    }
}