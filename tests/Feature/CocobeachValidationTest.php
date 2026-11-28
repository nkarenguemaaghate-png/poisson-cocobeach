<?php

namespace Tests\Feature;

use Cocobeach\PoissonFrais\Models\Arrivage;
use Cocobeach\PoissonFrais\Models\Categorie;
use Cocobeach\PoissonFrais\Models\Commande;
use Cocobeach\PoissonFrais\Models\Notification;
use Cocobeach\PoissonFrais\Models\Paiement;
use Cocobeach\PoissonFrais\Models\Produit;
use Cocobeach\PoissonFrais\Models\Quartier;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Webkul\Customer\Models\Customer;
use Webkul\User\Models\Admin;

class CocobeachValidationTest extends TestCase
{
    use DatabaseTransactions;

    protected Admin $admin;
    protected Customer $customerA;
    protected Customer $customerB;
    protected Categorie $categorie;
    protected Quartier $quartierAkanda;
    protected Quartier $quartierOwendo;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::firstOrCreate(
            ['email' => 'nkarenguemaaghate@gmail.com'],
            [
                'name'     => 'Administrateur Cocobeach',
                'password' => Hash::make('2023 Nguema'),
                'role_id'  => 1,
                'status'   => 1,
            ]
        );

        $this->customerA = Customer::create([
            'first_name'        => 'Amina',
            'last_name'         => 'Ondo',
            'email'             => 'amina.' . uniqid() . '@cocobeach.ga',
            'phone'             => '074' . rand(100000, 999999),
            'password'          => Hash::make('secret123'),
            'status'            => 1,
            'is_verified'       => 1,
            'customer_group_id' => 2,
            'channel_id'        => 1,
        ]);

        $this->customerB = Customer::create([
            'first_name'        => 'Brice',
            'last_name'         => 'Ndong',
            'email'             => 'brice.' . uniqid() . '@cocobeach.ga',
            'phone'             => '066' . rand(100000, 999999),
            'password'          => Hash::make('secret123'),
            'status'            => 1,
            'is_verified'       => 1,
            'customer_group_id' => 2,
            'channel_id'        => 1,
        ]);

        $this->categorie = Categorie::firstOrCreate(['nom' => 'Poisson de premier choix']);

        $this->quartierAkanda = Quartier::firstOrCreate(
            ['nom' => 'Akanda Test'],
            ['frais_livraison' => 3000]
        );

