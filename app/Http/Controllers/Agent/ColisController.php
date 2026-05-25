<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Bureau;
use App\Models\coli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\livraison_domicile;
use App\Models\livreur;
use App\Models\vehicule;
use App\Models\paiement;


class ColisController extends Controller
{
    /**
     * Affichage du formulaire de creation d'un colis
     */
    public function create()
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureauOrigine = $agentPost?->bureau;
        $bureauActuel = $user->bureau;

        if (!$bureauOrigine) {
            return view('agent.colis.create', [
                'bureauOrigine' => null,
                'bureaux'       => collect(),
                'hasBureau'     => false,
            ]);
        }

        // bureau de destinataire possible
        $bureaux = Bureau::orderBy('nom')->where('id', '!=', $bureauOrigine->id)->get();

        return view('agent.colis.create', [
            'bureauOrigine' => $bureauOrigine,
            'bureaux'       => $bureaux,
            'hasBureau'     => true,
        ]);
    }

    public function index(){
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            return view('agent.colis.index', [
                'colis'     => collect(),
                'hasBureau' => false,
            ]);
        }

        $colis = coli::where('bureau_origine_id', $bureau->id)
            ->latest()
            ->paginate(10);

        return view('agent.colis.index', [
            'colis'     => $colis,
            'hasBureau' => true,
            'bureau'    => $bureau,
        ]);
    }

    /**
     * Enregistre un nouveau colis en base
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $agentPost     = $user->agentPost;
        $bureauOrigine = $agentPost?->bureau;

        if (! $bureauOrigine) {
            return redirect()
                ->route('agent.colis.create')
                ->with('error', 'Aucun bureau n\'est associé à votre compte agent.');
        }

        //Validation des données
        $data = $request->validate([
            'contenu'                => ['required', 'string', 'max:255'],
            'poids'                  => ['required', 'numeric', 'min:0.01'],
            'natureColis'            => ['required', 'in:COLIS,COURIER'],
            'modeRetrait'            => ['required', 'in:BUREAU,DOMICILE'],
            'modePaiement'           => ['required', 'in:A_LENVOI,RECEPTION'],
            'bureau_destinataire_id' => ['required', 'exists:bureaux,id'],
            'destinataire_nom' => ['required','string','max:255'],
            'destinataire_prenom' => ['required','string','max:255'],
            'destinataire_telephone' => ['required','string','max:50'],
        ]);

        // Bureau destinataire
        $bureauDest = Bureau::findOrFail($data['bureau_destinataire_id']);

        //Calcul du montant via les zones + regle_tarifs
        try {
            $montant = $this->calculerPrix(
                $bureauOrigine,
                $bureauDest,
                $data['poids'],
                $data['natureColis']
            );
        } catch (\RuntimeException $e) {
            // Si aucun tarif trouvé, on renvoie l’agent sur le formulaire avec un message clair
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        //Si l'agent clique sur "Calculer" seulement
         if ($request->has('action') && $request->input('action') === 'calculer') {
        // On renvoie le formulaire avec les valeurs + le montant rempli
        return back()
            ->withInput(array_merge($data, ['montant' => $montant]))
            ->with('info', "Montant calculé : {$montant} F CFA");
        }

        //Maintenent que l'agent a cliquer sur calculer, on commence a creer le colis

        //Génération d’une référence unique
        $reference = $this->genererReference($bureauOrigine);

        //Création du colis
        $colis = coli::create([
            'reference'              => $reference,
            'contenu'                => $data['contenu'],
            'poids'                  => $data['poids'],
            'natureColis'            => $data['natureColis'],
            'statuCourant'           => 'ENREGISTRE',
            'modeRetrait'            => $data['modeRetrait'],
            'dateCreation'           => Carbon::now()->toDateString(),
            'dateArriveDest'         => Carbon::now()->toDateString(),
            'datelimite'             => Carbon::now()->addDays(7)->toDateString(),
            'modePaiement'           => $data['modePaiement'],
            'statuPaiement'          => 'NON_PAYE',
            'montant'                => $montant,
            'bureau_origine_id'      => $bureauOrigine->id,
            'bureau_destinataire_id' => $bureauDest->id,
            'feuille_route_id'       => null, // sera associé plus tard par le convoyeur
            'destinataire_nom' => $data['destinataire_nom'],
            'destinataire_prenom' => $data['destinataire_prenom'],
            'destinataire_telephone' => $data['destinataire_telephone'],
            'agent_post_id' => $agentPost->id,
        ]);

        //Creation du paiement si mode "A_LENVOI"
        if($colis->modePaiement === 'A_LENVOI'){
            paiement::create([
                'coli_id'=>$colis->id,
                'agent_post_id'=>$agentPost->id,
                'livreur_id'=>null, // sera associé plus tard par le convoyeur
                'montant'=>$colis->montant,
                'moyenPaiement'=>'LIQUIDE',
                'typePaiement'=>'A_LENVOI',
                'datePaiement'=>now()->toDateString(),
            ]);

            //le colis est alors paye
            $colis->update([
                'statuPaiement'=>'PAYE',
            ]);
        }

        //Redirection avec message
        return redirect()
            ->route('agent.colis.show',$colis)
            ->with(
                'success',
                "Colis créé avec la référence : {$colis->reference}. Montant à payer : {$colis->montant} F CFA"
            );
    }

    /**
     * Affichage du détail d'un colis
     */
    public function show(coli $coli){
        return view('agent.colis.show',compact('coli'));
    }

    public function calculerMontantAjax(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureauOrigine = $agentPost?->bureau;

        if (!$bureauOrigine) {
            return response()->json([
                'success' => false,
                'message' => "Aucun bureau n'est associé à votre compte agent.",
            ], 400);
        }

        $data = $request->validate([
            'poids'                  => ['required', 'numeric', 'min:0.01'],
            'natureColis'            => ['required', 'in:COLIS,COURIER'],
            'bureau_destinataire_id' => ['required', 'exists:bureaux,id'],
        ]);

        $bureauDest = Bureau::findOrFail($data['bureau_destinataire_id']);

        try {
            $montant = $this->calculerPrix(
                $bureauOrigine,
                $bureauDest,
                $data['poids'],
                $data['natureColis']
            );
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }

        return response()->json([
            'success' => true,
            'montant' => $montant,
        ]);
    }

    /**
     * Retrait d'un colis au bureau de poste
     */
    public function formRechercheRetrait(){

    return view('agent.colis.retrait-recherche');
    }


    public function rechercherPourRetrait(Request $request){

    $data = $request->validate([
        'reference' => ['required', 'string'],
    ]);

    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureau    = $agentPost?->bureau;

    if (! $bureau) {
        return back()->with('error', "Aucun bureau n'est associé à votre compte agent.");
    }

    $colis = coli::where('reference', $data['reference'])
        ->where('bureau_destinataire_id', $bureau->id)
        ->first();

    if (! $colis) {
        return back()
            ->withInput()
            ->with('error', "Aucun colis trouvé avec cette référence pour votre bureau.");
    }

    // Option : vérifier qu’il est bien arrivé et pas déjà retiré
 /*   if ($colis->statuCourant !== 'ARRIVE_AU_BUREAU_DEST') {
        return back()
            ->withInput()
            ->with('error', "Ce colis n'est pas encore arrivé au bureau destinataire.");
    }*/
            if (! in_array($colis->statuCourant, ['ARRIVE_AU_BUREAU_DEST', 'PRET_RETRAIT_BUREAU'])) {
    return back()
        ->withInput()
        ->with('error', "Ce colis n'est pas encore disponible au guichet de votre bureau.");
            }

    return view('agent.colis.retrait-detail', [
        'colis' => $colis,
    ]);
}

