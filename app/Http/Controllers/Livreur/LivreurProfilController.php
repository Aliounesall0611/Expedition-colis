<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\Livreur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LivreurProfilController extends Controller
{
    /**
     * Affiche la page de profil du livreur connecté.
     */
    public function edit()
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'LIVREUR') {
            abort(403, 'Accès non autorisé.');
        }

        // Profil livreur lié (table livreurs)
        $livreur = $user->livreur; // relation hasOne sur User

        return view('livreur.profil.edit', compact('user', 'livreur'));
    }

    /**
     * Met à jour les informations de base du user + infos livreur.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'LIVREUR') {
            abort(403, 'Accès non autorisé.');
        }

        $dataUser = $request->validate([
            'nom'       => ['required', 'string', 'max:255'],
            'prenom'    => ['required', 'string', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $dataLivreur = $request->validate([
            'zone_couvert' => ['required', 'string', 'max:255'],
            'typeVehicule' => ['required', 'string', 'max:255'],
            'capaciteMax'  => ['required', 'string', 'max:255'],
        ]);

        // Mise à jour du user
        $user->update($dataUser);

        // Mise à jour ou création du profil livreur
        $livreur = $user->livreur;

        if ($livreur) {
            $livreur->update($dataLivreur);
        } else {
            $dataLivreur['user_id'] = $user->id;
            Livreur::create($dataLivreur);
        }

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Met à jour le mot de passe du livreur.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        if (! $user || $user->role !== 'LIVREUR') {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'current_password'      => ['required'],
            'password'              => ['required', 'confirmed', 'min:8'],
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Le mot de passe actuel est incorrect.',
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Mot de passe mis à jour avec succès.');
    }
}