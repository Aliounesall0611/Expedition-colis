<?php
// app/Http/Controllers/Directeur/GestionAbonnementController.php

namespace App\Http\Controllers\Directeur;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class GestionAbonnementController extends Controller
{
    /**
     * Liste des abonnements
     */
    public function index(Request $request)
    {
        $query = Abonnement::with(['entreprise.gerant']);

        // Filtres
        if ($request->has('statut') && $request->statut) {
            switch ($request->statut) {
                case 'actif':
                    $query->where('statut_paiement', 'paye')
                          ->where('date_fin', '>', now());
                    break;
                case 'en_attente':
                    $query->where('statut_paiement', 'en_attente');
                    break;
                case 'expire':
                    $query->where('statut_paiement', 'paye')
                          ->where('date_fin', '<', now());
                    break;
                case 'annule':
                    $query->where('statut_paiement', 'annule');
                    break;
            }
        }

        if ($request->has('forfait') && $request->forfait) {
            $query->where('forfait', $request->forfait);
        }

        if ($request->has('recherche') && $request->recherche) {
            $query->whereHas('entreprise', function($q) use ($request) {
                $q->where('nom_commercial', 'like', '%' . $request->recherche . '%')
                  ->orWhere('email_pro', 'like', '%' . $request->recherche . '%');
            });
        }

        $abonnements = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistiques
        $stats = [
            'actifs' => Abonnement::where('statut_paiement', 'paye')
                ->where('date_fin', '>', now())->count(),
            'en_attente' => Abonnement::where('statut_paiement', 'en_attente')->count(),
            'expires' => Abonnement::where('statut_paiement', 'paye')
                ->where('date_fin', '<', now())->count(),
            'ca_mensuel' => Abonnement::where('statut_paiement', 'paye')
                ->where('date_debut', '>=', now()->startOfMonth())
                ->sum('montant_ttc'),
        ];

        return view('directeur.abonnements.index', compact('abonnements', 'stats'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $entreprises = Entreprise::whereIn('statut_compte', ['gratuit', 'premium_essai', 'premium_actif'])
            ->with('gerant')
            ->orderBy('nom_commercial')
            ->get();

        return view('directeur.abonnements.create', compact('entreprises'));
    }

    /**
     * Créer un abonnement
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'entreprise_id' => 'required|exists:entreprises,id',
            'forfait' => 'required|in:standard,business,enterprise',
            'type' => 'required|in:mensuel,trimestriel,semestriel,annuel',
            'date_debut' => 'required|date',
            'moyen_paiement' => 'required|in:wallet,orange_money,wave,virement',
            'statut_paiement' => 'required|in:paye,en_attente',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $entreprise = Entreprise::findOrFail($request->entreprise_id);

        // Calcul des prix
        $tarifs = [
            'standard' => ['mensuel' => 15000, 'trimestriel' => 42000, 'semestriel' => 78000, 'annuel' => 150000],
            'business' => ['mensuel' => 35000, 'trimestriel' => 95000, 'semestriel' => 175000, 'annuel' => 350000],
            'enterprise' => ['mensuel' => 75000, 'trimestriel' => 195000, 'semestriel' => 360000, 'annuel' => 750000],
        ];

        $montantHT = $tarifs[$request->forfait][$request->type];
        $tva = 18;
        $montantTTC = $montantHT + ($montantHT * $tva / 100);

        // Déterminer la date de fin
        $duree = ['mensuel' => 1, 'trimestriel' => 3, 'semestriel' => 6, 'annuel' => 12];
        $dateDebut = \Carbon\Carbon::parse($request->date_debut);
        $dateFin = $dateDebut->copy()->addMonths($duree[$request->type]);

        DB::transaction(function() use ($request, $entreprise, $montantHT, $montantTTC, $tva, $dateDebut, $dateFin) {
            // Créer l'abonnement
            $abonnement = Abonnement::create([
                'entreprise_id' => $request->entreprise_id,
                'type' => $request->type,
                'forfait' => $request->forfait,
                'montant_ht' => $montantHT,
                'montant_ttc' => $montantTTC,
                'tva' => $tva,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'statut_paiement' => $request->statut_paiement,
                'moyen_paiement' => $request->moyen_paiement,
                'reference_paiement' => 'ADMIN-' . strtoupper(uniqid()),
            ]);

            // Si le paiement est validé, mettre à jour le statut de l'entreprise
            if ($request->statut_paiement === 'paye') {
                // Si le paiement se fait via le wallet
                if ($request->moyen_paiement === 'wallet') {
                    if ($entreprise->wallet_balance < $montantTTC) {
                        throw new \Exception('Solde wallet insuffisant.');
                    }
                    $entreprise->debiterWallet($montantTTC, 'Abonnement ' . $request->forfait . ' (' . $request->type . ') - Admin');
                }

                $entreprise->statut_compte = 'premium_actif';
                $entreprise->premium_debut_at = $dateDebut;
                $entreprise->premium_expire_at = $dateFin;
                $entreprise->save();
            }
        });

        return redirect()->route('directeur.abonnements.index')
            ->with('success', 'Abonnement créé avec succès.');
    }

    /**
     * Détail d'un abonnement
     */
    public function show($id)
    {
        $abonnement = Abonnement::with(['entreprise.gerant'])->findOrFail($id);
        return view('directeur.abonnements.show', compact('abonnement'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit($id)
    {
        $abonnement = Abonnement::findOrFail($id);
        $entreprises = Entreprise::with('gerant')->orderBy('nom_commercial')->get();

        return view('directeur.abonnements.edit', compact('abonnement', 'entreprises'));
    }

    /**
     * Mettre à jour un abonnement
     */
    public function update(Request $request, $id)
    {
        $abonnement = Abonnement::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'forfait' => 'required|in:standard,business,enterprise',
            'type' => 'required|in:mensuel,trimestriel,semestriel,annuel',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut_paiement' => 'required|in:paye,en_attente,annule',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $abonnement->update([
            'forfait' => $request->forfait,
            'type' => $request->type,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'statut_paiement' => $request->statut_paiement,
        ]);

        // Mettre à jour le statut de l'entreprise si l'abonnement est payé
        if ($request->statut_paiement === 'paye') {
            $entreprise = $abonnement->entreprise;
            $entreprise->statut_compte = 'premium_actif';
            $entreprise->premium_debut_at = $request->date_debut;
            $entreprise->premium_expire_at = $request->date_fin;
            $entreprise->save();
        }

        return redirect()->route('directeur.abonnements.show', $abonnement)
            ->with('success', 'Abonnement mis à jour avec succès.');
    }

    /**
     * Supprimer un abonnement
     */
    public function destroy($id)
    {
        $abonnement = Abonnement::findOrFail($id);
        $nom = $abonnement->entreprise->nom_commercial;

        $abonnement->delete();

        return redirect()->route('directeur.abonnements.index')
            ->with('success', "Abonnement de '$nom' supprimé avec succès.");
    }
}