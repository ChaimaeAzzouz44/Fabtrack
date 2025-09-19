@extends('layouts.master')

@section('css')
   <style>
            .table thead th {
            font-weight: 800 !important;
            font-size: 10px !important;
            color: #212529 !important;
            background-color: #b4b0b0 !important;
            vertical-align: middle !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
            text-transform: uppercase;
        }
        .table td,
        .table th {
            vertical-align: top;
            white-space: normal;
            word-break: break-word;
        }

        .table th:nth-child(1),
        .table td:nth-child(1) {
            width: 15%;
            min-width: 150px;
        }

        .table th:nth-child(2),
        .table td:nth-child(2) {
            width: 40%;
        }

        .table th:nth-child(3),
        .table td:nth-child(3) {
            width: 30%;
        }

        .table th:nth-child(4),
        .table td:nth-child(4) {
            width: 10%;
            text-align: center;
        }
        .table td,
        .table th {
            border-right: 1px solid #ccc !important;
            vertical-align: top;
            white-space: normal;
            word-break: break-word;
        }

        /* Supprimer la bordure droite sur la dernière colonne */
        .table td:last-child,
        .table th:last-child {
            border-right: none !important;
        }



    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto"></h4><span class="text-muted mt-1 tx-13 mr-2 mb-0"></span>
            </div>
        </div>

    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row opened -->
    <div class="row row-sm">
        <!--div-->
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    @if (session('success'))
                        <p style="color: green;">{{ session('success') }}</p>
                    @endif

                    @if ($errors->any())
                        <div style="color: red;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between">
                        <a class="btn ripple btn-primary" data-target="#addClientModal" data-toggle="modal" href="">Ajouter un client  </a>
                        <i class="mdi mdi-dots-horizontal text-gray"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mg-b-0 text-md-nowrap">
                            <thead>
                            <tr>
                                <th>Client</th>
                                <th>Instruction production</th>
                                <th>Instruction logistique</th>
                                <th>Action</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($clients as $client)
                                <tr>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->instruction }}</td>
                                    <td>{{ $client->instruction_logistique }}</td>
                                    <td>
                                        <!-- Edit Button -->
                                        <button data-target="#editModal{{ $client->id }}" data-toggle="modal" class="btn btn-success btn-sm" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this client?')" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>
                                        </a>

                                    </td>
                                </tr>

                                <!-- Edit Modal for Each Client -->
                                <div class="modal fade" id="editModal{{ $client->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $client->id }}" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <!-- Update Form -->
                                                <form action="{{ route('clients.update', $client) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="form-group">
                                                        <label for="name{{ $client->id }}">Raison social</label>
                                                        <input type="text" id="name{{ $client->id }}" name="name" class="form-control" value="{{ old('name', $client->name) }}" required>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="instruction{{ $client->id }}">Instruction production</label>
                                                        <textarea id="instruction{{ $client->id }}" name="instruction" class="form-control" required>{{ old('instruction', $client->instruction) }}</textarea>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="instruction_logistique{{ $client->id }}">Instruction logistique</label>
                                                        <textarea id="instruction_logistique{{ $client->id }}" name="instruction_logistique" class="form-control" required>{{ old('instruction_logistique', $client->instruction_logistique) }}</textarea>
                                                    </div>

                                                    <button type="submit" class="btn btn-primary">Modifier Client</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @endforeach

                            </tbody>
                        </table>
                    </div><!-- bd -->
                </div><!-- bd -->
            </div><!-- bd -->
        </div>
        <!--/div-->
        <div class="modal fade" id="addClientModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addClientModalLabel">Ajouter Client</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('clients.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="name">Raison social</label>
                                <input type="text" id="name" name="name" class="form-control"  required>
                            </div>
                            <div class="form-group">
                                <label for="instruction">Instruction</label>
                                <input type="text" id="instruction" name="instruction" class="form-control"  required>
                            </div>
                            <div class="form-group">
                                <label for="instruction">Instruction logistique</label>
                                <input type="text" id="instruction_logistique" name="instruction_logistique" class="form-control"  required>
                            </div>
                            <button type="submit" class="btn btn-primary">Ajouter Client</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- /row -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->






@endsection
@section('js')
@endsection
