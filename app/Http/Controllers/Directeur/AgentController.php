<?php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\agent_post;
use App\Models\Bureau;
use App\Models\coli;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    /**
     * Index Pour afficher les agents
     */
    public function index()
    {
        $agents = agent_post::with(['user','bureau'])
        ->orderBy('created_at','desc')
        ->paginate(10);

        return view('directeur.agents.index',compact('agents'));
    }

    /**
     * Formulaire pour creer un agent
     */
    public function create()
    {
        $bureaux = Bureau::orderBy('nom')->get();

        return view('directeur.agents.create',compact('bureaux'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'=>['required','string','max:255'],
            'prenom'=>['required','string','max:255'],
            'email'=>['required','string','max:255','unique:users,email'],
            'password'=>['required','string','max:8'],
            'matricule'=>['required','string','max:50','unique:agent_posts,matricule'],
            'bureau_id'=>['required','string','exists:bureaux,id'],
        ]);

        //Creer un compte user
        $user=User::create([
            'nom'        => $validated['nom'],
            'prenom'     => $validated['prenom'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => User::ROLE_AGENT_POSTE,
        ]);
        //Creer un profil agent lier
        agent_post::create([
            'user_id'=>$user->id,
            'bureau_id'     => $validated['bureau_id'],
            'matricule'     => $validated['matricule'],
            'bureau_affecte'=> $validated['bureau_id'],

        ]);

        return redirect()->route('directeur.agents.index')->with('success','Agent créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(agent_post $agent)
    {
        $agent->load(['user', 'bureau']);

    // Tous les colis rattachés à cet agent
    $colisQuery = coli::where('agent_post_id', $agent->id);

    $totalColis = (clone $colisQuery)->count();

    // Colis livrés (bureau + domicile)
    $colisLivres = (clone $colisQuery)
        ->whereIn('statuCourant', ['LIVRE_BUREAU', 'LIVRE_DOMICILE'])
        ->count();

    // Colis retournés (retournés à l’origine)
    $colisRetournes = (clone $colisQuery)
        ->where('statuCourant', 'RETOURNE_ORIGINE')
        ->count();

    // Colis créés ce mois-ci (en utilisant dateCreation)
    $debutMois = Carbon::now()->startOfMonth();

    $colisMois = (clone $colisQuery)
        ->whereBetween('dateCreation', [
            $debutMois->toDateString(),
            Carbon::now()->toDateString()
        ])
        ->count();

    return view('directeur.agents.show', compact(
        'agent',
        'totalColis',
        'colisLivres',
        'colisRetournes',
        'colisMois'
    ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(agent_post $agent)
    {
        //Permettant aux directeur de recuperer les bureaux par leur nom dans un select
        $bureaux = Bureau::orderBy('nom')->get();

        return view('directeur.agents.edit',compact('agent','bureaux'));
        //On enregistre la table agent_post dans une variable $agent et l'envoyer au niveau de la vue pour qu'on puisse le recuperer au niveau de l'affichage
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, agent_post $agent)
    {
        $validated = $request->validate([
            'nom'=>['required','string','max:255'],
            'prenom'=>['required','string','max:255'],
            'email'=>['required','email','max:255','unique:users,email,'.$agent->user_id],
            'matricule'=>['required','string','max:50','unique:agent_posts,matricule,'.$agent->id],
            'bureau_id'=>['required','exists:bureaux,id'],
            'password'=>['nullable','string','min:8']
        ]);

        //Mettre a jour le User
        $user = $agent->user;
        $user->nom = $validated['nom'];
        $user->prenom = $validated['prenom'];
        $user->email = $validated['email'];

        if(!empty($validated['password'])){
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        //Mettre a jour le agent_post
        $agent->matricule = $validated['matricule'];
        $agent->bureau_id = $validated['bureau_id'];
        $agent->save();

        return redirect()
            ->route('directeur.agents.index')
            ->with('success','Agent mis à jour avec succès:');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(agent_post $agent)
    {
           $agent->delete();

        return redirect()->route('directeur.bureaux.index')->with('success','Agent supprimé avec succès.');//redirection vers la page index avec message de succes
    }
}