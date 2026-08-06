@extends('layouts.app')

@section('content')
<main id="main" class="main">

<div class="pagetitle">
    <h1>Ajouter Achat</h1>
</div>

<form action="{{ route('achats.store') }}" method="POST">
    @csrf

    {{-- Fournisseur --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Fournisseur</label>
        <select name="id_fournisseur" class="form-control" required>
            <option value="">-- Choisir --</option>
            @foreach($fournisseurs as $f)
                <option value="{{ $f->id }}">{{ $f->nom }}</option>
            @endforeach
        </select>
    </div>

    <hr>

    <h4>Produits</h4>

    <table class="table" id="table-produits">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody></tbody>
    </table>

    <button type="button" class="btn btn-primary" onclick="addRow()">
        + Ajouter produit
    </button>

    <br><br>

    <h5>Total : <span id="total">0</span> FCFA</h5>

    <br>

    <button class="btn btn-success">
        Enregistrer
    </button>

</form>

</main>

{{-- JS --}}
<script>
let produits = @json($produits);
let total = 0;

function addRow() {
    let options = '';

    produits.forEach(p => {
        options += `<option value="${p.id}">${p.nom}</option>`;
    });

    let row = `
    <tr>
        <td>
            <select name="produit_id[]" class="form-control">
                ${options}
            </select>
        </td>

        <td>
            <input type="number" name="quantite[]" class="form-control" oninput="calculate()">
        </td>

        <td>
            <input type="number" name="prix_unitaire[]" class="form-control" oninput="calculate()">
        </td>

        <td>
            <button type="button" class="btn btn-danger"
            onclick="this.parentElement.parentElement.remove(); calculate();">
                X
            </button>
        </td>
    </tr>
    `;

    document.querySelector("#table-produits tbody").insertAdjacentHTML('beforeend', row);
}

function calculate() {
    let rows = document.querySelectorAll("#table-produits tbody tr");
    total = 0;

    rows.forEach(row => {
        let qte = row.querySelector('[name="quantite[]"]')?.value || 0;
        let prix = row.querySelector('[name="prix_unitaire[]"]')?.value || 0;

        total += qte * prix;
    });

    document.getElementById("total").innerText = total;
}
</script>

@endsection