@extends('layouts.app')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Ajouter un client</h1>
    </div>

    <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">

    
        @csrf

        <div class="col-md-6">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Prenom</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">adresse</label>
            <input type="text" name="adresse" class="form-control" step="0.01" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">telephone</label>
            <input type="number" name="telephone" class="form-control" step="0.01" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">email</label>
            <input type="email" name="email" class="form-control" min="0" required>
        </div>

         <div class="col-md-6">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select">
                <option value="">-- Choisir un statut --</option>
                <option value="actif" {{ old('status') == 'actif' ? 'selected' : '' }}>Actif</option>
                <option value="inactif" {{ old('status') == 'inactif' ? 'selected' : '' }}>Inactif</option>
            </select>
        </div>

        <div class="col-12">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div>

    </form>

</main>
@endsection