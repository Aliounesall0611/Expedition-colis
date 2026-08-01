<?php

use App\Http\Controllers\Agent\ColisController;
use App\Http\Controllers\Agent\ProfilController as AgentProfilController;
use App\Http\Controllers\Agent\ReceptionFeuilleRouteController;
use App\Http\Controllers\DirecteurDashboardController;
use App\Http\Controllers\AgentDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LivreurDashboardController;
use App\Http\Controllers\BureauController;
use App\Http\Controllers\Directeur\TarifController;
use App\Http\Controllers\Directeur\AgentController;
use App\Http\Controllers\Directeur\BureauController as DirecteurBureauController;
use App\Http\Controllers\Directeur\ConvoyeurController;
use App\Http\Controllers\Directeur\LivreurController;
use App\Http\Controllers\Directeur\ProfilController;
use App\Http\Controllers\Directeur\RegleTarifController;
use App\Http\Controllers\Directeur\StatistiqueController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agent\AgentFeuilleRouteController;
use App\Http\Controllers\Agent\ColisEchecController;
use App\Http\Controllers\Agent\LivraisonAffectationController;
use App\Http\Controllers\Agent\NotificationController;
use App\Http\Controllers\Convoyeur\ConvoyeurFeuilleController;
use App\Http\Controllers\Convoyeur\ProfilController as ConvoyeurProfilController;
use App\Http\Controllers\ConvoyeurDashboardController as ControllersConvoyeurDashboardController;
use App\Http\Controllers\Directeur\ConvoyeurFeuilleRouteController;
use App\Http\Controllers\Livreur\LivreurLivraisonController;
use App\Http\Controllers\Livreur\LivreurProfilController;
use App\Http\Controllers\Convoyeur\ConvoyeurDashboardController;
use App\Http\Controllers\Directeur\IncidentController;
use App\Http\Controllers\PublicTarifController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\Directeur\HistoriqueStatutController;
use App\Http\Controllers\Directeur\GestionCommercantController;
use App\Http\Controllers\Directeur\GestionAbonnementController;
use App\Http\Controllers\Directeur\GestionSacsController;
use App\Http\Controllers\Directeur\GestionTransactionController;
use App\Http\Middleware\VerifyCsrfToken;

/*
|--------------------------------------------------------------------------
| TEST ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/test-mail', function () {
    try {
        \Illuminate\Support\Facades\Mail::raw('Test de mon email avec driver LOG', function ($message) {
            $message->to('test@example.com')
                    ->subject('Test Email - ' . now());
        });
        return '✅ Email enregistré dans le log !';
    } catch (\Exception $e) {
        return '❌ Erreur : ' . $e->getMessage();
    }
});

/*
|--------------------------------------------------------------------------
| ROUTES PUBLIQUES
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicTrackingController::class, 'searchForm'])->name('home');

// Authentification
Route::get('/login', [LoginController::class, 'showloginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Mot de passe oublié
Route::get('/mot-de-passe-oublie', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');
Route::post('/mot-de-passe-oublie', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');
Route::get('/reinitialiser-mot-de-passe/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/reinitialiser-mot-de-passe', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
    ->name('password.update');

// Tracking public
Route::get('/suivi', [PublicTrackingController::class, 'searchForm'])->name('public.tracking.search');
Route::post('/suivi', [PublicTrackingController::class, 'search'])->name('public.tracking.search.post');
Route::get('/suivi/rechercher', [PublicTrackingController::class, 'rechercherAjax'])->name('public.tracking.rechercher');

// Tarif public
Route::post('/tarif/calculer', [PublicTarifController::class, 'calculer'])->name('public.tarif.calculer');
Route::get('/tarif', [PublicTarifController::class, 'index'])->name('public.tarif.index');

/*
|--------------------------------------------------------------------------
| Webhooks pour les paiements (SANS CSRF)
|--------------------------------------------------------------------------
*/
Route::withoutMiddleware([VerifyCsrfToken::class])
    ->prefix('webhook')
    ->name('webhook.')
   //  ->middleware('api') // ← Utiliser le middleware API
    ->group(function () {
        Route::post('/orange-money', [App\Http\Controllers\WebhookController::class, 'orangeMoney'])
            ->name('orange-money');

        Route::post('/wave', [App\Http\Controllers\WebhookController::class, 'wave'])
            ->name('wave');
    });

