<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\convoyeur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ConvoyeurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $convoyeurs = convoyeur::with('user')
        ->orderBy('created_at','desc')
        ->paginate(10);

        return view('directeur.convoyeur.index',compact('convoyeurs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('directeur.convoyeur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
            'nom'=> ['required', 'string', 'max:255'],
            'prenom'=> ['required', 'string', 'max:255'],
            'email'=> ['required', 'email', 'max:255', 'unique:users,email'],
            'password'=> ['required', 'string', 'min:8'],
            'matricule'=> ['required', 'string', 'max:50', 'unique:convoyeurs,matricule'],
            'num_permis'=> ['required', 'string', 'max:100'],
            'exp_permis'=> ['required', 'date'],
            'typeVehicule'=> ['required', 'string', 'max:100'],
            'immatriculation'=> ['required', 'string', 'max:100'],
        ]);

        //Creer le User
        $user = User::create([
            'nom'=>$validated['nom'],
            'prenom'   => $validated['prenom'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => User::ROLE_CONVOYEUR,
        ]);

        //Creer le convoyeur lier
        convoyeur::create([
            'user_id'=> $user->id,
            'matricule'=> $validated['matricule'],
            'num_permis'=> $validated['num_permis'],
            'exp_permis'=> $validated['exp_permis'],
            'typeVehicule'=> $validated['typeVehicule'],
            'immatriculation'=> $validated['immatriculation'],
        ]);

        return redirect()
                ->route('directeur.convoyeurs.index')
                ->with('success','Convoyeur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(convoyeur $convoyeur)
    {
        return view('directeur.convoyeur.edit',compact('convoyeur'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, convoyeur $convoyeur)
    {
        $validated = $request->validate([
             'nom'                     => ['required', 'string', 'max:255'],
            'prenom'                  => ['required', 'string', 'max:255'],
            'email'                   => ['required', 'email', 'max:255', 'unique:users,email,' . $convoyeur->user_id],
            'matricule'               => ['required', 'string', 'max:50', 'unique:convoyeurs,matricule,' . $convoyeur->id],
            'num_permis'           => ['required', 'string', 'max:100'],
            'exp_permis'  => ['required', 'date'],
            'typeVehicule'           => ['required', 'string', 'max:100'],
            'immatriculation'         => ['required', 'string', 'max:100'],
            'password'                => ['nullable', 'string', 'min:8'],
        ]);

         // User
        $user = $convoyeur->user;
        $user->nom    = $validated['nom'];
        $user->prenom = $validated['prenom'];
        $user->email  = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        // Convoyeur
        $convoyeur->update([
            'matricule'               => $validated['matricule'],
            'num_permis'           => $validated['num_permis'],
            'exp_permis'  => $validated['exp_permis'],
            'typeVehicule'           => $validated['typeVehicule'],
            'immatriculation'         => $validated['immatriculation'],
        ]);

        return redirect()
            ->route('directeur.convoyeurs.index')
            ->with('success', 'Convoyeur mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(convoyeur $convoyeur)
    {
        // Supprime le User et le convoyeur en cascade si FK onDelete('cascade')
        $convoyeur->user->delete();

        return redirect()
            ->route('directeur.convoyeurs.index')
            ->with('success', 'Convoyeur supprimé avec succès.');
    }
}
