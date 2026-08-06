<!DOCTYPE html>
<html>
<head>
    <title>Bon d'achat</title>
</head>
<body>

<h2>Bon d'achat #{{ $achat->id }}</h2>

<p>Fournisseur : {{ $achat->fournisseur->nom }}</p>
<p>Date : {{ $achat->date_achat }}</p>

<hr>

<table width="100%" border="1" cellspacing="0">
    <tr>
        <th>Produit</th>
        <th>Quantite</th>
        <th>Prix</th>
        <th>Total</th>
    </tr>

    @foreach($achat->lignes as $ligne)
    <tr>
        <td>{{ $ligne->produit->nom }}</td>
        <td>{{ $ligne->quantite }}</td>
        <td>{{ $ligne->prix_unitaire }}</td>
        <td>{{ $ligne->sous_total }}</td>
    </tr>
    @endforeach
</table>

<h3>Total : {{ $achat->montant_total }} FCFA</h3>

</body>
</html>