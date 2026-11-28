@extends('cocobeach::layout')

@section('content')
<style>
    /* =========================================================
       PAGE DÉDIÉE : LA PÊCHE DU JOUR (STYLE PROFESSIONNEL & ÉPURÉ)
       ========================================================= */

    .catalog-wrapper {
        max-width: 1240px;
        margin: 0 auto;
        padding: 1.25rem 1rem 4.5rem 1rem;
    }

    .catalog-header {
        margin-bottom: 1.25rem;
    }
    .catalog-title {
        font-size: 1.75rem;
        font-weight: 900;
        color: #0f172a;
        margin: 0 0 0.3rem 0;
        letter-spacing: -0.03em;
        line-height: 1.15;
    }
    .catalog-subtitle {
        font-size: 0.92rem;
        color: #64748b;
        margin: 0;
        line-height: 1.45;
    }

    /* Rayons / Catégories en cartes visuelles sans emojis */
    .category-quicknav {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.85rem;
        margin-bottom: 2.25rem;
    }
    @media (max-width: 850px) {
        .category-quicknav { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 500px) {
        .category-quicknav { grid-template-columns: 1fr; }
    }
    .cat-quickcard {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 0.95rem 1.15rem;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 3px rgba(15,23,42,0.03);
    }
    .cat-quickcard:hover {
        border-color: var(--be-green);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(6, 95, 70, 0.1);
    }
    .cat-quickcard.active {
        background: #ecfdf5;
        border-color: var(--be-green);
        box-shadow: 0 2px 8px rgba(6, 95, 70, 0.15);
    }
    .cat-quickcard.active .cat-quickcard-num {
        background: #059669 !important;
        color: #ffffff !important;
    }
    .cat-quickcard-num {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        font-weight: 900;
        flex-shrink: 0;
        letter-spacing: -0.02em;
    }
    .cat-num-noble { background: #fef3c7; color: #92400e; }
    .cat-num-choix { background: #f1f5f9; color: #334155; }
    .cat-num-crust { background: #ffe4e6; color: #be123c; }
    .cat-num-sard  { background: #e0f2fe; color: #0369a1; }

    .cat-quickcard-name {
        font-size: 0.92rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .cat-quickcard-hint {
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 0.15rem;
    }

    /* Barre de filtre disponibilité */
    .catalog-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.75rem;
        padding-bottom: 1rem;
        border-bottom: 1.5px solid #e2e8f0;
    }
    .catalog-filter-pills {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .catalog-filter-pill {
        padding: 0.45rem 1rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        transition: all 0.15s;
    }
    .catalog-filter-pill:hover {
        border-color: var(--be-green);
        color: var(--be-green);
    }
    .catalog-filter-pill.active {
        background: var(--be-green);
        border-color: var(--be-green);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(6, 95, 70, 0.25);
    }
    .pill-indicator {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    .ind-green { background: #10b981; }
    .ind-amber { background: #f59e0b; }
    .catalog-filter-pill.active .pill-indicator {
        background: #ffffff;
    }

    /* Grille des cartes poissons adaptative universelle */
    .fresh-fish-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.25rem;
    }
    @media (max-width: 480px) {
        .fresh-fish-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
    }
    @media (min-width: 481px) and (max-width: 820px) {
        .fresh-fish-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1.15rem;
        }
    }
    @media (min-width: 1024px) {
        .fresh-fish-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }
    }
    @media (min-width: 1440px) {
        .catalog-wrapper { max-width: 1440px; }
        .fresh-fish-grid { gap: 1.75rem; }
    }
    @media (min-width: 1920px) {
        .catalog-wrapper { max-width: 1680px; }
        .fresh-fish-grid {
            grid-template-columns: repeat(4, 1fr);
            gap: 2.25rem;
        }
        .fish-media-wrap { height: 280px; }
        .catalog-title { font-size: 2.35rem; }
    }
    @media (min-width: 2560px) {
        .catalog-wrapper { max-width: 2100px; }
        .fresh-fish-grid {
            grid-template-columns: repeat(5, 1fr);
            gap: 2.5rem;
        }
        .fish-media-wrap { height: 320px; }
    }

    .fresh-fish-card {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 3px rgba(15,23,42,0.04);
    }
    .fresh-fish-card:hover {
        transform: translateY(-3px);
        border-color: var(--be-green);
        box-shadow: 0 12px 28px rgba(6, 95, 70, 0.12);
    }

    .fish-media-wrap {
        position: relative;
        height: 240px;
        background: #f1f5f9;
        overflow: hidden;
    }
    .fish-media-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.3s ease;
    }
    .fresh-fish-card:hover .fish-media-img {
        transform: scale(1.05);
    }

    .fish-status-badge {
        position: absolute;
        top: 0.75rem;
        left: 0.75rem;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 0.28rem 0.65rem;
        border-radius: 999px;
        letter-spacing: 0.01em;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .badge-in-stock { background: #059669; color: #ffffff; }
    .badge-pirogue { background: #d97706; color: #ffffff; }

    .fish-price-tag {
        position: absolute;
        bottom: 0.75rem;
        right: 0.75rem;
        background: rgba(4, 30, 22, 0.88);
        backdrop-filter: blur(8px);
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 800;
        padding: 0.28rem 0.7rem;
        border-radius: 999px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.25);
    }

    .fish-card-info {
        padding: 1rem 1.15rem;
        display: flex;
        flex-direction: column;
        flex: 1;
        justify-content: space-between;
    }

    .fish-cat-name {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 0.3rem;
    }
    .fish-noble-color { color: #b45309; }
    .fish-choix-color { color: #475569; }
    .fish-crust-color { color: #be123c; }
    .fish-sard-color  { color: #0284c7; }

    .fish-title-link {
        font-size: 1.18rem;
        font-weight: 900;
        color: #0f172a;
        text-decoration: none;
        display: block;
        margin-bottom: 0.35rem;
        line-height: 1.2;
    }
    .fish-title-link:hover { color: var(--be-green); }

    .fish-stock-notice {
        font-size: 0.8rem;
        color: #475569;
        margin: 0.65rem 0 1rem 0;
        padding: 0.45rem 0.65rem;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .fish-action-bar {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .qty-stepper {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        overflow: hidden;
    }
    .qty-step-btn {
        background: transparent;
        border: none;
        width: 32px;
        height: 38px;
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        cursor: pointer;
        transition: background 0.15s;
    }
    .qty-step-btn:hover { background: #f1f5f9; }
    .qty-step-val {
        width: 44px;
        height: 38px;
        border: none;
        text-align: center;
        font-size: 0.9rem;
        font-weight: 800;
        color: #0f172a;
        outline: none;
        background: transparent;
    }

    .btn-add-cart {
        flex: 1;
        background: var(--be-green);
        color: #ffffff;
        border: none;
        height: 38px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        transition: all 0.15s;
        box-shadow: 0 2px 8px rgba(6, 95, 70, 0.25);
    }
    .btn-add-cart:hover {
        background: var(--be-green-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(4, 78, 59, 0.35);
    }
</style>

<div class="catalog-wrapper">

    {{-- En-tête de page : La Pêche du Jour au Débarcadère --}}
    <div class="catalog-header">
        <h1 class="catalog-title">La Pêche du Jour au Débarcadère</h1>
        <p class="catalog-subtitle">Poissons frais disponibles immédiatement ou en précommande sur pirogue.</p>
    </div>

    {{-- Rayons / Catégories en cartes visuelles épurées (avec désélection en 1 clic) --}}
    @php
        $activeCat = (int) request('categorie');
        $queryBase = array_filter(['q' => request('q'), 'disponibilite' => request('disponibilite')]);

        $cat1 = $categories->firstWhere('nom', 'Poisson de premier choix');
        $cat2 = $categories->firstWhere('nom', 'Poisson de deuxième choix');
        $cat3 = $categories->firstWhere('nom', 'Crustacés');
        $cat4 = $categories->firstWhere('nom', 'Sardine');

        $isCat1Active = $activeCat && $cat1 && $activeCat === $cat1->id;
        $isCat2Active = $activeCat && $cat2 && $activeCat === $cat2->id;
        $isCat3Active = $activeCat && $cat3 && $activeCat === $cat3->id;
        $isCat4Active = $activeCat && $cat4 && $activeCat === $cat4->id;

        $urlCat1 = $isCat1Active ? route('cocobeach.peche-du-jour', $queryBase) : route('cocobeach.peche-du-jour', array_merge($queryBase, ['categorie' => $cat1?->id]));
        $urlCat2 = $isCat2Active ? route('cocobeach.peche-du-jour', $queryBase) : route('cocobeach.peche-du-jour', array_merge($queryBase, ['categorie' => $cat2?->id]));
        $urlCat3 = $isCat3Active ? route('cocobeach.peche-du-jour', $queryBase) : route('cocobeach.peche-du-jour', array_merge($queryBase, ['categorie' => $cat3?->id]));
        $urlCat4 = $isCat4Active ? route('cocobeach.peche-du-jour', $queryBase) : route('cocobeach.peche-du-jour', array_merge($queryBase, ['categorie' => $cat4?->id]));
    @endphp

    <div class="category-quicknav">
        {{-- 1er Choix --}}
        <a href="{{ $urlCat1 }}"
           class="cat-quickcard {{ $isCat1Active ? 'active' : '' }}"
           title="{{ $isCat1Active ? 'Cliquer pour désélectionner et voir tous les poissons' : 'Filtrer par 1er Choix Noble' }}">
            <div class="cat-quickcard-num cat-num-noble">
                @if($isCat1Active)
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                @else
                    01
                @endif
            </div>
            <div style="flex:1;">
                <div class="cat-quickcard-name">1er Choix Noble</div>
                <div class="cat-quickcard-hint">
                    @if($isCat1Active)
                        <span style="color:#059669;font-weight:700;">✕ Actif &middot; Cliquer pour tout voir</span>
                    @else
                        Capitaine, Sole, Dorade...
                    @endif
                </div>
            </div>
        </a>

        {{-- 2e Choix --}}
        <a href="{{ $urlCat2 }}"
           class="cat-quickcard {{ $isCat2Active ? 'active' : '' }}"
           title="{{ $isCat2Active ? 'Cliquer pour désélectionner et voir tous les poissons' : 'Filtrer par 2e Choix Populaire' }}">
            <div class="cat-quickcard-num cat-num-choix">
                @if($isCat2Active)
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                @else
                    02
                @endif
            </div>
            <div style="flex:1;">
                <div class="cat-quickcard-name">2e Choix Populaire</div>
                <div class="cat-quickcard-hint">
                    @if($isCat2Active)
                        <span style="color:#059669;font-weight:700;">✕ Actif &middot; Cliquer pour tout voir</span>
                    @else
                        Bossu, Bar, Béquine...
                    @endif
                </div>
            </div>
        </a>

        {{-- Crustacés --}}
        <a href="{{ $urlCat3 }}"
           class="cat-quickcard {{ $isCat3Active ? 'active' : '' }}"
           title="{{ $isCat3Active ? 'Cliquer pour désélectionner et voir tous les poissons' : 'Filtrer par Crustacés & Mer' }}">
            <div class="cat-quickcard-num cat-num-crust">
                @if($isCat3Active)
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                @else
                    03
                @endif
            </div>
            <div style="flex:1;">
                <div class="cat-quickcard-name">Crustacés &amp; Mer</div>
                <div class="cat-quickcard-hint">
                    @if($isCat3Active)
                        <span style="color:#059669;font-weight:700;">✕ Actif &middot; Cliquer pour tout voir</span>
                    @else
                        Gambas, Crabes, Crevettes...
                    @endif
                </div>
            </div>
        </a>

        {{-- Sardines --}}
        <a href="{{ $urlCat4 }}"
           class="cat-quickcard {{ $isCat4Active ? 'active' : '' }}"
           title="{{ $isCat4Active ? 'Cliquer pour désélectionner et voir tous les poissons' : 'Filtrer par Sardines de Mer' }}">
            <div class="cat-quickcard-num cat-num-sard">
                @if($isCat4Active)
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                @else
                    04
                @endif
            </div>
            <div style="flex:1;">
                <div class="cat-quickcard-name">Sardines de Mer</div>
                <div class="cat-quickcard-hint">
                    @if($isCat4Active)
                        <span style="color:#059669;font-weight:700;">✕ Actif &middot; Cliquer pour tout voir</span>
                    @else
                        Fraîches &amp; Fumées au tas
                    @endif
                </div>
            </div>
        </a>
    </div>

    {{-- Barre de filtre du catalogue --}}
    <div class="catalog-bar">
        <div style="display:flex;align-items:center;flex-wrap:wrap;gap:0.5rem;">
            <strong style="font-size:1.1rem;color:#0f172a;">
                @if(request('categorie'))
                    {{ $categories->firstWhere('id', (int) request('categorie'))?->nom ?? 'Catalogue' }}
                @elseif(request('q'))
                    Résultats pour « {{ request('q') }} »
                @else
                    Tous les arrivages disponibles
                @endif
            </strong>
            <span style="font-size:0.85rem;color:#64748b;">
                ({{ $produits->count() }} espèce{{ $produits->count() > 1 ? 's' : '' }} trouvée{{ $produits->count() > 1 ? 's' : '' }})
            </span>
            @if(request('categorie') || request('q'))
                <a href="{{ route('cocobeach.peche-du-jour', array_filter(['disponibilite' => request('disponibilite')])) }}"
                   style="font-size:0.78rem;color:#be123c;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px;background:#ffe4e6;padding:0.25rem 0.65rem;border-radius:999px;transition:background 0.15s;"
                   onmouseover="this.style.background='#fecdd3'" onmouseout="this.style.background='#ffe4e6'"
                   title="Réinitialiser les filtres et voir tous les produits">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    Voir tous les produits
                </a>
            @endif
        </div>

        <div class="catalog-filter-pills">
            <a href="{{ route('cocobeach.peche-du-jour', array_filter(['categorie' => request('categorie'), 'q' => request('q')])) }}"
               class="catalog-filter-pill {{ !request('disponibilite') ? 'active' : '' }}">
                Tous ({{ $produits->count() }})
            </a>
            @php
                $urlDispo = request('disponibilite') === 'disponible'
                    ? route('cocobeach.peche-du-jour', array_filter(['categorie' => request('categorie'), 'q' => request('q')]))
                    : route('cocobeach.peche-du-jour', array_filter(['categorie' => request('categorie'), 'q' => request('q'), 'disponibilite' => 'disponible']));
                $urlAnnonce = request('disponibilite') === 'annonce'
                    ? route('cocobeach.peche-du-jour', array_filter(['categorie' => request('categorie'), 'q' => request('q')]))
                    : route('cocobeach.peche-du-jour', array_filter(['categorie' => request('categorie'), 'q' => request('q'), 'disponibilite' => 'annonce']));
            @endphp
            <a href="{{ $urlDispo }}"
               class="catalog-filter-pill {{ request('disponibilite') === 'disponible' ? 'active' : '' }}"
               title="{{ request('disponibilite') === 'disponible' ? 'Cliquer pour désélectionner' : 'Afficher seulement en stock' }}">
                <span class="pill-indicator ind-green"></span>
                En stock ({{ $statsArrivages['disponibles'] }})
            </a>
            <a href="{{ $urlAnnonce }}"
               class="catalog-filter-pill {{ request('disponibilite') === 'annonce' ? 'active' : '' }}"
               title="{{ request('disponibilite') === 'annonce' ? 'Cliquer pour désélectionner' : 'Afficher seulement en pirogue' }}">
                <span class="pill-indicator ind-amber"></span>
                En pirogue ({{ $statsArrivages['annonces'] }})
            </a>
        </div>
    </div>

    {{-- Grille des produits --}}
    @if($produits->isEmpty())
        <div style="background:#ffffff;border:1.5px dashed #cbd5e1;border-radius:16px;padding:3.5rem 1.5rem;text-align:center;">
            <h3 style="margin:0 0 0.5rem 0;color:#0f172a;font-size:1.25rem;font-weight:800;">Aucun poisson ne correspond à vos critères</h3>
            <p style="color:#64748b;margin:0 0 1.25rem 0;font-size:0.9rem;">Consultez nos autres catégories ou parcourez l'ensemble des arrivages du jour.</p>
            <a href="{{ route('cocobeach.peche-du-jour') }}" class="btn-add-cart" style="display:inline-flex;padding:0.6rem 1.4rem;font-size:0.88rem;text-decoration:none;">
                Voir tous les poissons
            </a>
        </div>
    @else
        <div class="fresh-fish-grid">
            @foreach($produits as $p)
                @php
                    $a = $p->arrivage_principal;
                    $step = in_array($p->unite, ['tas', 'unité']) ? 1 : 0.5;

                    $catColorClass = match($p->categorie->nom) {
                        'Poisson de premier choix'  => 'fish-noble-color',
                        'Crustacés'                 => 'fish-crust-color',
                        'Sardine'                   => 'fish-sard-color',
                        default                     => 'fish-choix-color',
                    };
                @endphp
                <div class="fresh-fish-card">
                    <div class="fish-media-wrap">
                        <a href="{{ route('cocobeach.produit.show', $p) }}">
                            @if($p->photo)
                                <img loading="lazy" src="{{ asset('storage/' . $p->photo) }}" alt="{{ $p->nom }}" class="fish-media-img">
                            @else
                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:#e2e8f0;color:#64748b;font-weight:800;font-size:0.85rem;">
                                    Photo en cours
                                </div>
                            @endif
                        </a>

                        @if($a && $a->statut === 'disponible')
                            <span class="fish-status-badge badge-in-stock">
                                En stock au port &middot; {{ $a->quantite_disponible + 0 }} {{ $p->unite }}
                            </span>
                        @else
                            <span class="fish-status-badge badge-pirogue">
                                Pirogue &middot; {{ $a ? $a->arrive_le->format('H:i') : 'À venir' }}
                            </span>
                        @endif

                        <div class="fish-price-tag">
                            {{ number_format($p->prix, 0, ',', ' ') }} FCFA <span style="font-size:0.75rem;opacity:0.8;">/ {{ $p->unite }}</span>
                        </div>
                    </div>

                    <div class="fish-card-info">
                        <div>
                            <div class="fish-cat-name {{ $catColorClass }}">{{ $p->categorie->nom }}</div>
                            <a href="{{ route('cocobeach.produit.show', $p) }}" class="fish-title-link">
                                {{ $p->nom }}
                            </a>
                        </div>

                        <div class="fish-stock-notice">
                            @if($a && $a->statut === 'disponible')
                                Débarqué au port &middot; Restant : <strong>{{ $a->quantite_disponible + 0 }} {{ $p->unite }}</strong>
                            @elseif($a && $a->statut === 'annoncé')
                                Pirogue prévue à <strong>{{ $a->arrive_le->format('H:i') }}</strong> &middot; Quota : <strong>{{ $a->quantite_disponible + 0 }} {{ $p->unite }}</strong>
                            @else
                                Marée à venir &middot; <strong>Précommande ouverte</strong>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('cocobeach.panier.ajouter') }}" class="fish-action-bar">
                            @csrf
                            @if($a)
                                <input type="hidden" name="arrivage_id" value="{{ $a->id }}">
                                @php $maxQte = $a->quantite_disponible; @endphp
                            @else
                                <input type="hidden" name="produit_id" value="{{ $p->id }}">
                                @php $maxQte = 30; @endphp
                            @endif

                            <div class="qty-stepper">
                                <button type="button" class="qty-step-btn" onclick="adjustQty(this, -{{ $step }}, {{ $step }}, {{ $maxQte }})">−</button>
                                <input type="number" name="quantite" class="qty-step-val"
                                       min="{{ $step }}" max="{{ $maxQte }}" step="{{ $step }}" value="1" required>
                                <button type="button" class="qty-step-btn" onclick="adjustQty(this, {{ $step }}, {{ $step }}, {{ $maxQte }})">+</button>
                            </div>

                            <button type="submit" class="btn-add-cart">
                                Ajouter
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
function adjustQty(btn, delta, minVal, maxVal) {
    var input = btn.parentElement.querySelector('input[name="quantite"]');
    var current = parseFloat(input.value || '1');
    var next = Math.round((current + delta) * 100) / 100;
    if (next < minVal) next = minVal;
    if (next > maxVal) next = maxVal;
    input.value = next;
}
</script>
@endsection
