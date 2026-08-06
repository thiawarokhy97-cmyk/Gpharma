@extends('layouts.app')

@section('content')

<h3>Annuler / Rembourser la vente #{{ $vente->id }}</h3>

<p>
Voulez-vous vraiment annuler cette vente ?
</p>

<form action="{{ route('ventes.effectuerRemboursement',$vente->id) }}" method="POST">

@csrf

<button class="btn btn-danger">
    Confirmer le remboursement
</button>

<a href="{{ route('ventes.index') }}" class="btn btn-secondary">
    Retour
</a>

</form>

@endsection