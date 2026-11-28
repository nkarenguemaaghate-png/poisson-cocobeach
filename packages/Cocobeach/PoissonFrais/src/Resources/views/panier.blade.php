@extends('cocobeach::layout')

@section('content')
<style>
    /* =========================================================
       PAGE MON PANIER (STYLE BEAGRISHOP IMAGES 2 & 4)
       ========================================================= */
    .cart-page-wrap {
        max-width: 900px;
        margin: 0.5rem auto 4.5rem auto;
        padding: 0 1rem;
    }

    /* En-tête vert foncé avec stepper */
    .cart-green-top {
        background: var(--be-green-dark);
        color: #ffffff;
        border-radius: 18px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 4px 14px rgba(4,78,59,0.18);
    }
    .cart-header-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .btn-cart-back {
        color: #a7f3d0;
        font-size: 0.85rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        text-decoration: none;
    }
    .btn-cart-back:hover { color: #ffffff; }
    .cart-page-title {
        margin: 0;
        font-size: 1.45rem;
        font-weight: 900;
        letter-spacing: -0.02em;
    }
    .cart-page-sub {
        font-size: 0.8rem;
        color: #a7f3d0;
        margin-top: 0.15rem;
    }
    .cart-secure-pill {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    /* Stepper à 3 étapes (Panier -> Livraison -> Paiement) */
    .cart-stepper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        flex-wrap: wrap;
    }
    .cart-step-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.4rem 0.95rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 800;
        background: rgba(255, 255, 255, 0.1);
        color: #d1fae5;
    }
    .cart-step-pill.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .cart-step-num {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #0f172a;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 900;
    }
    .cart-step-pill:not(.active) .cart-step-num {
        background: rgba(255,255,255,0.25);
        color: #ffffff;
    }
    .cart-step-line {
        flex: 1;
        min-width: 20px;
        height: 2px;
        background: rgba(255, 255, 255, 0.2);
    }

    /* Cartes des articles du panier */
    .cart-items-list {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        margin-bottom: 1.5rem;
    }
    .cart-item-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 18px;
        padding: 1.15rem;
        display: flex;
        align-items: center;
        gap: 1.15rem;
        box-shadow: 0 2px 8px rgba(15,23,42,0.03);
        transition: border-color 0.15s;
    }
    .cart-item-card:hover {
        border-color: #cbd5e1;
    }
    @media (max-width: 580px) {
        .cart-item-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.85rem;
        }
    }
    .cart-item-img {
        width: 84px;
        height: 84px;
        border-radius: 14px;
        object-fit: cover;
        background: #f1f5f9;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
    }
    .cart-item-info {
        flex: 1;
        min-width: 0;
    }
    .cart-tag-origin {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.35rem;
    }
    .cart-item-nom {
        font-size: 1.1rem;
        font-weight: 900;
        color: #0f172a;
        margin: 0 0 0.25rem 0;
        line-height: 1.2;
    }
    .cart-item-vendeur {
        font-size: 0.78rem;
        color: #64748b;
        margin: 0 0 0.5rem 0;
    }
    .cart-item-pricing {
        display: flex;
        align-items: baseline;
        gap: 0.45rem;
    }
    .cart-item-prix-total {
        font-size: 1.15rem;
        font-weight: 900;
        color: #0f172a;
    }
    .cart-item-prix-unit {
        font-size: 0.78rem;
        color: #64748b;
    }

    /* Actions et Stepper de quantité */
    .cart-item-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.75rem;
    }
    @media (max-width: 580px) {
        .cart-item-actions {
            width: 100%;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.5rem;
            border-top: 1px dashed #e2e8f0;
        }
    }
    .btn-cart-trash {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 0.35rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.15s;
    }
    .btn-cart-trash:hover {
        color: #ef4444;
    }
    .cart-stepper-ctrl {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid #e2e8f0;
        border-radius: 999px;
        background: #ffffff;
        padding: 2px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    .cart-step-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: #f1f5f9;
        color: #0f172a;
        font-size: 1rem;
        font-weight: 800;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
    }
    .cart-step-btn:hover { background: #e2e8f0; }
    .cart-step-btn.btn-plus {
        background: #009e60;
        color: #ffffff;
    }
    .cart-step-btn.btn-plus:hover {
        background: #008552;
    }
    .cart-step-val {
        width: 40px;
        text-align: center;
        font-size: 0.92rem;
        font-weight: 900;
        color: #0f172a;
        border: none;
        outline: none;
        background: transparent;
    }

    /* Bouton enregistrer comme liste */
    .btn-save-cart-list {
        display: block;
        width: 100%;
        text-align: center;
        background: #ffffff;
        border: 1.5px dashed #cbd5e1;
        border-radius: 14px;
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
        font-weight: 800;
        color: #475569;
        text-decoration: none;
        margin-bottom: 1.5rem;
        transition: all 0.15s;
    }
    .btn-save-cart-list:hover {
        border-color: #009e60;
        color: #009e60;
        background: #ecfdf5;
    }

    /* Carte Récapitulatif (Image 4) */
    .cart-recap-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 18px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(15,23,42,0.04);
        margin-bottom: 1.5rem;
    }
    .cart-recap-head {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.05rem;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 1.15rem;
    }
    .recap-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.88rem;
        color: #475569;
        margin-bottom: 0.65rem;
    }
    .recap-line.total-line {
        font-size: 1.25rem;
        font-weight: 900;
        color: #0f172a;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1.5px solid #f1f5f9;
        margin-bottom: 0.35rem;
    }
    .recap-notice-sub {
        font-size: 0.78rem;
        color: #64748b;
        margin-bottom: 1rem;
    }
    .recap-alert-moon {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 1rem;
    }

    /* Barre fixe inférieure (Image 2 & 4) */
    .sticky-checkout-bar {
        position: fixed;
        bottom: 64px;
        left: 0;
        right: 0;
        background: #ffffff;
        border-top: 1.5px solid #e2e8f0;
        padding: 0.75rem 1.25rem;
        z-index: 950;
        box-shadow: 0 -4px 16px rgba(0,0,0,0.06);
    }
    .sticky-checkout-inner {
        max-width: 900px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }
    .sticky-total-label {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .sticky-total-val {
        font-size: 1.45rem;
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.02em;
        line-height: 1.1;
    }
    .btn-to-delivery {
        background: #009e60;
        color: #ffffff;
        font-size: 1rem;
        font-weight: 800;
        padding: 0.75rem 1.85rem;
        border-radius: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        box-shadow: 0 4px 14px rgba(0, 158, 96, 0.35);
        transition: all 0.15s;
    }
    .btn-to-delivery:hover {
        background: #008552;
        transform: translateY(-1px);
    }
    .sticky-secure-note {
        font-size: 0.72rem;
        color: #64748b;
        text-align: center;
        margin-top: 0.35rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
    }

    /* Grille responsive panier pour bureau, tablette et télévision */
    .cart-main-grid {
        display: block;
    }
    .desktop-cart-btn {
        display: none !important;
    }
    @media (min-width: 992px) {
        .cart-page-wrap {
            max-width: 1200px;
        }
        .cart-main-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 2rem;
            align-items: start;
        }
        .cart-sidebar-col {
            position: sticky;
            top: 75px;
        }
        .desktop-cart-btn {
            display: flex !important;
        }
        .sticky-checkout-bar {
            display: none !important;
        }
    }
    @media (min-width: 1440px) {
        .cart-page-wrap {
            max-width: 1360px;
        }
        .cart-main-grid {
            grid-template-columns: 1fr 420px;
            gap: 2.5rem;
        }
    }
    @media (min-width: 1920px) {
        .cart-page-wrap {
            max-width: 1580px;
        }
        .cart-main-grid {
            grid-template-columns: 1fr 460px;
            gap: 3rem;
        }
    }
    @media (max-width: 540px) {
        .cart-item-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .cart-item-img {
            width: 100%;
            height: 160px;
        }
        .cart-item-actions {
            width: 100%;
            justify-content: space-between;
            margin-top: 0.75rem;
        }
    }
