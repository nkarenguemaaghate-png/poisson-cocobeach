@extends('cocobeach::layout')

@section('content')
@php
    $specs = $produit->details;
    $step = in_array($produit->unite, ['tas', 'unité']) ? 1 : 0.5;
@endphp

<style>
    /* ========================================================
       PAGE PRODUIT ÉPURÉE, PROPORTIONNÉE & PARFAITEMENT ÉQUILIBRÉE
       ======================================================== */
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
        font-size: 0.82rem;
        color: var(--text-2);
        font-weight: 500;
    }
    .breadcrumb a { color: var(--text-2); transition: color 0.15s; }
    .breadcrumb a:hover { color: var(--primary); }
    .breadcrumb-sep { color: var(--text-3); }
    .breadcrumb-cur { color: var(--text); font-weight: 700; }

    /* Carte principale spacieuse et équilibrée */
    .product-detail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.75rem 2rem;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        max-width: 1140px;
        margin: 0 auto 2rem auto;
    }

    /* Grille à 2 colonnes avec grande image mise en valeur */
    .product-detail-grid {
        display: grid;
        grid-template-columns: 440px 1fr;
        gap: 2.25rem;
        align-items: stretch;
    }
    @media (max-width: 900px) {
        .product-detail-grid { grid-template-columns: 1fr; gap: 1.5rem; }
    }

    /* Boîte image agrandie et sublimée */
    .detail-img-box {
        width: 100%;
        height: 100%;
        min-height: 440px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .detail-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .detail-img-box:hover img {
        transform: scale(1.03);
    }
    .detail-badge-pos {
        position: absolute;
        top: 1rem;
        left: 1rem;
    }

    /* Colonne droite : Contenu & Commande */
    .detail-body {
        display: flex;
        flex-direction: column;
    }
    .detail-cat-badge {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 800;
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.25rem;
    }
    .detail-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 0.85rem;
    }
    .detail-title {
        margin: 0;
        font-size: 1.85rem;
        font-weight: 900;
        color: var(--text);
        letter-spacing: -0.025em;
        line-height: 1.15;
    }
    .detail-subline {
        font-size: 0.88rem;
        color: var(--text-2);
        margin-top: 0.15rem;
    }
    .detail-scientific {
        font-style: italic;
        color: #64748b;
        font-size: 0.8rem;
    }
    .detail-price-tag {
        font-size: 1.85rem;
        font-weight: 900;
        color: var(--primary);
        letter-spacing: -0.02em;
        line-height: 1;
        text-align: right;
    }
    .detail-price-unit {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-2);
    }

    /* Description enrichie & Spécifications */
    .species-desc-text {
        font-size: 0.9rem;
        color: var(--text);
        line-height: 1.6;
        margin: 0 0 0.85rem 0;
    }

    /* Tableau de spécifications compact et propre */
    .specs-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.84rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 1rem;
    }
    .specs-table tr {
        border-bottom: 1px solid #f1f5f9;
    }
    .specs-table tr:last-child {
        border-bottom: none;
    }
    .specs-table td {
        padding: 0.45rem 0.75rem;
        line-height: 1.45;
    }
    .specs-label {
        font-weight: 700;
        color: var(--text);
        width: 32%;
        white-space: nowrap;
        background: #f1f5f9;
    }
    .specs-value {
        color: var(--text-2);
    }

    /* Module de commande compact et intégré */
    .order-inline-box {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 0.9rem 1.15rem;
        margin-top: 0.25rem;
    }
    .order-inline-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    .prep-radio-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.65rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text);
        cursor: pointer;
        transition: all 0.15s;
    }
    .prep-radio-pill:hover {
        background: var(--primary-l);
        border-color: var(--primary);
    }
</style>

<div class="breadcrumb" style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1.15rem;font-size:0.85rem;">
    <a href="{{ route('shop.home.index') }}" style="display:inline-flex;align-items:center;gap:0.35rem;font-weight:700;color:var(--primary);">
        &larr; Retour au catalogue
    </a>
    <span style="color:var(--border-2);">|</span>
    <span style="color:var(--text-3);font-size:0.8rem;">Catégorie :</span>
    <a href="{{ route('shop.home.index', ['categorie' => $produit->categorie_id]) }}" style="font-weight:700;color:var(--text-2);">
        {{ $produit->categorie->nom }}
    </a>
</div>

