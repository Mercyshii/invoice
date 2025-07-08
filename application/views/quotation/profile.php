<?php
$CI = &get_instance();
$reference = $CI->order_reference();
$country = $this->db->where('country_id', $org->country_id)->get('countries')->row('name');
$grand_total = $quote_header->sub_total + $quote_header->tax_amount - $quote_header->discount_amount;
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
					<div class="card-header"> <?= $page ?>
						<strong><?= date('d-m-Y H:i:s', strtotime($quote_header->time_stamp)) ?></strong>
						<span class="float-end"> <strong>Status:</strong> <?= $quote_header->status_name ?></span>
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
								<div> <strong><?= $quote_header->company_name ?></strong> </div>
								<div>Attn: <?= $quote_header->contact_person_name ?></div>
								<div><?= $quote_header->address ?>, <?= $quote_header->city ?></div>
								<div>Email: <?= $quote_header->company_email ?></div>
								<div>Phone: <?= $quote_header->company_phone ?></div>
							</div>
							<div class="mt-4 col-xl-6 col-lg-6 col-md-12 col-sm-12 d-flex justify-content-lg-end justify-content-md-center justify-content-xs-start">
								<div class="row align-items-center">
									<div class="col-sm-12">
										<h6>QUOTE</h6>
										<div> Ref# <strong><?= $quote_header->bill_no ?></strong> </div>
										<div> Due date: <strong><?= date('d-m-Y', strtotime($quote_header->due_date)) ?></strong> </div>
									</div>
									<div class="col-sm-9">
										<span>Please send exact amount: <strong class="d-block"><?= $CI->order_currency($quote_header->order_id) ?> <?= number_format($grand_total, 2) ?></strong>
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
									$items = $this->quote->quote_items($quote_header->order_id);
									foreach ($items as $dt) {
										$subtotal += $dt->unit_price * $dt->qty;
									?>
										<tr>
											<td class="center"><?= ++$x ?>.</td>
											<td class="left strong"><?= $dt->item_name ?></td>
											<td class="left"><?= $dt->description ?></td>
											<td class="right"><?= $CI->order_currency($quote_header->order_id) . ' ' . number_format($dt->unit_price, 2) ?></td>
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
							<div class="col-lg-4 col-sm-5">
								<h6>Notes:</h6>
								<p>
									<?= $quote_header->narrative ?>
								</p>
							</div>
							<div class="col-lg-4 col-sm-5 ms-auto">
								<table class="table table-clear">
									<tbody>
										<tr>
											<td class="left"><strong>Subtotal</strong></td>
											<td class="right"><?= $CI->order_currency($quote_header->order_id) ?> <?= number_format($subtotal, 2) ?></td>
										</tr>
										<tr>
											<td class="left"><strong>Discount (<?= ($quote_header->discount_type == 'flat') ? 'flat' : $quote_header->discount_field . '%' ?>)</strong></td>
											<td class="right"><?= $CI->order_currency($quote_header->order_id) ?> <?= number_format($quote_header->discount_amount, 2) ?></td>
										</tr>
										<tr>
											<td class="left"><strong>Tax</strong></td>
											<td class="right"><?= $CI->order_currency($quote_header->order_id) ?> <?= number_format($quote_header->tax_amount, 2) ?></td>
										</tr>
										<tr>
											<td class="left"><strong>TOTAL</strong></td>
											<td class="right"><strong><?= $CI->order_currency($quote_header->order_id) ?> <?= number_format($grand_total, 2) ?></strong></td>
										</tr>
									</tbody>
								</table>
							</div>
							<div class="col-lg-12">
								<button class="btn btn-outline-dark btn-sm float-end" title="Share through email ?" data-bs-toggle="modal" data-bs-target="#email"><i class="fa-solid fa-envelope"></i></button>
								<button class="btn btn-info btn-sm float-end" onclick="window.open('<?= site_url('quotation/print/' . $this->CI->encryptStringArray($quote_header->order_id, 2)) ?>','Quote','width=1200px')">Print Quote <i class="fa fa-print"></i></button>
								<?php if ($quote_header->transaction_type_id == 10): // Only show if still a quote ?>
								<form method="post" action="<?= site_url('quotation/convert_to_invoice') ?>" style="display:inline;">
									<input type="hidden" name="code" value="<?= $this->CI->encryptStringArray($quote_header->order_id, 2) ?>">
									<button type="submit" class="btn btn-success btn-sm float-end" style="margin-right: 10px;">
										<i class="fa fa-exchange-alt"></i> Convert to Invoice
									</button>
								</form>
								<?php endif; ?>
								<a href="<?= site_url('quotation/edit/' . $this->CI->encryptStringArray($quote_header->order_id, 2)) ?>" class="btn btn-sm btn-primary float-end" style="margin-right: 10px;">Edit Quote <i class="fa fa-edit"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<!--********************************** Content body end ****************-->

<div class="modal fade" id="email">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Compose email</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal">
				</button>
			</div>
			<div class="modal-body">
				<form class="form" action="<?= site_url('quotation/send_email/' . $this->CI->encryptStringArray($quote_header->order_id, 2)) ?>" method="post">
					<div class="row">
						<div class="col-md-12">
							<p class="text-info"><i class="las la-info-circle"></i> Compose your email below then click send. The quote will be automatically attached and sent with this email.</p>
						</div>
						<div class="col-md-6">
							<label>From <i class="text-danger">*</i></label>
							<input type="text" class="form-control" required placeholder="e.g <?= $org->email ?>" value="<?= $org->email ?>" name="from">
						</div>
						<div class="col-md-6">
							<label>To <i class="text-danger">*</i></label>
							<input type="text" class="form-control" required placeholder="e.g <?= $quote_header->company_email ?>" value="<?= $quote_header->company_email ?>" name="to">
						</div>
						<div class="col-md-12">
							<label>Subject <i class="text-danger">*</i> <small><i>Update the email subject appropriately</i></small></label>
							<input type="text" maxlength="150" required class="form-control" placeholder="Enter the email subject" name="subject" value="Quote <?= $quote_header->bill_no ?> due on <?= date('d.m.Y', strtotime($quote_header->due_date)) ?>">
						</div>
						<div class="col-md-12 pt-3">
							<label>Email body <i class="text-danger">*</i> <small><i>Edit the email template below appropriately before sending the email.</i></small></label>
							<textarea class="form-control" id="ckeditor" name="body" placeholder="Write something here...">
								Hi <?= $quote_header->contact_person_name ?>,<br/>
								I hope you're well. Please see attached quote number <b><?= $quote_header->bill_no ?></b> for products/services requested, due on <?= date('d M Y', strtotime($quote_header->due_date)) ?>. 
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
</script>