@extends('layouts.app')

@section('content')

<h3>⚠ Alertes Stock Faible</h3>
@csrf
<table class="table table-danger">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Stock</th>
            <th>Stock minimum</th>
        </tr>
    </thead>

    <tbody>
        @foreach($produits as $produit)
        <tr>
            <td>{{ $produit->nom }}</td>
            <td>{{ $produit->stock }}</td>
            <td>{{ $produit->stock_minimum }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection