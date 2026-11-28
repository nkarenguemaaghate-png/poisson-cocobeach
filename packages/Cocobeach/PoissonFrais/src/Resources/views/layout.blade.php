<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Poisson Cocobeach Gabon — Du débarcadère à votre assiette</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --be-green:       #065f46;
            --be-green-dark:  #044e3b;
            --be-green-deep:  #023628;
            --be-green-light: #ecfdf5;
            --be-green-b:     #a7f3d0;
            --be-gold:        #f59e0b;
            --be-gold-light:  #fef3c7;
            --be-blue-gabon:  #0284c7;
            
            --primary:        var(--be-green);
            --primary-dark:   var(--be-green-dark);
            --primary-light:  var(--be-green-light);
            --primary-hover:  var(--be-green-dark);
            
            --bg-body:        #f8fafc;
            --surface:        #ffffff;
            --surface-sub:    #f1f5f9;
            --surface-2:      #f1f5f9;
            --border:         #e2e8f0;
            --border-strong:  #cbd5e1;
            --border-2:       #cbd5e1;
            
            --text-main:      #0f172a;
            --text-sub:       #475569;
            --text-muted:     #94a3b8;
            --text-1:         #0f172a;
            --text-2:         #475569;
            --text-3:         #94a3b8;
            
            --radius-xl:      18px;
            --radius-lg:      14px;
            --radius-md:      10px;
            --radius-sm:      6px;
            --shadow-card:    0 2px 8px rgba(15,23,42,0.06), 0 1px 2px rgba(15,23,42,0.04);
            --shadow-float:   0 12px 30px rgba(6,95,70,0.18), 0 4px 10px rgba(0,0,0,0.08);
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            padding-bottom: 78px; /* Espace réservé pour la barre de navigation mobile/web en bas */
        }
        body.is-welcome-page {
            padding-bottom: 0 !important;
            background: #f1f5f9;
        }
        body.is-admin-page {
            margin: 0 !important;
            padding: 0 !important;
            padding-bottom: 0 !important;
            background: #f8fafc !important;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
            font-weight: 400;
            color: #0f172a;
        }
        /* Typographie Dashboard : Grands titres bien en gras & affirmés (font-weight: 800 / 900) */
        body.is-admin-page h1,
        body.is-admin-page h2,
        body.is-admin-page #workspace-top-title,
        body.is-admin-page .workspace-top-bar h1,
        body.is-admin-page .especes-catalog-title,
        body.is-admin-page .sidebar-brand-title {
            font-weight: 800 !important;
            letter-spacing: -0.02em;
        }
        body.is-admin-page h3,
        body.is-admin-page h4,
        body.is-admin-page .kpi-stat-val {
            font-weight: 800 !important;
        }
        body.is-admin-page .kpi-stat-label {
            font-weight: 700 !important;
            letter-spacing: 0.05em;
        }
        body.is-admin-page .order-col-title {
            font-weight: 700 !important;
            letter-spacing: 0.05em;
        }
        body.is-admin-page strong,
        body.is-admin-page b,
        body.is-admin-page th,
        body.is-admin-page .font-semibold {
            font-weight: 700 !important;
        }
        body.is-admin-page .admin-vertical-item {
            font-weight: 600 !important;
        }
        body.is-admin-page .admin-vertical-item.active {
            font-weight: 700 !important;
        }
        body.is-admin-page .admin-nav-badge {
            font-weight: 700 !important;
        }
        body.is-admin-page .btn-act {
            font-weight: 600 !important;
        }
        .admin-main-full {
            margin: 0 !important;
            padding: 0 !important;
            max-width: none !important;
            width: 100% !important;
        }
        .admin-header-cockpit {
            background: #044e3b !important;
            border-bottom: 1px solid rgba(255,255,255,0.12) !important;
            box-shadow: 0 4px 16px rgba(4,78,59,0.18) !important;
        }
        
        a { color: inherit; text-decoration: none; }
        button, input, select { font-family: inherit; }

        /* ---- EN-TÊTE PRINCIPAL (STYLE BEAGRISHOP VERT FORÊT/ÉMERAUDE) ---- */
        .app-header {
            background: var(--be-green-dark);
            color: #ffffff;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 4px 16px rgba(4,78,59,0.18);
        }
        .header-top {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0.35rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        /* Logo BEAgriShop adapté Poisson Cocobeach */
        .app-brand {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            text-decoration: none;
        }
        .app-brand-badge {
            width: 32px;
            height: 32px;
            background: #ffffff;
            color: var(--be-green-dark);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            font-weight: 900;
            letter-spacing: -0.05em;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
            flex-shrink: 0;
            position: relative;
        }
        .app-brand-badge::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 5px;
            right: 5px;
            height: 2.5px;
            background: #009e60;
            border-radius: 2px;
        }
        .app-brand-titles {
            display: flex;
            flex-direction: column;
        }
        .app-brand-main {
            font-size: 1.05rem;
            font-weight: 900;
            color: #ffffff;
            letter-spacing: -0.02em;
            line-height: 1.1;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        .app-brand-tag-ga {
            font-size: 0.6rem;
            background: #fcd116;
            color: #0f172a;
            font-weight: 900;
            padding: 0.05rem 0.35rem;
            border-radius: 3px;
            letter-spacing: 0.04em;
        }
        .app-brand-sub {
            font-size: 0.62rem;
            color: #a7f3d0;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        /* En-tête : Outils & Quartier (Image 5) */
        .header-tools {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .pill-tool {
            background: rgba(255,255,255,0.12);
            color: #ffffff;
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 999px;
            padding: 0.25rem 0.65rem;
            font-size: 0.74rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            cursor: pointer;
            transition: all 0.15s;
            white-space: nowrap;
        }
        .pill-tool:hover {
            background: rgba(255,255,255,0.22);
        }
        .pill-auth-btn {
            background: #ffffff;
            color: var(--be-green-dark);
            border-radius: 999px;
            padding: 0.28rem 0.85rem;
            font-size: 0.76rem;
            font-weight: 800;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
            transition: transform 0.15s;
        }
        .pill-auth-btn:hover {
            transform: translateY(-1px);
        }

        /* Barre de recherche intégrée (Image 5 & 6) */
        .header-search-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem 0.35rem 1rem;
        }
        .be-search-box {
            position: relative;
            width: 100%;
        }
        .be-search-box input {
            width: 100%;
            height: 36px;
            background: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 0 2.5rem 0 2.2rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-main);
            outline: none;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .be-search-box input::placeholder {
            color: var(--text-muted);
            font-weight: 500;
        }
        .be-search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }
        .be-search-btn {
            position: absolute;
            right: 3px;
            top: 3px;
            bottom: 3px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--be-green);
            color: #ffffff;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s;
        }
        .be-search-btn:hover {
            background: var(--be-green-deep);
        }

        /* Menu de navigation horizontal dans le header (Style BEAgriShop) */
        .header-nav-menu {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem 0.35rem 1rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .header-nav-menu::-webkit-scrollbar { display: none; }
        .nav-menu-scroll {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            white-space: nowrap;
        }
        .nav-menu-link {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #d1fae5;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .nav-menu-link:hover, .nav-menu-link.active {
            background: #ffffff;
            color: var(--be-green-dark);
            border-color: #ffffff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }
        .nav-menu-link svg {
            flex-shrink: 0;
        }

        /* ---- CONTENEUR PRINCIPAL ---- */
        .app-main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 1rem 2rem 1rem;
        }
        .app-main.fluid {
            max-width: 100%;
            padding: 0 0 2rem 0;
        }

        /* Alertes */
        .alert-ok {
            background: var(--be-green-light);
            color: var(--be-green-dark);
            border: 1px solid var(--be-green-b);
            padding: 0.8rem 1.1rem;
            border-radius: var(--radius-md);
            font-size: 0.88rem;
            font-weight: 600;
            margin: 1rem auto;
            max-width: 1140px;
        }
        .alert-err {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 0.8rem 1.1rem;
            border-radius: var(--radius-md);
            font-size: 0.88rem;
            margin: 1rem auto;
            max-width: 1140px;
        }

        /* ---- BARRE DE NAVIGATION EN BAS (APPLICATION MOBILE & WEB) (Image 5, 6, 7, 8, 12, 13) ---- */
        .bottom-app-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: #ffffff;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 1000;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.06);
            padding: 0 0.5rem;
        }
        .bottom-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.2rem;
            color: var(--text-sub);
            font-size: 0.72rem;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.15s;
            position: relative;
            padding: 0.35rem 0;
        }
        .bottom-nav-item svg {
            transition: transform 0.15s;
        }
        .bottom-nav-item:hover,
        .bottom-nav-item.active {
            color: var(--be-green);
        }
        .bottom-nav-item.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 30%;
            right: 30%;
            height: 3px;
            background: var(--be-green);
            border-radius: 0 0 3px 3px;
        }

        /* Bouton Panier Central Flottant Élevé (Image 5 & 6) */
        .bottom-cart-raised {
            position: relative;
            top: -14px;
            width: 54px;
            height: 54px;
            background: var(--be-green);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(6,95,70,0.38);
            border: 3px solid #ffffff;
            transition: transform 0.18s, background 0.18s;
            flex-shrink: 0;
        }
        .bottom-cart-raised:hover {
            transform: translateY(-2px);
            background: var(--be-green-dark);
        }
        .bottom-cart-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background: var(--be-gold);
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 900;
            padding: 0.15rem 0.45rem;
            border-radius: 999px;
            border: 2px solid #ffffff;
            line-height: 1;
        }

        /* ---- BOUTON FLOTTANT WHATSAPP (Bas droite comme BEAgriShop) ---- */
        .floating-wa-btn {
            position: fixed;
            right: 1.25rem;
            bottom: 76px;
            width: 48px;
            height: 48px;
            background: #023628;
            border: 2px solid #ffffff;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0,0,0,0.22);
            z-index: 990;
            cursor: pointer;
            transition: transform 0.15s;
        }
        .floating-wa-btn:hover {
            transform: scale(1.08);
        }
        .wa-leaf-badge {
            position: absolute;
            bottom: -2px;
            right: -2px;
            width: 16px;
            height: 16px;
            background: #10b981;
            border: 1.5px solid #ffffff;
            border-radius: 50%;
        }

        /* ---- BARRE PANIER FLOTTANTE AU-DESSUS DE LA BOTTOM BAR (IMAGE 1) ---- */
        .floating-cart-bar {
            position: fixed;
            bottom: 74px;
            left: 1rem;
            right: 1rem;
            max-width: 580px;
            margin: 0 auto;
            background: #044e3b;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            padding: 0.65rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(4, 78, 59, 0.45);
            z-index: 980;
            animation: slideUpCart 0.25s ease-out;
        }
        @keyframes slideUpCart {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .floating-cart-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .floating-cart-icon-box {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            position: relative;
        }
        .floating-cart-num {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--be-gold);
            color: #0f172a;
            font-size: 0.68rem;
            font-weight: 900;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #044e3b;
        }
        .btn-floating-view-cart {
            background: #009e60;
            color: #ffffff;
            padding: 0.55rem 1.15rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: background 0.15s;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 158, 96, 0.3);
        }
        .btn-floating-view-cart:hover {
            background: #008552;
        }

        /* ---- ASSISTANT IA POISSON COCOBEACH (IMAGE 3) ---- */
        .floating-ai-btn {
            position: fixed;
            right: 1.25rem;
            bottom: 76px;
            width: 52px;
            height: 52px;
            background: #023628;
            border: 2px solid #ffffff;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(2, 54, 40, 0.4);
            z-index: 995;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .floating-ai-btn:hover {
            transform: scale(1.08);
        }
        .ai-pulse-dot {
            position: absolute;
            bottom: 1px;
            right: 1px;
            width: 14px;
            height: 14px;
            background: #10b981;
            border: 2px solid #ffffff;
            border-radius: 50%;
        }

        /* Modal Assistant IA */
        .ai-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2500;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .ai-modal-box {
            background: #ffffff;
            border-radius: 20px;
            max-width: 440px;
            width: 100%;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            max-height: 90vh;
            animation: modalPop 0.22s ease-out;
        }
        .ai-modal-header {
            background: linear-gradient(135deg, #044e3b 0%, #065f46 100%);
            color: #ffffff;
            padding: 1rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ai-header-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .ai-logo-icon {
            width: 38px;
            height: 38px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a7f3d0;
        }
        .ai-modal-title {
            font-size: 1.05rem;
            font-weight: 900;
            line-height: 1.15;
        }
        .ai-modal-sub {
            font-size: 0.72rem;
            color: #a7f3d0;
            margin-top: 0.1rem;
        }
        .ai-btn-close {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s;
        }
        .ai-btn-close:hover { background: rgba(255, 255, 255, 0.3); }

        /* Barre de contrôles voix & langue */
        .ai-controls-bar {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.65rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.78rem;
        }
        .ai-voice-toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            cursor: pointer;
            font-weight: 700;
            color: #334155;
            user-select: none;
        }
        .ai-voice-toggle input {
            accent-color: #009e60;
            width: 16px;
            height: 16px;
        }
        .ai-lang-select {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.75rem;
            padding: 0.2rem 0.4rem;
            background: #ffffff;
            font-weight: 700;
            color: #334155;
        }

        /* Corps du chat */
        .ai-chat-body {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            max-height: 340px;
            background: #fdfdfd;
        }
        .ai-msg {
            display: flex;
            gap: 0.65rem;
            align-items: flex-start;
        }
        .ai-msg-bot .ai-bubble {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            border-radius: 16px 16px 16px 4px;
            padding: 0.85rem 1rem;
            font-size: 0.85rem;
            line-height: 1.45;
            max-width: 88%;
        }
        .ai-msg-user {
            justify-content: flex-end;
        }
        .ai-msg-user .ai-bubble {
            background: #009e60;
            color: #ffffff;
            border-radius: 16px 16px 4px 16px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            line-height: 1.4;
            max-width: 85%;
        }
        .ai-bot-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #044e3b;
            color: #a7f3d0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Pilules de suggestions */
        .ai-suggestions-row {
            padding: 0.65rem 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .ai-suggestions-row::-webkit-scrollbar { display: none; }
        .ai-sugg-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            background: #ffffff;
            border: 1.5px solid #059669;
            color: #065f46;
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 700;
            line-height: 1;
            padding: 0 0.85rem;
            height: 32px;
            box-sizing: border-box;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.15s;
            flex-shrink: 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .ai-sugg-pill:hover {
            background: #ecfdf5;
            border-color: #047857;
            color: #047857;
            transform: translateY(-1px);
        }

        /* Champ de saisie footer */
        .ai-input-footer {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .ai-btn-mic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
            flex-shrink: 0;
        }
        .ai-btn-mic.recording {
            background: #fee2e2;
            border-color: #ef4444;
            color: #ef4444;
            animation: pulseMic 1s infinite;
        }
        @keyframes pulseMic {
            0% { transform: scale(1); }
            50% { transform: scale(1.12); }
            100% { transform: scale(1); }
        }
        .ai-user-input {
            flex: 1;
            height: 42px;
            border: 1.5px solid #009e60;
            border-radius: 999px;
            padding: 0 1rem;
            font-size: 0.88rem;
            outline: none;
        }
        .ai-btn-send {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #009e60;
            color: #ffffff;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s;
            flex-shrink: 0;
        }
        .ai-btn-send:hover {
            background: #008552;
        }

        /* Modal sélecteur de quartier */
        #quartier-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .modal-card {
            background: #ffffff;
            border-radius: 18px;
            max-width: 460px;
            width: 100%;
            padding: 1.5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: modalPop 0.2s ease-out;
        }
        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        /* ========================================================
           SYSTÈME RESPONSIVE UNIVERSEL : MOBILE, TABLETTE, PC & TÉLÉVISION
           ======================================================== */

        /* 1. Échelle de base fluide */
        html {
            font-size: 15px;
            -webkit-text-size-adjust: 100%;
            scroll-behavior: smooth;
        }

        /* 2. Petits mobiles (< 380px : iPhone SE, Galaxy A, etc.) */
        @media (max-width: 380px) {
            html { font-size: 13px; }
            .header-top { padding: 0.25rem 0.5rem; }
            .app-brand-main { font-size: 0.9rem; }
            .pill-tool { padding: 0.2rem 0.45rem; font-size: 0.68rem; }
            .be-search-box input { height: 36px; font-size: 0.75rem; padding-left: 2rem; }
            .bottom-app-bar { height: 54px; }
            .bottom-cart-raised { width: 44px; height: 44px; top: -10px; }
            .floating-ai-btn { width: 42px; height: 42px; right: 0.75rem; bottom: 65px; }
            .fish-media-wrap { height: 160px !important; }
        }

        /* 3. Mobiles standards & Phablettes (381px - 767px) */
        @media (max-width: 767px) {
            html { font-size: 13.5px; }
            .header-tools .pill-hide-sm { display: none; }
            .app-brand-sub { display: none; }
            .app-main { padding: 0.5rem 0.6rem 2rem 0.6rem; }
            .bottom-app-bar {
                height: 56px;
                padding-bottom: env(safe-area-inset-bottom, 0);
            }
            .bottom-nav-item {
                font-size: 0.65rem;
                gap: 0.15rem;
            }
            .bottom-nav-item svg {
                width: 18px;
                height: 18px;
            }
            .bottom-cart-raised {
                width: 46px;
                height: 46px;
                top: -10px;
            }
            .bottom-cart-raised svg {
                width: 20px;
                height: 20px;
            }
            .floating-ai-btn {
                width: 44px;
                height: 44px;
                right: 0.85rem;
                bottom: 68px;
            }
            .floating-cart-bar {
                bottom: 68px;
                padding: 0.45rem 0.75rem;
                border-radius: 12px;
            }
            .floating-cart-num {
                font-size: 0.6rem;
                width: 16px;
                height: 16px;
            }
            .btn-floating-view-cart {
                padding: 0.4rem 0.85rem;
                font-size: 0.78rem;
            }
            /* Cartes de poissons plus compactes et élégantes */
            .fresh-fish-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.65rem !important;
            }
            .fish-media-wrap {
                height: 135px !important;
            }
            .catalog-title {
                font-size: 1.25rem !important;
            }
            .cat-quickcard-num {
                width: 28px !important;
                height: 28px !important;
                font-size: 0.75rem !important;
            }
            .cat-quickcard-name {
                font-size: 0.82rem !important;
            }
            .cat-quickcard-hint {
                font-size: 0.7rem !important;
            }
            .fresh-fish-card h3, .fresh-fish-card .fish-card-name {
                font-size: 0.85rem !important;
            }
            .fresh-fish-card .fish-price {
                font-size: 0.95rem !important;
            }
        }

        /* 4. Tablettes (iPad portrait & landscape 768px - 1023px) */
        @media (min-width: 768px) {
            html { font-size: 15.5px; }
            body { padding-bottom: 95px; }
            .app-main { padding: 1.25rem 1.5rem 3rem 1.5rem; }
            .header-top { padding: 0.55rem 1.5rem; }
            .app-brand-badge { width: 36px; height: 36px; font-size: 1.05rem; }
            .app-brand-main { font-size: 1.15rem; }
            .app-brand-sub { font-size: 0.68rem; }
            .be-search-box input { height: 40px; font-size: 0.85rem; }
            .be-search-btn { width: 34px; height: 34px; }

            /* Bottom bar devient un dock élégant centré type macOS / iPad */
            .bottom-app-bar {
                max-width: 580px;
                left: 50%;
                transform: translateX(-50%);
                bottom: 14px;
                height: 62px;
                border-radius: 999px;
                border: 1.5px solid rgba(226, 232, 240, 0.9);
                box-shadow: 0 12px 35px rgba(0, 0, 0, 0.14);
                padding: 0 1rem;
            }
            .floating-cart-bar {
                bottom: 86px;
                max-width: 580px;
            }
            .floating-wa-btn {
                bottom: 86px;
            }
        }

        /* 5. Ordinateurs portables & Desktops standards (1024px - 1439px) */
        @media (min-width: 1024px) {
            html { font-size: 16px; }
            .header-top, .app-main, .header-search-wrap, .header-nav-menu {
                max-width: 1280px;
            }
            .bottom-app-bar {
                max-width: 620px;
                bottom: 16px;
                height: 64px;
            }
            .floating-cart-bar {
                bottom: 90px;
                max-width: 620px;
            }
            .floating-wa-btn {
                bottom: 90px;
                right: 2rem;
            }
        }

        /* 6. Grands écrans, 2K & QHD (1440px - 1919px) */
        @media (min-width: 1440px) {
            html { font-size: 16.5px; }
            .header-top, .app-main, .header-search-wrap, .header-nav-menu {
                max-width: 1440px;
            }
            .bottom-app-bar {
                max-width: 660px;
                bottom: 20px;
                height: 66px;
            }
            .floating-cart-bar {
                bottom: 96px;
                max-width: 660px;
            }
        }

        /* 7. Écrans géants, 4K UHD & TÉLÉVISIONS (1920px - 2559px / TV 10-foot UI) */
        @media (min-width: 1920px) {
            html { font-size: 18px; }
            body { padding-bottom: 120px; }
            .header-top, .app-main, .header-search-wrap, .header-nav-menu {
                max-width: 1680px;
            }
            .header-top { padding: 0.85rem 2rem; }
            .app-brand-badge { width: 44px; height: 44px; font-size: 1.25rem; border-radius: 12px; }
            .app-brand-main { font-size: 1.45rem; }
            .app-brand-sub { font-size: 0.8rem; }
            .be-search-box input { height: 48px; font-size: 0.95rem; padding-left: 3rem; }
            .be-search-btn { width: 40px; height: 40px; }
            .be-search-icon { left: 1rem; }
            .pill-tool { padding: 0.45rem 1rem; font-size: 0.85rem; }
            .pill-auth-btn { padding: 0.45rem 1.25rem; font-size: 0.88rem; }
            .bottom-app-bar {
                max-width: 740px;
                bottom: 24px;
                height: 72px;
                box-shadow: 0 16px 45px rgba(0, 0, 0, 0.2);
            }
            .bottom-nav-item { font-size: 0.82rem; }
            .bottom-cart-raised { width: 62px; height: 62px; top: -16px; }
            .floating-cart-bar {
                bottom: 110px;
                max-width: 740px;
                padding: 0.85rem 1.35rem;
            }
            .floating-wa-btn {
                bottom: 110px;
                right: 3rem;
                width: 58px;
                height: 58px;
            }
        }

        /* 8. Télévisions 4K Ultra-Wide & Smart TV (> 2560px) */
        @media (min-width: 2560px) {
            html { font-size: 21px; }
            .header-top, .app-main, .header-search-wrap, .header-nav-menu {
                max-width: 2100px;
            }
            .bottom-app-bar {
                max-width: 860px;
                bottom: 30px;
                height: 80px;
            }
            .floating-cart-bar {
                bottom: 125px;
                max-width: 860px;
            }
        }

        /* 9. Navigation télécommande TV & accessibilité clavier (D-pad focus) */
        :focus-visible {
            outline: 3px solid #009e60 !important;
            outline-offset: 3px !important;
            box-shadow: 0 0 0 6px rgba(0, 158, 96, 0.25) !important;
        }
        button, a, input, select {
            touch-action: manipulation;
        }
    </style>
</head>
<body class="{{ request()->routeIs('cocobeach.bienvenue') ? 'is-welcome-page' : '' }} {{ request()->routeIs('cocobeach.admin.*') ? 'is-admin-page' : '' }}">

@php
    $isAdminRoute = request()->routeIs('cocobeach.admin.*');
    $isWelcomeRoute = request()->routeIs('cocobeach.bienvenue');
    $cartSummary = \Cocobeach\PoissonFrais\Http\Controllers\BoutiqueController::getCartSummary();
    $currentQuartier = session('cb_default_quartier', 'Libreville (Grand Libreville)');
    $customerAuth = auth()->guard('customer')->user();
@endphp

@if(!$isWelcomeRoute && !$isAdminRoute)
{{-- 2. EN-TÊTE PRINCIPAL (BEAGRISHOP STYLE / ESPACE GÉRANCE PRO) --}}
<header class="app-header {{ $isAdminRoute ? 'admin-header-cockpit' : '' }}">
    <div class="header-top">
        @if($isAdminRoute)
            {{-- En-tête de Direction & Administration Cocobeach (Logo & Nom Haut de Gamme) --}}
            <a href="{{ route('cocobeach.admin.index') }}" class="app-brand" style="gap:0.75rem;">
                <div class="app-brand-badge" style="width:38px;height:38px;background:linear-gradient(135deg, #044e3b, #022c22);color:#ffffff;border:1.5px solid #f59e0b;border-radius:10px;box-shadow:0 4px 12px rgba(0,0,0,0.25);display:flex;align-items:center;justify-content:center;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fcd34d" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.46-3.44 6-7 6s-7.56-2.54-8.5-6Z"></path>
                        <path d="M18 12v.5"></path>
                        <path d="M16 17.93a9.77 9.77 0 0 1 0-11.86"></path>
                        <path d="M7 10.67C7 8 5.58 5.97 2.73 5.5c-1 1.5-1 5 .27 6.5-1.27 1.5-1.27 5-.27 6.5C5.58 18.03 7 16 7 13.33"></path>
                        <circle cx="17.5" cy="10.5" r="1" fill="#fcd34d"></circle>
                    </svg>
                </div>
                <div class="app-brand-titles">
                    <div class="app-brand-main" style="display:flex;align-items:center;gap:0.55rem;">
                        <span style="font-size:1.15rem;font-weight:900;letter-spacing:-0.01em;color:#ffffff;">POISSON COCOBEACH</span>
                        <span style="font-size:0.68rem;font-weight:900;background:linear-gradient(135deg, #f59e0b, #d97706);color:#0f172a;padding:0.18rem 0.6rem;border-radius:999px;letter-spacing:0.05em;text-transform:uppercase;box-shadow:0 2px 6px rgba(245,158,11,0.35);">DIRECTION GÉRANCE</span>
                    </div>
                    <div class="app-brand-sub" style="color:#d1fae5;font-weight:600;font-size:0.75rem;letter-spacing:0.02em;">
                        Marché de la Mer &middot; Débarcadère Officiel &middot; Libreville
                    </div>
                </div>
            </a>

            <div class="header-tools" style="gap:0.65rem;">
                <a href="{{ route('shop.home.index') }}" class="pill-tool" target="_blank" style="background:rgba(255,255,255,0.12);color:#ffffff;border:1px solid rgba(255,255,255,0.25);font-weight:800;transition:all 0.2s;" title="Ouvrir la boutique client">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    <span>Voir la boutique</span>
                </a>

                <div class="pill-tool pill-hide-sm" style="background:rgba(255,255,255,0.08);color:#e2e8f0;border:1px solid rgba(255,255,255,0.15);font-size:0.8rem;font-weight:700;">
                    <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#34d399;box-shadow:0 0 8px #34d399;"></span>
                    <span>Session Direction</span>
                </div>

                <a href="{{ route('cocobeach.deconnexion') }}" class="pill-tool" style="background:rgba(239,68,68,0.2);color:#fca5a5;border:1px solid rgba(239,68,68,0.35);font-weight:800;" title="Quitter la session gérance">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    <span>Déconnexion</span>
                </a>
            </div>
        @else
            {{-- En-tête Boutique Client classique --}}
            <a href="{{ route('shop.home.index') }}" class="app-brand">
                <div class="app-brand-badge">
                    PC
                </div>
                <div class="app-brand-titles">
                    <div class="app-brand-main">
                        <span>Poisson Cocobeach</span>
                        <span class="app-brand-tag-ga">GABON</span>
                    </div>
                    <div class="app-brand-sub">
                        Du débarcadère à votre assiette
                    </div>
                </div>
            </a>

            <div class="header-tools"></div>
        @endif
    </div>

    {{-- Barre de recherche visible sur toutes les pages publiques --}}
    @if(!$isAdminRoute)
        <div class="header-search-wrap">
            <form method="GET" action="{{ route('cocobeach.peche-du-jour') }}" class="be-search-box">
                <span class="be-search-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Rechercher capitaine, sole, dorade, bossu, bar, crevettes...">
                <button type="submit" class="be-search-btn" title="Rechercher">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>
        </div>


    @endif
</header>
@endif

{{-- 3. NOTIFICATIONS FLASH --}}
@if(session('ok'))
    <div class="alert-ok">{{ session('ok') }}</div>
@endif
@if(session('warning'))
    <div class="alert-ok" style="background:#fef3c7;color:#92400e;border-color:#fcd34d;">{{ session('warning') }}</div>
@endif
@if($errors->any())
    <div class="alert-err">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif

{{-- 4. CONTENU PRINCIPAL --}}
@php
    $isHome = request()->routeIs('shop.home.index') || request()->routeIs('cocobeach.accueil');
@endphp

<main class="{{ $isAdminRoute ? 'admin-main-full' : ($isHome ? 'app-main fluid' : 'app-main') }}">
    @yield('content')
</main>

{{-- 5. BARRE DE NAVIGATION EN BAS DE PAGE (ICONIC MOBILE APP STYLE) --}}
@if(!$isAdminRoute && !$isWelcomeRoute)
@if(!request()->routeIs('cocobeach.panier') && !request()->routeIs('cocobeach.checkout'))
    <div class="floating-cart-bar" id="floating-cart-bar" style="display: {{ $cartSummary['count'] > 0 ? 'flex' : 'none' }};">
        <div class="floating-cart-info">
            <div class="floating-cart-icon-box">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                </svg>
                <span class="floating-cart-num" id="floating-cart-count-num">{{ $cartSummary['count'] }}</span>
            </div>
            <div>
                <div style="font-size:0.75rem;color:#a7f3d0;font-weight:700;" id="floating-cart-count-label">
                    {{ $cartSummary['count'] }} article{{ $cartSummary['count'] > 1 ? 's' : '' }}
                </div>
                <div style="font-size:1.1rem;font-weight:900;color:#ffffff;line-height:1.1;" id="floating-cart-total-label">
                    {{ number_format($cartSummary['subtotal'], 0, ',', ' ') }} FCFA
                </div>
            </div>
        </div>
        <a href="{{ route('cocobeach.panier') }}" class="btn-floating-view-cart">
            <span>Voir le panier &rarr;</span>
        </a>
    </div>
@endif

<nav class="bottom-app-bar">
    {{-- 1. Accueil --}}
    <a href="{{ route('shop.home.index') }}" class="bottom-nav-item {{ request()->routeIs('shop.home.index') ? 'active' : '' }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
        </svg>
        <span>Accueil</span>
    </a>

    {{-- 2. Le Marché (La Pêche du Jour) --}}
    <a href="{{ route('cocobeach.peche-du-jour') }}" class="bottom-nav-item {{ request()->routeIs('cocobeach.peche-du-jour') ? 'active' : '' }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
        </svg>
        <span>Marché</span>
    </a>

    {{-- 3. Panier Flottant Surélevé --}}
    <a href="{{ route('cocobeach.panier') }}" class="bottom-cart-raised" title="Voir mon panier">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        <span class="bottom-cart-badge" id="bottom-cart-badge" style="display: {{ $cartSummary['count'] > 0 ? 'flex' : 'none' }};">{{ $cartSummary['count'] }}</span>
    </a>

    {{-- 4. Commandes --}}
    <a href="{{ route('cocobeach.mes-commandes') }}" class="bottom-nav-item {{ request()->routeIs('cocobeach.mes-commandes') ? 'active' : '' }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <line x1="16" y1="13" x2="8" y2="13"></line>
            <line x1="16" y1="17" x2="8" y2="17"></line>
            <polyline points="10 9 9 9 8 9"></polyline>
        </svg>
        <span>Commandes</span>
    </a>

    {{-- 5. Administration & Gérance Entreprise --}}
    <a href="{{ auth()->guard('admin')->check() ? route('cocobeach.admin.index') : route('cocobeach.login') }}" class="bottom-nav-item {{ request()->routeIs('cocobeach.admin.*') || request()->routeIs('cocobeach.login') ? 'active' : '' }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="3"></circle>
            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
        <span>Gérance</span>
    </a>
</nav>

{{-- 6. BOUTON FLOTTANT ASSISTANT IA (IMAGE 3) --}}
<button type="button" class="floating-ai-btn" onclick="openAIAssistant()" title="Assistant Poisson Cocobeach (IA & Recettes)">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
        <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
    </svg>
    <div class="ai-pulse-dot"></div>
</button>
@endif

{{-- 7. MODAL ASSISTANT IA (IMAGE 3) --}}
<div id="ai-assistant-modal" class="ai-modal-overlay">
    <div class="ai-modal-box">
        <div class="ai-modal-header">
            <div class="ai-header-left">
                <div class="ai-logo-icon" style="background:#044e3b;color:#fcd34d;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"></path>
                        <line x1="6" y1="17" x2="18" y2="17"></line>
                    </svg>
                </div>
                <div>
                    <div class="ai-modal-title">Chef Cuisto &middot; Expert cuisine gabonaise</div>
                    <div class="ai-modal-sub">Conseils, recettes &amp; astuces de la cuisine africaine &middot; Écrit ou voix</div>
                </div>
            </div>
            <button type="button" class="ai-btn-close" onclick="closeAIAssistant()">&times;</button>
        </div>

        <div class="ai-controls-bar">
            <label class="ai-voice-toggle">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>
                <span>Réponses à voix haute</span>
                <input type="checkbox" id="ai-voice-switch">
            </label>

            <div style="display:flex;align-items:center;gap:0.35rem;">
                <span style="font-size:0.75rem;color:#64748b;font-weight:700;">Langue</span>
                <select id="ai-lang-select" class="ai-lang-select">
                    <option value="fr-FR" selected>Auto</option>
                    <option value="fr-GA">Français (Gabon)</option>
                </select>
            </div>
        </div>

        <div class="ai-chat-body" id="ai-chat-body">
            <div class="ai-msg ai-msg-bot">
                <div class="ai-bot-avatar" style="background:#044e3b;color:#fcd34d;">
                    👨‍🍳
                </div>
                <div class="ai-bubble">
                    Mbolo ! 👨‍🍳 Je suis le <strong>Chef Cuisto</strong>, votre expert en cuisine gabonaise et africaine. Je vous donne mes conseils pour tirer le meilleur de chaque aliment : recettes de poissons et fruits de mer, produits du terroir (odika, nyembwe, saka-saka, bobolo, plantain...), astuces de fraîcheur, de conservation et d'accompagnements. Que souhaitez-vous cuisiner ?
                </div>
            </div>
        </div>

        <div class="ai-suggestions-row" id="ai-suggestions-row">
            <button type="button" class="ai-sugg-pill" onclick="sendSuggestion('Comment cuisiner la dorade ?')">🐟 Recette Dorade braisée</button>
            <button type="button" class="ai-sugg-pill" onclick="sendSuggestion('Comment utiliser l\'odika ?')">🥜 L'odika, chocolat africain</button>
            <button type="button" class="ai-sugg-pill" onclick="sendSuggestion('Poisson à l\'étouffée en feuille de bananier')">🌿 Poisson à l'étouffée</button>
            <button type="button" class="ai-sugg-pill" onclick="sendSuggestion('Astuces anti-odeur de poisson')">🍋 Astuces anti-odeur</button>
            <button type="button" class="ai-sugg-pill" onclick="sendSuggestion('Comment conserver le poisson ?')">🧊 Conserver le poisson</button>
            <button type="button" class="ai-sugg-pill" onclick="sendSuggestion('Idées d\'accompagnements')">🍌 Accompagnements</button>
        </div>

        <form class="ai-input-footer" onsubmit="event.preventDefault(); submitAIMessage();">
            <button type="button" id="btn-ai-mic" class="ai-btn-mic" onclick="toggleVoiceRecognition()" title="Parler au micro">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"></path><path d="M19 10v2a7 7 0 0 1-14 0v-2"></path><line x1="12" y1="19" x2="12" y2="23"></line><line x1="8" y1="23" x2="16" y2="23"></line></svg>
            </button>
            <input type="text" id="ai-user-input" class="ai-user-input" placeholder="Ex. comment cuisiner le mérou ?" autocomplete="off">
            <button type="submit" class="ai-btn-send" title="Envoyer">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </button>
        </form>
    </div>
</div>

{{-- 8. MODAL DE SÉLECTION DU QUARTIER --}}
<div id="quartier-modal">
    <div class="modal-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
            <h3 style="margin:0;font-size:1.15rem;font-weight:900;color:var(--be-green-dark);">
                Choisissez votre quartier
            </h3>
            <button type="button" onclick="document.getElementById('quartier-modal').style.display='none'"
                    style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--text-muted);">&times;</button>
        </div>
        <p style="margin:0 0 1rem 0;font-size:0.85rem;color:var(--text-sub);">
            Sélectionnez votre zone de livraison dans le Grand Libreville pour adapter les frais et les tournées.
        </p>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.5rem;max-height:280px;overflow-y:auto;padding-right:0.3rem;">
            @php
                $quartiersList = ['Louis', 'Batterie 4', 'Charbonnages', 'Plein Ciel', 'Nzeng-Ayong', 'Akanda - Angondjé', 'Owendo', 'Mont-Bouët', 'Glass', 'Oloumi', 'Nkembo', 'Cocobeach (Retrait Port)'];
            @endphp
            @foreach($quartiersList as $qNom)
                <button type="button" onclick="selectionnerQuartier('{{ $qNom }}')"
                        style="text-align:left;padding:0.6rem 0.75rem;border-radius:8px;border:1.5px solid var(--border);background:#fff;font-size:0.82rem;font-weight:700;color:var(--text-main);cursor:pointer;transition:all 0.15s;">
                    {{ $qNom }}
                </button>
            @endforeach
        </div>
    </div>
