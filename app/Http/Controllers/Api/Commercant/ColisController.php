<?php
// app/Http/Controllers/Api/Commercant/ColisController.php

namespace App\Http\Controllers\Api\Commercant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ColisController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Liste des colis (à implémenter)',
            'data' => []
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Colis créé (à implémenter)',
            'data' => []
        ], 201);
    }

    public function show($reference)
    {
        return response()->json([
            'success' => true,
            'message' => 'Détails du colis (à implémenter)',
            'data' => []
        ]);
    }

    public function tracking($reference)
    {
        return response()->json([
            'success' => true,
            'message' => 'Suivi du colis (à implémenter)',
            'data' => []
        ]);
    }
}