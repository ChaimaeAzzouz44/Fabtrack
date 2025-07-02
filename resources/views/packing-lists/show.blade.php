@extends('layouts.master')
@section('css')
<style>
   
    .info-box {
        border: 2px solid #dee2e6;
        padding: 12px 18px;
        border-radius: 8px;
        background-color: #f8f9fa;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        font-size: 15px;
    }

    .info-box div {
        font-weight: 500;
    }
</style>
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <h4 class="content-title mb-0">Détail de la Packing List</h4>
        </div>
        <div>
            <a href="{{ route('packing-lists.index') }}" class="btn btn-secondary">← Retour</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="info-box mb-4">
            <div><strong>Proforma :</strong> {{ $packingList->proforma }}</div>
            <div><strong>Client :</strong> {{ $packingList->client }}</div>
            <div><strong>Container :</strong> {{ $packingList->container }}</div>
            <div><strong>Date :</strong> {{ $packingList->date->format('d/m/Y') }}</div>
        </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>PAL N°</th>
                            <th>PAL KGS</th>
                            <th>Désignation</th>
                            <th>Quantité</th>
                            <th>Boxes</th>
                            <th>Pièces</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($packingList->items as $item)
                            <tr>
                                <td>{{ $item->pal_no }}</td>
                                <td>{{ $item->pal_kgs }}</td>
                                <td>{{ $item->designation }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->boxes }}</td>
                                <td>{{ $item->pieces }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
