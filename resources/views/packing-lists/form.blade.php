{{-- resources/views/packing-lists/_form.blade.php --}}
<form id="packing-list-form">
    @csrf
    <div class="row mb-3">
        <div class="col-md-3">
            <label for="container" class="form-label">Container</label>
            <input type="text" class="form-control" id="container" name="container" required autocomplete="off">
        </div>

        <div class="col-md-3">
            <label for="client" class="form-label">Client</label>
            <input type="text" class="form-control" id="client" name="client" required autocomplete="off">
        </div>

        <div class="col-md-3">
            <label for="proforma" class="form-label">Proforma N°</label>
            <input type="text" class="form-control" id="proforma" name="proforma" required autocomplete="off">
        </div>

        <div class="col-md-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ date('Y-m-d') }}" required autocomplete="off">
        </div>
    </div>

    <hr>
    <h5>Lignes de Packing List</h5>

    <div class="table-responsive">
        <table class="table table-bordered align-middle" id="items-table">
            <thead class="table-light">
                <tr>
                    <th>PAL N°</th>
                    <th>PAL KGS</th>
                    <th style="width:50%">DESIGNATION</th>
                    <th>QUANTITY</th>
                    <th>BOXES</th>
                    <th>PIECES</th>
                    <th>Action</th>
                </tr>
            </thead>
           <tbody id="items-body">
                {{-- Les lignes vont être générées par JavaScript --}}
            </tbody>

        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
    <button type="button" class="btn btn-secondary" id="add-row">Ajouter une ligne</button>
    <button type="submit" class="btn btn-primary">Enregistrer la Packing List</button>
</div>


</form>
