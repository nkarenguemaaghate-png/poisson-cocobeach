<?php

namespace Cocobeach\PoissonFrais\Http\Controllers;

use App\Http\Controllers\Controller;
use Cocobeach\PoissonFrais\Models\Arrivage;
use Cocobeach\PoissonFrais\Models\Categorie;
use Cocobeach\PoissonFrais\Models\Commande;
use Cocobeach\PoissonFrais\Models\Notification;
use Cocobeach\PoissonFrais\Models\Paiement;
use Cocobeach\PoissonFrais\Models\Panier;
use Cocobeach\PoissonFrais\Models\Produit;
use Cocobeach\PoissonFrais\Models\Quartier;
use Cocobeach\PoissonFrais\Support\ChefCuisto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Webkul\Customer\Models\Customer;

class BoutiqueController extends Controller
{
    /**
     * Retourne le client connecté (ou synchronise automatiquement un profil client si c'est l'admin qui teste la boutique).
     */
    protected function customer(): ?Customer
    {
        if (auth()->guard('customer')->check()) {
            return auth()->guard('customer')->user();
        }

        if (auth()->guard('admin')->check()) {
            $admin = auth()->guard('admin')->user();
            $customer = Customer::where('email', $admin->email)->first();

            if (! $customer) {
                // Le téléphone est unique : on en génère un libre si '074000000' est déjà pris
                $phone = '074000000';
                if (Customer::where('phone', $phone)->exists()) {
                    do {
                        $phone = '0740' . random_int(10000, 99999);
                    } while (Customer::where('phone', $phone)->exists());
                }

                $customer = Customer::create([
                    'email'             => $admin->email,
                    'first_name'        => $admin->name,
                    'last_name'         => '(Admin)',
                    'phone'             => $phone,
                    'password'          => $admin->password ?: Hash::make('2023 Nguema'),
                    'status'            => 1,
                    'is_verified'       => 1,
                    'customer_group_id' => 2,
                    'channel_id'        => 1,
                ]);
            }
            auth()->guard('customer')->login($customer);

            return $customer;
        }

        return null;
    }

    /**
     * Synchronise le panier en session avec la table `paniers` / `ligne_paniers` si le client est connecté.
     */
    public static function getCartSummary(): array
    {
        $sessionCart = session('cocobeach_cart', []);

        if (auth()->guard('customer')->check()) {
            $customerId = auth()->guard('customer')->id();
            $panier = Panier::with('lignes')->firstOrCreate(['customer_id' => $customerId]);

            if (! empty($sessionCart)) {
                foreach ($sessionCart as $arrivageId => $qte) {
                    if (Arrivage::where('id', $arrivageId)->exists()) {
                        $ligne = $panier->lignes()->firstOrNew(['arrivage_id' => $arrivageId]);
                        $ligne->quantite = max((float) $qte, (float) ($ligne->quantite ?? 0));
                        $ligne->save();
                    }
                }
                session()->forget('cocobeach_cart');
                $panier->load('lignes');
            }

            $map = [];
            foreach ($panier->lignes as $l) {
                $map[$l->arrivage_id] = (float) $l->quantite;
            }
        } else {
            $map = $sessionCart;
        }

        if (empty($map)) {
            return ['items' => collect(), 'count' => 0, 'subtotal' => 0];
        }

        $arrivages = Arrivage::with('produit.categorie')
            ->whereIn('id', array_keys($map))
            ->get()
            ->keyBy('id');

        $items = collect();
        $subtotal = 0;

        foreach ($map as $arrivageId => $qte) {
            if ($a = $arrivages->get($arrivageId)) {
                $lineTotal = round($qte * $a->produit->prix);
                $subtotal += $lineTotal;
                $items->push((object) [
                    'arrivage_id' => $a->id,
                    'arrivage'    => $a,
                    'produit'     => $a->produit,
                    'quantite'    => (float) $qte,
                    'sous_total'  => (int) $lineTotal,
                ]);
            }
        }

        return [
            'items'    => $items,
            'count'    => $items->count(),
            'subtotal' => (int) $subtotal,
        ];
    }

    public function bienvenue(Request $r)
    {
        // Mémorise que la page de bienvenue a bien été vue : l'accueil devient accessible
        $r->session()->put(\Cocobeach\PoissonFrais\Http\Middleware\EnsureBienvenueVue::SESSION_KEY, true);

        return view('cocobeach::bienvenue');
    }

    public function accueil(Request $r)
    {
        if (! $r->filled('categorie') && ! $r->filled('q') && ! $r->filled('disponibilite')) {
            [$categories, $produits, $statsArrivages] = Cache::remember('cb_home_catalog', 60, function () {
                $categories = Categorie::withCount('produits')->get();
                $produits = Produit::with(['categorie', 'arrivagesActifs'])->get();
                $statsArrivages = [
                    'disponibles' => Arrivage::where('statut', 'disponible')->where('quantite_disponible', '>', 0)->count(),
                    'annonces'    => Arrivage::where('statut', 'annoncé')->where('quantite_disponible', '>', 0)->count(),
                ];

                return [$categories, $produits, $statsArrivages];
            });

            return view('cocobeach::accueil', compact('categories', 'produits', 'statsArrivages'));
        }

        $categories = Categorie::withCount('produits')->get();

        $query = Produit::with(['categorie', 'arrivagesActifs']);

        if ($r->filled('categorie')) {
            $query->where('categorie_id', (int) $r->categorie);
        }

        if ($r->filled('q')) {
            $search = trim($r->q);
            $query->where('nom', 'like', "%{$search}%");
        }

        $produits = $query->get();

        if ($r->filled('disponibilite')) {
            $filtre = $r->disponibilite;
            $produits = $produits->filter(function (Produit $p) use ($filtre) {
                $a = $p->arrivage_principal;
                if ($filtre === 'disponible') {
                    return $a && $a->statut === 'disponible';
                }
                if ($filtre === 'annonce') {
                    return $a && $a->statut === 'annoncé';
                }

                return true;
            });
        }

        $statsArrivages = [
            'disponibles' => Arrivage::where('statut', 'disponible')->where('quantite_disponible', '>', 0)->count(),
            'annonces'    => Arrivage::where('statut', 'annoncé')->where('quantite_disponible', '>', 0)->count(),
        ];

        return view('cocobeach::accueil', compact('categories', 'produits', 'statsArrivages'));
    }

