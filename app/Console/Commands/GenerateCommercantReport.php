<?php
// app/Console/Commands/GenerateCommercantReport.php

namespace App\Console\Commands;

use App\Models\Entreprise;
use App\Models\Coli;
use App\Mail\CommercantReportMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class GenerateCommercantReport extends Command
{
    protected $signature = 'commercant:generate-report {--email= : Email du destinataire}';
    protected $description = 'Génère un rapport d\'activité pour les commerçants';

    public function handle()
    {
        $this->info('📊 Génération du rapport commerçants...');

        $entreprises = Entreprise::whereIn('statut_compte', ['premium_actif', 'premium_essai'])
            ->get();

        $rapport = [];

        foreach ($entreprises as $entreprise) {
            $colis = Coli::where('expediteur_id', $entreprise->gerant_id);

            $rapport[] = [
                'entreprise' => $entreprise->nom_commercial,
                'gerant' => $entreprise->gerant->email,
                'statut' => $entreprise->statut_compte,
                'total_colis' => $colis->count(),
                'colis_mois' => $colis->whereMonth('created_at', now()->month)->count(),
                'colis_semaine' => $colis->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'solde_wallet' => $entreprise->wallet_balance,
                'date_expiration' => $entreprise->premium_expire_at?->format('d/m/Y') ?? 'N/A',
            ];
        }

        // Sauvegarder le rapport
        $filename = 'rapport_commercants_' . now()->format('Y-m-d') . '.json';
        $path = storage_path('app/reports/' . $filename);

        if (!is_dir(storage_path('app/reports'))) {
            mkdir(storage_path('app/reports'), 0777, true);
        }

        file_put_contents($path, json_encode($rapport, JSON_PRETTY_PRINT));

        $this->info('✅ Rapport généré avec succès : ' . $filename);

        // Envoyer par email si spécifié
        if ($this->option('email')) {
            Mail::to($this->option('email'))->send(new CommercantReportMail($rapport));
            $this->info('📧 Rapport envoyé à ' . $this->option('email'));
        }

        return Command::SUCCESS;
    }
}
