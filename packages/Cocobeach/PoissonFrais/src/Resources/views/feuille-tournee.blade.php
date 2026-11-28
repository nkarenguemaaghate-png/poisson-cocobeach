<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feuille de Tournée de Livraison — Poisson Cocobeach</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; margin: 0; padding: 1.5rem; color: #0f172a; background: #f8fafc; line-height: 1.4; }
        .no-print { margin-bottom: 1.5rem; display: flex; gap: 0.75rem; align-items: center; }
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.6rem 1.1rem; border-radius: 0.45rem; font-weight: 700; cursor: pointer; text-decoration: none; border: none; font-size: 0.95rem; }
        .btn-blue { background: #0284c7; color: #fff; }
        .btn-gray { background: #e2e8f0; color: #334155; }
        .sheet { background: #fff; border: 1px solid #cbd5e1; border-radius: 0.5rem; padding: 1.5rem; max-width: 1000px; margin: 0 auto; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .sheet-header { border-bottom: 2px solid #0f172a; padding-bottom: 0.75rem; margin-bottom: 1.25rem; display: flex; justify-content: space-between; align-items: flex-end; }
        .sheet-title { font-size: 1.4rem; font-weight: 800; color: #0369a1; margin: 0; }
        .quartier-section { margin-bottom: 1.75rem; page-break-inside: avoid; }
        .quartier-header { background: #e0f2fe; color: #0369a1; padding: 0.5rem 0.75rem; font-weight: 800; font-size: 1.1rem; border-left: 5px solid #0284c7; margin-bottom: 0.5rem; display: flex; justify-content: space-between; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { border: 1px solid #cbd5e1; padding: 0.55rem 0.65rem; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; font-weight: 700; }
        .badge { display: inline-block; padding: 0.15rem 0.45rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-blue { background: #e0f2fe; color: #075985; }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .sheet { border: none; box-shadow: none; padding: 0; max-width: 100%; }
            th { background: #e2e8f0 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .quartier-header { background: #e0f2fe !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <a href="{{ route('cocobeach.admin.index', ['section' => 'livraisons']) }}" class="btn btn-gray">&larr; Retour à l’administration</a>
        <button onclick="window.print()" class="btn btn-blue">Imprimer la feuille de tournée</button>
    </div>

    <div class="sheet">
        <div class="sheet-header">
            <div>
                <h1 class="sheet-title">FEUILLE DE TOURNÉE DE LIVRAISON</h1>
                <div style="font-size:0.9rem;color:#475569;margin-top:0.25rem;">
                    Poisson Frais de Cocobeach &rarr; Grand Libreville
                </div>
            </div>
            <div style="text-align:right;font-size:0.85rem;color:#475569;">
                <div>Date : <strong>{{ now()->format('d/m/Y') }}</strong></div>
                <div>Générée à : <strong>{{ now()->format('H:i') }}</strong></div>
            </div>
        </div>

        @forelse($tournee as $quartier => $commandes)
            <div class="quartier-section">
                <div class="quartier-header">
                    <span>Quartier : {{ $quartier }}</span>
                    <span>{{ $commandes->count() }} commande(s)</span>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="width:75px;">N° Cmd</th>
                            <th style="width:170px;">Client & Contact</th>
                            <th>Poissons & Quantités</th>
                            <th style="width:130px;">Paiement</th>
                            <th style="width:140px;">Livreur</th>
                            <th style="width:110px;">Émargement</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commandes as $c)
                            <tr>
                                <td>
                                    <strong>#{{ $c->id }}</strong><br>
                                    <span class="badge badge-blue">{{ $c->statut }}</span>
                                </td>
                                <td>
                                    <strong>{{ $c->customer?->first_name }} {{ $c->customer?->last_name }}</strong><br>
                                    Tél : <strong>{{ $c->paiement->numero }}</strong>
                                    @if($c->livraison?->quartier_saisi)
                                        <div style="font-size:0.8rem;color:#0369a1;margin-top:0.25rem;">
                                            Quartier : <strong>{{ $c->livraison->quartier_saisi }}</strong>
                                        </div>
                                    @endif
                                    @if($c->livraison?->adresse_detail)
                                        <div style="font-size:0.78rem;color:#64748b;font-style:italic;">
                                            Repère : {{ $c->livraison->adresse_detail }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @foreach($c->lignes as $l)
                                        <div>• {{ $l->arrivage->produit->nom }} : <strong>{{ $l->quantite + 0 }} {{ $l->arrivage->produit->unite }}</strong></div>
                                    @endforeach
                                </td>
                                <td>
                                    <strong>{{ number_format($c->paiement->montant, 0, ',', ' ') }} FCFA</strong><br>
                                    <span style="font-size:0.8rem;color:#475569;">{{ $c->paiement->operateur }}</span><br>
                                    <span class="badge badge-green">{{ $c->paiement->statut }}</span>
                                </td>
                                <td>
                                    {{ $c->livraison->livreur_nom ? $c->livraison->livreur_nom : 'À affecter' }}<br>
                                    <span style="font-size:0.8rem;color:#475569;">{{ $c->livraison->livreur_telephone }}</span>
                                </td>
                                <td style="text-align:center;vertical-align:middle;">
                                    <div style="border:1px dashed #94a3b8;height:38px;border-radius:3px;"></div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <p style="text-align:center;padding:2rem;color:#64748b;">Aucune livraison confirmée ou en cours pour le moment.</p>
        @endforelse

        <div style="margin-top:2rem;border-top:1px solid #cbd5e1;padding-top:1rem;display:flex;justify-content:space-between;font-size:0.85rem;color:#64748b;">
            <div>Remis au livreur le : ____/____/________ par : ____________________</div>
            <div>Signature responsable : ____________________</div>
        </div>
    </div>
</body>
</html>
