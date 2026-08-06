@extends('layouts.app')

@section('content')
<main id="main" class="main">

<h3>Détail Achat #{{ $achat->id }}</h3>

<p><b>Fournisseur :</b> {{ $achat->fournisseur->nom }}</p>
<p><b>Date :</b> {{ $achat->date_achat }}</p>
<p><b>Statut :</b> {{ $achat->statut }}</p>

<hr>

<table class="table">
    <thead>
        <tr>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Prix</th>
            <th>Sous-total</th>
        </tr>
    </thead>

    <tbody>
        @foreach($achat->lignes as $ligne)
        <tr>
            <td>{{ $ligne->produit->nom }}</td>
            <td>{{ $ligne->quantite }}</td>
            <td>{{ $ligne->prix_unitaire }}</td>
            <td>{{ $ligne->sous_total }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h4>Total : {{ $achat->montant_total }} FCFA</h4>

<a href="{{ route('achats.pdf', $achat->id) }}" class="btn btn-danger">
    Imprimer PDF
</a>

</main>
@endsection