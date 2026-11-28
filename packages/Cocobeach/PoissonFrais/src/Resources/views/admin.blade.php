@extends('cocobeach::layout')

@section('content')
@php
    $enAttentePaiement = $commandes->filter(fn ($c) => $c->paiement && $c->paiement->statut === 'en attente')->count();
    $arrivagesActifs = $arrivages->whereIn('statut', ['disponible', 'annoncé']);
    $nbQuartiersTournee = $tournee->count();
    $activeTab = request('tab', ($enAttentePaiement > 0 ? 'commandes' : 'commandes'));
@endphp

<style>
    /* =========================================================
       ESPACE GÉRANCE & ADMINISTRATION COCOBEACH (DESIGN SAAS PRO)
       ========================================================= */
    :root {
        --text-main:    #0f172a;
        --text-sub:     #475569;
        --text-muted:   #64748b;
        --green-dark:   #047857; /* Vert émeraude franc (non foncé) */
        --green-mid:    #059669; /* Vert émeraude lumineux */
        --green-light:  #ecfdf5;
        --green-border: #a7f3d0;
        --gold-dark:    #b45309;
        --gold-light:   #fef3c7;
        --red-dark:     #dc2626;
        --red-light:    #fef2f2;
        --border-main:  #cbd5e1;
        --border-sub:   #e2e8f0;
    }

    body {
        background-color: #f8fafc !important;
        color: var(--text-main) !important;
        margin: 0 !important;
        padding: 0 !important;
        font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
    }

    /* ---- BANNIÈRE DIRECTION DÉBARCADÈRE ---- */
    .admin-banner-card {
        background: linear-gradient(135deg, #065f46 0%, #044e3b 60%, #023628 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 1.5rem 1.75rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 4px 16px rgba(6, 95, 70, 0.15);
    }
    .admin-banner-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .admin-banner-title {
        font-size: 1.5rem;
        font-weight: 400;
        margin: 0;
        letter-spacing: -0.02em;
    }
    .admin-banner-sub {
        font-size: 0.85rem;
        color: #a7f3d0;
        margin-top: 0.25rem;
    }

    /* ---- 4 KPI DU HAUT (Compact & Sans icônes) ---- */
    .kpi-row-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }
    @media (max-width: 1200px) {
        .kpi-row-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 680px) {
        .kpi-row-grid { grid-template-columns: 1fr; }
    }
    .kpi-stat-card {
        background: #ffffff;
        border: 1px solid var(--border-sub);
        border-radius: 12px;
        padding: 0.85rem 1.15rem;
        box-shadow: 0 1px 3px rgba(15,23,42,0.02);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .kpi-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(15,23,42,0.05);
        border-color: #cbd5e1;
    }
    .kpi-stat-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .kpi-stat-val {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.02em;
        line-height: 1.15;
        margin: 0.2rem 0 0.25rem 0;
    }
    .kpi-stat-sub {
        font-size: 0.75rem;
        color: var(--text-sub);
    }

    /* ---- DASHBOARD SIDEBAR STRUCTURE (MENU LATÉRAL BLEU MARINE & FIN SANS GRAS) ---- */
    .dashboard-app-wrapper {
        display: flex;
        min-height: 100vh;
        width: 100%;
        background-color: #f8fafc;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
    }

    /* 1. SIDEBAR LATÉRALE VERT NON FONCÉ (ÉMERAUDE FRAIS & LUMINEUX) */
    .dashboard-sidebar-fixed {
        width: 250px;
        min-width: 250px;
        background: linear-gradient(180deg, #059669 0%, #047857 100%) !important; /* Vert émeraude non foncé */
        border-right: 1px solid rgba(255, 255, 255, 0.15);
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        z-index: 1000;
        overflow-y: auto;
        overflow-x: hidden;
        color: #f0fdf4;
        scrollbar-width: thin;
        scrollbar-color: rgba(255,255,255,0.2) transparent;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
    }
    .dashboard-sidebar-fixed::-webkit-scrollbar {
        width: 4px;
    }
    .dashboard-sidebar-fixed::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.2);
        border-radius: 4px;
    }

    /* 2. ESPACE DE TRAVAIL PRINCIPAL DU DASHBOARD */
    .dashboard-workspace-main {
        margin-left: 250px;
        width: calc(100% - 250px);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background-color: #f8fafc;
    }

    /* Grands titres en gras */
    .dashboard-workspace-main h1,
    .dashboard-workspace-main h2,
    .dashboard-workspace-main h3,
    .dashboard-workspace-main h4,
    .especes-catalog-title,
    .dashboard-sidebar-fixed .sidebar-brand-title,
    #workspace-top-title {
        font-weight: 800 !important;
        letter-spacing: -0.02em;
    }

    /* Messages flash : décalés à droite de la sidebar fixe pour ne plus être coupés */
    .alert-ok, .alert-err {
        margin: 1rem 1.75rem 0 calc(250px + 1.75rem) !important;
        max-width: none !important;
        line-height: 1.5;
        word-break: break-word;
    }
    @media (max-width: 992px) {
        .alert-ok, .alert-err { margin: 0.75rem !important; }
    }

    /* TOP BARRE DU WORKSPACE (BLANC PUR & AÉRÉ) */
    .workspace-top-bar {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        padding: 1.15rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        position: sticky;
        top: 0;
        z-index: 50;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        color: #0f172a !important;
    }

    /* CONTENU INTÉRIEUR DU WORKSPACE */
    .workspace-inner-content {
        padding: 1.35rem 1.75rem 3rem 1.75rem;
        flex: 1;
    }

    @media (max-width: 992px) {
        .dashboard-app-wrapper {
            flex-direction: column !important;
        }
        .dashboard-sidebar-fixed {
            position: relative !important;
            width: 100% !important;
            min-width: 100% !important;
            height: auto !important;
            border-right: none !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
            padding-bottom: 0.5rem;
        }
        .dashboard-sidebar-fixed nav {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)) !important;
            gap: 0.35rem !important;
        }
        .admin-vertical-item {
            font-size: 0.75rem !important;
            padding: 0.45rem 0.65rem !important;
            border-radius: 6px !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 0.2rem !important;
        }
        .admin-nav-badge {
            font-size: 0.65rem !important;
            padding: 0.1rem 0.4rem !important;
        }
        .dashboard-workspace-main {
            margin-left: 0 !important;
            width: 100% !important;
        }
        .workspace-inner-content {
            padding: 0.75rem 0.5rem 2.5rem 0.5rem !important;
        }
        .workspace-top-bar {
            padding: 0.75rem 1rem !important;
        }
        #workspace-top-title {
            font-size: 1.15rem !important;
        }
        .kpi-row-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 0.5rem !important;
        }
        .kpi-stat-card {
            padding: 0.6rem 0.75rem !important;
        }
        .kpi-stat-label {
            font-size: 0.65rem !important;
        }
        .kpi-stat-val {
            font-size: 1.15rem !important;
            margin: 0.1rem 0 !important;
        }
        .kpi-stat-sub {
            font-size: 0.68rem !important;
        }
        .admin-table th, .admin-table td,
        .species-table th, .species-table td {
            padding: 0.5rem 0.65rem !important;
            font-size: 0.76rem !important;
        }
        .order-card-box {
            padding: 0.85rem !important;
        }
    }

    /* ÉLÉMENTS DE NAVIGATION DU MENU LATÉRAL (VERT NON FONCÉ) */
    .admin-vertical-item {
        background: transparent;
        border: none;
        border-radius: 8px;
        padding: 0.65rem 0.85rem;
        font-size: 0.84rem;
        font-weight: 500;
        color: #ecfdf5;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        width: 100%;
        text-align: left;
        font-family: inherit;
    }
    .admin-vertical-item:hover {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
    }
    .admin-vertical-item.active {
        background: #ffffff !important; /* Blanc pur moderne */
        color: #047857 !important; /* Vert émeraude */
        font-weight: 600 !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
    }
    .admin-vertical-item.active .admin-nav-badge {
        background: #ecfdf5 !important;
        color: #047857 !important;
        border: 1px solid #a7f3d0;
    }
    .admin-nav-badge {
        font-size: 0.7rem;
        font-weight: 500 !important;
        padding: 0.12rem 0.5rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }
    .badge-urgent {
        background: #ef4444 !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }

    /* ---- BARRE DE RECHERCHE ET FILTRES DES COMMANDES ---- */
    .orders-toolbar-box {
        background: #ffffff;
        border: 1px solid var(--border-sub);
        border-radius: 12px;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(15,23,42,0.02);
    }
    .orders-search-input-group {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        margin-bottom: 0.65rem;
    }
    .orders-search-input {
        width: 100%;
        height: 36px;
        padding: 0 0.85rem;
        border-radius: 8px;
        border: 1px solid var(--border-main);
        background: #f8fafc;
        font-size: 0.84rem;
        font-weight: 400;
        color: var(--text-main);
        box-sizing: border-box;
    }
    .orders-search-input:focus {
        outline: none;
        background: #ffffff;
        border-color: var(--green-mid);
    }
    .orders-filter-chips {
        display: flex;
        gap: 0.35rem;
        flex-wrap: wrap;
        align-items: center;
    }
    .filter-chip-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 400;
        text-decoration: none;
        border: 1px solid var(--border-sub);
        background: #ffffff;
        color: var(--text-sub);
        transition: all 0.15s ease;
    }
    .filter-chip-btn:hover {
        background: #f1f5f9;
        color: var(--green-dark);
    }
    .filter-chip-btn.active {
        background: var(--green-mid);
        color: #ffffff;
        border-color: var(--green-mid);
    }
    .filter-chip-badge {
        font-size: 0.7rem;
        font-weight: 400;
        padding: 0.08rem 0.4rem;
        border-radius: 999px;
        background: #f1f5f9;
        color: #475569;
    }
    .filter-chip-btn.active .filter-chip-badge {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }

    /* CARTES DES COMMANDES (FORMAT COMPACT & SANS ICÔNES) */
    .order-market-card {
        background: #ffffff;
        border: 1px solid var(--border-sub);
        border-radius: 12px;
        padding: 0.85rem 1.15rem;
        margin-bottom: 0.85rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
    }
    .order-market-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding-bottom: 0.5rem;
        margin-bottom: 0.65rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .order-col-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.7rem 0.85rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .order-col-title {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--green-dark);
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 0.4rem;
    }
    .btn-wa-direct {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #25D366;
        color: #ffffff;
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 400;
        text-decoration: none;
        margin-bottom: 0.4rem;
        height: 28px;
        box-sizing: border-box;
    }

    /* ---- 5 ONGLETS DE GÉRANCE (COMPATIBILITÉ) ---- */
    .admin-nav-tabs {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
        background: #ffffff;
        padding: 0.45rem;
        border-radius: 14px;
        border: 1.5px solid var(--border-main);
        box-shadow: 0 1px 4px rgba(15,23,42,0.04);
    }
    .admin-nav-tab {
        background: transparent;
        border: 1.5px solid transparent;
        border-radius: 10px;
        padding: 0.7rem 1.15rem;
        font-size: 0.86rem;
        font-weight: 400;
        color: var(--text-sub);
        cursor: pointer;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex: 1 1 auto;
        justify-content: center;
    }
    .admin-nav-tab:hover {
        background: #f8fafc;
        color: var(--green-dark);
    }
    .admin-nav-tab.active {
        background: var(--green-dark);
        color: #ffffff;
        border-color: var(--green-dark);
        box-shadow: 0 2px 8px rgba(6, 95, 70, 0.25);
    }
    .admin-nav-badge {
        font-size: 0.72rem;
        font-weight: 400;
        padding: 0.15rem 0.5rem;
        border-radius: 999px;
        background: #e2e8f0;
        color: var(--text-main);
    }
    .admin-nav-tab.active .admin-nav-badge {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }
    .badge-urgent {
        background: var(--red-dark) !important;
        color: #ffffff !important;
        animation: pulseUrgent 1.8s infinite;
    }
    @keyframes pulseUrgent {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.08); }
    }

    /* Panes */
    .main-admin-pane { display: none; }
    .main-admin-pane.active { display: block; }

    /* Boutons */
    .btn-act {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.5rem 0.95rem;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-act-green { background: var(--green-mid); color: #ffffff; }
    .btn-act-green:hover { background: var(--green-dark); }
    .btn-act-dark { background: var(--green-dark); color: #ffffff; }
    .btn-act-dark:hover { background: #023628; }
    .btn-act-outline { background: #ffffff; border: 1.5px solid var(--border-main); color: var(--text-main); }
    .btn-act-outline:hover { border-color: var(--green-dark); color: var(--green-dark); }
    .btn-act-red { background: var(--red-light); border: 1px solid #fecaca; color: var(--red-dark); }
    .btn-act-red:hover { background: var(--red-dark); color: #ffffff; }

    /* Tables */
    .admin-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: #ffffff;
        border: 1.5px solid var(--border-main);
        border-radius: 12px;
        overflow: hidden;
    }
    .admin-table th {
        background: #f8fafc;
        padding: 0.75rem 1rem;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-sub);
        text-align: left;
        border-bottom: 1.5px solid var(--border-main);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .admin-table td {
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
        border-bottom: 1px solid var(--border-sub);
        color: var(--text-main);
    }
    .admin-table tr:last-child td { border-bottom: none; }

    /* ---- CATALOGUE DES ESPÈCES & TARIFS HAUT DE GAMME ---- */
    .especes-catalog-header {
        background: #ffffff;
        border: 1.5px solid var(--border-main);
        border-radius: 18px;
        padding: 1.5rem 1.75rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .especes-catalog-title {
        font-size: 1.35rem;
        font-weight: 400;
        color: var(--text-main);
        margin: 0 0 0.35rem 0;
        letter-spacing: -0.01em;
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }
    .especes-catalog-sub {
        font-size: 0.85rem;
        color: var(--text-sub);
    }

    /* Boîte de catégorie */
    .cat-species-section {
        background: #ffffff;
        border: 1.5px solid var(--border-main);
        border-radius: 18px;
        padding: 1.5rem;
        margin-bottom: 1.75rem;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
    }
    .cat-species-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 0.85rem;
        margin-bottom: 1.25rem;
        border-bottom: 1.5px solid #f1f5f9;
    }
    .cat-species-title-group {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .cat-species-badge {
        font-size: 0.72rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    /* ---- TABLEAU MODERNE DE GESTION DU CATALOGUE DES ESPÈCES ---- */
    .species-table-wrapper {
        background: #ffffff;
        border: 1.5px solid var(--border-main);
        border-radius: 14px;
        overflow-x: auto;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .species-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .species-table th {
        background: #f8fafc;
        color: var(--text-sub);
        font-size: 0.76rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.85rem 1.15rem;
        border-bottom: 1.5px solid var(--border-main);
        white-space: nowrap;
    }
    .species-table td {
        padding: 0.85rem 1.15rem;
        border-bottom: 1px solid var(--border-sub);
        color: var(--text-main);
        vertical-align: middle;
        font-size: 0.88rem;
    }
    .species-table tr:last-child td {
        border-bottom: none;
    }
    .species-table tr:hover {
        background: #fcfdfd;
    }
    .species-cell-name {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }
    .species-thumb-img {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        object-fit: cover;
        border: 1.5px solid #cbd5e1;
        background: #f1f5f9;
        flex-shrink: 0;
    }
    .species-unit-badge {
        display: inline-block;
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
        font-size: 0.78rem;
        font-weight: 500;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
    }
    .species-price-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 600;
        background: #ecfdf5;
        color: #065f46;
        border: 1.5px solid #a7f3d0;
        white-space: nowrap;
    }
    .species-edit-form {
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        border: 1.5px solid var(--border-main);
        border-radius: 8px;
        overflow: hidden;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .species-edit-form:focus-within {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
    }
    .species-edit-input {
        width: 100px;
        height: 36px;
        border: none;
        background: transparent;
        padding: 0 0.5rem;
        font-size: 0.9rem;
        font-weight: 400;
        color: var(--text-main);
        text-align: right;
        outline: none;
    }
    .species-edit-unit {
        font-size: 0.75rem;
        font-weight: 400;
        color: var(--text-sub);
        padding: 0 0.4rem;
        background: transparent;
    }
    .species-edit-btn {
        height: 36px;
        padding: 0 0.85rem;
        background: #065f46;
        color: #ffffff;
        border: none;
        font-size: 0.78rem;
        font-weight: 400;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .species-edit-btn:hover {
        background: #044e3b;
    }
    .btn-trash-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1.5px solid #fecaca;
        background: #ffffff;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-trash-action:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
</style>

<div class="dashboard-app-wrapper">

    {{-- 1. SIDEBAR LATÉRALE DASHBOARD (VERT ÉMERAUDE NON FONCÉ) --}}
    <aside class="dashboard-sidebar-fixed">
        <div>
            {{-- Logo & Identité Direction --}}
            <div style="padding:1.25rem 1.15rem;border-bottom:1px solid rgba(255,255,255,0.15);display:flex;align-items:center;gap:0.75rem;">
                <div style="width:34px;height:34px;background:#ffffff;color:#047857;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:0.85rem;font-weight:800;">
                    PC
                </div>
                <div>
                    <div class="sidebar-brand-title" style="font-size:0.95rem;font-weight:800;color:#ffffff;letter-spacing:0.02em;line-height:1.2;">
                        Poisson Cocobeach
                    </div>
                    <div style="font-size:0.68rem;font-weight:700;color:#d1fae5;letter-spacing:0.05em;text-transform:uppercase;margin-top:0.15rem;">
                        Direction &amp; Gérance
                    </div>
                </div>
            </div>

            {{-- Navigation Modules Gérance (Vert non foncé) --}}
            <div style="padding:1rem 0.75rem;">
                <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#d1fae5;padding:0 0.5rem 0.65rem 0.5rem;display:flex;justify-content:space-between;align-items:center;">
                    <span>Navigation Gérance</span>
                    <span style="background:rgba(255,255,255,0.25);color:#ffffff;font-size:0.65rem;padding:0.1rem 0.45rem;border-radius:999px;font-weight:700;">5 modules</span>
                </div>

                <nav style="display:flex;flex-direction:column;gap:0.35rem;">
                    <button type="button" id="tab-btn-commandes" class="admin-vertical-item {{ $activeTab === 'commandes' ? 'active' : '' }}" onclick="openNavTab('pane-commandes', this)">
                        <span>Traçabilité Commandes</span>
                        @if($enAttentePaiement > 0)
                            <span class="admin-nav-badge badge-urgent">{{ $enAttentePaiement }} à vérifier</span>
                        @else
                            <span class="admin-nav-badge">{{ $commandes->count() }}</span>
                        @endif
                    </button>

                    <button type="button" id="tab-btn-ventes" class="admin-vertical-item {{ $activeTab === 'ventes' ? 'active' : '' }}" onclick="openNavTab('pane-ventes', this)">
                        <span>Ventes Journalières</span>
                        <span class="admin-nav-badge">{{ number_format($ventesJourTotal, 0, ',', ' ') }} FCFA</span>
                    </button>

                    <button type="button" id="tab-btn-stocks" class="admin-vertical-item {{ $activeTab === 'stocks' ? 'active' : '' }}" onclick="openNavTab('pane-stocks', this)">
                        <span>Stocks &amp; Provisions</span>
                        <span class="admin-nav-badge">{{ $statsProvisions['especes_en_stock'] }} en stock</span>
                    </button>

                    <button type="button" id="tab-btn-tournees" class="admin-vertical-item {{ $activeTab === 'tournees' ? 'active' : '' }}" onclick="openNavTab('pane-tournees', this)">
                        <span>Tournées Livraison</span>
                        <span class="admin-nav-badge">{{ $nbQuartiersTournee }} quartiers</span>
                    </button>

                    <button type="button" id="tab-btn-especes" class="admin-vertical-item {{ $activeTab === 'especes' ? 'active' : '' }}" onclick="openNavTab('pane-especes', this)">
                        <span>Espèces &amp; Tarifs</span>
                        <span class="admin-nav-badge">{{ $categories->count() }} cat.</span>
                    </button>
                </nav>
            </div>
        </div>

        {{-- Bas de la Sidebar (Session & Déconnexion) --}}
        <div style="padding:1rem 0.85rem;border-top:1px solid rgba(255,255,255,0.15);background:rgba(0,0,0,0.08);">
            <a href="{{ route('cocobeach.deconnexion') }}" class="btn-act" style="width:100%;font-size:0.8rem;font-weight:500;padding:0.55rem 0.65rem;justify-content:center;background:rgba(239,68,68,0.22);color:#ffffff;border:1px solid rgba(239,68,68,0.35);border-radius:8px;">
                Déconnexion
            </a>
        </div>
    </aside>

    {{-- 2. ESPACE DE TRAVAIL PRINCIPAL DU DASHBOARD (WORKSPACE DROIT) --}}
    <main class="dashboard-workspace-main">
        {{-- Top Bar du Workspace (Élégant, Lumineux & Aéré) --}}
        <div class="workspace-top-bar">
            <div>
                <div style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#059669;margin-bottom:0.2rem;">
                    Direction &middot; Débarcadère de Cocobeach
                </div>
                <h1 style="margin:0;font-size:1.4rem;font-weight:800;color:#0f172a;letter-spacing:-0.02em;" id="workspace-top-title">
                    @if($activeTab === 'ventes')
                        Rapport Journalier des Ventes
                    @elseif($activeTab === 'stocks')
                        Gestion des Stocks &amp; Provisions
                    @elseif($activeTab === 'tournees')
                        Organisation des Tournées de Livraison
                    @elseif($activeTab === 'especes')
                        Catalogue Officiel des Espèces &amp; Tarifs
                    @else
                        Gestion &amp; Traçabilité des Commandes
                    @endif
                </h1>
            </div>
        </div>

        {{-- Contenu intérieur (Panes par module) --}}
        <div class="workspace-inner-content">

    {{-- ========================================================
         ONGLET 1 : TRAÇABILITÉ DES COMMANDES (ACCUEIL GÉRANCE)
         ======================================================== --}}
    <div class="main-admin-pane {{ $activeTab === 'commandes' ? 'active' : '' }}" id="pane-commandes">

        {{-- 4 KPI PRINCIPAUX DU JOUR (SPÉCIFIQUES À L'ACCUEIL COMMANDES) --}}
        <div class="kpi-row-grid">
            {{-- KPI 1 : Ventes du Jour --}}
            <div class="kpi-stat-card">
                <div class="kpi-stat-label">Ventes du Jour</div>
                <div class="kpi-stat-val" style="color:#059669;">{{ number_format($ventesJourTotal, 0, ',', ' ') }} FCFA</div>
                <div class="kpi-stat-sub">{{ number_format($ventesJourEncaissees, 0, ',', ' ') }} FCFA vérifiés</div>
            </div>

            {{-- KPI 2 : Commandes Reçues --}}
            <div class="kpi-stat-card">
                <div class="kpi-stat-label">Commandes Reçues</div>
                <div class="kpi-stat-val">{{ $commandes->count() }}</div>
                <div class="kpi-stat-sub">
                    @if($enAttentePaiement > 0)
                        <strong style="color:#b45309;font-weight: 500;">{{ $enAttentePaiement }} à vérifier</strong>
                    @else
                        <span style="color:#059669;font-weight: 400;">Tout est à jour</span>
                    @endif
                </div>
            </div>

            {{-- KPI 3 : Stocks Sous Glace --}}
            <div class="kpi-stat-card">
                <div class="kpi-stat-label">Stocks Sous Glace</div>
                <div class="kpi-stat-val">{{ $statsProvisions['especes_en_stock'] }} espèces</div>
                <div class="kpi-stat-sub">{{ $statsProvisions['total_kg_stock'] }} kg au port</div>
            </div>

            {{-- KPI 4 : Tournées Actives --}}
            <div class="kpi-stat-card">
                <div class="kpi-stat-label">Tournées Actives</div>
                <div class="kpi-stat-val">{{ $nbQuartiersTournee }} secteurs</div>
                <div class="kpi-stat-sub">Grand Libreville &amp; banlieues</div>
            </div>
        </div>

        {{-- Toolbar Filtre & Recherche rapide unifiée --}}
        <div class="orders-toolbar-box">
            <form method="GET" action="{{ route('cocobeach.admin.index') }}" style="margin:0;">
                <input type="hidden" name="tab" value="commandes">

                {{-- Barre de recherche pleine largeur moderne --}}
                <div class="orders-search-input-group">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par N° de commande, nom du client ou téléphone..." class="orders-search-input">
                    <button type="submit" class="btn-act btn-act-green" style="height:40px;padding:0 1.25rem;border-radius:8px;font-size:0.84rem;flex-shrink:0;">
                        Rechercher
                    </button>
                </div>

                {{-- Sélecteurs d'état sous forme de pilules compactes --}}
                <div class="orders-filter-chips">
                    <a href="{{ route('cocobeach.admin.index', ['tab' => 'commandes']) }}"
                       class="filter-chip-btn {{ !request('statut') ? 'active' : '' }}">
                        <span>Toutes</span>
                        <span class="filter-chip-badge">{{ $commandes->count() }}</span>
                    </a>
                    <a href="{{ route('cocobeach.admin.index', ['tab' => 'commandes', 'statut' => 'commande reçue']) }}"
                       class="filter-chip-btn {{ request('statut') === 'commande reçue' ? 'active' : '' }}">
                        <span>Reçues</span>
                        <span class="filter-chip-badge">{{ $commandes->where('statut', 'commande reçue')->count() }}</span>
                    </a>
                    <a href="{{ route('cocobeach.admin.index', ['tab' => 'commandes', 'statut' => 'confirmée']) }}"
                       class="filter-chip-btn {{ request('statut') === 'confirmée' ? 'active' : '' }}">
                        <span>Confirmées</span>
                        <span class="filter-chip-badge">{{ $commandes->where('statut', 'confirmée')->count() }}</span>
                    </a>
                    <a href="{{ route('cocobeach.admin.index', ['tab' => 'commandes', 'statut' => 'en préparation']) }}"
                       class="filter-chip-btn {{ request('statut') === 'en préparation' ? 'active' : '' }}">
                        <span>Sous glace</span>
                        <span class="filter-chip-badge">{{ $commandes->where('statut', 'en préparation')->count() }}</span>
                    </a>
                    <a href="{{ route('cocobeach.admin.index', ['tab' => 'commandes', 'statut' => 'en cours de livraison']) }}"
                       class="filter-chip-btn {{ request('statut') === 'en cours de livraison' ? 'active' : '' }}">
                        <span>En livraison</span>
                        <span class="filter-chip-badge">{{ $commandes->where('statut', 'en cours de livraison')->count() }}</span>
                    </a>
                    <a href="{{ route('cocobeach.admin.index', ['tab' => 'commandes', 'statut' => 'livrée']) }}"
                       class="filter-chip-btn {{ request('statut') === 'livrée' ? 'active' : '' }}">
                        <span>Livrées</span>
                        <span class="filter-chip-badge">{{ $commandes->where('statut', 'livrée')->count() }}</span>
                    </a>
                </div>
            </form>
        </div>

        {{-- LISTE DES COMMANDES : FORMAT COMPACT & SANS AUCUNE ICÔNE --}}
        @forelse($commandes as $c)
            @php
                $telBrut = $c->customer?->phone ?? ($c->paiement?->numero ?? '');
                $telClean = preg_replace('/\D/', '', $telBrut);
                $telWa = str_starts_with($telClean, '241') ? $telClean : ('241' . ltrim($telClean, '0'));
                $nomClient = $c->customer ? ($c->customer->first_name . ' ' . $c->customer->last_name) : 'Client';
                $msgWa = "Bonjour {$c->customer?->first_name}, concernant votre commande Cocobeach n°{$c->id} de " . number_format($c->total, 0, ',', ' ') . " FCFA : ";
            @endphp
            <div class="order-market-card">
                
                {{-- En-tête de la commande compact sans icônes --}}
                <div class="order-market-header">
                    <div style="display:flex;align-items:center;gap:0.6rem;flex-wrap:wrap;">
                        <span style="background:var(--gold-light);color:var(--gold-dark);border:1px solid #d97706;font-size:0.78rem;font-weight: 700;padding:0.18rem 0.55rem;border-radius:6px;">
                            Commande #{{ $c->id }}
                        </span>
                        <span style="font-size:0.75rem;color:var(--text-sub);">
                            Passée le {{ $c->created_at?->format('d/m/Y à H:i') }}
                        </span>
                    </div>

                    <div style="display:flex;align-items:center;gap:0.4rem;flex-wrap:wrap;">
                        {{-- Statut Paiement --}}
                        @if($c->paiement?->statut === 'vérifié')
                            <span style="background:var(--green-light);color:var(--green-mid);border:1px solid var(--green-border);font-size:0.72rem;font-weight: 500;padding:0.18rem 0.55rem;border-radius:999px;">
                                Paiement validé
                            </span>
                        @else
                            <span style="background:var(--red-light);color:var(--red-dark);border:1px solid #fecaca;font-size:0.72rem;font-weight: 500;padding:0.18rem 0.55rem;border-radius:999px;">
                                Paiement à vérifier
                            </span>
                        @endif

                        {{-- Statut Commande --}}
                        <span style="background:#eff6ff;color:#0255a3;border:1px solid #bfdbfe;font-size:0.72rem;font-weight: 500;padding:0.18rem 0.55rem;border-radius:999px;">
                            {{ ucfirst($c->statut) }}
                        </span>
                    </div>
                </div>

                {{-- CONFIGURATION EN 3 COLONNES COMPACTE --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:0.75rem;align-items:stretch;">
                    
                    {{-- COLONNE 1 : CLIENT & LIVRAISON --}}
                    <div class="order-col-box">
                        <div>
                            <div class="order-col-title">
                                CLIENT &amp; LIVRAISON
                            </div>
                            <div style="font-size:0.95rem;font-weight: 700;color:var(--text-main);margin-bottom:0.15rem;">
                                {{ $nomClient }}
                            </div>
                            <div style="font-size:0.78rem;color:var(--text-sub);margin-bottom:0.2rem;">
                                Tél : {{ $telBrut ?: 'Sans téléphone' }}
                            </div>
                        </div>
                        <div style="border-top:1px dashed #cbd5e1;padding-top:0.45rem;margin-top:0.45rem;font-size:0.78rem;">
                            <div style="color:var(--text-main);font-weight: 500;">
                                <span style="color:var(--text-muted);font-weight: 500;">Quartier :</span> {{ $c->livraison ? ($c->livraison->quartier_saisi ?? $c->livraison->quartier?->nom) : 'Retrait direct au port' }}
                            </div>
                            <div style="color:var(--text-sub);font-size:0.74rem;margin-top:0.15rem;">
                                Frais : {{ $c->livraison ? '+'.number_format($c->livraison->frais, 0, ',', ' ').' FCFA' : 'Gratuit' }}
                                @if($c->livraison && $c->livraison->adresse_detail)
                                    &middot; Repère : {{ $c->livraison->adresse_detail }}
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- COLONNE 2 : DÉTAIL DU PANIER MARCHÉ --}}
                    <div class="order-col-box">
                        <div>
                            <div class="order-col-title">
                                DÉTAIL DU PANIER MARCHÉ
                            </div>
                            <div style="margin-bottom:0.45rem;">
                                @foreach($c->lignes as $l)
                                    @php
                                        $prixUnitaireLigne = $l->prix_unitaire ?: ($l->arrivage?->produit?->prix ?: 0);
                                        $sousTotalLigne = $l->sous_total ?: ($l->quantite * $prixUnitaireLigne);
                                    @endphp
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.25rem;font-size:0.8rem;">
                                        <span style="color:var(--text-main);">
                                            {{ $l->arrivage?->produit?->nom ?? 'Poisson' }} ({{ $l->quantite + 0 }} {{ $l->arrivage?->produit?->unite ?? 'kg' }})
                                        </span>
                                        <strong style="color:var(--text-main);font-weight: 700;">
                                            {{ number_format($sousTotalLigne, 0, ',', ' ') }} FCFA
                                        </strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div style="border-top:1.5px solid var(--green-mid);padding-top:0.45rem;display:flex;justify-content:space-between;align-items:baseline;">
                            <strong style="font-size:0.82rem;color:var(--text-main);text-transform:uppercase;font-weight: 700;">Total Net :</strong>
                            <strong style="font-size:1.18rem;color:var(--green-mid);font-weight: 800;">{{ number_format($c->total, 0, ',', ' ') }} FCFA</strong>
                        </div>
                    </div>

                    {{-- COLONNE 3 : MOBILE MONEY & GESTION DU STATUT --}}
                    <div class="order-col-box">
                        <div>
                            <div class="order-col-title">
                                MOBILE MONEY
                            </div>
                            <div style="font-size:0.78rem;color:var(--text-sub);margin-bottom:0.55rem;">
                                Opérateur : <strong style="color:var(--text-main);">{{ $c->paiement?->operateur ?? 'Airtel Money' }}</strong>
                            </div>

                            @if($c->paiement?->statut !== 'vérifié')
                                <form method="POST" action="{{ route('cocobeach.admin.paiement', $c) }}" style="margin:0 0 0.5rem 0;">
                                    @csrf
                                    <button type="submit" class="btn-act btn-act-green" style="width:100%;padding:0.3rem 0.65rem;font-size:0.75rem;justify-content:center;border-radius:6px;">
                                        Valider le paiement
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div>
                            <div style="font-size:0.74rem;font-weight: 400;color:var(--text-sub);margin-bottom:0.25rem;">
                                Mettre à jour l'étape :
                            </div>
                            <div style="display:flex;gap:0.35rem;align-items:center;">
                                <form method="POST" action="{{ route('cocobeach.admin.statut', $c) }}" style="display:flex;gap:0.3rem;align-items:center;flex:1;margin:0;">
                                    @csrf
                                    <select name="statut" style="flex:1;height:30px;font-size:0.78rem;font-weight: 400;border-radius:6px;border:1px solid var(--border-main);padding:0 0.4rem;background:#ffffff;color:var(--text-main);">
                                        <option value="commande reçue" {{ $c->statut === 'commande reçue' ? 'selected' : '' }}>1. Reçue</option>
                                        <option value="confirmée" {{ $c->statut === 'confirmée' ? 'selected' : '' }}>2. Confirmée</option>
                                        <option value="en préparation" {{ $c->statut === 'en préparation' ? 'selected' : '' }}>3. Sous glace</option>
                                        <option value="en cours de livraison" {{ $c->statut === 'en cours de livraison' ? 'selected' : '' }}>4. En livraison</option>
                                        <option value="livrée" {{ $c->statut === 'livrée' ? 'selected' : '' }}>5. Livrée</option>
                                        <option value="annulée" {{ $c->statut === 'annulée' ? 'selected' : '' }}>6. Annulée</option>
                                    </select>
                                    <button type="submit" class="btn-act btn-act-dark" style="height:30px;padding:0 0.65rem;font-size:0.78rem;font-weight: 400;border-radius:6px;">OK</button>
                                </form>

                                <form method="POST" action="{{ route('cocobeach.admin.commande.destroy', $c) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement la commande #{{ $c->id }} ?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-act" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;height:30px;padding:0 0.55rem;font-size:0.75rem;border-radius:6px;" title="Supprimer la commande">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        @empty
            <div style="background:#ffffff;border:1.5px dashed var(--border-main);border-radius:14px;padding:3rem 1.5rem;text-align:center;">
                <h3 style="margin:0 0 0.35rem 0;color:var(--text-main);font-weight: 700;">Aucune commande trouvée</h3>
                <p style="margin:0;font-size:0.85rem;color:var(--text-sub);">Aucune commande ne correspond aux filtres sélectionnés.</p>
            </div>
        @endforelse
    </div>


    {{-- ========================================================
         ONGLET 2 : TABLEAU JOURNALIER DES VENTES
         ======================================================== --}}
    <div class="main-admin-pane {{ $activeTab === 'ventes' ? 'active' : '' }}" id="pane-ventes">

        <div style="background:#ffffff;border:1.5px solid var(--border-main);border-radius:12px;padding:0.85rem 1.15rem;margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
            <div style="font-size:0.85rem;color:var(--text-sub);">
                Consultez les encaissements, commandes et volumes vendus par jour.
            </div>

            <form method="GET" action="{{ route('cocobeach.admin.index') }}" style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                <input type="hidden" name="tab" value="ventes">
                <label style="font-size:0.82rem;font-weight: 400;">Date :</label>
                <input type="date" name="date" value="{{ $dateVente }}" style="height:36px;padding:0 0.6rem;border-radius:8px;border:1.5px solid var(--border-main);font-size:0.85rem;font-weight: 400;">
                <button type="submit" class="btn-act btn-act-dark" style="height:36px;">Filtrer</button>
                <a href="{{ route('cocobeach.admin.index', ['tab' => 'ventes', 'date' => now()->toDateString()]) }}" class="btn-act btn-act-outline" style="height:36px;">
                    Aujourd'hui
                </a>
            </form>
        </div>

        <div class="kpi-row-grid">
            <div class="kpi-stat-card" style="border-top:3px solid var(--green-mid);">
                <div class="kpi-stat-label">Ventes Encaissées (Jour)</div>
                <div class="kpi-stat-val" style="color:var(--green-mid);">{{ number_format($ventesJourEncaissees, 0, ',', ' ') }} FCFA</div>
                <div class="kpi-stat-sub">Paiements Mobile Money vérifiés</div>
            </div>

            <div class="kpi-stat-card" style="border-top:3px solid var(--gold-dark);">
                <div class="kpi-stat-label">En Attente de Vérification</div>
                <div class="kpi-stat-val" style="color:var(--gold-dark);">{{ number_format($ventesJourEnAttente, 0, ',', ' ') }} FCFA</div>
                <div class="kpi-stat-sub">Paiements à valider</div>
            </div>

            <div class="kpi-stat-card" style="border-top:3px solid #0284c7;">
                <div class="kpi-stat-label">Commandes du Jour</div>
                <div class="kpi-stat-val">{{ $nbCommandesJour }}</div>
                <div class="kpi-stat-sub">Total des commandes reçues</div>
            </div>

            <div class="kpi-stat-card" style="border-top:3px solid #8b5cf6;">
                <div class="kpi-stat-label">Volume de Poisson Vendu</div>
                <div class="kpi-stat-val">{{ $kgVendusJour + 0 }} kg/tas</div>
                <div class="kpi-stat-sub">Quantité totale livrée ou réservée</div>
            </div>
        </div>

        {{-- Bilan par espèce vendue aujourd'hui --}}
        <div style="background:#ffffff;border:1.5px solid var(--border-main);border-radius:14px;padding:1.25rem;margin-bottom:1.5rem;">
            <h3 style="margin:0 0 0.85rem 0;font-size:1.05rem;font-weight: 700;color:var(--green-dark);">
                Bilan des espèces vendues pour le {{ \Carbon\Carbon::parse($dateVente)->format('d/m/Y') }}
            </h3>

            @if($especesVenduesJour->isEmpty())
                <div style="text-align:center;padding:1.5rem;color:var(--text-sub);font-size:0.85rem;">
                    Aucune vente enregistrée à cette date.
                </div>
            @else
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Espèce de Poisson</th>
                            <th>Quantité Vendue</th>
                            <th>Chiffre d'Affaires Généré</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($especesVenduesJour as $ev)
                            <tr>
                                <td style="font-weight: 600;">{{ $ev->nom }}</td>
                                <td><strong style="color:var(--green-dark);font-weight:700;">{{ $ev->total_qte + 0 }} {{ $ev->unite }}</strong></td>
                                <td style="font-weight: 700;color:var(--green-mid);">{{ number_format($ev->total_ca, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- Tableau chronologique des commandes du jour --}}
        <div style="background:#ffffff;border:1.5px solid var(--border-main);border-radius:14px;padding:1.25rem;">
            <h3 style="margin:0 0 0.85rem 0;font-size:1.05rem;font-weight: 700;color:var(--text-main);">
                Détail chronologique des commandes du {{ \Carbon\Carbon::parse($dateVente)->format('d/m/Y') }}
            </h3>

            @if($commandesJour->isEmpty())
                <div style="text-align:center;padding:2rem;color:var(--text-sub);font-size:0.85rem;">
                    Aucune commande à cette date.
                </div>
            @else
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Heure</th>
                            <th>N°</th>
                            <th>Client</th>
                            <th>Quartier</th>
                            <th>Articles</th>
                            <th>Montant</th>
                            <th>Paiement</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commandesJour as $cj)
                            <tr>
                                <td style="font-size:0.8rem;color:var(--text-sub);">{{ $cj->created_at->format('H:i') }}</td>
                                <td style="font-weight: 400;">#{{ $cj->id }}</td>
                                <td>{{ $cj->customer ? ($cj->customer->first_name . ' ' . $cj->customer->last_name) : 'Client' }}</td>
                                <td>{{ $cj->livraison ? ($cj->livraison->quartier_saisi ?? $cj->livraison->quartier?->nom) : 'Retrait port' }}</td>
                                <td style="font-size:0.8rem;">
                                    @foreach($cj->lignes as $l)
                                        @php
                                            $stL = $l->sous_total ?: ($l->quantite * ($l->prix_unitaire ?: $l->arrivage?->produit?->prix ?: 0));
                                        @endphp
                                        <div>{{ $l->arrivage?->produit?->nom }} ({{ $l->quantite + 0 }} {{ $l->arrivage?->produit?->unite }}) - {{ number_format($stL, 0, ',', ' ') }} FCFA</div>
                                    @endforeach
                                </td>
                                <td style="font-weight: 400;color:var(--green-dark);">{{ number_format($cj->total, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    @if($cj->paiement?->statut === 'vérifié')
                                        <span style="color:var(--green-mid);font-weight: 400;">Vérifié</span>
                                    @else
                                        <span style="color:var(--red-dark);font-weight: 400;">En attente</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="font-size:0.75rem;font-weight: 400;padding:0.15rem 0.45rem;border-radius:6px;background:#f1f5f9;">
                                        {{ ucfirst($cj->statut) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>


    {{-- ========================================================
         ONGLET 3 : GESTION DES STOCKS & PROVISIONS
         ======================================================== --}}
    <div class="main-admin-pane {{ $activeTab === 'stocks' ? 'active' : '' }}" id="pane-stocks">

        <div class="kpi-row-grid">
            <div class="kpi-stat-card" style="border-top:3px solid var(--green-mid);">
                <div class="kpi-stat-label">Provisions en Stock</div>
                <div class="kpi-stat-val" style="color:var(--green-mid);">{{ $statsProvisions['especes_en_stock'] }} espèces</div>
                <div class="kpi-stat-sub">Disponibles à la vente directe</div>
            </div>

            <div class="kpi-stat-card" style="border-top:3px solid var(--green-dark);">
                <div class="kpi-stat-label">Poids Total Sous Glace</div>
                <div class="kpi-stat-val">{{ $statsProvisions['total_kg_stock'] }} kg</div>
                <div class="kpi-stat-sub">Stock actuel au débarcadère</div>
            </div>

            <div class="kpi-stat-card" style="border-top:3px solid var(--red-dark);">
                <div class="kpi-stat-label">Stocks Finis / Épuisés</div>
                <div class="kpi-stat-val" style="color:var(--red-dark);">{{ $statsProvisions['especes_epuisees'] }} espèces</div>
                <div class="kpi-stat-sub">En rupture (à réapprovisionner)</div>
            </div>

            <div class="kpi-stat-card" style="border-top:3px solid var(--gold-dark);">
                <div class="kpi-stat-label">Pirogues en Mer</div>
                <div class="kpi-stat-val" style="color:var(--gold-dark);">{{ $statsProvisions['pirogues_en_mer'] }}</div>
                <div class="kpi-stat-sub">Arrivages prévus en accostage</div>
            </div>
        </div>

        {{-- SECTION 1 : EN STOCK --}}
        <div style="background:#ffffff;border:1.5px solid var(--border-main);border-radius:14px;padding:1.25rem;margin-bottom:1.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:0.75rem;">
                <div>
                    <h3 style="margin:0;font-size:1.2rem;font-weight: 800;color:var(--green-mid);display:flex;align-items:center;gap:0.4rem;">
                        <span>Provisions actuellement en Stock ({{ $provisionsEnStock->count() }})</span>
                    </h3>
                    <div style="font-size:0.8rem;color:var(--text-sub);">
                        Ces poissons sont sous glace au débarcadère et immédiatement commandables par les clients.
                    </div>
                </div>

                <button type="button" class="btn-act btn-act-green" onclick="document.getElementById('add-stock-modal').style.display='block'">
                    Déclarer un arrivage
                </button>
            </div>

            {{-- Formulaire modal/box ajout --}}
            <div id="add-stock-modal" style="display:none;background:#f8fafc;border:2px solid var(--green-dark);border-radius:12px;padding:1.25rem;margin-bottom:1.25rem;">
                <h4 style="margin:0 0 0.65rem 0;font-size:0.95rem;font-weight: 700;color:var(--green-dark);">
                    Ajouter un arrivage de poisson au stock
                </h4>
                <form method="POST" action="{{ route('cocobeach.admin.arrivage') }}">
                    @csrf
                    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:0.75rem;margin-bottom:0.75rem;">
                        <div>
                            <label style="font-size:0.8rem;font-weight: 500;display:block;margin-bottom:0.25rem;">Espèce</label>
                            <select name="produit_id" style="width:100%;height:36px;border-radius:7px;border:1.5px solid var(--border-main);padding:0 0.5rem;font-size:0.85rem;">
                                @foreach($produits as $p)
                                    <option value="{{ $p->id }}">{{ $p->nom }} ({{ $p->categorie->nom }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.8rem;font-weight: 500;display:block;margin-bottom:0.25rem;">Quantité reçue</label>
                            <input name="quantite_disponible" type="number" step="0.5" min="0.5" placeholder="Ex: 20" required style="width:100%;height:36px;border-radius:7px;border:1.5px solid var(--border-main);padding:0 0.5rem;font-size:0.85rem;">
                        </div>
                        <div>
                            <label style="font-size:0.8rem;font-weight: 500;display:block;margin-bottom:0.25rem;">État</label>
                            <select name="statut" style="width:100%;height:36px;border-radius:7px;border:1.5px solid var(--border-main);padding:0 0.5rem;font-size:0.85rem;">
                                <option value="disponible">Disponible au débarcadère</option>
                                <option value="annoncé">Pirogue en mer (précommande)</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.8rem;font-weight: 500;display:block;margin-bottom:0.25rem;">Date / Heure</label>
                            <input name="arrive_le" type="datetime-local" value="{{ now()->format('Y-m-d\TH:i') }}" required style="width:100%;height:36px;border-radius:7px;border:1.5px solid var(--border-main);padding:0 0.5rem;font-size:0.85rem;">
                        </div>
                    </div>
                    <div style="display:flex;justify-content:flex-end;gap:0.5rem;">
                        <button type="button" class="btn-act btn-act-outline" onclick="document.getElementById('add-stock-modal').style.display='none'">Annuler</button>
                        <button type="submit" class="btn-act btn-act-green">Enregistrer le stock</button>
                    </div>
                </form>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:1rem;">
                @foreach($provisionsEnStock as $a)
                    @php
                        $isLow = $a->quantite_disponible < 5;
                    @endphp
                    <div style="background:#f8fafc;border:1.5px solid {{ $isLow ? '#fcd34d' : '#cbd5e1' }};border-radius:12px;padding:1rem;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.5rem;">
                            <div>
                                <strong style="font-size:1.05rem;font-weight: 700;color:var(--text-main);">{{ $a->produit->nom }}</strong>
                                <div style="font-size:0.75rem;color:var(--text-sub);">{{ $a->produit->categorie->nom }}</div>
                            </div>
                            <span style="background:{{ $isLow ? '#fef3c7' : '#ecfdf5' }};color:{{ $isLow ? '#92400e' : '#059669' }};border:1px solid {{ $isLow ? '#fcd34d' : '#a7f3d0' }};font-size:0.72rem;font-weight: 500;padding:0.15rem 0.45rem;border-radius:6px;">
                                {{ $isLow ? 'Stock faible' : 'En stock' }}
                            </span>
                        </div>

                        <div style="margin:0.5rem 0;display:flex;align-items:baseline;gap:0.4rem;">
                            <span style="font-size:1.5rem;font-weight: 800;color:{{ $isLow ? '#d97706' : 'var(--green-dark)' }};">
                                {{ $a->quantite_disponible + 0 }}
                            </span>
                            <span style="font-size:0.85rem;font-weight: 500;color:var(--text-sub);">{{ $a->produit->unite }} restants</span>
                        </div>

                        <form method="POST" action="{{ route('cocobeach.admin.arrivage.ajuster', $a) }}" style="display:flex;gap:0.35rem;margin-top:0.65rem;">
                            @csrf
                            <input type="number" step="0.5" min="0" name="quantite" value="{{ $a->quantite_disponible + 0 }}"
                                   style="width:80px;height:32px;padding:0 0.4rem;border-radius:6px;border:1.5px solid var(--border-main);font-size:0.85rem;font-weight: 500;">
                            <button type="submit" class="btn-act btn-act-outline" style="height:32px;font-size:0.75rem;">
                                Ajuster
                            </button>
                        </form>

                        <form method="POST" action="{{ route('cocobeach.admin.cloturer', $a) }}" style="margin-top:0.4rem;">
                            @csrf
                            <button type="submit" class="btn-act btn-act-red" style="width:100%;height:28px;font-size:0.72rem;">
                                Clôturer / Marquer comme épuisé
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- SECTION 2 : ÉPUISÉS --}}
        <div style="background:#ffffff;border:1.5px solid var(--border-main);border-radius:14px;padding:1.25rem;margin-bottom:1.5rem;">
            <h3 style="margin:0 0 0.35rem 0;font-size:1.2rem;font-weight: 800;color:var(--red-dark);display:flex;align-items:gap:0.4rem;">
                <span>Provisions Épuisées / Finies ({{ $produitsEpuises->count() }})</span>
            </h3>
            <div style="font-size:0.8rem;color:var(--text-sub);margin-bottom:1rem;">
                Ces poissons ne sont plus disponibles en boutique. Cliquez sur « Remettre en vente » dès qu'une caisse arrive.
            </div>

            @if($produitsEpuises->isEmpty())
                <div style="text-align:center;padding:1.5rem;color:var(--green-mid);font-weight: 500;font-size:0.9rem;">
                    Aucune rupture ! Toutes vos espèces sont actuellement approvisionnées.
                </div>
            @else
                <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:1rem;">
                    @foreach($produitsEpuises as $pe)
                        <div style="background:#fef2f2;border:1.5px dashed #fca5a5;border-radius:12px;padding:1rem;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
                                <strong style="color:#991b1b;font-size:1rem;font-weight: 700;">{{ $pe->nom }}</strong>
                                <span style="font-size:0.72rem;font-weight: 500;color:#b91c1c;background:#fee2e2;padding:0.15rem 0.4rem;border-radius:4px;">
                                    ÉPUISÉ
                                </span>
                            </div>
                            <div style="font-size:0.78rem;color:#7f1d1d;margin-bottom:0.65rem;">
                                {{ $pe->categorie->nom }} &middot; Tarif : {{ number_format($pe->prix, 0, ',', ' ') }} FCFA / {{ $pe->unite }}
                            </div>

                            <form method="POST" action="{{ route('cocobeach.admin.produit.reapprovisionner', $pe) }}" style="display:flex;gap:0.35rem;">
                                @csrf
                                <input type="hidden" name="statut" value="disponible">
                                <input type="number" step="0.5" min="0.5" name="quantite_disponible" placeholder="Kilos reçus..." required
                                       style="flex:1;height:32px;padding:0 0.5rem;border-radius:6px;border:1.5px solid #fca5a5;font-size:0.82rem;background:#ffffff;">
                                <button type="submit" class="btn-act btn-act-green" style="height:32px;font-size:0.75rem;">
                                    Remettre en vente
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- SECTION 3 : PIROGUES EN MER --}}
        @if($provisionsEnMer->isNotEmpty())
            <div style="background:#ffffff;border:1.5px solid var(--border-main);border-radius:14px;padding:1.25rem;">
                <h3 style="margin:0 0 0.35rem 0;font-size:1.2rem;font-weight: 800;color:var(--gold-dark);display:flex;align-items:center;gap:0.4rem;">
                    <span>Pirogues en Mer (Arrivages prévisionnels) ({{ $provisionsEnMer->count() }})</span>
                </h3>
                <div style="font-size:0.8rem;color:var(--text-sub);margin-bottom:1rem;">
                    Ouvertes aux précommandes. Dès que la pirogue touche terre, cliquez pour basculer en vente directe.
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:1rem;">
                    @foreach($provisionsEnMer as $pm)
                        <div style="background:#fefce8;border:1.5px solid #fef08a;border-radius:12px;padding:1rem;">
                            <strong style="color:#854d0e;font-size:1rem;font-weight: 700;display:block;">{{ $pm->produit->nom }}</strong>
                            <div style="font-size:0.8rem;color:#713f12;margin:0.25rem 0 0.65rem 0;">
                                Accostage prévu : <strong>{{ $pm->arrive_le?->format('H:i') }}</strong> &middot; Quota : {{ $pm->quantite_disponible + 0 }} {{ $pm->produit->unite }}
                            </div>

                            <form method="POST" action="{{ route('cocobeach.admin.confirmer', $pm) }}">
                                @csrf
                                <button type="submit" class="btn-act btn-act-green" style="width:100%;height:32px;">
                                    Confirmer l'accostage de la pirogue
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>


    {{-- ========================================================
         ONGLET 4 : TOURNÉES DE LIVRAISON (PAR QUARTIER)
         ======================================================== --}}
    <div class="main-admin-pane {{ $activeTab === 'tournees' ? 'active' : '' }}" id="pane-tournees">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;flex-wrap:wrap;gap:0.75rem;">
            <div style="font-size:0.85rem;color:var(--text-sub);">
                Commandes actives regroupées par quartier pour faciliter le travail et les tournées des livreurs.
            </div>

            <a href="{{ route('cocobeach.admin.feuille-tournee') }}" target="_blank" class="btn-act btn-act-outline">
                Imprimer la feuille de tournée
            </a>
        </div>

        @forelse($tournee as $quartierNom => $cmdsQuartier)
            <div style="background:#ffffff;border:1.5px solid var(--border-main);border-radius:14px;padding:1.25rem;margin-bottom:1.25rem;">
                <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1.5px solid #f1f5f9;padding-bottom:0.65rem;margin-bottom:0.85rem;">
                    <strong style="font-size:1.1rem;font-weight: 700;color:var(--green-dark);">Quartier : {{ $quartierNom }}</strong>
                    <span style="font-weight: 700;font-size:0.85rem;background:#eff6ff;color:var(--green-dark);padding:0.2rem 0.6rem;border-radius:999px;">
                        {{ $cmdsQuartier->count() }} colis à livrer
                    </span>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            <th>Client &amp; Téléphone</th>
                            <th>Repère / Adresse</th>
                            <th>Contenu</th>
                            <th>Montant</th>
                            <th>Paiement</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cmdsQuartier as $cq)
                            <tr>
                                <td style="font-weight: 500;">#{{ $cq->id }}</td>
                                <td>
                                    <strong style="font-weight: 600;">{{ $cq->customer ? ($cq->customer->first_name . ' ' . $cq->customer->last_name) : 'Client' }}</strong><br>
                                    <span style="font-size:0.78rem;color:var(--text-sub);">Tél : {{ $cq->customer?->phone ?? ($cq->paiement?->numero ?? '') }}</span>
                                </td>
                                <td>{{ $cq->livraison?->adresse_detail ?: 'Quartier ' . $quartierNom }}</td>
                                <td style="font-size:0.8rem;">
                                    @foreach($cq->lignes as $l)
                                        @php
                                            $stL = $l->sous_total ?: ($l->quantite * ($l->prix_unitaire ?: $l->arrivage?->produit?->prix ?: 0));
                                        @endphp
                                        <div>{{ $l->arrivage?->produit?->nom }} ({{ $l->quantite + 0 }} {{ $l->arrivage?->produit?->unite }}) - {{ number_format($stL, 0, ',', ' ') }} FCFA</div>
                                    @endforeach
                                </td>
                                <td style="font-weight: 600;">{{ number_format($cq->total, 0, ',', ' ') }} FCFA</td>
                                <td>
                                    @if($cq->paiement?->statut === 'vérifié')
                                        <span style="color:var(--green-mid);font-weight: 500;">Payé</span>
                                    @else
                                        <span style="color:var(--red-dark);font-weight: 500;">À vérifier</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <div style="background:#ffffff;border:1.5px dashed var(--border-main);border-radius:14px;padding:3rem 1.5rem;text-align:center;">
                <h3 style="margin:0 0 0.35rem 0;color:var(--text-main);font-weight: 700;">Aucune livraison en cours</h3>
                <p style="margin:0;font-size:0.85rem;color:var(--text-sub);">Toutes les commandes sont livrées ou en attente de confirmation.</p>
            </div>
        @endforelse
    </div>


    {{-- ========================================================
         ONGLET 5 : ESPÈCES & TARIFS DU CATALOGUE (DESIGN PRO & MODERNE)
         ======================================================== --}}
    <div class="main-admin-pane {{ $activeTab === 'especes' ? 'active' : '' }}" id="pane-especes">
        
        {{-- En-tête de section luxueux --}}
        <div class="especes-catalog-header">
            <div class="especes-catalog-sub" style="margin:0;font-size:0.85rem;color:var(--text-sub);">
                Fixez les prix de référence au débarcadère de Cocobeach (au kg ou au tas) et gérez l'ensemble des espèces proposées aux clients.
            </div>

            <button type="button" class="btn-act btn-act-green" onclick="var box = document.getElementById('add-espece-box'); box.style.display = box.style.display === 'none' ? 'block' : 'none';" style="padding:0.6rem 1.25rem;font-size:0.85rem;box-shadow:0 4px 12px rgba(6,95,70,0.25);">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Ajouter une nouvelle espèce</span>
            </button>
        </div>

        {{-- Formulaire création espèce pliable moderne --}}
        <div id="add-espece-box" style="display:none;background:#ffffff;border:2px solid #059669;border-radius:18px;padding:1.5rem;margin-bottom:2rem;box-shadow:0 10px 30px rgba(5,150,105,0.12);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.15rem;padding-bottom:0.75rem;border-bottom:1.5px solid #f1f5f9;">
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#059669;"></span>
                    <span style="font-size:1.05rem;font-weight: 700;color:var(--text-main);">Ajouter une nouvelle espèce au catalogue</span>
                </div>
                <button type="button" onclick="document.getElementById('add-espece-box').style.display='none'" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:#94a3b8;">&times;</button>
            </div>

            <form method="POST" action="{{ route('cocobeach.admin.produit') }}" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:1rem;margin-bottom:1.25rem;">
                    <div>
                        <label style="font-size:0.8rem;font-weight: 400;display:block;margin-bottom:0.35rem;color:var(--text-main);">Nom du poisson ou fruit de mer</label>
                        <input name="nom" type="text" placeholder="Ex: Mérou blanc, Carpe rouge..." required style="width:100%;height:40px;border-radius:10px;border:1.5px solid var(--border-main);padding:0 0.75rem;font-size:0.9rem;font-weight: 400;">
                    </div>
                    <div>
                        <label style="font-size:0.8rem;font-weight: 400;display:block;margin-bottom:0.35rem;color:var(--text-main);">Catégorie de poisson</label>
                        <select name="categorie_id" style="width:100%;height:40px;border-radius:10px;border:1.5px solid var(--border-main);padding:0 0.75rem;font-size:0.9rem;font-weight: 400;background:#ffffff;">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="font-size:0.8rem;font-weight: 400;display:block;margin-bottom:0.35rem;color:var(--text-main);">Unité de vente</label>
                        <select name="unite" style="width:100%;height:40px;border-radius:10px;border:1.5px solid var(--border-main);padding:0 0.75rem;font-size:0.9rem;font-weight: 400;background:#ffffff;">
                            <option value="kg">kg (au kilo officiel)</option>
                            <option value="tas">tas (au tas traditionnel)</option>
                            <option value="unité">unité (à la pièce)</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:0.8rem;font-weight: 400;display:block;margin-bottom:0.35rem;color:var(--text-main);">Prix officiel (FCFA)</label>
                        <input name="prix" type="number" step="100" min="0" placeholder="Ex: 2500" required style="width:100%;height:40px;border-radius:10px;border:1.5px solid var(--border-main);padding:0 0.75rem;font-size:0.9rem;font-weight: 400;">
                    </div>
                    <div>
                        <label style="font-size:0.8rem;font-weight: 400;display:block;margin-bottom:0.35rem;color:var(--text-main);">Photo de l'espèce (optionnel)</label>
                        <input name="photo" type="file" accept="image/jpeg,image/png,image/webp,image/jpg" style="width:100%;height:40px;border-radius:10px;border:1.5px solid var(--border-main);padding:0.35rem 0.6rem;font-size:0.82rem;font-weight: 400;background:#ffffff;box-sizing:border-box;color:var(--text-main);cursor:pointer;">
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:0.75rem;">
                    <button type="button" class="btn-act btn-act-outline" onclick="document.getElementById('add-espece-box').style.display='none'">Annuler</button>
                    <button type="submit" class="btn-act btn-act-green" style="padding:0.6rem 1.35rem;">Créer et publier au catalogue</button>
                </div>
            </form>
        </div>

        {{-- Espèces par catégorie --}}
        @foreach($categories as $cat)
            @php
                $prodsCat = $produits->where('categorie_id', $cat->id);
            @endphp
            <div class="cat-species-section">
                <div class="cat-species-header">
                    <div class="cat-species-title-group">
                        <span style="font-size:1.15rem;font-weight: 800;color:var(--text-main);">{{ $cat->nom }}</span>
                        <span class="cat-species-badge">{{ $prodsCat->count() }} espèce(s) répertoriée(s)</span>
                    </div>
                </div>

                <div class="species-table-wrapper">
                    <table class="species-table">
                        <thead>
                            <tr>
                                <th style="width:36%;">Espèce</th>
                                <th style="width:14%;">Unité</th>
                                <th style="width:20%;">Tarif officiel actuel</th>
                                <th style="width:22%;">Modifier le prix</th>
                                <th style="width:8%;text-align:center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prodsCat as $p)
                                @php
                                    $nomLower = mb_strtolower($p->nom, 'UTF-8');
                                    $imgFile = match(true) {
                                        str_contains($nomLower, 'capitaine') => 'produits/capitaine.jpg',
                                        str_contains($nomLower, 'sole')      => 'produits/sole.jpg',
                                        str_contains($nomLower, 'dorade')    => 'produits/dorade.jpg',
                                        str_contains($nomLower, 'bossu')     => 'produits/bossu.jpg',
                                        str_contains($nomLower, 'bar ') || str_contains($nomLower, 'bar') => 'produits/bar.jpg',
                                        str_contains($nomLower, 'gamba')     => 'produits/gambas.jpg',
                                        str_contains($nomLower, 'crevette')  => 'produits/crevettes.jpg',
                                        str_contains($nomLower, 'crabe')     => 'produits/crabes_farcis.jpg',
                                        str_contains($nomLower, 'sardine')   => 'produits/sardine_fraiche.jpg',
                                        str_contains($nomLower, 'bequine') || str_contains($nomLower, 'béquine') || str_contains($nomLower, 'barracuda') => 'produits/bequine.jpg',
                                        default => null,
                                    };
                                    $imgSrc = $p->photo ? asset('storage/' . $p->photo) : ($imgFile ? asset('storage/' . $imgFile) : asset('storage/hero_cocobeach.jpg'));
                                @endphp
                                <tr>
                                    <td>
                                        <div class="species-cell-name">
                                            <div style="position:relative;display:inline-block;flex-shrink:0;">
                                                <img src="{{ $imgSrc }}" alt="{{ $p->nom }}" class="species-thumb-img" loading="lazy">
                                                <label for="change-photo-{{ $p->id }}" title="Modifier la photo de cette espèce" style="position:absolute;bottom:-3px;right:-3px;width:20px;height:20px;background:#ffffff;border:1px solid #cbd5e1;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 1px 3px rgba(0,0,0,0.12);">
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path><circle cx="12" cy="13" r="4"></circle></svg>
                                                </label>
                                            </div>
                                            <form id="form-photo-{{ $p->id }}" method="POST" action="{{ route('cocobeach.admin.produit.modifier', $p) }}" enctype="multipart/form-data" style="display:none;">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="nom" value="{{ $p->nom }}">
                                                <input type="hidden" name="unite" value="{{ $p->unite }}">
                                                <input type="hidden" name="prix" value="{{ $p->prix }}">
                                                <input type="file" id="change-photo-{{ $p->id }}" name="photo" accept="image/jpeg,image/png,image/webp,image/jpg" onchange="document.getElementById('form-photo-{{ $p->id }}').submit();">
                                            </form>
                                            <div>
                                                <div style="font-size:0.95rem;font-weight: 700;color:var(--text-main);">
                                                    {{ $p->nom }}
                                                </div>
                                                <div style="font-size:0.75rem;color:var(--text-sub);margin-top:0.15rem;">
                                                    Réf : #ESP-{{ $p->id }} &middot; {{ $cat->nom }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="species-unit-badge">
                                            Au {{ $p->unite }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="species-price-badge">
                                            <span>{{ number_format($p->prix, 0, ',', ' ') }} FCFA</span>
                                            <span style="font-size:0.74rem;font-weight: 400;color:var(--green-mid);">/ {{ $p->unite }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('cocobeach.admin.produit.modifier', $p) }}" style="margin:0;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="nom" value="{{ $p->nom }}">
                                            <input type="hidden" name="unite" value="{{ $p->unite }}">

                                            <div class="species-edit-form">
                                                <input type="number" step="100" min="0" name="prix" value="{{ $p->prix }}" class="species-edit-input" title="Nouveau prix en FCFA" required>
                                                <span class="species-edit-unit">FCFA</span>
                                                <button type="submit" class="species-edit-btn" title="Enregistrer le tarif">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                    <span>Changer</span>
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                    <td style="text-align:center;">
                                        <form method="POST" action="{{ route('cocobeach.admin.produit.supprimer', $p) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir retirer {{ $p->nom }} du catalogue officiel ?');" style="margin:0;display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-trash-action" title="Retirer {{ $p->nom }} du catalogue">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center;padding:2rem;color:var(--text-sub);font-size:0.85rem;">
                                        Aucune espèce répertoriée dans cette catégorie.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
        </div>
    </main>
</div>

<script>
function openNavTab(paneId, btn) {
    document.querySelectorAll('.admin-nav-tab, .admin-vertical-item').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.main-admin-pane').forEach(p => p.classList.remove('active'));

    if (btn) btn.classList.add('active');
    var target = document.getElementById(paneId);
    if (target) target.classList.add('active');

    // Mémorise l'onglet dans l'URL : après une action (suppression, ajustement...),
    // le retour se fait sur le même onglet et non plus sur « Traçabilité ».
    try {
        var url = new URL(window.location.href);
        url.searchParams.set('tab', paneId.replace('pane-', ''));
        window.history.replaceState(null, '', url.toString());
    } catch (e) {}

    const titles = {
        'pane-commandes': 'Gestion & Traçabilité des Commandes',
        'pane-ventes': 'Rapport Journalier des Ventes',
        'pane-stocks': 'Gestion des Stocks & Provisions',
        'pane-tournees': 'Organisation des Tournées de Livraison',
        'pane-especes': 'Catalogue Officiel des Espèces & Tarifs'
    };
    if (titles[paneId]) {
        var tEl = document.getElementById('workspace-top-title');
        if (tEl) tEl.textContent = titles[paneId];
    }
}
</script>
@endsection
