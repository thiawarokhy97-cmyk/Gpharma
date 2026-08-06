@extends('layouts.app')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Modifier un produit</h1>
    </div>

    <form action="{{ route('produits.update', $produit->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        
        <div class="col-md-6">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $produit->nom) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Prix d'achat</label>
            <input type="number" name="prix_achat" class="form-control" value="{{ old('prix_achat', $produit->prix_achat) }}" step="0.01" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Prix de vente</label>
            <input type="number" name="prix_vente" class="form-control" value="{{ old('prix_vente', $produit->prix_vente) }}" step="0.01" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock', $produit->stock) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Stock minimum</label>
            <input type="number" name="stock_minimum" class="form-control" value="{{ old('stock_minimum', $produit->stock_minimum) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Date d'expiration</label>
            <input type="date" name="date_expiration" class="form-control" value="{{ old('date_expiration', $produit->date_expiration) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="col-12">
            <button class="btn btn-primary" type="submit">Modifier</button>
        </div>

    </form>

</main>
@endsection