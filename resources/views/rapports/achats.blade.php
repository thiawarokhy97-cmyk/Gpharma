@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="pagetitle">
    <h1>Rapport des achats</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Rapports</li>
            <li class="breadcrumb-item active">Achats</li>
        </ol>
    </nav>
</div>


<!-- Cartes statistiques -->
<div class="row">


<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h6 class="text-muted">
Total achats
</h6>

<h3 class="text-primary">

{{ number_format($totalAchats,0,',',' ') }}

FCFA

</h3>

</div>

</div>

</div>



<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h6 class="text-muted">
Nombre de achats
</h6>

<h3>

{{ $nombreAchats }}

</h3>

</div>

</div>

</div>




<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h6 class="text-muted">
Dernier achat
</h6>


<h5>

{{ optional($achats->first())->date_achat ?? 'Aucun' }}

</h5>


</div>

</div>

</div>


</div>



<!-- Tableau -->

<div class="card shadow-sm mt-4">

<div class="card-body">


<h5 class="card-title">
Liste des achats fournisseurs
</h5>


<table class="table table-hover datatable">


<thead>

<tr>

<th>ID</th>

<th>Date</th>

<th>Fournisseur</th>

<th>Montant</th>

<th>Statut</th>

</tr>

</thead>


<tbody>


@foreach($achats as $achat)

<tr>


<td>
{{ $loop->iteration }}
</td>


<td>

{{ \Carbon\Carbon::parse($achat->date_achat)->format('d/m/Y') }}

</td>


<td>

{{ $achat->fournisseur->nom ?? 'Non défini' }}

</td>


<td>

<strong>

{{ number_format($achat->montant_total,0,',',' ') }}

FCFA

</strong>

</td>


<td>

<span class="badge bg-success">

Payé

</span>


</td>


</tr>


@endforeach


</tbody>


</table>


</div>

</div>


</div>


@endsection