<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */


    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();
        switch($user->role){
            case User::ROLE_DIRECTEUR:
                return redirect()->route('directeur.dashboard');
            case User::ROLE_AGENT_POSTE:
                return redirect()->route('agent.dashboard');
            case User::ROLE_CONVOYEUR:
                return redirect()->route('convoyeur.dashboard');
            case User::ROLE_LIVREUR:
                return redirect()->route('livreur.dashboard');
            default:
                return redirect()->intended(route('home', absolute: false));
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
