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
						<button type="button" data-bs-toggle="modal" data-bs-target="#addClient" class="btn btn-primary btn-sm float-end"><i class="fa-solid fa-plus me-2"></i> Add new</button>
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

		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header border-0">
						<h4 class="heading mb-0"><?= $page . ' List' ?></h4>
					</div>
					<div class="card-body p-0">
						<div class="row p-4">
							<div class="col-xl-12 table-responsive">
								<table id="example" class="display table table-striped table-sm">
									<thead>
										<tr>
											<th>No.</th>
											<th>Company name</th>
											<th>Company tel</th>
											<th>Company email</th>
											<th>Contact person name</th>
											<th>Contact person phone</th>
											<th>Contact person email</th>
											<th>Country</th>
											<th>Zip code</th>
											<th>City</th>
											<th>Address</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$x = 0;
										foreach ($clients as $dt) {
										?>
											<tr>
												<td><?= ++$x ?></td>
												<td>
													<a href="<?= site_url('clients/profile/' . $this->CI->encryptStringArray($dt->client_id, 2)) ?>"><?= $dt->company_name ?></a>
												</td>
												<td><?= $dt->company_phone ?></td>
												<td><?= $dt->company_email ?></td>
												<td><?= $dt->contact_person_name ?></td>
												<td><?= $dt->contact_person_phone ?></td>
												<td><?= $dt->contact_person_email ?></td>
												<td><?= $dt->country_name ?></td>
												<td><?= $dt->zip_code ?></td>
												<td><?= $dt->city ?></td>
												<td><?= $dt->address ?></td>
												<td class="text-end">
													<div class="dropdown"><button class="btn btn-primary tp-btn-light sharp" type="button" data-bs-toggle="dropdown"><span class="fs--1"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<rect x="0" y="0" width="24" height="24"></rect>
																		<circle fill="#000000" cx="5" cy="12" r="2"></circle>
																		<circle fill="#000000" cx="12" cy="12" r="2"></circle>
																		<circle fill="#000000" cx="19" cy="12" r="2"></circle>
																	</g>
																</svg></span></button>
														<div class="dropdown-menu dropdown-menu-end border py-0">
															<div class="py-2">
																<a class="dropdown-item" href="#!" data-bs-toggle="modal" data-bs-target="#editClient<?= $x ?>"><i class="fa-solid fa-edit"></i> Edit</a>
																<a class="dropdown-item" href="<?= site_url('clients/profile/' . $this->CI->encryptStringArray($dt->client_id, 2)) ?>"><i class="fa-solid fa-eye"></i> View profile</a>
																<a class="dropdown-item" href="#!" onclick="return_to_lead('<?= $this->CI->encryptStringArray($dt->client_id, 2) ?>')"><i class="fa-solid fa-exchange"></i> Convert to lead</a>
																<a class="dropdown-item text-danger" href="#!" onclick="delete_client('<?= $this->CI->encryptStringArray($dt->client_id, 2) ?>')"><i class="fa-solid fa-trash"></i> Delete</a>
															</div>
														</div>
													</div>
												</td>
											</tr>

											<div class="modal fade" id="editClient<?= $x ?>">
												<div class="modal-dialog modal-lg" role="document">
													<div class="modal-content">
														<div class="modal-header">
															<h5 class="modal-title">Edit item</h5>
															<button type="button" class="btn-close" data-bs-dismiss="modal">
															</button>
														</div>
														<div class="modal-body">
															<form class="form" action="<?= site_url('clients/update/' . $this->CI->encryptStringArray($dt->client_id, 2)) ?>" method="post">
																<div class="row">
																	<div class="col-md-6">
																		<label>Company name <i class="text-danger">*</i></label>
																		<input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="enter company name" name="company_name" value="<?= $dt->company_name ?>">
																	</div>
																	<div class="col-md-6">
																		<label>Company phone or tel <i class="text-danger">*</i></label>
																		<input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="enter phone number" name="company_phone" value="<?= $dt->company_phone ?>">
																	</div>
																	<div class="col-md-6">
																		<label>Company email </label>
																		<input type="email" maxlength="50" minlength="3" class="form-control" placeholder="enter email address" name="company_email" value="<?= $dt->company_email ?>">
																	</div>
																	<div class="col-md-3">
																		<label>Zip Code </label>
																		<input type="text" maxlength="10" minlength="3" class="form-control" placeholder="enter zip code" name="zip_code" value="<?= $dt->zip_code ?>">
																	</div>
																	<div class="col-md-3">
																		<label>City </label>
																		<input type="text" maxlength="10" minlength="3" class="form-control" placeholder="enter city name" name="city" value="<?= $dt->city ?>">
																	</div>
																	<div class="col-md-6">
																		<label>Full address <i class="text-danger">*</i></label>
																		<input type="text" maxlength="140" minlength="10" required class="form-control" placeholder="enter full address" name="address" value="<?= $dt->address ?>">
																	</div>
																	<div class="col-md-6">
																		<label>Country <i class="text-danger">*</i></label>
																		<select class="form-control select2" name="country" required>
																			<option value="">~Select country~</option>
																			<?php
																			foreach ($countries as $cn) {
																			?>
																				<option value="<?= $cn->country_id ?>" <?= ($cn->country_id == $dt->country_id) ? 'selected' : '' ?>> <?= $cn->name ?> </option>
																			<?php
																			}
																			?>
																		</select>
																	</div>
																	<div class="col-md-12">
																		<br />
																		<h4>Contact person details</h4>
																	</div>
																	<div class="col-md-6">
																		<label>Full name <i class="text-danger">*</i> </label>
																		<input type="text" maxlength="50" minlength="3" required class="form-control" name="contact_person_name" value="<?= $dt->contact_person_name ?>">
																	</div>
																	<div class="col-md-6">
																		<label>Phone <i class="text-danger">*</i> </label>
																		<input type="text" maxlength="50" minlength="3" required class="form-control" name="contact_person_phone" value="<?= $dt->contact_person_phone ?>">
																	</div>
																	<div class="col-md-6">
																		<label>Email </label>
																		<input type="text" maxlength="50" minlength="3" class="form-control" name="contact_person_email" value="<?= $dt->contact_person_email ?>">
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


<div class="modal fade" id="addClient">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Register client/customer/supplier</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body">
				<form class="form" action="<?= site_url('clients/add') ?>" method="post">
					<div class="row">
						<div class="col-md-6">
							<label>Company name <i class="text-danger">*</i></label>
							<input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="enter company name" name="company_name">
						</div>
						<div class="col-md-6">
							<label>Company phone or tel <i class="text-danger">*</i></label>
							<input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="enter phone number" name="company_phone">
						</div>
						<div class="col-md-6">
							<label>Company email </label>
							<input type="email" maxlength="50" minlength="3" class="form-control" placeholder="enter email address" name="company_email">
						</div>
						<div class="col-md-3">
							<label>Zip Code </label>
							<input type="text" maxlength="10" minlength="3" class="form-control" placeholder="enter zip code" name="zip_code">
						</div>
						<div class="col-md-3">
							<label>City </label>
							<input type="text" maxlength="10" minlength="3" class="form-control" placeholder="enter city name" name="city">
						</div>
						<div class="col-md-6">
							<label>Full address <i class="text-danger">*</i></label>
							<input type="text" maxlength="140" minlength="10" required class="form-control" placeholder="enter full address" name="address">
						</div>
						<div class="col-md-6">
							<label>Country <i class="text-danger">*</i></label>
							<select class="form-control" name="country" required>
								<option value="">~Select country~</option>
								<?php
								foreach ($countries as $cn) {
								?>
									<option value="<?= $cn->country_id ?>"> <?= $cn->name ?> </option>
								<?php
								}
								?>
							</select>
						</div>
						<div class="col-md-12">
							<br />
							<h4>Contact person details</h4>
						</div>
						<div class="col-md-6">
							<label>Full name <i class="text-danger">*</i> </label>
							<input type="text" maxlength="50" minlength="3" required class="form-control" name="contact_person_name">
						</div>
						<div class="col-md-6">
							<label>Phone <i class="text-danger">*</i> </label>
							<input type="text" maxlength="50" minlength="3" required class="form-control" name="contact_person_phone">
						</div>
						<div class="col-md-6">
							<label>Email </label>
							<input type="text" maxlength="50" minlength="3" class="form-control" name="contact_person_email">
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
	function return_to_lead(ex) {
		Swal.fire({
			title: 'Are you sure?',
			text: 'This client will be converted back to lead',
			type: 'warning',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, convert client!',
			cancelButtonText: 'No, cancel plx!',
			confirmButtonClass: 'confirm-class',
			cancelButtonClass: 'cancel-class',
		}).then((result) => {
			if (result.value == true) {
				$.ajax({
					url: '<?php echo site_url('clients/convert_to_lead'); ?>',
					type: 'POST',
					data: {
						code: ex,
					},
					success: function(resp) {
						var obj = JSON.parse(resp);
						if (obj.resp == "1") {
							swal(
								'Converted!',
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
	
	function delete_client(ex) {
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
					url: '<?php echo site_url('clients/delete'); ?>',
					type: 'POST',
					data: {
						code: ex,
					},
					dataType: 'json',
					success: function(resp) {
						if (resp.resp == "1") {
							Swal.fire(
								'Deleted!',
								resp.message,
								'success'
							);
							setTimeout(function() {
								location.reload();
							}, 3000);
						} else {
							Swal.fire(
								'Failed',
								resp.message,
								'error'
							);
						}
					},
					error: function(xhr, status, error) {
						console.error('Delete error:', error);
						Swal.fire(
							'Error',
							'Failed to delete client. Please try again.',
							'error'
						);
					}
				});
			} else {
				Swal.fire(
					'Cancelled',
					'Your client is safe :)',
					'error'
				);
			}
		});
	}
</script>