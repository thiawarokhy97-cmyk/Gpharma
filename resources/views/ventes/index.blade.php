@extends('layouts.app')

@section('content')

<div class="pagetitle">
    <h1>Liste des ventes</h1>

    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Accueil</a>
            </li>
            <li class="breadcrumb-item active">Ventes</li>
        </ol>
    </nav>
</div>

<section class="section">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Factures clients
            </h5>

            <a href="{{ route('ventes.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                Nouvelle vente
            </a>

        </div>

        <div class="card-body">

            <br>

            <table class="table table-bordered table-striped datatable">

                <thead class="table-light">

                <tr>

                    <th>N° Facture</th>

                    <th>Client</th>

                    <th>Date</th>

                    <th>Total</th>

                    <th>Montant reçu</th>

                    <th>Monnaie rendue</th>

                    <th>Statut</th>

                    <th width="220">Actions</th>

                </tr>

                </thead>

                <tbody>

                @forelse($ventes as $vente)

                    <tr>

                        <td>
                            FAC-{{ str_pad($vente->id,5,'0',STR_PAD_LEFT) }}
                        </td>

                        <td>

                            {{ $vente->client->nom ?? 'Client non défini' }}

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse($vente->date_vente)->format('d/m/Y H:i') }}

                        </td>

                        <td>

                            {{ number_format($vente->total,0,',',' ') }} FCFA

                        </td>

                        <td>

                            {{ number_format($vente->montant_recu,0,',',' ') }} FCFA

                        </td>

                        <td>

                            {{ number_format($vente->monnaie_rendue,0,',',' ') }} FCFA

                        </td>

                        <td>

                            @if($vente->statut=='en_cours')

                                <span class="badge bg-warning">
                                    En cours
                                </span>

                            @elseif($vente->statut=='payee')

                                <span class="badge bg-success">
                                    Payée
                                </span>

                            @elseif($vente->statut=='annulee')

                                <span class="badge bg-danger">
                                    Annulée
                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    {{ $vente->statut }}

                                </span>

                            @endif

                        </td>

                        <td>
                            <a href="{{ route('ventes.rembourser',$vente->id) }}" 
                               class="btn btn-danger">
                                Rembourser
                            </a>
    
                            <a href="{{ route('ventes.annuler',$vente->id) }}"
                               class="btn btn-success btn-sm">

                                Annuler

                            </a>

                            <a href="{{ route('ventes.show',$vente->id) }}"
                               class="btn btn-info btn-sm">

                                Voir

                            </a>

                            

                            <a href="{{ route('ventes.pdf',$vente->id) }}"
                               class="btn btn-warning btn-sm">

                              PDF

                            </a>

                           
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center">

                            Aucune vente enregistrée.

                        </td>

                    </tr>

                @endforelse

                </tbody>

                <tfoot>

                <tr>

                    <th colspan="3" class="text-end">

                        Total des ventes :

                    </th>

                    <th>

                        {{ number_format($ventes->sum('total'),0,',',' ') }} FCFA

                    </th>

                    <th colspan="4"></th>

                </tr>

                </tfoot>

            </table>

        </div>

    </div>

</section>

@endsection