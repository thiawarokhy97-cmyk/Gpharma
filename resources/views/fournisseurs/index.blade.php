@extends('layouts.app')

@section('content')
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
                      <th scope="col">Adresse</th>
                      <th scope="col">Téléphone</th>
                      <th scope="col">Email</th>
                      <th scope="col">Statut</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($fournisseurs as $fournisseur)

                    <tr>
                      <td>{{ $fournisseur->id }}</td>
                      <td>{{ $fournisseur->nom }}</td>
                      <td>{{ $fournisseur->adresse }}</td>
                      <td>{{ $fournisseur->telephone }}</td>
                      <td>{{ $fournisseur->email }}</td>
                      <td>{{ $fournisseur->statut }}</td>
                      <td>
                        <form action="{{ route('fournisseurs.destroy', $fournisseur->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit"
                                  class="btn btn-danger btn-sm"
                                  onclick="return confirm('Voulez-vous vraiment supprimer ce fournisseur ?')">
                            Supprimer
                          </button>
                        </form>
                        <a href="{{ route('fournisseurs.historique', $fournisseur->id) }}"
                          class="btn btn-info btn-sm">
                            Historique
                        </a>
                        <a href="{{ route('fournisseurs.edit', $fournisseur->id) }}" class="btn btn-primary btn-sm">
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
        <a href="{{ route('fournisseurs.create') }}" class="btn btn-primary">
            Ajouter fournisseur
        </a>
          
        
      </div>
    </section>

  
@endsection