@extends('cocobeach::layout')

@section('content')
<style>
    /* =========================================================
       FORMULAIRE D'INSCRIPTION (IMAGES 10 & 11 STYLE BEAGRISHOP)
       ========================================================= */
    .auth-card-wrap {
        max-width: 480px;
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
        font-weight: 900;
        color: var(--text-main);
        letter-spacing: -0.02em;
    }
    .auth-brand-slogan {
        font-size: 0.72rem;
        font-weight: 800;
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
        margin-bottom: 1.25rem;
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

    /* Rôles en pastilles (Images 10 & 11) */
    .role-pills-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }
    .role-pill-option {
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 0.6rem 0.75rem;
        font-size: 0.82rem;
        font-weight: 800;
        color: var(--text-main);
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        cursor: pointer;
        transition: all 0.15s;
    }
    .role-pill-option.active {
        border-color: var(--be-green);
        background: #ecfdf5;
        color: var(--be-green-dark);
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
        margin-bottom: 1rem;
    }
    .form-group-field label {
        display: block;
        font-size: 0.8rem;
        font-weight: 800;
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
        line-height: 1.4;
    }

    .checkbox-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 0.9rem;
        margin-bottom: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .checkbox-box label {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-main);
        cursor: pointer;
    }

    .btn-auth-submit {
        width: 100%;
        height: 48px;
        background: #009e60;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 900;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(0, 158, 96, 0.35);
        transition: background 0.15s, transform 0.15s;
        margin-top: 0.5rem;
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
                PC
            </div>
            <div class="auth-brand-title">Poisson Cocobeach</div>
            <div class="auth-brand-slogan">DU DÉBARCADÈRE À L'ASSIETTE</div>
        </div>

        {{-- ONGLETS TOGGLE --}}
        <div class="auth-toggle-tabs">
            <a href="{{ route('cocobeach.login') }}" class="auth-toggle-tab">
                Se connecter
            </a>
            <a href="{{ route('cocobeach.register') }}" class="auth-toggle-tab active">
                Créer un compte
            </a>
        </div>

        {{-- FORMULAIRE CRÉATION COMPTE --}}
        <form method="POST" action="{{ route('cocobeach.register.post') }}">
            @csrf

            {{-- SÉLECTEUR DE RÔLE (IMAGES 10 & 11 STYLE) --}}
            <div class="role-pills-grid">
                <div class="role-pill-option active" onclick="selectRole(this, 'Client')">
                    Client
                </div>
                <div class="role-pill-option" onclick="selectRole(this, 'Restaurateur')">
                    Vendeur / Resto
                </div>
                <div class="role-pill-option" onclick="selectRole(this, 'Livreur')">
                    Livreur
                </div>
                <div class="role-pill-option" onclick="selectRole(this, 'Port')">
                    Point Débarcadère
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div class="form-group-field">
                    <label>Prénom</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" class="input-text-std" placeholder="Amina" required>
                </div>
                <div class="form-group-field">
                    <label>Nom</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="input-text-std" placeholder="Ondo" required>
                </div>
            </div>

            <div class="form-group-field">
                <label>Numéro de téléphone</label>
                <div class="phone-group-row">
                    <div class="country-code-pill">
                        <span>🇬🇦</span>
                        <span>+241</span>
                    </div>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="phone-input-field" placeholder="077 12 34 56" required>
                </div>
                <div class="input-helper-text">
                    9 chiffres : 074 / 076 / 077 (Airtel) ou 060 / 062 / 065 / 066 (Moov).
                </div>
            </div>

            <div class="form-group-field">
                <label>Adresse e-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" class="input-text-std" placeholder="nom@exemple.ga" required>
            </div>

            <div class="form-group-field">
                <label>Quartier de livraison</label>
                <input type="text" name="quartier_saisi" list="quartiers-datalist" value="{{ old('quartier_saisi') }}"
                       class="input-text-std" placeholder="Ex: Charbonnages, Louis, Plein Ciel, Akanda..." required>
                <datalist id="quartiers-datalist">
                    @foreach($quartiers as $q)
                        <option value="{{ $q->nom }}">
                    @endforeach
                </datalist>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div class="form-group-field">
                    <label>Mot de passe</label>
                    <input type="password" name="password" class="input-text-std" placeholder="8 car. min." required>
                </div>
                <div class="form-group-field">
                    <label>Confirmation</label>
                    <input type="password" name="password_confirmation" class="input-text-std" placeholder="Répéter" required>
                </div>
            </div>

            {{-- CASES À COCHER PRO & CGU (IMAGES 10 & 11) --}}
            <div class="checkbox-box">
                <label for="check-pro">J'achète pour mon commerce / restaurant (Poisson Cocobeach Pro)</label>
                <input type="checkbox" id="check-pro" name="is_pro" value="1">
            </div>

            <div class="checkbox-box">
                <label for="check-cgu">J'accepte les CGU, les CGV et la politique de confidentialité.</label>
                <input type="checkbox" id="check-cgu" name="cgu" value="1" required checked>
            </div>

            <button type="submit" class="btn-auth-submit">
                Créer mon compte
            </button>
        </form>

        <div style="text-align:center;margin-top:1.25rem;font-size:0.82rem;color:var(--text-sub);">
            Déjà inscrit ?
            <a href="{{ route('cocobeach.login') }}" style="color:var(--be-green);font-weight:800;">
                Se connecter &rarr;
            </a>
        </div>
    </div>
</div>

<script>
function selectRole(el, role) {
    document.querySelectorAll('.role-pill-option').forEach(function(p) {
        p.classList.remove('active');
    });
    el.classList.add('active');
}
</script>
@endsection