    public function pecheDuJour(Request $r)
    {
        $categories = Categorie::withCount('produits')->get();
        $query = Produit::with(['categorie', 'arrivagesActifs']);

        if ($r->filled('categorie')) {
            $query->where('categorie_id', (int) $r->categorie);
        }

        if ($r->filled('q')) {
            $search = trim($r->q);
            $query->where('nom', 'like', "%{$search}%");
        }

        $produits = $query->get();

        if ($r->filled('disponibilite')) {
            $filtre = $r->disponibilite;
            $produits = $produits->filter(function (Produit $p) use ($filtre) {
                $a = $p->arrivage_principal;
                if ($filtre === 'disponible') {
                    return $a && $a->statut === 'disponible';
                }
                if ($filtre === 'annonce') {
                    return $a && $a->statut === 'annoncé';
                }

                return true;
            });
        }

        $statsArrivages = [
            'disponibles' => Arrivage::where('statut', 'disponible')->where('quantite_disponible', '>', 0)->count(),
            'annonces'    => Arrivage::where('statut', 'annoncé')->where('quantite_disponible', '>', 0)->count(),
        ];

        return view('cocobeach::peche-du-jour', compact('categories', 'produits', 'statsArrivages'));
    }

    public function ficheProduit(Produit $produit)
    {
        $produit->load(['categorie', 'arrivagesActifs']);
        $arrivage = $produit->arrivage_principal;

        return view('cocobeach::produit', compact('produit', 'arrivage'));
    }

    public function ajouter(Request $r)
    {
        if ($r->filled('produit_id') && ! $r->filled('arrivage_id')) {
            $produit = Produit::findOrFail($r->produit_id);
            $arrivage = $produit->arrivage_principal;
            if (! $arrivage) {
                $arrivage = Arrivage::create([
                    'produit_id'          => $produit->id,
                    'quantite_disponible' => 30,
                    'arrive_le'           => now()->addHours(2),
                    'statut'              => 'annoncé',
                ]);
            }
            $r->merge(['arrivage_id' => $arrivage->id]);
        }

        $d = $r->validate([
            'arrivage_id' => 'required|exists:arrivages,id',
            'quantite'    => 'required|numeric|min:0.5',
        ]);

        $arrivage = Arrivage::with('produit')->findOrFail($d['arrivage_id']);

        if (! in_array($arrivage->statut, ['disponible', 'annoncé']) || $arrivage->quantite_disponible <= 0) {
            return back()->withErrors('Cet arrivage n’est plus disponible.');
        }

        $customer = $this->customer();

        if ($customer) {
            $panier = Panier::firstOrCreate(['customer_id' => $customer->id]);
            $ligne = $panier->lignes()->firstOrNew(['arrivage_id' => $arrivage->id]);
            $nouvelleQte = min((float) $arrivage->quantite_disponible, (float) ($ligne->quantite ?? 0) + (float) $d['quantite']);
            $ligne->quantite = $nouvelleQte;
            $ligne->save();
        } else {
            $cart = session('cocobeach_cart', []);
            $actuel = (float) ($cart[$arrivage->id] ?? 0);
            $cart[$arrivage->id] = min((float) $arrivage->quantite_disponible, $actuel + (float) $d['quantite']);
            session(['cocobeach_cart' => $cart]);
        }

        $msg = "{$arrivage->produit->nom} ({$d['quantite']} {$arrivage->produit->unite}) ajouté à votre panier.";

        if ($r->wantsJson() || $r->ajax()) {
            $summary = self::getCartSummary();
            return response()->json([
                'success'            => true,
                'message'            => $msg,
                'count'              => $summary['count'],
                'subtotal'           => $summary['subtotal'],
                'subtotal_formatted' => number_format($summary['subtotal'], 0, ',', ' ') . ' FCFA',
            ]);
        }

        if ($r->boolean('redirect_panier')) {
            return redirect()->route('cocobeach.panier')->with('ok', $msg);
        }

        return back()->with('ok', $msg);
    }

    public function majQuantite(Request $r)
    {
        $d = $r->validate([
            'arrivage_id' => 'required|exists:arrivages,id',
            'quantite'    => 'required|numeric|min:0',
        ]);

        $arrivage = Arrivage::findOrFail($d['arrivage_id']);
        $qte = min((float) $arrivage->quantite_disponible, (float) $d['quantite']);
        $customer = $this->customer();

        if ($customer) {
            $panier = Panier::firstOrCreate(['customer_id' => $customer->id]);
            if ($qte <= 0) {
                $panier->lignes()->where('arrivage_id', $arrivage->id)->delete();
            } else {
                $panier->lignes()->updateOrCreate(
                    ['arrivage_id' => $arrivage->id],
                    ['quantite' => $qte]
                );
            }
        } else {
            $cart = session('cocobeach_cart', []);
            if ($qte <= 0) {
                unset($cart[$arrivage->id]);
            } else {
                $cart[$arrivage->id] = $qte;
            }
            session(['cocobeach_cart' => $cart]);
        }

        return back()->with('ok', 'Quantité mise à jour.');
    }

    public function retirer($arrivageId)
    {
        $customer = $this->customer();

        if ($customer) {
            $panier = Panier::where('customer_id', $customer->id)->first();
            $panier?->lignes()->where('arrivage_id', $arrivageId)->delete();
        }

        $cart = session('cocobeach_cart', []);
        unset($cart[$arrivageId]);
        session(['cocobeach_cart' => $cart]);

        return back()->with('ok', 'Article retiré du panier.');
    }

    public function panier()
    {
        $this->customer();
        $summary = self::getCartSummary();

        return view('cocobeach::panier', [
            'lignes'   => $summary['items'],
            'subtotal' => $summary['subtotal'],
        ]);
    }

    public function checkout()
    {
        $customer = $this->customer();
        $summary = self::getCartSummary();

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cocobeach.panier')
                ->withErrors('Votre panier est vide. Ajoutez un poisson avant de passer commande.');
        }

