@extends('layouts.master')
@section('css')
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    
    <style>
        .sortable-ghost {
            background-color: #f0f0f0;
            opacity: 0.7;
        }

    </style>
@endsection
@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">Modifier la Packing List</div>
            <div class="card-body">
                <form id="packing-list-edit-form">
                    @csrf
                    @method('PUT')

                    <input type="hidden" id="packing-list-id" value="{{ $packingList->id }}">
                    <input type="hidden" name="deleted_items" id="deleted-items-edit">

                    {{-- Champ principaux --}}
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Container</label>
                            <input type="text" class="form-control" name="container" value="{{ $packingList->container }}"  required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Client</label>
                            <input type="text" class="form-control" name="client" value="{{ $packingList->client }}"required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Proforma</label>
                            <input type="text" class="form-control" name="proforma" value="{{ $packingList->proforma}}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" name="date"
                                value="{{ \Carbon\Carbon::parse($packingList->date)->format('Y-m-d') }}" required>
                        </div>

                    </div>

                    {{-- Tableau des items --}}
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="items-table-edit">
                            <thead>
                                <tr>
                                    <th>PAL N°</th>
                                    <th>TYPE PAL</th> 
                                    <th>PAL KGS</th>
                                    <th style="width:50%">DESIGNATION</th>
                                    <th>QUANTITY</th>
                                    <th>BOXES</th>
                                    <th>PIECES</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="items-body-edit">
                                @foreach($packingList->items as $index => $item)
                                <tr>
                                    @if(isset($item->id))
                                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                    @endif
                                    <td><input type="text" class="form-control pal-no-field" name="items[{{ $index }}][pal_no]" value="{{ $item->pal_no }}" required></td>
                                    <td>
                                        <select class="form-control" name="items[{{ $index }}][type_pal]">
                                            <option value="_" {{ $item->type_pal == '_' ? 'selected' : '' }}>_</option>
                                            <option value="ER" {{ $item->type_pal == 'ER' ? 'selected' : '' }}>ER</option>
                                        </select>
                                    </td>
                                    <td><input type="number" step="0.01" class="form-control" name="items[{{ $index }}][pal_kgs]" value="{{ $item->pal_kgs }}"></td>
                                    <td><input type="text" class="form-control designation-input" name="items[{{ $index }}][designation]" value="{{ $item->designation }}" required></td>
                                    <td><input type="number" class="form-control quantity-field" name="items[{{ $index }}][quantity]" value="{{ $item->quantity }}" readonly></td>
                                    <td><input type="number" class="form-control boxes-field" name="items[{{ $index }}][boxes]" value="{{ $item->boxes }}"></td>
                                    <td><input type="number" class="form-control pieces-field" name="items[{{ $index }}][pieces]" value="{{ $item->pieces }}"></td>
                                    <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <input type="number" id="row-count-input" class="form-control d-inline-block me-2" style="width: 100px;" placeholder="Nb lignes" min="1" value="1">
                            <button type="button" class="btn btn-secondary me-2" id="add-row-edit">Ajouter</button>
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>


                        <a href="{{ route('packing-lists.index') }}" class="btn btn-secondary">Fermer</a>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('input', function (e) {
    if (e.target.classList.contains('designation-input')) {
        let input = e.target;
        let query = input.value;

        if (query.length < 2) return;
         fetch(`/box-quantities/contained?name=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
            const row = e.target.closest('tr');
            const piecesInput = row.querySelector('.pieces-field');
            if (piecesInput) {
                piecesInput.value = data.contained_quantity || 0;
                updateQuantity(row); // met aussi à jour le champ quantity
            }
        });


        fetch(`/packing-lists/search-products?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                let list = document.getElementById('designation-datalist');
                if (list) list.remove(); // remove old list

                list = document.createElement('datalist');
                list.id = 'designation-datalist';

                data.forEach(name => {
                    const option = document.createElement('option');
                    option.value = name;
                    list.appendChild(option);
                });

                document.body.appendChild(list);
                input.setAttribute('list', 'designation-datalist');
            });
    }
});
</script>
<script>
let rowIdx = {{ count($packingList->items) }};

// Activer le tri des lignes dans la page d'édition
new Sortable(document.getElementById('items-body-edit'), {
    animation: 150,
    handle: 'td',
    ghostClass: 'sortable-ghost'
});


// Ajouter une nouvelle ligne
/* document.getElementById('add-row-edit').addEventListener('click', function() {
    const tbody = document.getElementById('items-body-edit');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="form-control pal-no-field" name="items[${rowIdx}][pal_no]" required></td>
        <td><input type="number" step="0.01" class="form-control" name="items[${rowIdx}][pal_kgs]"></td>
        <td><input type="text" class="form-control designation-input" name="items[${rowIdx}][designation]" required></td>
        <td><input type="number" class="form-control quantity-field" name="items[${rowIdx}][quantity]" readonly></td>
        <td><input type="number" class="form-control boxes-field" name="items[${rowIdx}][boxes]"></td>
        <td><input type="number" class="form-control pieces-field" name="items[${rowIdx}][pieces]" value="48"></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
    `;
    tbody.appendChild(tr);
    rowIdx++;
    sortAllRowsByPalNoEdit();
}); */

