<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DirecteurDashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index(){
        // ici pour les statistiques
        return view('directeur.dashboard');
    }
}
