@extends('layouts.app')

@section('content')

<div class="container-fluid">

<h1>Rapport des stocks</h1>


<div class="row mt-4">


<div class="col-md-3">

<div class="card">

<div class="card-body">

<h6>Valeur du stock</h6>

<h3>
{{ number_format($valeurStock,0,',',' ') }}
FCFA
</h3>

</div>

</div>

</div>



<div class="col-md-3">

<div class="card">

<div class="card-body">

<h6>Total produits</h6>

<h3>
{{ $nombreProduits }}
</h3>

</div>

</div>

</div>



<div class="col-md-3">

<div class="card">

<div class="card-body">

<h6>Produits épuisés</h6>

<h3 class="text-danger">
{{ $produitsEpuises }}
</h3>

</div>

</div>

</div>



<div class="col-md-3">

<div class="card">

<div class="card-body">

<h6>Stock faible</h6>

<h3 class="text-warning">
{{ $stockFaible }}
</h3>

</div>

</div>

</div>


</div>




<table class="table table-bordered mt-4">


<thead>

<tr>
<th>#</th>
<th>Produit</th>
<th>Stock actuel</th>
<th>Stock minimum</th>
<th>Valeur</th>
<th>Etat</th>
</tr>

</thead>



<tbody>


@foreach($produits as $produit)

<tr>

<td>
{{ $loop->iteration }}
</td>


<td>
{{ $produit->nom }}
</td>


<td>
{{ $produit->stock }}
</td>


<td>
{{ $produit->stock_minimum }}
</td>


<td>

{{ number_format($produit->stock * $produit->prix_achat,0,',',' ') }}

FCFA

</td>


<td>

@if($produit->stock == 0)

<span class="badge bg-danger">
Rupture
</span>

@elseif($produit->stock <= $produit->stock_minimum)

<span class="badge bg-warning">
Faible
</span>

@else

<span class="badge bg-success">
Disponible
</span>

@endif


</td>


</tr>


@endforeach


</tbody>


</table>


</div>


@endsection