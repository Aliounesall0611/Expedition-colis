<?php
// app/Http/Controllers/WebhookController.php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
        // Désactiver le middleware CSRF pour ce contrôleur
        $this->middleware('web')->except(['orangeMoney', 'wave']);
    }

    /**
     * Webhook pour Orange Money
     * Reçoit les confirmations de paiement depuis Orange Money
     */
    public function orangeMoney(Request $request)
    {
        Log::info('📩 Orange Money webhook reçu', [
            'ip' => $request->ip(),
            'headers' => $request->headers->all(),
            'payload' => $request->all(),
        ]);

        try {
            $payload = $request->all();

            // Vérifier la signature (sécurité)
            if (!$this->verifierSignatureOrangeMoney($payload)) {
                Log::warning('🔒 Signature Orange Money invalide', [
                    'ip' => $request->ip(),
                    'payload' => $payload,
                ]);
                return response()->json(['error' => 'Signature invalide'], 401);
            }

            // Traiter la confirmation de paiement
            $result = $this->paymentService->confirmerOrangeMoney($payload);

            if ($result) {
                Log::info('✅ Orange Money webhook traité avec succès');
                return response()->json(['status' => 'success']);
            }

            Log::warning('⚠️ Orange Money webhook échec du traitement');
            return response()->json(['status' => 'failed'], 400);

        } catch (\Exception $e) {
            Log::error('❌ Orange Money webhook error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'Internal error'], 500);
        }
    }

    /**
     * Webhook pour Wave
     * Reçoit les confirmations de paiement depuis Wave
     */
    public function wave(Request $request)
    {
        Log::info('📩 Wave webhook reçu', [
            'ip' => $request->ip(),
            'headers' => $request->headers->all(),
            'payload' => $request->all(),
        ]);

        try {
            $payload = $request->all();

            // Vérifier la signature (sécurité)
            if (!$this->verifierSignatureWave($payload)) {
                Log::warning('🔒 Signature Wave invalide', [
                    'ip' => $request->ip(),
                    'payload' => $payload,
                ]);
                return response()->json(['error' => 'Signature invalide'], 401);
            }

            // Traiter la confirmation de paiement
            $result = $this->paymentService->confirmerWave($payload);

            if ($result) {
                Log::info('✅ Wave webhook traité avec succès');
                return response()->json(['status' => 'success']);
            }

            Log::warning('⚠️ Wave webhook échec du traitement');
            return response()->json(['status' => 'failed'], 400);

        } catch (\Exception $e) {
            Log::error('❌ Wave webhook error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['error' => 'Internal error'], 500);
        }
    }

    /**
     * Vérifier la signature Orange Money
     */
    private function verifierSignatureOrangeMoney($payload)
    {
        // Récupérer la signature depuis les headers
        $signature = request()->header('X-Signature');
        $timestamp = request()->header('X-Timestamp');

        if (!$signature || !$timestamp) {
            Log::warning('Orange Money: Signature manquante');
            return false;
        }

        // Vérifier le timestamp (empêcher les attaques par rejeu)
        if (abs(time() - $timestamp) > 300) { // 5 minutes
            Log::warning('Orange Money: Timestamp expiré', [
                'timestamp' => $timestamp,
                'now' => time(),
            ]);
            return false;
        }

        // Calculer la signature attendue
        $secret = config('services.orange_money.webhook_secret');
        $payloadString = json_encode($payload);
        $expectedSignature = hash_hmac('sha256', $timestamp . $payloadString, $secret);

        // Vérifier la signature
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Vérifier la signature Wave
     */
    private function verifierSignatureWave($payload)
    {
        // Récupérer la signature depuis les headers
        $signature = request()->header('X-Signature');
        $timestamp = request()->header('X-Timestamp');

        if (!$signature || !$timestamp) {
            Log::warning('Wave: Signature manquante');
            return false;
        }

        // Vérifier le timestamp (empêcher les attaques par rejeu)
        if (abs(time() - $timestamp) > 300) { // 5 minutes
            Log::warning('Wave: Timestamp expiré', [
                'timestamp' => $timestamp,
                'now' => time(),
            ]);
            return false;
        }

        // Calculer la signature attendue
        $secret = config('services.wave.webhook_secret');
        $payloadString = json_encode($payload);
        $expectedSignature = hash_hmac('sha256', $timestamp . $payloadString, $secret);

        // Vérifier la signature
        return hash_equals($expectedSignature, $signature);
    }
}