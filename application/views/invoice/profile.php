<?php
$CI = &get_instance();
$reference = $CI->order_reference();
$country = $this->db->where('country_id', $org->country_id)->get('countries')->row('name');

$payments = $this->db->select('a.*, b.payment_mode_name')
	->from('order_payments as a')
	->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id')
	->where('a.order_id', $invoice_header->order_id)
	->get()->result();
$total_payments = $paying_balance = 0;
$total_payments = $this->db->select_sum('payment_amount')->where('order_id', $invoice_header->order_id)->get('order_payments')->row('payment_amount');
$grand_total = $invoice_header->sub_total + $invoice_header->tax_amount - $invoice_header->discount_amount;
$paying_balance = $grand_total - $total_payments;
?>
<!--**********************************
            Content body start
***********************************-->

<style>
	.close-btn {
		margin-top: 30px;
	}

	.item-row {
		border-top: 1px solid #F3F0EC;
		padding: 10px;
	}
</style>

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

		<div class="row">
			<div class="col-md-12">
				<div class="card mt-3">
					<div class="card-header">
						<?= $page ?>
						<strong><?= date('d-m-Y H:i:s', strtotime($invoice_header->time_stamp)) ?></strong>
						<span class="float-end"><strong>Status:</strong> <?= $invoice_header->status_name ?></span>
					</div>
					<div class="card-body">
						<div class="row mb-5">
							<div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-12">
								<h6>From:</h6>
								<div> <strong><?= $org->org_name ?></strong> </div>
								<div><?= $org->address ?>, <?= $country ?></div>
								<div>Email: <?= $org->email ?></div>
								<div>Phone: <?= $org->phone ?></div>
								<div>Tax ID: <?= $org->vat_no ?></div>
							</div>
							<div class="mt-4 col-xl-3 col-lg-3 col-md-6 col-sm-12">
								<h6>To:</h6>
								<div> <strong><?= $invoice_header->company_name ?></strong> </div>
								<div>Attn: <?= $invoice_header->contact_person_name ?></div>
								<div><?= $invoice_header->address ?>, <?= $invoice_header->city ?></div>
								<div>Email: <?= $invoice_header->company_email ?></div>
								<div>Phone: <?= $invoice_header->company_phone ?></div>
							</div>
							<div class="mt-4 col-xl-6 col-lg-6 col-md-12 col-sm-12 d-flex justify-content-lg-end justify-content-md-center justify-content-xs-start">
								<div class="row align-items-center">
									<div class="col-sm-12">
										<h6>INVOICE</h6>
										<div> Ref# <strong><?= $invoice_header->bill_no ?></strong> </div>
										<?php if ($invoice_header->transaction_type_id != 12) : ?>
											<div> Due date: <strong><?= date('d-m-Y', strtotime($invoice_header->due_date)) ?></strong> </div>
										<?php endif; ?>
									</div>
									<div class="col-sm-9">
										<?php if ($invoice_header->transaction_type_id == 12) : ?>
											<div class="text-primary"><u> Frequency: <strong><?= $invoice_header->recurrent_day; ?> <?= ($invoice_header->recurrent_frequency == 'Annually') ? '/ ' . date('M', strtotime('2023/' . $invoice_header->recurrent_month . '/1')) : '' ?> <?= $invoice_header->recurrent_frequency ?></strong> </u></div>
										<?php endif; ?>
										<span>Please send exact amount: <strong class="d-block"><?= $CI->default_currency()->currency_code ?> <?= number_format($grand_total, 2) ?></strong>
									</div>
								</div>
							</div>
						</div>
						<div class="table-responsive">
							<table class="table table-border">
								<thead>
									<tr>
										<th class="center">#</th>
										<th>Item</th>
										<th>Description</th>
										<th class="right">Unit Cost</th>
										<th class="center">Qty</th>
										<th class="center">Tax</th>
										<th class="right">Subtotal</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$x = $subtotal = 0;
									$items = $this->invoice->invoice_items($invoice_header->order_id);
									foreach ($items as $dt) {
										$subtotal += $dt->unit_price * $dt->qty;
									?>
										<tr>
											<td class="center"><?= ++$x ?>.</td>
											<td class="left strong"><?= $dt->item_name ?></td>
											<td class="left"><?= $dt->description ?></td>
											<td class="right"><?= $CI->default_currency()->currency_code ?> <?= number_format($dt->unit_price, 2) ?></td>
											<td class="center"><?= $dt->qty ?></td>
											<td class="center"><?= $dt->tax_amount ?></td>
											<td class="right"><?= $dt->total_amount ?></td>
										</tr>
									<?php
									}
									?>
								</tbody>
							</table>
						</div>
						<div class="row">
							<div class="col-lg-4 col-12 mb-3">
								<h6>Notes:</h6>
								<p>
									<?= $invoice_header->narrative ?>
								</p>
							</div>
							<div class="col-lg-4 col-12 ms-lg-auto">
								<table class="table table-clear">
									<tbody>
										<tr>
											<td class="left"><strong>Subtotal</strong></td>
											<td class="right"><?= $CI->default_currency()->currency_code ?> <?= number_format($invoice_header->sub_total, 2) ?></td>
										</tr>
										<tr>
											<td class="left"><strong>Discount (<?= ($invoice_header->discount_type == 'flat') ? 'flat' : $invoice_header->discount_field . '%' ?>)</strong></td>
											<td class="right"><?= $CI->default_currency()->currency_code ?> <?= number_format($invoice_header->discount_amount, 2) ?></td>
										</tr>
										<tr>
											<td class="left"><strong>Tax</strong></td>
											<td class="right"><?= $CI->default_currency()->currency_code ?> <?= number_format($invoice_header->tax_amount, 2) ?></td>
										</tr>
										<tr>
											<td class="left"><strong>TOTAL</strong></td>
											<td class="right"><strong><?= $CI->default_currency()->currency_code ?> <?= number_format($invoice_header->sub_total + $invoice_header->tax_amount - $invoice_header->discount_amount, 2) ?></strong></td>
										</tr>

										<?php
										$xy = 0;
										foreach ($payments as $pay) {
											$total_payments += $pay->payment_amount;
											$xy++;
											if ($xy == 1) {
												echo '<tr><th colspan="2" style="text-align: center;"><strong>PAYMENTS</strong></th></tr>';
											}
										?>
											<tr>
												<td class="left">
													<strong><?= $pay->payment_mode_name ?> - <?= $pay->reference ?></strong>
													<br />
													<small>
														<i>Date: <?= date('d-m-Y', strtotime($pay->payment_date)) ?></i>
														<a href="#" class="rgp" onclick="get_payment('<?= $this->CI->encryptStringArray($pay->id, 2) ?>')" title=" Edit ?"><i class="fa fa-edit"></i></a>
														<a href="#" class="rgd" onclick="delete_payment('<?= $this->CI->encryptStringArray($pay->id, 2) ?>')" title="Delete ?"><i class="fa fa-trash"></i></a>
													</small>
												</td>
												<td class="right"><strong><?= $CI->default_currency()->currency_code ?> <?= number_format($pay->payment_amount, 2) ?></strong></td>
											</tr>
										<?php
										}
										?>

										<tr>
											<td class="left"><strong>Balance</strong></td>
											<td class="right"><strong><?= $CI->default_currency()->currency_code ?> <?= number_format($paying_balance, 2) ?></strong></td>
										</tr>

									</tbody>
								</table>
							</div>
							<div class="col-lg-12">
								<?php if ($invoice_header->transaction_type_id != 12) { ?>
									<button class="btn btn-outline-dark btn-sm float-end" title="Share through email ?" data-bs-toggle="modal" data-bs-target="#email"><i class="fa-solid fa-envelope"></i></button>
									<button class="btn btn-dark btn-sm float-end" onclick="window.open('<?= site_url('invoice/delivery_note/' . $this->CI->encryptStringArray($invoice_header->order_id, 2)) ?>','Delivery Note','width=1200px')" title="Delivery Note" style="margin-right: 10px;">D. Note <i class="las la-truck"></i></button>
									<button class="btn btn-dark btn-sm float-end" onclick="window.open('<?= site_url('invoice/thermal_print/' . $this->CI->encryptStringArray($invoice_header->order_id, 2)) ?>','Invoice','width=600px')" style="margin-right: 10px;">Print (thermal printer) <i class="fa fa-print"></i></button>
									<button class="btn btn-dark btn-sm float-end" onclick="window.open('<?= site_url('invoice/print/' . $this->CI->encryptStringArray($invoice_header->order_id, 2)) ?>','Invoice','width=1200px')" style="margin-right: 10px;">Print (A4 size) <i class="fa fa-print"></i></button>
									<a href="<?= site_url('invoice/edit/' . $this->CI->encryptStringArray($invoice_header->order_id, 2)) ?>" class="btn btn-sm btn-primary float-end" style="margin-right: 10px;">Edit <i class="fa fa-edit"></i></a>
								<?php } else {
								?>
									<a href="<?= site_url('invoice/redit/' . $this->CI->encryptStringArray($invoice_header->order_id, 2)) ?>" class="btn btn-sm btn-primary float-end" style="margin-right: 10px;">Edit <i class="fa fa-edit"></i></a>
								<?php
								}; ?>
								<?php if ($paying_balance > 0 && $invoice_header->transaction_type_id != 12) : ?>
									<button type="button" data-bs-toggle="modal" data-bs-target="#receivePayment" class="btn btn-sm btn-dark float-end" style="margin-right: 10px;">Receive Payment <i class="las la-hand-holding-usd"></i></a>
									<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<!--*************************
    Content body end 