</style>

<div class="cart-page-wrap">

    {{-- EN-TÊTE VERT AVEC STEPPER (IMAGE 2) --}}
    <div class="cart-green-top">
        <div class="cart-header-topbar">
            <div>
                <a href="{{ route('cocobeach.peche-du-jour') }}" class="btn-cart-back">
                    &larr; Retour
                </a>
                <h1 class="cart-page-title">Mon panier</h1>
                <div class="cart-page-sub">
                    {{ $lignes->count() }} article{{ $lignes->count() > 1 ? 's' : '' }} &middot; Du débarcadère à l'assiette
                </div>
            </div>

            <div class="cart-secure-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span>Paiement sécurisé</span>
            </div>
        </div>

        {{-- Stepper 1 Panier -> 2 Livraison -> 3 Paiement --}}
        <div class="cart-stepper">
            <div class="cart-step-pill active">
                <span class="cart-step-num">1</span>
                <span>Panier</span>
            </div>
            <div class="cart-step-line"></div>
            <div class="cart-step-pill">
                <span class="cart-step-num">2</span>
                <span>Livraison</span>
            </div>
            <div class="cart-step-line"></div>
            <div class="cart-step-pill">
                <span class="cart-step-num">3</span>
                <span>Paiement</span>
            </div>
        </div>
    </div>

    @if($lignes->isEmpty())
        {{-- Panier vide --}}
        <div style="background:#ffffff;border:1.5px solid #e2e8f0;border-radius:18px;padding:3rem 1.5rem;text-align:center;">
            <div style="width:64px;height:64px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem auto;color:#94a3b8;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
            </div>
            <h2 style="font-size:1.35rem;font-weight:900;color:#0f172a;margin:0 0 0.35rem 0;">Votre panier est vide</h2>
            <p style="font-size:0.88rem;color:#64748b;margin:0 0 1.5rem 0;">Découvrez les poissons frais du débarcadère de Cocobeach disponibles aujourd'hui.</p>
            <a href="{{ route('cocobeach.peche-du-jour') }}" class="btn-to-delivery" style="display:inline-flex;">
                Faire mon marché de la mer &rarr;
            </a>
        </div>
    @else
        <div class="cart-main-grid">
            <div class="cart-items-col">
                {{-- LISTE DES ARTICLES DANS LE PANIER (IMAGE 2) --}}
                <div class="cart-items-list">
                    @foreach($lignes as $l)
                        <div class="cart-item-card">
                            @if($l->produit->photo)
                                <img src="{{ asset('storage/' . $l->produit->photo) }}" alt="{{ $l->produit->nom }}" class="cart-item-img">
                            @else
                                <img src="{{ asset('storage/hero_cocobeach.jpg') }}" alt="{{ $l->produit->nom }}" class="cart-item-img">
                            @endif

                            <div class="cart-item-info">
                                <div class="cart-tag-origin">
                                    <span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:#009e60;"></span>
                                    Cocobeach &middot; Débarcadère
                                </div>
                                <h3 class="cart-item-nom">{{ $l->produit->nom }}</h3>
                                <div class="cart-item-vendeur">
                                    Pêche artisanale &middot; Conservation sous glace pilée
                                </div>
                                <div class="cart-item-pricing">
                                    <span class="cart-item-prix-total">{{ number_format($l->sous_total, 0, ',', ' ') }} FCFA</span>
                                    <span class="cart-item-prix-unit">({{ number_format($l->produit->prix, 0, ',', ' ') }} F / {{ $l->produit->unite }})</span>
                                </div>
                            </div>

                            <div class="cart-item-actions">
                                {{-- Bouton Supprimer --}}
                                <form method="POST" action="{{ route('cocobeach.panier.retirer', $l->arrivage_id) }}" onsubmit="return confirm('Retirer cet article du panier ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-cart-trash" title="Retirer l'article">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                        </svg>
                                    </button>
                                </form>

                                {{-- Stepper de quantité --}}
                                <form method="POST" action="{{ route('cocobeach.panier.maj') }}" class="cart-stepper-ctrl">
                                    @csrf
                                    <input type="hidden" name="arrivage_id" value="{{ $l->arrivage_id }}">
                                    @php
                                        $step = in_array($l->produit->unite, ['tas', 'unité']) ? 1 : 0.5;
                                    @endphp
                                    <button type="submit" name="quantite" value="{{ max(0, $l->quantite - $step) }}" class="cart-step-btn" title="Diminuer">
                                        &minus;
                                    </button>
                                    <input type="text" class="cart-step-val" value="{{ $l->quantite + 0 }}" readonly>
                                    <button type="submit" name="quantite" value="{{ $l->quantite + $step }}" class="cart-step-btn btn-plus" title="Augmenter">
                                        &plus;
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Enregistrer comme liste --}}
                <a href="javascript:void(0)" onclick="alert('Votre panier est automatiquement mémorisé dans votre session !');" class="btn-save-cart-list">
                    Enregistrer ce panier comme liste
                </a>
            </div> {{-- Fin .cart-items-col --}}

            {{-- RÉCAPITULATIF (IMAGE 4) SUR COLONNE DROITE EN DESKTOP/TV --}}
            <div class="cart-sidebar-col">
                <div class="cart-recap-box">
                    <div class="cart-recap-head">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                        <span>Récapitulatif</span>
                    </div>

                    <div class="recap-line">
                        <span>Sous-total produits ({{ $lignes->count() }} article{{ $lignes->count() > 1 ? 's' : '' }})</span>
                        <strong style="color:#0f172a;">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</strong>
                    </div>

                    <div class="recap-line">
                        <span>Frais de service</span>
                        <span style="font-weight:700;color:#009e60;">Offerts (0 FCFA)</span>
                    </div>

                    <div class="recap-line total-line">
                        <span>Total à payer</span>
                        <span>{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                    </div>

                    <div class="recap-notice-sub">
                        La livraison est calculée à l'étape suivante, selon votre adresse.
                    </div>

                    <div class="recap-alert-moon">
                        <span>🌙</span>
                        <span>Arrivages du matin : livraison sous glace dès 8h dans le Grand Libreville.</span>
                    </div>

                    <div style="display:flex;justify-content:flex-end;align-items:center;gap:0.5rem;font-size:0.8rem;color:#64748b;margin-bottom:1rem;">
                        <span>Devise :</span>
                        <select style="border:1.5px solid #cbd5e1;border-radius:8px;padding:0.25rem 0.5rem;font-size:0.8rem;background:#fff;font-weight:700;">
                            <option value="XAF" selected>F CFA seulement</option>
                        </select>
                    </div>

                    {{-- Bouton de validation pour écrans larges PC, tablettes et TV --}}
                    <a href="{{ route('cocobeach.checkout') }}" class="btn-to-delivery desktop-cart-btn" style="width:100%;justify-content:center;box-sizing:border-box;">
                        <span>Passer à la livraison &rarr;</span>
                    </a>
                </div>
            </div> {{-- Fin .cart-sidebar-col --}}
        </div> {{-- Fin .cart-main-grid --}}

        {{-- BARRE FIXE INFÉRIEURE AVEC BOUTON LIVRAISON (IMAGE 2 & 4) --}}
        <div class="sticky-checkout-bar">
            <div class="sticky-checkout-inner">
                <div>
                    <div class="sticky-total-label">Total hors livraison</div>
                    <div class="sticky-total-val">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</div>
                </div>

                <a href="{{ route('cocobeach.checkout') }}" class="btn-to-delivery">
                    <span>Livraison &rarr;</span>
                </a>
            </div>
            <div class="sticky-secure-note">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                <span>Paiement sécurisé &middot; confirmation et suivi par WhatsApp</span>
            </div>
        </div>
    @endif

</div>
@endsection
