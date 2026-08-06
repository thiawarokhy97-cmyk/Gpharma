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

 

    <div class="pagetitle">
      <h1>Data Tables</h1>
      <nav>
        <ol class="breadcrumb">
          
          <li class="breadcrumb-item">Tables</li>
          <li class="breadcrumb-item active">Data</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Datatables</h5>


              <!-- Table with stripped rows -->
              <div class="table-responsive">
                <table class="table table-striped table-compact datatable">
                  <thead>
                    <tr>
                      <th scope="col">ID</th>
                      <th scope="col">Nom</th>
                      <th scope="col">Prix achat</th>
                      <th scope="col">Prix vente</th>
                      <th scope="col">Stock</th>
                      <th scope="col">Stock minimum</th>
                      <th scope="col">Date expiration</th>
                      <th scope="col">Image</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($produits as $produit)
                    <tr>
                      <td>{{ $produit->id }}</td>
                      <td>{{ $produit->nom }}</td>
                      <td>{{ $produit->prix_achat }}</td>
                      <td>{{ $produit->prix_vente }}</td>
                      <td>{{ $produit->stock }}</td>
                      <td>{{ $produit->stock_minimum }}</td>
                      <td>{{ $produit->date_expiration }}</td>
                      <td><img src="{{ asset('images/produits/' . $produit->image) }}" alt="{{ $produit->nom }}" width="100"></td>
                      <td>
                        <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?')">
                            Supprimer
                          </button>
                        </form>
                        <a href="{{ route('produits.edit', $produit->id) }}" class="btn btn-primary btn-sm">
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
          </div>

        </div>
        <a href="{{ route('produits.create') }}" class="btn btn-primary">
    Ajouter produit
</a>
      </div>
    </section>

  
@endsection