        $this->quartierOwendo = Quartier::firstOrCreate(
            ['nom' => 'Owendo Test'],
            ['frais_livraison' => 4000]
        );
    }

    /**
     * TEST 1: L'administrateur publie un produit avec prix, catégorie et unité (kg ou tas)
     */
    public function test_01_administrateur_publie_produit_avec_prix_categorie_et_unite(): void
    {
        $nomProduit = 'Mérou Blanc ' . uniqid();

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('cocobeach.admin.produit'), [
                'nom'          => $nomProduit,
                'categorie_id' => $this->categorie->id,
                'unite'        => 'kg',
                'prix'         => 2500,
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('produits', [
            'nom'          => $nomProduit,
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 2500,
        ]);
    }

    /**
     * TEST 2: Le produit apparaît sur l'accueil et sa quantité diminue après une commande
     */
    public function test_02_produit_apparait_sur_accueil_et_quantite_diminue_apres_commande(): void
    {
        $produit = Produit::create([
            'nom'          => 'Sole Royale ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 2500,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 20.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        // Vérifier que le produit apparaît sur l'accueil
        $homeRes = $this->get(route('shop.home.index'));
        $homeRes->assertOk();
        $homeRes->assertSee($produit->nom);

        // Passer commande de 6 kg
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), [
                'arrivage_id' => $arrivage->id,
                'quantite'    => 6.0,
            ]);

        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode'        => 'retrait',
                'operateur'   => 'Airtel Money',
                'numero'      => '074112233',
                'reference'   => 'REF-' . uniqid(),
            ]);

        // Quantité diminuée à 14 kg
        $arrivage->refresh();
        $this->assertEquals(14.0, (float) $arrivage->quantite_disponible);
    }

    /**
     * TEST 3: Un client commande en moins de 3 minutes depuis un téléphone
     */
    public function test_03_client_commande_en_moins_de_3_minutes_depuis_telephone(): void
    {
        $produit = Produit::create([
            'nom'          => 'Bar Rapide ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 1500,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 10.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        // Étape 1 : Ajout au panier (reste sur la page courante sans être redirigé de force vers le panier)
        $this->actingAs($this->customerA, 'customer')
            ->from(route('cocobeach.peche-du-jour'))
            ->post(route('cocobeach.panier.ajouter'), [
                'arrivage_id' => $arrivage->id,
                'quantite'    => 2.0,
            ])
            ->assertRedirect(route('cocobeach.peche-du-jour'))
            ->assertSessionHas('ok');

        // Étape 2 : Validation rapide
        $ref = 'TX-' . uniqid();
        $res = $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode'        => 'livraison',
                'quartier_id' => $this->quartierAkanda->id,
                'operateur'   => 'Airtel Money',
                'numero'      => $this->customerA->phone,
                'reference'   => $ref,
            ]);

        $res->assertRedirect(route('cocobeach.mes-commandes'));

        $this->assertDatabaseHas('commandes', [
            'customer_id'    => $this->customerA->id,
            'statut'         => 'commande reçue',
            'mode_livraison' => 'livraison',
        ]);

        $this->assertDatabaseHas('paiements', [
            'reference' => $ref,
            'operateur' => 'Airtel Money',
            'statut'    => 'en attente',
        ]);
    }

    /**
     * TEST 4: La précommande fonctionne pour un arrivage annoncé et confirmation au débarquement
     */
    public function test_04_precommande_fonctionne_pour_arrivage_annonce(): void
    {
        $produit = Produit::create([
            'nom'          => 'Langouste Bleue ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 3000,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 15.0,
            'arrive_le'           => now()->addHours(4),
            'statut'              => 'annoncé',
        ]);

        // Client précommande
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), [
                'arrivage_id' => $arrivage->id,
                'quantite'    => 3.0,
            ]);

        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode'        => 'retrait',
                'operateur'   => 'Moov Money',
                'numero'      => '066554433',
                'reference'   => 'MOOV-PRE-' . uniqid(),
            ]);

        $cmd = Commande::where('customer_id', $this->customerA->id)->latest('id')->first();
        $this->assertTrue((bool) $cmd->precommande, 'La commande doit être marquée comme précommande');

        // L'administrateur confirme l'arrivée de la pirogue au débarcadère
        $this->actingAs($this->admin, 'admin')
            ->post(route('cocobeach.admin.confirmer', $arrivage));

        $arrivage->refresh();
        $this->assertEquals('disponible', $arrivage->statut);

        // Notification créée pour le client
        $this->assertDatabaseHas('notifications_poisson', [
            'customer_id' => $this->customerA->id,
            'commande_id' => $cmd->id,
        ]);
    }

    /**
     * TEST 5: Les frais de livraison s'ajoutent selon le quartier
     */
    public function test_05_frais_de_livraison_automatiques_selon_le_quartier(): void
    {
        $produit = Produit::create([
            'nom'          => 'Dorade Fraîche ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 2000,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 20.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        // Commande 2 kg (4000 FCFA) + Quartier Owendo (4000 FCFA frais) = 8000 FCFA
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), [
                'arrivage_id' => $arrivage->id,
                'quantite'    => 2.0,
            ]);

        $ref = 'CMD-FRAIS-' . uniqid();
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode'        => 'livraison',
                'quartier_id' => $this->quartierOwendo->id,
                'operateur'   => 'Airtel Money',
                'numero'      => '074123456',
                'reference'   => $ref,
            ]);

        $cmd = Commande::where('customer_id', $this->customerA->id)->latest('id')->first();
        $this->assertEquals(8000, $cmd->paiement->montant);
        $this->assertEquals(4000, $cmd->livraison->frais);
        $this->assertEquals($this->quartierOwendo->id, $cmd->livraison->quartier_id);
    }

    /**
     * TEST 6: Le paiement Mobile Money est enregistré et vérifié
     */
    public function test_06_paiement_mobile_money_enregistre_et_verifie(): void
    {
        $produit = Produit::create([
            'nom'          => 'Bossu ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 1500,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 10.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), ['arrivage_id' => $arrivage->id, 'quantite' => 1.0]);

        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode'        => 'retrait',
                'operateur'   => 'Airtel Money',
                'numero'      => '074998877',
                'reference'   => 'VERIF-' . uniqid(),
            ]);

        $cmd = Commande::where('customer_id', $this->customerA->id)->latest('id')->first();
        $this->assertEquals('en attente', $cmd->paiement->statut);

        // L'admin vérifie le paiement
        $this->actingAs($this->admin, 'admin')
            ->post(route('cocobeach.admin.paiement', $cmd));

        $cmd->refresh();
        $this->assertEquals('vérifié', $cmd->paiement->statut);
        $this->assertEquals('confirmée', $cmd->statut);
    }

    /**
     * TEST 7: La liste de livraison par quartier est correcte après clôture
     */
    public function test_07_liste_de_livraison_par_quartier_apres_cloture(): void
    {
        $produit = Produit::create([
            'nom'          => 'Sardine du Débarcadère ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'tas',
            'prix'         => 1000,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 30.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        // Client A commande pour Akanda
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), ['arrivage_id' => $arrivage->id, 'quantite' => 2.0]);
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode' => 'livraison', 'quartier_id' => $this->quartierAkanda->id,
                'operateur' => 'Airtel Money', 'numero' => '074111111', 'reference' => 'REF-A-' . uniqid()
            ]);

        // Valider le paiement pour que la commande soit dans la tournée active
        $cmdA = Commande::where('customer_id', $this->customerA->id)->latest('id')->first();
        $this->actingAs($this->admin, 'admin')->post(route('cocobeach.admin.paiement', $cmdA));

        // Clôturer l'arrivage
        $this->actingAs($this->admin, 'admin')->post(route('cocobeach.admin.cloturer', $arrivage));

        // Consulter la feuille de tournée imprimable
        $res = $this->actingAs($this->admin, 'admin')->get(route('cocobeach.admin.feuille-tournee'));
        $res->assertOk();
        $res->assertSee($this->quartierAkanda->nom);
        $res->assertSee($this->customerA->first_name);
    }

    /**
     * TEST 8: Le statut change et le client est informé à chaque étape
     */
    public function test_08_statut_change_et_client_est_informe_a_chaque_etape(): void
    {
        $produit = Produit::create([
            'nom'          => 'Capitaine Statut ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 2500,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 10.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), ['arrivage_id' => $arrivage->id, 'quantite' => 1.0]);
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode' => 'retrait', 'operateur' => 'Airtel Money', 'numero' => '074222333', 'reference' => 'REF-ST-' . uniqid()
            ]);

        $cmd = Commande::where('customer_id', $this->customerA->id)->latest('id')->first();

        // Étape 1 : en préparation
        $this->actingAs($this->admin, 'admin')->post(route('cocobeach.admin.statut', $cmd), ['statut' => 'en préparation']);
        $cmd->refresh();
        $this->assertEquals('en préparation', $cmd->statut);
        $this->assertDatabaseHas('notifications_poisson', [
            'commande_id' => $cmd->id,
            'message'     => "Votre commande n°{$cmd->id} est : en préparation.",
        ]);

        // Étape 2 : livrée
        $this->actingAs($this->admin, 'admin')->post(route('cocobeach.admin.statut', $cmd), ['statut' => 'livrée']);
        $cmd->refresh();
        $this->assertEquals('livrée', $cmd->statut);
        $this->assertDatabaseHas('notifications_poisson', [
            'commande_id' => $cmd->id,
            'message'     => "Votre commande n°{$cmd->id} est : livrée.",
        ]);
    }

    /**
     * TEST 9: Une commande annulée remet la quantité en stock
     */
    public function test_09_commande_annulee_remet_la_quantite_en_stock(): void
    {
        $produit = Produit::create([
            'nom'          => 'Béquine Stock ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 1500,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 15.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), ['arrivage_id' => $arrivage->id, 'quantite' => 5.0]);
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode' => 'retrait', 'operateur' => 'Airtel Money', 'numero' => '074555666', 'reference' => 'ANNUL-' . uniqid()
            ]);

        $arrivage->refresh();
        $this->assertEquals(10.0, (float) $arrivage->quantite_disponible);

        $cmd = Commande::where('customer_id', $this->customerA->id)->latest('id')->first();

        // Annulation par l'administrateur
        $this->actingAs($this->admin, 'admin')->post(route('cocobeach.admin.statut', $cmd), ['statut' => 'annulée']);

        $arrivage->refresh();
        $this->assertEquals(15.0, (float) $arrivage->quantite_disponible, 'Le stock de 15 kg doit être entièrement restauré');
    }

    /**
     * TEST 10: Un client ne voit que ses propres commandes (Isolation des données)
     */
    public function test_10_un_client_ne_voit_que_ses_propres_commandes(): void
    {
        $produit = Produit::create([
            'nom'          => 'Dorade Iso ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 2000,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 20.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        // Commande de Client A
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), ['arrivage_id' => $arrivage->id, 'quantite' => 1.0]);
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode' => 'retrait', 'operateur' => 'Airtel Money', 'numero' => '074000111', 'reference' => 'ISO-A-' . uniqid()
            ]);
        $cmdA = Commande::where('customer_id', $this->customerA->id)->latest('id')->first();

        // Commande de Client B
        $this->actingAs($this->customerB, 'customer')
            ->post(route('cocobeach.panier.ajouter'), ['arrivage_id' => $arrivage->id, 'quantite' => 1.0]);
        $this->actingAs($this->customerB, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode' => 'retrait', 'operateur' => 'Moov Money', 'numero' => '066000222', 'reference' => 'ISO-B-' . uniqid()
            ]);
        $cmdB = Commande::where('customer_id', $this->customerB->id)->latest('id')->first();

        // Client A visite "Mes commandes"
        $resA = $this->actingAs($this->customerA, 'customer')->get(route('cocobeach.mes-commandes'));
        $resA->assertOk();
        $resA->assertSee('Commande n° ' . $cmdA->id);
        $resA->assertDontSee('Commande n° ' . $cmdB->id);

        // Client B visite "Mes commandes"
        $resB = $this->actingAs($this->customerB, 'customer')->get(route('cocobeach.mes-commandes'));
        $resB->assertOk();
        $resB->assertSee('Commande n° ' . $cmdB->id);
        $resB->assertDontSee('Commande n° ' . $cmdA->id);

        // Vérification de la page profil sans erreur SQL
        $resProfil = $this->actingAs($this->customerA, 'customer')->get(route('cocobeach.profil'));
        $resProfil->assertOk();
        $resProfil->assertSee('Commandes');
    }

    /**
     * TEST 11: Commande directe sans email ni mot de passe (frictionless WhatsApp Gabon)
     */
    public function test_11_commande_directe_sans_email_avec_numero_whatsapp(): void
    {
        $produit = Produit::create([
            'nom'          => 'Capitaine Frais ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 3500,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 10.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        // Visiteur non connecté ajoute au panier (session, reste sur la page courante)
        $this->from(route('cocobeach.peche-du-jour'))
            ->post(route('cocobeach.panier.ajouter'), [
                'arrivage_id' => $arrivage->id,
                'quantite'    => 1.0,
            ])
            ->assertRedirect(route('cocobeach.peche-du-jour'))
            ->assertSessionHas('ok');

        // Visiteur accède au checkout sans être redirigé vers une page de login
        $resCheckout = $this->get(route('cocobeach.checkout'));
        $resCheckout->assertOk();
        $resCheckout->assertSee('Vos coordonnées');
        $resCheckout->assertSee('GA +241');

        // Validation de commande avec numéro WhatsApp direct (sans email ni mot de passe)
        $waPhone = '077998877';
        $resCmd = $this->post(route('cocobeach.commander'), [
            'nom_destinataire' => 'Marcel Mba',
            'numero'           => $waPhone,
            'mode'             => 'retrait',
            'operateur'        => 'Airtel Money',
            'reference'        => 'AIRTEL-WA-' . uniqid(),
        ]);

        $resCmd->assertRedirect(route('cocobeach.mes-commandes'));

        // Un compte client automatique et la commande ont été générés sans frottement
        $this->assertDatabaseHas('customers', [
            'phone'      => $waPhone,
            'first_name' => 'Marcel',
            'last_name'  => 'Mba',
        ]);

        $cmd = Commande::latest('id')->first();
        $this->assertNotNull($cmd);
        $this->assertEquals(3500, $cmd->paiement->montant);
    }

    /**
     * TEST 12: Page de bienvenue sans header ni barre de navigation (onboarding pur)
     */
    public function test_12_page_bienvenue_sans_header_ni_barre_navigation_pour_onboarding_pur(): void
    {
        $response = $this->get(route('cocobeach.bienvenue'));

        $response->assertOk();
        $response->assertSee('welcome-card-box');
        $response->assertSee('Des poissons frais, directement des pêcheurs de Cocobeach');
        $response->assertSee('Suivant');

        // Ni l'en-tête (header) ni la barre du bas (Accueil, Marché, Commandes, Profil) ne doivent s'afficher
        $response->assertDontSee('<header', false);
        $response->assertDontSee('<nav class="bottom-app-bar">', false);
        $response->assertDontSee('class="floating-ai-btn"', false);
    }

    /**
     * TEST 13: Connexion à l'espace gérance et accès immédiat au back-office
     */
    public function test_13_connexion_gerance_authentifie_et_redirige_vers_dashboard(): void
    {
        $resLogin = $this->post(route('cocobeach.login.post'), [
            'email'    => 'nkarenguemaaghate@gmail.com',
            'password' => '2023 Nguema',
        ]);

        $resLogin->assertRedirect(route('cocobeach.admin.index'));
        $this->assertAuthenticated('admin');

        $resAdmin = $this->get(route('cocobeach.admin.index'));
        $resAdmin->assertOk();
    }

    /**
     * TEST 14: Le client peut supprimer sa commande et le stock est automatiquement restauré
     */
    public function test_14_client_peut_supprimer_sa_commande_et_restaurer_le_stock(): void
    {
        $produit = Produit::create([
            'nom'          => 'Capitaine Suppr ' . uniqid(),
            'categorie_id' => $this->categorie->id,
            'unite'        => 'kg',
            'prix'         => 3000,
        ]);

        $arrivage = Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => 10.0,
            'arrive_le'           => now(),
            'statut'              => 'disponible',
        ]);

        // Client A commande 4 kg
        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.panier.ajouter'), ['arrivage_id' => $arrivage->id, 'quantite' => 4.0]);

        $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commander'), [
                'mode'      => 'retrait',
                'operateur' => 'Airtel Money',
                'numero'    => '074998877',
                'reference' => 'CMD-DEL-' . uniqid(),
            ]);

        $arrivage->refresh();
        $this->assertEquals(6.0, (float) $arrivage->quantite_disponible);

        $cmd = Commande::where('customer_id', $this->customerA->id)->latest('id')->first();
        $this->assertNotNull($cmd);

        // Client A supprime sa propre commande
        $delRes = $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commande.supprimer', $cmd));

        $delRes->assertRedirect(route('cocobeach.mes-commandes'));

        // Vérification que le statut passe à annulée et le stock est restauré
        $cmd->refresh();
        $this->assertEquals('annulée', $cmd->statut);

        $arrivage->refresh();
        $this->assertEquals(10.0, (float) $arrivage->quantite_disponible, 'Le stock de 10 kg doit être entièrement restauré');

        // Suppression définitive si demandée
        $purgeRes = $this->actingAs($this->customerA, 'customer')
            ->post(route('cocobeach.commande.supprimer', $cmd), ['definitive' => '1']);

        $purgeRes->assertRedirect(route('cocobeach.mes-commandes'));
        $this->assertDatabaseMissing('commandes', ['id' => $cmd->id]);
    }

    /**
     * TEST 15: L'Agent IA Chef Cuisto conseille la meilleure façon de cuisiner chaque poisson avec ses ingrédients
     */
    public function test_15_agent_ia_chef_cuisto_conseille_la_meilleure_facon_de_cuisiner_chaque_poisson(): void
    {
        // 1. Conseil pour la Dorade
        $resDorade = $this->postJson(route('cocobeach.assistant.ia'), [
            'message' => 'Je viens de commander de la dorade, comment la cuisiner avec les meilleurs ingrédients ?'
        ]);
        $resDorade->assertOk();
        $this->assertStringContainsString('Dorade', $resDorade->json('reply'));
        $this->assertStringContainsString('brais', mb_strtolower($resDorade->json('reply'), 'UTF-8'));
        $this->assertStringContainsString('gingembre', mb_strtolower($resDorade->json('reply'), 'UTF-8'));
        $this->assertStringContainsString('citron', mb_strtolower($resDorade->json('reply'), 'UTF-8'));

        // 2. Conseil pour le Capitaine
        $resCapitaine = $this->postJson(route('cocobeach.assistant.ia'), [
            'message' => 'Quelle est la meilleure façon de cuisiner le capitaine ?'
        ]);
        $resCapitaine->assertOk();
        $this->assertStringContainsString('Capitaine', $resCapitaine->json('reply'));
        $this->assertStringContainsString('poivre blanc', mb_strtolower($resCapitaine->json('reply'), 'UTF-8'));

        // 3. Conseil pour la Sole
        $resSole = $this->postJson(route('cocobeach.assistant.ia'), [
            'message' => 'Quels ingrédients pour réussir la sole de Cocobeach ?'
        ]);
        $resSole->assertOk();
        $this->assertStringContainsString('Sole', $resSole->json('reply'));
        $this->assertStringContainsString('meunière', mb_strtolower($resSole->json('reply'), 'UTF-8'));

        // 4. Conseil pour le Bossu
        $resBossu = $this->postJson(route('cocobeach.assistant.ia'), [
            'message' => 'Comment faire un bon bouillon de bossu gabonais ?'
        ]);
        $resBossu->assertOk();
        $this->assertStringContainsString('Bossu', $resBossu->json('reply'));
        $this->assertStringContainsString('bouillon', mb_strtolower($resBossu->json('reply'), 'UTF-8'));
    }
}
