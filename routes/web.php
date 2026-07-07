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

//test de mot de passe oublier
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
| Routes publiques
|--------------------------------------------------------------------------
*/
//Accueil
Route::get('/', [PublicTrackingController::class, 'searchForm'])->name('home');
//login
Route::get('/login',[LoginController::class,'showloginForm'])->name('login');
Route::post('/login',[LoginController::class,'login'])->name('login.post');
Route::get('/logout',[LoginController::class,'logout'])->name('logout');

// Routes publiques pour le tracking
Route::get('/suivi', [PublicTrackingController::class, 'searchForm'])->name('public.tracking.search');
Route::post('/suivi', [PublicTrackingController::class, 'search'])->name('public.tracking.search.post');
Route::get('/suivi/rechercher', [PublicTrackingController::class, 'rechercherAjax'])->name('public.tracking.rechercher'); // plus spécifique d'abord
//Route::get('/suivi/{reference}', [PublicTrackingController::class, 'show'])->name('public.tracking.show');
// Route publique pour le calcul de tarif
Route::post('/tarif/calculer', [PublicTarifController::class, 'calculer'])->name('public.tarif.calculer');
Route::get('/tarif', [PublicTarifController::class, 'index'])->name('public.tarif.index');

// Routes pour le mot de passe oublié (publiques)
Route::get('/mot-de-passe-oublie', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');
Route::post('/mot-de-passe-oublie', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');
Route::get('/reinitialiser-mot-de-passe/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/reinitialiser-mot-de-passe', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
    ->name('password.update');


/*
    Les routes reserves au DIRECTEUR
    ->Connecter en tant que auth
    ->Avoir un role de DIRECTEUR
    ->Avoir une URL qui commence par /directeur/..
    ->Avoir un nom qui commence par directeur.
*/
/*
    Les routes réservées au DIRECTEUR
*/
Route::middleware(['auth-home','role:DIRECTEUR','no-cache'])
    ->prefix('directeur')
    ->name('directeur.')
    ->group(function () {

        // Tableau de bord du directeur
        Route::get('/', [StatistiqueController::class,'index'])
            ->name('dashboard');
        Route::get('/statistiques', [StatistiqueController::class,'index'])
            ->name('statistiques.index');


        /*
         * Gestion des Bureaux
         */
        Route::resource('bureaux', DirecteurBureauController::class)
            ->parameters(['bureaux' => 'bureau'])
            ->except(['show']);
        /* Route show ajoutée à la main */
        Route::get('bureaux/{bureau}', [DirecteurBureauController::class, 'show'])
             ->name('bureaux.show');

        /*
         * Gestion des Agents
         */
        Route::resource('agents', AgentController::class);

        // Affecter un agent
        Route::get('agents/affectation', [AgentController::class, 'affectation'])
            ->name('agents.affectation');

        /*
         * Gestion des Convoyeurs
         */
        Route::resource('convoyeurs', ConvoyeurController::class);

        // Création feuille de route
        Route::get('feuilles-route/create', [ConvoyeurController::class, 'createFeuilleRoute'])
            ->name('feuilles-route.create');

        // Feuilles de route à affecter à un convoyeur
        Route::get('/feuilles/a-affecter', [ConvoyeurFeuilleRouteController::class, 'index'])
            ->name('feuilles.affectation.index');

        Route::get('/feuilles/{feuille}/affecter', [ConvoyeurFeuilleRouteController::class, 'edit'])
            ->name('feuilles.affectation.edit');

        Route::put('/feuilles/{feuille}/affecter', [ConvoyeurFeuilleRouteController::class, 'update'])
            ->name('feuilles.affectation.update');

        /*
         * Gestion des Livreurs
         */
        Route::resource('livreur', LivreurController::class);

        /*
         * Gestion des tarifs (ZONES)
         * -> noms : directeur.tarifs.index, directeur.tarifs.create, etc.
         */
        Route::resource('tarifs', TarifController::class)
            ->names('tarifs')
            ->parameters(['tarifs' => 'tarif_zone']);

        /*
         * Gestion des règles de tarifs
         * -> noms : directeur.regles.index, directeur.regles.edit, etc.
         */

        // liste globale des règles
        Route::get('regles', [RegleTarifController::class, 'index'])
            ->name('regles.index');

        // création + enregistrement d'une règle pour une zone donnée
        Route::prefix('tarifs')
            ->name('tarifs.')
            ->group(function () {
                Route::get('{tarif_zone}/regles/create', [RegleTarifController::class, 'create'])
                    ->name('regles.create');
                Route::post('{tarif_zone}/regles', [RegleTarifController::class, 'store'])
                    ->name('regles.store');
            });

        // édition / mise à jour / suppression d'une règle (par id)
        Route::get('regles/{regle_tarif}/edit', [RegleTarifController::class, 'edit'])
            ->name('regles.edit');
        Route::put('regles/{regle_tarif}', [RegleTarifController::class, 'update'])
            ->name('regles.update');
        Route::delete('regles/{regle_tarif}', [RegleTarifController::class, 'destroy'])
            ->name('regles.destroy');

            Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
    Route::get('/incidents/{incident}', [IncidentController::class, 'show'])->name('incidents.show');
    Route::put('/incidents/{incident}/traiter', [IncidentController::class, 'traiter'])->name('incidents.traiter');
    Route::put('/incidents/{incident}/resoudre', [IncidentController::class, 'resoudre'])->name('incidents.resoudre');
    Route::get('/incidents/export', [IncidentController::class, 'export'])->name('incidents.export');
    Route::get('/incidents/statistiques', [IncidentController::class, 'statistiques'])->name('incidents.statistiques');

    // route pour l'historique des statuts
    Route::get('/historique-statuts', [HistoriqueStatutController::class, 'index'])
    ->name('historique-statuts.index');
    Route::get('/historique-statuts/{id}', [HistoriqueStatutController::class, 'show'])
    ->name('historique-statuts.show');

        /*
         * Profil du directeur
         */
        Route::get('/profil', [ProfilController::class,'edit'])
            ->name('profil.edit');
        Route::put('/profil', [ProfilController::class,'update'])
            ->name('profil.update');
    });



/**
 * L'ensemble des routes que l'agent aura
 * On assure bien que la personne qui se connecte a bien le role de agent
 */
Route::middleware(['auth-home', 'role:AGENT_POSTE', 'no-cache'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {

        // ==================== TABLEAU DE BORD & PROFIL ====================

        // Tableau de bord
        Route::get('/dashboard', [AgentDashboardController::class, 'index'])->name('dashboard');

        // Profil agent
        Route::get('/profil', [AgentProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [AgentProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/password', [AgentProfilController::class, 'updatePassword'])
            ->name('profil.password.update');


        // ==================== GESTION DES FEUILLES DE ROUTE / SACS ====================

        // Réception d'une feuille de route / sac de colis
        Route::get('/feuilles/reception', [ReceptionFeuilleRouteController::class, 'create'])->name('feuilles.reception.form');
        Route::post('/feuilles/reception', [ReceptionFeuilleRouteController::class, 'store'])->name('feuilles.reception.store');

        // Préparation d'une feuille de route / sac à l'envoi
        Route::get('/feuilles/create', [AgentFeuilleRouteController::class, 'create'])->name('feuilles.create');
        Route::post('/feuilles', [AgentFeuilleRouteController::class, 'store'])->name('feuilles.store');
        Route::get('/feuilles/mes-sacs', [AgentFeuilleRouteController::class, 'index'])->name('feuilles.index');


        // ==================== GESTION DES TARIFS ====================

        // Calcul de tarif
        Route::get('/tarif/calcul', [ColisController::class, 'formCalculTarif'])->name('tarif.calcul.form');
        Route::post('/tarif/calcul', [ColisController::class, 'calculTarifSimple'])->name('tarif.calcul');

        // AJAX pour calculer le montant
        Route::post('/colis/calcule-montant', [ColisController::class, 'calculerMontantAjax'])->name('colis.calcule-montant');


        // ==================== TRACKING ====================

        // Tracking colis
        Route::get('/tracking', [ColisController::class, 'formTracking'])->name('tracking.form');
        Route::post('/tracking/rechercher', [ColisController::class, 'trackingRechercher'])->name('tracking.rechercher');


        // ==================== GESTION DES COLIS (RETRAIT, QR CODE, ETC.) ====================

        // Retrait au guichet
        Route::get('/colis/retrait', [ColisController::class, 'formRechercheRetrait'])->name('colis.retrait.form');
        Route::post('/colis/retrait/rechercher', [ColisController::class, 'rechercherPourRetrait'])->name('colis.retrait.rechercher');
        Route::post('/colis/{colis}/retirer', [ColisController::class, 'retirer'])->name('colis.retirer');

        // QR Code
        Route::get('/colis/{coli}/download-qrcode', [ColisController::class, 'downloadQrCode'])->name('colis.download-qrcode');
        Route::get('/colis/{coli}/print-label', [ColisController::class, 'printLabel'])->name('colis.print-label');


        // ==================== GESTION DES LIVRAISONS À DOMICILE ====================

        // Liste des livraisons à domicile
        Route::get('/colis/livraison', [ColisController::class, 'listeLivraisonsDomicile'])->name('colis.livraison.index');

        // Préparer une livraison
        Route::get('/colis/{colis}/livraison/create', [ColisController::class, 'formPreparationLivraison'])->name('colis.livraison.create');
        Route::post('/colis/{colis}/livraison', [ColisController::class, 'storePreparationLivraison'])->name('colis.livraison.store');

        // Affectation des livraisons aux livreurs
        Route::get('/livraisons/a-affecter', [LivraisonAffectationController::class, 'index'])->name('livraisons.a_affecter');
        Route::post('/livraisons/{livraison}/affecter', [LivraisonAffectationController::class, 'affecter'])->name('livraisons.affecter');


        // ==================== GESTION DES ÉCHECS DE LIVRAISON ====================

        // Liste des colis en échec de livraison domicile
        Route::get('/colis/echecs-domicile', [ColisEchecController::class, 'index'])->name('colis.echecs_domicile');

        // Actions sur les échecs
        Route::post('/colis/{colis}/pret-retrait', [ColisEchecController::class, 'marquerPretRetrait'])->name('colis.marquer_pret_retrait');
        Route::post('/colis/{colis}/retour-origine', [ColisEchecController::class, 'marquerRetourOrigine'])->name('colis.marquer_retour_origine');
        Route::post('/colis/{colis}/reprogrammer-livraison', [ColisEchecController::class, 'reprogrammerLivraisonDomicile'])->name('colis.reprogrammer_livraison');

        // Télécharger le reçu PDF
        Route::get('/colis/{coli}/download-recu', [ColisController::class, 'downloadRecu'])->name('colis.download-recu');


        // ==================== GESTION DES RETOURS DE COLIS ====================

        // Liste des retours
        Route::get('/retours', [ColisEchecController::class, 'listeRetours'])->name('retours.liste');

        // Retours reçus au bureau d'origine
        Route::get('/retours/recus', [ColisEchecController::class, 'retoursRecus'])->name('retours.recus');

        // Initier un retour
        Route::get('/colis/{colis}/initier-retour', [ColisEchecController::class, 'formInitierRetour'])->name('retours.initier.form');
        Route::post('/colis/{colis}/initier-retour', [ColisEchecController::class, 'initierRetour'])->name('retours.initier');

        // Marquer un retour comme réceptionné (bureau d'origine)
        Route::post('/colis/{colis}/retourne-origine', [ColisEchecController::class, 'marquerRetourneOrigine'])->name('retours.retourne');

        // Route pour initier le retour d'un colis
       Route::get('/colis/{colis}/initier-retour', [ColisEchecController::class, 'formInitierRetour'])->name('retours.initier.form');
       Route::post('/colis/{colis}/initier-retour', [ColisEchecController::class, 'initierRetour'])->name('retours.initier');

       Route::post('/colis/{colis}/confirmer-reception-retour', [ReceptionFeuilleRouteController::class, 'confirmerReceptionRetour'])
    ->name('colis.confirmer-reception-retour');

         // Route pour mettre tous les colis en guichet
        Route::post('/colis/mettre-pret-retrait-masse', [ColisController::class, 'mettrePretRetraitMasse'])
        ->name('colis.mettre-pret-retrait-masse');

        // Notifications
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');


        // ==================== RESSOURCE COLIS ====================
        // (gère index, create, store, show, edit, update, destroy)
        Route::resource('colis', ColisController::class);
    });

    Route::middleware(['auth-home','role:CONVOYEUR','no-cache'])
    ->prefix('convoyeur')
    ->name('convoyeur.')
    ->group(function () {

    // Dashboard du convoyeur (utilise le contrôleur invocable)
    Route::get('/dashboard', ConvoyeurDashboardController::class)
        ->name('dashboard');

    // Mes feuilles de route
    Route::get('/feuilles',[ConvoyeurFeuilleController::class,'index'])
        ->name('feuilles.index');

     //Detail d'une feuille de route
     Route::get('/feuilles/{feuille}',[ConvoyeurFeuilleController::class,'show'])
        ->name('feuilles.show');

    // telecharger une feuille de route
      Route::get('/feuilles/{feuille}/download', [ConvoyeurFeuilleController::class, 'download'])
        ->name('feuilles.download');

     //Demarrer / terminer une feuille
     Route::post('/feuilles/{feuille}/demarrer',[ConvoyeurFeuilleController::class,'demarrer'])
        ->name('feuilles.demarrer');
    //Valider
    Route::post('/feuilles/{feuille}/terminer',[ConvoyeurFeuilleController::class,'terminer'])
        ->name('feuilles.terminer');
    //Signaler un incident
    Route::post('/feuilles/{feuille}/signaler-incident', [ConvoyeurFeuilleController::class, 'signalerIncident'])
    ->name('feuilles.signaler-incident');

    // ==================== GESTION DES INCIDENTS ====================
    // Liste des incidents du convoyeur
    Route::get('/incidents', [App\Http\Controllers\Convoyeur\IncidentController::class, 'index'])
        ->name('incidents.index');

    // Détail d'un incident
    Route::get('/incidents/{incident}', [App\Http\Controllers\Convoyeur\IncidentController::class, 'show'])
        ->name('incidents.show');

    // Voir les incidents d'une feuille spécifique
    Route::get('/feuilles/{feuille}/incidents', [App\Http\Controllers\Convoyeur\IncidentController::class, 'feuilleIncidents'])
        ->name('feuilles.incidents');

        /*
         * Profil du convoyeur
         */
        Route::get('/profil', [ConvoyeurProfilController::class,'edit'])
            ->name('profil.edit');
        Route::put('/profil', [ConvoyeurProfilController::class,'update'])
            ->name('profil.update');
         Route::put('/profil/password', [ConvoyeurProfilController::class, 'updatePassword'])
        ->name('profil.password.update');

});

Route::middleware(['auth-home','role:LIVREUR','no-cache'])
    ->prefix('livreur')
    ->name('livreur.')
    ->group(function () {
        // Tableau de bord - Affiche les statistiques + livraisons du jour
        Route::get('/dashboard', [LivreurLivraisonController::class, 'dashboard'])
            ->name('dashboard');

        // Statistiques complètes
        Route::get('/statistiques', [LivreurLivraisonController::class, 'statistiques'])
            ->name('statistiques');

        // Livraisons du jour (liste complète)
        Route::get('/livraisons/du-jour', [LivreurLivraisonController::class, 'duJour'])
            ->name('livraisons.du_jour');

        // Livraisons en cours
        Route::get('/livraisons/en-cours', [LivreurLivraisonController::class, 'enCours'])
            ->name('livraisons.en_cours');

        // Historique
        Route::get('/livraisons/historique', [LivreurLivraisonController::class, 'historique'])
            ->name('livraisons.historique');

        // Recherche de colis
        Route::get('/colis/recherche', [LivreurLivraisonController::class, 'formRecherche'])
            ->name('colis.recherche');
        Route::get('/colis/resultats', [LivreurLivraisonController::class, 'rechercher'])
            ->name('colis.rechercher');

        // Détail d'une livraison
        Route::get('/livraisons/{livraison}', [LivreurLivraisonController::class, 'show'])
            ->name('livraisons.show');

        // Marquer livrée
        Route::post('/livraisons/{livraison}/livree', [LivreurLivraisonController::class, 'marquerLivree'])
            ->name('livraisons.livree');

        // Marquer échec
        Route::post('/livraisons/{livraison}/echec', [LivreurLivraisonController::class, 'marquerEchec'])
            ->name('livraisons.echec');

        // Profil livreur
        Route::get('/profil', [LivreurProfilController::class, 'edit'])
            ->name('profil.edit');
        Route::put('/profil', [LivreurProfilController::class, 'update'])
            ->name('profil.update');
        Route::put('/profil/password', [LivreurProfilController::class, 'updatePassword'])
            ->name('profil.password.update');
    });