{{-- CARTE UNIQUE, COMPACTE ET HARMONIEUSE --}}
<div class="product-detail-card">
    <div class="product-detail-grid">

        {{-- COLONNE GAUCHE : GRANDE PHOTO MISE EN VALEUR --}}
        <div style="height:100%;">
            <div class="detail-img-box">
                @if($produit->photo)
                    <img src="{{ asset('storage/' . $produit->photo) }}" alt="{{ $produit->nom }} frais du port de Cocobeach">
                @else
                    <span style="font-size:1.1rem;font-weight:800;color:var(--text-3);">Photo en cours</span>
                @endif

                <div class="detail-badge-pos">
                    @if($arrivage && $arrivage->statut === 'disponible')
                        <span class="badge badge-green" style="font-size:0.75rem;padding:0.3rem 0.7rem;box-shadow:0 1px 4px rgba(0,0,0,0.15);">
                            En stock &middot; {{ $arrivage->quantite_disponible + 0 }} {{ $produit->unite }} disponibles
                        </span>
                    @elseif($arrivage && $arrivage->statut === 'annoncé')
                        <span class="badge badge-amber" style="font-size:0.75rem;padding:0.3rem 0.7rem;box-shadow:0 1px 4px rgba(0,0,0,0.15);">
                            Précommande pirogue &middot; Arrivée {{ $arrivage->arrive_le->format('H:i') }}
                        </span>
                    @else
                        <span class="badge badge-gray" style="font-size:0.75rem;padding:0.3rem 0.7rem;">
                            Arrivage à venir
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- COLONNE DROITE : CONTENU, DÉTAILS DE L'ESPÈCE & COMMANDE --}}
        <div class="detail-body">
            <span class="detail-cat-badge">{{ $produit->categorie->nom }}</span>

            <div class="detail-header-flex">
                <div>
                    <h1 class="detail-title">{{ $produit->nom }}</h1>
                    <div class="detail-subline">
                        <strong>{{ $specs['surnom'] }}</strong>
                        <div class="detail-scientific">{{ $specs['nom_scientifique'] }}</div>
                    </div>
                </div>

                <div class="detail-price-tag">
                    {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                    <div class="detail-price-unit">/ {{ $produit->unite }}</div>
                </div>
            </div>

            {{-- DESCRIPTION ENRICHIE DE L'ESPÈCE DIRECTEMENT À CÔTÉ DE L'IMAGE --}}
            <p class="species-desc-text">
                {{ $specs['description'] }}
            </p>

            {{-- TABLEAU DE CARACTÉRISTIQUES COMPACT --}}
            <table class="specs-table">
                <tbody>
                    <tr>
                        <td class="specs-label">Texture chair</td>
                        <td class="specs-value">{{ $specs['texture_chair'] }}</td>
                    </tr>
                    <tr>
                        <td class="specs-label">Cuisson idéale</td>
                        <td class="specs-value">{{ $specs['conseils_cuisson'] }}</td>
                    </tr>
                    <tr>
                        <td class="specs-label">Accords gabonais</td>
                        <td class="specs-value">{{ $specs['accompagnements'] }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- MODULE DE COMMANDE INTÉGRÉ & COMPACT --}}
            @if($arrivage)
                <form method="POST" action="{{ route('cocobeach.panier.ajouter') }}" class="order-inline-box">
                    @csrf
                    <input type="hidden" name="arrivage_id" value="{{ $arrivage->id }}">

                    <div class="order-inline-top">
                        <div style="display:flex;align-items:center;gap:0.6rem;">
                            <span style="font-weight:700;font-size:0.85rem;color:var(--text);">Quantité :</span>
                            <div class="stepper" style="border-width:1.5px;">
                                <button type="button" class="step-btn" style="padding:0.4rem 0.75rem;font-size:1rem;"
                                        onclick="majPrixFiche(-{{ $step }}, {{ $step }}, {{ $arrivage->quantite_disponible }}, {{ $produit->prix }})">−</button>
                                <input type="number" id="qte-fiche" name="quantite" class="step-input"
                                       style="width:50px;font-size:0.95rem;height:34px;"
                                       min="{{ $step }}" max="{{ $arrivage->quantite_disponible }}" step="{{ $step }}" value="1"
                                       oninput="majPrixFiche(0, {{ $step }}, {{ $arrivage->quantite_disponible }}, {{ $produit->prix }})" required>
                                <button type="button" class="step-btn" style="padding:0.4rem 0.75rem;font-size:1rem;"
                                        onclick="majPrixFiche({{ $step }}, {{ $step }}, {{ $arrivage->quantite_disponible }}, {{ $produit->prix }})">+</button>
                            </div>
                            <span style="font-size:0.85rem;font-weight:600;color:var(--text-2);">{{ $produit->unite }}</span>
                        </div>

                        <div style="text-align:right;">
                            <span style="font-size:0.8rem;color:var(--text-2);">Sous-total :</span>
                            <strong style="font-size:1.25rem;color:var(--primary);margin-left:0.3rem;">
                                <span id="montant-estime">{{ number_format($produit->prix, 0, ',', ' ') }}</span> FCFA
                            </strong>
                        </div>
                    </div>

                    {{-- OPTIONS DE PRÉPARATION GRATUITES AU PORT --}}
                    @if(!empty($specs['options_preparation']))
                        <div style="margin-bottom:0.75rem;padding-top:0.6rem;border-top:1px dashed #e2e8f0;">
                            <div style="font-weight:700;font-size:0.8rem;color:var(--text);margin-bottom:0.35rem;">
                                Préparation offerte au port :
                            </div>
                            <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                                @foreach($specs['options_preparation'] as $idx => $opt)
                                    <label class="prep-radio-pill">
                                        <input type="radio" name="preparation" value="{{ $opt }}" {{ $idx === 0 ? 'checked' : '' }}>
                                        <span>{{ $opt }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary w-full"
                            style="padding:0.75rem;font-size:0.95rem;border-radius:10px;font-weight:700;">
                        Ajouter
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('cocobeach.panier.ajouter') }}" class="order-inline-box">
                    @csrf
                    <input type="hidden" name="produit_id" value="{{ $produit->id }}">

                    <div class="order-inline-top">
                        <div style="display:flex;align-items:center;gap:0.6rem;">
                            <span style="font-weight:700;font-size:0.85rem;color:var(--text);">Quantité :</span>
                            <div class="stepper" style="border-width:1.5px;">
                                <button type="button" class="step-btn" style="padding:0.4rem 0.75rem;font-size:1rem;"
                                        onclick="majPrixFiche(-{{ $step }}, {{ $step }}, 30, {{ $produit->prix }})">−</button>
                                <input type="number" id="qte-fiche" name="quantite" class="step-input"
                                       style="width:50px;font-size:0.95rem;height:34px;"
                                       min="{{ $step }}" max="30" step="{{ $step }}" value="1"
                                       oninput="majPrixFiche(0, {{ $step }}, 30, {{ $produit->prix }})" required>
                                <button type="button" class="step-btn" style="padding:0.4rem 0.75rem;font-size:1rem;"
                                        onclick="majPrixFiche({{ $step }}, {{ $step }}, 30, {{ $produit->prix }})">+</button>
                            </div>
                            <span style="font-size:0.85rem;font-weight:600;color:var(--text-2);">{{ $produit->unite }}</span>
                        </div>

                        <div style="text-align:right;">
                            <span style="font-size:0.8rem;color:var(--text-2);">Sous-total :</span>
                            <strong style="font-size:1.25rem;color:var(--primary);margin-left:0.3rem;">
                                <span id="montant-estime">{{ number_format($produit->prix, 0, ',', ' ') }}</span> FCFA
                            </strong>
                        </div>
                    </div>

                    <div style="font-size:0.8rem;color:#b45309;background:#fef3c7;padding:0.45rem 0.75rem;border-radius:6px;margin-bottom:0.75rem;font-weight:600;">
                        Arrivage en approche &middot; Votre commande sera réservée en priorité dès l'accostage.
                    </div>

                    <button type="submit" class="btn btn-primary w-full"
                            style="padding:0.75rem;font-size:0.95rem;border-radius:10px;font-weight:700;">
                        Ajouter
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
function majPrixFiche(delta, minVal, maxVal, prixUnitaire) {
    var input = document.getElementById('qte-fiche');
    var current = parseFloat(input.value || '1');
    var next = Math.round((current + delta) * 100) / 100;
    if (next < minVal) next = minVal;
    if (next > maxVal) next = maxVal;
    if (delta !== 0) input.value = next;
    var total = Math.round(next * prixUnitaire);
    document.getElementById('montant-estime').textContent = total.toLocaleString('fr-FR');
}
</script>
@endsection