</div>

<script>
function selectionnerQuartier(nom) {
    const labelQ = document.getElementById('label-quartier-nav');
    if (labelQ) {
        labelQ.textContent = nom.length > 14 ? nom.substring(0, 12) + '...' : nom;
    }
    const modalQ = document.getElementById('quartier-modal');
    if (modalQ) {
        modalQ.style.display = 'none';
    }
    
    fetch('{{ route("cocobeach.profil.adresse") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ quartier_saisi: nom, adresse_detail: '' })
    }).catch(function(e) {});
}

/* =========================================================
   LOGIQUE DE L'ASSISTANT IA POISSON COCOBEACH
   ========================================================= */
function openAIAssistant() {
    document.getElementById('ai-assistant-modal').style.display = 'flex';
    document.getElementById('ai-user-input').focus();
}

function closeAIAssistant() {
    document.getElementById('ai-assistant-modal').style.display = 'none';
    if (window.speechSynthesis) window.speechSynthesis.cancel();
}

function sendSuggestion(txt) {
    document.getElementById('ai-user-input').value = txt;
    submitAIMessage();
}

function submitAIMessage() {
    var input = document.getElementById('ai-user-input');
    var txt = input.value.trim();
    if (!txt) return;

    appendAIMessage(txt, 'user');
    input.value = '';

    // Message d'attente
    var waitingId = 'ai-wait-' + Date.now();
    var chatBody = document.getElementById('ai-chat-body');
    var waitEl = document.createElement('div');
    waitEl.id = waitingId;
    waitEl.className = 'ai-msg ai-msg-bot';
    waitEl.innerHTML = '<div class="ai-bot-avatar"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path></svg></div><div class="ai-bubble" style="color:#64748b;font-style:italic;">Je consulte les arrivages et mes données...</div>';
    chatBody.appendChild(waitEl);
    chatBody.scrollTop = chatBody.scrollHeight;

    fetch('{{ route("cocobeach.assistant.ia") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message: txt })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        var w = document.getElementById(waitingId);
        if (w) w.remove();

        var botReply = data.reply || "Je suis à votre service pour vos poissons frais et recettes gabonaises !";
        appendAIMessage(botReply, 'bot');

        // Mettre à jour les suggestions rapides
        if (data.quick_replies && data.quick_replies.length > 0) {
            var suggRow = document.getElementById('ai-suggestions-row');
            suggRow.innerHTML = '';
            data.quick_replies.forEach(function(s) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ai-sugg-pill';
                btn.textContent = s;
                btn.onclick = function() { sendSuggestion(s); };
                suggRow.appendChild(btn);
            });
        }

        // Lecture à voix haute si activée
        if (document.getElementById('ai-voice-switch').checked && window.speechSynthesis) {
            window.speechSynthesis.cancel();
            var cleanText = botReply.replace(/[*_#•\[\]()]/g, ' ');
            var utter = new SpeechSynthesisUtterance(cleanText);
            utter.lang = document.getElementById('ai-lang-select').value || 'fr-FR';
            window.speechSynthesis.speak(utter);
        }
    })
    .catch(function(err) {
        var w = document.getElementById(waitingId);
        if (w) w.remove();
        appendAIMessage("Désolé, une petite coupure réseau est survenue. Veuillez réessayer !", 'bot');
    });
}