***********************-->

<?php if ($paying_balance > 0) : ?>
	<div class="modal fade" id="receivePayment">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Receive payment</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal">
					</button>
				</div>
				<div class="modal-body">
					<form class="form" action="<?= site_url('invoice/add_payment/' . $this->CI->encryptStringArray($invoice_header->order_id, 2)) ?>" method="post">
						<div class="row">
							<div class="col-md-6">
								<label>Payment mode <i class="text-danger">*</i> <a href="<?= site_url('settings/payment_modes') ?>" class="badge badge-sm badge-dark">Add New <i class="fa fa-plus"></i></a></label>
								<select class="form-control" name="payment_mode" required>
									<option value="">~Select payment mode~</option>
									<?php
									foreach ($payment_modes as $pm) {
									?>
										<option value="<?= $pm->payment_mode_id ?>"> <?= $pm->payment_mode_name ?> </option>
									<?php
									}
									?>
								</select>
							</div>
							<div class="col-md-6">
								<label>Amount receiving <i class="text-danger">*</i></label>
								<input type="number" step="0.01" min="1" max="<?= $paying_balance ?>" required class="form-control" value="<?= $paying_balance ?>" placeholder="enter paid amount" name="amount_paying">
							</div>
							<div class="col-md-6">
								<label>Reference <small>(payment reference code)</small></label>
								<input type="text" maxlength="30" minlength="2" class="form-control" placeholder="enter N/A if not available" name="reference">
							</div>
							<div class="col-md-6">
								<label>Payment date <i class="text-danger">*</i></label>
								<input type="date" class="form-control" placeholder="enter date" value="<?= date('Y-m-d') ?>" name="payment_date" required>
							</div>
							<div class="col-md-6">
								<label>Due date <small><i>(especially cheques)</i></small></label>
								<input type="date" class="form-control" placeholder="enter date" name="due_date">
							</div>
							<div class="col-md-6">
								<label>Paid by </label>
								<input type="text" maxlength="20" minlength="2" class="form-control" placeholder="enter name of payer" name="paid_by">
							</div>
							<div class="col-md-12">
								<label>Narrative </label>
								<textarea class="form-control" name="narrative" placeholder="Write some description here..."></textarea>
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
<?php endif; ?>

