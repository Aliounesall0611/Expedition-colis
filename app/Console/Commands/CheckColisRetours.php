<?php

namespace App\Console\Commands;

use App\Models\agent_post;
use App\Models\coli;
use App\Models\NotificationAgent;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckColisRetours extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'colis:check-retours';

    /**
     * The console command description.
     *
     * @var string
     */
   protected $description = 'Vérifie les colis dont la date limite est dépassée ou proche';

    /**
     * Execute the console command.
     */
    public function handle()
    {
         $this->info('🔍 Vérification des colis à retourner...');

        // 1. Colis avec date limite dépassée (URGENT)
        $colisUrgents = coli::where('statuCourant', 'PRET_RETRAIT_BUREAU')
            ->where('datelimite', '<', Carbon::today())
            ->get();

        // 2. Colis avec date limite dans les 2 jours (Attention)
        $colisProches = coli::where('statuCourant', 'PRET_RETRAIT_BUREAU')
            ->whereBetween('datelimite', [Carbon::today(), Carbon::today()->addDays(2)])
            ->get();

        // 3. Colis avec date limite demain (Alerte)
        $colisDemain = coli::where('statuCourant', 'PRET_RETRAIT_BUREAU')
            ->whereDate('datelimite', Carbon::tomorrow())
            ->get();

        // Traitement des colis urgents (délai dépassé)
        foreach ($colisUrgents as $colis) {
            $this->notifierAgentsBureau($colis, 'RETOUR_URGENT', [
                'title' => '⚠️ Retour urgent requis !',
                'message' => "Le colis {$colis->reference} a dépassé sa date limite de retrait depuis " .
                             Carbon::parse($colis->datelimite)->diffInDays(now()) . " jours. Veuillez initier son retour immédiatement.",
                'lien' => route('agent.retours.initier.form', $colis),
            ]);

            $this->line("⚠️ URGENT - Colis à retourner : {$colis->reference}");
        }

        // Traitement des colis pour demain
        foreach ($colisDemain as $colis) {
            $this->notifierAgentsBureau($colis, 'DELAI_DEMAIN', [
                'title' => '⏰ Dernier délai demain !',
                'message' => "Le colis {$colis->reference} expire demain. Pensez à contacter le destinataire.",
                'lien' => route('agent.colis.show', $colis),
            ]);

            $this->line("⏰ ALERTE - Colis expire demain : {$colis->reference}");
        }

        // Traitement des colis avec délai proche (2 jours)
        foreach ($colisProches as $colis) {
            // Éviter les doublons avec ceux de demain
            if (!Carbon::parse($colis->datelimite)->isTomorrow()) {
                $this->notifierAgentsBureau($colis, 'DELAI_PROCHES', [
                    'title' => '📅 Délai de retrait proche',
                    'message' => "Le colis {$colis->reference} expire dans " .
                                 Carbon::today()->diffInDays($colis->datelimite) . " jours.",
                    'lien' => route('agent.colis.show', $colis),
                ]);

                $this->line("📅 INFO - Colis expire bientôt : {$colis->reference}");
            }
        }

        // Statistiques
        $this->newLine();
        $this->info("✅ Résumé :");
        $this->line("   - Urgents (délai dépassé) : {$colisUrgents->count()} colis");
        $this->line("   - Expire demain : {$colisDemain->count()} colis");
        $this->line("   - Délai proche (2j) : {$colisProches->count()} colis");

        return Command::SUCCESS;
    }

    /**
     * Notifier tous les agents d'un bureau
     */
    private function notifierAgentsBureau($colis, $type, $data)
    {
        $agents = agent_post::where('bureau_id', $colis->bureau_destinataire_id)
            ->get();

        foreach ($agents as $agent) {
            NotificationAgent::create([
                'agent_post_id' => $agent->id,
                'type' => $type,
                'title' => $data['title'],
                'message' => $data['message'],
                'lien' => $data['lien'],
                'coli_id' => $colis->id,
                'is_read' => false,
            ]);
        }
    }
}