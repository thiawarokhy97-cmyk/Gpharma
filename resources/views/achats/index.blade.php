@extends('layouts.app')

@section('content')

<main id="main" class="main">

    <div class="pagetitle">
        <h1>Bons d'achat</h1>
    </div>

    <section class="section dashboard">

        <div class="mb-3">
            <a href="{{ route('achats.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nouveau bon d'achat
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <h5 class="card-title">Liste des bons d'achat</h5>

                <div class="table-responsive">

                    <table class="table table-striped datatable">

                        <thead>
                            <tr>
                                <th>N° Bon</th>
                                <th>Fournisseur</th>
                                <th>Date</th>
                                <th>Montant Total</th>
                                <th>Statut</th>
                                <th width="280">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($achats as $achat)

                            <tr>

                                <td>BA-{{ str_pad($achat->id, 4, '0', STR_PAD_LEFT) }}</td>

                                <td>{{ $achat->fournisseur->nom }}</td>

                                <td>{{ \Carbon\Carbon::parse($achat->date_achat)->format('d/m/Y') }}</td>

                                <td>
                                    {{ number_format($achat->montant_total, 0, ',', ' ') }}
                                    FCFA
                                </td>

                                <td>

                                    @if($achat->statut=='en_attente')
                                        <span class="badge bg-warning">
                                            En attente
                                        </span>

                                    @elseif($achat->statut=='reçu')
                                        <span class="badge bg-success">
                                            Réceptionné
                                        </span>

                                    @else
                                        <span class="badge bg-danger">
                                            Annulé
                                        </span>
                                    @endif

                                </td>

                                <td>

                                    <a href="{{ route('achats.show', $achat->id) }}"
                                      class="btn btn-info btn-sm">
                                        Détails
                                    </a>

                                    <a href="{{ route('achats.pdf', $achat->id) }}"
                                      class="btn btn-danger btn-sm">
                                        PDF
                                    </a>

                                    @if($achat->statut=='en_attente')

                                    <a href="{{ route('achats.recevoir',$achat->id) }}"
                                        class="btn btn-success btn-sm">

                                        <i class="bi bi-check-circle"></i>

                                    </a>

                                    <a href="{{ route('achats.annuler',$achat->id) }}"
                                        class="btn btn-warning btn-sm">

                                        <i class="bi bi-x-circle"></i>

                                    </a>

                                    @endif

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </section>

</main>

@endsection