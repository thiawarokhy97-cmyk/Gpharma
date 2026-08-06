@extends('layouts.app')

@section('content')

<div class="container">

<h2>
Top produits vendus
</h2>


<table class="table table-bordered">

<thead>

<tr>

<th>Classement</th>
<th>Produit</th>
<th>Quantité vendue</th>
<th>Chiffre d'affaires</th>

</tr>

</thead>


<tbody>


@foreach($topProduits as $index => $ligne)

<tr>

<td>
{{ $index + 1 }}
</td>


<td>
{{ $ligne->produit->nom ?? 'Produit supprimé' }}
</td>


<td>
{{ $ligne->total_quantite }}
</td>


<td>
{{ number_format($ligne->chiffre_affaires,0,',',' ') }}
FCFA
</td>


</tr>


@endforeach


</tbody>


</table>


</div>


@endsection