@extends('cocobeach::layout')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    /* =========================================================
       PAGE LIVRAISON & CHECKOUT (STYLE BEAGRISHOP IMAGES 3 À 9)
       ========================================================= */
    .delivery-page-wrap {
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

    /* Stepper à 3 étapes (Panier coché -> Livraison active -> Paiement) */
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
        text-decoration: none;
    }
    .cart-step-pill.completed {
        background: rgba(16, 185, 129, 0.25);
        color: #ffffff;
        border: 1px solid rgba(16, 185, 129, 0.5);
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
    .cart-step-pill.completed .cart-step-num {
        background: #10b981;
        color: #ffffff;
    }
    .cart-step-pill:not(.active):not(.completed) .cart-step-num {
        background: rgba(255,255,255,0.25);
        color: #ffffff;
    }
    .cart-step-line {
        flex: 1;
        min-width: 20px;
        height: 2px;
        background: rgba(255, 255, 255, 0.2);
    }
    .cart-step-line.completed {
        background: #10b981;
    }

    /* Cartes de sections */
    .delivery-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 18px;
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 2px 8px rgba(15,23,42,0.03);
    }
    .delivery-card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.15rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .delivery-card-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1.05rem;
        font-weight: 900;
        color: #0f172a;
        margin: 0;
    }
    .badge-logistique {
        font-size: 0.72rem;
        font-weight: 800;
        color: #065f46;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        letter-spacing: 0.04em;
    }

    /* Options Mode de Réception (Image 3 & 5) */
    .mode-options-grid {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .mode-option-row {
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 1rem 1.15rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: all 0.15s ease;
        background: #ffffff;
    }
    .mode-option-row:hover {
        border-color: #cbd5e1;
    }
    .mode-option-row.selected {
        border-color: #009e60;
        background: #f0fdf4;
        box-shadow: 0 2px 8px rgba(0, 158, 96, 0.12);
    }
    .mode-option-left {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }
    .mode-option-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        flex-shrink: 0;
    }
    .mode-option-row.selected .mode-option-icon {
        background: #009e60;
        color: #ffffff;
    }
    .mode-option-name {
        font-size: 0.95rem;
        font-weight: 900;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    .mode-option-sub {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 0.15rem;
    }
    .mode-option-price {
        font-size: 0.92rem;
        font-weight: 900;
        color: #0f172a;
        text-align: right;
    }
    .badge-eco {
        font-size: 0.65rem;
        font-weight: 800;
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        padding: 0.1rem 0.45rem;
        border-radius: 4px;
    }

    /* Carte & Géolocalisation (Image 6) */
    .map-header-tabs {
        display: flex;
        background: #f1f5f9;
        padding: 3px;
        border-radius: 10px;
        gap: 4px;
        margin-bottom: 1rem;
    }
    .map-tab-btn {
        flex: 1;
        padding: 0.5rem 0.75rem;
        font-size: 0.8rem;
        font-weight: 800;
        color: #64748b;
        background: transparent;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-align: center;
        transition: all 0.15s;
    }
    .map-tab-btn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .btn-use-my-position {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 0.65rem 1rem;
        font-size: 0.85rem;
        font-weight: 800;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        margin-bottom: 0.85rem;
        transition: all 0.15s;
    }
    .btn-use-my-position:hover {
        border-color: #009e60;
        background: #ecfdf5;
        color: #065f46;
    }
    .map-search-row {
        position: relative;
        margin-bottom: 0.85rem;
    }
    .map-search-row input {
        width: 100%;
        height: 44px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 2.5rem 0 1rem;
        font-size: 0.88rem;
        box-sizing: border-box;
        outline: none;
    }
    .map-search-row input:focus {
        border-color: #009e60;
    }
    .map-search-row button {
        position: absolute;
        right: 6px;
        top: 6px;
        bottom: 6px;
        width: 32px;
        background: transparent;
        border: none;
        color: #64748b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    #delivery-map-container {
        height: 250px;
        border-radius: 14px;
        overflow: hidden;
        border: 1.5px solid #cbd5e1;
        margin-bottom: 0.5rem;
        cursor: crosshair;
    }
    .chip-repere {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 0.28rem 0.65rem;
        font-size: 0.74rem;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
        user-select: none;
    }
    .chip-repere:hover {
        background: #e2e8f0;
        border-color: #009e60;
        color: #009e60;
    }
        z-index: 10;
    }

    /* Formulaire Coordonnées & Précision (Image 7) */
    .alert-cgu-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 0.78rem;
        color: #475569;
        line-height: 1.45;
        margin-bottom: 1rem;
    }
    .form-group-custom {
        margin-bottom: 0.95rem;
    }
    .form-label-custom {
        display: block;
        font-size: 0.82rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.35rem;
    }
    .form-input-custom, .form-select-custom {
        width: 100%;
        height: 44px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 0.85rem;
        font-size: 0.88rem;
        color: #0f172a;
        background: #ffffff;
        box-sizing: border-box;
        outline: none;
        font-family: inherit;
        transition: border-color 0.15s;
    }
    .form-input-custom:focus, .form-select-custom:focus {
        border-color: #009e60;
        box-shadow: 0 0 0 3px rgba(0, 158, 96, 0.12);
    }
    .form-sub-hint {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.3rem;
    }

    /* Créneau & Cadeau (Image 8) */
    .gift-checkbox-row {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        cursor: pointer;
        margin-top: 1rem;
    }
    .gift-checkbox-row input {
        width: 18px;
        height: 18px;
        accent-color: #009e60;
    }

    /* Paiement Mobile Money & WhatsApp (Image 9 & Validation existante) */
    .operator-select-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .operator-radio-card {
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        cursor: pointer;
        background: #ffffff;
        transition: all 0.15s;
    }
    .operator-radio-card.selected {
        border-color: #009e60;
        background: #ecfdf5;
    }
    .operator-radio-card input {
        accent-color: #009e60;
    }

    /* Récapitulatif Final (Image 9) */
    .cart-recap-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 18px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(15,23,42,0.04);
        margin-bottom: 1.5rem;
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
        font-size: 1.35rem;
        font-weight: 900;
        color: #0f172a;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1.5px solid #f1f5f9;
        margin-bottom: 0.35rem;
    }

    /* Barre fixe inférieure (Image 9) */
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
        border: none;
        cursor: pointer;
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

    /* Grille responsive bureau, tablette large et télévision */
    .checkout-main-grid {
        display: block;
    }
    .desktop-checkout-btn {
        display: none !important;
    }
    @media (min-width: 992px) {
        .delivery-page-wrap {
            max-width: 1200px;
        }
        .checkout-main-grid {
            display: grid;
            grid-template-columns: 1fr 390px;
            gap: 2rem;
            align-items: start;
        }
        .checkout-recap-col {
            position: sticky;
            top: 75px;
        }
        .desktop-checkout-btn {
            display: flex !important;
        }
        .sticky-checkout-bar {
            display: none !important;
        }
    }
    @media (min-width: 1440px) {
        .delivery-page-wrap {
            max-width: 1360px;
        }
        .checkout-main-grid {
            grid-template-columns: 1fr 420px;
            gap: 2.5rem;
        }
    }
    @media (min-width: 1920px) {
        .delivery-page-wrap {
            max-width: 1580px;
        }
        .checkout-main-grid {
            grid-template-columns: 1fr 480px;
            gap: 3rem;
        }
    }
