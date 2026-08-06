@extends('layouts.app')

@section('content')

<div class="pagetitle">
    <h1>Historique des achats</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('fournisseurs.index') }}">Fournisseurs</a>
            </li>
            <li class="breadcrumb-item active">Historique des achats</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">

            <h5 class="card-title">
                Historique des achats de {{ $fournisseur->nom }}
            </h5>

            <div class="table-responsive">
                <table class="table table-striped datatable">
                    <thead>
                        <tr>
                            <th>N° Achat</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if($achats->count() > 0)
                            @foreach($achats as $achat)
                                <tr>
                                    <td>#{{ $achat->id }}</td>
                                    <td>{{ $achat->date }}</td>
                                    <td>{{ number_format($achat->total, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        @if($achat->statut == 'payee')
                                            <span class="badge bg-success">Payée</span>
                                        @elseif($achat->statut == 'annulee')
                                            <span class="badge bg-danger">Annulée</span>
                                        @else
                                            <span class="badge bg-warning">En attente</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="text-center">Aucun achat trouvé.</td>
                            </tr>
                        @endif
                </table>
            </div>

            <a href="{{ route('fournisseurs.index') }}" class="btn btn-secondary">
                Retour
            </a>

        </div>
    </div>
</section>

@endsection