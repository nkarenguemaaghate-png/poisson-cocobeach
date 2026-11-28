<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('categories_poisson')) {
            Schema::create('categories_poisson', function (Blueprint $t) {
                $t->id();
                $t->string('nom')->unique();
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('produits')) {
            Schema::create('produits', function (Blueprint $t) {
                $t->id();
                $t->string('nom');
                $t->string('unite'); // kg | tas | unité
                $t->unsignedInteger('prix');
                $t->string('photo')->nullable();
                $t->foreignId('categorie_id')->constrained('categories_poisson');
                $t->unsignedInteger('bagisto_product_id')->nullable();
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('arrivages')) {
            Schema::create('arrivages', function (Blueprint $t) {
                $t->id();
                $t->foreignId('produit_id')->constrained('produits');
                $t->decimal('quantite_disponible', 10, 2);
                $t->dateTime('arrive_le');
                $t->string('statut')->default('annoncé'); // annoncé | disponible | clôturé | épuisé
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('quartiers')) {
            Schema::create('quartiers', function (Blueprint $t) {
                $t->id();
                $t->string('nom')->unique();
                $t->unsignedInteger('frais_livraison');
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('paniers')) {
            Schema::create('paniers', function (Blueprint $t) {
                $t->id();
                $t->unsignedInteger('customer_id')->unique();
                $t->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('ligne_paniers')) {
            Schema::create('ligne_paniers', function (Blueprint $t) {
                $t->id();
                $t->foreignId('panier_id')->constrained('paniers')->cascadeOnDelete();
                $t->foreignId('arrivage_id')->constrained('arrivages');
                $t->decimal('quantite', 10, 2);
                $t->unique(['panier_id', 'arrivage_id']);
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('commandes')) {
            Schema::create('commandes', function (Blueprint $t) {
                $t->id();
                $t->unsignedInteger('customer_id');
                $t->foreign('customer_id')->references('id')->on('customers');
                $t->string('statut')->default('commande reçue');
                $t->string('mode_livraison'); // livraison | retrait
                $t->boolean('precommande')->default(false);
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('ligne_commandes')) {
            Schema::create('ligne_commandes', function (Blueprint $t) {
                $t->id();
                $t->foreignId('commande_id')->constrained('commandes')->cascadeOnDelete();
                $t->foreignId('arrivage_id')->constrained('arrivages');
                $t->decimal('quantite', 10, 2);
                $t->unsignedInteger('prix_unitaire');
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('paiements')) {
            Schema::create('paiements', function (Blueprint $t) {
                $t->id();
                $t->foreignId('commande_id')->unique()->constrained('commandes')->cascadeOnDelete();
                $t->string('operateur'); // Airtel Money | Moov Money
                $t->string('numero');
                $t->string('reference');
                $t->unsignedInteger('montant');
                $t->string('statut')->default('en attente'); // en attente | vérifié | échoué | remboursé
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('livraisons')) {
            Schema::create('livraisons', function (Blueprint $t) {
                $t->id();
                $t->foreignId('commande_id')->unique()->constrained('commandes')->cascadeOnDelete();
                $t->foreignId('quartier_id')->constrained('quartiers');
                $t->unsignedInteger('frais');
                $t->string('livreur_nom')->nullable();
                $t->string('livreur_telephone')->nullable();
                $t->string('statut')->default('à livrer');
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('notifications_poisson')) {
            Schema::create('notifications_poisson', function (Blueprint $t) {
                $t->id();
                $t->unsignedInteger('customer_id');
                $t->foreign('customer_id')->references('id')->on('customers')->cascadeOnDelete();
                $t->foreignId('commande_id')->nullable()->constrained('commandes')->nullOnDelete();
                $t->string('message');
                $t->string('canal')->default('whatsapp');
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'notifications_poisson',
            'livraisons',
            'paiements',
            'ligne_commandes',
            'commandes',
            'ligne_paniers',
            'paniers',
            'quartiers',
            'arrivages',
            'produits',
            'categories_poisson',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
