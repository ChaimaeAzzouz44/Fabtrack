@extends('layouts.master')

@section('css')
<link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
 <style>
            table.dataTable thead th {
            font-weight: 800 !important;
            font-size: 10px !important;
            color: #212529 !important;
            background-color: #b4b0b0 !important;
            vertical-align: middle !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
            text-transform: uppercase;
            
        }
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <h4 class="content-title mb-0 my-auto">Suivi de la Fabrication</h4>
    </div>
</div>
@endsection

@section('content')
<div class="row row-sm">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">

                {{-- Filtres personnalisés --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="dateFilter">📅 Filtrer par date :</label>
                        <input type="date" id="dateFilter" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="chefFilter">👨‍🏭 Filtrer par chef de chaîne :</label>
                        <select id="chefFilter" class="form-control">
                            <option value="">Tous les chefs</option>
                            @foreach ($chefs as $chef)
                                <option value="{{ $chef->chaine_id }}">{{ $chef->chef_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="fabricationTable">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Commande</th>
                                <th>Nom du produit</th>
                                <th>Chaîne</th>
                                <th>Date début</th>
                                <th>QTÉ PF</th>
                                <th>QTÉ SET</th>
                                <th>QTÉ TESTEUR</th>
                                <th>Temps de fabrication</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                            <tr>
                                <td>{{ $item->client_name }}</td>
                                <td>{{ $item->saleOrderId }}</td>
                                <td>{{ $item->prod_name }}</td>
                                <td>{{ $item->chaineID }}</td>
                                <td>{{ $item->created_date }}</td>
                                <td>{{ $item->pf_done ?? 0 }} / {{ $item->pf_total ?? 0 }}</td>
                                <td>{{ $item->set_done ?? 0 }} / {{ $item->set_total ?? 0 }}</td>
                                <td>{{ $item->tester_done ?? 0 }} / {{ $item->tester_total ?? 0 }}</td>
                                <td>{{ $item->fab_time }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function () {
    let table = $('#fabricationTable').DataTable({
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.21/i18n/French.json"
        },
        pageLength: 100
    });

    // Filtres personnalisés
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        const dateFilter = $('#dateFilter').val();
        const chaineFilter = $('#chefFilter').val(); // Attention ici

        const rowDate = data[4]; // Colonne Date
        const rowChaine = data[3]; // Colonne Chaîne (Numéro)

        let dateMatch = true;
        let chaineMatch = true;

        if (dateFilter) {
            dateMatch = rowDate === dateFilter;
        }

        if (chaineFilter) {
            chaineMatch = rowChaine === chaineFilter;
        }

        return dateMatch && chaineMatch;
    });

    $('#dateFilter, #chefFilter').on('change', function () {
        table.draw();
    });
});

</script>
@endsection
