<?php

namespace App\Http\Controllers\Convoyeur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(){
        dd('convoyeur profil edit'); // temporaire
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

}
