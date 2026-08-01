<?php
// app/Http/Controllers/Commercant/AuthController.php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Afficher le formulaire d'inscription
     */
    public function showRegisterForm()
    {
        return view('commercant.auth.register');
    }

    /**
     * Afficher le formulaire de connexion
     */
    public function showLoginForm()
    {
        return view('commercant.auth.login');
    }

    /**
     * Traiter l'inscription
     */
    public function register(Request $request)
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'telephone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'nom_commercial' => 'required|string|max:255',
            'adresse_siege' => 'required|string|max:255',
            'ninea' => 'nullable|string|max:50',
            'conditions' => 'required|accepted',
        ], [
            'conditions.required' => 'Vous devez accepter les conditions d\'utilisation.',
            'conditions.accepted' => 'Vous devez accepter les conditions d\'utilisation.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Créer l'utilisateur
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_COMMERCANT,
        ]);

        // Créer l'entreprise
        $entreprise = Entreprise::create([
            'nom_commercial' => $request->nom_commercial,
            'raison_sociale' => $request->raison_sociale ?? $request->nom_commercial,
            'ninea' => $request->ninea,
            'email_pro' => $request->email,
            'telephone_pro' => $request->telephone,
            'adresse_siege' => $request->adresse_siege,
            'statut_compte' => 'gratuit',
            'wallet_balance' => 0,
            'gerant_id' => $user->id,
        ]);

        // Lier l'utilisateur à l'entreprise
        $user->entreprise_id = $entreprise->id;
        $user->save();

        // Connecter l'utilisateur
        Auth::login($user);

        return redirect()->route('commercant.dashboard')
            ->with('success', 'Votre compte a été créé avec succès ! Bienvenue sur la plateforme.');
    }

    /**
     * Traiter la connexion
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Vérifier que l'utilisateur est bien un commerçant
            if (!$user->isCommercant()) {
                Auth::logout();
                return redirect()->back()
                    ->with('error', 'Vous n\'avez pas accès à cette zone.');
            }

            // Vérifier si le compte de l'entreprise est suspendu
            if ($user->entreprise && $user->entreprise->statut_compte === 'suspendu') {
                Auth::logout();
                return redirect()->back()
                    ->with('error', 'Votre compte a été suspendu. Veuillez contacter le support.');
            }

            $request->session()->regenerate();

            return redirect()->route('commercant.dashboard')
                ->with('success', 'Bienvenue ' . $user->prenom . ' !');
        }

        return redirect()->back()
            ->with('error', 'Email ou mot de passe incorrect.')
            ->withInput();
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('commercant.login')
            ->with('success', 'Vous êtes déconnecté.');
    }
}
