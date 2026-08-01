<?php
// app/Http/Controllers/Api/Commercant/ProfileController.php

namespace App\Http\Controllers\Api\Commercant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()
        ]);
    }

    public function update(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Profil mis à jour (à implémenter)',
            'data' => $request->user()
        ]);
    }
}