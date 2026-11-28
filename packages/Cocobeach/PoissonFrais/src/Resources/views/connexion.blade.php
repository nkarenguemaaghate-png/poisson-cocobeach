@extends('cocobeach::layout')

@section('content')
<style>
    /* =========================================================
       FORMULAIRE DE CONNEXION (IMAGES 9, 10, 11 STYLE BEAGRISHOP)
       ========================================================= */
    .auth-card-wrap {
        max-width: 460px;
        margin: 2rem auto 3rem auto;
        padding: 0 1rem;
    }
    .auth-main-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 24px;
        padding: 2rem 1.75rem;
        box-shadow: 0 10px 30px rgba(6, 95, 70, 0.08);
    }
    .auth-brand-logo {
        text-align: center;
        margin-bottom: 1.25rem;
    }
    .auth-logo-badge {
        width: 48px;
        height: 48px;
        background: #044e3b;
        color: #ffffff;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        box-shadow: 0 4px 12px rgba(4,78,59,0.25);
    }
    .auth-brand-title {
        font-size: 1.35rem;
        font-weight: 600;
        color: var(--text-main);
        letter-spacing: -0.02em;
    }
    .auth-brand-slogan {
        font-size: 0.72rem;
        font-weight: 550;
        color: var(--be-green);
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-top: 0.15rem;
    }

    /* Boutons onglets Se connecter / Créer un compte */
    .auth-toggle-tabs {
        display: flex;
        background: #f1f5f9;
        padding: 0.35rem;
        border-radius: 999px;
        margin-bottom: 1.5rem;
    }
    .auth-toggle-tab {
        flex: 1;
        text-align: center;
        padding: 0.55rem;
        font-size: 0.85rem;
        font-weight: 800;
        border-radius: 999px;
        color: var(--text-sub);
        text-decoration: none;
        transition: all 0.15s;
    }
    .auth-toggle-tab.active {
        background: #ffffff;
        color: var(--be-green-dark);
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }

    /* Séparateur 'ou' */
    .sep-line {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin: 1.25rem 0;
        color: var(--text-muted);
        font-size: 0.78rem;
        font-weight: 700;
    }
    .sep-line::before, .sep-line::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    /* Groupe téléphone Gabon */
    .phone-group-row {
        display: flex;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
    }
    .country-code-pill {
        background: #f8fafc;
        border-right: 1.5px solid #cbd5e1;
        padding: 0 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.85rem;
        font-weight: 800;
        color: var(--text-main);
    }
    .phone-input-field {
        flex: 1;
        height: 44px;
        border: none;
        padding: 0 0.85rem;
        font-size: 0.9rem;
        font-weight: 700;
        outline: none;
    }

    .form-group-field {
        margin-bottom: 1.15rem;
    }
    .form-group-field label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 0.35rem;
    }
    .input-text-std {
        width: 100%;
        height: 44px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 0 0.85rem;
        font-size: 0.9rem;
        outline: none;
    }
    .input-text-std:focus {
        border-color: var(--be-green);
    }
    .input-helper-text {
        font-size: 0.72rem;
        color: var(--text-sub);
        margin-top: 0.35rem;
    }

    .btn-auth-submit {
        width: 100%;
        height: 48px;
        background: #009e60;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(0, 158, 96, 0.35);
        transition: background 0.15s, transform 0.15s;
    }
    .btn-auth-submit:hover {
        background: #008552;
        transform: translateY(-1px);
    }
</style>

<div class="auth-card-wrap">
    <div class="auth-main-card">
        {{-- LOGO & SLOGAN --}}
        <div class="auth-brand-logo">
            <div class="auth-logo-badge">
                ⚙️
            </div>
            <div class="auth-brand-title">Espace Gérance &middot; Entreprise</div>
            <div class="auth-brand-slogan">PILOTAGE DES PRIX, PROVISIONS &amp; COMMANDES</div>
        </div>

        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:0.75rem 1rem;margin-bottom:1.25rem;font-size:0.82rem;color:#166534;line-height:1.4;">
            <strong>Accès Direction :</strong> Connectez-vous pour ajuster les prix du jour, publier des arrivages, gérer vos stocks de poissons et valider les paiements.
        </div>

        @if(auth()->guard('customer')->check())
            <div style="background:#ecfdf5;border:1.5px solid #059669;border-radius:14px;padding:1rem;margin-bottom:1.25rem;text-align:center;">
                <div style="font-size:0.85rem;color:#065f46;font-weight:700;margin-bottom:0.5rem;">
                    Session active : <strong>{{ auth()->guard('customer')->user()->first_name }} {{ auth()->guard('customer')->user()->last_name }}</strong>
                </div>
                <a href="{{ route('cocobeach.admin.index') }}" style="display:inline-block;background:#044e3b;color:#ffffff;padding:0.6rem 1.25rem;border-radius:999px;font-weight:800;font-size:0.88rem;text-decoration:none;box-shadow:0 4px 12px rgba(4,78,59,0.25);">
                    🚀 Accéder directement au Tableau de Bord &rarr;
                </a>
            </div>
        @endif

        {{-- FORMULAIRE CONNEXION --}}
        <form method="POST" action="{{ route('cocobeach.login.post') }}" id="formAdminLogin">
            @csrf

            <div class="form-group-field">
                <label>E-mail</label>
                <input type="email" name="email" id="loginEmail" value="{{ old('email', 'nkarenguemaaghate@gmail.com') }}" class="input-text-std"
                       placeholder="nkarenguemaaghate@gmail.com" required autofocus>
                <div class="input-helper-text">
                    E-mail officiel de la gérance de la poissonnerie.
                </div>
            </div>

            <div class="form-group-field">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.35rem;">
                    <label style="margin:0;">Mot de passe</label>
                </div>
                <input type="password" name="password" id="loginPassword" value="2023 Nguema" class="input-text-std" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-auth-submit">
                Accéder au Tableau de Bord Gérance &rarr;
            </button>
        </form>
    </div>
</div>
@endsection