</style>

<div class="delivery-page-wrap">

    {{-- EN-TÊTE VERT AVEC STEPPER (IMAGES 3, 5, 9) --}}
    <div class="cart-green-top">
        <div class="cart-header-topbar">
            <div>
                <a href="{{ route('cocobeach.panier') }}" class="btn-cart-back">
                    &larr; Retour au panier
                </a>
                <h1 class="cart-page-title">Livraison</h1>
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

        {{-- Stepper 1 Panier (coché) -> 2 Livraison (actif) -> 3 Paiement --}}
        <div class="cart-stepper">
            <a href="{{ route('cocobeach.panier') }}" class="cart-step-pill completed">
                <span class="cart-step-num">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </span>
                <span>Panier</span>
            </a>
            <div class="cart-step-line completed"></div>
            <div class="cart-step-pill active">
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

    @if(!$customer)
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:0.75rem 1rem;margin-bottom:1.25rem;display:flex;align-items:center;justify-content:space-between;gap:0.75rem;flex-wrap:wrap;">
            <div style="font-size:0.82rem;color:#475569;">
                <span>✨ <strong>Commande directe sans mot de passe :</strong> Renseignez simplement votre numéro WhatsApp ci-dessous.</span>
            </div>
            <a href="{{ route('cocobeach.login', ['redirect_to' => 'checkout']) }}" style="font-size:0.78rem;font-weight:700;color:#009e60;text-decoration:none;white-space:nowrap;">
                J'ai déjà un compte client &rarr;
            </a>
        </div>
    @endif

    {{-- FORMULAIRE OFFICIEL DE COMMANDE & LIVRAISON --}}
    <form method="POST" action="{{ route('cocobeach.commander') }}" id="checkout-main-form">
        @csrf

        <div class="checkout-main-grid">
            <div class="checkout-cards-col">
                {{-- 1. VOS COORDONNÉES WHATSAPP (IMAGE 1) --}}
        <div class="delivery-card">
            <div style="display:flex;align-items:center;gap:0.65rem;margin-bottom:0.75rem;">
                <div style="width:38px;height:38px;border-radius:10px;background:#ecfdf5;display:flex;align-items:center;justify-content:center;color:#009e60;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                </div>
                <h2 style="font-size:1.15rem;font-weight:900;color:#0f172a;margin:0;">Vos coordonnées</h2>
            </div>
            <div style="font-size:0.85rem;color:#475569;margin-bottom:0.85rem;">
                Le livreur vous contactera sur ce numéro WhatsApp.
            </div>

            <div style="display:flex;gap:0.5rem;align-items:center;margin-bottom:0.45rem;">
                <div style="min-width:115px;">
                    <select name="indicatif" class="form-select-custom" style="padding:0.75rem 0.65rem;font-weight:700;font-size:0.9rem;border-radius:12px;background:#f8fafc;border:1.5px solid #cbd5e1;">
                        <option value="+241" selected>GA +241</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <input type="tel" name="numero" class="form-input-custom" value="{{ old('numero', $customer?->phone) }}" placeholder="077 12 34 56" required style="font-size:1.02rem;font-weight:700;letter-spacing:0.5px;padding:0.75rem 1rem;border-radius:12px;border:1.5px solid #cbd5e1;">
                </div>
            </div>
            <div style="font-size:0.75rem;color:#64748b;">
                9 chiffres : 074 / 076 / 077 (Airtel) ou 060 / 062 / 065 / 066 (Moov).
            </div>
        </div>

        {{-- 2. MODE DE RÉCEPTION --}}
            <div class="delivery-card">
                <div class="delivery-card-head">
                    <h2 class="delivery-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.2">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                        <span>Mode de réception</span>
                    </h2>
                    <span class="badge-logistique">LOGISTIQUE COCOBEACH</span>
                </div>

                <div class="mode-options-grid">
                    {{-- Option 1 : Livraison à domicile --}}
                    <label class="mode-option-row selected" id="row-mode-livraison" onclick="selectReceptionMode('livraison')">
                        <div class="mode-option-left">
                            <input type="radio" name="mode" value="livraison" id="radio-mode-livraison" checked style="display:none;">
                            <div class="mode-option-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <rect x="1" y="3" width="15" height="13"></rect>
                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                </svg>
                            </div>
                            <div>
                                <div class="mode-option-name">Livraison à domicile</div>
                                <div class="mode-option-sub">Cocobeach Fleet &middot; Chez vous, avec suivi en direct du livreur</div>
                            </div>
                        </div>
                        <div class="mode-option-price" id="badge-prix-livraison">
                            Selon quartier
                        </div>
                    </label>

                    {{-- Option 2 : Retrait en point relais --}}
                    <label class="mode-option-row" id="row-mode-relais" onclick="selectReceptionMode('relais')">
                        <div class="mode-option-left">
                            <div class="mode-option-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                            </div>
                            <div>
                                <div class="mode-option-name">
                                    <span>Retrait en point relais</span>
                                    <span class="badge-eco">ÉCO</span>
                                </div>
                                <div class="mode-option-sub">Point relais partenaire ouvert près de chez vous (Akébé, Angondjé)</div>
                            </div>
                        </div>
                        <div class="mode-option-price">
                            500 F
                        </div>
                    </label>

                    {{-- Option 3 : Retrait au débarcadère --}}
                    <label class="mode-option-row" id="row-mode-retrait" onclick="selectReceptionMode('retrait')">
                        <div class="mode-option-left">
                            <input type="radio" name="mode" value="retrait" id="radio-mode-retrait" style="display:none;">
                            <div class="mode-option-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="mode-option-name">Retrait chez le vendeur</div>
                                <div class="mode-option-sub">Sur place au débarcadère de Cocobeach</div>
                            </div>
                        </div>
                        <div class="mode-option-price" style="color:#009e60;">
                            Gratuit
                        </div>
                    </label>
                </div>
            </div>

            {{-- 2. COCOBEACH LOCATION · DESTINATION (IMAGE 6) --}}
            <div class="delivery-card" id="section-carte-gps">
                <div class="delivery-card-head">
                    <h2 class="delivery-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.2">
                            <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon>
                            <line x1="8" y1="2" x2="8" y2="18"></line>
                            <line x1="16" y1="6" x2="16" y2="22"></line>
                        </svg>
                        <span>Cocobeach Location &middot; Destination</span>
                    </h2>
                </div>

                <div class="map-header-tabs">
                    <button type="button" class="map-tab-btn" id="tab-ma-position" onclick="activerTabPosition('ma-position')">Ma position</button>
                    <button type="button" class="map-tab-btn active" id="tab-sur-carte" onclick="activerTabPosition('sur-carte')">Sur la carte</button>
                    <button type="button" class="map-tab-btn" id="tab-point-relais" onclick="activerTabPosition('point-relais')">Point relais</button>
                </div>

                <button type="button" class="btn-use-my-position" id="btn-use-my-pos" onclick="activerTabPosition('ma-position')">
                    <span style="color:#ef4444;">📍</span>
                    <span>Utiliser ma position GPS</span>
                </button>

                <div class="map-search-row">
                    <input type="text" id="map-search-input" placeholder="Rechercher : quartier, carrefour, école, église..." oninput="chercherSurCarte(false)" onkeydown="if(event.key==='Enter'){event.preventDefault();chercherSurCarte(true);}">
                    <button type="button" onclick="chercherSurCarte(true)" title="Rechercher sur la carte">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </div>

                {{-- Carte Leaflet --}}
                <div id="delivery-map-container"></div>
                <div style="font-size:0.75rem;color:#475569;display:flex;justify-content:space-between;align-items:center;margin-top:0.35rem;background:#f8fafc;padding:0.35rem 0.6rem;border-radius:8px;border:1px solid #e2e8f0;">
                    <span>👉 Touchez la carte pour déplacer le repère.</span>
                    <span id="coords-display" style="font-family:monospace;font-weight:800;color:#044e3b;">Libreville Centre</span>
                </div>
            </div>

            {{-- 3. ADRESSE DE LIVRAISON & COORDONNÉES (IMAGE 7) --}}
            <div class="delivery-card" id="section-adresse-details">
                <div class="alert-cgu-box">
                    Vous êtes responsable de l'exactitude de l'adresse et du point placé sur la carte. En cas d'erreur de votre part, un déplacement supplémentaire peut être facturé ou la commande annulée (CGU, article « Adresse et position »).
                </div>

                <div class="form-group-custom">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.35rem;">
                        <label class="form-label-custom" style="margin:0;">Choisissez votre quartier</label>
                        <button type="button" onclick="activerTabPosition('ma-position')" style="background:none;border:none;color:#009e60;font-size:0.78rem;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:0.25rem;">
                            <span>📍 Me localiser</span>
                        </button>
                    </div>
                    <select name="quartier_id" id="quartier_id" class="form-select-custom" onchange="syncQuartierDropdownToMap()" required>
                        <option value="" data-frais="0">— Sélectionnez votre quartier —</option>
                        @foreach($quartiers as $q)
                            <option value="{{ $q->id }}" data-frais="{{ $q->frais_livraison }}" {{ (session('selected_quartier_id') == $q->id || $loop->first) ? 'selected' : '' }}>
                                {{ $q->nom }} (+{{ number_format($q->frais_livraison, 0, ',', ' ') }} FCFA de livraison)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Nom de la personne qui reçoit</label>
                    <input type="text" name="nom_destinataire" id="nom_destinataire" class="form-input-custom" value="{{ old('nom_destinataire', $customer ? ($customer->first_name . ' ' . $customer->last_name) : '') }}" placeholder="Ex: Jean Paul Ndong" required>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Adresse précise (rue, immeuble, étage...)</label>
                    <input type="text" name="quartier_saisi" id="quartier_saisi" class="form-input-custom" value="{{ old('quartier_saisi', session('selected_quartier_saisi')) }}" placeholder="Ex: PK12, après le rond-point, Villa 12">
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Point de repère — ex. en face de la pharmacie</label>
                    <input type="text" name="adresse_repere" id="adresse_repere" class="form-input-custom" value="{{ old('adresse_repere') }}" placeholder="Ex: Face à la pharmacie de garde, portail vert" oninput="syncRepereInputToMap(this.value)">
                    <div class="form-sub-hint">Le point de repère fait gagner le plus de temps au livreur.</div>

                    {{-- Suggestions de repères rapides gabonais en 1 clic --}}
                    <div style="display:flex;gap:0.35rem;flex-wrap:wrap;margin-top:0.5rem;">
                        <button type="button" class="chip-repere" onclick="insererRepere('Face à la pharmacie')">🏥 Face pharmacie</button>
                        <button type="button" class="chip-repere" onclick="insererRepere('Au carrefour')">🛑 Au carrefour</button>
                        <button type="button" class="chip-repere" onclick="insererRepere('Près de l\'école')">🏫 Près de l'école</button>
                        <button type="button" class="chip-repere" onclick="insererRepere('À côté de l\'église')">⛪ À côté de l'église</button>
                        <button type="button" class="chip-repere" onclick="insererRepere('Au grand marché')">🏪 Au marché</button>
                        <button type="button" class="chip-repere" onclick="insererRepere('Portail / Barrière bleue')">🚪 Portail bleu</button>
                    </div>
                </div>

                <div class="form-group-custom">
                    <label class="form-label-custom">Instructions pour le livreur (facultatif)</label>
                    <input type="text" name="instructions" class="form-input-custom" value="{{ old('instructions') }}" placeholder="Ex: Appeler en arrivant, laisser au gardien...">
                </div>
            </div>

            {{-- 4. CRÉNEAU DE RÉCEPTION & OPTION CADEAU (IMAGE 8) --}}
            <div class="delivery-card">
                <div class="delivery-card-head" style="margin-bottom:0.75rem;">
                    <h2 class="delivery-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Créneau de réception</span>
                    </h2>
                </div>

                <div class="form-group-custom">
                    <select name="creneau" class="form-select-custom">
                        <option value="immediat" selected>Dès que possible (Livré sous 2 à 4 heures)</option>
                        <option value="matin">Matinée (8h00 - 12h00)</option>
                        <option value="apres-midi">Après-midi (14h00 - 18h00)</option>
                        <option value="soir">Soirée (18h00 - 20h00)</option>
                    </select>
                    <div class="form-sub-hint">Le créneau est transmis au vendeur et au livreur, qui s'organisent en conséquence.</div>
                </div>

                <label class="gift-checkbox-row">
                    <input type="checkbox" name="is_gift" value="1">
                    <div>
                        <div style="font-size:0.88rem;font-weight:800;color:#0f172a;">Commander comme cadeau</div>
                        <div style="font-size:0.75rem;color:#64748b;">Faire livrer à un proche avec un message personnalisé</div>
                    </div>
                </label>
            </div>

            {{-- 5. FINALISATION WHATSAPP DIRECTE (Paiement validé via QR Code sur le ticket de marché) --}}
            <input type="hidden" name="operateur" value="Mobile Money">
            <input type="hidden" name="reference" value="Preuve sur WhatsApp">

            </div> {{-- Fin .checkout-cards-col --}}

            {{-- 6. RÉCAPITULATIF (IMAGE 9) SUR COLONNE DROITE EN DESKTOP/TV --}}
            <div class="checkout-recap-col">
                <div class="cart-recap-box">
                    <div style="font-size:1.05rem;font-weight:900;color:#0f172a;margin-bottom:1.15rem;display:flex;align-items:center;gap:0.45rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.4"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                        <span>Récapitulatif</span>
                    </div>

                    <div class="recap-line">
                        <span>Sous-total produits ({{ $lignes->count() }} article{{ $lignes->count() > 1 ? 's' : '' }})</span>
                        <strong style="color:#0f172a;" id="val-sous-total" data-subtotal="{{ $subtotal }}">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</strong>
                    </div>

                    <div class="recap-line">
                        <span>Livraison à domicile (Cocobeach Fleet)</span>
                        <strong style="color:#009e60;" id="val-frais-livraison">0 FCFA</strong>
                    </div>

                    <div class="recap-line">
                        <span>Frais de service</span>
                        <span style="font-weight:700;color:#009e60;">Offerts (0 FCFA)</span>
                    </div>

                    <div class="recap-line total-line">
                        <span>Total à payer</span>
                        <span id="val-total-final">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                    </div>

                    <div style="font-size:0.78rem;color:#64748b;margin-bottom:0.85rem;">
                        Pas de frais cachés : ce total est celui qui sera facturé.
                    </div>

                    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:0.75rem 1rem;font-size:0.8rem;color:#475569;display:flex;align-items:center;gap:0.5rem;margin-bottom:1rem;">
                        <span>🌙</span>
                        <span>Arrivages du matin : livraison sous glace dès 8 h.</span>
                    </div>

                    {{-- Bouton de validation pour écrans PC, tablettes larges et TV --}}
                    <button type="submit" class="btn-to-delivery desktop-checkout-btn" style="width:100%;justify-content:center;">
                        <span>Valider et payer &rarr;</span>
                    </button>
                    <div class="desktop-checkout-btn" style="font-size:0.75rem;color:#64748b;justify-content:center;margin-top:0.45rem;display:flex;align-items:center;gap:0.35rem;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <span>Paiement sécurisé &middot; remise contre votre code</span>
                    </div>
                </div>
            </div> {{-- Fin .checkout-recap-col --}}
        </div> {{-- Fin .checkout-main-grid --}}

        {{-- 7. BARRE FIXE INFÉRIEURE AVEC BOUTON PAIEMENT (IMAGE 9) - MOBILES --}}
            <div class="sticky-checkout-bar">
                <div class="sticky-checkout-inner">
                    <div>
                        <div class="sticky-total-label">Total à payer</div>
                        <div class="sticky-total-val" id="sticky-total-val">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</div>
                    </div>

                    <button type="submit" class="btn-to-delivery">
                        <span>Paiement &rarr;</span>
                    </button>
                </div>
                <div class="sticky-secure-note">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    <span>Paiement sécurisé &middot; remise contre votre code à 4 chiffres</span>
                </div>
            </div>
        </form>

