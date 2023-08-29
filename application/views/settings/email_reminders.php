<?php
$CI = &get_instance();
$org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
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

						<?php if ($org->invoice_reminders == 0) : ?>
							<a href="<?= site_url('settings/enable_email_reminders') ?>" class="btn btn-primary btn-sm light float-end">Enable email reminders <i class="fa fa-check-circle"></i></a>
						<?php endif; ?>
						<?php if ($org->invoice_reminders == 1) : ?>
							<a href="<?= site_url('settings/disable_email_reminders') ?>" class="btn btn-warning btn-sm light float-end">Disable email reminders <i class="fa fa-close"></i></a>
						<?php endif; ?>

						<button type="button" data-bs-toggle="modal" data-bs-target="#addTemplate" class="btn btn-primary btn-sm float-end" style="margin-right: 5px;">Add Reminder <i class="las la-plus-circle"></i></button>
					</div>
				</div>
			</div>
			<div class="col-md-12 mb-3">
				<?php if ($org->invoice_reminders == 0 && count($reminders) > 0) : ?>
					<div class="alert alert-warning alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> Good job! We noticed you have created <strong>Email Reminder Template(s)</strong>. You now need to <code>activate</code> sending of email reminders by clicking <span class="badge badge-sm badge-info">Enable Email Reminders <i class="fa fa-external-link"></i></span> button above, for <strong>Invoice Sasa</strong> to send reminders to your clients using the <code>Enabled</code> templates <i class="fa fa-warning"></i><i class="fa fa-warning"></i></div>
				<?php endif; ?>
				<?php if ($org->invoice_reminders == 1 && count($reminders) == 0) : ?>
					<div class="alert alert-info alert-dismissible alert-alt fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close"></button> <strong>Email reminders enabled!</strong> You now need to <code>add reminder(s)</code> by clicking <span class="badge badge-sm badge-outline-primary">Add Reminder <i class="fa fa-external-link"></i></span> button above. <strong>Invoice Sasa</strong> will use the added reminders to send email notifications to your clients using the <code>Enabled</code> reminder templates <i class="las la-check-circle"></i></div>
				<?php endif; ?>
			</div>
		</div>

		<div class="row">

			<div class="col-md-9">
				<div class="card">
					<div class="card-body">
						<h4 class="heading mb-0">Templates List</h4>
						<div class="row">
							<div class="col-md-12 col-xs-12 table">
								<table id="example1" class="table table-stripped table-sm">
									<thead>
										<tr>
											<th>Reference</th>
											<th>Period</th>
											<th>Status</th>
											<th>Timestamp</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach ($reminders as $dt) {
										?>
											<tr>
												<td><?= $dt->reference ?></td>
												<td><?= $dt->number_of_days . ' days ' . strtoupper($dt->before_after) . ' due date' ?></td>
												<td>
													<?php
													if ($dt->active == 1) {
														echo '<a href="' . site_url('settings/activate_template/' . $this->CI->encryptStringArray($dt->id, 1)) . '" class="badge badge-sm badge-info">Enabled <i class="las la-check-circle"></i></a>';
													} else {
														echo '<a href="' . site_url('settings/activate_template/' . $this->CI->encryptStringArray($dt->id, 1)) . '" class="badge badge-sm badge-warning">Disabled</a>';
													}
													?>
												</td>
												<td><?= $dt->time_stamp ?></td>
												<td>
													<a href="#!" onclick="get_reminder_template('<?= $this->CI->encryptStringArray($dt->id, 1) ?>')" class="btn btn-xs light btn-primary">Edit <i class="las la-edit"></i></a>
													<a href="<?= site_url('settings/delete_email_template/' . $this->CI->encryptStringArray($dt->id, 1)) ?>" class="btn btn-xs light btn-danger">Delete <i class="las la-trash"></i></a>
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

			<div class="col-md-3">
				<div class="card">
					<div class="card-body">
						<h4 class="heading mb-0">Guide codes</h4>
						<p class="text-info"><i class="las la-info-circle"></i> Use the codes below to build your template</p>
						<div class="row">
							<div class="col-md-12 col-xs-12" class="table-responsive" style="overflow: scroll;">
								<table class="table table-sm table-stripped">
									<tbody>
										<tr>
											<td>Bill number</td>
											<td><code>[bill_no]</code></td>
										</tr>
										<tr>
											<td>Client/Supplier name</td>
											<td><code>[client_name]</code></td>
										</tr>
										<tr>
											<td>Client contact person name</td>
											<td><code>[contact_person_name]</code></td>
										</tr>
										<tr>
											<td>Bill date</td>
											<td><code>[bill_date]</code></td>
										</tr>
										<tr>
											<td>Bill amount</td>
											<td><code>[bill_amount]</code></td>
										</tr>
										<tr>
											<td>Bill balance</td>
											<td><code>[bill_balance]</code></td>
										</tr>
										<tr>
											<td>Due date</td>
											<td><code>[due_date]</code></td>
										</tr>
										<tr>
											<td>No. of days</td>
											<td><code>[days]</code></td>
										</tr>
										<tr>
											<td>Business(<?= $org->org_name ?>)</td>
											<td><code>[my_business_name]</code></td>
										</tr>
										<tr>
											<td>First name (<?= $_SESSION['firstname'] ?>)</td>
											<td><code>[my_fname]</code></td>
										</tr>
										<tr>
											<td>Second name (<?= $_SESSION['secondname'] ?>)</td>
											<td><code>[my_sname]</code></td>
										</tr>
										<tr>
											<td>Last name (<?= $_SESSION['lastname'] ?>)</td>
											<td><code>[my_lname]</code></td>
										</tr>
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

<!-- Modal start -->
<div class="modal fade" id="addTemplate">
	<div class="modal-dialog modal-lg" role="document" style="top: 5%">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Add Reminder</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<form role="form" method="post" action="<?= site_url('settings/add_template') ?>">
					<div class="row">

						<div class="col-md-12 col-sm-12 col-xs-12">
							<label>Number of days <i class="text-danger">*</i> <small>(Select the number of days before or after which the email will be sent e.g. 14")</small></label>
							<select class="form-control" name="number_of_days" required >
								<option value="3">3 days</option>
								<option value="7">7 days</option>
								<option value="14">14 days</option>
								<option value="21">21 days</option>
								<option value="30">30 days</option>
								<option value="60">60 days</option>
								<option value="90">90 days</option>
							</select>
						</div>
						<div class="col-md-6 col-sm-6 col-xs-12 pt-3">
							<label>Send email <i class="text-danger">*</i></label>
							<br />
							<label><input type="radio" name="timing" required value="Before" checked /> Before due date</label>
							<br />
							<label><input type="radio" name="timing" required value="After" /> After due date</label>
						</div>
						<div class="col-md-6 col-sm-6 col-xs-12 pt-3">
							<label>Reminder status <i class="text-danger">*</i></label>
							<br />
							<label><input type="radio" name="active" required value="1" checked /> Enabled</label>
							<br />
							<label><input type="radio" name="active" required value="0" /> Disabled</label>
						</div>
						<div class="col-md-12 pt-3">
							<label>Subject <i class="text-danger">*</i> <small><i>Update the email subject appropriately</i></small></label>
							<input type="text" maxlength="150" required class="form-control" placeholder="Upcoming payment reminder - [bill_no]" name="subject">
						</div>
						<div class="col-md-12 pt-3">
							<label>Email body <i class="text-danger">*</i> <small><i>Edit the email template below appropriately before sending the email.</i></small></label>
							<textarea class="form-control ckeditor" name="body" placeholder="Write something here...">
								Dear [client_name], <br/><br/>

								Hope you are doing well. This is just a friendly reminder that payment of [bill_amount] for your unpaid invoice [bill_no] is due on [due_date].<br/><br/>

								Please feel free to contact me if you have any questions about the invoice, or if you’d like to arrange your payment.<br/><br/>

								Regards, <br>
								[my_business_name], <br>
								[my_fname] 
							</textarea>
						</div>
						<div class="col-md-12 mt-5">
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary light float-end">Submit</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="reminder_modal">
	<div class="modal-dialog modal-lg" role="document" style="top: 5%">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Edit Reminder <small>Edit the template details and click <code>update</code> button below.</small></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<form role="form" method="post" action="<?= site_url('settings/update_template') ?>">
					<input type="hidden" name="code" id="code" required />
					<div class="row">
						<div class="col-md-12 col-sm-12 col-xs-12">
							<label>Number of days <i class="text-danger">*</i> <small>(Select the number of days before or after which the email will be sent e.g. 14")</small></label>
							<select class="form-control" name="number_of_days" required id="number_of_days" >
								<option value="3">3 days</option>
								<option value="7">7 days</option>
								<option value="14">14 days</option>
								<option value="21">21 days</option>
								<option value="30">30 days</option>
								<option value="60">60 days</option>
								<option value="90">90 days</option>
							</select>
						</div>
						<div class="col-md-6 col-sm-6 col-xs-12 pt-3">
							<label>Send email <i class="text-danger">*</i></label>
							<br />
							<label><input type="radio" name="timing" id="timing_1" required value="Before" /> Before due date</label>
							<br />
							<label><input type="radio" name="timing" id="timing_2" required value="After" /> After due date</label>
						</div>
						<div class="col-md-6 col-sm-6 col-xs-12 pt-3">
							<label>Reminder status <i class="text-danger">*</i></label>
							<br />
							<label><input type="radio" name="active" id="active_1" required value="1" /> Enabled</label>
							<br />
							<label><input type="radio" name="active" id="active_2" required value="0" /> Disabled</label>
						</div>
						<div class="col-md-12 pt-3">
							<label>Subject <i class="text-danger">*</i> <small><i>Update the email subject appropriately</i></small></label>
							<input type="text" maxlength="150" required class="form-control" placeholder="Upcoming payment reminder - [bill_no]" name="subject" id="subject">
						</div>
						<div class="col-md-12 pt-3">
							<label>Email body <i class="text-danger">*</i> <small><i>Edit the email template below appropriately before sending the email.</i></small></label>
							<textarea class="form-control" name="body" id="body" placeholder="Write something here..."></textarea>
						</div>
						<div class="col-md-12 mt-5">
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary light float-end">Update</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Modal END -->

<script>
	function get_reminder_template(ex) {
		$.ajax({
			url: '<?php echo site_url('settings/get_reminder_template'); ?>',
			type: 'POST',
			data: {
				code: ex,
			},
			success: function(resp) {

				ClassicEditor
					.create(document.querySelector('#body'))
					.catch(error => {
						console.error(error);
					});

				var obj = JSON.parse(resp);
				if (obj.resp == "1") {
					$('#code').val(obj.code);
					$('#subject').val(obj.subject);
					$('#number_of_days').val(obj.number_of_days).change();
					$('#body').val(obj.body);
					if (obj.timing == 'Before') {
						$("#timing_1").prop("checked", true);
					} else if (obj.timing == 'After') {
						$("#timing_2").prop("checked", true);
					}

					if (obj.active == '1') {
						$("#active_1").prop("checked", true);
					} else if (obj.active == '2') {
						$("#active_2").prop("checked", true);
					}
				} else {
					swal(
						'Failed',
						obj.message + ' :)',
						'error'
					);
				}
				$('#reminder_modal').modal('toggle');
			}
		});
	}
</script>