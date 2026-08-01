<?php
// app/Services/PaymentService.php

namespace App\Services;

use App\Models\TransactionWallet;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentService
{
  /**
     * Vérifier si on est en mode simulation
     */
    private function isSimulationMode()
    {
       // return config('payment.simulate', true);
       return true;
    }

    /**
     * Initier un paiement Orange Money
     */
    public function initierOrangeMoney($montant, $numero, $reference)
    {
        // ✅ MODE SIMULATION - TOUJOURS ACTIF
        if ($this->isSimulationMode()) {
            return $this->simulerPaiement($montant, $numero, $reference, 'Orange Money');
        }

        // Code réel (NE SERA JAMAIS EXÉCUTÉ TANT QUE SIMULATION=true)
        return $this->initierOrangeMoneyReel($montant, $numero, $reference);
    }

    /**
     * Initier un paiement Wave
     */
    public function initierWave($montant, $numero, $reference)
    {
        // ✅ MODE SIMULATION - TOUJOURS ACTIF
        if ($this->isSimulationMode()) {
            return $this->simulerPaiement($montant, $numero, $reference, 'Wave');
        }

        // Code réel (NE SERA JAMAIS EXÉCUTÉ TANT QUE SIMULATION=true)
        return $this->initierWaveReel($montant, $numero, $reference);
    }

    /**
     * Simuler un paiement (commun pour Orange Money et Wave)
     */
    private function simulerPaiement($montant, $numero, $reference, $provider)
    {
        Log::info('🧪 [SIMULATION] Paiement ' . $provider, [
            'montant' => $montant,
            'numero' => $numero,
            'reference' => $reference,
        ]);

        // Récupérer l'utilisateur connecté ou utiliser l'entreprise par défaut
        $entreprise = null;
        if (auth()->check()) {
            $entreprise = auth()->user()->entreprise;
        }

        if (!$entreprise) {
            $entreprise = \App\Models\Entreprise::first();
        }

        if (!$entreprise) {
            Log::error('❌ [SIMULATION] Aucune entreprise trouvée');
            return null;
        }

        DB::beginTransaction();

        try {
            // Créer la transaction
            $transaction = TransactionWallet::create([
                'entreprise_id' => $entreprise->id,
                'montant' => $montant,
                'solde_avant' => $entreprise->wallet_balance,
                'solde_apres' => $entreprise->wallet_balance + $montant,
                'type' => 'credit',
                'statut' => 'complete',
                'libelle' => 'Recharge wallet (SIMULATION)',
                'description' => 'Recharge via ' . $provider . ' (simulation)',
                'reference_externe' => $reference,
            ]);

            // Créditer le wallet
            $entreprise->wallet_balance += $montant;
            $entreprise->save();

            DB::commit();

            Log::info('✅ [SIMULATION] Wallet crédité', [
                'entreprise' => $entreprise->nom_commercial,
                'nouveau_solde' => $entreprise->wallet_balance,
                'reference' => $reference,
            ]);

            return [
                'status' => 'SUCCESS',
                'reference' => $reference,
                'simulated' => true,
                'message' => 'Paiement simulé avec succès',
                'transaction_id' => $transaction->id,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ [SIMULATION] Erreur', [
                'message' => $e->getMessage(),
                'reference' => $reference,
            ]);
            return null;
        }
    }

    /**
     * Initier un paiement Orange Money (réel)
     */
    private function initierOrangeMoneyReel($montant, $numero, $reference)
    {
        // Configuration
        $apiKey = config('services.orange_money.api_key');
        $apiSecret = config('services.orange_money.api_secret');
        $baseUrl = config('services.orange_money.base_url', 'https://api.orange.com');
        $merchantId = config('services.orange_money.merchant_id');
        $sandbox = config('services.orange_money.sandbox', true);

        if ($sandbox) {
            $baseUrl = 'https://api.sandbox.orange.com';
            Log::info('Orange Money: Mode SANDBOX activé');
        }

        try {
            $token = $this->getOrangeMoneyToken($apiKey, $apiSecret, $sandbox);

            if (!$token) {
                Log::error('Orange Money: Impossible d\'obtenir le token');
                return null;
            }

            $response = Http::withOptions([
                'verify' => false,
                'timeout' => 30,
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($baseUrl . '/payments', [
                'amount' => $montant,
                'phone_number' => $this->formatNumero($numero),
                'reference' => $reference,
                'description' => 'Recharge wallet YONEMAKO',
                'merchant_id' => $merchantId,
                'callback_url' => route('webhook.orange-money'),
                'sandbox' => $sandbox,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Orange Money payment initiated', [
                    'reference' => $reference,
                    'status' => $data['status'] ?? 'unknown',
                    'sandbox' => $sandbox,
                ]);
                return $data;
            }

            Log::error('Orange Money API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'reference' => $reference,
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Orange Money Exception', [
                'message' => $e->getMessage(),
                'reference' => $reference,
            ]);
            return null;
        }
    }

    /**
     * Initier un paiement Wave (réel)
     */
    private function initierWaveReel($montant, $numero, $reference)
    {
        $apiKey = config('services.wave.api_key');
        $baseUrl = config('services.wave.base_url', 'https://api.wave.com');
        $sandbox = config('services.wave.sandbox', true);

        if ($sandbox) {
            $baseUrl = 'https://api.sandbox.wave.com';
            Log::info('Wave: Mode SANDBOX activé');
        }

        try {
            $response = Http::withOptions([
                'verify' => false,
                'timeout' => 30,
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($baseUrl . '/payments', [
                'amount' => $montant * 100,
                'currency' => 'XOF',
                'phone_number' => $this->formatNumero($numero),
                'reference' => $reference,
                'callback_url' => route('webhook.wave'),
                'sandbox' => $sandbox,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Wave payment initiated', [
                    'reference' => $reference,
                    'status' => $data['status'] ?? 'unknown',
                    'sandbox' => $sandbox,
                ]);
                return $data;
            }

            Log::error('Wave API Error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'reference' => $reference,
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Wave Exception', [
                'message' => $e->getMessage(),
                'reference' => $reference,
            ]);
            return null;
        }
    }

    /**
     * Obtenir le token Orange Money
     */
    private function getOrangeMoneyToken($apiKey, $apiSecret, $sandbox = true)
    {
        try {
            $tokenUrl = config('services.orange_money.token_url', 'https://api.orange.com/token');

            if ($sandbox) {
                $tokenUrl = 'https://api.sandbox.orange.com/token';
            }

            $response = Http::withOptions([
                'verify' => false,
                'timeout' => 30,
            ])->post($tokenUrl, [
                'grant_type' => 'client_credentials',
                'client_id' => $apiKey,
                'client_secret' => $apiSecret,
            ]);

            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            Log::error('Orange Money token error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Orange Money token exception', [
                'message' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Formater le numéro de téléphone
     */
    private function formatNumero($numero)
    {
        $numero = str_replace([' ', '+'], '', $numero);

        if (!str_starts_with($numero, '221')) {
            $numero = '221' . $numero;
        }

        return $numero;
    }

    /**
     * Traiter la confirmation de paiement Orange Money
     */
    public function confirmerOrangeMoney($payload)
    {
        Log::info('Orange Money webhook received', $payload);

        $reference = $payload['reference'] ?? null;
        $status = $payload['status'] ?? null;

        if (!$reference || !$status) {
            Log::warning('Orange Money webhook: missing data', $payload);
            return false;
        }

        $transaction = TransactionWallet::where('reference_externe', $reference)->first();

        if (!$transaction) {
            Log::warning('Orange Money webhook: transaction not found', ['reference' => $reference]);
            return false;
        }

        if ($transaction->statut !== 'en_attente') {
            Log::info('Orange Money webhook: transaction already processed', [
                'reference' => $reference,
                'status' => $transaction->statut,
            ]);
            return true;
        }

        DB::beginTransaction();

        try {
            if ($status === 'SUCCESS') {
                $entreprise = $transaction->entreprise;
                $entreprise->wallet_balance += $transaction->montant;
                $entreprise->save();

                $transaction->statut = 'complete';
                $transaction->solde_apres = $entreprise->wallet_balance;
                $transaction->save();

                DB::commit();

                Log::info('Orange Money payment confirmed', [
                    'reference' => $reference,
                    'entreprise' => $entreprise->nom_commercial,
                    'montant' => $transaction->montant,
                ]);

                return true;
            } else {
                $transaction->statut = 'echoue';
                $transaction->save();

                DB::commit();

                Log::warning('Orange Money payment failed', [
                    'reference' => $reference,
                    'status' => $status,
                ]);

                return false;
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Orange Money webhook error', [
                'message' => $e->getMessage(),
                'reference' => $reference,
            ]);
            return false;
        }
    }

    /**
     * Traiter la confirmation de paiement Wave
     */
    public function confirmerWave($payload)
    {
        Log::info('Wave webhook received', $payload);

        $reference = $payload['reference'] ?? null;
        $status = $payload['status'] ?? null;

        if (!$reference || !$status) {
            Log::warning('Wave webhook: missing data', $payload);
            return false;
        }

        $transaction = TransactionWallet::where('reference_externe', $reference)->first();

        if (!$transaction) {
            Log::warning('Wave webhook: transaction not found', ['reference' => $reference]);
            return false;
        }

        if ($transaction->statut !== 'en_attente') {
            Log::info('Wave webhook: transaction already processed', [
                'reference' => $reference,
                'status' => $transaction->statut,
            ]);
            return true;
        }

        DB::beginTransaction();

        try {
            if ($status === 'SUCCESS' || $status === 'COMPLETED') {
                $entreprise = $transaction->entreprise;
                $entreprise->wallet_balance += $transaction->montant;
                $entreprise->save();

                $transaction->statut = 'complete';
                $transaction->solde_apres = $entreprise->wallet_balance;
                $transaction->save();

                DB::commit();

                Log::info('Wave payment confirmed', [
                    'reference' => $reference,
                    'entreprise' => $entreprise->nom_commercial,
                    'montant' => $transaction->montant,
                ]);

                return true;
            } else {
                $transaction->statut = 'echoue';
                $transaction->save();

                DB::commit();

                Log::warning('Wave payment failed', [
                    'reference' => $reference,
                    'status' => $status,
                ]);

                return false;
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Wave webhook error', [
                'message' => $e->getMessage(),
                'reference' => $reference,
            ]);
            return false;
        }
    }

    /**
     * Vérifier le statut d'un paiement
     */
    public function verifierStatut($reference, $provider)
    {
        $transaction = TransactionWallet::where('reference_externe', $reference)->first();

        if (!$transaction) {
            return null;
        }

        if ($transaction->statut === 'en_attente' && $transaction->created_at->diffInMinutes(now()) > 10) {
            $transaction->statut = 'echoue';
            $transaction->save();
            Log::info('Payment expired', ['reference' => $reference]);
        }

        return $transaction->statut;
    }
}