</div>

<script>
var map, marker;
var currentMode = 'livraison';

// Base de données des repères, carrefours et quartiers du Grand Libreville & Cocobeach
var GABON_LANDMARKS = [
    { name: "Derrière l'Hôpital", aliases: ["derriere l hopital", "derriere hopital", "hopital general", "chul"], lat: 0.3885, lng: 9.4520, zone: "centre" },
    { name: "Akébé Ville", aliases: ["akebe", "akebe ville", "marche akebe", "carrefour snipper", "snipper"], lat: 0.3860, lng: 9.4570, zone: "centre" },
    { name: "Akébé Kinguélé", aliases: ["kinguele", "akebe kinguele", "camp de police"], lat: 0.3820, lng: 9.4630, zone: "centre" },
    { name: "Quartier Louis", aliases: ["louis", "quai louis", "bord de mer louis"], lat: 0.4050, lng: 9.4350, zone: "centre" },
    { name: "Glass", aliases: ["glass", "baraka", "saint michel", "carrefour glass"], lat: 0.3780, lng: 9.4470, zone: "centre" },
    { name: "Oloumi", aliases: ["oloumi", "zone industrielle", "marche oloumi"], lat: 0.3840, lng: 9.4420, zone: "centre" },
    { name: "Mont-Bouët", aliases: ["mont bouet", "marche mont bouet", "gare routiere", "sorbonne"], lat: 0.3960, lng: 9.4510, zone: "centre" },
    { name: "Sainte-Marie", aliases: ["sainte marie", "vallee sainte marie", "cathedrale"], lat: 0.4010, lng: 9.4450, zone: "centre" },
    { name: "Charbonnages", aliases: ["charbonnages", "rond point charbonnages", "camp de gaulle"], lat: 0.4350, lng: 9.4550, zone: "centre" },
    { name: "Bas de Gué-Gué", aliases: ["gue gue", "bas de gue gue", "haut de gue gue"], lat: 0.4280, lng: 9.4280, zone: "centre" },
    { name: "PK5", aliases: ["pk5", "pk 5", "carrefour pk5"], lat: 0.3950, lng: 9.4750, zone: "pk" },
    { name: "PK6 / PK7", aliases: ["pk6", "pk 6", "pk7", "pk 7", "sotega"], lat: 0.3930, lng: 9.4850, zone: "pk" },
    { name: "PK8", aliases: ["pk8", "pk 8", "marche bananes"], lat: 0.3920, lng: 9.4950, zone: "pk" },
    { name: "PK9 / Hôpital Militaire", aliases: ["pk9", "pk 9", "hopital militaire", "belle vue"], lat: 0.3900, lng: 9.5080, zone: "pk" },
    { name: "PK10 / PK11", aliases: ["pk10", "pk 10", "pk11", "pk 11"], lat: 0.3880, lng: 9.5200, zone: "pk" },
    { name: "PK12", aliases: ["pk12", "pk 12", "rond point 12", "marche pk12"], lat: 0.3850, lng: 9.5350, zone: "pk" },
    { name: "PK13 / PK14 / PK15", aliases: ["pk13", "pk 13", "pk14", "pk 14", "pk15", "pk 15", "bizango", "bikele"], lat: 0.3820, lng: 9.5550, zone: "pk" },
    { name: "Nzeng-Ayong", aliases: ["nzeng ayong", "carrefour leon mba", "carrefour fin goudron", "stade nzeng ayong", "carrefour gigi"], lat: 0.4150, lng: 9.4850, zone: "pk" },
    { name: "Angondjé", aliases: ["angondje", "chateau", "stade d angondje", "amissa", "chu angondje"], lat: 0.4850, lng: 9.4150, zone: "akanda" },
    { name: "Sablière", aliases: ["sabliere", "la sabliere", "aeroport", "leon mba"], lat: 0.4580, lng: 9.4120, zone: "akanda" },
    { name: "Avorbam", aliases: ["avorbam", "sherko", "delta"], lat: 0.5050, lng: 9.3950, zone: "akanda" },
    { name: "Cap Esterias", aliases: ["cap esterias", "le cap", "cap"], lat: 0.6150, lng: 9.3350, zone: "akanda" },
    { name: "Owendo Port", aliases: ["owendo", "port d owendo", "port owendo", "alénakiri", "alenakiri", "sni owendo"], lat: 0.3150, lng: 9.5050, zone: "owendo" },
    { name: "Ntoum", aliases: ["ntoum", "usine d eau ntoum", "gare ntoum"], lat: 0.3850, lng: 9.7600, zone: "ntoum" },
    { name: "Cocobeach (Débarcadère / Port)", aliases: ["cocobeach", "port cocobeach", "debarcadere", "frontiere cocobeach"], lat: 0.9950, lng: 9.5850, zone: "cocobeach" }
];