<div class="modal fade" id="editPayment">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Edit payment</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body" id="payment_form">
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="email">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Compose email</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body">
				<form class="form" action="<?= site_url('invoice/send_email/' . $this->CI->encryptStringArray($invoice_header->order_id, 2)) ?>" method="post">
					<div class="row">
						<div class="col-md-12">
							<p class="text-info"><i class="las la-info-circle"></i> Compose your email below then click send. The invoice will be automatically attached and sent with this email.</p>
						</div>
						<div class="col-md-6">
							<label>From <i class="text-danger">*</i></label>
							<input type="text" class="form-control" required placeholder="e.g <?= $org->email ?>" value="<?= $org->email ?>" name="from">
						</div>
						<div class="col-md-6">
							<label>To <i class="text-danger">*</i></label>
							<input type="text" class="form-control" required placeholder="e.g <?= $invoice_header->company_email ?>" value="<?= $invoice_header->company_email ?>" name="to">
						</div>
						<div class="col-md-12">
							<label>Subject <i class="text-danger">*</i> <small><i>Update the email subject appropriately</i></small></label>
							<input type="text" maxlength="150" required class="form-control" placeholder="Enter the email subject" name="subject" value="Invoice <?= $invoice_header->bill_no ?> due on <?= date('d.m.Y', strtotime($invoice_header->due_date)) ?>">
						</div>
						<div class="col-md-12 pt-3">
							<label>Email body <i class="text-danger">*</i> <small><i>Edit the email template below appropriately before sending the email.</i></small></label>
							<textarea class="form-control" id="ckeditor" name="body" placeholder="Write something here...">
								Hi <?= $invoice_header->contact_person_name ?>,<br/>
								I hope you're well. Please see attached invoice number <b><?= $invoice_header->bill_no ?></b> for products/services requested, due on <?= date('d M Y', strtotime($invoice_header->due_date)) ?>. 
								Don't hesitate to reach out if you have any questions.<br/>

								Kind regards,<br/>
								<?= $_SESSION['firstname'] ?>
							</textarea>
						</div>

						<div class="col-md-12">
							<br />
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<button type="submit" id="send" class="btn btn-primary float-end">Send <i class="fa-solid fa-send"></i></button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>


<script>
	// $("#send").click(function() {
	// 	$('#send').html('').html('Wait while processing <i class="las la-spinner"></i>');
	// 	$("#send").attr("disabled", true);
	// });

	function get_payment(ex) {
		$.ajax({
			url: '<?php echo site_url('invoice/get_payment'); ?>',
			type: 'POST',
			data: {
				code: ex,
			},
			success: function(resp) {
				$('#payment_form').html('').html(resp);
				$('#editPayment').modal('toggle');
			}
		});

	}

	function delete_payment(ex) {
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
					url: '<?php echo site_url('invoice/delete_payment'); ?>',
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