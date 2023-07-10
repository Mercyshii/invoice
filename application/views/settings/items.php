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
					<div class="card-header border-0">
						<h4 class="heading mb-0"><?= $page ?> / services</h4>
						<button type="button" data-bs-toggle="modal" data-bs-target="#addItem" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-2"></i> Add new</button>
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
											if($dt->active == 1) {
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
													<a href="<?=site_url('settings/item_profile/' . $this->CI->encryptStringArray($dt->item_id, 2))?>" class="btn light btn-sm btn-primary" title="View"> <i class="fa-solid fa-eye"></i></a>
													<button type="button" class="btn light btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#editItem<?= $x ?>"> <i class="fa-solid fa-edit"></i> Edit</button>
													<button type="button" class="btn light btn-sm btn-danger" onclick="delete_item('<?= $this->CI->encryptStringArray($dt->item_id, 2) ?>')"> <i class="fa-solid fa-trash"></i> Delete</button>
												</td>
											</tr>

											<div class="modal fade" id="editItem<?= $x ?>">
												<div class="modal-dialog" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Edit item/service</h5>
															<button type="button" class="btn-close" data-bs-dismiss="modal">
															</button>
														</div>
														<div class="modal-body">
															<form class="form" action="<?= site_url('settings/update_item/' . $this->CI->encryptStringArray($dt->item_id, 2)) ?>" method="post">
																<div class="row">
																	<div class="col-md-6">
																		<label>Item name <i class="text-danger">*</i></label>
																		<input type="text" maxlength="50" minlength="3" value="<?= $dt->item_name ?>" required class="form-control" placeholder="Item name" name="item_name">
																	</div>
																	<div class="col-md-6">
																		<label>Item unit <i class="text-danger">*</i></label>
																		<select class="form-control select2" name="unit" required>
																			<option value="">~Select unit~</option>
																			<?php
																			foreach ($units as $unit) {
																			?>
																				<option value="<?= $unit->unit_id ?>" <?= ($unit->unit_id == $dt->unit_id) ? 'selected' : '' ?>> <?= $unit->unit_name ?> </option>
																			<?php
																			}
																			?>
																		</select>
																	</div>
																	<div class="col-md-6">
																		<label>Item category <i class="text-danger">*</i></label>
																		<select class="form-control select2" name="category" required>
																			<option value="">~Select category~</option>
																			<?php
																			foreach ($categories as $cat) {
																			?>
																				<option value="<?= $cat->cat_id ?>" <?= ($cat->cat_id == $dt->category_id) ? 'selected' : '' ?>> <?= $cat->cat_name ?> </option>
																			<?php
																			}
																			?>
																		</select>
																	</div>
																	<div class="col-md-6">
																		<label>Buying price <i class="text-danger">*</i> <small><i>'approximate'</i></small></label>
																		<input type="number" step="0.01" value="<?= $dt->buying_price ?>" required class="form-control" name="buying_price">
																	</div>
																	<div class="col-md-6">
																		<label>Selling price <i class="text-danger">*</i> </label>
																		<input type="number" step="0.01" value="<?= $dt->selling_price ?>" required class="form-control" name="selling_price">
																	</div>
																	<div class="col-md-6">
																		<label>Item code <i class="text-danger">*</i> </label>
																		<input type="text" maxlength="40" minlength="2" value="<?= $dt->barcode ?>" required class="form-control" placeholder="e.g. barcode" name="barcode">
																	</div>
																	<div class="col-md-6">
																		<label>HSCODE </label>
																		<input type="text" maxlength="40" minlength="2" value="<?= $dt->hscode ?>" class="form-control" placeholder="e.g. 0910" name="hscode">
																	</div>
																	<div class="col-md-6">
																		<label>Item serial number </label>
																		<input type="text" maxlength="40" minlength="2" value="<?= $dt->serial_number ?>" class="form-control" placeholder="e.g. 12221111111" name="serial_number">
																	</div>
																	<div class="col-md-12">
																		<label>Other description </label>
																		<textarea class="form-control" name="narrative" value="<?= $dt->narrative ?>" maxlength="150" minlength="5" placeholder="Write more details about this item here..."></textarea>
																	</div>
																	<div class="col-md-12">
																		<label>Active ?</label>
																		<br />
																		<label><input type="radio" name="active" value="1" <?= ($dt->active == 1) ? 'checked' :'' ?> /> YES </label>
																		<br />
																		<label><input type="radio" name="active" value="0" <?= ($dt->active == 0) ? 'checked' :'' ?> /> NO </label>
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

<div class="modal fade" id="addItem">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Register item/service</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body">
				<form class="form" action="<?= site_url('settings/add_item') ?>" method="post">
					<div class="row">
						<div class="col-md-6">
							<label>Item name <i class="text-danger">*</i></label>
							<input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="Item name" name="item_name">
						</div>
						<div class="col-md-6">
							<label>Item unit <i class="text-danger">*</i></label>
							<select class="form-control select2" name="unit" required>
								<option value="">~Select unit~</option>
								<?php
								foreach ($units as $unit) {
								?>
									<option value="<?= $unit->unit_id ?>"> <?= $unit->unit_name ?> </option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-6">
							<label>Item category <i class="text-danger">*</i></label>
							<select class="form-control select2" name="category" required>
								<option value="">~Select category~</option>
								<?php
								foreach ($categories as $cat) {
								?>
									<option value="<?= $cat->cat_id ?>"> <?= $cat->cat_name ?> </option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-6">
							<label>Buying price <i class="text-danger">*</i> <small><i>'approximate'</i></small></label>
							<input type="number" step="0.01" required class="form-control" name="buying_price">
						</div>
						<div class="col-md-6">
							<label>Selling price <i class="text-danger">*</i> </label>
							<input type="number" step="0.01" required class="form-control" name="selling_price">
						</div>
						<div class="col-md-6">
							<label>Item code <i class="text-danger">*</i> </label>
							<input type="text" maxlength="40" minlength="2" required class="form-control" placeholder="e.g. barcode" name="barcode">
						</div>
						<div class="col-md-6">
							<label>HSCODE </label>
							<input type="text" maxlength="40" minlength="2" class="form-control" placeholder="e.g. 0910" name="hscode">
						</div>
						<div class="col-md-6">
							<label>Item serial number </label>
							<input type="text" maxlength="40" minlength="2" class="form-control" placeholder="e.g. 12221111111" name="serial_number">
						</div>
						<div class="col-md-12">
							<label>Other description </label>
							<textarea class="form-control" name="narrative" maxlength="150" minlength="5" placeholder="Write more details about this item here..."></textarea>
						</div>
						<div class="col-md-12">
							<label>Active ?</label>
							<br />
							<label><input type="radio" name="active" value="1" checked /> YES </label>
							<br />
							<label><input type="radio" name="active" value="0" /> NO </label>
						</div>
						<div class="col-md-12">
							<br />
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary float-end">Save</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script>
	function delete_item(ex) {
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
					url: '<?php echo site_url('settings/delete_item'); ?>',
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