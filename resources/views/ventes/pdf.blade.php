<!DOCTYPE html>
<html>
<head>
    <title>Facture de vente</title>

</head>
<body>

<h2>FACTURE DE VENTE #{{ $vente->id }}</h2>

<div class="info">

    <p><strong>Client :</strong> {{ $vente->client->nom ?? 'Client inconnu' }}</p>

    <p><strong>Date :</strong> {{ $vente->date_vente }}</p>

    <p><strong>Statut :</strong> {{ $vente->statut }}</p>

</div>

<hr>

<table>

    <thead>

        <tr>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Sous-total</th>
        </tr>

    </thead>

    <tbody>

        @foreach($vente->lignes as $ligne)

        <tr>

            <td>{{ $ligne->produit->nom }}</td>

            <td>{{ $ligne->quantite }}</td>

            <td>{{ number_format($ligne->prix_unitaire,0,',',' ') }}</td>

            <td>{{ number_format($ligne->sous_total,0,',',' ') }}</td>

        </tr>

        @endforeach

    </tbody>

</table>

<div class="total">

    <p><strong>Total :</strong> {{ number_format($vente->total,0,',',' ') }} FCFA</p>

    <p><strong>Montant reçu :</strong> {{ number_format($vente->montant_recu,0,',',' ') }} FCFA</p>

    <p><strong>Monnaie rendue :</strong> {{ number_format($vente->monnaie_rendue,0,',',' ') }} FCFA</p>

</div>

</body>
</html>