document.addEventListener('DOMContentLoaded', function() {
    initLeafletMap();
    majCalculLivraison();
});

function initLeafletMap() {
    var mapEl = document.getElementById('delivery-map-container');
    if (!mapEl) return;

    // Coordonnées par défaut : Derrière l'Hôpital / Libreville centre
    var defaultLat = 0.3885;
    var defaultLng = 9.4520;

    map = L.map('delivery-map-container').setView([defaultLat, defaultLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    // 1. Clic direct sur la carte : déplace instantanément le repère
    map.on('click', function(e) {
        activerTabPosition('sur-carte');
        placerRepereSurCoords(e.latlng.lat, e.latlng.lng, null, 'Carte');
    });

    // 2. Déplacement manuel du marqueur
    marker.on('dragend', function (e) {
        var pos = marker.getLatLng();
        activerTabPosition('sur-carte');
        placerRepereSurCoords(pos.lat, pos.lng, null, 'Repère');
    });
}

function trouverLieuPlusProche(lat, lng) {
    var closest = GABON_LANDMARKS[0];
    var minDist = 999999;
    for (var i = 0; i < GABON_LANDMARKS.length; i++) {
        var lm = GABON_LANDMARKS[i];
        var d = Math.pow(lm.lat - lat, 2) + Math.pow(lm.lng - lng, 2);
        if (d < minDist) {
            minDist = d;
            closest = lm;
        }
    }
    return closest;
}

function associerZoneDropdown(zone, nomLieu) {
    var select = document.getElementById('quartier_id');
    if (!select) return;

    var nomLieuNorm = (nomLieu || '').toLowerCase();

    for (var i = 0; i < select.options.length; i++) {
        var optText = select.options[i].text.toLowerCase();
        if (zone === 'cocobeach' && optText.includes('cocobeach')) {
            select.selectedIndex = i; break;
        } else if (zone === 'ntoum' && optText.includes('ntoum')) {
            select.selectedIndex = i; break;
        } else if (zone === 'akanda' && (optText.includes('akanda') || optText.includes('angondj'))) {
            select.selectedIndex = i; break;
        } else if (zone === 'owendo' && optText.includes('owendo')) {
            select.selectedIndex = i; break;
        } else if (zone === 'pk' && (optText.includes('pk') || optText.includes('nzeng'))) {
            select.selectedIndex = i; break;
        } else if (zone === 'centre' && (optText.includes('centre') || optText.includes('glass') || optText.includes('louis'))) {
            select.selectedIndex = i; break;
        } else if (optText.includes(nomLieuNorm)) {
            select.selectedIndex = i; break;
        }
    }
    majCalculLivraison();
}

function placerRepereSurCoords(lat, lng, nomLieu, source) {
    if (!map || !marker) return;

    map.setView([lat, lng], Math.max(map.getZoom(), 14));
    marker.setLatLng([lat, lng]);

    var lieu = nomLieu ? { name: nomLieu, zone: null } : trouverLieuPlusProche(lat, lng);
    if (lieu.zone) {
        associerZoneDropdown(lieu.zone, lieu.name);
    }

    var affichage = (source ? source + ' : ' : '📍 ') + (lieu.name || 'Position choisie') + ' (' + lat.toFixed(4) + ', ' + lng.toFixed(4) + ')';
    var coordsEl = document.getElementById('coords-display');
    if (coordsEl) {
        coordsEl.textContent = affichage;
    }

    // Synchronisation automatique dans les champs du formulaire de livraison
    var inpRepere = document.getElementById('adresse_repere');
    var inpQuartierSaisi = document.getElementById('quartier_saisi');

    if (inpRepere && (!inpRepere.value || source === 'GPS' || source === 'Recherche' || source === 'Carte' || source === 'Repère')) {
        inpRepere.value = lieu.name;
    }
    if (inpQuartierSaisi && (!inpQuartierSaisi.value || source === 'GPS' || source === 'Recherche' || source === 'Carte')) {
        inpQuartierSaisi.value = lieu.name;
    }

    var searchInput = document.getElementById('map-search-input');
    if (searchInput && (source === 'GPS' || source === 'Carte' || source === 'Repère')) {
        searchInput.value = lieu.name;
    }
}

function activerTabPosition(tab) {
    var tPos = document.getElementById('tab-ma-position');
    var tMap = document.getElementById('tab-sur-carte');
    var tRel = document.getElementById('tab-point-relais');

    if (tPos) tPos.classList.toggle('active', tab === 'ma-position');
    if (tMap) tMap.classList.toggle('active', tab === 'sur-carte');
    if (tRel) tRel.classList.toggle('active', tab === 'point-relais');

    if (tab === 'ma-position') {
        geolocaliserNavigateur();
    } else if (tab === 'point-relais') {
        choisirPointRelaisPreset();
    } else {
        var coordsEl = document.getElementById('coords-display');
        if (coordsEl) coordsEl.textContent = 'Touchez ou déplacez le repère bleu sur la carte.';
    }
}

function geolocaliserNavigateur() {
    var coordsEl = document.getElementById('coords-display');
    if (coordsEl) coordsEl.textContent = '📍 Détection GPS en cours...';

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                placerRepereSurCoords(lat, lng, 'Ma position GPS', 'GPS');
                var inpRepere = document.getElementById('adresse_repere');
                if (inpRepere) inpRepere.value = 'Position GPS (' + lat.toFixed(4) + ', ' + lng.toFixed(4) + ')';
                if (coordsEl) coordsEl.innerHTML = '<span style="color:#059669;font-weight:800;">✓ Position GPS détectée</span>';
            },
            function(err) {
                // Fallback doux sans alert bloquant : centre sur le quartier actif
                fallbackLocalisationSecteur();
            },
            { enableHighAccuracy: true, timeout: 5000, maximumAge: 60000 }
        );
    } else {
        fallbackLocalisationSecteur();
    }
}

