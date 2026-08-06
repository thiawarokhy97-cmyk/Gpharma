@extends('layouts.app')

@section('content')

<div class="pagetitle">
    <h1>Historique des ventes</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('fournisseurs.index') }}">clients</a>
            </li>
            <li class="breadcrumb-item active">Historique des ventes</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">

            <h5 class="card-title">
                Historique des ventes de {{ $client->nom }}
            </h5>

            <div class="table-responsive">
                {{ dd($ventes) }}
                <table class="table table-striped datatable">
                    <thead>
                        <tr>
                            <th>N° Vente</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                 <tbody>

            @if($ventes->count() > 0)

                @foreach($ventes as $vente)

                    <tr>
                        <td>
                            #{{ $vente->id }}
                        </td>

                        <td>
                            {{ $vente->date }}
                        </td>

                        <td>
                            {{ number_format($vente->total, 0, ',', ' ') }} FCFA
                        </td>

                        <td>
                            @if($vente->statut == 'payee')
                                <span class="badge bg-success">
                                    Payée
                                </span>
                            @elseif($vente->statut == 'annulee')
                                <span class="badge bg-danger">
                                    Annulée
                                </span>
                            @else
                                <span class="badge bg-warning">
                                    En attente
                                </span>
                            @endif
                        </td>
                    </tr>

                @endforeach

            @else

                <tr>
                    <td colspan="4" class="text-center">
                        Aucune vente enregistrée pour ce client.
                    </td>
                </tr>

            @endif

            </tbody>
                </table>
            </div>

            <a href="{{ route('ventes.index') }}" class="btn btn-secondary">
                Retour
            </a>

        </div>
    </div>
</section>

@endsection