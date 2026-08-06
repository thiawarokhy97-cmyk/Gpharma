@extends('layouts.app')


@section('content')


<div class="container">


<h2>
Rapport bénéfices / marges
</h2>


<div class="card mb-4">

<div class="card-body">


<h5>
Bénéfice total
</h5>


<h3>

{{ number_format($beneficeTotal,0,',',' ') }}
FCFA

</h3>


</div>

</div>




<table class="table table-bordered">


<thead>

<tr>

<th>Produit</th>
<th>Quantité</th>
<th>Prix achat</th>
<th>Prix vente</th>
<th>Marge</th>
<th>Bénéfice</th>


</tr>

</thead>


<tbody>


@foreach($benefices as $item)


<tr>


<td>
{{ $item['produit'] }}
</td>


<td>
{{ $item['quantite'] }}
</td>


<td>
{{ number_format($item['prix_achat'],0,',',' ') }}
FCFA
</td>


<td>
{{ number_format($item['prix_vente'],0,',',' ') }}
FCFA
</td>


<td>

{{ number_format($item['marge'],0,',',' ') }}
FCFA

</td>


<td>

{{ number_format($item['benefice'],0,',',' ') }}
FCFA

</td>


</tr>


@endforeach


</tbody>


</table>


</div>


@endsection