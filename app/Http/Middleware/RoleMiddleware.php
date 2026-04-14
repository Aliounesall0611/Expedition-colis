<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,$role)
    {
         // utilisateur non connecté
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // utilisateur connecté mais pas le bon rôle
        if (Auth::user()->role !== $role) {
            // tu peux rediriger vers une page 403 ou vers l'accueil
            return redirect()->route('login');
        }

        // tout est OK
        return $next($request);
    }
}
