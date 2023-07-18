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
						<button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
						<h4 class="heading mb-0"><?= $page ?></h4>
						<a href="<?= site_url('quotation/new') ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-2"></i> Add new</a>
					</div>
					<div class="card-body p-0">
						<div class="row p-4">
							<div class="col-xl-12 table-responsive">
								<table id="example" class="display table table-striped table-sm">
									<thead>
										<tr>
											<th>No.</th>
											<th>Ref#</th>
											<th>Client</th>
											<th>Contact</th>
											<th>Quote date</th>
											<th>Due date</th>
											<th>Status</th>
											<th>Tax</th>
											<th>Discount</th>
											<th>Sub-Total</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$x = 0;
										foreach ($orders as $dt) {
										?>
											<tr>
												<td><?= ++$x . '.' ?></td>
												<td>
													<a href="<?= site_url('quotation/profile/' . $this->CI->encryptStringArray($dt->order_id, 2)) ?>"><?= $dt->bill_no ?> </a>
												</td>
												<td>
													<i class="fa fa-home"></i> <?= $dt->company_name ?>
													<br />
													<i class="fa fa-user"></i> <?= $dt->contact_person_name ?>
												</td>
												<td>
													<i class="fa fa-phone"></i> <?= $dt->contact_person_email ?>
													<br />
													<i class="fa fa-envelope"></i> <?= $dt->contact_person_email ?>
												</td>
												<td><?= date('d-m-Y', strtotime($dt->order_date)) ?></td>
												<td><?= date('d-m-Y', strtotime($dt->due_date)) ?></td>
												<td><?= $dt->status_name ?></td>
												<td><?= number_format($dt->tax_amount, 2) ?></td>
												<td><?= number_format($dt->discount_amount, 2) ?></td>
												<td><?= number_format($dt->sub_total, 2) ?></td>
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
																<a class="dropdown-item" href="<?= site_url('quotation/profile/' . $this->CI->encryptStringArray($dt->order_id, 2)) ?>"><i class="fa-solid fa-eye"></i> View</a>
																<a class="dropdown-item" href="<?= site_url('quotation/edit/' . $this->CI->encryptStringArray($dt->order_id, 2)) ?>"><i class="fa-solid fa-edit"></i> Edit</a>
																<a class="dropdown-item" href="#!" onclick="convert_to_invoice('<?= $this->CI->encryptStringArray($dt->order_id, 2) ?>')"><i class="fa-solid fa-check-circle"></i> Convert to Invoice</a>
																<a class="dropdown-item text-danger" href="#!" onclick="delete_quote('<?= $this->CI->encryptStringArray($dt->order_id, 2) ?>')"><i class="fa-solid fa-trash"></i> Delete</a>
															</div>
														</div>
													</div>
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
	function convert_to_invoice(ex) {
		Swal.fire({
			title: 'Are you sure you want to convert this quote to invoice?',
			text: 'This quote will be moved to invoices!',
			type: 'warning',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, go ahead!',
			cancelButtonText: 'No, cancel plx!',
			confirmButtonClass: 'confirm-class',
			cancelButtonClass: 'cancel-class',
		}).then((result) => {
			if (result.value == true) {
				$.ajax({
					url: '<?php echo site_url('quotation/convert_to_invoice'); ?>',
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

	function delete_quote(ex) {
		Swal.fire({
			title: 'Are you sure you want to delete this quote?',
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
					url: '<?php echo site_url('quotation/delete'); ?>',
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