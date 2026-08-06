@extends('layouts.app')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Ajouter un produit</h1>
    </div>

    <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data">

    
        @csrf
        <div class="col-md-6">
            <label class="form-label">categorie_id</label>
            <input type="number" name="categorie_id" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Prix d'achat</label>
            <input type="number" name="prix_achat" class="form-control" step="0.01" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Prix de vente</label>
            <input type="number" name="prix_vente" class="form-control" step="0.01" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" min="0" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Stock minimum</label>
            <input type="number" name="stock_minimum" class="form-control" min="0" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Date d'expiration</label>
            <input type="date" name="date_expiration" class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="col-12">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div>

    </form>

</main>
@endsection