/*
|--------------------------------------------------------------------------
| ROUTES DE TEST (SANS CSRF) - UNIQUEMENT EN DEVELOPPEMENT
|--------------------------------------------------------------------------
*/
Route::withoutMiddleware([VerifyCsrfToken::class])
    ->prefix('test')
    ->name('test.')
   // ->middleware('api')
    ->group(function () {
        Route::get('/orange-money', [App\Http\Controllers\TestPaymentController::class, 'testOrangeMoney'])
            ->name('orange-money');

        Route::get('/wave', [App\Http\Controllers\TestPaymentController::class, 'testWave'])
            ->name('wave');

        Route::post('/simulate/orange', [App\Http\Controllers\TestPaymentController::class, 'simulateOrangeWebhook'])
            ->name('simulate.orange');

        Route::post('/simulate/wave', [App\Http\Controllers\TestPaymentController::class, 'simulateWaveWebhook'])
            ->name('simulate.wave');

        Route::get('/transaction/{reference}', [App\Http\Controllers\TestPaymentController::class, 'verifierTransaction'])
            ->name('transaction');
    });

/*
|--------------------------------------------------------------------------
| ROUTES DU DIRECTEUR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth-home', 'role:DIRECTEUR', 'no-cache'])
    ->prefix('directeur')
    ->name('directeur.')
    ->group(function () {

        // Tableau de bord
        Route::get('/', [StatistiqueController::class, 'index'])->name('dashboard');
        Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('statistiques.index');

        // Gestion des Bureaux
        Route::resource('bureaux', DirecteurBureauController::class)
            ->parameters(['bureaux' => 'bureau'])
            ->except(['show']);
        Route::get('bureaux/{bureau}', [DirecteurBureauController::class, 'show'])->name('bureaux.show');

        // Gestion des Agents
        Route::resource('agents', AgentController::class);
        Route::get('agents/affectation', [AgentController::class, 'affectation'])->name('agents.affectation');

        // Gestion des Convoyeurs
        Route::resource('convoyeurs', ConvoyeurController::class);
        Route::get('feuilles-route/create', [ConvoyeurController::class, 'createFeuilleRoute'])->name('feuilles-route.create');
        Route::get('/feuilles/a-affecter', [ConvoyeurFeuilleRouteController::class, 'index'])->name('feuilles.affectation.index');
        Route::get('/feuilles/{feuille}/affecter', [ConvoyeurFeuilleRouteController::class, 'edit'])->name('feuilles.affectation.edit');
        Route::put('/feuilles/{feuille}/affecter', [ConvoyeurFeuilleRouteController::class, 'update'])->name('feuilles.affectation.update');

        // Gestion des Livreurs
        Route::resource('livreur', LivreurController::class);

        // Gestion des tarifs
        Route::resource('tarifs', TarifController::class)
            ->names('tarifs')
            ->parameters(['tarifs' => 'tarif_zone']);

        // Gestion des règles de tarifs
        Route::get('regles', [RegleTarifController::class, 'index'])->name('regles.index');
        Route::prefix('tarifs')->name('tarifs.')->group(function () {
            Route::get('{tarif_zone}/regles/create', [RegleTarifController::class, 'create'])->name('regles.create');
            Route::post('{tarif_zone}/regles', [RegleTarifController::class, 'store'])->name('regles.store');
        });
        Route::get('regles/{regle_tarif}/edit', [RegleTarifController::class, 'edit'])->name('regles.edit');
        Route::put('regles/{regle_tarif}', [RegleTarifController::class, 'update'])->name('regles.update');
        Route::delete('regles/{regle_tarif}', [RegleTarifController::class, 'destroy'])->name('regles.destroy');

        // Incidents
        Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
        Route::get('/incidents/{incident}', [IncidentController::class, 'show'])->name('incidents.show');
        Route::put('/incidents/{incident}/traiter', [IncidentController::class, 'traiter'])->name('incidents.traiter');
        Route::put('/incidents/{incident}/resoudre', [IncidentController::class, 'resoudre'])->name('incidents.resoudre');
        Route::get('/incidents/export', [IncidentController::class, 'export'])->name('incidents.export');
        Route::get('/incidents/statistiques', [IncidentController::class, 'statistiques'])->name('incidents.statistiques');

        // Historique des statuts
        Route::get('/historique-statuts', [HistoriqueStatutController::class, 'index'])->name('historique-statuts.index');
        Route::get('/historique-statuts/{id}', [HistoriqueStatutController::class, 'show'])->name('historique-statuts.show');

        // Profil du directeur
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

        // Gestion des commerçants
        Route::prefix('commercants')->name('commercants.')->group(function () {
            Route::get('/', [GestionCommercantController::class, 'dashboard'])->name('dashboard');
            Route::get('/liste', [GestionCommercantController::class, 'index'])->name('index');
            Route::get('/{id}', [GestionCommercantController::class, 'show'])->name('show');
            Route::post('/{id}/toggle-status', [GestionCommercantController::class, 'toggleStatus'])->name('toggle-status');
            Route::get('/export', [GestionCommercantController::class, 'export'])->name('export');
        });

        // Gestion des abonnements
        Route::prefix('abonnements')->name('abonnements.')->group(function () {
            Route::get('/', [GestionAbonnementController::class, 'index'])->name('index');
            Route::get('/create', [GestionAbonnementController::class, 'create'])->name('create');
            Route::post('/', [GestionAbonnementController::class, 'store'])->name('store');
            Route::get('/{id}', [GestionAbonnementController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [GestionAbonnementController::class, 'edit'])->name('edit');
            Route::put('/{id}', [GestionAbonnementController::class, 'update'])->name('update');
            Route::delete('/{id}', [GestionAbonnementController::class, 'destroy'])->name('destroy');
        });

        // Gestion des transactions
        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [GestionTransactionController::class, 'index'])->name('index');
            Route::get('/statistiques', [GestionTransactionController::class, 'statistiques'])->name('statistiques');
            Route::get('/{id}', [GestionTransactionController::class, 'show'])->name('show');
            Route::put('/{id}/status', [GestionTransactionController::class, 'updateStatus'])->name('update-status');
            Route::delete('/{id}', [GestionTransactionController::class, 'destroy'])->name('destroy');
            Route::get('/export', [GestionTransactionController::class, 'export'])->name('export');
        });

        //Gestion des sacs de colis pour un commercant
        Route::prefix('sacs')->name('sacs.')->group(function () {
    Route::get('/', [GestionSacsController::class, 'index'])->name('index');
    Route::get('/create', [GestionSacsController::class, 'create'])->name('create');
    Route::post('/', [GestionSacsController::class, 'store'])->name('store');
    Route::get('/{sac}', [GestionSacsController::class, 'show'])->name('show');
    Route::post('/{sac}/affecter-convoyeur', [GestionSacsController::class, 'affecterConvoyeur'])->name('affecter-convoyeur');
    Route::get('/colis-disponibles', [GestionSacsController::class, 'getColisDisponibles'])->name('colis-disponibles');
});
    });

/*
|--------------------------------------------------------------------------
| ROUTES DE L'AGENT
|--------------------------------------------------------------------------
*/
Route::middleware(['auth-home', 'role:AGENT_POSTE', 'no-cache'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {

        // Tableau de bord & Profil
        Route::get('/dashboard', [AgentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [AgentProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [AgentProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/password', [AgentProfilController::class, 'updatePassword'])->name('profil.password.update');

        // Gestion des feuilles de route
        Route::get('/feuilles/reception', [ReceptionFeuilleRouteController::class, 'create'])->name('feuilles.reception.form');
        Route::post('/feuilles/reception', [ReceptionFeuilleRouteController::class, 'store'])->name('feuilles.reception.store');
        Route::get('/feuilles/create', [AgentFeuilleRouteController::class, 'create'])->name('feuilles.create');
        Route::post('/feuilles', [AgentFeuilleRouteController::class, 'store'])->name('feuilles.store');
        Route::get('/feuilles/mes-sacs', [AgentFeuilleRouteController::class, 'index'])->name('feuilles.index');

        // Gestion des tarifs
        Route::get('/tarif/calcul', [ColisController::class, 'formCalculTarif'])->name('tarif.calcul.form');
        Route::post('/tarif/calcul', [ColisController::class, 'calculTarifSimple'])->name('tarif.calcul');
        Route::post('/colis/calcule-montant', [ColisController::class, 'calculerMontantAjax'])->name('colis.calcule-montant');

        // Tracking
        Route::get('/tracking', [ColisController::class, 'formTracking'])->name('tracking.form');
        Route::post('/tracking/rechercher', [ColisController::class, 'trackingRechercher'])->name('tracking.rechercher');

        // Retrait au guichet
        Route::get('/colis/retrait', [ColisController::class, 'formRechercheRetrait'])->name('colis.retrait.form');
        Route::post('/colis/retrait/rechercher', [ColisController::class, 'rechercherPourRetrait'])->name('colis.retrait.rechercher');
        Route::post('/colis/{colis}/retirer', [ColisController::class, 'retirer'])->name('colis.retirer');

        // QR Code & Labels
        Route::get('/colis/{coli}/download-qrcode', [ColisController::class, 'downloadQrCode'])->name('colis.download-qrcode');
        Route::get('/colis/{coli}/print-label', [ColisController::class, 'printLabel'])->name('colis.print-label');

        // Livraisons à domicile
        Route::get('/colis/livraison', [ColisController::class, 'listeLivraisonsDomicile'])->name('colis.livraison.index');
        Route::get('/colis/{colis}/livraison/create', [ColisController::class, 'formPreparationLivraison'])->name('colis.livraison.create');
        Route::post('/colis/{colis}/livraison', [ColisController::class, 'storePreparationLivraison'])->name('colis.livraison.store');
        Route::get('/livraisons/a-affecter', [LivraisonAffectationController::class, 'index'])->name('livraisons.a_affecter');
        Route::post('/livraisons/{livraison}/affecter', [LivraisonAffectationController::class, 'affecter'])->name('livraisons.affecter');

        // Échecs de livraison
        Route::get('/colis/echecs-domicile', [ColisEchecController::class, 'index'])->name('colis.echecs_domicile');
        Route::post('/colis/{colis}/pret-retrait', [ColisEchecController::class, 'marquerPretRetrait'])->name('colis.marquer_pret_retrait');
        Route::post('/colis/{colis}/retour-origine', [ColisEchecController::class, 'marquerRetourOrigine'])->name('colis.marquer_retour_origine');
        Route::post('/colis/{colis}/reprogrammer-livraison', [ColisEchecController::class, 'reprogrammerLivraisonDomicile'])->name('colis.reprogrammer_livraison');
        Route::get('/colis/{coli}/download-recu', [ColisController::class, 'downloadRecu'])->name('colis.download-recu');

        // Retours de colis
        Route::get('/retours', [ColisEchecController::class, 'listeRetours'])->name('retours.liste');
        Route::get('/retours/recus', [ColisEchecController::class, 'retoursRecus'])->name('retours.recus');
        Route::get('/colis/{colis}/initier-retour', [ColisEchecController::class, 'formInitierRetour'])->name('retours.initier.form');
        Route::post('/colis/{colis}/initier-retour', [ColisEchecController::class, 'initierRetour'])->name('retours.initier');
        Route::post('/colis/{colis}/retourne-origine', [ColisEchecController::class, 'marquerRetourneOrigine'])->name('retours.retourne');
        Route::post('/colis/{colis}/confirmer-reception-retour', [ReceptionFeuilleRouteController::class, 'confirmerReceptionRetour'])->name('colis.confirmer-reception-retour');
        Route::post('/colis/mettre-pret-retrait-masse', [ColisController::class, 'mettrePretRetraitMasse'])->name('colis.mettre-pret-retrait-masse');

        // Notifications de l'agent
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [NotificationController::class, 'index'])->name('index');
            Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
            Route::put('/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('mark-read');
            Route::get('/count-unread', [NotificationController::class, 'getUnreadCount'])->name('count-unread');
            Route::get('/latest/{limit?}', [NotificationController::class, 'getLatest'])->name('latest');
        });

        // Ressource colis
        Route::resource('colis', ColisController::class);
    });

/*
|--------------------------------------------------------------------------
| ROUTES DU CONVOYEUR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth-home', 'role:CONVOYEUR', 'no-cache'])
    ->prefix('convoyeur')
    ->name('convoyeur.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', ConvoyeurDashboardController::class)->name('dashboard');

        // Feuilles de route
        Route::get('/feuilles', [ConvoyeurFeuilleController::class, 'index'])->name('feuilles.index');
        Route::get('/feuilles/{feuille}', [ConvoyeurFeuilleController::class, 'show'])->name('feuilles.show');
        Route::get('/feuilles/{feuille}/download', [ConvoyeurFeuilleController::class, 'download'])->name('feuilles.download');
        Route::post('/feuilles/{feuille}/demarrer', [ConvoyeurFeuilleController::class, 'demarrer'])->name('feuilles.demarrer');
        Route::post('/feuilles/{feuille}/terminer', [ConvoyeurFeuilleController::class, 'terminer'])->name('feuilles.terminer');
        Route::post('/feuilles/{feuille}/signaler-incident', [ConvoyeurFeuilleController::class, 'signalerIncident'])->name('feuilles.signaler-incident');

        // Incidents
        Route::get('/incidents', [App\Http\Controllers\Convoyeur\IncidentController::class, 'index'])->name('incidents.index');
        Route::get('/incidents/{incident}', [App\Http\Controllers\Convoyeur\IncidentController::class, 'show'])->name('incidents.show');
        Route::get('/feuilles/{feuille}/incidents', [App\Http\Controllers\Convoyeur\IncidentController::class, 'feuilleIncidents'])->name('feuilles.incidents');

        // Profil
        Route::get('/profil', [ConvoyeurProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ConvoyeurProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/password', [ConvoyeurProfilController::class, 'updatePassword'])->name('profil.password.update');
    });

/*
|--------------------------------------------------------------------------
| ROUTES DU LIVREUR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth-home', 'role:LIVREUR', 'no-cache'])
    ->prefix('livreur')
    ->name('livreur.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [LivreurLivraisonController::class, 'dashboard'])->name('dashboard');
        Route::get('/statistiques', [LivreurLivraisonController::class, 'statistiques'])->name('statistiques');

        // Livraisons
        Route::get('/livraisons/du-jour', [LivreurLivraisonController::class, 'duJour'])->name('livraisons.du_jour');
        Route::get('/livraisons/en-cours', [LivreurLivraisonController::class, 'enCours'])->name('livraisons.en_cours');
        Route::get('/livraisons/historique', [LivreurLivraisonController::class, 'historique'])->name('livraisons.historique');
        Route::get('/livraisons/{livraison}', [LivreurLivraisonController::class, 'show'])->name('livraisons.show');
        Route::post('/livraisons/{livraison}/livree', [LivreurLivraisonController::class, 'marquerLivree'])->name('livraisons.livree');
        Route::post('/livraisons/{livraison}/echec', [LivreurLivraisonController::class, 'marquerEchec'])->name('livraisons.echec');

        // Recherche de colis
        Route::get('/colis/recherche', [LivreurLivraisonController::class, 'formRecherche'])->name('colis.recherche');
        Route::get('/colis/resultats', [LivreurLivraisonController::class, 'rechercher'])->name('colis.rechercher');

        // Profil
        Route::get('/profil', [LivreurProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [LivreurProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/password', [LivreurProfilController::class, 'updatePassword'])->name('profil.password.update');
    });

/*
|--------------------------------------------------------------------------
| ROUTES DU COMMERCANT
|--------------------------------------------------------------------------
*/

// Routes publiques du commerçant (non authentifiées)
Route::middleware(['guest'])->group(function () {
    Route::get('/commercant/inscription', [App\Http\Controllers\Commercant\AuthController::class, 'showRegisterForm'])
        ->name('commercant.register');
    Route::post('/commercant/inscription', [App\Http\Controllers\Commercant\AuthController::class, 'register'])
        ->name('commercant.register.post');
    Route::get('/commercant/connexion', [App\Http\Controllers\Commercant\AuthController::class, 'showLoginForm'])
        ->name('commercant.login');
    Route::post('/commercant/connexion', [App\Http\Controllers\Commercant\AuthController::class, 'login'])
        ->name('commercant.login.post');
});

// Routes protégées du commerçant (authentifiées)
Route::middleware(['auth-home', 'role:COMMERCANT', 'no-cache'])
    ->prefix('commercant')
    ->name('commercant.')
    ->group(function () {

        // Authentification
        Route::post('/deconnexion', [App\Http\Controllers\Commercant\AuthController::class, 'logout'])
            ->name('logout');

        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\Commercant\DashboardController::class, 'index'])
            ->name('dashboard');

        // Gestion des colis
        Route::resource('colis', App\Http\Controllers\Commercant\ColisController::class)
            ->except(['edit', 'update', 'destroy']);
        Route::get('/colis/tracking/{reference}', [App\Http\Controllers\Commercant\ColisController::class, 'tracking'])
            ->name('colis.tracking');
        Route::get('/colis/diagnostique', [App\Http\Controllers\Commercant\ColisController::class, 'diagnostique'])
    ->name('colis.diagnostique');
         Route::delete('/colis/{id}/annuler', [App\Http\Controllers\Commercant\ColisController::class, 'annuler'])
    ->name('colis.annuler');

Route::get('/colis/reparer', [App\Http\Controllers\Commercant\ColisController::class, 'reparerColis'])
    ->name('colis.reparer');

    // Gestion des sacs
Route::prefix('sacs')->name('sacs.')->group(function () {
    Route::get('/', [App\Http\Controllers\Commercant\SacController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\Commercant\SacController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Commercant\SacController::class, 'store'])->name('store');
    Route::get('/{sac}', [App\Http\Controllers\Commercant\SacController::class, 'show'])->name('show');
    Route::get('/colis-disponibles', [App\Http\Controllers\Commercant\SacController::class, 'getColisDisponibles'])->name('colis-disponibles');
});

        // Wallet
        Route::get('/wallet', [App\Http\Controllers\Commercant\WalletController::class, 'index'])
            ->name('wallet.index');
        Route::get('/wallet/recharger', [App\Http\Controllers\Commercant\WalletController::class, 'showRechargeForm'])
            ->name('wallet.recharge.form');
        Route::post('/wallet/recharger', [App\Http\Controllers\Commercant\WalletController::class, 'recharger'])
            ->name('wallet.recharge');
        Route::get('/wallet/historique', [App\Http\Controllers\Commercant\WalletController::class, 'historique'])
            ->name('wallet.historique');

        // Abonnements Premium
        Route::get('/abonnements/offres', [App\Http\Controllers\Commercant\AbonnementController::class, 'offres'])
            ->name('abonnement.offres');
        Route::post('/abonnements/souscrire', [App\Http\Controllers\Commercant\AbonnementController::class, 'souscrire'])
            ->name('abonnement.souscrire');
        Route::get('/abonnements/historique', [App\Http\Controllers\Commercant\AbonnementController::class, 'historique'])
            ->name('abonnement.historique');

        // Profil
        Route::get('/profil', [App\Http\Controllers\Commercant\ProfilController::class, 'edit'])
            ->name('profil.edit');
        Route::put('/profil', [App\Http\Controllers\Commercant\ProfilController::class, 'update'])
            ->name('profil.update');
        Route::put('/profil/password', [App\Http\Controllers\Commercant\ProfilController::class, 'updatePassword'])
            ->name('profil.password.update');
        Route::put('/profil/entreprise', [App\Http\Controllers\Commercant\ProfilController::class, 'updateEntreprise'])
            ->name('profil.entreprise.update');

        // ==============================================
        // NOTIFICATIONS DU COMMERCANT
        // ==============================================
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [App\Http\Controllers\Commercant\NotificationController::class, 'index'])
                ->name('index');

            Route::post('/mark-all-read', [App\Http\Controllers\Commercant\NotificationController::class, 'markAllAsRead'])
                ->name('mark-all-read');

            Route::put('/{id}/mark-read', [App\Http\Controllers\Commercant\NotificationController::class, 'markAsRead'])
                ->name('mark-read');

            Route::get('/count-unread', [App\Http\Controllers\Commercant\NotificationController::class, 'getUnreadCount'])
                ->name('count-unread');

            Route::get('/latest/{limit?}', [App\Http\Controllers\Commercant\NotificationController::class, 'getLatest'])
                ->name('latest');
        });

        // ==============================================
        // EXPORTS (RÉSERVÉ AUX COMPTES PREMIUM)
        // ==============================================
        Route::prefix('exports')->name('exports.')->middleware(['premium'])->group(function () {
            // Export Colis
            Route::get('/colis/excel', [App\Http\Controllers\Commercant\ExportController::class, 'exportColisExcel'])
                ->name('colis.excel');
            Route::get('/colis/csv', [App\Http\Controllers\Commercant\ExportController::class, 'exportColisCsv'])
                ->name('colis.csv');
            Route::get('/colis/html', [App\Http\Controllers\Commercant\ExportController::class, 'exportColisHtml'])
                ->name('colis.html');

            // Export Transactions
            Route::get('/transactions/excel', [App\Http\Controllers\Commercant\ExportController::class, 'exportTransactionsExcel'])
                ->name('transactions.excel');
            Route::get('/transactions/csv', [App\Http\Controllers\Commercant\ExportController::class, 'exportTransactionsCsv'])
                ->name('transactions.csv');
        });
    });