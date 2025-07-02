@extends('layouts.master')
<head><meta name="csrf-token" content="{{ csrf_token() }}"></head>
@section('css')
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    
    <style>
        .designation-input {
            min-width: 260px;
        }
        .small-input {
            width: 90px !important;
            max-width: 100%;
        }

        /* Optionnel : Forcer une table responsive en scroll */
        #items-table {
            min-width: 900px;
        }
        .sortable-ghost {
            background-color: #f0f0f0;
            opacity: 0.7;
        }
        #packingListsTable td, #packingListsTable th {
            padding-top: 6px !important;
            padding-bottom: 6px !important;
            font-size: 13px;
            vertical-align: middle !important;
            text-align: center;
        }
        
        .btn-sm i {
            font-size: 1rem;
        }
        .btn-sm {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 6px;
        }
        td.text-center .btn-sm:not(:last-child) {
            margin-right: 4px;
        }
        #packingListsTable td .btn-sm {
            margin: 0 2px;
        }
         .table thead th {
            font-weight: 800 !important;     /* gras fort */
            font-size: 10px !important;      /* plus grand */
            color: #212529 !important;       /* texte foncé */
            background-color: #b4b0b0 !important; /* gris clair optionnel */
            vertical-align: middle !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
            text-transform: uppercase;       /* optionnel : tout en majuscules */
        }






    </style>
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Packing Lists</h4>
            </div>
        </div>
    </div>
@endsection

@section('content')
        <div class="row row-sm">
            <div class="col-xl-12">
                <!-- Bouton pour ouvrir la modale -->
                <div class="d-flex justify-content-between align-items-center mb-4">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#createPackingListModal">
                Nouvelle Packing List
            </button>
            <div style="width: 300px;">
                <input type="text" id="searchInput" class="form-control" placeholder="Rechercher...">
            </div>
        </div>

        <!-- Modal de création -->
        <div class="modal fade" id="createPackingListModal" tabindex="-1" role="dialog"
            aria-labelledby="createPackingListModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createPackingListModalLabel">Nouvelle Packing List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        @include('packing-lists.form') {{-- on insère le formulaire --}}
                    </div>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-header">Packing Lists enregistrées</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle" id="packingListsTable">
                        <thead>
                            <tr>
                                <th>Proforma</th>
                                <th>Container</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($packingLists as $packingList)
                            <tr>
                                <td>{{ $packingList->proforma }}</td>
                                <td>{{ $packingList->container }}</td>
                                <td>{{ $packingList->client }}</td>
                                <td>{{ $packingList->date->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('packing-lists.export', $packingList->id) }}" class="btn btn-success btn-sm" title="Exporter Excel">
                                        <i class="bi bi-file-earmark-excel"></i>
                                    </a>
                                    <a href="{{ route('packing-lists.print', $packingList->id) }}" class="btn btn-info btn-sm" title="Imprimer" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <a href="{{ route('packing-lists.edit', $packingList->id) }}" class="btn btn-warning btn-sm" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="{{ route('packing-lists.show', $packingList->id) }}" class="btn btn-primary btn-sm" title="Afficher">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button onclick="deletePackingList({{ $packingList->id }})" class="btn btn-danger btn-sm" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Aucune Packing List enregistrée.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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
let rowIdx = 0;

// Fonction pour ajouter une ligne au tableau
function addRow() {
    const tbody = document.getElementById('items-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="form-control small-input pal-no-field" name="items[${rowIdx}][pal_no]" required autocomplete="off"></td>
        <td><input type="number" step="0.01" class="form-control small-input" name="items[${rowIdx}][pal_kgs]" autocomplete="off"></td>
        <td><input type="text" class="form-control designation-input" name="items[${rowIdx}][designation]" required autocomplete="off"></td>
        <td><input type="number" class="form-control small-input quantity-field" name="items[${rowIdx}][quantity]" readonly autocomplete="off"></td>
        <td><input type="number" class="form-control small-input boxes-field" name="items[${rowIdx}][boxes]" autocomplete="off"></td>
        <td><input type="number" class="form-control small-input pieces-field" name="items[${rowIdx}][pieces]" autocomplete="off" value="48"></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
    `;
    tbody.appendChild(tr);
    rowIdx++;
}
// Quand la modale s'ouvre, on ajoute 10 lignes si le tableau est vide
$('#createPackingListModal').on('shown.bs.modal', function () {
    const form = document.getElementById('packing-list-form');

    // 1. Réinitialise les champs principaux
    form.reset();

    // 2. Vide les lignes existantes
    const tbody = document.getElementById('items-body');
    tbody.innerHTML = '';

    // 3. Réinitialise l'index des lignes si nécessaire
    rowIdx = 0;

    // 4. Ajoute 10 lignes vides comme au démarrage
    for (let i = 0; i < 10; i++) {
        addRow();
    }
    // Forcer le calcul des quantités si pieces est prérempli
    document.querySelectorAll('#items-body tr').forEach(row => {
        updateQuantity(row);
    });

});

// Activer le tri des lignes dans la création
new Sortable(document.getElementById('items-body'), {
    animation: 150,
    handle: 'td',
    ghostClass: 'sortable-ghost'
});


document.getElementById('add-row').addEventListener('click', function() {
    const tbody = document.getElementById('items-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="form-control small-input pal-no-field" name="items[${rowIdx}][pal_no]" required autocomplete="off"></td>
        <td><input type="number" step="0.01" class="form-control small-input" name="items[${rowIdx}][pal_kgs]" autocomplete="off"></td>
        <td><input type="text" class="form-control designation-input" name="items[${rowIdx}][designation]" required autocomplete="off"></td>
        <td><input type="number" class="form-control small-input quantity-field" name="items[${rowIdx}][quantity]" readonly autocomplete="off"></td>
        <td><input type="number" class="form-control small-input boxes-field" name="items[${rowIdx}][boxes]" autocomplete="off"></td>
        <td><input type="number" class="form-control small-input pieces-field" name="items[${rowIdx}][pieces]" autocomplete="off" value="48"></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
    `;
    tbody.appendChild(tr);
    rowIdx++;
    sortAllRowsByPalNo();
});

