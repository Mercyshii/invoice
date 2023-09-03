<?php
$CI = &get_instance();
?>
<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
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

		<!-- row -->
		<div class="row">
			<div class="col-xl-4">
				<div class="row">
					<div class="col-xl-12">
						<div class="card">
							<div class="card-body">
								<div class="profile-statistics">
									<div class="row">
										<div class="col-12">
											<h5><u>Company Details</u></h5>
											<b>Name: </b><?= $dt->company_name ?> <br />
											<b>Phone: </b><?= $dt->company_phone ?> <br />
											<b>Email: </b><?= $dt->company_email ?> <br />
											<b>Zip Code: </b><?= $dt->zip_code ?> <br />
											<b>City: </b><?= $dt->city ?> <br />
											<b>Address: </b><?= $dt->address ?> <br />
											<b>Country: </b><?= $dt->country_name ?> <br />
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-12">
						<div class="card">
							<div class="card-body">
								<div class="profile-statistics">
									<div class="row">
										<div class="col-12">
											<h5><u>Contact Person Details</u></h5>
											<b>Name: </b><?= $dt->contact_person_name ?> <br />
											<b>Phone: </b><?= $dt->contact_person_phone ?> <br />
											<b>Email: </b><?= $dt->contact_person_email ?> <br />
										</div>
									</div>
									<div class="mt-4">
										<?php
										if ($dt->is_lead == true) {
											echo '<span class="badge badge-warning badge-sm">Lead</span>';
										} else {
											echo '<span class="badge badge-primary badge-sm">Client</span>';
										}
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-8">
				<div class="card h-auto">
					<div class="card-body">
						<div class="profile-tab">
							<div class="custom-tab-1">
								<ul class="nav nav-tabs">
									<li class="nav-item"><a href="#follow_ups" data-bs-toggle="tab" class="nav-link active show">Follow Ups <i class="las la-headset"></i></a></li>
									<li class="nav-item"><a href="#transactions" data-bs-toggle="tab" class="nav-link">Transactions <i class="las la-exchange-alt"></i></a></li>
								</ul>
								<div class="tab-content">
									<div id="follow_ups" class="tab-pane fade active show">

										<div class="row pt-3">
											<div class="col-md-12">
												<div class="card">
													<div class="card-header border-0">
														<h4>Follow Up</h4>
														<a href="javascript:void(0);" class="btn btn-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#newFollowup">Add new follow up</a>
													</div>
													<div class="card-body p-0">
														<div class="row p-4">
															<div class="col-xl-12 table-responsive">
																<table id="example1" class="display table table-striped table-sm">
																	<thead>
																		<tr>
																			<th>No.</th>
																			<th>Next Follow Up</th>
																			<th>Description</th>
																			<th>Action</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php
																		$xy = 0;
																		foreach ($followups as $fp) {
																		?>
																			<tr>
																				<td><?= ++$xy ?>.</td>
																				<td><?= $fp->followup_date ?></td>
																				<td><?= $fp->narrative ?></td>
																				<td>
																					<a href="#" onclick="get_followup('<?= $CI->encryptStringArray($fp->id) ?>')" class="btn btn-xs btn-outline-primary" title="Edit?"><i class="fa fa-edit"></i></a>
																					<a href="#" onclick="delete_followup('<?= $CI->encryptStringArray($fp->id) ?>')" class="btn btn-xs btn-outline-danger" title="Delete?"><i class="fa fa-trash"></i></a>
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
									<div id="transactions" class="tab-pane fade">

										<div class="row pt-3">
											<div class="col-md-12">
													<div class="card-body p-0">
														<div class="row p-4">
															<div class="col-xl-12 table-responsive">
																<table id="example" class="display table table-striped table-sm">
																	<thead>
																		<tr>
																			<th>Ref#.</th>
																			<th>Date</th>
																			<th class="text-danger">Due Date</th>
																			<th>TXN.Type</th>
																			<th>Status</th>
																			<th>Amount</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php
																		foreach ($transactions as $txn) {
																		?>
																			<tr>
																				<td><?= $txn->bill_no ?></td>
																				<td><?= date('d-m-Y', strtotime($txn->order_date)) ?></td>
																				<td class="text-danger"><?= date('d-m-Y', strtotime($txn->due_date)) ?></td>
																				<td><?= $txn->transaction_type_name ?></td>
																				<td><?= $txn->status_name ?></td>
																				<td><?= $txn->sub_total ?></td>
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

<div class="modal fade" id="newFollowup">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Follow up form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body" id="modalbody">
				<form id="followup_form" onsubmit="event.preventDefault(); submit_followup();">
					<input type="hidden" name="client_code" readonly required value="<?= $CI->encryptStringArray($dt->client_id) ?>" />
					<div class="row">
						<div class="col-12">
							<label>Next Follow Up date<i class="text-danger">*</i></label>
							<input type="date" name="next_followup" id="next_followup" class="form-control" required />
						</div>
						<div class="col-12 pt-3">
							<label>Follow up description<i class="text-danger">*</i></label>
							<textarea class="form-control" name="narrative" maxlength="300" id="narrative" placeholder="Write something here..."></textarea>
						</div>

						<div class="col-md-12">
							<br />
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<button type="submit" id="followup_submit_btn" class="btn btn-primary float-end">Submit</button>
							<input type="hidden" name="option" readonly required value="add" />
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>


<script>
	function get_followup(ex) {
		$.ajax({
			url: '<?php echo site_url(); ?>leads/get_followup',
			type: 'POST',
			data: {
				code: ex
			},
			success: function(response) {
				$('#modalbody').html('').html(response);
				$('#newFollowup').modal('toggle');
			}
		});
	}

	function submit_followup() {
		if ($("#next_followup").val() == '' || $("#next_followup").val() == null) {
			toastr["error"]("Next follow up date field MUST be filled! ");
			return;
		}
		if ($("#narrative").val() == '' || $("#narrative").val() == null) {
			toastr["error"]("Follow up description field MUST be filled! ");
			return;
		}

		$('#followup_submit_btn').html('').html('Wait while processing <i class="las la-spinner"></i>');
		$("#followup_submit_btn").attr("disabled", true);

		$.ajax({
			url: '<?php echo site_url(); ?>leads/add_followup',
			type: 'POST',
			data: $('#followup_form').serialize(),
			success: function(response) {
				console.log(response);
				var obj = JSON.parse(response);
				if (obj.resp == '1') {
					Swal.fire({
						title: 'Success',
						text: obj.message,
						type: 'success',
						icon: 'success',
					});

					setTimeout(function() {
						location.reload();
					}, 2500);
				} else {
					Swal.fire({
						title: 'Error',
						text: obj.message,
						type: 'warning',
						icon: 'warning',
					});

					$('#followup_submit_btn').html('').html('Submit');
					$("#followup_submit_btn").removeAttr('disabled');
				}
				//action_buttons

			}
		});
	}

	function delete_followup(ex) {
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
					url: '<?php echo site_url('leads/followup_delete'); ?>',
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