//Pour le retrait des colis au bureau
public function retirer(Request $request, coli $colis)
{
    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureau    = $agentPost?->bureau;

    if (! $bureau || $colis->bureau_destinataire_id !== $bureau->id) {
        return back()->with('error', "Vous ne pouvez pas retirer un colis d'un autre bureau.");
    }

    if ($colis->statuCourant === 'LIVRE_BUREAU') {
        return back()->with('error', "Ce colis est déjà marqué comme retiré.");
    }

    // Si paiement à la réception et pas encore payé, tu peux ajouter un contrôle ici
    if ($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE') {
        paiement::create([
            'coli_id'       => $colis->id,
            'agent_post_id' => $agentPost->id,
            'livreur_id'    => null,
            'montant'       => $colis->montant,
            'moyenPaiement' => 'LIQUIDE',         // à adapter si tu ajoutes un choix
            'typePaiement'  => 'A_LA_LIVRAISON',  // ou 'RECEPTION' si tu préfères
            'datePaiement'  => now()->toDateString(),
        ]);

        $colis->statuPaiement = 'PAYE';
    }

    $colis->statuCourant = 'LIVRE_BUREAU';
    $colis->dateRetrait  = now()->toDateString(); // si tu ajoutes ce champ
    $colis->save();

    // Option : ajouter une ligne dans historiques
    // $colis->historiques()->create([...]);

    return redirect()
        ->route('agent.colis.show', $colis)
        ->with('success', "Le colis {$colis->reference} a été remis au destinataire.");
    }

    //Calcul du prix du colis sans meme creer un colis
    public function formCalculTarif()
{
    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureau    = $agentPost?->bureau;

    if (! $bureau) {
        return view('agent.tarif.calcul', [
            'hasBureau'      => false,
            'bureauOrigine'  => null,
            'bureaux'        => collect(),
            'montant'        => null,
        ]);
    }

    // Tous les bureaux pour permettre de choisir la destination
    $bureaux = Bureau::orderBy('nom')->get();

    return view('agent.tarif.calcul', [
        'hasBureau'      => true,
        'bureauOrigine'  => $bureau,
        'bureaux'        => $bureaux,
        'montant'        => null,
    ]);
}