        return view('cocobeach::commande', [
            'lignes'    => $summary['items'],
            'subtotal'  => $summary['subtotal'],
            'quartiers' => Quartier::orderBy('frais_livraison')->orderBy('nom')->get(),
            'customer'  => $customer,
        ]);
    }

    public function commander(Request $r)
    {
        $customer = $this->customer();

        if (! $customer) {
            $cleanPhone = preg_replace('/\D/', '', (string) $r->input('numero'));
            if (empty($cleanPhone) || strlen($cleanPhone) < 7) {
                return back()->withInput()->withErrors(['numero' => 'Veuillez saisir votre numéro WhatsApp Gabon (9 chiffres, ex: 077 12 34 56) pour la livraison.']);
            }

            // Retrouver ou créer automatiquement le compte client sans mot de passe ni email imposé
            $customer = Customer::where('phone', $cleanPhone)
                ->orWhere('phone', $r->input('numero'))
                ->orWhere('phone', 'like', '%' . substr($cleanPhone, -8))
                ->first();

            if (! $customer) {
                $nomDestinataire = trim((string) $r->input('nom_destinataire', 'Client Cocobeach'));
                if (empty($nomDestinataire)) {
                    $nomDestinataire = 'Client Cocobeach';
                }
                $parts = explode(' ', $nomDestinataire, 2);
                $firstName = $parts[0] ?: 'Client';
                $lastName = $parts[1] ?? 'Cocobeach';
                $generatedEmail = 'whatsapp.' . $cleanPhone . '@cocobeach.ga';

                $existingByEmail = Customer::where('email', $generatedEmail)->first();
                if ($existingByEmail) {
                    $customer = $existingByEmail;
                } else {
                    $customer = Customer::create([
                        'first_name'        => $firstName,
                        'last_name'         => $lastName,
                        'phone'             => $cleanPhone,
                        'email'             => $generatedEmail,
                        'password'          => Hash::make('Cocobeach' . $cleanPhone . '!'),
                        'status'            => 1,
                        'is_verified'       => 1,
                        'customer_group_id' => 2,
                        'channel_id'        => 1,
                    ]);
                }
            }

            // Connecter automatiquement le client sans interrompre son achat
            auth()->guard('customer')->login($customer);
        }

        $d = $r->validate([
            'mode'             => 'required|in:livraison,retrait',
            'quartier_id'      => 'required_if:mode,livraison|nullable|exists:quartiers,id',
            'quartier_saisi'   => 'nullable|string|max:120',
            'nom_destinataire' => 'nullable|string|max:120',
            'ville'            => 'nullable|string|max:80',
            'adresse_repere'   => 'nullable|string|max:255',
            'instructions'     => 'nullable|string|max:255',
            'creneau'          => 'nullable|string|max:100',
            'operateur'        => 'nullable|string|max:50',
            'numero'           => 'required|string|max:20',
            'reference'        => 'nullable|string|max:60',
        ]);

        if (empty($d['operateur'])) {
            $d['operateur'] = 'Mobile Money';
        }
        if (empty($d['reference'])) {
            $d['reference'] = 'Preuve sur WhatsApp';
        }

        $summary = self::getCartSummary();

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cocobeach.panier')->withErrors('Votre panier est vide.');
        }

        $cmd = DB::transaction(function () use ($d, $summary, $customer) {
            $sous = 0;
            $items = [];

            foreach ($summary['items'] as $l) {
                $a = Arrivage::with('produit')->lockForUpdate()->find($l->arrivage_id);
                if (! $a || ! in_array($a->statut, ['annoncé', 'disponible']) || $l->quantite > $a->quantite_disponible) {
                    throw ValidationException::withMessages([
                        'panier' => "Stock insuffisant pour {$a?->produit?->nom} (disponible : {$a?->quantite_disponible}).",
                    ]);
                }
                $items[] = [$a, $l->quantite];
                $sous += $l->quantite * $a->produit->prix;
            }

            $q = $d['mode'] === 'livraison' ? Quartier::find($d['quartier_id']) : null;
            $frais = $q->frais_livraison ?? 0;

            $cmd = Commande::create([
                'customer_id'    => $customer->id,
                'mode_livraison' => $d['mode'],
                'precommande'    => collect($items)->contains(fn ($i) => $i[0]->statut === 'annoncé'),
            ]);

            foreach ($items as [$a, $qte]) {
                $cmd->lignes()->create([
                    'arrivage_id'   => $a->id,
                    'quantite'      => $qte,
                    'prix_unitaire' => $a->produit->prix,
                ]);
                $a->quantite_disponible -= $qte;
                if ($a->quantite_disponible <= 0) {
                    $a->statut = 'épuisé';
                }
                $a->save();
            }

            $cmd->paiement()->create([
                'operateur' => $d['operateur'],
                'numero'    => $d['numero'],
                'reference' => $d['reference'],
                'montant'   => (int) round($sous + $frais),
            ]);

            if ($q) {
                $detailAdresse = $d['adresse_repere'] ?? null;
                if (! empty($d['instructions'])) {
                    $detailAdresse = ($detailAdresse ? $detailAdresse . ' — ' : '') . 'Instructions : ' . $d['instructions'];
                }
                if (! empty($d['creneau'])) {
                    $detailAdresse = ($detailAdresse ? $detailAdresse . ' — ' : '') . 'Créneau : ' . $d['creneau'];
                }

                $cmd->livraison()->create([
                    'quartier_id'    => $q->id,
                    'frais'          => $frais,
                    'quartier_saisi' => $d['quartier_saisi'] ?? $q->nom,
                    'adresse_detail' => $detailAdresse,
                ]);
            }

            Panier::where('customer_id', $customer->id)->first()?->lignes()->delete();
            session()->forget('cocobeach_cart');

            if (empty($customer->phone)) {
                $customer->forceFill(['phone' => $d['numero']])->save();
            }

            return $cmd;
        });

        $quartierTexte = $cmd->livraison?->quartier_saisi ?? $cmd->livraison?->quartier?->nom ?? 'Cocobeach';
        Notification::pour($cmd, "Commande n°{$cmd->id} reçue pour {$quartierTexte}. Nous vérifions votre paiement {$d['operateur']}.");

        return redirect()->route('cocobeach.mes-commandes')
            ->with('ok', "Votre commande n°{$cmd->id} a bien été enregistrée ! Notre équipe vérifie votre paiement.");
    }

    public function mesCommandes(Request $request)
    {
        $customer = $this->customer();
        $queryPhone = trim((string) $request->input('telephone', ''));
        $queryCode = trim((string) $request->input('code', ''));

        // 1. Recherche par numéro de téléphone saisi
        if (! empty($queryPhone)) {
            $clean = preg_replace('/\D/', '', $queryPhone);
            session(['guest_phone' => $queryPhone]);
            $commandes = Commande::with(['paiement', 'lignes.arrivage.produit', 'livraison.quartier', 'customer'])
                ->where(function ($q) use ($queryPhone, $clean) {
                    $q->whereHas('customer', function ($cq) use ($queryPhone, $clean) {
                        $cq->where('phone', 'like', "%{$queryPhone}%");
                        if (! empty($clean) && strlen($clean) >= 6) {
                            $cq->orWhere('phone', 'like', "%{$clean}%")
                               ->orWhere('phone', 'like', '%' . substr($clean, -8));
                        }
                    })->orWhereHas('paiement', function ($pq) use ($queryPhone, $clean) {
                        $pq->where('numero', 'like', "%{$queryPhone}%");
                        if (! empty($clean) && strlen($clean) >= 6) {
                            $pq->orWhere('numero', 'like', "%{$clean}%")
                               ->orWhere('numero', 'like', '%' . substr($clean, -8));
                        }
                    });
                })
                ->latest()
                ->get();
        }
        // 2. Recherche par numéro de commande
        elseif (! empty($queryCode)) {
            $cleanCode = preg_replace('/\D/', '', $queryCode);
            $commandes = Commande::with(['paiement', 'lignes.arrivage.produit', 'livraison.quartier', 'customer'])
                ->where('id', $cleanCode ?: $queryCode)
                ->latest()
                ->get();
        }
        // 3. Client connecté (authentifié ou session admin)
        elseif ($customer) {
            $commandes = Commande::with(['paiement', 'lignes.arrivage.produit', 'livraison.quartier', 'customer'])
                ->where('customer_id', $customer->id)
                ->latest()
                ->get();

            // Si c'est l'administrateur et qu'il n'a pas encore de commande de test personnelle,
            // on affiche les dernières commandes enregistrées pour prévisualiser l'interface
            if ($commandes->isEmpty() && auth()->guard('admin')->check()) {
                $commandes = Commande::with(['paiement', 'lignes.arrivage.produit', 'livraison.quartier', 'customer'])
                    ->latest()
                    ->take(10)
                    ->get();
            }
        }
        // 4. Visiteur non connecté : vérifier s'il a passé des commandes dans sa session actuelle
        else {
            $sessionIds = (array) session('mes_commandes_ids', []);
            $guestPhone = session('guest_phone');

            if (! empty($sessionIds)) {
                $commandes = Commande::with(['paiement', 'lignes.arrivage.produit', 'livraison.quartier', 'customer'])
                    ->whereIn('id', $sessionIds)
                    ->latest()
                    ->get();
            } elseif (! empty($guestPhone)) {
                $clean = preg_replace('/\D/', '', $guestPhone);
                $commandes = Commande::with(['paiement', 'lignes.arrivage.produit', 'livraison.quartier', 'customer'])
                    ->where(function ($q) use ($guestPhone, $clean) {
                        $q->whereHas('customer', function ($cq) use ($guestPhone, $clean) {
                            $cq->where('phone', 'like', "%{$guestPhone}%")
                               ->orWhere('phone', 'like', '%' . substr($clean, -8));
                        })->orWhereHas('paiement', function ($pq) use ($guestPhone, $clean) {
                            $pq->where('numero', 'like', "%{$guestPhone}%")
                               ->orWhere('numero', 'like', '%' . substr($clean, -8));
                        });
                    })
                    ->latest()
                    ->get();
            } else {
                $commandes = collect();
            }
        }

        return view('cocobeach::mes-commandes', compact('commandes'));
    }

    public function supprimerCommande(Commande $commande)
    {
        $customer = $this->customer();

        if (! $customer || (int) $commande->customer_id !== (int) $customer->id) {
            return back()->withErrors("Vous n'êtes pas autorisé à modifier cette commande.");
        }

        if ($commande->statut === 'livrée') {
            return back()->withErrors("Cette commande a déjà été livrée et ne peut plus être annulée.");
        }

        // Si la commande est déjà annulée ou si demande explicite de purge définitive
        if (request('definitive') == '1' || $commande->statut === 'annulée') {
            $num = $commande->id;
            if ($commande->statut !== 'annulée') {
                $this->restaurerStock($commande);
            }
            $commande->delete();

            return redirect()->route('cocobeach.mes-commandes')
                ->with('ok', "La commande n°{$num} a été définitivement supprimée de votre historique.");
        }

        // Annulation et remise en stock
        $this->restaurerStock($commande);
        $commande->statut = 'annulée';
        if ($commande->paiement && $commande->paiement->statut === 'en attente') {
            $commande->paiement->statut = 'échoué';
            $commande->paiement->save();
        }
        $commande->save();

        return redirect()->route('cocobeach.mes-commandes')
            ->with('ok', "Votre commande n°{$commande->id} a bien été annulée et supprimée de vos commandes en cours.");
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

    public function profil()
    {
        $customer = $this->customer();

        if (! $customer) {
            return redirect()->route('cocobeach.login')
                ->with('warning', 'Connectez-vous pour accéder à votre profil client.');
        }

        $commandesCount = Commande::where('customer_id', $customer->id)->count();
        $totalDepense = (int) Paiement::whereHas('commande', function ($q) use ($customer) {
            $q->where('customer_id', $customer->id);
        })->sum('montant');
        $pointsFidelite = (int) floor($totalDepense / 1000); // 1 point par tranche de 1 000 FCFA

        $derniereLivraison = Commande::where('customer_id', $customer->id)
            ->whereHas('livraison')
            ->with('livraison')
            ->latest()
            ->first()?->livraison;

        $quartiers = Quartier::orderBy('nom')->get();

        return view('cocobeach::profil', compact('customer', 'commandesCount', 'totalDepense', 'pointsFidelite', 'derniereLivraison', 'quartiers'));
    }

    public function majAdresse(Request $r)
    {
        $customer = $this->customer();
        if (! $customer) {
            return redirect()->route('cocobeach.login');
        }

        $d = $r->validate([
            'quartier_saisi' => 'required|string|max:120',
            'adresse_detail' => 'nullable|string|max:255',
        ]);

        session([
            'cb_default_quartier' => $d['quartier_saisi'],
            'cb_default_repere'   => $d['adresse_detail'] ?? '',
        ]);

        return back()->with('ok', 'Votre adresse de livraison par défaut a été mise à jour.');
    }

    /**
     * Assistant & Chef Cuisto IA Poisson Cocobeach (Expert Cuisine Africaine & Gabonaise)
     */
    public function assistantIA(Request $r)
    {
        $message = trim((string) $r->input('message', ''));
        $lower = mb_strtolower($message, 'UTF-8');
        $customer = $this->customer();

        if (empty($message)) {
            return response()->json([
                'reply' => "Mbolo ! 👨‍🍳 Je suis le **Chef Cuisto**, votre expert en cuisine gabonaise et africaine.\n\nJe vous donne des conseils pour tirer le meilleur de chaque aliment : recettes de poissons et fruits de mer, produits du terroir (odika, nyembwe, saka-saka, bobolo, plantain...), astuces de fraîcheur, de conservation et d'accompagnements. Que souhaitez-vous cuisiner ?",
                'quick_replies' => ChefCuisto::QUICK_DEFAULT,
            ]);
        }

        // 1. Suivi de commande explicite par numéro (ex: "commande 481", "suivi 12")
        if (preg_match('/commande|colis|livraison|suivi/i', $lower) && preg_match('/\b(\d{1,5})\b/', $lower, $matches) && !str_contains($lower, 'cuisin') && !str_contains($lower, 'recette')) {
            $cmdId = (int) $matches[1];
            $cmd = Commande::with(['lignes.arrivage.produit', 'livraison.quartier', 'paiement'])->find($cmdId);
            if ($cmd) {
                $statut = ucfirst($cmd->statut);
                $lignesStr = $cmd->lignes->map(fn($l) => "{$l->quantite} {$l->arrivage->produit->unite} de {$l->arrivage->produit->nom}")->join(', ');
                $dest = $cmd->livraison ? "vers {$cmd->livraison->quartier_saisi} ({$cmd->livraison->quartier?->nom})" : "Retrait au débarcadère";
                return response()->json([
                    'reply' => "🔎 Votre commande n° {$cmd->id} est actuellement : **{$statut}**.\n\n📦 Contenu : {$lignesStr}.\n📍 Destination : {$dest}.\n💳 Montant : " . number_format($cmd->paiement?->montant ?? 0, 0, ',', ' ') . " FCFA.\n\nSouhaitez-vous des conseils de notre Chef pour cuisiner les poissons de cette commande ?",
                    'quick_replies' => ['Comment cuisiner ma commande ?', 'Mes commandes', 'Poissons du jour'],
                ]);
            } else {
                return response()->json([
                    'reply' => "Je n'ai pas trouvé de commande avec le numéro **#{$cmdId}**. Vérifiez votre numéro de commande sur votre espace \"Mes commandes\" ou donnez-moi votre numéro de téléphone.",
                    'quick_replies' => ['Voir mes commandes', 'Aide WhatsApp'],
                ]);
            }
        } elseif (str_contains($lower, 'où est ma commande') || str_contains($lower, 'suivre ma commande')) {
            if ($customer) {
                $latest = Commande::where('customer_id', $customer->id)->latest()->first();
                if ($latest) {
                    return response()->json([
                        'reply' => "🔎 Votre dernière commande **n° {$latest->id}** est au statut : **" . ucfirst($latest->statut) . "**.\n\nVous pouvez consulter tous les détails sur votre page [Mes commandes](/mes-commandes-poisson). Voulez-vous des astuces de cuisson pour vos poissons commandés ?",
                        'quick_replies' => ['Comment cuisiner ma commande ?', 'Voir mes commandes', 'Poissons du jour'],
                    ]);
                }
            }
            return response()->json([
                'reply' => "Pour suivre votre commande, veuillez me donner son numéro (ex : *commande 481*) ou vous connecter à votre compte client.",
                'quick_replies' => ['Se connecter', 'Faire mon marché'],
            ]);
        }

        // 2. CONSEILS DU CHEF CUISTO GABONAIS POUR CUISINER SA COMMANDE
        if (str_contains($lower, 'ma commande') || str_contains($lower, 'ce que j\'ai commandé') || str_contains($lower, 'mes poissons')) {
            if ($customer) {
                $latest = Commande::with('lignes.arrivage.produit')->where('customer_id', $customer->id)->latest()->first();
                if ($latest && $latest->lignes->isNotEmpty()) {
                    $premierPoisson = $latest->lignes->first()->arrivage?->produit?->nom;
                    if ($premierPoisson) {
                        return $this->reponseCulinaireChef(mb_strtolower($premierPoisson, 'UTF-8'), "Félicitations pour votre commande n°{$latest->id} ({$premierPoisson}) ! ");
                    }
                }
            }
        }

        // 3. EXPERT CULINAIRE GABONAIS PAR ESPÈCE DE POISSON
        // Espèces du catalogue (mérou, carangue, mulet, tilapia, mâchoiron, poisson fumé...)
        if ($fiche = ChefCuisto::espece($lower)) {
            return response()->json($fiche);
        }
        // Vérification par poisson demandé
        if (str_contains($lower, 'dorade')) {
            return $this->reponseCulinaireChef('dorade');
        }
        if (str_contains($lower, 'capitaine')) {
            return $this->reponseCulinaireChef('capitaine');
        }
        if (str_contains($lower, 'sole')) {
            return $this->reponseCulinaireChef('sole');
        }
        if (str_contains($lower, 'bossu')) {
            return $this->reponseCulinaireChef('bossu');
        }
        if (str_contains($lower, 'bar ') || str_contains($lower, 'bar,') || str_contains($lower, 'le bar') || str_contains($lower, 'du bar')) {
            return $this->reponseCulinaireChef('bar');
        }
        if (str_contains($lower, 'gamba') || str_contains($lower, 'crevette')) {
            return $this->reponseCulinaireChef('gambas');
        }
        if (str_contains($lower, 'crabe')) {
            return $this->reponseCulinaireChef('crabe');
        }
        if (str_contains($lower, 'béquine') || str_contains($lower, 'bequine') || str_contains($lower, 'barracuda')) {
            return $this->reponseCulinaireChef('bequine');
        }
        if (str_contains($lower, 'sardine')) {
            return $this->reponseCulinaireChef('sardine');
        }

        // 3 bis. Conseils d'expert : produits du terroir (odika, nyembwe, manioc...), techniques et astuces
        if ($conseil = ChefCuisto::sujet($lower)) {
            return response()->json($conseil);
        }

        // 4. Demandes générales de cuisine, recettes ou marinades gabonaises
        if (str_contains($lower, 'recette') || str_contains($lower, 'cuisiner') || str_contains($lower, 'cuisine') || str_contains($lower, 'cuisson') || str_contains($lower, 'ingrédient') || str_contains($lower, 'ingredient') || str_contains($lower, 'marinade') || str_contains($lower, 'braisé') || str_contains($lower, 'braiser') || str_contains($lower, 'bouillon') || str_contains($lower, 'plat')) {
            return response()->json([
                'reply' => "👨‍🍳 **Chef Cuisto Gabonais · Les Règles d'Or pour Réussir votre Poisson :**\n\nEn cuisine gabonaise côtière, chaque poisson a son mode de cuisson de prédilection pour révéler toute sa texture et ses saveurs iodées :\n\n• **Dorade Royale :** Braisée sur braises douces avec marinade à l'olum (*rondelle*) et citron vert.\n• **Capitaine de Mer :** Grillé rapidement à la plancha au poivre blanc ou en court-bouillon délicat.\n• **Sole de Cocobeach :** Poêlée meunière au beurre d'ail moussant et citron vert.\n• **Bossu Frais :** En Pépé Soupe (bouillon pimenté mijoté avec tomates et basilic africain).\n• **Gambas Sauvages :** Sautées vives à l'ail, gingembre et piment doux.\n\nQuel poisson souhaitez-vous que je vous aide à cuisiner en détail ?",
                'quick_replies' => ['Cuisiner la Dorade', 'Cuisiner le Capitaine', 'Cuisiner la Sole', 'Cuisiner le Bossu', 'Cuisiner les Gambas'],
            ]);
        }

        // 5. Poissons disponibles & Prix
        if (str_contains($lower, 'poisson') || str_contains($lower, 'prix') || str_contains($lower, 'disponible') || str_contains($lower, 'marché') || str_contains($lower, 'catalogue') || str_contains($lower, 'arrivage')) {
            $dispos = Arrivage::with('produit')
                ->whereIn('statut', ['disponible', 'annoncé'])
                ->where('quantite_disponible', '>', 0)
                ->take(5)
                ->get();

            if ($dispos->isNotEmpty()) {
                $liste = $dispos->map(fn($a) => "• **{$a->produit->nom}** : " . number_format($a->produit->prix, 0, ',', ' ') . " FCFA / {$a->produit->unite}")->join("\n");
                return response()->json([
                    'reply' => "🌊 **Arrivages frais du jour au débarcadère de Cocobeach :**\n\n{$liste}\n\nTous nos poissons sont sous glace pilée dès la sortie des filets. Cliquez sur l'un d'eux pour que je vous donne sa meilleure recette !",
                    'quick_replies' => ['Recette Dorade', 'Recette Capitaine', 'Recette Sole', 'Recette Bossu'],
                ]);
            } else {
                return response()->json([
                    'reply' => "Les pirogues de Cocobeach accostent régulièrement. Consultez notre page [La Pêche du Jour](/la-peche-du-jour) pour voir tous les arrivages en direct !",
                    'quick_replies' => ['La Pêche du jour', 'Conseils du Chef'],
                ]);
            }
        }

        // 6. Livraison & Tarifs
        if (str_contains($lower, 'livraison') || str_contains($lower, 'livrer') || str_contains($lower, 'quartier') || str_contains($lower, 'zone') || str_contains($lower, 'transport') || str_contains($lower, 'frais')) {
            return response()->json([
                'reply' => "🚚 **Livraison sous glace dans tout le Grand Libreville :**\n\n• **Libreville Centre & Nord** : 1 000 à 2 000 FCFA\n• **Akanda & Angondjé** : 2 500 FCFA\n• **Owendo & Ntoum** : 2 500 à 3 000 FCFA\n• **Retrait au Débarcadère de Cocobeach** : **GRATUIT**\n\nVos poissons arrivent scellés sous glace pour que vous puissiez les cuisiner avec une fraîcheur absolue !",
                'quick_replies' => ['Faire mon marché', 'Recette Dorade'],
            ]);
        }

        // 7. Paiement
        if (str_contains($lower, 'paiement') || str_contains($lower, 'payer') || str_contains($lower, 'airtel') || str_contains($lower, 'moov') || str_contains($lower, 'argent')) {
            return response()->json([
                'reply' => "📱 **Paiements acceptés :**\n\n• **Airtel Money Gabon** (074 / 077)\n• **Moov Money Gabon** (065 / 066)\n\nAprès commande, vous pouvez scanner notre QR Code pour finaliser directement sur WhatsApp avec la gérance.",
                'quick_replies' => ['Faire mon marché', 'Conseils cuisine'],
            ]);
        }

        // Réponse par défaut : le Chef propose ses domaines d'expertise
        return response()->json([
            'reply' => "Mbolo ! 👨‍🍳 Je suis le **Chef Cuisto**, votre expert en cuisine gabonaise et africaine.\n\nJe vous aide à tirer le meilleur de chaque produit :\n• 🐟 **Recettes** de poissons et fruits de mer (braisé, étouffée, bouillon, sauces)\n• 🌿 **Produits du terroir** : odika, nyembwe, saka-saka, bobolo, plantain, piment...\n• 🧊 **Astuces** : fraîcheur, conservation, anti-odeur, marinades\n• 🍽️ **Accompagnements** et accords africains\n\nPosez-moi votre question, par exemple : *« Comment cuisiner le mérou ? »* ou *« Comment utiliser l'odika ? »*.",
            'quick_replies' => ChefCuisto::QUICK_DEFAULT,
        ]);
    }

    /**
     * Dictionnaire d'expertise culinaire gabonaise par espèce de poisson
     */
    protected function reponseCulinaireChef(string $espece, string $prefixe = '')
    {
        $espece = mb_strtolower($espece, 'UTF-8');

        if (str_contains($espece, 'dorade')) {
            return response()->json([
                'reply' => "{$prefixe}👨‍🍳 **Chef Cuisto · Dorade Royale Braisée au Feu de Bois & Marinade d'Olum**\n\n"
                         . "🐟 **Pourquoi cette méthode :**\n"
                         . "La dorade royale de Cocobeach possède une chair blanche, juteuse et très parfumée. La cuisson idéale est **la braise douce sur charbon de bois** (ou au gril du four) avec une marinade gabonaise qui pénètre jusqu'à l'arête.\n\n"
                         . "🧂 **Ingrédients nécessaires :**\n"
                         . "• 1 Dorade fraîche entière (1 à 1,5 kg)\n"
                         . "• 3 gousses d'ail & 2 cm de gingembre frais râpé\n"
                         . "• 1 rondelle (*olum/bobimbi*) écrasée en poudre\n"
                         . "• 1 piment oiseau ou piment cabri pilé\n"
                         . "• Jus de 2 citrons verts frais du pays\n"
                         . "• 3 cuillères à soupe d'huile végétale\n"
                         . "• 1 oignon rouge en lamelles & 2 brins de ciboulette\n"
                         . "• Sel marin et poivre blanc du Gabon\n\n"
                         . "🔥 **Préparation pas-à-pas pour le meilleur rendu :**\n"
                         . "1. **Entailles profondes :** Écaillez et pratiquez 3 entailles diagonales nettes de chaque côté de la dorade.\n"
                         . "2. **Le marinage à cœur :** Pilez ail, gingembre, piment, rondelle, sel, jus de citron et huile. Frottez vigoureusement tout le poisson, en insistant dans les entailles et la cavité ventrale. Laissez mariner **30 minutes au frais**.\n"
                         . "3. **La braise :** Déposez sur grille bien chaude et huilée au-dessus de braises douces (sans flammes).\n"
                         . "4. **Cuisson précise :** Cuire **8 à 10 minutes par face** en badigeonnant au pinceau avec le reste de marinade. La peau doit être croustillante et dorée, la chair nacrée et moelleuse.\n\n"
                         . "🌟 **Le Secret du Chef :** Glissez 2 rondelles d'oignon et 1 piment entier à l'intérieur du ventre avant de braiser, et arrosez d'un filet de citron vert dès le retrait du feu !\n\n"
                         . "🍌 **Accompagnements gabonais recommandés :** Bananes plantains frites bien mûres (*alloco*), bâtons de manioc chauds (*bobolo*) et sauce tomate pilonnée.",
                'quick_replies' => ['Recette Capitaine', 'Recette Sole', 'Recette Bossu', 'Faire mon marché'],
            ]);
        }

        if (str_contains($espece, 'capitaine')) {
            return response()->json([
                'reply' => "{$prefixe}👨‍🍳 **Chef Cuisto · Pavé de Capitaine Grillé au Poivre Blanc du Gabon & Citronnelle**\n\n"
                         . "🐟 **Pourquoi cette méthode :**\n"
                         . "Le capitaine de Cocobeach est le roi des poissons nobles : chair délicate, zéro arête gênante et texture soyeuse. La meilleure cuisson est **à la plancha ou à la poêle vive au beurre d'ail**, ou encore **en court-bouillon léger aux herbes**.\n\n"
                         . "🧂 **Ingrédients nécessaires :**\n"
                         . "• Pavés ou filets épais de Capitaine frais\n"
                         . "• 3 gousses d'ail écrasées & 1 tige de citronnelle ciselée\n"
                         . "• Poivre blanc du Gabon (poivre de Penja) concassé\n"
                         . "• 30 g de beurre ou huile d'arachide pure\n"
                         . "• Jus d'un citron vert frais & dés de tomate\n"
                         . "• Fleur de sel\n\n"
                         . "🔥 **Préparation pas-à-pas pour le meilleur rendu :**\n"
                         . "1. **Assaisonnement délicat :** Massez les pavés avec l'ail, le poivre blanc, la citronnelle et un trait d'huile 15 minutes avant.\n"
                         . "2. **Saisie vive :** Dans une poêle bien chaude, saisissez d'abord **4 minutes côté peau** pour obtenir un croustillant parfait.\n"
                         . "3. **Retournement en douceur :** Retournez et baissez le feu pour cuire encore **3 à 4 minutes**. La chair doit rester d'un blanc nacré et se détacher en pétales fondants.\n\n"
                         . "🌟 **Le Secret du Chef :** Ne surcuisez jamais le capitaine ! Laissez reposer 2 minutes sous une feuille d'aluminium avant de servir pour que les sucs se redistribuent dans la chair.\n\n"
                         . "🍌 **Accompagnements gabonais recommandés :** Riz blanc parfumé cassé, bananes plantains vapeurs et sauce vierge au piment doux.",
                'quick_replies' => ['Recette Dorade', 'Recette Sole', 'Recette Bossu', 'Faire mon marché'],
            ]);
        }

        if (str_contains($espece, 'sole')) {
            return response()->json([
                'reply' => "{$prefixe}👨‍🍳 **Chef Cuisto · Sole de Cocobeach Poêlée Meunière au Beurre d'Ail**\n\n"
                         . "🐟 **Pourquoi cette méthode :**\n"
                         . "La sole de Cocobeach, pêchée sur les fonds sableux du littoral, est d'une finesse incomparable. La cuisson idéale est **la poêlée meunière dorée au beurre moussant et citron vert**.\n\n"
                         . "🧂 **Ingrédients nécessaires :**\n"
                         . "• 2 Soles fraîches entières ébarbées\n"
                         . "• Farine de blé fine (pour singer le poisson)\n"
                         . "• 40 g de beurre demi-sel & 1 cuillère d'huile\n"
                         . "• 2 gousses d'ail écrasées & persil plat haché\n"
                         . "• Jus de 2 citrons verts frais\n"
                         . "• Sel fin et poivre noir du moulin\n\n"
                         . "🔥 **Préparation pas-à-pas pour le meilleur rendu :**\n"
                         . "1. **Séchage impératif :** Essuyez parfaitement la sole au papier absorbant. Salez et poivrez les deux faces.\n"
                         . "2. **Fariner :** Passez la sole dans la farine, puis tapotez pour retirer tout excédent.\n"
                         . "3. **Cuisson dorée :** Chauffez le beurre et l'huile. Déposez la sole et cuisez **3 à 4 minutes par face** à feu moyen en arrosant sans cesse la chair à la cuillère avec le beurre mousseux.\n"
                         . "4. **Déglacer :** Versez le jus de citron vert dans la poêle fumante, parsemez de persil et servez immédiatement.\n\n"
                         . "🌟 **Le Secret du Chef :** L'arrosage continu au beurre d'ail donne à la sole une croûte soyeuse sans briser sa chair très tendre.\n\n"
                         . "🍌 **Accompagnements gabonais recommandés :** Purée de patates douces gabonaises ou pommes de terre sautées persillées.",
                'quick_replies' => ['Recette Dorade', 'Recette Capitaine', 'Recette Bossu', 'Faire mon marché'],
            ]);
        }

        if (str_contains($espece, 'bossu')) {
            return response()->json([
                'reply' => "{$prefixe}👨‍🍳 **Chef Cuisto · Pépé Soupe Traditionnelle au Bossu Frais & Feuilles d'Odika**\n\n"
                         . "🐟 **Pourquoi cette méthode :**\n"
                         . "Le bossu de mer possède une chair ferme, généreuse et savoureuse qui ne se défait pas à la cuisson. C'est le roi incontesté de la **Pépé Soupe gabonaise (bouillon traditionnel mijoté pimenté)**.\n\n"
                         . "🧂 **Ingrédients nécessaires :**\n"
                         . "• 1 kg de Bossu frais découpé en gros tronçons\n"
                         . "• 3 belles tomates fraîches concassées & 2 oignons rouges\n"
                         . "• 4 gousses d'ail & 1 morceau de gingembre pilé\n"
                         . "• 1 à 2 piments oiseaux entiers (**sans les percer**)\n"
                         . "• Feuilles de basilic africain (*akok*) ou poudre d'odika\n"
                         . "• Poivre noir, sel marin et jus d'un citron vert\n\n"
                         . "🔥 **Préparation pas-à-pas pour le meilleur rendu :**\n"
                         . "1. **Base de bouillon :** Faites revenir oignons et ail avec une goutte d'huile. Ajoutez la tomate concassée et laissez compoter 5 min.\n"
                         . "2. **Mijotage aromatique :** Mouillez avec 1 litre d'eau, ajoutez les feuilles d'akok ou odika et portez à ébullition 10 min.\n"
                         . "3. **Le poisson :** Plongez les morceaux de bossu et déposez les piments entiers au-dessus. Couvrez et laissez mijoter à feu doux **15 à 20 minutes**.\n\n"
                         . "🌟 **Le Secret du Chef :** Ne percez jamais le piment ! Il va diffuser son parfum sans brûler le bouillon. Pressez le citron vert directement dans votre bol avant de déguster chaud.\n\n"
                         . "🍌 **Accompagnements gabonais recommandés :** Bâton de manioc trempé dans le bouillon, bananes bouillies ou igname.",
                'quick_replies' => ['Recette Dorade', 'Recette Capitaine', 'Recette Sole', 'Faire mon marché'],
            ]);
        }

        if (str_contains($espece, 'bar')) {
            return response()->json([
                'reply' => "{$prefixe}👨‍🍳 **Chef Cuisto · Bar de Mer Braisé Farci aux Aromates de Cocobeach**\n\n"
                         . "🐟 **Pourquoi cette méthode :**\n"
                         . "Le bar de mer est un poisson noble et charnu. La cuisson royale est **braisé entier au charbon de bois**, avec une farce aromatique insérée dans le ventre.\n\n"
                         . "🧂 **Ingrédients nécessaires :**\n"
                         . "• 1 Bar de mer frais (1 à 1,5 kg)\n"
                         . "• 4 gousses d'ail, gingembre frais, ciboule, échalotes\n"
                         . "• 1 rondelle (*olum*) écrasée & piment écrasé\n"
                         . "• Rondelles d'oignons et tomates pour la farce ventrale\n"
                         . "• Huile parfumée et jus de citron vert\n\n"
                         . "🔥 **Préparation pas-à-pas :**\n"
                         . "1. Incisez les flancs du bar en losanges et enduisez de marinade ail-gingembre-olum.\n"
                         . "2. Farcissez le ventre d'oignons émincés, tomates et herbes.\n"
                         . "3. Braisez sur feu modéré **12 à 15 minutes par face** en arrosant d'huile aillée.\n\n"
                         . "🍌 **Accompagnements :** Alloco croustillant, bâton de manioc et piment écrasé au sel.",
                'quick_replies' => ['Recette Dorade', 'Recette Capitaine', 'Faire mon marché'],
            ]);
        }

        if (str_contains($espece, 'gamba') || str_contains($espece, 'crevette')) {
            return response()->json([
                'reply' => "{$prefixe}👨‍🍳 **Chef Cuisto · Gambas de Cocobeach Sautées à l'Ail & Gingembre du Pays**\n\n"
                         . "🦐 **Pourquoi cette méthode :**\n"
                         . "Les gambas sauvages de mer ont une chair croquante et sucrée. La meilleure façon est **la poêlée vive au beurre d'ail et piment doux**.\n\n"
                         . "🧂 **Ingrédients :**\n"
                         . "• 500 g de Gambas ou crevettes fraîches\n"
                         . "• 5 gousses d'ail hachées finement & gingembre frais râpé\n"
                         . "• 40 g de beurre demi-sel, persil ciselé & jus d'un citron vert\n"
                         . "• Piment doux émincé et fleur de sel\n\n"
                         . "🔥 **Préparation pas-à-pas :**\n"
                         . "1. Chauffez la poêle à feu très vif avec un filet d'huile et le beurre.\n"
                         . "2. Jetez les gambas entières : faites sauter **2 minutes par face** jusqu'à coloration rose corail.\n"
                         . "3. Ajoutez ail, gingembre et piment 1 minute avant la fin. Déglacez au citron vert.\n\n"
                         . "🍌 **Accompagnements :** Riz blanc sauté aux petits légumes ou alloco doré.",
                'quick_replies' => ['Recette Dorade', 'Recette Capitaine', 'Faire mon marché'],
            ]);
        }

        if (str_contains($espece, 'crabe')) {
            return response()->json([
                'reply' => "{$prefixe}👨‍🍳 **Chef Cuisto · Crabes Farcis à la Gabonaise & Gratinnés au Four**\n\n"
                         . "🦀 **Pourquoi cette méthode :**\n"
                         . "Les crabes de mer de Cocobeach ont une chair très fine. La recette traditionnelle par excellence est **le crabe farci relevé au piment doux et à la mie de pain parfumée**.\n\n"
                         . "🧂 **Ingrédients :** Crabes frais décortiqués, mie de pain trempée dans du lait de coco ou bouillon, ail, persil, échalotes, piment oiseau, zeste de citron vert, chapelure dorée.\n"
                         . "🔥 **Préparation :** Faites revenir la chair de crabe avec les aromates, garnissez les carapaces nettoyées, saupoudrez de chapelure et passez 10 minutes sous le grill du four !",
                'quick_replies' => ['Recette Dorade', 'Recette Capitaine', 'Faire mon marché'],
            ]);
        }

        // Cas par défaut pour un poisson non listé ou général
        return response()->json([
            'reply' => "{$prefixe}👨‍🍳 **Conseil du Chef Cuisto pour {$espece} :**\n\nPour ce poisson frais du débarcadère de Cocobeach, je vous recommande deux options royales gabonaises :\n\n1. **Version Braisée :** Entaillez les flancs, marinez à l'ail, gingembre frais, sel et rondelle (*olum*), puis cuisez sur braises douces en arrosant d'huile parfumée.\n2. **Version Pépé Soupe :** En bouillon mijoté avec tomates fraîches, oignons, piment entier non percé et jus de citron vert.\n\nSouhaitez-vous les détails des ingrédients pour l'une de ces préparations ?",
            'quick_replies' => ['Recette Dorade', 'Recette Capitaine', 'Recette Sole', 'Recette Bossu'],
        ]);
    }
}
