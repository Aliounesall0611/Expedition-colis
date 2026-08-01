<?php
// app/Http/Controllers/Api/Commercant/WalletController.php

namespace App\Http\Controllers\Api\Commercant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'balance' => 0,
                'currency' => 'FCFA'
            ]
        ]);
    }

    public function transactions(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => []
        ]);
    }

    public function recharge(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Recharge initiée (à implémenter)',
            'data' => []
        ]);
    }
}
