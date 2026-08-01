<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm(){
        return view('login');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'email'=>['required','email'],
            'password'=>['required','string'],
        ]);

        if (!Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()->withErrors(['email' => '*Identifiants incorrects.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        // Vérifier si l'utilisateur est un commerçant
        if ($user->isCommercant()) {
            return redirect()->route('commercant.dashboard');
        }

        // Redirection selon le rôle de l'utilisateur
        switch ($user->role) {
            case User::ROLE_DIRECTEUR:
                return redirect()->route('directeur.dashboard');
            case User::ROLE_AGENT_POSTE:
                return redirect()->route('agent.dashboard');
            case User::ROLE_CONVOYEUR:
                return redirect()->route('convoyeur.dashboard');
            case User::ROLE_LIVREUR:
                return redirect()->route('livreur.dashboard');
            default:
                return redirect()->route('home');
        }
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $response = redirect()->route('login');
        $response->header('Clear-Site-Data', '"cache", "cookies", "storage"');
        return $response;
    }
}
