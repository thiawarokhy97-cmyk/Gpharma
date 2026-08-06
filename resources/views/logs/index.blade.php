@extends('layouts.app')

@section('title', 'Journal des activités')

@section('content')

<div class="pagetitle">

    <h1>Journal des activités</h1>

</div>

<section class="section">

<div class="card">

<div class="card-header">

Historique des actions

</div>

<div class="card-body">

<table class="table table-striped table-bordered">

<thead>

<tr>

<th>#</th>

<th>Utilisateur</th>

<th>Action</th>

<th>Date</th>

</tr>

</thead>

<tbody>

@forelse($logs as $log)

<tr>

<td>{{ $loop->iteration }}</td>

<td>

{{ optional($log->causer)->name ?? 'Système' }}

</td>

<td>

{{ $log->description }}

</td>

<td>

{{ $log->created_at->format('d/m/Y H:i') }}

</td>

</tr>

@empty

<tr>

<td colspan="4" class="text-center">

Aucune activité enregistrée.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</section>

@endsection