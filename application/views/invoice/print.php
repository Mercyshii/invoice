<!DOCTYPE html>
<html lang="en" class="h-100">

<?php
$CI = &get_instance();
$reference = $CI->order_reference();
$country = $this->db->where('country_id', $org->country_id)->get('countries')->row('name');

$payments = $this->db->select('a.*, b.payment_mode_name')
	->from('order_payments as a')
	->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id')
	->where('a.order_id', $invoice_header->order_id)
	->get()->result();
$total_payments = $grand_total = 0;
$total_payments = $this->db->select_sum('payment_amount')->where('order_id', $invoice_header->order_id)->get('order_payments')->row('payment_amount');
$grand_total = $invoice_header->sub_total + $invoice_header->tax_amount - $invoice_header->discount_amount;
$paying_balance = $grand_total - $total_payments;
?>

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="iOSoft solutions">
	<meta name="author" content="Reagan">
	<meta name="robots" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- PAGE TITLE HERE -->
	<title><?= $page ?></title>

	<!-- FAVICONS ICON -->
	<link href="<?= base_url() ?>assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/css/style.css" rel="stylesheet">
	<style>
		@media print {
			.no-print {
				display: none !important;
			}

			body {
				font-family: poppins, sans-serif, sans-serif !important;
				font-size: 0.775rem !important;
				font-weight: 300 !important;
				line-height: 1.3 !important;
				color: #888888 !important;
				-webkit-text-size-adjust: 100% !important;
				-webkit-tap-highlight-color: rgba(0, 0, 0, 0) !important;
			}
		}

		body {
			font-family: poppins, sans-serif, sans-serif !important;
			font-size: 0.875rem !important;
			font-weight: 400 !important;
			line-height: 1.5 !important;
			color: #888888 !important;
			-webkit-text-size-adjust: 100% !important;
			-webkit-tap-highlight-color: rgba(0, 0, 0, 0) !important;
		}
	</style>
</head>

<body class="vh-100">
	<div class="page-wraper">

		<div class="content-body" style="margin-left: 1rem !important;">
			<!-- row -->
			<div class="container-fluid" style="padding: 10px 25px 10px 10px !important">
				<div class="row">
					<div class="card" style="border: none">
						<div class="card-header" style="padding: 10px !important; border-bottom: 3px solid <?=$org->invoice_template_color?>;">
							<img src="<?= base_url('assets/images/company/' . $org->logo) ?>" style="max-height: 35px;" />
							<strong><?= date('d-m-Y H:i:s', strtotime($invoice_header->time_stamp)) ?></strong>
							<span class="float-end"><strong>Status:</strong> <?= $invoice_header->status_name ?></span>
						</div>
						<div class="card-body">
							<div class="row mb-4" style="border-bottom: 1px solid <?=$org->invoice_template_color?>">
								<div class="mt-1 col-xl-4 col-lg-4 col-md-4 col-sm-12">
									<h6>From:</h6>
									<div> <strong><?= $org->org_name ?></strong> </div>
									<div><?= $org->address ?>, <?= $country ?></div>
									<div>Email: <?= $org->email ?></div>
									<div>Phone: <?= $org->phone ?></div>
									<div>Tax ID: <?= $org->vat_no ?></div>
								</div>
								<div class="mt-1 col-xl-4 col-lg-4 col-md-4 col-sm-12">
									<h6><?=(isset($page_tag)) ? 'Deliver To:' : 'To:'?></h6>
									<div> <strong><?= $invoice_header->company_name ?></strong> </div>
									<div>Attn: <?= $invoice_header->contact_person_name ?></div>
									<div><?= $invoice_header->address ?>, <?= $invoice_header->city ?></div>
									<div>Email: <?= $invoice_header->company_email ?></div>
									<div>Phone: <?= $invoice_header->company_phone ?></div>
								</div>
								<div class="mt-1 col-xl-4 col-lg-4 col-md-4 col-sm-12">
									<h6><?=(isset($page_tag)) ? $page : $order->transaction_type_name?></h6>
									<div> Ref# <strong><?= $invoice_header->bill_no ?></strong> </div>
									<div> <?=(isset($page_tag)) ? 'Order' : 'Invoice '?> date: <strong><?= date('d-m-Y', strtotime($invoice_header->order_date)) ?></strong> </div>
									<div> Due date: <strong><?= date('d-m-Y', strtotime($invoice_header->due_date)) ?></strong> </div>
									<div>
										<span>Please send exact amount: <strong class="d-block"><?= $CI->default_currency()->currency_code ?> <?= number_format($grand_total, 2) ?></strong>
									</div>
								</div>
							</div>
							<div class="table-responsive" style="height: 37vh">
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
												<td class="left strong">
													<?= $dt->item_name ?>
												</td>
												<td class="left">
													<?= !empty($dt->description) ? $dt->description : '' ?>
												</td>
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
								<div class="col-lg-4 col-12 mb-3" style="padding:15px;">
									<h6>Notes:</h6>
									<div>
										<?= $invoice_header->narrative ?>
									</div>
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
												<td class="left"><strong>Tax(VAT)</strong></td>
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
								<div class="col-lg-12 no-print">
									<button class="btn btn-dark float-end" onclick="window.print()">Print <i class="fa fa-print"></i></button>
								</div>
								<div class="col-md-12">
									<p style="font-size: xx-small; font-weight:200"><?= $org->invoice_disclaimer ?></p>
								</div>
								<div class="col-md-12 mt-1" style="border-top: 3px solid <?=$org->invoice_template_color?>;">
									<p style="font-size: small; text-align:center">Thank you for your business!</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>

	<!--**********************************
	Scripts
***********************************-->
	<!-- Required vendors -->
	<script src="<?= base_url() ?>assets/vendor/global/global.min.js"></script>
	<script src="<?= base_url() ?>assets/js/custom.js"></script>
	<script src="<?= base_url() ?>assets/js/demo.js"></script>
</body>

</html>