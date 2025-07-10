<?php
$CI = &get_instance();
$reference = $CI->order_reference();
$country = $this->db->where('country_id', $org->country_id)->get('countries')->row('name');

$payments = $this->db->select('a.*, b.payment_mode_name')
	->from('order_payments as a')
	->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id')
	->where('a.order_id', $receipt_header->order_id)
	->get()->result();
$total_payments = $paying_balance = 0;
$total_payments = $this->db->select_sum('payment_amount')->where('order_id', $receipt_header->order_id)->get('order_payments')->row('payment_amount');
$subtotal = 0;
$items = $this->receipt->receipt_items($receipt_header->order_id);
foreach ($items as $dt) {
	$subtotal += $dt->unit_price * $dt->qty;
}
$grand_total = $subtotal + $receipt_header->tax_amount - $receipt_header->discount_amount;
$paying_balance = $grand_total - $total_payments;
if ($paying_balance < 0) $paying_balance = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<!-- PAGE TITLE HERE -->
	<title><?= $page ?></title>

	<style>
		/* html,*/
		body {
			font-family: "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
			font-size: <?= $org->thermal_receipt_font ?>;
			font-weight: 400;
			line-height: 1.2;
		}

		table {
			width: 100%;
			text-align: left;
		}

		.border-top {
			border-top: 1px dashed gray;
		}

		.border-bottom {
			border-bottom: 1px dashed gray;
		}

		.pull-right {
			float: right !important;
			padding-right: 47px;
		}
	</style>
	<link href="<?= base_url() ?>assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/css/style.css" rel="stylesheet">

	<!-- Required vendors -->
	<script src="<?= base_url() ?>assets/vendor/global/global.min.js"></script>
	<script src="<?= base_url() ?>assets/js/custom.js"></script>
	<script src="<?= base_url() ?>assets/js/demo.js"></script>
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

<body onload="window.print()">
	<!-- first receipt -->
	<div class="container-fluid">
		<div class="row mt-2" style="text-align:center;">
			<div class="col-12">
				<div id="co-name"><?= $org->org_name ?> <b style="float:right !important;">#<?= str_pad($receipt_header->order_id, 4, '0', STR_PAD_LEFT) ?></b></div>
			</div>
			<div class="col-12">
				<?= ($paying_balance > 0) ? 'INVOICE' : 'RECEIPT' ?> <br />
				<?= $org->box_number ?> <br>
				<?= $org->address ?> <br>
				Tel: <?= $org->phone ?><br>
				PIN: <?= $org->kra_pin ?><br>
				<u>Code: <b><?php echo $receipt_header->bill_no; ?></b> </u> <br>
				Date: <?php echo $receipt_header->time_stamp; ?> <br>
			</div>
		</div>
		<!-- end of top section -->
		<!-- body -->
		<div class="row">
			<div class="col-12 pl-1 border-top">
				<!--start of items in receipt.. -->
				<div class="row py-1 border-bottom">
					<div class="col-md-12 col-xs-12">
						<table class="table table-stripped table-sm">
							<thead>
								<tr>
									<th class="border-bottom">ITEM</th>
									<th class="border-bottom">QTY</th>
									<th class="border-bottom">PRICE</th>
									<th class="border-bottom">AMOUNT<small>(+Tax)</small></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$x = $subtotal = 0;
								$items = $this->receipt->receipt_items($receipt_header->order_id);
								foreach ($items as $dt) {
									$subtotal += $dt->unit_price * $dt->qty;
								?>
									<tr class="service">
										<td>
											<?= $dt->item_name ?>
											<?php if (!empty($dt->description)) { echo '<br><small>' . $dt->description . '</small>'; } ?>
										</td>
										<td class="center"><?= $dt->qty ?></td>
										<td><?= number_format($dt->unit_price, 2) ?></td>
										<td class="right"><?= $dt->total_amount ?></td>
									</tr>
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
				<!-- end of items section -->

				<!-- total section -->
				<div class="row pt-2">
					<table class="table table-sm">
						<tbody>
							<tr>
								<td class="left"><strong>Subtotal</strong></td>
								<td class="right"><?= $CI->order_currency($receipt_header->order_id) ?> <?= number_format($subtotal, 2) ?></td>
							</tr>
							<tr>
								<td class="left"><strong>Discount (<?= ($receipt_header->discount_type == 'flat') ? 'flat' : $receipt_header->discount_field . '%' ?>)</strong></td>
								<td class="right"><?= $CI->order_currency($receipt_header->order_id) ?> <?= number_format($receipt_header->discount_amount, 2) ?></td>
							</tr>
							<tr>
								<td class="left"><strong>Tax</strong></td>
								<td class="right"><?= $CI->order_currency($receipt_header->order_id) ?> <?= number_format($receipt_header->tax_amount, 2) ?></td>
							</tr>
							<tr>
								<td class="left"><strong>TOTAL</strong></td>
								<td class="right"><strong><?= $CI->order_currency($receipt_header->order_id) ?> <?= number_format($grand_total, 2) ?></strong></td>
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
										<small><i>Date: <?= date('d-m-Y', strtotime($pay->payment_date)) ?></i></small>
									</td>
									<td class="right"><strong><?= $CI->order_currency($receipt_header->order_id) ?> <?= number_format($pay->payment_amount, 2) ?></strong></td>
								</tr>
							<?php
							}
							?>

							<tr>
								<td class="left"><strong>Balance</strong></td>
								<td class="right"><strong><?= $CI->order_currency($receipt_header->order_id) ?> <?= number_format($paying_balance, 2) ?></strong></td>
							</tr>
						</tbody>
					</table>
				</div>

				<div style="border-top:1px dashed gray ;border-bottom: 0; margin-top: 0;margin-bottom: 0; "></div>
				<div class="row mb-2">
					<div class="col-xs-12"><b>Customer:</b> <?= $receipt_header->company_name ?> </div>
					<div class="col-md-12">
						<p>
							Signature/Stamp ....................
						</p>
					</div>
				</div>

				<div style="border-top:1px dashed gray ;border-bottom: 0; margin-top: 0;margin-bottom: 0; "></div>
				<!-- cashier section -->
				<div class="row mb-2">
					<div class="col-12">YOU WERE SERVED BY : <b><?php echo $_SESSION['firstname']; ?></b></div>
				</div>
				<div style="border-top:1px dashed gray ;border-bottom: 0; margin-top: 0;margin-bottom: 0; "></div>
				<!-- company till no -->
				<div class="row mt-2">
					<div class="col-12">
						<center>
							<div><b><?php echo $org->mpesa_details; ?></b></div>
						</center>
					</div>
				</div>
				<!-- thank you note -->
				<div class="row mt-2">
					<div class="col-12">
						<center>
							<div>**Thank you for choosing us**</div>
						</center>
					</div>
				</div>
				<!-- system provider.. -->
				<div class="row mt-2">
					<div class="col-12">
						<center>
							<div style="font-size: 9px !important;">Powered by Invoice Sasa </div>
						</center>
					</div>
				</div>

			</div>
		</div>

	</div>

	<div style="break-after:page"></div>
</body>

</html>