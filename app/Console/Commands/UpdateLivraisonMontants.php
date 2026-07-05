<?php

namespace App\Console\Commands;

use App\Models\livraison_domicile;
use App\Models\paiement;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class UpdateLivraisonMontants extends Command
{
    protected $signature = 'livraison:update-montants';
    protected $description = 'Met à jour les montants encaissés pour les livraisons déjà livrées';

    public function handle()
    {
        $this->info('🔍 Mise à jour des montants encaissés...');

        // Récupérer toutes les livraisons livrées
        $livraisons = livraison_domicile::with('colis')
            ->where('etat', 'LIVRE')
            ->where(function($query) {
                $query->whereNull('montant_encaisse')
                      ->orWhere('montant_encaisse', 0);
            })
            ->get();

        if ($livraisons->isEmpty()) {
            $this->warn('⚠️ Aucune livraison livrée à mettre à jour.');
            return 0;
        }

        $this->info("📦 Nombre de livraisons à traiter : " . $livraisons->count());

        $updated = 0;
        $totalMontant = 0;
        $bar = $this->output->createProgressBar($livraisons->count());
        $bar->start();

        foreach ($livraisons as $livraison) {
            try {
                $montant = 0;
                $datePaiement = null;

                // 1. Vérifier si un paiement existe dans la table paiements
                $paiement = paiement::where('coli_id', $livraison->coli_id)->first();

                if ($paiement) {
                    // Si un paiement existe, on l'utilise
                    $montant = $paiement->montant ?? 0;
                    $datePaiement = $paiement->datePaiement ?? $paiement->created_at ?? now();
                    $this->line("\n✅ Paiement trouvé pour livraison #{$livraison->id}: {$montant} FCFA");
                } else {
                    // 2. Sinon, on regarde le colis
                    $colis = $livraison->colis;

                    if ($colis) {
                        // Vérifier si le colis a été payé
                        if ($colis->modePaiement === 'PREPAYE') {
                            // Colis prépayé : on prend le montant du colis
                            $montant = $colis->montant ?? 0;
                            $datePaiement = $livraison->updated_at ?? $livraison->created_at ?? now();
                            $this->line("\n✅ Colis prépayé #{$colis->id}: {$montant} FCFA");
                        } elseif ($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'PAYE') {
                            // Paiement à la réception et déjà payé
                            $montant = $colis->montant ?? 0;
                            $datePaiement = $livraison->updated_at ?? $livraison->created_at ?? now();
                            $this->line("\n✅ Colis payé à la réception #{$colis->id}: {$montant} FCFA");
                        } else {
                            // Paiement à la réception non payé
                            $montant = 0;
                            $datePaiement = null;
                            $this->line("\n⚠️ Colis #{$colis->id} non payé (à la réception)");
                        }
                    } else {
                        $this->warn("\n⚠️ Aucun colis trouvé pour livraison #{$livraison->id}");
                        continue;
                    }
                }

                // Mettre à jour la livraison
                $livraison->update([
                    'montant_encaisse' => $montant,
                    'date_paiement' => $datePaiement,
                ]);

                $updated++;
                $totalMontant += $montant;

            } catch (\Exception $e) {
                $this->error("\n❌ Erreur pour livraison #{$livraison->id}: " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();

        // Résumé
        $this->info("\n\n📊 RÉSUMÉ");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("✅ Mises à jour : {$updated}");
        $this->info("💰 Total montant encaissé : {$totalMontant} FCFA");

        return 0;
    }
}