document.getElementById('items-table').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-row')) {
        e.target.closest('tr').remove();
    }
});

// Fonction de calcul automatique de la quantité
function updateQuantity(row) {
    const boxesInput = row.querySelector('.boxes-field');
    const piecesInput = row.querySelector('.pieces-field');
    const quantityInput = row.querySelector('.quantity-field');

    if (!boxesInput || !piecesInput || !quantityInput) return;

    const boxes = parseInt(boxesInput.value);
    const pieces = parseInt(piecesInput.value);

    if (isNaN(boxes)) {
        // Si BOXES est vide ou invalide, on fait quantity = pieces
        quantityInput.value = isNaN(pieces) ? 0 : pieces;
    } else {
        // Sinon, quantity = boxes * pieces
        quantityInput.value = boxes * (isNaN(pieces) ? 0 : pieces);
    }
}


document.getElementById('items-table').addEventListener('input', function(e) {
    if (e.target.classList.contains('boxes-field') || e.target.classList.contains('pieces-field')) {
        const row = e.target.closest('tr');
        updateQuantity(row);
    }
});

// Initialiser la première ligne
window.addEventListener('DOMContentLoaded', function() {
    const firstRow = document.querySelector('#items-body tr');
    if (firstRow) {
        const boxes = firstRow.querySelector('.boxes-field');
        const pieces = firstRow.querySelector('.pieces-field');
        boxes && boxes.addEventListener('input', () => updateQuantity(firstRow));
        pieces && pieces.addEventListener('input', () => updateQuantity(firstRow));
    }
});

document.getElementById('packing-list-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    fetch("{{ route('packing-lists.store') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': formData.get('_token'),
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Erreur lors de l\'enregistrement.');
        }
    })
    .catch(() => alert('Erreur lors de l\'enregistrement.'));
});
</script>
<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#packingListsTable tbody tr');

        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
</script>
<script>
    // Insère une ligne TR à la bonne position selon son PAL N°
    function insertRowInOrder(row) {
        const tbody   = document.getElementById('items-body');
        const rows    = Array.from(tbody.querySelectorAll('tr')).filter(r => r !== row);

        const curValRaw = row.querySelector('.pal-no-field')?.value.trim() || '';
        const curVal    = isNaN(curValRaw) ? curValRaw : Number(curValRaw);

        // Cherche la première ligne dont la valeur PAL N° est > à la nôtre
        let insertBeforeRow = null;

        for (const r of rows) {
            const valRaw = r.querySelector('.pal-no-field')?.value.trim() || '';
            const val    = isNaN(valRaw) ? valRaw : Number(valRaw);

            if (curVal < val) {           // ordre croissant
                insertBeforeRow = r;
                break;
            }
        }

        if (insertBeforeRow) {
            tbody.insertBefore(row, insertBeforeRow);
        } else {
            tbody.appendChild(row);       // va en bas si c’est le plus grand
        }
    }

    function sortAllRowsByPalNo() {
        const tbody = document.getElementById('items-body');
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

        // Trie les PAL N° >= 1
        filled.sort((a, b) => {
            const valA = a.querySelector('.pal-no-field')?.value.trim();
            const valB = b.querySelector('.pal-no-field')?.value.trim();

            if (!isNaN(valA) && !isNaN(valB)) {
                return Number(valA) - Number(valB);
            }

            return valA.localeCompare(valB);
        });
        tbody.innerHTML = '';
        [...filled, ...zeros, ...empty].forEach(row => tbody.appendChild(row));
    }


</script>
<script>
    function deletePackingList(id) {
        if (!confirm("Confirmer la suppression de cette Packing List ?")) return;

        fetch(`/packing-lists/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message || 'Supprimé avec succès');
                window.location.reload();
            } else {
                alert(data.message || 'Échec de la suppression');
            }
        })
        .catch(() => alert('Erreur serveur'));
    }

    window.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#items-body tr').forEach(row => {
            updateQuantity(row);
        });
    });

</script>





@endsection 