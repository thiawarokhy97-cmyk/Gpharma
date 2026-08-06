@extends('layouts.app')
@section('content')
<style>
  .table-compact td, .table-compact th {
    padding: 0.5rem 0.75rem !important;
    font-size: 0.9rem;
  }
  .table-compact {
    margin-bottom: 0;
  }
  .btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
  }
</style>
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Categories</h1>
      
    </div><!-- End Page Title -->

    <section class="section dashboard">

     <a href="{{ route('produits.create') }}" class="btn btn-primary">
    Ajouter produit
</a>
      <div class="row">
          <!-- Table with stripped rows -->
          <div class="table-responsive">
            <table class="table table-striped table-compact datatable">
              <thead>
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">Nom</th>
                  <th scope="col">Description</th>
                  <th scope="col">Image</th>
                  <th scope="col">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($categories as $categorie)
                <tr>
                  <td>{{ $categorie->id }}</td>
                  <td>{{ $categorie->nom }}</td>
                  <td>{{ $categorie->description }}</td>
                  <td><img src="{{ asset('images/categories/' . $categorie->image) }}" alt="{{ $categorie->nom }}" width="100"></td>
                  <td>
                    <form action="{{ route('categories.destroy', $categorie->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer cette catégorie ?')">
                        Supprimer
                      </button>
                    </form>
                    <a href="{{ route('categories.edit', $categorie->id) }}" class="btn btn-primary btn-sm">
                      Modifier
                    </a>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <!-- End Table with stripped rows -->

      </div>
      
    </section>

  </main><!-- End #main -->