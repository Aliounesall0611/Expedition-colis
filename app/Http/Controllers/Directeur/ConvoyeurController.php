<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\convoyeur;
use App\Models\User;
use App\Models\feuilleRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
    public function show(convoyeur $convoyeur)
    {
        $convoyeur->load('user');

        // Base de la requête : feuilles de route de ce convoyeur
    $feuillesQuery = feuilleRoute::where('convoyeur_id', $convoyeur->id);


    // Total de feuilles de route
    $totalFeuilles = (clone $feuillesQuery)->count();

    // En cours (adapte les statuts selon ta table)
    $feuillesEnCours = (clone $feuillesQuery)
        ->whereIn('etat', ['EN_COURS', 'EN_ROUTE'])
        ->count();

    // Terminées
    $feuillesTerminees = (clone $feuillesQuery)
        ->where('etat', 'TERMINER')
        ->count();

    // Planifiées (optionnel)
    $feuillesPlanifiees = (clone $feuillesQuery)
        ->where('etat', 'PANIFIER')
        ->count();

    // Feuilles du mois (en se basant sur created_at ou date_depart)
    $debutMois = Carbon::now()->startOfMonth();

    $feuillesMois = (clone $feuillesQuery)
        ->whereBetween('date', [
            $debutMois,
            Carbon::now()
        ])
        ->count();

        // Dernières feuilles (5 dernières) pour affichage
    $dernieresFeuilles = (clone $feuillesQuery)
        ->with(['bureauDepart', 'bureauArrivee'])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('directeur.convoyeur.show', compact(
             'convoyeur',
        'totalFeuilles',
        'feuillesEnCours',
        'feuillesTerminees',
        'feuillesMois',
        'feuillesPlanifiees',
        'dernieresFeuilles'
        ));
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
