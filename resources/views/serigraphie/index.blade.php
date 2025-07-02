@extends('layouts.master')

@section('css')
<style>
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
				<h4 class="content-title mb-0 my-auto">Déclarations Sérigraphie</h4>
			</div>
		</div>
	</div>
@endsection

@section('content')
	<div class="row">


		<div class="col-12">
			<div class="card">
				<div class="d-flex justify-content-center mt-4">
					<div class="card shadow-sm" style="min-width: 70%;">
						<div class="card-body p-3">
							<div class="row align-items-center">
								<!-- ✅ Status Filters -->
								<div class="col-md-8 mb-2 mb-md-0">
									<div class="d-flex flex-wrap align-items-center">
										<span class="font-weight-bold mr-3">📌 Statut :</span>
										<div class="form-check form-check-inline">
											<input class="form-check-input status-checkbox" type="checkbox" value="Planifié" id="statusPlanifie">
											<label class="form-check-label" for="statusPlanifie">Planifié</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input status-checkbox" type="checkbox" value="En cours" id="statusEnCours">
											<label class="form-check-label" for="statusEnCours">En cours</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input status-checkbox" type="checkbox" value="Réalisé" id="statusRealise">
											<label class="form-check-label" for="statusRealise">Réalisé</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input status-checkbox" type="checkbox" value="Suspendu" id="statusSuspendu">
											<label class="form-check-label" for="statusSuspendu">Suspendu</label>
										</div>
										<div class="form-check form-check-inline">
											<input class="form-check-input status-checkbox" type="checkbox" value="Clotûré" id="statusCloture">
											<label class="form-check-label" for="statusCloture">Clotûré</label>
										</div>
									</div>
								</div>



							</div>
						</div>
					</div>
				</div>
				<div class="card-body">
					<table id="serigraphieTable" class="table table-bordered table-striped">
						<thead>
						<tr>
							<th>OFID</th>
							<th>Commande</th>
							<th>Client</th>
							<th>Produit</th>
							<th>Quantité Planifiée</th>
							<th>Quantité Préparer</th>
							<th>Quantité Fabriquée</th>
							<th>Statut</th>
							<th>Actions</th>
						</tr>
						</thead>
						<tbody>
						@foreach($data as $row)
							<tr>
								<td>{{ $row->OFID }}</td>
								<td>{{ $row->commande }}</td>
								<td>{{ $row->client }}</td>
								<td>{{ $row->prod_des }}</td>
								<td>{{ $row->qte_plan }}</td>
								<td>{{ $row->qte_reel }}</td>
								<td>{{ $row->qte_fab ?? 0 }}</td>
								<td>
									@php
										$badgeClass = 'secondary'; // Default class if no conditions match

										if ($row->statut == 'Réalisé') {
											$badgeClass = 'success';
										} elseif ($row->statut == 'Planifié') {
											$badgeClass = 'primary';
										} elseif ($row->statut == 'En cours') {
											$badgeClass = 'warning';
										} elseif ($row->statut == 'Suspendu') {
											$badgeClass = 'danger';
										} elseif ($row->statut == 'Clotûré') {
											$badgeClass = 'info';
										}
									@endphp
									<span class="badge badge-{{ $badgeClass }}">
										{{ $row->statut }}
									</span>
								</td>
								<td>
									<a href="{{ route('serigraphie.create', base64_encode($row->OFID)) }}" class="btn btn-warning btn-sm">
										<i class="mdi mdi-pencil"></i>
									</a>
									<button type="button" class="btn btn-info btn-sm view-declarations" data-ofid="{{ $row->OFID }}">
										<i class="mdi mdi-eye"></i>
									</button>

								</td>
							</tr>
						@endforeach
						</tbody>
					</table>
				</div>
			</div>

			<!-- Modal -->
			<div class="modal fade" id="declarationsModal" tabindex="-1" role="dialog" aria-hidden="true">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header bg-primary text-white">
							<h5 class="modal-title">Détails des Déclarations - OF: <span id="modalOFID"></span></h5>
							<button type="button" class="close" data-dismiss="modal">&times;</button>
						</div>
						<div class="modal-body">
							<table class="table table-bordered" id="declarationsTable">
								<thead>
								<tr>
									<th>Date Début</th>
									<th>Date Fin</th>
									<th>Quantité Fabriquée</th>
									<th>Commentaire</th>
									<th>A.Qualité</th>
									<th>A.Production</th>
									<th>Actions</th>
								</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('js')
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
	<script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
	<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js') }}"></script>
	<script>
		$(document).ready(function () {
			var table =$('#serigraphieTable').DataTable({
				destroy: true,
				paging: true,
				ordering: true,
				info: true,
				responsive: true,
				autoWidth: false,
				pageLength: 100,
				order: [], // Let server-side ordering take precedence
				language: {
					url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
				}
			});
			$(document).on('change', '.status-checkbox', function () {
				let selectedStatuses = $('.status-checkbox:checked')
						.map(function () {
							return $(this).val();
						}).get();

				if (selectedStatuses.length === 0) {
					table.column(7).search('').draw(); // Show all if none selected
				} else {
					let regex = selectedStatuses.join('|');
					table.column(7).search(regex, true, false).draw();
				}
			});
			$('.view-declarations').on('click', function () {
				const ofid = $(this).data('ofid');
				$('#modalOFID').text(ofid);
				$('#declarationsTable tbody').empty();

				// Encode the OFID properly for the URL
				const encodedOFID = encodeURIComponent(ofid).replace(/%2F/g, '/');

				$.ajax({
					url: `{{ url('/api/serigraphie-declarations-by-commande') }}/${encodedOFID}`,
					method: 'GET',
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					success: function(data) {
						// Sort data by date_debut if available
						data.sort((a, b) => {
							if (!a.date_debut) return 1;
							if (!b.date_debut) return -1;
							return new Date(b.date_debut) - new Date(a.date_debut);
						});

						data.forEach(row => {
							$('#declarationsTable tbody').append(`
								<tr data-id="${row.id}">
									<td contenteditable="true" class="editable" data-field="date_debut">${row.date_debut ?? ''}</td>
									<td contenteditable="true" class="editable" data-field="date_fin">${row.date_fin ?? ''}</td>
									<td contenteditable="true" class="editable" data-field="qte_fab">${row.qte_fab ?? 0}</td>
									<td contenteditable="true" class="editable" data-field="Comment">${row.Comment ?? ''}</td>
									<td contenteditable="true" class="editable" data-field="Mat_quality">${row.Mat_quality ?? ''}</td>
									<td contenteditable="true" class="editable" data-field="Mat_prod">${row.Mat_prod ?? ''}</td>
									<td>
										<button class="btn btn-sm btn-success save-edit"><i class="fas fa-save"></i></button>
										<button class="btn btn-sm btn-danger delete-row"><i class="fas fa-trash"></i></button>
									</td>
								</tr>
							`);
						});

						// Add total row
						const totalQteFab = data.reduce((sum, row) => sum + (parseInt(row.qte_fab) || 0), 0);
						$('#declarationsTable tbody').append(`
							<tr class="table-info">
								<td colspan="2"><strong>Total</strong></td>
								<td><strong>${totalQteFab}</strong></td>
								<td colspan="4"></td>
							</tr>
						`);

						$('#declarationsModal').modal('show');
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.error('Error:', jqXHR.status, textStatus, errorThrown);
						alert('Erreur lors du chargement des déclarations. Veuillez réessayer.');
					}
				});
			});
			$(document).on('click', '.save-edit', function () {
				let row = $(this).closest('tr');
				let id = row.data('id');
				let updatedData = {};

				row.find('.editable').each(function () {
					updatedData[$(this).data('field')] = $(this).text();
				});

				$.ajax({
					url: `/serigraphie/declarations/${id}/update`,
					method: 'POST',
					data: updatedData,
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					success: function(response) {
						if (response.success) {
							// Show success message
							alert('Mise à jour réussie.');
							
							// Refresh the modal data
							const ofid = $('#modalOFID').text();
							const encodedOFID = encodeURIComponent(ofid).replace(/%2F/g, '/');
							
							// Reload the declarations data
							$.ajax({
								url: `{{ url('/api/serigraphie-declarations-by-commande') }}/${encodedOFID}`,
								method: 'GET',
								success: function(data) {
									$('#declarationsTable tbody').empty();
									
									// Sort data by date_debut if available
									data.sort((a, b) => {
										if (!a.date_debut) return 1;
										if (!b.date_debut) return -1;
										return new Date(b.date_debut) - new Date(a.date_debut);
									});

									data.forEach(row => {
										$('#declarationsTable tbody').append(`
											<tr data-id="${row.id}">
												<td contenteditable="true" class="editable" data-field="date_debut">${row.date_debut ?? ''}</td>
												<td contenteditable="true" class="editable" data-field="date_fin">${row.date_fin ?? ''}</td>
												<td contenteditable="true" class="editable" data-field="qte_fab">${row.qte_fab ?? 0}</td>
												<td contenteditable="true" class="editable" data-field="Comment">${row.Comment ?? ''}</td>
												<td contenteditable="true" class="editable" data-field="Mat_quality">${row.Mat_quality ?? ''}</td>
												<td contenteditable="true" class="editable" data-field="Mat_prod">${row.Mat_prod ?? ''}</td>
												<td>
													<button class="btn btn-sm btn-success save-edit"><i class="fas fa-save"></i></button>
													<button class="btn btn-sm btn-danger delete-row"><i class="fas fa-trash"></i></button>
												</td>
											</tr>
										`);
									});

									// Add total row
									const totalQteFab = data.reduce((sum, row) => sum + (parseInt(row.qte_fab) || 0), 0);
									$('#declarationsTable tbody').append(`
										<tr class="table-info">
											<td colspan="2"><strong>Total</strong></td>
											<td><strong>${totalQteFab}</strong></td>
											<td colspan="4"></td>
										</tr>
									`);
								},
								error: function(jqXHR, textStatus, errorThrown) {
									console.error('Error:', jqXHR.status, textStatus, errorThrown);
									alert('Erreur lors du rechargement des données. Veuillez réessayer.');
								}
							});
						} else {
							alert('Erreur lors de la mise à jour. Veuillez réessayer.');
						}
					},
					error: function(jqXHR, textStatus, errorThrown) {
						console.error('Error:', jqXHR.status, textStatus, errorThrown);
						alert('Erreur lors de la mise à jour. Veuillez réessayer.');
					}
				});
			});

			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			});


			$(document).on('click', '.delete-row', function () {
				let row = $(this).closest('tr');
				let id = row.data('id');

				if (confirm("Supprimer cette ligne ?")) {
					$.ajax({
						url: `/serigraphie/declarations/${id}/delete`,
						method: 'POST',
						success: () => {
							row.remove();
						}
					});
				}
			});


		});
	</script>
@endsection
