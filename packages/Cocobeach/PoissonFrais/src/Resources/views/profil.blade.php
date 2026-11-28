@extends('cocobeach::layout')

@section('content')
<style>
    /* =========================================================
       PAGE PROFIL CLIENT (IMAGES 13, 14, 15 STYLE BEAGRISHOP)
       ========================================================= */
    .profile-wrap {
        max-width: 860px;
        margin: 1.5rem auto 3rem auto;
        padding: 0 1rem;
    }

    /* En-tête profil vert émeraude */
    .profile-head-card {
        background: linear-gradient(135deg, #044e3b 0%, #065f46 100%);
        border-radius: 20px;
        padding: 1.75rem;
        color: #ffffff;
        box-shadow: 0 8px 24px rgba(4,78,59,0.18);
        margin-bottom: 1.5rem;
    }
    .profile-user-row {
        display: flex;
        align-items: center;
        gap: 1.15rem;
        margin-bottom: 1.5rem;
    }
    .profile-avatar-circle {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 900;
        color: #ffffff;
        flex-shrink: 0;
    }
    .profile-user-info h1 {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 900;
    }
    .profile-user-phone {
        font-size: 0.88rem;
        color: #a7f3d0;
        margin-top: 0.15rem;
        font-weight: 600;
    }
    .profile-tags-row {
        display: flex;
        gap: 0.4rem;
        margin-top: 0.4rem;
    }
    .tag-badge {
        font-size: 0.68rem;
        font-weight: 800;
        padding: 0.15rem 0.55rem;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .tag-client { background: rgba(255,255,255,0.22); color: #fff; }
    .tag-status { background: #009e60; color: #fff; }

    /* 3 KPI Profil (Commandes, Points, Série) */
    .profile-kpi-bar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        background: rgba(0, 0, 0, 0.15);
        border-radius: 14px;
        padding: 0.85rem 0;
        border: 1px solid rgba(255, 255, 255, 0.12);
        text-align: center;
    }
    .profile-kpi-box {
        border-right: 1px solid rgba(255, 255, 255, 0.12);
    }
    .profile-kpi-box:last-child {
        border-right: none;
    }
    .profile-kpi-label {
        font-size: 0.72rem;
        font-weight: 800;
        color: #a7f3d0;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .profile-kpi-val {
        font-size: 1.35rem;
        font-weight: 900;
        color: #fcd116;
        margin-top: 0.1rem;
    }

    /* Grille 6 raccourcis d'action (Image 14) */
    .profile-actions-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.85rem;
        margin-bottom: 1.5rem;
    }
    @media (max-width: 640px) {
        .profile-actions-grid { grid-template-columns: 1fr 1fr; }
    }
    .profile-action-card {
        background: #ffffff;
        border: 1.5px solid var(--border);
        border-radius: 16px;
        padding: 1.15rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-align: center;
        cursor: pointer;
        transition: transform 0.15s, border-color 0.15s;
    }
    .profile-action-card:hover {
        transform: translateY(-2px);
        border-color: var(--be-green);
    }
    .action-icon-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #ecfdf5;
        color: var(--be-green);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .action-card-label {
        font-size: 0.84rem;
        font-weight: 800;
        color: var(--text-main);
    }

    /* Boîte Adresse par défaut (Image 15) */
    .delivery-preset-card {
        background: #ffffff;
        border: 1.5px solid var(--border);
        border-radius: 18px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .delivery-preset-head {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.15rem;
    }
    .delivery-preset-icon {
        width: 40px;
        height: 40px;
        background: #ecfdf5;
        color: var(--be-green);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .delivery-preset-head h3 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 900;
        color: var(--text-main);
    }
    .delivery-preset-head p {
        margin: 0;
        font-size: 0.78rem;
        color: var(--text-sub);
    }
    .form-preset-row {
        margin-bottom: 0.85rem;
    }
    .form-preset-row label {
        display: block;
        font-size: 0.8rem;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 0.35rem;
    }
    .form-preset-row input, .form-preset-row select {
        width: 100%;
        height: 42px;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        padding: 0 0.75rem;
        font-size: 0.88rem;
        background: #ffffff;
        outline: none;
    }
    .form-preset-row input:focus, .form-preset-row select:focus {
        border-color: var(--be-green);
    }
    .btn-save-preset {
        background: var(--be-green);
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 800;
        padding: 0.7rem 1.4rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.15s;
    }
    .btn-save-preset:hover {
        background: var(--be-green-dark);
    }
</style>

<div class="profile-wrap">
    {{-- 1. EN-TÊTE DU PROFIL (IMAGE 13 STYLE) --}}
    <div class="profile-head-card">
        <div class="profile-user-row">
            <div class="profile-avatar-circle">
                {{ strtoupper(substr($customer->first_name ?: 'C', 0, 1)) }}
            </div>
            <div class="profile-user-info">
                <h1>{{ $customer->first_name }} {{ $customer->last_name }}</h1>
                <div class="profile-user-phone">
                    +241 {{ $customer->phone ?: 'Non renseigné' }}
                </div>
                <div class="profile-tags-row">
                    <span class="tag-badge tag-client">Client</span>
                    <span class="tag-badge tag-status">{{ $commandesCount > 3 ? 'Habitué' : 'Nouveau client' }}</span>
                </div>
            </div>
        </div>

        {{-- KPI DU COMPTE --}}
        <div class="profile-kpi-bar">
            <div class="profile-kpi-box">
                <div class="profile-kpi-label">Commandes</div>
                <div class="profile-kpi-val">{{ $commandesCount }}</div>
            </div>
            <div class="profile-kpi-box">
                <div class="profile-kpi-label">Points Cocobeach</div>
                <div class="profile-kpi-val">{{ $pointsFidelite }}</div>
            </div>
            <div class="profile-kpi-box">
                <div class="profile-kpi-label">Série Active</div>
                <div class="profile-kpi-val">{{ $commandesCount > 0 ? '1 sem.' : '0 sem.' }}</div>
            </div>
        </div>
    </div>

    {{-- 2. GRILLE 6 RACCOURCIS D'ACTION (IMAGE 14 STYLE) --}}
    <div class="profile-actions-grid">
        <a href="{{ route('cocobeach.mes-commandes') }}" class="profile-action-card">
            <div class="action-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
            </div>
            <div class="action-card-label">Mes commandes</div>
        </a>

        <div class="profile-action-card" onclick="document.getElementById('quartier-modal').style.display='flex'">
            <div class="action-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
            </div>
            <div class="action-card-label">Ma position</div>
        </div>

        @php
            $waHelpMsg = rawurlencode("Bonjour Poisson Cocobeach ! J'ai une question concernant mon compte client ou une livraison.");
        @endphp
        <a href="https://wa.me/24177806656?text={{ $waHelpMsg }}" target="_blank" class="profile-action-card">
            <div class="action-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                </svg>
            </div>
            <div class="action-card-label">Aide WhatsApp</div>
        </a>

        <a href="{{ route('cocobeach.peche-du-jour') }}" class="profile-action-card">
            <div class="action-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </div>
            <div class="action-card-label">Favoris</div>
        </a>

        <a href="{{ route('cocobeach.admin.index') }}" class="profile-action-card">
            <div class="action-icon-circle">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
            </div>
            <div class="action-card-label">Gérance Port</div>
        </a>

        <form method="POST" action="{{ route('cocobeach.logout') }}" style="display:contents;">
            @csrf
            <button type="submit" class="profile-action-card" style="width:100%;background:#fef2f2;border-color:#fecaca;">
                <div class="action-icon-circle" style="background:#fee2e2;color:#dc2626;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </div>
                <div class="action-card-label" style="color:#dc2626;">Déconnexion</div>
            </button>
        </form>
    </div>

    {{-- 3. ADRESSE DE LIVRAISON PAR DÉFAUT (IMAGE 15 STYLE) --}}
    <div class="delivery-preset-card">
        <div class="delivery-preset-head">
            <div class="delivery-preset-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
            </div>
            <div>
                <h3>Adresse de livraison par défaut</h3>
                <p>Proposée d'office à chaque commande : le livreur y est guidé dans Grand Libreville.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('cocobeach.profil.adresse') }}">
            @csrf
            <div class="form-preset-row">
                <label>Quartier de livraison</label>
                <input type="text" name="quartier_saisi" list="preset-quartiers-list"
                       value="{{ session('cb_default_quartier', $derniereLivraison?->quartier_saisi ?? $derniereLivraison?->quartier?->nom ?? '') }}"
                       placeholder="Ex: Charbonnages, Louis, Plein Ciel, Angondjé..." required>
                <datalist id="preset-quartiers-list">
                    @foreach($quartiers as $q)
                        <option value="{{ $q->nom }}">
                    @endforeach
                </datalist>
            </div>

            <div class="form-preset-row">
                <label>Repère précis pour le livreur</label>
                <input type="text" name="adresse_detail"
                       value="{{ session('cb_default_repere', $derniereLivraison?->adresse_detail ?? '') }}"
                       placeholder="Ex: Portail bleu face à la pharmacie, carrefour Gigi...">
            </div>

            <button type="submit" class="btn-save-preset">
                Enregistrer mon adresse
            </button>
        </form>
    </div>

    {{-- 4. PARAMÈTRES & COMPTE (IMAGES UTILISATEUR) --}}
    <div style="background:#ffffff;border:1.5px solid #e2e8f0;border-radius:18px;padding:1.5rem;margin-bottom:1.5rem;box-shadow:0 2px 8px rgba(15,23,42,0.03);">
        <h3 style="margin:0 0 1.25rem 0;font-size:1.1rem;font-weight:900;color:#0f172a;">Paramètres &amp; compte</h3>

        {{-- Alertes sur ce téléphone --}}
        <div style="padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;margin-bottom:1.25rem;">
            <div style="display:flex;align-items:center;gap:0.5rem;font-weight:800;font-size:0.92rem;color:#0f172a;margin-bottom:0.25rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                <span>Alertes sur ce téléphone</span>
            </div>
            <p style="font-size:0.78rem;color:#64748b;margin:0 0 0.75rem 0;line-height:1.45;">
                Soyez prévenu quand un livreur prend votre commande et quand il arrive. Gratuit, sans passer par WhatsApp.
            </p>
            <button type="button" onclick="activerNotifications()" style="width:100%;background:#ffffff;border:1.5px solid #009e60;color:#009e60;padding:0.65rem 1rem;border-radius:12px;font-size:0.85rem;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:0.5rem;">
                <span>🔔 Être prévenu quand mon livreur arrive</span>
            </button>
        </div>

        {{-- Sons et vibrations --}}
        <div style="padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;margin-bottom:1.25rem;">
            <div style="display:flex;align-items:center;gap:0.5rem;font-weight:800;font-size:0.92rem;color:#0f172a;margin-bottom:0.25rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>
                <span>Sons et vibrations</span>
            </div>
            <p style="font-size:0.78rem;color:#64748b;margin:0 0 0.85rem 0;line-height:1.45;">
                Petits sons discrets et légère vibration quand vous ajoutez au panier ou validez une commande. Aucun fichier téléchargé : zéro data.
            </p>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.65rem;">
                <span style="font-size:0.85rem;font-weight:700;color:#0f172a;">Sons</span>
                <input type="checkbox" checked style="accent-color:#009e60;width:18px;height:18px;">
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:0.85rem;font-weight:700;color:#0f172a;">Vibrations</span>
                <input type="checkbox" checked style="accent-color:#009e60;width:18px;height:18px;">
            </div>
        </div>

        {{-- Devise d'affichage --}}
        <div style="padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;margin-bottom:1.25rem;">
            <div style="display:flex;align-items:center;gap:0.5rem;font-weight:800;font-size:0.92rem;color:#0f172a;margin-bottom:0.25rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                <span>Devise d'affichage</span>
            </div>
            <p style="font-size:0.78rem;color:#64748b;margin:0 0 0.65rem 0;">
                Les prix restent payés en F CFA ; l'équivalent dans votre devise s'affiche à titre indicatif.
            </p>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:0.82rem;font-weight:700;color:#475569;">Afficher aussi les prix en</span>
                <select style="border:1.5px solid #cbd5e1;border-radius:8px;padding:0.35rem 0.65rem;font-size:0.82rem;font-weight:700;background:#fff;">
                    <option value="XAF" selected>F CFA seulement</option>
                    <option value="EUR">Euro (€)</option>
                    <option value="USD">Dollar ($)</option>
                </select>
            </div>
        </div>

        {{-- Assistance WhatsApp --}}
        <div style="padding-bottom:1.25rem;border-bottom:1px solid #f1f5f9;margin-bottom:1.25rem;">
            <a href="https://wa.me/24177806656" target="_blank" style="display:flex;justify-content:space-between;align-items:center;text-decoration:none;">
                <div style="display:flex;align-items:center;gap:0.5rem;font-weight:800;font-size:0.92rem;color:#0f172a;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    <span>Assistance WhatsApp</span>
                </div>
                <span style="color:#94a3b8;font-size:1.1rem;font-weight:900;">&rsaquo;</span>
            </a>
        </div>

        {{-- Recommander Poisson Cocobeach --}}
        <div>
            <div style="display:flex;align-items:center;gap:0.5rem;font-weight:800;font-size:0.92rem;color:#0f172a;margin-bottom:0.75rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#009e60" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span>Recommander Poisson Cocobeach</span>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <button type="button" onclick="navigator.clipboard.writeText(window.location.origin); alert('Lien copié dans le presse-papiers !');" style="background:#ffffff;border:1.5px solid #cbd5e1;padding:0.65rem;border-radius:12px;font-size:0.8rem;font-weight:800;color:#0f172a;cursor:pointer;">
                    📦 Recommander Poisson Cocobeach
                </button>
                <a href="https://wa.me/?text={{ rawurlencode('Commande ton poisson frais directement aux pêcheurs de Cocobeach : ' . url('/')) }}" target="_blank" style="background:#f1f5f9;border:1.5px solid #cbd5e1;padding:0.65rem;border-radius:12px;font-size:0.8rem;font-weight:800;color:#0f172a;text-align:center;text-decoration:none;">
                    💬 WhatsApp
                </a>
            </div>
        </div>
    </div>

    {{-- 5. DEVENIR PARTENAIRE (IMAGES UTILISATEUR) --}}
    <div style="margin-bottom:2rem;">
        <h3 style="margin:0 0 0.85rem 0;font-size:1.1rem;font-weight:900;color:#0f172a;">Devenir partenaire</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;margin-bottom:0.75rem;">
            <a href="{{ route('cocobeach.register') }}?role=vendeur" style="background:#ffffff;border:1.5px solid #cbd5e1;border-radius:14px;padding:0.85rem 1rem;font-size:0.85rem;font-weight:800;color:#0f172a;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:0.45rem;">
                <span>🐟 Vendeur / Pêcheur</span>
            </a>
            <a href="{{ route('cocobeach.register') }}?role=livreur" style="background:#ffffff;border:1.5px solid #cbd5e1;border-radius:14px;padding:0.85rem 1rem;font-size:0.85rem;font-weight:800;color:#0f172a;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:0.45rem;">
                <span>🛵 Livreur</span>
            </a>
        </div>
        <a href="{{ route('cocobeach.register') }}?role=relais" style="display:block;background:#ffffff;border:1.5px solid #cbd5e1;border-radius:14px;padding:0.85rem 1rem;font-size:0.85rem;font-weight:800;color:#0f172a;text-decoration:none;text-align:center;">
            <span>🏬 Point Relais &mdash; gardez les caisses sous glace de vos voisins</span>
        </a>
    </div>
</div>

<script>
function activerNotifications() {
    if (!('Notification' in window)) {
        alert("Les notifications ne sont pas supportées par ce navigateur.");
        return;
    }
    Notification.requestPermission().then(function(perm) {
        if (perm === 'granted') {
            alert("Parfait ! Vous recevrez une alerte en direct quand votre livreur sera en route.");
        } else {
            alert("Autorisation non accordée.");
        }
    });
}
</script>
@endsection