function fallbackLocalisationSecteur() {
    var select = document.getElementById('quartier_id');
    var opt = select ? select.options[select.selectedIndex] : null;
    var optText = opt ? opt.text.toLowerCase() : '';

    var targetLieu = GABON_LANDMARKS[0];
    for (var i = 0; i < GABON_LANDMARKS.length; i++) {
        if (optText.includes(GABON_LANDMARKS[i].name.toLowerCase())) {
            targetLieu = GABON_LANDMARKS[i];
            break;
        }
    }
    placerRepereSurCoords(targetLieu.lat, targetLieu.lng, targetLieu.name, 'Secteur');
    var coordsEl = document.getElementById('coords-display');
    if (coordsEl) {
        coordsEl.innerHTML = '<span style="color:#044e3b;font-weight:700;">📍 Position centrée sur ' + targetLieu.name + '</span> (affinez sur la carte)';
    }
}

function chercherSurCarte(isExplicit) {
    var query = (document.getElementById('map-search-input').value || '').trim();
    if (!query) return;

    var qNorm = query.toLowerCase();

    // 1. Recherche instantanée dans la base locale de repères gabonais
    var found = null;
    for (var i = 0; i < GABON_LANDMARKS.length; i++) {
        var lm = GABON_LANDMARKS[i];
        if (lm.name.toLowerCase().includes(qNorm) || qNorm.includes(lm.name.toLowerCase())) {
            found = lm; break;
        }
        for (var j = 0; j < lm.aliases.length; j++) {
            if (qNorm.includes(lm.aliases[j]) || lm.aliases[j].includes(qNorm)) {
                found = lm; break;
            }
        }
        if (found) break;
    }

    if (found) {
        placerRepereSurCoords(found.lat, found.lng, found.name, 'Recherche');
        var inpRepere = document.getElementById('adresse_repere');
        if (inpRepere) inpRepere.value = query;
        associerZoneDropdown(found.zone, found.name);
        return;
    }

    // 2. Si le repère est libre (ex: "Face à la pharmacie de garde", "Maison aux barrières bleues")
    var inpRepere = document.getElementById('adresse_repere');
    if (inpRepere) {
        inpRepere.value = query;
    }

    var coordsEl = document.getElementById('coords-display');
    if (coordsEl) {
        coordsEl.innerHTML = '<span style="color:#009e60;font-weight:700;">✓ Point de repère : ' + query + '</span>';
    }

    // Recherche nominatim en arrière-plan sans bloquer en cas d'échec
    if (isExplicit) {
        fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(query + ' Libreville Gabon'))
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data && data.length > 0) {
                    var lat = parseFloat(data[0].lat);
                    var lon = parseFloat(data[0].lon);
                    placerRepereSurCoords(lat, lon, query, 'Recherche');
                }
            }).catch(function() {});
    }
}

