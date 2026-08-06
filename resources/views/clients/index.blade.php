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
                      <th scope="col">Prenom</th>
                      <th scope="col">Adresse</th>
                      <th scope="col">Téléphone</th>
                      <th scope="col">Email</th>
                      <th scope="col">Statut</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($clients as $client)

                    <tr>
                      <td>{{ $client->id }}</td>
                      <td>{{ $client->nom }}</td>
                      <td>{{ $client->prenom }}</td>
                      <td>{{ $client->adresse }}</td>
                      <td>{{ $client->telephone }}</td>
                      <td>{{ $client->email }}</td>
                      <td>{{ $client->statut }}</td>
                      <td>
                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit"
                                  class="btn btn-danger btn-sm"
                                  onclick="return confirm('Voulez-vous vraiment supprimer ce client ?')">
                            Supprimer
                          </button>
                        </form>
                        <a href="{{ route('clients.historique', $client->id) }}"
                          class="btn btn-info btn-sm">
                            Historique
                        </a>
                        <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-primary btn-sm">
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
        <a href="{{ route('clients.create') }}" class="btn btn-primary">
            Ajouter client
        </a>
          
        
      </div>
    </section>

  
@endsection