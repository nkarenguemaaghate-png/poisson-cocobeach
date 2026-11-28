@extends('cocobeach::layout')

@section('content')
<style>
    .welcome-page-container {
        max-width: 520px;
        margin: 2rem auto;
        padding: 0 1rem;
        min-height: 88vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    @media (max-width: 640px) {
        .welcome-page-container {
            margin: 1rem auto;
            min-height: 92vh;
            padding: 0 0.75rem;
        }
        .welcome-card-box {
            padding: 1.25rem 1rem;
            border-radius: 20px;
        }
    }
    @media (min-width: 1920px) {
        .welcome-page-container {
            max-width: 680px;
        }
        .slide-media-box {
            height: 340px !important;
        }
    }
    .welcome-card-box {
        background: #ffffff;
        border-radius: 24px;
        padding: 1.5rem;
        box-shadow: 0 20px 50px rgba(6, 95, 70, 0.08);
        border: 1.5px solid #e2e8f0;
    }
    .welcome-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }
    .welcome-brand-mark {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 900;
        font-size: 1.1rem;
        color: var(--be-green-dark);
    }
    .welcome-skip-link {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--text-sub);
        text-decoration: none;
        padding: 0.35rem 0.85rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        transition: all 0.15s;
    }
    .welcome-skip-link:hover {
        background: #e2e8f0;
        color: var(--be-green-dark);
    }
    .slide-media-box {
        width: 100%;
        height: 240px;
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        background: #044e3b;
    }
    .slide-media-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    /* Défilement / Carrousel automatique des photos */
    .media-carousel {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }
    .media-carousel .carousel-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 0.85s cubic-bezier(0.4, 0, 0.2, 1), transform 4.5s ease-out;
        transform: scale(1.05);
    }
    .media-carousel .carousel-img.active {
        opacity: 1;
        transform: scale(1);
    }
    .media-carousel-dots {
        position: absolute;
        top: 0.85rem;
        right: 0.85rem;
        display: flex;
        gap: 0.35rem;
        z-index: 20;
        background: rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(4px);
        padding: 0.25rem 0.5rem;
        border-radius: 999px;
    }
    .media-carousel-dots .m-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.55);
        transition: all 0.25s ease;
    }
    .media-carousel-dots .m-dot.active {
        width: 16px;
        border-radius: 999px;
        background: #10b981;
    }
    .pill-floating-top {
        position: absolute;
        top: 0.85rem;
        left: 0.85rem;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        color: var(--be-green-dark);
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        box-shadow: 0 2px 6px rgba(0,0,0,0.12);
    }
    .pill-floating-bottom {
        position: absolute;
        bottom: 0.85rem;
        left: 0.85rem;
        right: 0.85rem;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(8px);
        padding: 0.55rem 0.85rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-main);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .slide-content-text {
        text-align: center;
        margin-top: 1.15rem;
        padding: 0 0.5rem;
    }
    .step-pill-tag {
        display: inline-block;
        background: #e0f2fe;
        color: #0369a1;
        padding: 0.25rem 0.8rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
    }
    .slide-main-title {
        font-size: 1.35rem;
        font-weight: 900;
        color: var(--be-green-deep);
        line-height: 1.25;
        margin: 0 0 0.35rem 0;
    }
    .slide-sub-desc {
        font-size: 0.86rem;
        color: var(--text-sub);
        line-height: 1.45;
        margin: 0;
    }
    .delivery-feature-list {
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        margin-top: 1rem;
        text-align: left;
    }
    .delivery-feature-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.75rem 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .delivery-feature-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #ecfdf5;
        color: var(--be-green);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .slider-stage { overflow: hidden; position: relative; }
    .slide-item { display: none; }
    .slide-item.active { display: block; animation: fadeIn 0.3s ease; }
    .slider-dots {
        display: flex;
        justify-content: center;
        gap: 0.45rem;
        margin: 1.25rem 0;
    }
    .slider-dot {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #cbd5e1;
        cursor: pointer;
        transition: all 0.2s;
    }
    .slider-dot.active {
        background: var(--be-green);
        width: 22px;
    }
    .btn-slide-next {
        width: 100%;
        background: var(--be-green);
        color: #ffffff;
        border: none;
        padding: 0.85rem 1.25rem;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 800;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        transition: background 0.15s, transform 0.15s;
        box-shadow: 0 4px 14px rgba(6, 95, 70, 0.25);
        text-decoration: none;
    }
    .btn-slide-next:hover {
        background: var(--be-green-dark);
        transform: translateY(-1px);
    }
    .slide-footer-link {
        text-align: center;
        margin-top: 1rem;
        font-size: 0.82rem;
        color: var(--text-sub);
    }
    .slide-footer-link a {
        color: var(--be-green);
        font-weight: 800;
        text-decoration: none;
    }
