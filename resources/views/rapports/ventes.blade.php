@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="pagetitle">
    <h1>Rapport des ventes</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Rapports</li>
            <li class="breadcrumb-item active">Ventes</li>
        </ol>
    </nav>
</div>


<!-- Cartes statistiques -->
<div class="row">


<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h6 class="text-muted">
Total ventes
</h6>

<h3 class="text-primary">

{{ number_format($chiffreAffaires,0,',',' ') }}

FCFA

</h3>

</div>

</div>

</div>



<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h6 class="text-muted">
Nombre de ventes
</h6>

<h3>

{{ $nombreVentes }}

</h3>

</div>

</div>

</div>




<div class="col-md-4">

<div class="card shadow-sm border-0">

<div class="card-body">

<h6 class="text-muted">
Dernier vente
</h6>


<h5>

{{ optional($ventes->first())->date_vente ?? 'Aucun' }}

</h5>


</div>

</div>

</div>


</div>



<!-- Tableau -->

<div class="card shadow-sm mt-4">

<div class="card-body">


<h5 class="card-title">
Liste des ventes clients
</h5>

 <div class="d-flex justify-content-end mb-3">

    <a href="{{ route('rapports.pdf', 'ventes') }}" 
       class="btn btn-danger me-2">
        <i class="bi bi-file-pdf"></i>
        Exporter PDF
    </a>


    <a href="{{ route('rapports.excel', 'ventes') }}" 
       class="btn btn-success">
        <i class="bi bi-file-excel"></i>
        Exporter Excel
    </a>

</div>
                       

<table class="table table-hover datatable">


<thead>

<tr>

<th>ID</th>

<th>Date</th>

<th>Client</th>

<th>Montant</th>

<th>Statut</th>


</tr>

</thead>


<tbody>


@foreach($ventes as $vente)

<tr>


<td>
{{ $loop->iteration }}
</td>


<td>

{{ \Carbon\Carbon::parse($vente->date_vente)->format('d/m/Y') }}

</td>


<td>

{{ $vente->client->nom ?? 'Non défini' }}

</td>


<td>

<strong>

{{ number_format($vente->total,0,',',' ') }}

FCFA

</strong>

</td>


<td>

<span class="badge bg-success">

Payé

</span>


</td>

<td>

    </td>

</tr>

@endforeach

</tbody>


</table>


</div>

</div>


</div>


@endsection