public function calculTarifSimple(Request $request)
{
    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureauOri = $agentPost?->bureau;

    if (! $bureauOri) {
        return back()->with('error', "Aucun bureau n'est associé à votre compte agent.");
    }

    $data = $request->validate([
        'poids'                  => ['required', 'numeric', 'min:0.01'],
        'natureColis'            => ['required', 'in:COLIS,COURIER'],
        'bureau_destinataire_id' => ['required', 'exists:bureaux,id'],
    ]);

    $bureauDest = Bureau::findOrFail($data['bureau_destinataire_id']);

    try {
        $montant = $this->calculerPrix(
            $bureauOri,
            $bureauDest,
            $data['poids'],
            $data['natureColis']
        );
    } catch (\RuntimeException $e) {
        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }

    // On recharge la même vue avec le montant affiché
    $bureaux = Bureau::orderBy('nom')->get();

    return view('agent.tarif.calcul', [
        'hasBureau'      => true,
        'bureauOrigine'  => $bureauOri,
        'bureaux'        => $bureaux,
        'montant'        => $montant,
        'inputs'         => $data,
    ]);
}

//Tracking colis
public function formTracking()
{
    return view('agent.tracking.form');
}

public function trackingRechercher(Request $request)
{
    $data = $request->validate([
        'reference' => ['required', 'string'],
    ]);

    $colis = coli::with(['bureauOrigine', 'bureauDestinataire', 'expediteur'])
        ->where('reference', $data['reference'])
        ->first();

    if (! $colis) {
        return back()
            ->withInput()
            ->with('error', "Aucun colis trouvé avec cette référence.");
    }

    return view('agent.tracking.resultat', [
        'colis' => $colis,
    ]);
}

    /**
     * Preparation de livraison
     */
    public function listeLivraisonsDomicile()
{
    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureau    = $agentPost?->bureau;

    if (! $bureau) {
        return view('agent.livraison.index', [
            'colis'     => collect(),
            'hasBureau' => false,
        ]);
    }

    $colis = coli::where('bureau_destinataire_id', $bureau->id)
        ->where('modeRetrait', 'DOMICILE')
        ->whereIn('statuCourant', ['ARRIVE_AU_BUREAU_DEST','EN_ATTENTE_LIVRAISON_DOM'])
        ->latest()
        ->get();

    return view('agent.livraison.index', [
        'colis'     => $colis,
        'hasBureau' => true,
        'bureau'    => $bureau,
    ]);
}

    public function formPreparationLivraison(coli $colis){
    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureau    = $agentPost?->bureau;

    // Sécurité : ne préparer que pour le bureau destinataire
    if (! $bureau || $colis->bureau_destinataire_id !== $bureau->id) {
        return back()->with('error', "Vous ne pouvez pas préparer la livraison de ce colis.");
    }

    if ($colis->modeRetrait !== 'DOMICILE') {
        return back()->with('error', "Ce colis n'est pas prévu pour une livraison à domicile.");
    }

    // Tu peux aussi vérifier le statut (ARRIVE_BUREAU_DEST, etc.)

    // Récupérer les livreurs et véhicules possibles
    $livreurs = livreur::with('user')->orderBy('id')->get();
    $vehicules = vehicule::where('actif',true)->orderBy('immatriculation')->get();

    return view('agent.livraison.create', [
        'colis'     => $colis,
        'livreurs'  => $livreurs,
        'vehicules' => $vehicules,
    ]);
}

