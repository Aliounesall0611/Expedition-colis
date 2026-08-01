<?php
// app/Http/Controllers/Commercant/ColisController.php

namespace App\Http\Controllers\Commercant;

use App\Http\Controllers\Controller;
use App\Models\coli; // ← Attention: c'est coli avec un 'i' minuscule
use App\Models\Bureau;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ColisController extends Controller
{
    /**
     * Liste des colis - CORRIGÉE
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
            }

            // 🔍 DIAGNOSTIC : Voir tous les colis dans la base
            $allColis = coli::all();
            Log::info('🔍 DIAGNOSTIC - Tous les colis dans la base', [
                'total' => $allColis->count(),
                'colis' => $allColis->map(function($c) {
                    return [
                        'id' => $c->id,
                        'reference' => $c->reference,
                        'expediteur_id' => $c->expediteur_id,
                        'user_id' => $user->id,
                        'correspond' => $c->expediteur_id == $user->id
                    ];
                })->toArray()
            ]);

            // Récupérer les colis de l'utilisateur
            $query = coli::where('expediteur_id', $user->id);

            // Filtres
            if ($request->has('statut') && $request->statut) {
                $query->where('statuCourant', $request->statut);
            }

            if ($request->has('date_debut') && $request->date_debut) {
                $query->whereDate('dateCreation', '>=', $request->date_debut);
            }
            if ($request->has('date_fin') && $request->date_fin) {
                $query->whereDate('dateCreation', '<=', $request->date_fin);
            }

            if ($request->has('recherche') && $request->recherche) {
                $query->where('reference', 'like', '%' . $request->recherche . '%');
            }

            $colis = $query->orderBy('created_at', 'desc')->paginate(15);

            // 📊 STATISTIQUES : Combien de colis par expediteur
            $stats = coli::select('expediteur_id', DB::raw('count(*) as total'))
                ->groupBy('expediteur_id')
                ->get();

            Log::info('📊 Statistiques des colis par expediteur', [
                'stats' => $stats->toArray(),
                'user_id' => $user->id
            ]);

            $statuts = [
                'ENREGISTRE' => 'Enregistré',
                'EN_EXPEDITION' => 'En expédition',
                'ARRIVE_AU_BUREAU_DEST' => 'Arrivé au bureau destinataire',
                'PRET_RETRAIT_BUREAU' => 'Prêt pour retrait',
                'EN_ATTENTE_LIVRAISON_DOM' => 'En attente livraison domicile',
                'EN_LIVRAISON_DOM' => 'En cours de livraison',
                'LIVRE_BUREAU' => 'Livré au bureau',
                'LIVRE_DOMICILE' => 'Livré à domicile',
                'ECHEC_LIVRAISON_DOM' => 'Échec de livraison',
                'EN_RETOUR_ORIGINE' => 'En retour à l\'origine',
                'RETOURNE_ORIGINE' => 'Retourné à l\'origine',
                'ANNULE' => 'Annulé',
            ];

            return view('commercant.colis.index', compact('colis', 'statuts', 'request'));

        } catch (\Exception $e) {
            Log::error('❌ Erreur liste colis', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Impossible de charger la liste des colis: ' . $e->getMessage());
        }
    }

    /**
     * Formulaire de création de colis
     */
    public function create()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
            }

            $entreprise = $user->entreprise;
            if (!$entreprise) {
                return redirect()->route('commercant.dashboard')
                    ->with('error', 'Vous devez d\'abord créer une entreprise.');
            }

            if (!$entreprise->peutExpedier()) {
                return redirect()->route('commercant.dashboard')
                    ->with('error', 'Votre compte ne peut pas expédier. Vérifiez votre solde.');
            }

            $bureaux = Bureau::where('actif', true)->orderBy('nom')->get();

            return view('commercant.colis.create', compact('bureaux'));

        } catch (\Exception $e) {
            Log::error('Erreur formulaire création', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Impossible d\'afficher le formulaire.');
        }
    }

    /**
     * Enregistrer un nouveau colis
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
            }

            $entreprise = $user->entreprise;
            if (!$entreprise) {
                return redirect()->back()
                    ->with('error', 'Vous devez avoir une entreprise.')
                    ->withInput();
            }

            // Validation
            $validated = $request->validate([
                'destinataire_nom' => 'required|string|max:255',
                'destinataire_prenom' => 'required|string|max:255',
                'destinataire_telephone' => 'required|string|max:20',
                'contenu' => 'required|string|max:500',
                'poids' => 'required|numeric|min:0.1',
                'bureau_destinataire_id' => 'required|exists:bureaux,id',
                'modeRetrait' => 'required|in:BUREAU,DOMICILE',
                'adresse_livraison' => 'required_if:modeRetrait,DOMICILE|nullable|string|max:255',
                'repere_livraison' => 'nullable|string|max:255',
                'modePaiement' => 'required|in:A_LENVOI,RECEPTION',
            ]);

            $reference = 'EXP-' . date('Ymd') . '-' . strtoupper(Str::random(8));
            $montant = $this->calculerTarif($validated['poids'], $validated['bureau_destinataire_id']);

            Log::info('📦 Création colis', [
                'user_id' => $user->id,
                'reference' => $reference,
                'montant' => $montant
            ]);

            DB::beginTransaction();

            // Créer le colis avec le modèle 'coli'
            $colis = new coli(); // ← Utilisation de 'coli' avec 'i' minuscule
            $colis->reference = $reference;
            $colis->expediteur_nom = $user->nom ?? 'N/A';
            $colis->expediteur_prenom = $user->prenom ?? 'N/A';
            $colis->expediteur_telephone = $user->telephone ?? 'N/A';
            $colis->destinataire_nom = $validated['destinataire_nom'];
            $colis->destinataire_prenom = $validated['destinataire_prenom'];
            $colis->destinataire_telephone = $validated['destinataire_telephone'];
            $colis->contenu = $validated['contenu'];
            $colis->poids = $validated['poids'];
            $colis->natureColis = 'COLIS';
            $colis->statuCourant = 'ENREGISTRE';
            $colis->modeRetrait = $validated['modeRetrait'];
            $colis->modePaiement = $validated['modePaiement'];
            $colis->statuPaiement = $validated['modePaiement'] === 'A_LENVOI' ? 'PAYE' : 'NON_PAYE';
            $colis->dateCreation = now()->toDateString();
            $colis->dateArriveDest = now()->addDays(2)->toDateString();
            $colis->datelimite = now()->addDays(7)->toDateString();
            $colis->montant = $montant;
            $colis->bureau_origine_id = $user->bureau_id ?? 1;
            $colis->bureau_destinataire_id = $validated['bureau_destinataire_id'];
            $colis->expediteur_id = $user->id; // ← CRUCIAL !
            $colis->adresse_livraison = $validated['adresse_livraison'] ?? null;
            $colis->repere_livraison = $validated['repere_livraison'] ?? null;
            $colis->save();

            Log::info('✅ Colis créé', [
                'colis_id' => $colis->id,
                'expediteur_id' => $colis->expediteur_id,
                'user_id' => $user->id
            ]);

            // Si paiement à l'envoi
            if ($validated['modePaiement'] === 'A_LENVOI') {
                try {
                    $entreprise->debiterWallet(
                        $montant,
                        'Expédition colis ' . $reference,
                        $colis->id
                    );
                } catch (\Exception $e) {
                    DB::rollBack();
                    return redirect()->back()
                        ->with('error', 'Solde insuffisant. Montant requis: ' . number_format($montant, 0, ',', ' ') . ' FCFA')
                        ->withInput();
                }
            }

            DB::commit();

            // ✅ Vérification finale
            $verification = coli::find($colis->id);
            Log::info('🔍 Vérification finale', [
                'colis_trouve' => $verification ? 'Oui' : 'Non',
                'expediteur_id' => $verification ? $verification->expediteur_id : 'N/A',
                'user_id' => $user->id,
                'ok' => $verification && $verification->expediteur_id == $user->id
            ]);

            return redirect()->route('commercant.colis.show', $colis->id)
                ->with('success', 'Colis créé avec succès ! Référence : ' . $reference);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('❌ Erreur création colis', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            return redirect()->back()
                ->with('error', 'Erreur: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Afficher un colis
     */
    public function show($id)
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
            }

            // Récupérer le colis avec le modèle 'coli'
            $colis = coli::find($id);

            if (!$colis) {
                return redirect()->route('commercant.colis.index')
                    ->with('error', 'Colis non trouvé.');
            }

            // Vérification de l'autorisation
            if ($colis->expediteur_id != $user->id) {
                Log::warning('⛔ Accès non autorisé', [
                    'colis_id' => $id,
                    'user_id' => $user->id,
                    'expediteur_id' => $colis->expediteur_id
                ]);

                return redirect()->route('commercant.colis.index')
                    ->with('error', 'Vous n\'êtes pas autorisé à voir ce colis.');
            }

            // Historique
            $historique = [];
            if (method_exists($colis, 'historiques')) {
                $historique = $colis->historiques()
                    ->orderBy('created_at', 'desc')
                    ->get();
            }

            return view('commercant.colis.show', compact('colis', 'historique'));

        } catch (\Exception $e) {
            Log::error('Erreur affichage colis', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'colis_id' => $id,
                'user_id' => Auth::id()
            ]);

            return redirect()->route('commercant.colis.index')
                ->with('error', 'Impossible d\'afficher le colis.');
        }
    }

    /**
 * Suivi d'un colis - Version corrigée avec les bonnes colonnes
 */
