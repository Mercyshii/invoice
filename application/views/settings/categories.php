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
			<div class="col-md-8">
				<div class="card">
					<div class="card-header border-0">
						<button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
						<h4 class="heading mb-0"><?= $page ?></h4>
						<button type="button" data-bs-toggle="modal" data-bs-target="#addCategory" class="btn btn-primary btn-sm float-end"><i class="fa-solid fa-plus me-2"></i> Add new</button>
					</div>
					<div class="card-body p-0">
						<div class="row p-4">
							<div class="col-xl-12 table-responsive">
								<table id="example" class="display table table-striped table-sm">
									<thead>
										<tr>
											<th>No.</th>
											<th>Category Name</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$x = 0;
										foreach ($categories as $cat) {
										?>
											<tr>
												<td><?= ++$x ?></td>
												<td><?= $cat->cat_name ?></td>
												<td>
													<button type="button" class="btn light btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editCat<?= $x ?>"> <i class="fa-solid fa-edit"></i> Edit</button>
													<button type="button" class="btn light btn-sm btn-danger" onclick="delete_category('<?= $this->CI->encryptStringArray($cat->cat_id, 2) ?>')"> <i class="fa-solid fa-trash"></i> Delete</button>
												</td>
											</tr>

											<div class="modal fade" id="editCat<?= $x ?>">
												<div class="modal-dialog" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Edit item category</h5>
															<button type="button" class="btn-close" data-bs-dismiss="modal">
															</button>
														</div>
														<div class="modal-body">
															<form class="form" action="<?= site_url('settings/update_category/' . $this->CI->encryptStringArray($cat->cat_id, 2)) ?>" method="post">
																<div class="row">
																	<div class="col-md-12">
																		<label>Category name <i class="text-danger">*</i></label>
																		<input type="text" maxlength="20" minlength="3" required class="form-control" placeholder="e.g. stationery" value="<?= $cat->cat_name ?>" name="category_name">
																	</div>
																	<div class="col-md-12">
																		<br />
																		<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
																		<button type="submit" class="btn btn-primary float-end">Save changes</button>
																	</div>
																</div>
															</form>
														</div>
													</div>
												</div>
											</div>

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

<div class="modal fade" id="addCategory">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Register item category</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body">
				<form class="form" action="<?= site_url('settings/add_category') ?>" method="post">
					<div class="row">
						<div class="col-md-12">
							<label>Category name <i class="text-danger">*</i></label>
							<input type="text" maxlength="20" minlength="3" required class="form-control" placeholder="e.g. stationery" name="category_name">
						</div>
						<div class="col-md-12">
							<br />
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary float-end">Save changes</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script>
	function delete_category(ex) {
		Swal.fire({
			title: 'Are you sure?',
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
					url: '<?php echo site_url('settings/delete_category'); ?>',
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