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
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;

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

    /**
     * Liste des colis pour le bureau de l'agent (envoyés ET reçus)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;
        $bureauId = $bureau?->id;

        if (!$bureauId) {
            return view('agent.colis.index', [
                'hasBureau' => false,
                'colis' => collect(),
                'bureau' => null,
                'colisEnvoyes' => 0,
                'colisRecus' => 0,
            ]);
        }

        // Construction de la requête pour les colis liés au bureau (origine OU destination)
        $query = coli::where('bureau_origine_id', $bureauId)
            ->orWhere('bureau_destinataire_id', $bureauId)
            ->with(['bureauOrigine', 'bureauDestinataire']);

        // Filtre pour les colis à retourner
        if ($request->filter === 'a_retourner') {
            $query->where('statuCourant', 'PRET_RETRAIT_BUREAU')
                ->where('datelimite', '<', now());
        }

        // Filtre pour délai proche
        if ($request->filter === 'delai_proche') {
            $query->where('statuCourant', 'PRET_RETRAIT_BUREAU')
                ->whereBetween('datelimite', [now(), now()->addDays(2)]);
        }

        // Récupérer les colis avec pagination
        $colis = $query->orderBy('dateCreation', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15);

        // Calculer les statistiques séparément
        $colisEnvoyes = coli::where('bureau_origine_id', $bureauId)->count();
        $colisRecus = coli::where('bureau_destinataire_id', $bureauId)->count();

        return view('agent.colis.index', [
            'colis' => $colis,
            'hasBureau' => true,
            'bureau' => $bureau,
            'colisEnvoyes' => $colisEnvoyes,
            'colisRecus' => $colisRecus,
        ]);
    }

    /**
     * Enregistre un nouveau colis en base
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureauOrigine = $agentPost?->bureau;

        if (!$bureauOrigine) {
            return redirect()
                ->route('agent.colis.create')
                ->with('error', 'Aucun bureau n\'est associé à votre compte agent.');
        }

        $data = $request->validate([
            'contenu'                 => ['required', 'string', 'max:255'],
            'poids'                   => ['required', 'numeric', 'min:0.01'],
            'natureColis'             => ['required', 'in:COLIS,COURIER'],
            'modeRetrait'             => ['required', 'in:BUREAU,DOMICILE'],
            'modePaiement'            => ['required', 'in:A_LENVOI,RECEPTION'],
            'bureau_destinataire_id'  => ['required', 'exists:bureaux,id'],
            'destinataire_nom'        => ['required', 'string', 'max:255'],
            'destinataire_prenom'     => ['required', 'string', 'max:255'],
            'destinataire_telephone'  => ['required', 'string', 'max:50'],
            'expediteur_nom'          => ['required', 'string', 'max:255'],
            'expediteur_prenom'       => ['required', 'string', 'max:255'],
            'expediteur_telephone'    => ['required', 'string', 'max:50'],
            'destinataire_type_piece' => ['nullable', 'string', 'max:100'],
            'destinataire_num_piece'  => ['nullable', 'string', 'max:100'],
            'montant'                 => ['required', 'numeric', 'min:0'],
        ]);

        $bureauDest = Bureau::findOrFail($data['bureau_destinataire_id']);

        $montant = $this->calculerPrix(
            $bureauOrigine,
            $bureauDest,
            $data['poids'],
            $data['natureColis']
        );

        $reference = $this->genererReference($bureauOrigine);

        $colis = coli::create([
            'reference'               => $reference,
            'contenu'                 => $data['contenu'],
            'poids'                   => $data['poids'],
            'natureColis'             => $data['natureColis'],
            'statuCourant'            => 'ENREGISTRE',
            'modeRetrait'             => $data['modeRetrait'],
            'dateCreation'            => Carbon::now()->toDateString(),
            'dateArriveDest'          => Carbon::now()->toDateString(),
            'datelimite'              => Carbon::now()->addMinutes(1)->toDateString(),
            'modePaiement'            => $data['modePaiement'],
            'statuPaiement'           => 'NON_PAYE',
            'montant'                 => $montant,
            'bureau_origine_id'       => $bureauOrigine->id,
            'bureau_destinataire_id'  => $bureauDest->id,
            'feuille_route_id'        => null,
            'destinataire_nom'        => $data['destinataire_nom'],
            'destinataire_prenom'     => $data['destinataire_prenom'],
            'destinataire_telephone'  => $data['destinataire_telephone'],
            'destinataire_type_piece' => $data['destinataire_type_piece'] ?? null,
            'destinataire_num_piece'  => $data['destinataire_num_piece'] ?? null,
            'expediteur_nom'          => $data['expediteur_nom'],
            'expediteur_prenom'       => $data['expediteur_prenom'],
            'expediteur_telephone'    => $data['expediteur_telephone'],
            'agent_post_id'           => $agentPost->id,
        ]);

        if ($colis->modePaiement === 'A_LENVOI') {
            paiement::create([
                'coli_id'       => $colis->id,
                'agent_post_id' => $agentPost->id,
                'livreur_id'    => null,
                'montant'       => $colis->montant,
                'moyenPaiement' => 'LIQUIDE',
                'typePaiement'  => 'A_LENVOI',
                'datePaiement'  => now()->toDateString(),
            ]);

            $colis->update(['statuPaiement' => 'PAYE']);
        }

        return redirect()
            ->route('agent.colis.show', $colis)
            ->with('success', "Colis créé avec la référence : {$colis->reference}. Montant à payer : {$colis->montant} F CFA");
    }

    /**
     * Affichage du détail d'un colis avec QR code
     */
    public function show(coli $coli)
    {
        $trackingUrl = route('agent.tracking.rechercher', ['reference' => $coli->reference]);
        $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($trackingUrl);

        return view('agent.colis.show', compact('coli', 'qrCodeUrl'));
    }

    /**
     * Télécharger le QR code du colis
     */
    public function downloadQrCode(coli $coli)
    {
        $trackingUrl = route('agent.tracking.rechercher', ['reference' => $coli->reference]);

        try {
            $qrCode = QrCode::format('png')->size(300)->generate($trackingUrl);
            return Response::make($qrCode, 200, [
                'Content-Type' => 'image/png',
                'Content-Disposition' => 'attachment; filename="qrcode-' . $coli->reference . '.png"'
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Impossible de générer le QR code: ' . $e->getMessage());
        }
    }

    /**
     * Imprimer l'étiquette du colis avec QR code
     */
    public function printLabel(coli $coli)
    {
        $trackingUrl = route('agent.tracking.rechercher', ['reference' => $coli->reference]);

        try {
            $qrCode = base64_encode(QrCode::format('png')->size(150)->generate($trackingUrl));
        } catch (\Exception $e) {
            $qrCode = null;
        }

        return view('agent.colis.print-label', compact('coli', 'qrCode'));
    }

    /**
     * Calcul du montant via AJAX
     */
    public function calculerMontantAjax(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureauOrigine = $agentPost?->bureau;

        if (!$bureauOrigine) {
            return response()->json([
                'success' => false,
                'message' => "Aucun bureau n'est associé à votre compte agent.",
            ], 422);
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
     * Formulaire de recherche pour retrait au bureau
     */
    public function formRechercheRetrait()
    {
        return view('agent.colis.retrait-recherche');
    }

    /**
     * Rechercher un colis pour retrait
     */
    public function rechercherPourRetrait(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'string'],
            'destinataire_num_piece' => ['required', 'string', 'max:100'],
        ]);

        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            return back()->with('error', "Aucun bureau n'est associé à votre compte agent.");
        }

        $colis = coli::where('reference', $data['reference'])
            ->where('bureau_destinataire_id', $bureau->id)
            ->first();

        if (!$colis) {
            return back()->withInput()->with('error', "Aucun colis trouvé avec cette référence pour votre bureau.");
        }

        if (!in_array($colis->statuCourant, ['ARRIVE_AU_BUREAU_DEST', 'PRET_RETRAIT_BUREAU'])) {
            return back()->withInput()->with('error', "Ce colis n'est pas encore disponible au guichet de votre bureau.");
        }

        if (empty($colis->destinataire_num_piece)) {
            return back()->withInput()->with('error', "Aucun numéro de pièce n'est enregistré pour ce colis.");
        }

        if ($colis->destinataire_num_piece !== $data['destinataire_num_piece']) {
            return back()->withInput()->with('error', "Le numéro de pièce présenté ne correspond pas au destinataire.");
        }

        return view('agent.colis.retrait-detail', compact('colis'));
    }

    /**
     * Confirmer le retrait d'un colis au bureau
     */
    public function retirer(Request $request, coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            return back()->with('error', "Vous ne pouvez pas retirer un colis d'un autre bureau.");
        }

        if ($colis->statuCourant === 'LIVRE_BUREAU') {
            return back()->with('error', "Ce colis est déjà marqué comme retiré.");
        }

        if ($colis->modePaiement === 'RECEPTION' && $colis->statuPaiement === 'NON_PAYE') {
            paiement::create([
                'coli_id'       => $colis->id,
                'agent_post_id' => $agentPost->id,
                'livreur_id'    => null,
                'montant'       => $colis->montant,
                'moyenPaiement' => 'LIQUIDE',
                'typePaiement'  => 'A_LA_LIVRAISON',
                'datePaiement'  => now()->toDateString(),
            ]);
            $colis->statuPaiement = 'PAYE';
        }

        $colis->statuCourant = 'LIVRE_BUREAU';
        $colis->dateRetrait = now()->toDateString();
        $colis->save();

        return redirect()
            ->route('agent.colis.show', $colis)
            ->with('success', "Le colis {$colis->reference} a été remis au destinataire.");
    }

    /**
     * Formulaire de calcul de tarif
     */
    public function formCalculTarif()
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            return view('agent.tarif.calcul', [
                'hasBureau'     => false,
                'bureauOrigine' => null,
                'bureaux'       => collect(),
                'montant'       => null,
            ]);
        }

        $bureaux = Bureau::orderBy('nom')->get();

        return view('agent.tarif.calcul', [
            'hasBureau'     => true,
            'bureauOrigine' => $bureau,
            'bureaux'       => $bureaux,
            'montant'       => null,
        ]);
    }

    /**
     * Calculer un tarif simple
     */
    public function calculTarifSimple(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureauOri = $agentPost?->bureau;

        if (!$bureauOri) {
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
            return back()->withInput()->with('error', $e->getMessage());
        }

        $bureaux = Bureau::orderBy('nom')->get();

        return view('agent.tarif.calcul', [
            'hasBureau'     => true,
            'bureauOrigine' => $bureauOri,
            'bureaux'       => $bureaux,
            'montant'       => $montant,
            'inputs'        => $data,
        ]);
    }

    /**
     * Formulaire de tracking
     */
    public function formTracking()
    {
        return view('agent.tracking.form');
    }

    /**
     * Rechercher un colis pour tracking
     */
    public function trackingRechercher(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'string'],
        ]);

        $colis = coli::with(['bureauOrigine', 'bureauDestinataire'])
            ->where('reference', $data['reference'])
            ->first();

        if (!$colis) {
            return back()->withInput()->with('error', "Aucun colis trouvé avec cette référence.");
        }

        return view('agent.tracking.resultat', compact('colis'));
    }

    /**
     * Liste des livraisons à domicile
     */
    public function listeLivraisonsDomicile()
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau) {
            return view('agent.livraison.index', [
                'colis'     => collect(),
                'hasBureau' => false,
            ]);
        }

        $colis = coli::where('bureau_destinataire_id', $bureau->id)
            ->where('modeRetrait', 'DOMICILE')
            ->whereIn('statuCourant', ['ARRIVE_AU_BUREAU_DEST', 'EN_ATTENTE_LIVRAISON_DOM'])
            ->latest()
            ->get();

        return view('agent.livraison.index', [
            'colis'     => $colis,
            'hasBureau' => true,
            'bureau'    => $bureau,
        ]);
    }

    /**
     * Formulaire de préparation de livraison
     */
    public function formPreparationLivraison(coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            return back()->with('error', "Vous ne pouvez pas préparer la livraison de ce colis.");
        }

        if ($colis->modeRetrait !== 'DOMICILE') {
            return back()->with('error', "Ce colis n'est pas prévu pour une livraison à domicile.");
        }

        $livreurs = livreur::with('user')->orderBy('id')->get();
        $vehicules = vehicule::where('actif', true)->orderBy('immatriculation')->get();

        return view('agent.livraison.create', compact('colis', 'livreurs', 'vehicules'));
    }

    /**
     * Enregistrer une préparation de livraison
     */
    public function storePreparationLivraison(Request $request, coli $colis)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        if (!$bureau || $colis->bureau_destinataire_id !== $bureau->id) {
            return back()->with('error', "Vous ne pouvez pas préparer la livraison de ce colis.");
        }

        if ($colis->modeRetrait !== 'DOMICILE') {
            return back()->with('error', "Ce colis n'est pas prévu pour une livraison à domicile.");
        }

        $data = $request->validate([
            'adresse'         => ['required', 'string', 'max:255'],
            'repere'          => ['nullable', 'string', 'max:255'],
            'telephoneClient' => ['required', 'string', 'max:50'],
            'numId'           => ['required', 'string', 'max:100'],
            'date'            => ['required', 'date'],
            'livreur_id'      => ['required', 'exists:livreurs,id'],
            'vehicule_id'     => ['required', 'exists:vehicules,id'],
        ]);

        livraison_domicile::create([
            'adresse'         => $data['adresse'],
            'repere'          => $data['repere'] ?? '',
            'etat'            => 'ASSIGNEE',
            'motifEchec'      => '',
            'telephoneClient' => $data['telephoneClient'],
            'numId'           => $data['numId'],
            'date'            => $data['date'],
            'livreur_id'      => $data['livreur_id'],
            'coli_id'         => $colis->id,
            'vehicule_id'     => $data['vehicule_id'],
        ]);

        $colis->statuCourant = 'EN_LIVRAISON_DOM';
        $colis->save();

        return redirect()
            ->route('agent.colis.show', $colis)
            ->with('success', "La livraison à domicile a été préparée pour le colis {$colis->reference}.");
    }

    /**
     * Calcule le prix d'un colis
     */
    private function calculerPrix(Bureau $origine, Bureau $dest, float $poids, string $natureColis): float
    {
        $zone = $dest->tarifZone;

        if (!$zone) {
            throw new \RuntimeException("Aucune zone tarifaire n'est définie pour le bureau destinataire ({$dest->nom}).");
        }

        $regle = $zone->regles()
            ->where('poidsMin', '<=', $poids)
            ->where('poidsMax', '>=', $poids)
            ->first();

        if (!$regle) {
            throw new \RuntimeException("Aucune règle de tarif pour ce poids de {$poids} kg dans la zone '{$zone->nomZone}'.");
        }

        $prixBase = (float)$regle->prix;
        $coefNature = ($natureColis === 'COURIER') ? 1.25 : 1.0;

        return round($prixBase * $coefNature, 2);
    }

    /**
     * Génère une référence unique pour un colis
     */
    private function genererReference(Bureau $bureau): string
    {
        $codeBureau = $bureau->codeInterne ?? 'XXX';
        $count = coli::where('bureau_origine_id', $bureau->id)->count();
        $numero = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return "YNM-{$codeBureau}-{$numero}";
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
     * Formulaire de modification d'un colis
     */
    public function edit(coli $coli)
    {
        if ($coli->statuCourant !== 'ENREGISTRE') {
            abort(403, "Vous ne pouvez pas modifier un colis qui n'est pas à l'état ENREGISTRE.");
        }

        $bureauId = Auth::user()->agentPost?->bureau_id;
        if ($coli->bureau_origine_id !== $bureauId) {
            abort(403, "Vous ne pouvez pas modifier un colis qui n'appartient pas à votre bureau.");
        }

        $bureaux = Bureau::orderBy('nom')->get();

        return view('agent.colis.edit', compact('coli', 'bureaux'));
    }

    /**
     * Mettre à jour un colis
     */
    public function update(Request $request, coli $coli)
    {
        if ($coli->statuCourant !== 'ENREGISTRE') {
            abort(403, 'Ce colis ne peut plus être modifié.');
        }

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

    /**
     * Supprimer un colis
     */
    public function destroy(coli $coli)
    {
        if ($coli->statuCourant !== 'ENREGISTRE') {
            abort(403, 'Ce colis ne peut plus être supprimé.');
        }

        $bureauId = Auth::user()->agentPost?->bureau_id;
        if ($coli->bureau_origine_id !== $bureauId) {
            abort(403, 'Vous ne pouvez supprimer que les colis de votre bureau.');
        }

        $coli->delete();

        return redirect()
            ->route('agent.colis.index')
            ->with('success', 'Colis supprimé avec succès.');
    }

    /**
     * Marquer un colis comme prêt pour retrait au bureau
     */
    public function mettrePretRetraitMasse(Request $request)
    {
        $user = Auth::user();
        $agentPost = $user->agentPost;
        $bureau = $agentPost?->bureau;

        $count = coli::where('bureau_destinataire_id', $bureau->id)
            ->where('statuCourant', 'ARRIVE_AU_BUREAU_DEST')
            ->update([
                'statuCourant' => 'PRET_RETRAIT_BUREAU',
                'datelimite' => Carbon::now()->addMinutes(1)->toDateString(),
            ]);

        return back()->with('success', "$count colis mis à disposition au guichet.");
    }

    /**
 * Télécharger le reçu du colis en PDF
 */
public function downloadRecu(coli $coli)
{
    $user = Auth::user();
    $agentPost = $user->agentPost;
    $bureau = $agentPost?->bureau;

    // Vérifier que l'agent a accès à ce colis
    if (!$bureau || ($coli->bureau_origine_id !== $bureau->id && $coli->bureau_destinataire_id !== $bureau->id)) {
        abort(403, 'Vous n\'avez pas accès à ce colis.');
    }

    // Générer le QR Code
    $trackingUrl = route('agent.tracking.rechercher', ['reference' => $coli->reference]);
    try {
        $qrCode = base64_encode(QrCode::format('png')->size(150)->generate($trackingUrl));
    } catch (\Exception $e) {
        $qrCode = null;
    }

    // Générer le PDF - AJOUTEZ $qrCode DANS LE compact()
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('agent.colis.recu-pdf', compact('coli', 'bureau', 'qrCode'));

    // Télécharger le PDF
    return $pdf->download('recu-colis-' . $coli->reference . '.pdf');
}

}
