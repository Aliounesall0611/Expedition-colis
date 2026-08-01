<?php
// app/Http/Controllers/Commercant/ProfilController.php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfilController extends Controller
{
    /**
     * Afficher le formulaire de modification du profil
     */
    public function edit()
    {
        return view('commercant.profil.edit');
    }

    /**
     * Mettre à jour les informations personnelles
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'telephone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
        ]);

        return redirect()->back()
            ->with('success', 'Vos informations personnelles ont été mises à jour.');
    }

    /**
     * Mettre à jour les informations de l'entreprise
     */
    public function updateEntreprise(Request $request)
    {
        $user = Auth::user();
        $entreprise = $user->entreprise;

        $validator = Validator::make($request->all(), [
            'nom_commercial' => 'required|string|max:255',
            'raison_sociale' => 'nullable|string|max:255',
            'ninea' => 'nullable|string|max:50|unique:entreprises,ninea,' . $entreprise->id,
            'adresse_siege' => 'required|string|max:255',
            'email_pro' => 'required|email|unique:entreprises,email_pro,' . $entreprise->id,
            'telephone_pro' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $entreprise->update([
            'nom_commercial' => $request->nom_commercial,
            'raison_sociale' => $request->raison_sociale,
            'ninea' => $request->ninea,
            'adresse_siege' => $request->adresse_siege,
            'email_pro' => $request->email_pro,
            'telephone_pro' => $request->telephone_pro,
        ]);

        return redirect()->back()
            ->with('success', 'Les informations de votre entreprise ont été mises à jour.');
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Vérifier le mot de passe actuel
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.'])
                ->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()
            ->with('success', 'Votre mot de passe a été modifié avec succès.');
    }
}