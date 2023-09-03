<?php
$CI = &get_instance();
?>
<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">

		<div class="row">
			<div class="col-md-12 col-xs-12">
				<div class="card">
					<div class="card-header border-0">
						<button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
						<h4 class="heading mb-0"><?= $page ?></h4>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-xl-12">
				<?php
				if (isset($_SESSION['alert'])) {
					echo $_SESSION['alert'];
					unset($_SESSION['alert']);
				}
				?>
			</div>
		</div>

		<!-- Nav tabs -->
		<div class="default-tab">
			<ul class="nav nav-tabs" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" data-bs-toggle="tab" href="#home"><i class="la la-globe me-2"></i> General Invoices</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="<?= site_url('invoice/recurrent') ?>"><i class="la la-sync me-2"></i> Recurrent Invoices</a>
				</li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane fade show active" id="home" role="tabpanel">
					<div class="pt-2">
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<div class="card-header border-0">
										<h4><?= $page ?> List</h4>
										<a href="<?= site_url('invoice/new') ?>" class="btn btn-primary btn-sm float-end"><i class="fa-solid fa-plus me-2"></i> Add new</a>
									</div>
									<div class="card-body p-0">
										<div class="row p-4">
											<div class="col-xl-12 table-responsive">
												<table id="data_table" class="display table table-striped table-sm">
													<thead>
														<tr>
															<th>No.</th>
															<th>Ref#</th>
															<th>Client</th>
															<th>Contact</th>
															<th>Invoice date</th>
															<th>Due date</th>
															<th>Status</th>
															<th>Tax</th>
															<th>Discount</th>
															<th>Sub-Total</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
<!--**********************************
            Content body end
        ***********************************-->


<script>
	function delete_invoice(ex) {
		Swal.fire({
			title: 'Are you sure you want to delete this invoice?',
			text: 'You will not be able to recover this information!',
			type: 'warning',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, delete it!',
			cancelButtonText: 'No, cancel plx!',
			confirmButtonClass: 'confirm-class',
			cancelButtonClass: 'cancel-class',
		}).then((result) => {
			if (result.value == true) {
				$.ajax({
					url: '<?php echo site_url('invoice/delete'); ?>',
					type: 'POST',
					data: {
						code: ex,
					},
					success: function(resp) {
						var obj = JSON.parse(resp);
						if (obj.resp == "1") {
							swal(
								'Deleted!',
								obj.message,
								'success'
							);
							setTimeout(function() {
								location.reload();
							}, 3000);
						} else {
							swal(
								'Failed',
								obj.message + ' :)',
								'error'
							);
						}
					}
				});

			} else {
				swal(
					'Cancelled',
					'You are safe :)',
					'error'
				);
			}
		});

	}
</script>


<script type="text/javascript">
	$(document).ready(function() {
		$('#data_table').DataTable({
			"pageLength": 20, //specify the number of rows to be displayed
			"processing": true, //Feature control the processing indicator.
			"serverSide": true, //Feature control DataTables' server-side processing mode.
			"responsive": true,
			// "order": [4, 'desc'],
			"ajax": {
				url: "<?php echo site_url("invoice/all_invoices") ?>",
				type: 'GET'
			},
		});
	});
</script>