function appendAIMessage(content, role) {
    var chatBody = document.getElementById('ai-chat-body');
    var msgEl = document.createElement('div');
    msgEl.className = 'ai-msg ' + (role === 'user' ? 'ai-msg-user' : 'ai-msg-bot');

    var formatted = content
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        .replace(/\n/g, '<br>');

    if (role === 'bot') {
        msgEl.innerHTML = '<div class="ai-bot-avatar"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg></div><div class="ai-bubble">' + formatted + '</div>';
    } else {
        msgEl.innerHTML = '<div class="ai-bubble">' + formatted + '</div>';
    }

    chatBody.appendChild(msgEl);
    chatBody.scrollTop = chatBody.scrollHeight;
}

/* RECONNAISSANCE VOCALE (MICROPHONE) */
var recognition = null;
var isRecording = false;

if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
    var SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
    recognition = new SpeechRec();
    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'fr-FR';

    recognition.onresult = function(event) {
        var transcript = event.results[0][0].transcript;
        document.getElementById('ai-user-input').value = transcript;
        stopVoiceRecognition();
        submitAIMessage();
    };

    recognition.onerror = function() {
        stopVoiceRecognition();
    };

    recognition.onend = function() {
        stopVoiceRecognition();
    };
}

function toggleVoiceRecognition() {
    if (!recognition) {
        alert("La reconnaissance vocale n'est pas supportée par votre navigateur. Vous pouvez saisir votre message par écrit.");
        return;
    }

    if (isRecording) {
        recognition.stop();
        stopVoiceRecognition();
    } else {
        try {
            recognition.lang = document.getElementById('ai-lang-select').value || 'fr-FR';
            recognition.start();
            isRecording = true;
            document.getElementById('btn-ai-mic').classList.add('recording');
        } catch(e) {}
    }
}

