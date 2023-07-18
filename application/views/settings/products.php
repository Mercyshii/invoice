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
						<h4 class="heading mb-0"><?= $page ?> / services</h4>
						<a href="<?= site_url('settings/products_bin') ?>" class="btn btn-secondary btn-sm float-end"><i class="fa-solid fa-trash me-2"></i> Trash Bin</a>
						<button type="button" data-bs-toggle="modal" data-bs-target="#addItem" class="btn btn-primary btn-sm float-end" style="margin-right: 10px;"><i class="fa-solid fa-plus me-2"></i> Add new</button>
						<button type="button" data-bs-toggle="modal" data-bs-target="#importItems" class="btn btn-primary btn-sm float-end" style="margin-right: 10px;"><i class="fa-solid fa-plus me-2"></i> Import products</button>
					</div>
					<div class="card-body p-0">
						<div class="row p-4">
							<div class="col-xl-12 table-responsive">
								<table id="example" class="display table table-striped table-sm">
									<thead>
										<tr>
											<th>No.</th>
											<th>Product/Service name</th>
											<th>Unit</th>
											<th>Buying price</th>
											<th>Selling price</th>
											<th>Barcode</th>
											<th>Qty</th>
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
												<td><?= $dt->unit_name ?></td>
												<td><?= $dt->buying_price ?></td>
												<td><?= $dt->selling_price ?></td>
												<td><?= $dt->barcode ?></td>
												<td>
													<?php 
													if($dt->qty_predefined) {
														$meme = '';
														if($dt->available_qty >= $dt->reorder_level) {
															$meme = '<i class="text-success las la-sort-amount-up"></i>';
														} else {
															$meme = '<i class="text-danger las la-sort-amount-down-alt"></i>';
														}
														echo $dt->available_qty . ' ' . $meme;
													} else {
														echo 'N/A';
													}
													?>
												</td>
												<td><?= $dt->serial_number ?></td>
												<td>
													<a href="<?= site_url('settings/product_profile/' . $this->CI->encryptStringArray($dt->item_id, 2)) ?>" class="btn light btn-sm btn-primary" title="View"> <i class="fa-solid fa-eye"></i></a>
													<button type="button" class="btn light btn-sm btn-dark" data-bs-toggle="modal" data-bs-target="#editItem<?= $x ?>"> <i class="fa-solid fa-edit"></i> Edit</button>
													<button type="button" class="btn light btn-sm btn-danger" onclick="delete_item('<?= $this->CI->encryptStringArray($dt->item_id, 2) ?>')"> <i class="fa-solid fa-trash"></i> Delete</button>
												</td>
											</tr>

											<div class="modal fade" id="editItem<?= $x ?>">
												<div class="modal-dialog modal-lg" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Edit product/service</h5>
															<button type="button" class="btn-close" data-bs-dismiss="modal">
															</button>
														</div>
														<div class="modal-body">
															<form class="form" action="<?= site_url('settings/update_item/' . $this->CI->encryptStringArray($dt->item_id, 2)) ?>" method="post">
																<div class="row">
																	<div class="col-md-6">
																		<label>Product name <i class="text-danger">*</i></label>
																		<input type="text" maxlength="50" minlength="3" value="<?= $dt->item_name ?>" required class="form-control" placeholder="Item name" name="item_name">
																	</div>
																	<div class="col-md-6">
																		<label>Selling price <i class="text-danger">*</i> </label>
																		<input type="number" step="0.01" value="<?= $dt->selling_price ?>" required class="form-control" name="selling_price">
																	</div>

																	<div class="col-md-6">
																		<label>Buying price <small><i>'approximate'</i></small></label>
																		<input type="number" step="0.01" value="<?= $dt->buying_price ?>" class="form-control" name="buying_price">
																	</div>
																	<div class="col-md-6">
																		<label>Product unit</label>
																		<select class="form-control select2" name="unit">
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
																		<label>Item category</label>
																		<select class="form-control select2" name="category">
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
																	<div class="col-md-3">
																		<label>Available Quantity </label>
																		<input type="number" step="0.01" min="0" class="form-control" value="<?= $dt->available_qty ?>" placeholder="e.g. 10" name="available_qty">
																	</div>
																	<div class="col-md-3">
																		<label>Reorder Level </label>
																		<input type="number" step="0.01" min="0" class="form-control" value="<?= $dt->reorder_level ?>" placeholder="e.g. 5" name="reorder_level">
																	</div>
																	<div class="col-md-6">
																		<label>HSCODE </label>
																		<input type="text" maxlength="40" minlength="2" value="<?= $dt->hscode ?>" class="form-control" placeholder="e.g. 0910" name="hscode">
																	</div>
																	<div class="col-md-6">
																		<label>Item serial number </label>
																		<input type="text" maxlength="40" minlength="2" value="<?= $dt->serial_number ?>" class="form-control" placeholder="e.g. y23782uqye7" name="serial_number">
																	</div>
																	<div class="col-md-12">
																		<label>Is the product/service countable? <i class="text-danger">*</i> </label>
																		<br />
																		<label><input type="radio" name="qty_predefined" value="1" required <?=($dt->qty_predefined == 1) ? 'checked' : ''?> /> Yes <small><i>(If YES, quantities will be increased & reduced upon sales & purchases respectively)</i></small></label>
																		<br />
																		<label><input type="radio" name="qty_predefined" value="0" required <?=($dt->qty_predefined == 0) ? 'checked' : ''?> /> No <small><i>(If NO, quantities will be ignored)</i></small></label>
																	</div>
																	<div class="col-md-12">
																		<label>Product description </label>
																		<textarea class="form-control" name="narrative" value="<?= $dt->narrative ?>" maxlength="150" minlength="5" placeholder="Write more details about this item here..."></textarea>
																	</div>
																	<div class="col-md-12" hidden>
																		<label>Active ?</label>
																		<br />
																		<label><input type="radio" name="active" value="1" <?= ($dt->active == 1) ? 'checked' : '' ?> /> YES </label>
																		<br />
																		<label><input type="radio" name="active" value="0" <?= ($dt->active == 0) ? 'checked' : '' ?> /> NO </label>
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
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Register product</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body">
				<form class="form" action="<?= site_url('settings/add_item') ?>" method="post">
					<div class="row">
						<div class="col-12">
							<h4 class="text-info">
								All fields marked with <i class="text-danger" style="font-size: larger;">*</i> are mandatory.
							</h4>
						</div>
						<div class="col-md-6">
							<label>Product name <i class="text-danger">*</i></label>
							<input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="Item name" name="item_name">
						</div>
						<div class="col-md-6">
							<label>Selling price <i class="text-danger">*</i> </label>
							<input type="number" step="0.01" required class="form-control" name="selling_price">
						</div>
						<div class="col-md-6">
							<label>Buying price<small><i>'approximate'</i></small></label>
							<input type="number" step="0.01" class="form-control" name="buying_price">
						</div>
						<div class="col-md-6">
							<label>Product unit </label>
							<select class="form-control select2" name="unit">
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
							<label>Product category</label>
							<select class="form-control select2" name="category">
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
						<div class="col-md-3">
							<label>Available Quantity </label>
							<input type="number" step="0.01" min="0" class="form-control" placeholder="e.g. 10" name="available_qty">
						</div>
						<div class="col-md-3">
							<label>Reorder Level </label>
							<input type="number" step="0.01" min="0" class="form-control" placeholder="e.g. 5" name="reorder_level">
						</div>
						<div class="col-md-6">
							<label>HSCODE </label>
							<input type="text" maxlength="40" minlength="2" class="form-control" placeholder="e.g. 0910" name="hscode">
						</div>
						<div class="col-md-6">
							<label>Item serial number </label>
							<input type="text" maxlength="40" minlength="2" class="form-control" placeholder="e.g. y23782uqye7" name="serial_number">
						</div>
						<div class="col-md-12">
							<label>Is the product/service countable? <i class="text-danger">*</i> </label>
							<br />
							<label><input type="radio" name="qty_predefined" checked value="1" required /> Yes <small><i>(If YES, quantities will be increased & reduced upon sales & purchases respectively)</i></small></label>
							<br />
							<label><input type="radio" name="qty_predefined" value="0" required /> No <small><i>(If NO, quantities will be ignored)</i></small></label>
						</div>
						<div class="col-md-12">
							<label>Product description </label>
							<textarea class="form-control" name="narrative" maxlength="150" minlength="5" placeholder="Write more details about this item here..."></textarea>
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

<div class="modal fade" id="importItems">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Import products</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body">
				<div class="card">
					<div class="card-body">
						Before uploading a file, ensure you have downloaded the <code>.csv template</code> below and populated it with the right data. Do NOT <b>rearrange</b> the order of columns or <b>delete</b> any column from the template.
						<br />
						Columns with <b>*</b> MUST be filled for the importation to be successful.
						<br />
						<a href="<?php echo site_url('settings/import_template'); ?>" class="btn btn-xs btn-success">Download .csv template <i class="fa-solid fa-download"></i></a>
					</div>
				</div>
				<form role="form" method="post" id="import_items" action="<?= site_url('settings/import_items') ?>" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-12">
							<label>Attach the excel/.csv file</label>
							<input type="file" name="items_upload" accept=".xlsx, .xls, .csv, text/csv" class="form-control" required />
						</div>

						<div class="col-md-12">
							<br />
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary float-end">Import</button>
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
			text: 'You will move this product/service to the trash bin! Do you want to proceed?',
			type: 'warning',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, trash it!',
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
								'Trashed!',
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