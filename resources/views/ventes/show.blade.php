@extends('layouts.app')

@section('content')
<main id="main" class="main">

<h3>Détail Vente #{{ $vente->id }}</h3>

<p><b>Client :</b> {{ $vente->client->nom ?? 'Client inconnu' }}</p>

<p><b>Date de vente :</b> {{ $vente->date_vente }}</p>

<p><b>Statut :</b>

    @if($vente->statut == 'en_cours')
        <span class="badge bg-warning">En cours</span>

    @elseif($vente->statut == 'payee')
        <span class="badge bg-success">Payée</span>

    @elseif($vente->statut == 'annulee')
        <span class="badge bg-danger">Annulée</span>

    @else
        <span class="badge bg-secondary">{{ $vente->statut }}</span>
    @endif

</p>

<hr>

<table class="table table-bordered">

    <thead class="table-light">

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

<hr>

<h4>
    Total : {{ number_format($vente->total,0,',',' ') }} FCFA
</h4>

<p>
    <b>Montant reçu :</b> {{ number_format($vente->montant_recu,0,',',' ') }} FCFA
</p>

<p>
    <b>Monnaie rendue :</b> {{ number_format($vente->monnaie_rendue,0,',',' ') }} FCFA
</p>

<a href="{{ route('ventes.pdf', $vente->id) }}" class="btn btn-danger">
    Imprimer PDF
</a>

<a href="{{ route('ventes.index') }}" class="btn btn-secondary">
    Retour
</a>

</main>
@endsection