public function tracking(Request $request)
{
    try {
        $reference = $request->reference;

        if (!$reference) {
            return redirect()->back()
                ->with('error', 'Veuillez fournir une référence.');
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
        }

        // Récupérer le colis
        $colis = coli::where('reference', $reference)->first();

        if (!$colis) {
            return redirect()->back()
                ->with('error', 'Aucun colis trouvé avec cette référence.');
        }

        // Vérifier l'autorisation
        if ($colis->expediteur_id != $user->id) {
            return redirect()->back()
                ->with('error', 'Vous n\'êtes pas autorisé à suivre ce colis.');
        }

        // 🔍 Récupérer l'historique des statuts avec les bonnes colonnes
        $historique = collect();

        if (method_exists($colis, 'historiques')) {
            $historique = $colis->historiques()
                ->orderBy('created_at', 'asc') // Ordre chronologique
                ->get();
        }

        // 📊 Si l'historique est vide, on crée un historique avec le statut actuel
        if ($historique->isEmpty()) {
            // Créer un historique initial basé sur le statut actuel du colis
            $historique = collect([
                (object) [
                    'date' => $colis->dateCreation ?? now()->toDateString(),
                    'heure' => '00:00:00',
                    'ancien_status' => null,
                    'nouveau_status' => $colis->statuCourant,
                    'commentaire' => 'Colis enregistré par le commerçant',
                    'created_at' => $colis->created_at ?? now()
                ]
            ]);
        }

        // Log pour déboguer
        Log::info('📊 Tracking - Historique récupéré', [
            'reference' => $reference,
            'user_id' => $user->id,
            'nombre_historique' => $historique->count(),
            'premier_statut' => $historique->first() ? $historique->first()->nouveau_status : 'aucun'
        ]);

        // Liste des libellés de statuts
        $statutLibelle = [
            'ENREGISTRE' => 'Enregistré au bureau d\'origine',
            'EN_EXPEDITION' => 'En cours d\'acheminement',
            'ARRIVE_AU_BUREAU_DEST' => 'Arrivé au bureau destinataire',
            'PRET_RETRAIT_BUREAU' => 'Prêt pour retrait au bureau',
            'EN_ATTENTE_LIVRAISON_DOM' => 'En attente de préparation de livraison à domicile',
            'EN_LIVRAISON_DOM' => 'En cours de livraison à domicile',
            'LIVRE_BUREAU' => 'Retiré au guichet',
            'LIVRE_DOMICILE' => 'Livré à domicile',
            'ECHEC_LIVRAISON_DOM' => 'Échec de livraison à domicile',
            'EN_RETOUR_ORIGINE' => 'En cours de retour vers l\'origine',
            'RETOURNE_ORIGINE' => 'Retourné au bureau d\'origine',
            'ANNULE' => 'Annulé',
        ];

        return view('commercant.colis.tracking', compact('colis', 'historique', 'statutLibelle'));

    } catch (\Exception $e) {
        Log::error('❌ Erreur tracking', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'reference' => $request->reference ?? null
        ]);

        return redirect()->back()
            ->with('error', 'Impossible d\'afficher le suivi: ' . $e->getMessage());
    }
}

    /**
     * Calculer le tarif
     */
    private function calculerTarif($poids, $bureauDestId)
    {
        try {
            $tarifDeBase = 1000;
            $tarifParKg = 500;

            $bureauDest = Bureau::find($bureauDestId);

            if ($bureauDest && $bureauDest->zone) {
                $coefficients = [
                    'URBAINE' => 1,
                    'PERIURBAINE' => 1.5,
                    'RURALE' => 2,
                    'REGIONALE' => 2.5,
                ];

                $coefficient = $coefficients[$bureauDest->zone] ?? 1;
                $tarifDeBase *= $coefficient;
            }

            return ceil($tarifDeBase + ($poids * $tarifParKg));

        } catch (\Exception $e) {
            Log::error('Erreur calcul tarif', [
                'message' => $e->getMessage()
            ]);
            return 1000 + ($poids * 500);
        }
    }

    /**
     * 🔧 MÉTHODE DE RÉPARATION - Corriger les colis existants
     */
    public function reparerColis()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json(['error' => 'Non connecté'], 401);
            }

            // Trouver tous les colis qui n'ont pas d'expediteur_id ou qui ont un ID incorrect
            $colisSansExpediteur = coli::whereNull('expediteur_id')->get();
            $colisAvecMauvaisExpediteur = coli::where('expediteur_id', '!=', $user->id)->get();

            $totalCorriges = 0;

            DB::beginTransaction();

            // Corriger les colis sans expediteur
            foreach ($colisSansExpediteur as $colis) {
                $colis->expediteur_id = $user->id;
                $colis->save();
                $totalCorriges++;
                Log::info('✅ Colis corrigé (sans expediteur)', [
                    'colis_id' => $colis->id,
                    'reference' => $colis->reference
                ]);
            }

            // ATTENTION: Ne corrigez pas automatiquement les colis avec un mauvais expediteur
            // car ils appartiennent peut-être à d'autres utilisateurs
            // On les affiche juste pour information

            DB::commit();

            return response()->json([
                'message' => 'Réparation terminée',
                'colis_corriges' => $totalCorriges,
                'colis_avec_autres_expediteurs' => $colisAvecMauvaisExpediteur->map(function($c) {
                    return [
                        'id' => $c->id,
                        'reference' => $c->reference,
                        'expediteur_id' => $c->expediteur_id
                    ];
                })->toArray()
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur réparation', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * 🔍 MÉTHODE DE DIAGNOSTIC
     */
    public function diagnostique()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json(['error' => 'Non connecté'], 401);
            }

            // Tous les colis
            $tousColis = coli::all();

            // Colis de l'utilisateur
            $mesColis = coli::where('expediteur_id', $user->id)->get();

            // Colis sans expediteur
            $sansExpediteur = coli::whereNull('expediteur_id')->get();

            // Répartition par expediteur
            $repartition = coli::select('expediteur_id', DB::raw('count(*) as total'))
                ->groupBy('expediteur_id')
                ->get();

            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'nom' => $user->nom,
                    'email' => $user->email
                ],
                'statistiques' => [
                    'total_colis_db' => $tousColis->count(),
                    'mes_colis' => $mesColis->count(),
                    'sans_expediteur' => $sansExpediteur->count(),
                ],
                'repartition_par_expediteur' => $repartition->toArray(),
                'mes_colis_details' => $mesColis->map(function($c) {
                    return [
                        'id' => $c->id,
                        'reference' => $c->reference,
                        'status' => $c->statuCourant,
                        'montant' => $c->montant,
                        'created_at' => $c->created_at
                    ];
                }),
                'tous_les_colis' => $tousColis->map(function($c) {
                    return [
                        'id' => $c->id,
                        'reference' => $c->reference,
                        'expediteur_id' => $c->expediteur_id,
                        'user_id' => $user->id,
                        'correspond' => $c->expediteur_id == $user->id
                    ];
                })
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur diagnostic', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
 * Annuler un colis
 */
