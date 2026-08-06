@extends('layouts.app')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Créer un utilisateur</h1>
    </div>

    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">

    
        @csrf

        <div class="col-md-6">
            <label class="form-label">Nom complet</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Rôle</label>
            <select name="role" class="form-select" required>
                <option value="">-- Choisir un rôle --</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select" required>
                <option value="">-- Choisir un statut --</option>
                <option value="actif">Actif</option>
                <option value="inactif">Inactif</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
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