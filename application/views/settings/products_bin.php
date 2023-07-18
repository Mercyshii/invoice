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
			<div class="col-xl-12">
				<?php
				if (isset($_SESSION['alert'])) {
					echo $_SESSION['alert'];
					unset($_SESSION['alert']);
				}
				?>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header border-0" style="display: block ruby !important;">
						<button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
						<h4 class="heading mb-0"><?= $page ?> / services trash bin</h4>
						<a href="<?= site_url('settings/products') ?>" class="btn btn-primary btn-sm float-end"><i class="fa-solid fa-arrow-circle-left me-2"></i> Product List</a>
					</div>
					<div class="card-body p-0">
						<div class="row p-4">
							<div class="col-xl-12 table-responsive">
								<table id="example" class="display table table-striped table-sm">
									<thead>
										<tr>
											<th>No.</th>
											<th>Item/Service name</th>
											<th>Category</th>
											<th>Unit</th>
											<th>Buying price</th>
											<th>Selling price</th>
											<th>Barcode</th>
											<th>HSCODE</th>
											<th>Serial no.</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$x = 0;
										$active = null;
										foreach ($items as $dt) {
											if ($dt->active == 1) {
												$active = ' <i class="text-success las la-check-circle"></i>';
											} else {
												$active = ' <i class="text-danger las la-times-circle"></i>';
											}
										?>
											<tr>
												<td><?= ++$x ?></td>
												<td><?= $dt->item_name . $active ?></td>
												<td><?= $dt->cat_name ?></td>
												<td><?= $dt->unit_name ?></td>
												<td><?= $dt->buying_price ?></td>
												<td><?= $dt->selling_price ?></td>
												<td><?= $dt->barcode ?></td>
												<td><?= $dt->hscode ?></td>
												<td><?= $dt->serial_number ?></td>
												<td>
													<a href="<?= site_url('settings/product_profile/' . $this->CI->encryptStringArray($dt->item_id, 2)) ?>" class="btn light btn-sm btn-primary" title="View"> <i class="fa-solid fa-eye"></i></a>
													<button type="button" class="btn light btn-sm btn-info" onclick="restore_item('<?= $this->CI->encryptStringArray($dt->item_id, 2) ?>')"> <i class="fa-solid fa-refresh"></i> Restore</button>
													<button type="button" class="btn light btn-sm btn-danger" onclick="delete_item('<?= $this->CI->encryptStringArray($dt->item_id, 2) ?>')"> <i class="fa-solid fa-trash"></i> Delete</button>
												</td>
											</tr>
										<?php
										}
										?>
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
<!--**********************************
            Content body end
        ***********************************-->

<script>
	function delete_item(ex) {
		Swal.fire({
			title: 'Are you sure?',
			text: 'This will permanently delete this product/service. Do you want to proceed?',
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
					url: '<?php echo site_url('settings/delete_item_permanently'); ?>',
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

	function restore_item(ex) {
		Swal.fire({
			title: 'Are you sure?',
			text: 'You will have your product/service in the product list.',
			type: 'warning',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, restore it!',
			cancelButtonText: 'No, cancel plx!',
			confirmButtonClass: 'confirm-class',
			cancelButtonClass: 'cancel-class',
		}).then((result) => {
			if (result.value == true) {
				$.ajax({
					url: '<?php echo site_url('settings/restore_item'); ?>',
					type: 'POST',
					data: {
						code: ex,
					},
					success: function(resp) {
						var obj = JSON.parse(resp);
						if (obj.resp == "1") {
							swal(
								'Restored!',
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