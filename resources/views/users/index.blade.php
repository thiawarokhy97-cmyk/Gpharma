@extends('layouts.app')

@section('content')

<div class="container">

<div class="card">
    <div class="card-body">

        <h5 class="card-title">
            Ajouter un utilisateur
        </h5>


       @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

            <!-- Nom -->
            <div class="mb-3">

                <label class="form-label">
                    Nom complet
                </label>

                <input type="text" name="name"
                    class="form-control"value="{{ old('name') }}"
                    placeholder="Entrer le nom"required>

            </div>

            <!-- Email -->
            <div class="mb-3">

                <label class="form-label">
                     Email
                </label>
                <input type="email"name="email"
                    class="form-control"value="{{ old('email') }}"
                    placeholder="exemple@gmail.com"required>

            </div>

            <!-- Mot de passe -->
            <div class="mb-3">

                <label class="form-label">
                    Mot de passe
                </label>
                <input 
                    type="password" name="password"
                    class="form-control"placeholder="********" required>

            </div>

            <!-- Confirmation -->
            <div class="mb-3">

                <label class="form-label">
                    Confirmation du mot de passe
                </label>
                <input  type="password" name="password_confirmation"
                    class="form-control" placeholder="********"required>

            </div>

            <!-- Rôle -->
            <div class="mb-3">

                <label class="form-label">
                    Rôle
                </label>
                <select 
                    name="role"class="form-select"required>

                    <option value="">
                        -- Choisir un rôle --
                    </option>

                    <option value="admin">
                        Administrateur
                    </option>

                    <option value="pharmacien">
                        Pharmacien
                    </option>


                    <option value="vendeur">
                        Vendeur
                    </option>
                    <option value="client">
                        Client
                    </option>
                    <option value="livreur">
                        Livreur
                    </option>

                </select>

            </div>

            <!-- Statut -->
            <div class="mb-3">

                <label class="form-label">
                    Statut du compte
                </label>

                <select 
                    name="statut"
                    class="form-select" required>

                    <option value="1">
                        Actif
                    </option>

                    <option value="0">
                        Inactif
                    </option>
                </select>

            </div>
           <div class="mb-3">
                <label class="form-label">Choisir une photo de profil</label>
                <input type="file" name="photo" class="form-control">
           </div>

            <div class="text-end">


                <a href="{{ route('users.index') }}" 
                   class="btn btn-secondary">

                    Annuler

                </a>

                <button 
                    type="submit" class="btn btn-primary"> Enregistrer

                </button>

            </div>

        </form>


    </div>
</div>


</div>


@endsection