function syncRepereInputToMap(val) {
    var searchInput = document.getElementById('map-search-input');
    if (searchInput) searchInput.value = val;
    chercherSurCarte(false);
}

function insererRepere(texte) {
    var inp = document.getElementById('adresse_repere');
    if (!inp) return;

    var cur = (inp.value || '').trim();
    if (cur && !cur.includes(texte)) {
        inp.value = cur + ', ' + texte;
    } else {
        inp.value = texte;
    }

    var searchInput = document.getElementById('map-search-input');
    if (searchInput) searchInput.value = inp.value;

    chercherSurCarte(false);
}

function syncQuartierDropdownToMap() {
    var select = document.getElementById('quartier_id');
    var opt = select ? select.options[select.selectedIndex] : null;
    var optText = opt ? opt.text.toLowerCase() : '';

    for (var i = 0; i < GABON_LANDMARKS.length; i++) {
        var lm = GABON_LANDMARKS[i];
        if (optText.includes(lm.name.toLowerCase()) || (lm.zone && optText.includes(lm.zone))) {
            placerRepereSurCoords(lm.lat, lm.lng, lm.name, 'Quartier');
            break;
        }
    }
    majCalculLivraison();
}

function choisirPointRelaisPreset() {
    selectReceptionMode('relais');
    if (map && marker) {
        map.setView([0.3850, 9.4580], 15);
        marker.setLatLng([0.3850, 9.4580]);
        var coordsEl = document.getElementById('coords-display');
        if (coordsEl) coordsEl.textContent = 'Point Relais Partenaire Akébé Ville';
        var inpRepere = document.getElementById('adresse_repere');
        if (inpRepere) inpRepere.value = 'Point Relais Akébé Ville (Carrefour)';
        var inpQuartier = document.getElementById('quartier_saisi');
        if (inpQuartier) inpQuartier.value = 'Point Relais Akébé';
    }
}

