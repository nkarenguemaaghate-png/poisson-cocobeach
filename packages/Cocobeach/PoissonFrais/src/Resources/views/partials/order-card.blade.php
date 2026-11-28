<div class="order-box-card">
    <div class="order-box-top">
        <div>
            <div style="font-weight:900;font-size:1.1rem;color:var(--text-main);">
                Commande n° {{ $c->id }} · 🏷️ Ticket Marché
            </div>
            <div style="font-size:0.78rem;color:var(--text-sub);margin-top:0.15rem;">
                Passée le {{ $c->created_at->format('d/m/Y à H:i') }}
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
            <span style="background:var(--be-green-light);color:var(--be-green-dark);border:1px solid var(--be-green-b);font-size:0.75rem;font-weight:800;padding:0.25rem 0.65rem;border-radius:999px;">
                {{ ucfirst($c->statut) }}
            </span>

            @if($c->statut !== 'livrée' && $c->statut !== 'annulée')
                <form action="{{ route('cocobeach.commande.supprimer', $c) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande n°{{ $c->id }} ? Le stock sera remis en vente.');" style="display:inline-block;margin:0;">
                    @csrf
                    <button type="submit" class="btn-cancel-order" title="Supprimer ma commande">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                        </svg>
                        <span>Supprimer</span>
                    </button>
                </form>
            @elseif($c->statut === 'annulée')
                <form action="{{ route('cocobeach.commande.supprimer', $c) }}?definitive=1" method="POST" onsubmit="return confirm('Supprimer définitivement la commande n°{{ $c->id }} de votre historique ?');" style="display:inline-block;margin:0;">
                    @csrf
                    <button type="submit" class="btn-cancel-order" title="Effacer définitivement cette commande">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                        <span>Effacer</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- ÉTAPES DE LIVRAISON --}}
    @php
        $etapes = [
            'commande reçue'        => 'Reçue',
            'confirmée'             => 'Confirmée',
            'en préparation'        => 'Sous glace',
            'en cours de livraison' => 'En livraison',
            'livrée'                => 'Livrée',
        ];
        $statutsKeys = array_keys($etapes);
        $currentIndex = array_search($c->statut, $statutsKeys);
        if ($currentIndex === false && $c->statut === 'annulée') {
            $currentIndex = -1;
        }
    @endphp

    @if($c->statut !== 'annulée')
        <div class="timeline-steps">
            @foreach($etapes as $key => $libelle)
                @php
                    $stepIdx = array_search($key, $statutsKeys);
                    $isDone = $currentIndex !== false && $stepIdx < $currentIndex;
                    $isCurrent = $stepIdx === $currentIndex;
                @endphp
                <div class="step-pill {{ $isCurrent ? 'active' : ($isDone ? 'completed' : '') }}">
                    {{ $libelle }}
                </div>
            @endforeach
        </div>
    @endif

    {{-- TICKET / ÉTIQUETAGE MARCHÉ DE LA MER --}}
    <div style="background:#f8fafc;border:1.5px dashed #cbd5e1;border-radius:14px;padding:1.15rem;margin:1rem 0;">
        <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e2e8f0;padding-bottom:0.6rem;margin-bottom:0.75rem;">
            <span style="font-size:0.78rem;font-weight:900;color:#044e3b;letter-spacing:0.04em;text-transform:uppercase;">
                🏷️ ÉTIQUETTE DU MARCHÉ · DÉBARCADÈRE COCOBEACH
            </span>
            <span style="font-size:0.75rem;font-weight:700;color:#64748b;">
                {{ $c->lignes->sum('quantite') + 0 }} article(s)
            </span>
        </div>

        {{-- Totalité des produits commandés --}}
        <div style="margin-bottom:0.75rem;">
            @foreach($c->lignes as $l)
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.35rem;font-size:0.88rem;">
                    <span>
                        🐟 <strong>{{ $l->arrivage?->produit?->nom ?? 'Poisson' }}</strong>
                        <span style="color:#64748b;font-size:0.8rem;"> &times; {{ $l->quantite + 0 }} {{ $l->arrivage?->produit?->unite ?? 'kg' }}</span>
                    </span>
                    <strong style="color:#0f172a;">{{ number_format($l->sous_total ?: ($l->quantite * ($l->prix_unitaire ?: $l->arrivage?->produit?->prix ?: 0)), 0, ',', ' ') }} FCFA</strong>
                </div>
            @endforeach
        </div>

        {{-- Réception & Mode de livraison --}}
        <div style="border-top:1px dashed #cbd5e1;padding-top:0.6rem;font-size:0.82rem;color:#475569;">
            <div style="display:flex;justify-content:space-between;margin-bottom:0.25rem;">
                <span>
                    🛵 Réception : 
                    <strong>{{ $c->livraison ? ($c->livraison->quartier_saisi ?? $c->livraison->quartier?->nom) : 'Retrait direct au port' }}</strong>
                    @if($c->livraison && $c->livraison->adresse_detail)
                        <span style="color:#64748b;"> &middot; Repère : {{ $c->livraison->adresse_detail }}</span>
                    @endif
                </span>
                <strong>{{ $c->livraison ? '+'.number_format($c->livraison->frais, 0, ',', ' ').' FCFA' : 'Gratuit' }}</strong>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span>💳 Règlement : {{ $c->paiement?->operateur ?? 'Mobile Money' }}</span>
                <span style="font-weight:700;color:{{ $c->paiement?->statut === 'vérifié' ? '#059669' : '#b45309' }};">
                    {{ $c->paiement?->statut === 'vérifié' ? '✓ Payé' : 'En attente' }}
                </span>
            </div>
        </div>

        {{-- TOTAL GLOBAL DU MARCHÉ --}}
        <div style="border-top:2px solid #044e3b;margin-top:0.75rem;padding-top:0.6rem;display:flex;justify-content:space-between;align-items:baseline;">
            <span style="font-size:0.95rem;font-weight:900;color:#0f172a;text-transform:uppercase;">TOTAL À PAYER :</span>
            <span style="font-size:1.35rem;font-weight:900;color:#044e3b;">{{ number_format($c->total, 0, ',', ' ') }} FCFA</span>
        </div>

        {{-- SCAN DU QR CODE EN BAS DU TICKET (DIRECT SUR WHATSAPP ADMIN +241 077806656) --}}
        @if($c->paiement && $c->paiement->statut === 'en attente' && $c->statut !== 'annulée')
            @php
                $numVendeur = '24177806656';
                $clientNom = $c->customer ? ($c->customer->first_name . ' ' . $c->customer->last_name) : 'Client';
                $lieu = $c->livraison ? ($c->livraison->quartier_saisi ?? $c->livraison->quartier?->nom) : 'Retrait débarcadère';

                $articlesTexte = "";
                foreach($c->lignes as $l) {
                    $articlesTexte .= "• " . ($l->arrivage?->produit?->nom ?? 'Poisson') . " (" . ($l->quantite + 0) . " " . ($l->arrivage?->produit?->unite ?? 'kg') . ") : " . number_format($l->sous_total, 0, ',', ' ') . " FCFA\n";
                }

                $msgWa = "Bonjour Poisson Cocobeach Gabon !\n\n"
                       . "Voici ma commande n°{$c->id} :\n"
                       . "Client : {$clientNom}\n"
                       . "Articles :\n{$articlesTexte}"
                       . "Lieu : {$lieu}\n"
                       . "Total : " . number_format($c->total, 0, ',', ' ') . " FCFA\n"
                       . "Opérateur : " . ($c->paiement?->operateur ?? 'Airtel Money') . "\n\n"
                       . "Je souhaite finaliser avec vous. Merci !";
                $urlWa = "https://wa.me/{$numVendeur}?text=" . rawurlencode($msgWa);
                $urlQr = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($urlWa);
            @endphp

            <div style="text-align:center;padding:1.25rem 0 0.5rem 0;border-top:1.5px dashed #cbd5e1;margin-top:0.85rem;">
                <a href="{{ $urlWa }}" target="_blank" style="display:inline-block;text-decoration:none;" title="Scannez ou touchez le QR Code pour ouvrir directement WhatsApp">
                    <div style="background:#ffffff;padding:0.75rem;border-radius:16px;border:2px solid #009e60;box-shadow:0 4px 16px rgba(0,158,96,0.18);display:inline-block;">
                        <img src="{{ $urlQr }}" alt="QR Code WhatsApp Commande n°{{ $c->id }}" width="150" height="150" style="display:block;border-radius:8px;">
                    </div>
                </a>
                <div style="font-size:0.8rem;font-weight:900;color:#044e3b;margin-top:0.45rem;letter-spacing:0.04em;">
                    SCANNEZ LE QR CODE POUR FINALISER
                </div>
                <div style="font-size:0.75rem;font-weight:700;color:#64748b;margin-top:0.15rem;">
                    WhatsApp Gérance : <strong style="color:#044e3b;">+241 077 80 66 56</strong>
                </div>
            </div>
        @endif
    </div>
</div>