</style>

<div class="welcome-page-container">
    <div class="welcome-card-box">
        <div class="welcome-top-bar">
            <div class="welcome-brand-mark">
                <span style="display:inline-block;width:10px;height:10px;background:#009e60;border-radius:50%;"></span>
                <span>Poisson Cocobeach</span>
            </div>
            <a href="{{ route('shop.home.index') }}" class="welcome-skip-link">
                Accéder à l'accueil &rarr;
            </a>
        </div>

        <div class="slider-stage">
            {{-- SLIDE 1 : FRAÎCHEUR --}}
            <div class="slide-item active" id="b-slide-1">
                <div class="slide-media-box">
                    <div class="media-carousel" data-slide="1">
                        <img src="{{ asset('storage/onboarding/pirogues_oiseaux.jpg') }}?v=2" alt="Pêche fraîche en mer à Cocobeach" class="carousel-img active">
                        <img src="{{ asset('storage/onboarding/pecheurs_filet.jpg') }}?v=2" alt="Pêcheurs artisanaux de Cocobeach avec filet" class="carousel-img">
                        <img src="{{ asset('storage/onboarding/pirogue_estuaire.jpg') }}?v=2" alt="Pirogue sur les eaux de Cocobeach" class="carousel-img">
                    </div>
                    <div class="media-carousel-dots">
                        <span class="m-dot active"></span>
                        <span class="m-dot"></span>
                        <span class="m-dot"></span>
                    </div>
                    <div class="pill-floating-top">
                        <span style="display:inline-block;width:7px;height:7px;background:#059669;border-radius:50%;"></span>
                        100 % PÊCHE GABONAISE
                    </div>
                    <div class="pill-floating-bottom">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#065f46" stroke-width="2.2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                        <div>
                            <strong>Circuit court :</strong> Pirogues &amp; débarcadère en direct
                        </div>
                    </div>
                </div>

                <div class="slide-content-text">
                    <span class="step-pill-tag">Étape 01 &middot; Fraîcheur</span>
                    <h2 class="slide-main-title">
                        Des poissons frais, directement des pêcheurs de Cocobeach
                    </h2>
                    <p class="slide-sub-desc">
                        Pêchés le matin au large de Cocobeach, conservés sous glace pilée et livrés dans le Grand Libreville.
                    </p>
                </div>
            </div>

            {{-- SLIDE 2 : IMPACT LOCAL --}}
            <div class="slide-item" id="b-slide-2">
                <div class="slide-media-box">
                    <div class="media-carousel" data-slide="2">
                        <img src="{{ asset('storage/onboarding/debarcadere_plage.jpg') }}?v=2" alt="Débarcadère et plage de Cocobeach" class="carousel-img active">
                        <img src="{{ asset('storage/onboarding/accostage_port.jpg') }}?v=2" alt="Accostage des pirogues à Cocobeach" class="carousel-img">
                        <img src="{{ asset('storage/onboarding/jeunes_pecheurs.jpg') }}?v=2" alt="Communauté et familles de pêcheurs" class="carousel-img">
                    </div>
                    <div class="media-carousel-dots">
                        <span class="m-dot active"></span>
                        <span class="m-dot"></span>
                        <span class="m-dot"></span>
                    </div>
                    <div class="pill-floating-top">
                        <span style="display:inline-block;width:7px;height:7px;background:#059669;border-radius:50%;"></span>
                        COMMERCE ÉQUITABLE
                    </div>
                    <div class="pill-floating-bottom">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#065f46" stroke-width="2.2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <div>
                            <strong>Économie locale :</strong> Le prix juste, payé aux pêcheurs
                        </div>
                    </div>
                </div>

                <div class="slide-content-text">
                    <span class="step-pill-tag">Étape 02 &middot; Impact Local</span>
                    <h2 class="slide-main-title">
                        Soutenez les pêcheurs et les familles de Cocobeach
                    </h2>
                    <p class="slide-sub-desc">
                        Zéro intermédiaire inutile : les pêcheurs reçoivent leur juste rémunération dès le débarquement.
                    </p>
                </div>
            </div>

            {{-- SLIDE 3 : LIVRAISON & PAIEMENT --}}
            <div class="slide-item" id="b-slide-3">
                <div class="slide-media-box">
                    <img src="{{ asset('storage/onboarding/livreur_moto.jpg') }}?v=3" alt="Livreur express en moto avec caisson isotherme" style="width:100%;height:100%;object-fit:cover;object-position:center 30%;display:block;">
                    <div class="pill-floating-top">
                        <span style="display:inline-block;width:7px;height:7px;background:#059669;border-radius:50%;"></span>
                        LIVRAISON MOTO EXPRESS
                    </div>
                    <div class="pill-floating-bottom">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#065f46" stroke-width="2.2">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                        <div>
                            <strong>Livreur en moto :</strong> Sous glace en 2h à 4h à Libreville
                        </div>
                    </div>
                </div>

                <div class="slide-content-text">
                    <span class="step-pill-tag">Étape 03 &middot; Livraison &amp; Retrait</span>
                    <h2 class="slide-main-title">
                        Livraison rapide sous glace ou retrait au débarcadère
                    </h2>
                    <p class="slide-sub-desc">
                        Faites-vous livrer chez vous dans le Grand Libreville ou récupérez vos caisses au débarcadère de Cocobeach.
                    </p>
                </div>

                <div class="delivery-feature-list">
                    <div class="delivery-feature-card">
                        <div class="delivery-feature-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                        </div>
                        <div>
                            <div style="font-size:0.85rem;font-weight:800;color:var(--text-main);">Suivi en direct</div>
                            <div style="font-size:0.75rem;color:var(--text-sub);">Votre livreur dans Libreville, Akanda, Owendo, Ntoum</div>
                        </div>
                    </div>
                    <div class="delivery-feature-card">
                        <div class="delivery-feature-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                        </div>
                        <div>
                            <div style="font-size:0.85rem;font-weight:800;color:var(--text-main);">Retrait port Cocobeach</div>
                            <div style="font-size:0.75rem;color:var(--text-sub);">Directement au port sans frais de transport</div>
                        </div>
                    </div>
                    <div class="delivery-feature-card">
                        <div class="delivery-feature-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                        </div>
                        <div>
                            <div style="font-size:0.85rem;font-weight:800;color:var(--text-main);">Paiement Mobile Money</div>
                            <div style="font-size:0.75rem;color:var(--text-sub);">Airtel Money &amp; Moov Money avec WhatsApp</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="slider-dots">
            <span class="slider-dot active" onclick="gotoWelcomeSlide(1)"></span>
            <span class="slider-dot" onclick="gotoWelcomeSlide(2)"></span>
            <span class="slider-dot" onclick="gotoWelcomeSlide(3)"></span>
        </div>

        <button type="button" class="btn-slide-next" id="b-btn-next" onclick="nextWelcomeSlide()">
            <span>Suivant &rarr;</span>
        </button>

        <div class="slide-footer-link">
            Déjà client ? <a href="{{ route('cocobeach.login') }}">Se connecter</a>
        </div>
    </div>
