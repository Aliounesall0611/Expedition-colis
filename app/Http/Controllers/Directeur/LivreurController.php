<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\livreur;
use App\Models\livraison_domicile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class LivreurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $livreur = livreur::with('user')
        ->orderBy('created_at','desc')
        ->paginate(10);

        return view('directeur.livreur.index',compact('livreur'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('directeur.livreur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'=>['required','string','max:255'],
            'prenom'=>['required','string','max:255'],
            'email'=>['required','email','max:255','unique:users,email'],
            'password'=>['required','string','min:8'],
            'typeVehicule'=>['required','string','max:100'],
            'zone_couvert'=>['required','string','max:255'],
            'capaciteMax'=>['required','string','max:50']
        ]);

        //Creer le User
        $user = User::create([
            'nom'=>$validated['nom'],
            'prenom'   => $validated['prenom'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => User::ROLE_LIVREUR,
        ]);

        //Creer le livreur lier
        livreur::create([
            'user_id'=>$user->id,
            'typeVehicule'=>$validated['typeVehicule'],
            'zone_couvert'=>$validated['zone_couvert'],
            'capaciteMax'=>$validated['capaciteMax'],
        ]);

        return redirect()
               ->route('directeur.livreur.index')
               ->with('success','Livreur créer avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(livreur $livreur)
    {
        $livreur->load('user');

    // Base de la requête : livraisons à domicile de ce livreur
    $livraisonsQuery = livraison_domicile::where('livreur_id', $livreur->id);

    // Total de livraisons
    $totalLivraisons = (clone $livraisonsQuery)->count();

    // Livraisons réussies (adapte les états à ta table)
    $livraisonsReussies = (clone $livraisonsQuery)
        ->where('etat', 'LIVRE')
        ->count();

    // Livraisons en échec
    $livraisonsEchec = (clone $livraisonsQuery)
        ->where('etat', 'ECHEC')
        ->count();

    $livraisonsRecentes = (clone $livraisonsQuery)
    ->with('colis')    // si tu as bien la relation dans livraison_domicile
    ->orderByDesc('date')
    ->limit(5)
    ->get();

    // Livraisons de ce mois‑ci (basé sur la colonne "date")
    $debutMois = Carbon::now()->startOfMonth();

    $livraisonsMois = (clone $livraisonsQuery)
        ->whereBetween('date', [
            $debutMois->toDateString(),
            Carbon::now()->toDateString(),
        ])
        ->count();

    // Taux de réussite (en %)
    $tauxReussite = $totalLivraisons > 0
        ? round(($livraisonsReussies / $totalLivraisons) * 100)
        : 0;

    return view('directeur.livreur.show', compact(
        'livreur',
        'totalLivraisons',
        'livraisonsReussies',
        'livraisonsEchec',
        'livraisonsRecentes',
        'livraisonsMois',
        'tauxReussite'
    ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(livreur $livreur)
    {
        return view('directeur.livreur.edit',compact('livreur'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, livreur $livreur)
    {
        $validated = $request -> validate([
            'nom'=> ['required', 'string', 'max:255'],
            'prenom'=> ['required', 'string', 'max:255'],
            'email'=> ['required', 'email', 'max:255', 'unique:users,email,' . $livreur->user_id],
            'typeVehicule'=>['required','string','max:100'],
            'zone_couvert'=>['required','string','max:100'],
            'capaciteMax'=>['required','string','max:50'],
            'password'=>['nullable','string','min:8'],
        ]);

        //User
        $user = $livreur->user;
        $user->nom = $validated['nom'];
        $user->prenom = $validated['prenom'];
        $user->email = $validated['email'];
         if(!empty($validated['password'])){
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        //livreur
        $livreur->update([
            'typeVehicule'=>$validated['typeVehicule'],
            'zone_couvert'=>$validated['zone_couvert'],
            'capaciteMax'=>$validated['capaciteMax'],
        ]);

        return redirect()
               ->route('directeur.livreur.index')
               ->with('success','Livreur créer avec succè.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(livreur $livreur)
    {
        $livreur->user->delete();
        return redirect()
               ->route('directeur.livreur.index')
               ->with('success','Livreur supprimé avec succès.');
    }
}