function stopVoiceRecognition() {
    isRecording = false;
    var btn = document.getElementById('btn-ai-mic');
    if (btn) btn.classList.remove('recording');
}

/* ========================================================
   AJOUT FLUIDE AU PANIER SANS QUITTER LA PAGE
   ======================================================== */
document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || !form.action || form.action.indexOf('/mon-panier') === -1 || (form.method && form.method.toUpperCase() !== 'POST')) {
        return;
    }
    // Ne pas intercepter sur la page panier elle-même (mise à jour directe du tableau panier)
    if (form.closest('.cart-main-grid') || form.closest('.cart-item-card') || form.closest('#cart-table-wrapper')) {
        return;
    }

    e.preventDefault();
    var btn = form.querySelector('button[type="submit"]');
    var originalHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span style="display:inline-flex;align-items:center;gap:4px;">⏳ Ajout...</span>';
    }

    var formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(function(res) {
        if (!res.ok) throw new Error('Erreur HTTP ' + res.status);
        return res.json();
    })
    .then(function(data) {
        if (btn) {
            btn.innerHTML = '<span>✓ Ajouté !</span>';
            btn.style.backgroundColor = '#059669';
            btn.style.borderColor = '#059669';
            btn.style.color = '#ffffff';
            setTimeout(function() {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
                btn.style.backgroundColor = '';
                btn.style.borderColor = '';
                btn.style.color = '';
            }, 1600);
        }

        // Mettre à jour la barre flottante panier
        var floatBar = document.getElementById('floating-cart-bar');
        var floatCountNum = document.getElementById('floating-cart-count-num');
        var floatCountLabel = document.getElementById('floating-cart-count-label');
        var floatTotalLabel = document.getElementById('floating-cart-total-label');
        var bottomBadge = document.getElementById('bottom-cart-badge');

        if (data.count > 0) {
            if (floatBar) floatBar.style.display = 'flex';
            if (floatCountNum) floatCountNum.textContent = data.count;
            if (floatCountLabel) floatCountLabel.textContent = data.count + (data.count > 1 ? ' articles' : ' article');
            if (floatTotalLabel) floatTotalLabel.textContent = data.subtotal_formatted || (data.subtotal + ' FCFA');
            if (bottomBadge) {
                bottomBadge.textContent = data.count;
                bottomBadge.style.display = 'flex';
            }
        }

        // Notification toast en haut d'écran
        showToastNotification(data.message || 'Article ajouté à votre panier !');
    })
    .catch(function(err) {
        if (btn) {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        }
        form.submit();
    });
});

function showToastNotification(msg) {
    var toast = document.getElementById('cb-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'cb-toast';
        toast.style.cssText = 'position:fixed;top:18px;left:50%;transform:translateX(-50%);background:#044e3b;color:#ffffff;padding:0.75rem 1.4rem;border-radius:999px;font-weight:700;font-size:0.88rem;box-shadow:0 12px 30px rgba(0,0,0,0.3);z-index:9999;transition:all 0.3s cubic-bezier(0.16,1,0.3,1);opacity:0;pointer-events:none;display:flex;align-items:center;gap:8px;border:1px solid rgba(255,255,255,0.2);';
        document.body.appendChild(toast);
    }
    toast.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> ' + msg;
    toast.style.opacity = '1';
    toast.style.top = '28px';
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.top = '10px';
    }, 2800);
}
</script>

</body>
</html>