<?php

namespace Cocobeach\PoissonFrais\Http\Controllers;

use Illuminate\Routing\Controller;
use Cocobeach\PoissonFrais\Models\Arrivage;
use Cocobeach\PoissonFrais\Models\Categorie;
use Cocobeach\PoissonFrais\Models\Commande;
use Cocobeach\PoissonFrais\Models\LigneCommande;
use Cocobeach\PoissonFrais\Models\Livraison;
use Cocobeach\PoissonFrais\Models\Notification;
use Cocobeach\PoissonFrais\Models\Paiement;
use Cocobeach\PoissonFrais\Models\Produit;
use Cocobeach\PoissonFrais\Models\Quartier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    public function index(Request $r)
    {
        $actives = ['confirmée', 'en préparation', 'en cours de livraison'];
        
        // Date pour le tableau journalier (aujourd'hui par défaut)
        $dateVente = $r->input('date', now()->toDateString());
        try {
            $carbonDate = Carbon::parse($dateVente);
        } catch (\Exception $e) {
            $carbonDate = now();
            $dateVente = now()->toDateString();
        }

        // Toutes les commandes pour la traçabilité
        $commandesQuery = Commande::with(['customer', 'paiement', 'livraison.quartier', 'lignes.arrivage.produit'])
            ->latest();

        // Filtre optionnel par statut
        if ($r->filled('statut')) {
            $commandesQuery->where('statut', $r->input('statut'));
        }

        // Recherche par n° commande, nom client ou numéro de téléphone
        if ($r->filled('search')) {
            $q = trim($r->input('search'));
            $commandesQuery->where(function ($sub) use ($q) {
                $sub->where('id', 'like', "%{$q}%")
                    ->orWhereHas('customer', function ($c) use ($q) {
                        $c->where('first_name', 'like', "%{$q}%")
                          ->orWhere('last_name', 'like', "%{$q}%")
                          ->orWhere('phone', 'like', "%{$q}%");
                    })
                    ->orWhereHas('paiement', function ($p) use ($q) {
                        $p->where('numero', 'like', "%{$q}%")
                          ->orWhere('reference', 'like', "%{$q}%");
                    });
            });
        }

        $commandes = $commandesQuery->get();

        // 1. STATISTIQUES GLOBALES
        $toutesCommandes = Commande::with(['paiement'])->get();
        $ventesGlobales = Paiement::where('statut', 'vérifié')->sum('montant');
        $nbCommandesTotal = $toutesCommandes->where('statut', '!=', 'annulée')->count();

        // 2. TABLEAU JOURNALIER DES VENTES
        $commandesJour = Commande::with(['customer', 'paiement', 'livraison.quartier', 'lignes.arrivage.produit'])
            ->whereDate('created_at', $carbonDate->toDateString())
            ->latest()
            ->get();

        $ventesJourTotal = $commandesJour->where('statut', '!=', 'annulée')->sum(fn ($c) => $c->paiement?->montant ?? 0);
        $ventesJourEncaissees = $commandesJour->filter(fn ($c) => $c->paiement?->statut === 'vérifié')->sum(fn ($c) => $c->paiement?->montant ?? 0);
        $ventesJourEnAttente = $commandesJour->filter(fn ($c) => $c->paiement?->statut === 'en attente')->sum(fn ($c) => $c->paiement?->montant ?? 0);
        $nbCommandesJour = $commandesJour->where('statut', '!=', 'annulée')->count();
        $kgVendusJour = $commandesJour->where('statut', '!=', 'annulée')
            ->flatMap->lignes
            ->sum('quantite');

        // Bilan des espèces vendues pour la journée choisie
        $especesVenduesJour = LigneCommande::join('commandes', 'commandes.id', '=', 'ligne_commandes.commande_id')
            ->join('arrivages', 'arrivages.id', '=', 'ligne_commandes.arrivage_id')
            ->join('produits', 'produits.id', '=', 'arrivages.produit_id')
            ->whereDate('commandes.created_at', $carbonDate->toDateString())
            ->where('commandes.statut', '!=', 'annulée')
            ->groupBy('produits.id', 'produits.nom', 'produits.unite')
            ->selectRaw('produits.id, produits.nom, produits.unite, SUM(ligne_commandes.quantite) as total_qte, SUM(ligne_commandes.quantite * ligne_commandes.prix_unitaire) as total_ca')
            ->get();

        // 3. GESTION DES STOCKS & PROVISIONS
        $provisionsEnStock = Arrivage::with('produit.categorie')
            ->where('statut', 'disponible')
            ->where('quantite_disponible', '>', 0)
            ->latest('arrive_le')
            ->get();

        $provisionsEnMer = Arrivage::with('produit.categorie')
            ->where('statut', 'annoncé')
            ->latest('arrive_le')
            ->get();

        // Produits sans stock actif (épuisés ou en rupture)
        $produitsActifsIds = $provisionsEnStock->pluck('produit_id')
            ->merge($provisionsEnMer->pluck('produit_id'))
            ->unique();

        $produitsEpuises = Produit::with('categorie')
            ->whereNotIn('id', $produitsActifsIds)
            ->orderBy('nom')
            ->get();

        $statsProvisions = [
            'especes_en_stock' => $provisionsEnStock->count(),
            'total_kg_stock'   => round($provisionsEnStock->sum('quantite_disponible'), 1),
            'especes_epuisees' => $produitsEpuises->count(),
            'pirogues_en_mer'  => $provisionsEnMer->count(),
        ];

        return view('cocobeach::admin', [
            'categories'           => Categorie::all(),
            'produits'             => Produit::with('categorie')->get(),
            'quartiers'            => Quartier::orderBy('nom')->get(),
            'arrivages'            => Arrivage::with('produit.categorie')->latest('arrive_le')->get(),
            'commandes'            => $commandes,
            'tournee'              => $commandes
                ->filter(fn ($c) => $c->livraison && in_array($c->statut, $actives))
                ->groupBy(fn ($c) => $c->livraison->quartier->nom),
            'notifications'        => Notification::with('customer')->latest()->take(20)->get(),
            'ventes'               => $ventesGlobales,
            'nbCommandes'          => $nbCommandesTotal,
            'quantites'            => LigneCommande::join('commandes', 'commandes.id', '=', 'ligne_commandes.commande_id')
                ->join('arrivages', 'arrivages.id', '=', 'ligne_commandes.arrivage_id')
                ->join('produits', 'produits.id', '=', 'arrivages.produit_id')
                ->where('commandes.statut', '!=', 'annulée')
                ->groupBy('produits.nom', 'produits.unite')
                ->selectRaw('produits.nom, produits.unite, SUM(ligne_commandes.quantite) as q')
                ->get(),

            // Nouveautés demandées :
            'dateVente'            => $dateVente,
            'commandesJour'        => $commandesJour,
            'ventesJourTotal'      => $ventesJourTotal,
            'ventesJourEncaissees' => $ventesJourEncaissees,
            'ventesJourEnAttente'  => $ventesJourEnAttente,
            'nbCommandesJour'      => $nbCommandesJour,
            'kgVendusJour'         => $kgVendusJour,
            'especesVenduesJour'   => $especesVenduesJour,
            'provisionsEnStock'    => $provisionsEnStock,
            'provisionsEnMer'      => $provisionsEnMer,
            'produitsEpuises'      => $produitsEpuises,
            'statsProvisions'      => $statsProvisions,
        ]);
    }

    public function ajusterStock(Request $r, Arrivage $arrivage)
    {
        $d = $r->validate([
            'quantite' => 'required|numeric|min:0',
        ]);

        $qte = (float) $d['quantite'];
        $arrivage->quantite_disponible = $qte;
        if ($qte <= 0) {
            $arrivage->statut = 'épuisé';
        } elseif ($arrivage->statut === 'épuisé') {
            $arrivage->statut = 'disponible';
        }
        $arrivage->save();

        return back()->with('ok', "Stock de {$arrivage->produit->nom} mis à jour : {$qte} {$arrivage->produit->unite}.");
    }

    public function reapprovisionner(Request $r, Produit $produit)
    {
        $d = $r->validate([
            'quantite_disponible' => 'required|numeric|min:0.5',
            'statut'              => 'required|in:disponible,annoncé',
        ]);

        Arrivage::create([
            'produit_id'          => $produit->id,
            'quantite_disponible' => (float) $d['quantite_disponible'],
            'arrive_le'           => now(),
            'statut'              => $d['statut'],
        ]);

        return back()->with('ok', "Réapprovisionnement réussi : {$d['quantite_disponible']} {$produit->unite} de {$produit->nom} ajoutés.");
    }

    public function produit(Request $r)
    {
        $d = $r->validate([
            'nom'          => 'required|string|max:120',
            'categorie_id' => 'required|exists:categories_poisson,id',
            'unite'        => 'required|in:kg,tas,unité',
            'prix'         => 'required|integer|min:0',
            'photo'        => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('photo')) {
            $d['photo'] = $r->file('photo')->store('produits', 'public');
        }

        Produit::create($d);

        return back()->with('ok', 'Produit ajouté avec succès.');
    }

    public function modifierProduit(Request $r, Produit $produit)
    {
        $d = $r->validate([
            'nom'   => 'required|string|max:120',
            'unite' => 'required|in:kg,tas,unité',
            'prix'  => 'required|integer|min:0',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('photo')) {
            $d['photo'] = $r->file('photo')->store('produits', 'public');
        }

        $produit->update($d);

        return back()->with('ok', 'Produit modifié.');
    }

    public function supprimerProduit(Produit $produit)
    {
        $hasOrders = Commande::whereHas('lignes.arrivage', fn ($q) => $q->where('produit_id', $produit->id))->exists();

        if ($hasOrders) {
            $produit->arrivages()->update(['statut' => 'clôturé', 'quantite_disponible' => 0]);
            $produit->update(['archive' => true]);
            return back()->with('ok', "{$produit->nom} a été supprimé du catalogue (l'historique de ses commandes passées est conservé).");
        }

        $produit->arrivages()->delete();
        $nom = $produit->nom;
        $produit->delete();

        return back()->with('ok', "{$nom} a été supprimé définitivement du catalogue.");
    }

    public function quartier(Request $r)
    {
        $d = $r->validate([
            'nom'             => 'required|string|max:120',
            'frais_livraison' => 'required|integer|min:2000|max:4000',
        ]);

        Quartier::updateOrCreate(
            ['nom' => $d['nom']],
            ['frais_livraison' => $d['frais_livraison']]
        );

        return back()->with('ok', 'Quartier enregistré.');
    }

    public function arrivage(Request $r)
    {
        $d = $r->validate([
            'produit_id'          => 'required|exists:produits,id',
            'quantite_disponible' => 'required|numeric|min:0.5',
            'arrive_le'           => 'required|date',
            'statut'              => 'required|in:annoncé,disponible',
        ]);

        Arrivage::create($d);

        return back()->with('ok', 'Arrivage publié en boutique.');
    }

    public function confirmerArrivage(Arrivage $arrivage)
    {
        $arrivage->update([
            'statut' => 'disponible',
            'arrive_le' => now(),
        ]);

        // Prévenir automatiquement tous les clients ayant précommandé cet arrivage
        $commandesPrecommandees = Commande::where('precommande', true)
            ->whereHas('lignes', fn ($q) => $q->where('arrivage_id', $arrivage->id))
            ->get();

        foreach ($commandesPrecommandees as $cmd) {
            Notification::pour(
                $cmd,
                "Arrivage débarqué : Le poisson {$arrivage->produit->nom} de votre précommande n°{$cmd->id} vient d'arriver au débarcadère de Cocobeach."
            );
        }

        $nb = $commandesPrecommandees->count();

        $message = $nb > 0
            ? "L'arrivage est désormais disponible ! {$nb} client(s) ayant précommandé ont été notifiés."
            : "L'arrivage est désormais disponible en vente directe au débarcadère !";

        return back()->with('ok', $message);
    }

    public function cloturer(Arrivage $arrivage)
    {
        $arrivage->update(['statut' => 'clôturé']);

        return back()->with('ok', 'Arrivage clôturé.');
    }

    public function verifierPaiement(Commande $commande)
    {
        $commande->paiement->update(['statut' => 'vérifié']);
        if ($commande->statut === 'commande reçue') {
            $commande->update(['statut' => 'confirmée']);
        }
        Notification::pour($commande, "Paiement reçu : votre commande n°{$commande->id} est confirmée.");

        return back()->with('ok', 'Paiement vérifié, commande confirmée.');
    }

    public function statutPaiement(Request $r, Commande $commande)
    {
        $s = $r->validate([
            'statut' => 'required|in:' . implode(',', Paiement::STATUTS),
        ])['statut'];

        $commande->paiement->update(['statut' => $s]);

        if ($s === 'vérifié') {
            if ($commande->statut === 'commande reçue') {
                $commande->update(['statut' => 'confirmée']);
            }
            Notification::pour($commande, "Paiement vérifié : votre commande n°{$commande->id} est confirmée.");
        } elseif ($s === 'échoué') {
            $this->restaurerStock($commande);
            $commande->update(['statut' => 'annulée']);
            Notification::pour($commande, "Votre paiement pour la commande n°{$commande->id} a échoué (référence non conforme). La commande est annulée.");
        } elseif ($s === 'remboursé') {
            $this->restaurerStock($commande);
            $commande->update(['statut' => 'annulée']);
            Notification::pour($commande, "Le paiement de votre commande n°{$commande->id} vous a été remboursé.");
        }

        return back()->with('ok', "Statut du paiement mis à jour : {$s}.");
    }

    public function statut(Request $r, Commande $commande)
    {
        $s = $r->validate([
            'statut' => 'required|in:' . implode(',', Commande::STATUTS),
        ])['statut'];

        if ($s === 'annulée' && $commande->statut !== 'annulée') {
            $this->restaurerStock($commande);
        }

        $commande->update(['statut' => $s]);

        if ($commande->livraison && in_array($s, ['en cours de livraison', 'livrée'])) {
            $commande->livraison->update(['statut' => $s]);
        }

        Notification::pour($commande, "Votre commande n°{$commande->id} est : {$s}.");

        return back()->with('ok', 'Statut de commande mis à jour.');
    }

    public function livreur(Request $r, Commande $commande)
    {
        abort_unless($commande->livraison, 404);
        $d = $r->validate([
            'livreur_nom'       => 'required|string|max:120',
            'livreur_telephone' => 'required|string|max:30',
        ]);

        $commande->livraison->update($d);

        return back()->with('ok', 'Livreur affecté à la commande.');
    }

    public function affecterLivreurQuartier(Request $r)
    {
        $d = $r->validate([
            'quartier_id'       => 'required|exists:quartiers,id',
            'livreur_nom'       => 'required|string|max:120',
            'livreur_telephone' => 'required|string|max:30',
        ]);

        $actives = ['confirmée', 'en préparation', 'en cours de livraison'];
        $nb = Livraison::where('quartier_id', $d['quartier_id'])
            ->whereHas('commande', fn ($q) => $q->whereIn('statut', $actives))
            ->update([
                'livreur_nom'       => $d['livreur_nom'],
                'livreur_telephone' => $d['livreur_telephone'],
            ]);

        $quartier = Quartier::find($d['quartier_id']);

        return back()->with('ok', "Livreur {$d['livreur_nom']} affecté à {$nb} commande(s) du quartier {$quartier->nom}.");
    }

    public function feuilleTournee()
    {
        $actives = ['confirmée', 'en préparation', 'en cours de livraison'];
        $commandes = Commande::with(['customer', 'paiement', 'livraison.quartier', 'lignes.arrivage.produit'])
            ->whereHas('livraison')
            ->whereIn('statut', $actives)
            ->latest()
            ->get();

        $tournee = $commandes->groupBy(fn ($c) => $c->livraison->quartier->nom);

        return view('cocobeach::feuille-tournee', compact('tournee'));
    }

    public function supprimerCommande(Commande $commande)
    {
        if ($commande->statut !== 'annulée') {
            $this->restaurerStock($commande);
        }
        $num = $commande->id;
        $commande->delete();

        return back()->with('ok', "La commande #{$num} a été supprimée avec succès.");
    }

    protected function restaurerStock(Commande $commande): void
    {
        foreach ($commande->lignes as $l) {
            $a = $l->arrivage;
            if ($a) {
                $a->quantite_disponible += $l->quantite;
                if ($a->statut === 'épuisé') {
                    $a->statut = 'disponible';
                }
                $a->save();
            }
        }
    }
}
