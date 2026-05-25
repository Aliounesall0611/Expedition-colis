<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(){
        $user = Auth::user(); //seulement avec un directeur connecter

        return view('directeur.profil.edit', compact('user'));
    }

    public function update(Request $request){
        $user = Auth::user();

        $validated = $request->validate([
            'nom' => ['required','string','max:255'],
            'prenom' => ['required','string','max:255'],
            'email'=>[
                'required',
                'email',
                'max:255',
                Rule::unique('users','email')->ignore($user->id),
            ],
            'password'=>['nullable','confirmed','min:6'],
        ]);

        $user->nom = $validated['nom'];
        $user->prenom = $validated['prenom'];
        $user->email = $validated['email'];

        if(!empty($validated['password'])){
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
                ->route('directeur.profil.edit')
                ->with('success','Profil mis à jour avec succès.');
    }
}
