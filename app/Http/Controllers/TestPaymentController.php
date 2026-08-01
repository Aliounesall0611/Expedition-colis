<?php
// app/Http/Controllers/TestPaymentController.php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TestPaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Tester l'initiation d'un paiement Orange Money
     */
    public function testOrangeMoney()
    {
        $montant = 5000;
        $numero = '771234567';
        $reference = 'TEST-' . date('YmdHis') . '-' . rand(1000, 9999);

        Log::info('🧪 Test Orange Money', [
            'montant' => $montant,
            'numero' => $numero,
            'reference' => $reference,
        ]);

        $result = $this->paymentService->initierOrangeMoney($montant, $numero, $reference);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Paiement Orange Money initié avec succès',
                'data' => $result,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'initiation du paiement Orange Money',
        ], 500);
    }

    /**
     * Tester l'initiation d'un paiement Wave
     */
    public function testWave()
    {
        $montant = 5000;
        $numero = '771234567';
        $reference = 'TEST-' . date('YmdHis') . '-' . rand(1000, 9999);

        Log::info('🧪 Test Wave', [
            'montant' => $montant,
            'numero' => $numero,
            'reference' => $reference,
        ]);

        $result = $this->paymentService->initierWave($montant, $numero, $reference);

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Paiement Wave initié avec succès',
                'data' => $result,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'initiation du paiement Wave',
        ], 500);
    }

    /**
     * Simuler un webhook Orange Money pour test
     */
    public function simulateOrangeWebhook(Request $request)
    {
        $reference = $request->reference ?? 'RECH-' . date('YmdHis') . '-1-A1B2C3';
        $status = $request->status ?? 'SUCCESS';

        $payload = [
            'reference' => $reference,
            'status' => $status,
            'amount' => $request->montant ?? 5000,
            'phone_number' => $request->numero ?? '771234567',
            'timestamp' => time(),
        ];

        Log::info('🧪 Simulation Orange Money webhook', $payload);

        // Appeler le webhook directement
        $webhookController = new WebhookController(app(PaymentService::class));
        $request = new Request($payload);
        $request->headers->set('X-Timestamp', time());

        // Générer une signature pour le test
        $secret = config('services.orange_money.webhook_secret');
        $payloadString = json_encode($payload);
        $signature = hash_hmac('sha256', $request->header('X-Timestamp') . $payloadString, $secret);
        $request->headers->set('X-Signature', $signature);

        return $webhookController->orangeMoney($request);
    }

    /**
     * Simuler un webhook Wave pour test
     */
    public function simulateWaveWebhook(Request $request)
    {
        $reference = $request->reference ?? 'RECH-' . date('YmdHis') . '-1-A1B2C3';
        $status = $request->status ?? 'SUCCESS';

        $payload = [
            'reference' => $reference,
            'status' => $status,
            'amount' => $request->montant ?? 5000,
            'phone_number' => $request->numero ?? '771234567',
            'timestamp' => time(),
        ];

        Log::info('🧪 Simulation Wave webhook', $payload);

        $webhookController = new WebhookController(app(PaymentService::class));
        $request = new Request($payload);
        $request->headers->set('X-Timestamp', time());

        $secret = config('services.wave.webhook_secret');
        $payloadString = json_encode($payload);
        $signature = hash_hmac('sha256', $request->header('X-Timestamp') . $payloadString, $secret);
        $request->headers->set('X-Signature', $signature);

        return $webhookController->wave($request);
    }

    /**
     * Vérifier le statut d'une transaction
     */
    public function verifierTransaction($reference)
    {
        $transaction = \App\Models\TransactionWallet::where('reference_externe', $reference)->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction non trouvée',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'reference' => $transaction->reference_externe,
                'montant' => $transaction->montant,
                'statut' => $transaction->statut,
                'solde_avant' => $transaction->solde_avant,
                'solde_apres' => $transaction->solde_apres,
                'created_at' => $transaction->created_at,
                'updated_at' => $transaction->updated_at,
            ],
        ]);
    }
}
