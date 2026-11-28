@extends('cocobeach::layout')

@section('content')
<style>
    /* =========================================================
       MES COMMANDES (IMAGES 8 & 12 STYLE BEAGRISHOP)
       ========================================================= */
    .orders-wrapper {
        max-width: 960px;
        margin: 1rem auto 3rem auto;
        padding: 0 1rem;
    }
    @media (min-width: 1440px) {
        .orders-wrapper { max-width: 1200px; }
    }
    @media (min-width: 1920px) {
        .orders-wrapper { max-width: 1440px; }
        .orders-header-title { font-size: 1.85rem; }
    }

    /* Bandeau vert supérieur (Image 8 & 12) */
    .orders-green-header {
        background: var(--be-green-dark);
        color: #ffffff;
        border-radius: 18px;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 4px 14px rgba(4,78,59,0.18);
    }
    .orders-header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .btn-back-link {
        color: #a7f3d0;
        font-size: 0.85rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .btn-back-link:hover { color: #ffffff; }
    .orders-header-title {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 900;
        letter-spacing: -0.02em;
    }
    .orders-header-sub {
        font-size: 0.78rem;
        color: #a7f3d0;
        margin-top: 0.1rem;
    }
    .btn-export-pill {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    /* 3 Onglets statut : En cours, Terminées, Annulées */
    .orders-status-tabs {
        display: flex;
        background: #ffffff;
        border: 1.5px solid var(--border);
        border-radius: 14px;
        padding: 0.35rem;
        margin-bottom: 1rem;
    }
    .status-tab-btn {
        flex: 1;
        padding: 0.65rem;
        text-align: center;
        font-size: 0.85rem;
        font-weight: 800;
        border-radius: 10px;
        border: none;
        background: transparent;
        color: var(--text-sub);
        cursor: pointer;
        transition: all 0.15s;
    }
    .status-tab-btn.active {
        background: var(--be-green);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(6,95,70,0.2);
    }

    /* Pastilles filtres de date */
    .date-pills-bar {
        display: flex;
        gap: 0.4rem;
        overflow-x: auto;
        padding-bottom: 0.5rem;
        margin-bottom: 1.25rem;
        scrollbar-width: none;
    }
    .date-pills-bar::-webkit-scrollbar { display: none; }
    .date-pill {
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid var(--border);
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-sub);
        cursor: pointer;
        white-space: nowrap;
    }
    .date-pill.active {
        background: var(--be-green-dark);
        color: #ffffff;
        border-color: var(--be-green-dark);
    }

    /* Carte de commande détaillée */
    .order-box-card {
        background: #ffffff;
        border: 1.5px solid var(--border);
        border-radius: 18px;
        padding: 1.35rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .order-box-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 1rem;
    }

    /* Étapes chronologiques livraison */
    .timeline-steps {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 0.4rem;
        margin: 1rem 0;
    }
    @media (max-width: 650px) {
        .timeline-steps { grid-template-columns: 1fr; }
    }
    .step-pill {
        padding: 0.5rem 0.4rem;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 800;
        text-align: center;
        background: #f1f5f9;
        color: var(--text-muted);
        border: 1px solid var(--border);
    }
    .step-pill.completed {
        background: var(--be-green-light);
        color: var(--be-green-dark);
        border-color: var(--be-green-b);
    }
    .step-pill.active {
        background: var(--be-green);
        color: #ffffff;
        border-color: var(--be-green);
        box-shadow: 0 2px 6px rgba(6,95,70,0.2);
    }

    /* Carte vide (Empty State Image 8 & 12) */
    .empty-orders-box {
        background: #ffffff;
        border: 1.5px dashed var(--border);
        border-radius: 20px;
        padding: 3.5rem 1.5rem;
        text-align: center;
    }
    .empty-icon-circle {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #ecfdf5;
        color: var(--be-green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    .btn-faire-marche {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #009e60;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 800;
        padding: 0.75rem 1.6rem;
        border-radius: 999px;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(0, 158, 96, 0.35);
        margin-top: 1rem;
    }

    /* Barre support bas de page (Image 8 & 12) */
    .support-help-bar {
        background: #ffffff;
        border: 1.5px solid var(--border);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-decoration: none;
        color: inherit;
        margin-top: 1.5rem;
        transition: border-color 0.15s;
    }
    .support-help-bar:hover {
        border-color: var(--be-green);
    }

    .btn-cancel-order {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.2s ease;
    }
    .btn-cancel-order:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);
    }
</style>

<div class="orders-wrapper">
    {{-- 1. BANDEAU VERT SUPÉRIEUR (IMAGES 8 & 12) --}}
    <div class="orders-green-header">
        <div class="orders-header-left">
            <a href="{{ route('shop.home.index') }}" class="btn-back-link">
                &larr; Retour
            </a>
            <div>
                <h1 class="orders-header-title">Mes commandes</h1>
                <div class="orders-header-sub">Suivi en direct, factures et historique</div>
            </div>
        </div>

        <button type="button" class="btn-export-pill" onclick="window.print()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            <span>Imprimer</span>
        </button>
    </div>

    @php
        $cmdsEnCours = $commandes->filter(fn($c) => !in_array($c->statut, ['livrée', 'annulée']));
        $cmdsTerminees = $commandes->filter(fn($c) => $c->statut === 'livrée');
        $cmdsAnnulees = $commandes->filter(fn($c) => $c->statut === 'annulée');
    @endphp

    {{-- BARRE DE RECHERCHE RAPIDE COMMANDE / TÉLÉPHONE --}}
    <form method="GET" action="{{ route('cocobeach.mes-commandes') }}" style="background:#ffffff;border:1.5px solid var(--border);border-radius:14px;padding:0.6rem 0.85rem;margin-bottom:1.15rem;display:flex;align-items:center;gap:0.6rem;box-shadow:0 2px 6px rgba(0,0,0,0.03);">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="telephone" value="{{ request('telephone', request('code')) }}" placeholder="Retrouver mes commandes par N° ou téléphone WhatsApp (ex: 077 12 34 56)..." style="flex:1;border:none;outline:none;font-size:0.88rem;color:var(--text-main);font-weight:600;">
        <button type="submit" style="background:#059669;color:#ffffff;border:none;padding:0.45rem 1rem;border-radius:10px;font-size:0.82rem;font-weight:800;cursor:pointer;">
            Rechercher
        </button>
        @if(request('telephone') || request('code'))
            <a href="{{ route('cocobeach.mes-commandes') }}" style="color:#64748b;font-size:0.8rem;text-decoration:none;padding:0 0.35rem;" title="Effacer la recherche">&times; Réinitialiser</a>
        @endif
    </form>

    {{-- 2. ONGLETS STATUT (IMAGE 8 & 12 STYLE) --}}
    <div class="orders-status-tabs">
        <button type="button" class="status-tab-btn active" id="tab-btn-encours" onclick="showOrderTab('encours')">
            En cours ({{ $cmdsEnCours->count() }})
        </button>
        <button type="button" class="status-tab-btn" id="tab-btn-terminees" onclick="showOrderTab('terminees')">
            Terminées ({{ $cmdsTerminees->count() }})
        </button>
        <button type="button" class="status-tab-btn" id="tab-btn-annulees" onclick="showOrderTab('annulees')">
            Annulées ({{ $cmdsAnnulees->count() }})
        </button>
    </div>

    {{-- 3. FILTRES TEMPORELS (IMAGE 8 & 12 STYLE) --}}
    <div class="date-pills-bar">
        <span class="date-pill active">Tout</span>
        <span class="date-pill">Aujourd'hui</span>
        <span class="date-pill">7 j</span>
        <span class="date-pill">30 j</span>
        <span class="date-pill">3 mois</span>
    </div>

    {{-- 4. CONTENU DES COMMANDES --}}
    <div id="section-encours" class="orders-section-pane">
        @if($cmdsEnCours->count() > 1)
            <div style="background:#ecfdf5;border:1.5px solid #a7f3d0;border-radius:14px;padding:0.85rem 1.15rem;margin-bottom:1.15rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
                <div>
                    <strong style="font-size:0.92rem;color:#065f46;">🛒 Récapitulatif global de vos achats au marché</strong>
                    <div style="font-size:0.78rem;color:#047857;">{{ $cmdsEnCours->count() }} commandes actives &middot; Chaque commande a son étiquette et son QR code dédié</div>
                </div>
                <div style="font-size:1.15rem;font-weight:900;color:#044e3b;">
                    Total : {{ number_format($cmdsEnCours->sum('total'), 0, ',', ' ') }} FCFA
                </div>
            </div>
        @endif

        @forelse($cmdsEnCours as $c)
            @include('cocobeach::partials.order-card', ['c' => $c])
        @empty
            <div class="empty-orders-box">
                <div class="empty-icon-circle">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                </div>
                <h3 style="margin:0 0 0.35rem 0;font-size:1.15rem;font-weight:900;">Aucune commande en cours</h3>
                <p style="margin:0;font-size:0.85rem;color:var(--text-sub);">Dès que vous passez commande, suivez son statut en direct ici.</p>
                <a href="{{ route('cocobeach.peche-du-jour') }}" class="btn-faire-marche">
                    Faire mon marché &rarr;
                </a>
            </div>
        @endforelse
    </div>

    <div id="section-terminees" class="orders-section-pane" style="display:none;">
        @forelse($cmdsTerminees as $c)
            @include('cocobeach::partials.order-card', ['c' => $c])
        @empty
            <div class="empty-orders-box">
                <p style="margin:0;color:var(--text-sub);font-weight:700;">Aucune commande terminée pour l'instant.</p>
            </div>
        @endforelse
    </div>

    <div id="section-annulees" class="orders-section-pane" style="display:none;">
        @forelse($cmdsAnnulees as $c)
            @include('cocobeach::partials.order-card', ['c' => $c])
        @empty
            <div class="empty-orders-box">
                <p style="margin:0;color:var(--text-sub);font-weight:700;">Aucune commande annulée.</p>
            </div>
        @endforelse
    </div>

    {{-- 5. BARRE SUPPORT WHATSAPP (BAS IMAGE 8 & 12) --}}
    @php
        $waSupport = rawurlencode("Bonjour ! J'ai une question concernant le suivi de ma commande de poisson frais Cocobeach.");
    @endphp
    <a href="https://wa.me/24177806656?text={{ $waSupport }}" target="_blank" class="support-help-bar">
        <div style="display:flex;align-items:center;gap:0.75rem;">
            <div style="width:36px;height:36px;border-radius:50%;background:#ecfdf5;color:var(--be-green);display:flex;align-items:center;justify-content:center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                    <line x1="12" y1="17" x2="12.01" y2="17"></line>
                </svg>
            </div>
            <div>
                <strong style="font-size:0.88rem;color:var(--text-main);display:block;">Un souci avec une commande ?</strong>
                <span style="font-size:0.78rem;color:var(--text-sub);">Centre d'aide et support immédiat sur WhatsApp</span>
            </div>
        </div>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    </a>
</div>

<script>
function showOrderTab(tab) {
    document.getElementById('section-encours').style.display = (tab === 'encours' ? 'block' : 'none');
    document.getElementById('section-terminees').style.display = (tab === 'terminees' ? 'block' : 'none');
    document.getElementById('section-annulees').style.display = (tab === 'annulees' ? 'block' : 'none');

    document.getElementById('tab-btn-encours').classList.toggle('active', tab === 'encours');
    document.getElementById('tab-btn-terminees').classList.toggle('active', tab === 'terminees');
    document.getElementById('tab-btn-annulees').classList.toggle('active', tab === 'annulees');
}
</script>
@endsection