public function storePreparationLivraison(Request $request, coli $colis)
{
    $user      = Auth::user();
    $agentPost = $user->agentPost;
    $bureau    = $agentPost?->bureau;

    if (! $bureau || $colis->bureau_destinataire_id !== $bureau->id) {
        return back()->with('error', "Vous ne pouvez pas préparer la livraison de ce colis.");
    }

    if ($colis->modeRetrait !== 'DOMICILE') {
        return back()->with('error', "Ce colis n'est pas prévu pour une livraison à domicile.");
    }

    $data = $request->validate([
        'adresse'         => ['required', 'string', 'max:255'],
        'repere'          => ['nullable', 'string', 'max:255'],
        'telephoneClient' => ['required', 'string', 'max:50'],
        'numId'           => ['required', 'integer'],
        'date'            => ['required', 'date'],
        'livreur_id'      => ['required', 'exists:livreurs,id'],
        'vehicule_id'     => ['required', 'exists:vehicules,id'],
    ]);

    // Création de la livraison à domicile
    $livraison = livraison_domicile::create([
        'adresse'         => $data['adresse'],
        'repere'          => $data['repere'] ?? '',
        'etat'            => 'ASSIGNEE', // ou 'EN_ATTENTE_AFFECTATION' si tu affectes plus tard
        'motifEchec'      => '',
        'telephoneClient' => $data['telephoneClient'],
        'numId'           => $data['numId'],
        'date'            => $data['date'],
        'livreur_id'      => $data['livreur_id'],
        'coli_id'         => $colis->id,
        'vehicule_id'     => $data['vehicule_id'],
    ]);

    // Mettre à jour le statut du colis
    $colis->statuCourant = 'EN_LIVRAISON_DOM';
    $colis->save();

    // TODO : ajouter une entrée dans historiqueStatu si besoin

    return redirect()
        ->route('agent.colis.show', $colis)
        ->with('success', "La livraison à domicile a été préparée pour le colis {$colis->reference}.");
}

    /**
     * Calcule le prix d'un colis en fonction des zones tarifaires
     */
    private function calculerPrix(Bureau $origine, Bureau $dest, float $poids, string $natureColis): float
    {
        // On utilise la zone du bureau destinataire
        $zone = $dest->tarifZone;

        if (!$zone) {
            throw new \RuntimeException("Aucune zone tarifaire n'est définie pour le bureau destinataire ({$dest->nom}).");
        }

        // Chercher la règle dont le poids est dans [poidsMin, poidsMax]
        $regle = $zone->regles()
            ->where('poidsMin', '<=', $poids)
            ->where('poidsMax', '>=', $poids)
            ->first();

        if (!$regle) {
            throw new \RuntimeException("Aucune règle de tarif pour ce poids de {$poids} kg dans la zone '{$zone->nomZone}'.");
        }

        $prixBase = (float)$regle->prix;
        $coefNature = 1.0;

        // Si c'est un COURIER, on applique une majoration de 20%
        if ($natureColis === 'COURIER') {
            $coefNature = 1.25;
        }

        $montant = $prixBase * $coefNature;
        return round($montant, 2);
    }

    /**
     * Génère une référence unique pour un colis
     * Format: YNM-<codeInterneDuBureau>-<numéroSéquentiel>
     * Exemple: YNM-DK-001-0001
     */
    private function genererReference(Bureau $bureau): string
    {
        $codeBureau = $bureau->codeInterne ?? 'XXX';

        // Compter les colis existants pour ce bureau aujourd'hui
        $aujourdhui = Carbon::today()->toDateString();
        $count = coli::where('bureau_origine_id', $bureau->id)
            ->count();

        $numero = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return "YNM-{$codeBureau}"."-{$numero}";
    }

    /**
     * Calcule les dates d'expédition et de livraison
     */
    private function calculerDates(Bureau $origine, Bureau $dest): array
    {
        $aujourdhui = Carbon::today();

        // Date d'arrivée estimée = aujourd'hui + 1 jour (expédition le jour même)
        $dateArrivee = $aujourdhui->copy()->addDay();

        // Date limite = date d'arrivée + 7 jours
        $dateLimite = $dateArrivee->copy()->addDays(7);

        return [
            'dateCreation' => $aujourdhui->toDateString(),
            'dateArriveDest' => $dateArrivee->toDateString(),
            'datelimite' => $dateLimite->toDateString(),
        ];
    }

    /**
     * Fonction Edit pour la modification d'un colis (si besoin)
     */
    public function edit(coli $coli){
        //Seulement les colis qui ont un statut ENREGISTRE qui peuvent etre modifier
        if($coli->statuCourant !== 'ENREGISTRE'){
            abort(403, "Vous ne pouvez pas modifier un colis qui n'est pas à l'état ENREGISTRE.");
        }

        //Verification que le colis appartient bien au bureau de l'agent
        $bureauId = Auth::user()->agentPost?->bureau_id;
        if ($coli->bureau_origine_id !== $bureauId) {
            abort(403, "Vous ne pouvez pas modifier un colis qui n'appartient pas à votre bureau.");
        }

        //Charger les bureaux possibles comme destinataires
        $bureaux = Bureau::orderBy('nom')->get();

        //retourner la vue de modification
        return view('agent.colis.edit',compact('coli', 'bureaux'));
    }

    //La fonction de mise a jour
    public function update(Request $request, coli $coli){
        //Verification que le colis est toujours modifiable
        if ($coli->statuCourant !== 'ENREGISTRE') {
            abort(403, 'Ce colis ne peut plus être modifié.');
        }

        //Verification que le colis appartient bien au bureau de l'agent
        $bureauId = Auth::user()->agentPost?->bureau_id;
        if ($coli->bureau_origine_id !== $bureauId) {
            abort(403, 'Vous ne pouvez modifier que les colis de votre bureau.');
        }

        $data = $request->validate([
            'destinataire_nom'        => 'required|string|max:255',
            'destinataire_prenom'     => 'required|string|max:255',
            'destinataire_telephone'  => 'required|string|max:20',
            'contenu'                 => 'required|string|max:255',
            'poids'                   => 'required|numeric|min:0.1',
            'natureColis'             => 'required|string|max:100',
            'modeRetrait'             => 'required|string',
            'modePaiement'            => 'required|string',
            'bureau_destinataire_id'  => 'required|exists:bureaux,id',
            'montant'                 => 'required|numeric|min:0',
            'statuPaiement'           => 'required|string',
        ]);

        $coli->update($data);

        return redirect()
            ->route('agent.colis.show', $coli)
            ->with('success', 'Colis modifié avec succès.');
    }

    //Fonction de suppression
    public function destroy(coli $coli)
    {
        //Verification que le colis est toujours supprimable
        if ($coli->statuCourant !== 'ENREGISTRE') {
            abort(403, 'Ce colis ne peut plus être supprimé.');
        }

        //Verification que le colis appartient bien au bureau de l'agent
        $bureauId = Auth::user()->agentPost?->bureau_id;
        if ($coli->bureau_origine_id !== $bureauId) {
            abort(403, 'Vous ne pouvez supprimer que les colis de votre bureau.');
        }

        $coli->delete();

        return redirect()
            ->route('agent.colis.index')
            ->with('success', 'Colis supprimé avec succès.');
    }
}