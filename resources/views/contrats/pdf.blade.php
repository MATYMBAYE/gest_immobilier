<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 100px 60px 80px 60px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1e293b; line-height: 1.6; }
        h1 { font-size: 20px; color: #14204d; text-align: center; margin-bottom: 4px; }
        h2 { font-size: 14px; color: #14204d; border-bottom: 1px solid #FED9B7; padding-bottom: 4px; margin-top: 24px; }
        .ref { text-align: center; font-size: 11px; color: #64748b; margin-bottom: 24px; }
        .header-bar { background: #14204d; color: white; padding: 14px 20px; border-radius: 8px; text-align: center; margin-bottom: 20px; }
        .header-bar p { margin: 0; font-size: 11px; opacity: 0.8; }
        table.info { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.info td { padding: 6px 8px; border: 1px solid #e2e8f0; font-size: 11px; }
        table.info td:first-child { background: #f8fafc; font-weight: bold; width: 35%; }
        .clause { margin-top: 10px; text-align: justify; }
        .signatures { margin-top: 50px; }
        .sig-box { display: inline-block; width: 45%; }
        .sig-line { border-top: 1px solid #94a3b8; margin-top: 60px; padding-top: 6px; font-size: 11px; }
        .footer-note { margin-top: 40px; font-size: 9px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>

    <div class="header-bar">
        <h1 style="color:white; margin:0;">SenHabita</h1>
        <p>Plateforme de gestion immobilière — Dakar, Sénégal</p>
    </div>

    <h1>{{ $contrat->type }}</h1>
    <p class="ref">Référence : {{ $contrat->numero }} — Fait le {{ now()->format('d/m/Y') }}</p>

    <h2>Article 1 — Identification des parties</h2>
    <table class="info">
        <tr>
            <td>Le Bailleur / Vendeur (représenté par)</td>
            <td>{{ $transaction->agent->name ?? 'Agent SenHabita' }} — Agent immobilier, SenHabita</td>
        </tr>
        <tr>
            <td>Le Locataire / Acheteur</td>
            <td>
                {{ trim(($transaction->client->prenom ?? '') . ' ' . ($transaction->client->nom ?? '')) }}<br>
                Téléphone : {{ $transaction->client->telephone ?? '—' }}<br>
                @if($transaction->client->email) Email : {{ $transaction->client->email }} @endif
            </td>
        </tr>
    </table>

    <h2>Article 2 — Désignation du bien</h2>
    <table class="info">
        <tr><td>Type de bien</td><td>{{ $transaction->bien->type ?? '—' }}</td></tr>
        <tr><td>Adresse</td><td>{{ $transaction->bien->adresse ?? '—' }}</td></tr>
        <tr><td>Quartier</td><td>{{ $transaction->bien->quartier ?? '—' }}</td></tr>
        <tr><td>Surface</td><td>{{ $transaction->bien->surface ?? '—' }} m²</td></tr>
    </table>

    <h2>Article 3 — Conditions financières</h2>
    <table class="info">
        <tr>
            <td>{{ $transaction->type === 'Location' ? 'Loyer mensuel' : 'Prix de vente' }}</td>
            <td>{{ number_format($transaction->montant, 0, ',', ' ') }} FCFA</td>
        </tr>
        @if($transaction->commission)
        <tr><td>Commission d'agence</td><td>{{ number_format($transaction->commission, 0, ',', ' ') }} FCFA</td></tr>
        @endif
        <tr><td>Date de la transaction</td><td>{{ \Carbon\Carbon::parse($transaction->date_transaction)->format('d/m/Y') }}</td></tr>
    </table>

    <h2>Article 4 — Conditions générales</h2>
    <p class="clause">
        @if($transaction->type === 'Location')
            Le présent contrat est conclu pour une durée d'un (1) an, renouvelable par tacite reconduction, sauf
            préavis donné par l'une des parties dans un délai de trois (3) mois avant l'échéance. Le locataire
            s'engage à occuper les lieux paisiblement, à les entretenir en bon état et à régler le loyer
            mensuellement à la date convenue.
        @else
            La vente est conclue selon les termes du présent contrat. L'acheteur reconnaît avoir visité le bien
            et l'accepter en l'état. Le transfert de propriété sera effectif après paiement intégral du prix
            convenu et signature des actes notariés requis par la législation sénégalaise.
        @endif
        Toute clause non prévue dans le présent contrat sera régie par le droit en vigueur en République du
        Sénégal.
    </p>

    @if($contrat->clauses_particulieres)
    <h2>Article 5 — Clauses particulières</h2>
    <p class="clause">{{ $contrat->clauses_particulieres }}</p>
    @endif

    <div class="signatures">
        <table style="width:100%;">
            <tr>
                <td class="sig-box">
                    <div class="sig-line">Le Bailleur / Vendeur (ou son représentant)</div>
                </td>
                <td class="sig-box" style="text-align:right;">
                    <div class="sig-line">Le Locataire / Acheteur</div>
                </td>
            </tr>
        </table>
    </div>

    <p class="footer-note">
        Document généré automatiquement par SenHabita le {{ now()->format('d/m/Y \à H:i') }} — Référence {{ $contrat->numero }}
    </p>

</body>
</html>