@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')

<div class="pagetitle">
    <h1>Mon Profil</h1>
</div>

<section class="section">

<div class="row">

    <!-- Profil -->
    <div class="col-lg-4">

        <div class="card">

            <div class="card-body text-center">

                <br>

                @if(auth()->user()->photo)

                    <img src="{{ asset('storage/' . auth()->user()->photo) }}"
                         class="rounded-circle"
                         width="150">

                @else

                    <img src="{{ asset('assets/img/profile-img.jpg') }}"
                         class="rounded-circle"
                         width="150">

                @endif

                <h4 class="mt-3">
                    {{ auth()->user()->name }}
                </h4>

                <p>{{ auth()->user()->email }}</p>

            </div>

        </div>

    </div>





    <div class="col-lg-8">

        <!-- Informations -->

        <div class="card">

            <div class="card-header">
                Modifier les informations
            </div>

            <div class="card-body">

                <form action="{{ route('profile.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label>Nom</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ auth()->user()->name }}">

                    </div>

                    <div class="mb-3">

                        <label>Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ auth()->user()->email }}">

                    </div>

                    <button class="btn btn-primary">

                        Enregistrer

                    </button>

                </form>

            </div>

        </div>




        <!-- Mot de passe -->

        <div class="card mt-4">

            <div class="card-header">
                Changer le mot de passe
            </div>

            <div class="card-body">

                <form action="{{ route('profile.password') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label>Ancien mot de passe</label>

                        <input type="password"
                               name="current_password"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Nouveau mot de passe</label>

                        <input type="password"
                               name="password"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Confirmation</label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control">

                    </div>

                    <button class="btn btn-success">

                        Modifier le mot de passe

                    </button>

                </form>

            </div>

        </div>





        <!-- Photo -->

        <div class="card mt-4">

            <div class="card-header">
                Photo de profil
            </div>

            <div class="card-body">

                <form action="{{ route('profile.photo') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">

                        <input type="file"
                               class="form-control"
                               name="photo">

                    </div>

                    <button class="btn btn-info">

                        Mettre à jour la photo

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</section>

@endsection