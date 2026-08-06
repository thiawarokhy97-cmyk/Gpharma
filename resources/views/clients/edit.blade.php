@extends('layouts.app')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Modifier un client</h1>
    </div>

    <form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        
        <div class="col-md-6">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $client->nom) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Prenom</label>
            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $client->prenom) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">adresse</label>
            <input type="text" name="adresse" class="form-control" value="{{ old('adresse', $client->adresse) }}"  required>
        </div>

        <div class="col-md-6">
            <label class="form-label">telephone</label>
            <input type="number" name="telephone" class="form-control" value="{{ old('telephone', $client->telephone) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $client->email) }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Statut</label>
            <select name="status" class="form-select">
                <option value="">-- Choisir un statut --</option>
                <option value="actif" {{ old('status', $client->status) == 'actif' ? 'selected' : '' }}>Actif</option>
                <option value="inactif" {{ old('status', $client->status) == 'inactif' ? 'selected' : '' }}>Inactif</option>
            </select>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">Modifier</button>
        </div>

    </form>

</main>
@endsection