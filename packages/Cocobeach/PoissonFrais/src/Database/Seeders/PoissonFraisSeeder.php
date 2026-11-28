<?php

namespace Cocobeach\PoissonFrais\Database\Seeders;

use Cocobeach\PoissonFrais\Models\Arrivage;
use Cocobeach\PoissonFrais\Models\Categorie;
use Cocobeach\PoissonFrais\Models\Produit;
use Cocobeach\PoissonFrais\Models\Quartier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PoissonFraisSeeder extends Seeder
{
    public function run(): void
    {
        $catalogue = [
            'Poisson de premier choix' => [
                ['nom' => 'Capitaine', 'unite' => 'kg', 'prix' => 2500, 'qte' => 25, 'statut' => 'disponible', 'heures' => -1],
                ['nom' => 'Sole',      'unite' => 'kg', 'prix' => 2500, 'qte' => 18, 'statut' => 'disponible', 'heures' => -2],
                ['nom' => 'Dorade',    'unite' => 'kg', 'prix' => 2000, 'qte' => 30, 'statut' => 'annoncé',    'heures' => 3],
            ],
            'Poisson de deuxième choix' => [
                ['nom' => 'Bossu',   'unite' => 'kg', 'prix' => 1500, 'qte' => 40, 'statut' => 'disponible', 'heures' => -1],
                ['nom' => 'Bar',     'unite' => 'kg', 'prix' => 1500, 'qte' => 22, 'statut' => 'disponible', 'heures' => -2],
                ['nom' => 'Béquine', 'unite' => 'kg', 'prix' => 1500, 'qte' => 35, 'statut' => 'annoncé',    'heures' => 4],
            ],
            'Crustacés' => [
                ['nom' => 'Crabes farcis',            'unite' => 'unité', 'prix' => 1000, 'qte' => 30, 'statut' => 'disponible', 'heures' => -1],
                ['nom' => 'Crabes de mer',            'unite' => 'unité', 'prix' => 1000, 'qte' => 45, 'statut' => 'disponible', 'heures' => -2],
                ['nom' => 'Petites crevettes de mer', 'unite' => 'tas',   'prix' => 1000, 'qte' => 20, 'statut' => 'disponible', 'heures' => -1],
                ['nom' => 'Gambas',                   'unite' => 'kg',    'prix' => 2500, 'qte' => 15, 'statut' => 'annoncé',    'heures' => 2],
                ['nom' => 'Langoustes',               'unite' => 'kg',    'prix' => 3000, 'qte' => 12, 'statut' => 'annoncé',    'heures' => 5],
            ],
            'Sardine' => [
                ['nom' => 'Sardine fraîche', 'unite' => 'tas', 'prix' => 1000, 'qte' => 50, 'statut' => 'disponible', 'heures' => -1],
                ['nom' => 'Sardine fumée',   'unite' => 'tas', 'prix' => 1500, 'qte' => 35, 'statut' => 'disponible', 'heures' => -3],
            ],
        ];

        foreach ($catalogue as $nomCategorie => $produits) {
            $categorie = Categorie::firstOrCreate(['nom' => $nomCategorie]);

            foreach ($produits as $item) {
                $produit = Produit::firstOrCreate(
                    ['nom' => $item['nom'], 'categorie_id' => $categorie->id],
                    ['unite' => $item['unite'], 'prix' => $item['prix']]
                );

                // S'il n'y a pas encore d'arrivage pour ce produit, créer un arrivage initial réaliste
                if (! $produit->arrivages()->exists()) {
                    Arrivage::create([
                        'produit_id'          => $produit->id,
                        'quantite_disponible' => $item['qte'],
                        'arrive_le'           => now()->addHours($item['heures']),
                        'statut'              => $item['statut'],
                    ]);
                }
            }
        }

        // Quartiers initiaux (Cocobeach & Grand Libreville : 2 000 à 4 000 FCFA, modifiables par l'admin)
        $quartiersInitiaux = [
            ['nom' => 'Cocobeach Centre',                  'frais_livraison' => 2000],
            ['nom' => 'Ntoum',                             'frais_livraison' => 2500],
            ['nom' => 'Akanda (Angondjé / Cap Esterias)',  'frais_livraison' => 3000],
            ['nom' => 'Libreville Centre / Glass / Louis', 'frais_livraison' => 3000],
            ['nom' => 'Libreville (Nzeng-Ayong / PK)',     'frais_livraison' => 3500],
            ['nom' => 'Owendo',                            'frais_livraison' => 4000],
        ];

        foreach ($quartiersInitiaux as $q) {
            Quartier::firstOrCreate(
                ['nom' => $q['nom']],
                ['frais_livraison' => $q['frais_livraison']]
            );
        }

        // Compte administrateur Bagisto dédié au projet Cocobeach
        DB::table('admins')->updateOrInsert(
            ['email' => 'nkarenguemaaghate@gmail.com'],
            [
                'name'       => 'Commerçante Cocobeach',
                'password'   => Hash::make('2023 Nguema'),
                'role_id'    => 1,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
