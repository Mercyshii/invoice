<?php
$CI = &get_instance();
?>
<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<!-- row -->
		<div class="row">
			<div class="col-xl-12">
				<?php
				if (isset($_SESSION['alert'])) {
					echo $_SESSION['alert'];
					unset($_SESSION['alert']);
				}
				$segment_id = $this->uri->segment(4);
				$user = $this->db->where('entity_id', $user_id)->get('entitys')->row();
				$company = $this->db->where('org_id', $user->org_id)->get('orgs')->row();
				// SELECT SUM(amount) FROM `subscriptions` where paid = 1 
				$subscriptions = $this->db->select_sum('amount')
					->from('subscriptions')
					->where("paid = 1")
					->where("org_id", $user->org_id)
					->get()->row('amount');
				$receipts = $this->db->select_sum('sub_total')
					->from('orders')
					->where("transaction_type_id = 1")
					->where("org_id", $user->org_id)
					->get()->row('sub_total');
				$receipt_count = $this->db->select('order_id')
					->from('orders')
					->where("transaction_type_id = 1")
					->where("org_id", $user->org_id)
					->get()->num_rows();
				$invoices = $this->db->select_sum('sub_total')
					->from('orders')
					->where("transaction_type_id = 11")
					->where("org_id", $user->org_id)
					->get()->row('sub_total');
				$invoice_count = $this->db->select('order_id')
					->from('orders')
					->where("transaction_type_id = 11")
					->where("org_id", $user->org_id)
					->get()->num_rows();
				$quotations = $this->db->select_sum('sub_total')
					->from('orders')
					->where("transaction_type_id = 10")
					->where("org_id", $user->org_id)
					->get()->row('sub_total');
				$quotation_count = $this->db->select('order_id')
					->from('orders')
					->where("transaction_type_id = 10")
					->where("org_id", $user->org_id)
					->get()->num_rows();
				$pos = $this->db->select_sum('sub_total')
					->from('orders')
					->where("transaction_type_id = 2")
					->where("org_id", $user->org_id)
					->get()->row('sub_total');
				$pos_count = $this->db->select('order_id')
					->from('orders')
					->where("transaction_type_id = 2")
					->where("org_id", $user->org_id)
					->get()->num_rows();
				?>
			</div>
			<div class="col-xl-3 col-lg-4">
				<div class="clearfix">
					<div class="card card-bx profile-card author-profile m-b30">
						<div class="card-body">
							<div class="p-5">
								<div class="author-profile">
									<div class="author-media">
										<img src="<?= base_url() ?>assets/images/<?= $user->profile_picture ?>" alt="<?= $user->firstname ?>">
									</div>
									<div class="author-info">
										<h6 class="title"><?= $user->firstname . ' ' . $user->secondname . ' ' . $user->lastname ?></h6>
										<span><?= $user->occupation ?></span>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="card">
						<div class="card-body profile-accordion pb-0">
							<div class="accordion" id="accordionExample1">
								<div class="accordion-item">
									<h2 class="accordion-header" id="headingOne1">
										<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">
											Business Overview
										</button>
									</h2>
									<div id="collapseOne1" class="accordion-collapse collapse show" aria-labelledby="headingOne1" data-bs-parent="#accordionExample1">
										<div class="accordion-body">
											<div class="about-me">
												<ul>
													<li>
														<i class="fa-solid fa-coins"></i>
														<div>
															<h6>Subscriptions</h6>
															<span><?= number_format($subscriptions, 2) ?></span>
														</div>
													</li>
													<li>
														<i class="fa-solid fa-bar-chart"></i>
														<div>
															<a href="<?= site_url('portal/admin/usr_receipts/' . $segment_id) ?>">
																<h6>Receipts</h6>
																<span><?= number_format($receipts, 2) ?> <sup class="text-danger"><?= $receipt_count ?></sup></span>
															</a>
														</div>
													</li>
													<li>
														<i class="fa-solid fa-globe"></i>
														<div>
															<a href="<?= site_url('portal/admin/usr_invoices/' . $segment_id) ?>">
																<h6>Invoices</h6>
																<span><?= number_format($invoices, 2) ?> <sup class="text-danger"><?= $invoice_count ?></sup></span>
															</a>
														</div>
													</li>
													<li>
														<i class="fa-solid fa-edit"></i>
														<div>
															<a href="<?= site_url('portal/admin/usr_quotations/' . $segment_id) ?>">
																<h6>Quotations</h6>
																<span><?= number_format($quotations, 2) ?> <sup class="text-danger"><?= $quotation_count ?></sup></span>
															</a>
														</div>
													</li>
													<li>
														<i class="fa-solid fa-eraser"></i>
														<div>
															<a href="<?= site_url('portal/admin/usr_pos/' . $segment_id) ?>">
																<h6>Purchase Orders</h6>
																<span><?= number_format($pos, 2) ?> <sup class="text-danger"><?= $pos_count ?></sup></span>
															</a>
														</div>
													</li>
												</ul>
											</div>

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
			<div class="col-xl-9 col-lg-8">

				<div class="card profile-card card-bx m-b30">
					<div class="card-body">
						<!-- Nav tabs -->
						<div class="default-tab">
							<ul class="nav nav-tabs" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" data-bs-toggle="tab" href="#subscriptions"><i class="la la-money me-2"></i> Subscriptions</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-bs-toggle="tab" href="#personalinfo"><i class="la la-users me-2"></i> Personal information</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-bs-toggle="tab" href="#company"><i class="la la-building me-2"></i> Company details</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-bs-toggle="tab" href="#picture"><i class="la la-user me-2"></i> Picture</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" data-bs-toggle="tab" href="#password"><i class="la la-lock me-2"></i> Reset Password</a>
								</li>
							</ul>
							<div class="tab-content">
								<div class="tab-pane fade show active" id="subscriptions" role="tabpanel">
									<div class="pt-4">
										<h4>Subscription list</h4>
										<div class="row">
											<div class="col-md-12 table-responsive">
												<table id="example1" class="table table-sm table-stripped table-hover">
													<thead>
														<tr>
															<th>#.Reference</th>
															<th>Amount</th>
															<th>Plan</th>
															<th>Expiry Date</th>
															<th>Status</th>
															<th>Timestamp</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$subs = $this->db->where('org_id', $user->org_id)->get('subscriptions')->result();
														foreach ($subs as $s) {
															// DD/MM/YYYY HH:mm
														?>
															<tr>
																<td><?= $s->reference ?></td>
																<td><?= $s->amount ?></td>
																<td><?= $s->plan ?></td>
																<td>
																	<input type="text" class="form-control min-date" onchange="set_newdate(<?= $s->id ?>)" id="date_<?= $s->id ?>" value="<?= date('Y-m-d H:i', strtotime($s->expiry)) ?>" style="border:unset !important;" />
																</td>
																<td>
																	<?php
																	if ($s->paid == 1) echo '<span class="text-success">Paid <i class="fa fa-check"></i></span>';
																	else echo '<span class="text-danger">Unpaid <i class="fa fa-close"></i></span>';
																	?>
																</td>
																<td><?= date('d-m-Y H:i:s', strtotime($s->time_stamp)) ?></td>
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
								<div class="tab-pane fade" id="personalinfo">
									<div class="pt-4">
										<h4>Edit personal information</h4>
										<form class="form" action="<?= site_url('users/update_profile') ?>" method="post">
											<input type="hidden" name="code" value="<?= $this->CI->encryptStringArray($user_id) ?>" required />
											<div class="row">
												<div class="col-sm-6 m-b30">
													<label class="form-label">First name <i class="text-danger">*</i></label>
													<input type="text" class="form-control" name="first_name" value="<?= $user->firstname ?>" required>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Second name</label>
													<input type="text" class="form-control" name="second_name" value="<?= $user->secondname ?>">
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Last name <i class="text-danger">*</i></label>
													<input type="text" class="form-control" name="last_name" value="<?= $user->lastname ?>" required>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Email <i class="text-danger">*</i></label>
													<input type="email" class="form-control" value="<?= $user->email ?>" required readonly>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Phone <i class="text-danger">*</i></label>
													<input type="text" maxlength="12" minlength="10" name="phone" class="form-control" value="<?= $user->phone ?>" required>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Gender</label>
													<select class="default-select form-control" id="validationCustom05" name="gender">
														<option value="" data-display="Select">Please select</option>
														<option value="Male" <?= ($user->gender == 'Male') ? 'selected' : '' ?>>Male</option>
														<option value="Female" <?= ($user->gender == 'Female') ? 'selected' : '' ?>>Female</option>
														<option value="Other" <?= ($user->gender == 'Other') ? 'selected' : '' ?>>Other</option>
													</select>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Date of birth</label>
													<input type="date" class="form-control" name="dob" value="<?= $user->dob ?>">
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Country <i class="text-danger">*</i></label>
													<select class="default-select form-control" id="validationCustom01" name="country" required>
														<option data-display="Select" value="">Please select</option>
														<?php
														foreach ($countries as $c) {
														?>
															<option value="<?= $c->country_id ?>" <?php if ($c->country_id == $user->country_id) echo 'selected'; ?>> <?= $c->name ?> </option>
														<?php
														}
														?>
													</select>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Address</label>
													<input type="text" maxlength="100" class="form-control" name="address" value="<?= $user->entity_address ?>">
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Occupation</label>
													<input type="text" maxlength="100" class="form-control" name="occupation" value="<?= $user->occupation ?>">
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Suspend Account?</label>
													<br />
													<label><input type="radio" name="active" value="0" <?= ($user->active == 0) ? 'checked' : '' ?> required /> YES</label>
													<br />
													<label><input type="radio" name="active" value="1" <?= ($user->active == 1) ? 'checked' : '' ?> required /> NO</label>
												</div>
											</div>
											<div class="row">
												<div class="col-sm-12 m-b30">
													<button type="submit" name="Submit" class="btn btn-primary">Save changes</button>
												</div>
											</div>
										</form>
									</div>
								</div>
								<div class="tab-pane fade" id="company">
									<div class="pt-4">
										<h4>Company details</h4>
										<form class="form" action="<?= site_url('users/update_company_info') ?>" method="post">
											<input type="hidden" name="code" value="<?= $this->CI->encryptStringArray($user_id) ?>" required />
											<div class="row">
												<div class="col-sm-6 m-b30">
													<label class="form-label">Business/Company/Organization Name <i class="text-danger">*</i></label>
													<input type="text" class="form-control" name="name" value="<?= $company->org_name ?>" required>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Initials of the business name (abbreviation) <i class="text-danger">*</i></label>
													<input type="text" class="form-control" name="initial" value="<?= $company->org_initial ?>" placeholder="INV" required>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Business email address <i class="text-danger">*</i></label>
													<input type="email" class="form-control" name="email" value="<?= $company->email ?>" required>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Business phone number <i class="text-danger">*</i></label>
													<input type="text" maxlength="12" minlength="10" name="phone" class="form-control" value="<?= $company->phone ?>" required>
												</div>
												<div class="col-sm-3 m-b30">
													<label class="form-label">Default currency <i class="text-danger">*</i></label>
													<select class="form-control" name="currency" required>
														<option value="">Select currency</option>
														<?php
														$currencies = $this->db->where('active', 1)->get('currencies')->result();
														foreach ($currencies as $cu) {
														?>
															<option value="<?= $cu->currency_id ?>" <?= ($cu->currency_id == $company->currency_id) ? 'selected' : '' ?>> <?= $cu->narrative . ' - ' . $cu->currency_code ?> </option>
														<?php
														}
														?>
													</select>
												</div>
												<div class="col-sm-3 m-b30">
													<label class="form-label">Country <i class="text-danger">*</i></label>
													<select class="default-select form-control" id="validationCustom01" name="country" required>
														<option data-display="Select" value="">Please select</option>
														<?php
														foreach ($countries as $c) {
														?>
															<option value="<?= $c->country_id ?>" <?php if ($c->country_id == $company->country_id) echo 'selected'; ?>> <?= $c->name ?> </option>
														<?php
														}
														?>
													</select>
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Physical address</label>
													<input type="text" maxlength="100" class="form-control" name="address" value="<?= $company->address ?>">
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Box Number</label>
													<input type="text" maxlength="100" class="form-control" name="box_number" placeholder="P.O Box 123..." value="<?= $company->box_number ?>">
												</div>
												<div class="col-sm-3 m-b30">
													<label class="form-label">KRA Pin</label>
													<input type="text" maxlength="20" class="form-control" name="kra_pin" placeholder="PADFG....." value="<?= $company->kra_pin ?>">
												</div>
												<div class="col-sm-3 m-b30">
													<label class="form-label">Tax ID or V.A.T No.</label>
													<input type="text" maxlength="20" class="form-control" name="vat_number" value="<?= $company->vat_no ?>">
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">Website URL.</label>
													<input type="text" maxlength="200" class="form-control" name="website_url" value="<?= $company->website_url ?>">
												</div>
												<div class="col-sm-6 m-b30">
													<label class="form-label">M-Pesa payment details</label>
													<textarea type="text" maxlength="100" class="form-control" name="mpesa_details" placeholder="Paybill: 123465, Account: 1562277"><?= $company->mpesa_details ?></textarea>
												</div>
												<div class="col-sm-12 m-b30">
													<label class="form-label">Receipt Disclaimer <small><i>(Appears at the receipt's footer) Max. 500 characters</i></small></label>
													<textarea type="text" maxlength="500" class="form-control" name="receipt_disclaimer" placeholder="Leave blank if not applicable"><?= $company->receipt_disclaimer ?></textarea>
												</div>

												<div class="col-sm-12 m-b30">
													<label class="form-label">Invoice Disclaimer <small><i>(Appears at the invoice's footer) Max. 500 characters</i></small></label>
													<textarea type="text" maxlength="500" class="form-control" name="invoice_disclaimer" placeholder="Leave blank if not applicable"><?= $company->invoice_disclaimer ?></textarea>
												</div>

												<div class="col-sm-12 m-b30">
													<label class="form-label">Quotation Disclaimer <small><i>(Appears at the quotation's footer) Max. 500 characters</i></small></label>
													<textarea type="text" maxlength="500" class="form-control" name="quote_disclaimer" placeholder="Leave blank if not applicable"><?= $company->quote_disclaimer ?></textarea>
												</div>

												<div class="col-sm-12 m-b30">
													<label class="form-label">Purchase Order Disclaimer <small><i>(Appears at the P.O's footer) Max. 700 characters</i></small></label>
													<textarea type="text" maxlength="500" class="form-control" name="purchase_disclaimer" placeholder="e.g. Payment Terms. Leave blank if not applicable"><?= $company->purchase_disclaimer ?></textarea>
												</div>

											</div>
											<div class="row">
												<div class="col-sm-12 m-b30">
													<button type="submit" name="Submit" class="btn btn-primary">Save changes</button>
												</div>
											</div>
										</form>
									</div>
								</div>
								<div class="tab-pane fade" id="picture">
									<div class="pt-4 pb-4">
										<div class="row">
											<div class="col-md-6">
												<h4>User profile picture</h4>
												<div class="author-profile" style="text-align: left;">
													<div class="author-media">
														<img src="<?= base_url() ?>assets/images/<?= $user->profile_picture ?>" alt="<?= $user->firstname ?>" style="max-height: 150px;">
													</div>
												</div>
												<form class="form" action="<?= site_url('users/update_profile_picture') ?>" method="post" enctype="multipart/form-data">
													<input type="hidden" name="code" value="<?= $this->CI->encryptStringArray($user_id) ?>" required />
													<label><small>Recommended size (250 x 250) pixels</small></label>
													<br />
													<input type="file" name="picture" accept="image/*" required />

													<br />
													<br />
													<button class="btn btn-primary" type="submit">Save changes</button>
												</form>
											</div>
											<div class="col-md-6">
												<h4>Company logo</h4>
												<div class="author-profile" style="text-align: left;">
													<div class="author-media">
														<img src="<?= base_url() ?>assets/images/company/<?= $company->logo ?>" alt="<?= $user->firstname ?>" style="max-height: 150px;">
													</div>
												</div>
												<form class="form" action="<?= site_url('users/update_logo') ?>" method="post" enctype="multipart/form-data">
													<input type="hidden" name="code" value="<?= $this->CI->encryptStringArray($user_id) ?>" required />
													<label><small>Recommended size (250 x 250) pixels</small></label>
													<br />
													<input type="file" name="picture" accept="image/*" required />

													<br />
													<br />
													<button class="btn btn-primary" type="submit">Save changes</button>
												</form>
											</div>
										</div>
									</div>
								</div>
								<div class="tab-pane fade" id="password">
									<div class="pt-4">
										<h4>Password</h4>
										<form action="<?= site_url('users/password_change') ?>" method="post">
											<input type="hidden" name="code" value="<?= $this->CI->encryptStringArray($user_id) ?>" required />
											<div class="row">
												<div class="col-md-6">
													<label>Password <i class="text-danger">*</i></label>
													<input type="password" name="password" class="form-control" required maxlength="30" />
												</div>
												<div class="col-md-6">
													<label>Confirm Password <i class="text-danger">*</i></label>
													<input type="password" name="cpassword" class="form-control" required maxlength="30" />
												</div>
												<div class="col-md-12">
													<br />
													<button type="submit" class="btn btn-primary">Save changes</button>
												</div>
											</div>
										</form>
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
	function set_newdate(e) {
		$.ajax({
			url: '<?php echo site_url('portal/admin/set_newdate'); ?>',
			type: 'POST',
			data: {
				dt: $('#date_' + e).val(),
				id: e
			},
			success: function(resp) {
				var obj = JSON.parse(resp);
				if (obj.resp == "1") {
					swal(
						'Success',
						obj.message,
						'success'
					);
				} else {
					swal(
						'Failed',
						obj.message + ' :)',
						'error'
					);
				}
			}
		});
	}
</script>