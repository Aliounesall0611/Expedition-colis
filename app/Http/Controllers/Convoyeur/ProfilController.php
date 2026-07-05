<?php

namespace App\Http\Controllers\Convoyeur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function edit(){
        $user = Auth::user(); //seulement avec un convoyeur connecter

        return view('convoyeur.profil.edit', compact('user'));
    }

   public function update(Request $request)
{
    $user = Auth::user();

    $validated = $request->validate([
        'nom'      => ['required', 'string', 'max:255'],
        'prenom'   => ['required', 'string', 'max:255'],
        'email'    => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
        ],
        'password' => ['nullable', 'confirmed', 'min:6'],
    ]);

    $user->update([
        'nom'    => $validated['nom'],
        'prenom' => $validated['prenom'],
        'email'  => $validated['email'],
    ]);

    if (! empty($validated['password'])) {
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);
    }

    return redirect()
        ->route('convoyeur.profil.edit')
        ->with('success', 'Profil mis à jour avec succès.');
}
 /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Mot de passe mis à jour avec succès.');
    }
}