function selectReceptionMode(mode) {
    currentMode = mode;

    document.getElementById('row-mode-livraison').classList.toggle('selected', mode === 'livraison');
    document.getElementById('row-mode-relais').classList.toggle('selected', mode === 'relais');
    document.getElementById('row-mode-retrait').classList.toggle('selected', mode === 'retrait');

    var radioLiv = document.getElementById('radio-mode-livraison');
    var radioRet = document.getElementById('radio-mode-retrait');

    if (mode === 'retrait') {
        radioRet.checked = true;
        document.getElementById('section-carte-gps').style.display = 'none';
        document.getElementById('section-adresse-details').style.display = 'none';
    } else {
        radioLiv.checked = true;
        document.getElementById('section-carte-gps').style.display = 'block';
        document.getElementById('section-adresse-details').style.display = 'block';
    }

    majCalculLivraison();
}

function selectOperator(op) {
    document.getElementById('card-op-airtel').classList.toggle('selected', op === 'Airtel Money');
    document.getElementById('card-op-moov').classList.toggle('selected', op === 'Moov Money');
    document.getElementById('op-airtel').checked = (op === 'Airtel Money');
    document.getElementById('op-moov').checked = (op === 'Moov Money');
}

function majCalculLivraison() {
    var subtotalEl = document.getElementById('val-sous-total');
    if (!subtotalEl) return;

    var subtotal = parseInt(subtotalEl.dataset.subtotal || '0', 10);
    var frais = 0;

    if (currentMode === 'livraison') {
        var select = document.getElementById('quartier_id');
        var opt = select ? select.options[select.selectedIndex] : null;
        frais = parseInt(opt ? (opt.dataset.frais || '0') : '0', 10);
        document.getElementById('badge-prix-livraison').textContent = frais > 0 ? (frais.toLocaleString('fr-FR') + ' F') : 'Selon quartier';
    } else if (currentMode === 'relais') {
        frais = 500;
        document.getElementById('badge-prix-livraison').textContent = '500 F';
    } else {
        frais = 0;
    }

    var total = subtotal + frais;

    document.getElementById('val-frais-livraison').textContent = frais.toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('val-total-final').textContent = total.toLocaleString('fr-FR') + ' FCFA';
    document.getElementById('sticky-total-val').textContent = total.toLocaleString('fr-FR') + ' FCFA';
}
</script>
@endsection
