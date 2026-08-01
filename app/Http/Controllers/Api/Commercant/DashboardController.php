<?php
// app/Http/Controllers/Api/Commercant/DashboardController.php

namespace App\Http\Controllers\Api\Commercant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function statistiques(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_colis' => 0,
                'colis_en_cours' => 0,
                'colis_livres' => 0,
                'colis_retournes' => 0,
            ]
        ]);
    }

    public function statistiquesColis(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => []
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }

    public function updateProfile(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Profil mis à jour (à implémenter)',
            'data' => $request->user()
        ]);
    }
}
