<?php

use Cocobeach\PoissonFrais\Http\Controllers\AdminController;
use Cocobeach\PoissonFrais\Http\Controllers\AuthController;
use Cocobeach\PoissonFrais\Http\Controllers\BoutiqueController;
use Cocobeach\PoissonFrais\Http\Middleware\EnsureCocobeachAdmin;
use Cocobeach\PoissonFrais\Http\Middleware\EnsureBienvenueVue;
use Illuminate\Support\Facades\Route;

Route::middleware(['web'])->group(function () {
    // 1. Vitrine E-Commerce & Fiche Produit (accessibles à tous sans connexion)
    // La page de bienvenue s'affiche toujours en premier (visiteur connecté ou non), avant l'accueil
    Route::get('/', [BoutiqueController::class, 'accueil'])->middleware(EnsureBienvenueVue::class)->name('shop.home.index');
    Route::get('/cocobeach', [BoutiqueController::class, 'accueil'])->middleware(EnsureBienvenueVue::class)->name('cocobeach.accueil');
    Route::get('/bienvenue', [BoutiqueController::class, 'bienvenue'])->name('cocobeach.bienvenue');
    Route::get('/la-peche-du-jour', [BoutiqueController::class, 'pecheDuJour'])->name('cocobeach.peche-du-jour');
    Route::get('/produit/{produit}', [BoutiqueController::class, 'ficheProduit'])->name('cocobeach.produit.show');

    // 2. Panier E-Commerce ouvert aux visiteurs comme aux clients connectés
    Route::get('/mon-panier', [BoutiqueController::class, 'panier'])->name('cocobeach.panier');
    Route::post('/mon-panier', [BoutiqueController::class, 'ajouter'])->name('cocobeach.panier.ajouter');
    Route::post('/mon-panier/maj', [BoutiqueController::class, 'majQuantite'])->name('cocobeach.panier.maj');
    Route::delete('/mon-panier/{arrivageId}', [BoutiqueController::class, 'retirer'])->name('cocobeach.panier.retirer');

    // 3. Tunnel de commande (Checkout), Suivi & Profil Client
    Route::get('/commander-poisson', [BoutiqueController::class, 'checkout'])->name('cocobeach.checkout');
    Route::post('/commander-poisson', [BoutiqueController::class, 'commander'])->name('cocobeach.commander');
    Route::get('/mes-commandes-poisson', [BoutiqueController::class, 'mesCommandes'])->name('cocobeach.mes-commandes');
    Route::post('/mes-commandes/{commande}/supprimer', [BoutiqueController::class, 'supprimerCommande'])->name('cocobeach.commande.supprimer');
    Route::delete('/mes-commandes/{commande}', [BoutiqueController::class, 'supprimerCommande'])->name('cocobeach.commande.destroy');
    Route::get('/mon-profil', [BoutiqueController::class, 'profil'])->name('cocobeach.profil');
    Route::post('/mon-profil/adresse', [BoutiqueController::class, 'majAdresse'])->name('cocobeach.profil.adresse');

    // 4. Authentification Client & Administrateur
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('cocobeach.login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('cocobeach.login.post');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('cocobeach.register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('cocobeach.register.post');
    Route::match(['get', 'post'], '/deconnexion', [AuthController::class, 'logout'])->name('cocobeach.logout');
    Route::match(['get', 'post'], '/deconnexion-alias', [AuthController::class, 'logout'])->name('cocobeach.deconnexion');

    // 5. Assistant Intelligent IA (Commandes, Recettes, Arrivages & Voix)
    Route::post('/assistant-ia', [BoutiqueController::class, 'assistantIA'])->name('cocobeach.assistant.ia');
});

// 5. Back-Office Administrateur dédié (/admin/cocobeach)
Route::group([
    'middleware' => ['web', EnsureCocobeachAdmin::class],
    'prefix'     => config('app.admin_url', 'admin') . '/cocobeach',
], function () {
    Route::get('/', [AdminController::class, 'index'])->name('cocobeach.admin.index');
    Route::get('/feuille-tournee', [AdminController::class, 'feuilleTournee'])->name('cocobeach.admin.feuille-tournee');
    Route::post('/produits', [AdminController::class, 'produit'])->name('cocobeach.admin.produit');
    Route::put('/produits/{produit}', [AdminController::class, 'modifierProduit'])->name('cocobeach.admin.produit.modifier');
    Route::delete('/produits/{produit}', [AdminController::class, 'supprimerProduit'])->name('cocobeach.admin.produit.supprimer');
    Route::post('/quartiers', [AdminController::class, 'quartier'])->name('cocobeach.admin.quartier');
    Route::post('/arrivages', [AdminController::class, 'arrivage'])->name('cocobeach.admin.arrivage');
    Route::post('/arrivages/{arrivage}/confirmer', [AdminController::class, 'confirmerArrivage'])->name('cocobeach.admin.confirmer');
    Route::post('/arrivages/{arrivage}/cloturer', [AdminController::class, 'cloturer'])->name('cocobeach.admin.cloturer');
    Route::post('/arrivages/{arrivage}/ajuster', [AdminController::class, 'ajusterStock'])->name('cocobeach.admin.arrivage.ajuster');
    Route::post('/produits/{produit}/reapprovisionner', [AdminController::class, 'reapprovisionner'])->name('cocobeach.admin.produit.reapprovisionner');
    Route::post('/commandes/{commande}/paiement', [AdminController::class, 'verifierPaiement'])->name('cocobeach.admin.paiement');
    Route::post('/commandes/{commande}/statut-paiement', [AdminController::class, 'statutPaiement'])->name('cocobeach.admin.statut-paiement');
    Route::post('/commandes/{commande}/statut', [AdminController::class, 'statut'])->name('cocobeach.admin.statut');
    Route::delete('/commandes/{commande}', [AdminController::class, 'supprimerCommande'])->name('cocobeach.admin.commande.destroy');
    Route::post('/commandes/{commande}/livreur', [AdminController::class, 'livreur'])->name('cocobeach.admin.livreur');
    Route::post('/livraisons/affecter-quartier', [AdminController::class, 'affecterLivreurQuartier'])->name('cocobeach.admin.livreur.quartier');
});
