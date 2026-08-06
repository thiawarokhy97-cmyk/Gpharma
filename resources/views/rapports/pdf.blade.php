<!DOCTYPE html>
<html>

<head>

<title>Rapport Gpharma</title>

<style>

body{
    font-family: Arial;
    font-size: 12px;
}

h2{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #333;
    padding:8px;
}

</style>

</head>


<body>


<h2>
    Rapport {{ ucfirst($type) }}
</h2>


@if($type == 'ventes')


<table>

<tr>
<th>ID</th>
<th>Date</th>
<th>Client</th>
<th>Total</th>
<th>Statut</th>
</tr>


@foreach($data as $vente)

<tr>

<td>
#{{ $vente->id }}
</td>

<td>
{{ $vente->date }}
</td>

<td>
{{ $vente->client->nom }}
</td>

<td>
{{ number_format($vente->total,0,',',' ') }} FCFA
</td>

<td>
{{ $vente->statut }}
</td>

</tr>

@endforeach


</table>



@elseif($type == 'achats')


<table>

<tr>
<th>ID</th>
<th>Fournisseur</th>
<th>Total</th>
<th>Date</th>
</tr>


@foreach($data as $achat)

<tr>

<td>
#{{ $achat->id }}
</td>

<td>
{{ $achat->fournisseur->nom }}
</td>

<td>
{{ number_format($achat->total,0,',',' ') }} FCFA
</td>

<td>
{{ $achat->created_at }}
</td>

</tr>

@endforeach


</table>




@elseif($type == 'stocks')


<table>

<tr>
<th>Produit</th>
<th>Stock</th>
<th>Prix</th>
</tr>


@foreach($data as $produit)

<tr>

<td>
{{ $produit->nom }}
</td>

<td>
{{ $produit->stock }}
</td>

<td>
{{ number_format($produit->prix,0,',',' ') }}
</td>

</tr>

@endforeach


</table>


@endif



</body>

</html>