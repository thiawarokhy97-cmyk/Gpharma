@extends('layouts.app')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Modifier un fournisseur</h1>
    </div>

    <form action="{{ route('fournisseurs.update', $fournisseur->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        
        <div class="col-md-6">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $fournisseur->nom) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">adresse</label>
            <input type="text" name="adresse" class="form-control" value="{{ old('adresse', $fournisseur->adresse) }}"  required>
        </div>

        <div class="col-md-6">
            <label class="form-label">telephone</label>
            <input type="number" name="telephone" class="form-control" value="{{ old('telephone', $fournisseur->telephone) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $fournisseur->email) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Statut</label>
            <select name="status" class="form-select">
                <option value="">-- Choisir un statut --</option>
                <option value="actif" {{ old('status', $fournisseur->status) == 'actif' ? 'selected' : '' }}>Actif</option>
                <option value="inactif" {{ old('status', $fournisseur->status) == 'inactif' ? 'selected' : '' }}>Inactif</option>
            </select>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">Modifier</button>
        </div>

    </form>

</main>
@endsection