</div>

<script>
var bCurSlide = 1;
var bTotal = 3;

function gotoWelcomeSlide(n) {
    bCurSlide = n;
    for (var i = 1; i <= bTotal; i++) {
        var el = document.getElementById('b-slide-' + i);
        if (el) el.classList.toggle('active', i === bCurSlide);
    }
    document.querySelectorAll('.welcome-card-box .slider-dot').forEach(function(dot, idx) {
        dot.classList.toggle('active', (idx + 1) === bCurSlide);
    });
    var btn = document.getElementById('b-btn-next');
    if (btn) {
        if (bCurSlide === 3) {
            btn.innerHTML = '<span>Accéder au Marché &rarr;</span>';
            btn.onclick = function() { window.location.href = "{{ route('shop.home.index') }}"; };
        } else {
            btn.innerHTML = '<span>Suivant &rarr;</span>';
            btn.onclick = nextWelcomeSlide;
        }
    }
}

function nextWelcomeSlide() {
    if (bCurSlide < bTotal) {
        gotoWelcomeSlide(bCurSlide + 1);
    } else {
        window.location.href = "{{ route('shop.home.index') }}";
    }
}

// Défilement automatique des photos dans chaque page
function initMediaCarousels() {
    document.querySelectorAll('.media-carousel').forEach(function(carousel) {
        var imgs = carousel.querySelectorAll('.carousel-img');
        if (imgs.length <= 1) return;
        var parent = carousel.closest('.slide-media-box');
        var dots = parent ? parent.querySelectorAll('.m-dot') : [];
        var idx = 0;
        setInterval(function() {
            imgs[idx].classList.remove('active');
            if (dots[idx]) dots[idx].classList.remove('active');
            idx = (idx + 1) % imgs.length;
            imgs[idx].classList.add('active');
            if (dots[idx]) dots[idx].classList.add('active');
        }, 3200);
    });
}
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMediaCarousels);
} else {
    initMediaCarousels();
}
</script>
@endsection