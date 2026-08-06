@extends('layouts.app')

@section('content')
<main id="main" class="main">

<div class="pagetitle">
    <h1>Nouvelle Vente (POS)</h1>
</div>

<form action="{{ route('ventes.store') }}" method="POST">
    @csrf

    {{-- CLIENT --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Client</label>
        <select name="client_id" class="form-control" required>
            <option value="">-- Choisir un client --</option>
            @foreach($clients as $c)
                <option value="{{ $c->id }}">{{ $c->nom }}</option>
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
                <th>Sous-total</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody></tbody>
    </table>
    <select id="produit-template" class="form-control d-none">
    <option value="">-- Choisir un produit --</option>
    @foreach($produits as $p)
        <option value="{{ $p->id }}" 
            data-prix="{{ $p->prix }}">
            {{ $p->nom }}
        </option>
    @endforeach
</select>

    <button type="button" class="btn btn-primary" onclick="addRow()">
        + Ajouter produit
    </button>

    <hr>

    {{-- TOTAL --}}
    <h4>Total : <span id="total_affichage">0</span> FCFA</h4>
    <input type="hidden" name="total" id="total_input">

    {{-- PAIEMENT --}}
    <div class="row mt-3">

        <div class="col-md-6">
            <label>Montant reçu</label>
            <input type="number" id="montant_recu" name="montant_recu" class="form-control" oninput="calculateChange()">
        </div>

        <div class="col-md-6">
            <label>Monnaie rendue</label>
            <input type="number" id="monnaie_rendue" name="monnaie_rendue" class="form-control" readonly>
        </div>

    </div>

    <br>

    <button class="btn btn-success">
        Valider la vente
    </button>

</form>

</main>

{{-- JS --}}
<script>
let produits = @json($produits);
let total = 0;

function addRow() {
    let options = `<option value="">-- Choisir un produit --</option>`;
    

    produits.forEach(p => {
        options += `<option value="${p.id}" data-prix="${p.prix_vente}">
                        ${p.nom}
                    </option>`;
    });

    let row = `
    <tr>

        <td>
            <select name="produit_id[]" class="form-control" onchange="updatePrice(this)">
                ${options}
            </select>
        </td>

        <td>
            <input type="number" name="quantite[]" class="form-control" value="1" oninput="calculate()">
        </td>

        <td>
            <input type="number" name="prix_unitaire[]" class="form-control" oninput="calculate()">
        </td>

        <td>
            <input type="number" name="sous_total[]" class="form-control" readonly>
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

function updatePrice(select) {
    let prix = select.options[select.selectedIndex].dataset.prix;
    let row = select.closest('tr');

    row.querySelector('[name="prix_unitaire[]"]').value = prix;

    calculate();
}

function calculate() {

    let rows = document.querySelectorAll("#table-produits tbody tr");

    total = 0;

    rows.forEach(row => {

        let qte = row.querySelector('[name="quantite[]"]').value || 0;
        let prix = row.querySelector('[name="prix_unitaire[]"]').value || 0;

        let sousTotal = qte * prix;

        row.querySelector('[name="sous_total[]"]').value = sousTotal;

        total += sousTotal;
    });

    document.getElementById("total_input").value = total;
    document.getElementById("total_affichage").innerText = total;

    calculateChange();
}

function calculateChange() {

    let montant = document.getElementById("montant_recu").value || 0;
    let totalVente = document.getElementById("total_input").value || 0;

    let rendu = montant - totalVente;

    document.getElementById("monnaie_rendue").value = rendu;
}
</script>

@endsection