public function annuler($id)
{
    try {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
        }

        // Récupérer le colis
        $colis = coli::where('id', $id)
            ->where('expediteur_id', $user->id)
            ->first();

        if (!$colis) {
            return redirect()->route('commercant.colis.index')
                ->with('error', 'Colis non trouvé ou vous n\'êtes pas autorisé.');
        }

        // Vérifier que le colis peut être annulé
        if (!in_array($colis->statuCourant, ['ENREGISTRE', 'EN_EXPEDITION'])) {
            return redirect()->back()
                ->with('error', 'Ce colis ne peut plus être annulé car il est déjà en cours de traitement.');
        }

        DB::beginTransaction();

        // Rembourser si le paiement a été effectué
        if ($colis->statuPaiement === 'PAYE') {
            $entreprise = $user->entreprise;
            if ($entreprise) {
                // Ajouter une méthode de crédit dans votre modèle Entreprise
                // $entreprise->crediterWallet($colis->montant, 'Remboursement annulation colis ' . $colis->reference);
            }
        }

        $colis->statuCourant = 'ANNULE';
        $colis->save();

        DB::commit();

        Log::info('Colis annulé', [
            'colis_id' => $colis->id,
            'reference' => $colis->reference,
            'user_id' => $user->id
        ]);

        return redirect()->route('commercant.colis.index')
            ->with('success', 'Colis annulé avec succès.');

    } catch (\Exception $e) {
        DB::rollBack();

        Log::error('Erreur annulation colis', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'colis_id' => $id,
            'user_id' => Auth::id()
        ]);

        return redirect()->back()
            ->with('error', 'Erreur lors de l\'annulation du colis: ' . $e->getMessage());
    }
}
}