document.getElementById('add-row-edit').addEventListener('click', function () {
    const tbody = document.getElementById('items-body-edit');
    const countInput = document.getElementById('row-count-input');
    const numRowsToAdd = parseInt(countInput.value) || 1;

    for (let i = 0; i < numRowsToAdd; i++) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="form-control pal-no-field" name="items[${rowIdx}][pal_no]" required></td>
            <td>
                <select class="form-control" name="items[${rowIdx}][type_pal]">
                    <option value="_" selected>_</option>
                    <option value="ER">ER</option>
                </select>
            </td>
            <td><input type="number" step="0.01" class="form-control" name="items[${rowIdx}][pal_kgs]"></td>
            <td><input type="text" class="form-control designation-input" name="items[${rowIdx}][designation]" required></td>
            <td><input type="number" class="form-control quantity-field" name="items[${rowIdx}][quantity]" readonly></td>
            <td><input type="number" class="form-control boxes-field" name="items[${rowIdx}][boxes]"></td>
            <td><input type="number" class="form-control pieces-field" name="items[${rowIdx}][pieces]" value="48"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
        `;
        tbody.appendChild(tr);
        rowIdx++;
    }

    sortAllRowsByPalNoEdit();
});


// Supprimer une ligne
document.getElementById('items-table-edit').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-row')) {
        const row = e.target.closest('tr');
        const idInput = row.querySelector('input[name*="[id]"]');
        if (idInput) {
            // Add the ID to the deleted_items hidden input
            let deleted = document.getElementById('deleted-items-edit').value;
            let ids = deleted ? deleted.split(',') : [];
            ids.push(idInput.value);
            document.getElementById('deleted-items-edit').value = ids.join(',');
        }
        row.remove();
    }
});

// Calcul automatique de quantity
function updateQuantity(row) {
    const boxesInput = row.querySelector('.boxes-field');
    const piecesInput = row.querySelector('.pieces-field');
    const quantityInput = row.querySelector('.quantity-field');

    if (!boxesInput || !piecesInput || !quantityInput) return;

    const boxes = parseInt(boxesInput.value);
    const pieces = parseInt(piecesInput.value);

    if (isNaN(boxes) || boxes === 0) {
        quantityInput.value = isNaN(pieces) ? 0 : pieces;
    } else {
        quantityInput.value = boxes * (isNaN(pieces) ? 0 : pieces);
    }
}

function sortAllRowsByPalNoEdit() {
    const tbody = document.getElementById('items-body-edit');
    const rows = Array.from(tbody.querySelectorAll('tr'));

    const filled = rows.filter(row => {
        const pal = row.querySelector('.pal-no-field')?.value.trim();
        return pal !== '' && pal !== '0';
    });

    const zeros = rows.filter(row => {
        const pal = row.querySelector('.pal-no-field')?.value.trim();
        return pal === '0';
    });

    const empty = rows.filter(row => {
        const pal = row.querySelector('.pal-no-field')?.value.trim();
        return pal === '';
    });

    filled.sort((a, b) => {
        const valA = a.querySelector('.pal-no-field').value.trim();
        const valB = b.querySelector('.pal-no-field').value.trim();
        return Number(valA) - Number(valB);
    });

    tbody.innerHTML = '';
    [...filled, ...zeros, ...empty].forEach(row => tbody.appendChild(row));
}



document.getElementById('items-table-edit').addEventListener('input', handleQuantityChange);
document.getElementById('items-table-edit').addEventListener('change', handleQuantityChange);

function handleQuantityChange(e) {
    if (e.target.classList.contains('boxes-field') || e.target.classList.contains('pieces-field')) {
        const row = e.target.closest('tr');
        updateQuantity(row);
    }
}


// Envoi du formulaire en AJAX
document.getElementById('packing-list-edit-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const id = document.getElementById('packing-list-id').value;
    const form = e.target;
    // 🔄 Trie les lignes avant envoi
    sortAllRowsByPalNoEdit();

    const formData = new FormData(form);

    fetch(`/packing-lists/${id}`, {
        method: 'POST', // Laravel accepte POST + _method=PUT
        headers: {
            'X-CSRF-TOKEN': formData.get('_token')
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Packing List mise à jour avec succès ✅');
            window.location.href = '/packing-lists';
        } else {
            alert(data.message || 'Erreur lors de la mise à jour ❌');
        }
    })
    .catch(() => alert('Erreur serveur lors de la mise à jour ❌'));
});

// 🔄 Calculer automatiquement les quantités à l'ouverture de la page
window.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#items-body-edit tr').forEach(row => {
        updateQuantity(row);
    });
});


// Mise à jour immédiate des quantités au chargement
document.querySelectorAll('#items-body-edit tr').forEach(updateQuantity);
// Réagir à tout changement sur les champs boxes et pieces
const tableEdit = document.getElementById('items-table-edit');
tableEdit.addEventListener('input', handleQuantityChange);
tableEdit.addEventListener('change', handleQuantityChange);

function handleQuantityChange(e) {
    if (
        e.target.classList.contains('boxes-field') ||
        e.target.classList.contains('pieces-field')
    ) {
        const row = e.target.closest('tr');
        updateQuantity(row);
    }
}
</script>
@endsection
