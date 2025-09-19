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

        .dropdown-menu {
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            background-color: white;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            color: #212529;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item:focus {
            background-color: #e9ecef;
            outline: none;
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
            aria-labelledby="createPackingListModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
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
                                <th>Client</th>
                                <th>Container</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($packingLists as $packingList)
                            <tr>
                                <td>{{ $packingList->proforma }}</td>
                                <td>{{ $packingList->client }}</td>
                                <td>{{ $packingList->container }}</td>
                                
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
// Fonction pour ajouter une ligne au tableau
function addRow() {
    const tbody = document.getElementById('items-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" class="form-control small-input pal-no-field" name="items[${rowIdx}][pal_no]" required autocomplete="off"></td>
       <td>
            <select class="form-control" name="items[${rowIdx}][type_pal]">
                <option value="_">_</option>
                <option value="ER">ER</option>
            </select>
        </td>
        <td><input type="number" step="0.01" class="form-control small-input" name="items[${rowIdx}][pal_kgs]" autocomplete="off"></td>
        <td><input type="text" class="form-control designation-input" name="items[${rowIdx}][designation]" required autocomplete="off"></td>
        <td><input type="number" class="form-control small-input quantity-field" name="items[${rowIdx}][quantity]" readonly autocomplete="off"></td>
        <td><input  type="number" class="form-control small-input boxes-field" name="items[${rowIdx}][boxes]" autocomplete="off" ></td>
        <td><input type="number" class="form-control small-input pieces-field" name="items[${rowIdx}][pieces]" value="48" ></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
    `;
    tbody.appendChild(tr);
    rowIdx++;
    //sortAllRowsByPalNoEdit();
}


// Quand la modale s'ouvre, on ajoute 30 lignes si le tableau est vide
$('#createPackingListModal').on('shown.bs.modal', function () {
    const form = document.getElementById('packing-list-form');

    // 1. Réinitialise les champs principaux
    form.reset();

    // 2. Vide les lignes existantes
    const tbody = document.getElementById('items-body');
    tbody.innerHTML = '';

    // 3. Réinitialise l'index des lignes si nécessaire
    rowIdx = 0;

    // 4. Ajoute 30 lignes vides comme au démarrage
    /* for (let i = 0; i < 30; i++) {
        addRow();
    } */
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
        <td>
            <select class="form-control" name="items[${rowIdx}][type_pal]">
                <option value="_">_</option>
                <option value="ER">ER</option>
            </select>
        </td>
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

// Ajoutez également un event listener pour gérer les changements de select
document.getElementById('items-table').addEventListener('change', function(e) {
    if (e.target.tagName === 'SELECT' && e.target.name && e.target.name.includes('[type_pal]')) {
        // Le select a changé, la valeur est automatiquement mise à jour
        console.log('Type PAL sélectionné:', e.target.value);
    }
});

// Fonction pour déboguer - ajoutez ceci temporairement pour vérifier
function debugFormData() {
    const form = document.getElementById('packing-list-form');
    const formData = new FormData(form);
    
    console.log('=== DEBUG FORM DATA ===');
    for (let [key, value] of formData.entries()) {
        if (key.includes('type_pal')) {
            console.log(key, '=', value);
        }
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


function addCustomRows() {
    const tbody = document.getElementById('items-body');
    if (!tbody) {
        alert('Le tableau n\'est pas encore chargé. Veuillez ouvrir la modale avant de générer les lignes.');
        return;
    }

    const count = parseInt(document.getElementById('linesCount').value);
    if (!isNaN(count) && count > 0) {
        for (let i = 0; i < count; i++) {
            addRow();
        }
        sortAllRowsByPalNo(); // Optionnel
    } else {
        alert('Veuillez saisir un nombre valide de lignes.');
    }
}

// ========================================
// FONCTION DROPDOWN POUR CHAMP CLIENT
// ========================================
document.addEventListener('DOMContentLoaded', function () {
    const clientInput = document.getElementById('client');
    const dropdown = document.getElementById('client-dropdown');
    
    if (clientInput && dropdown) {
        console.log('Client input found, setting up dropdown');
        
        // Cacher le dropdown quand on clique ailleurs
        document.addEventListener('click', function(e) {
            if (!clientInput.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
        
        clientInput.addEventListener('input', function () {
            const query = this.value.trim();
            
            console.log('Client input changed:', query);
            
            if (query.length < 2) {
                dropdown.style.display = 'none';
                return;
            }
            
            // Construction de l'URL avec le bon chemin
            const url = `${window.location.origin}/packing/designations?q=${encodeURIComponent(query)}`;
            console.log('Fetching from URL:', url);
            
            fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Data received:', data);
                
                // Vider le dropdown
                dropdown.innerHTML = '';
                
                if (data.length === 0) {
                    dropdown.style.display = 'none';
                    return;
                }
                
                // Ajouter les options
                data.forEach(designation => {
                    const item = document.createElement('button');
                    item.className = 'dropdown-item';
                    item.type = 'button';
                    item.textContent = designation;
                    
                    item.addEventListener('click', function() {
                        clientInput.value = designation;
                        dropdown.style.display = 'none';
                    });
                    
                    dropdown.appendChild(item);
                });
                
                // Afficher le dropdown
                dropdown.style.display = 'block';
            })
            .catch(error => {
                console.error('Error fetching client designations:', error);
                dropdown.style.display = 'none';
            });
        });
        
        // Gérer les touches fléchées et Enter
        clientInput.addEventListener('keydown', function(e) {
            const items = dropdown.querySelectorAll('.dropdown-item');
            let activeItem = dropdown.querySelector('.dropdown-item:focus');
            let activeIndex = activeItem ? Array.from(items).indexOf(activeItem) : -1;
            
            switch(e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    if (dropdown.style.display === 'block') {
                        activeIndex = activeIndex < items.length - 1 ? activeIndex + 1 : 0;
                        items[activeIndex]?.focus();
                    }
                    break;
                    
                case 'ArrowUp':
                    e.preventDefault();
                    if (dropdown.style.display === 'block') {
                        activeIndex = activeIndex > 0 ? activeIndex - 1 : items.length - 1;
                        items[activeIndex]?.focus();
                    }
                    break;
                    
                case 'Enter':
                    e.preventDefault();
                    if (activeItem) {
                        activeItem.click();
                    }
                    break;
                    
                case 'Escape':
                    dropdown.style.display = 'none';
                    break;
            }
        });
    } else {
        console.log('Client input or dropdown not found');
    }
});


</script>
@endsection 