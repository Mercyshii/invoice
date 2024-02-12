<?php
$CI = &get_instance();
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

	.rgfont {
		font-size: 13px !important;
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
				<div class="card">
					<div class="card-header border-0">
						<button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
						<h4 class="heading mb-0"><?= $page ?></h4>
					</div>
					<div class="card-body p-4">
						<form id="receipt_form" onsubmit="event.preventDefault(); submit_receipt();">
							<div class="row">
								<div class="col-md-6 col-sm-6" id="existing_customer">
									<label>Customer/Company <i class="text-danger">*</i> <i><small class="text-info">You can select <b>REGISTER NEW CLIENT</b> to add a new customer</small></i></label>
									<select class="form-control single-select" name="client" id="client" onchange="customer_option(this)" required>
										<option value="">Select client</option>
										<option value="new">REGISTER NEW CLIENT</option>
										<?php
										foreach ($clients as $cl) {
										?>
											<option value="<?= $cl->client_id ?>"> <?= $cl->company_name . ' [' . $cl->contact_person_name . ']' ?> </option>
										<?php
										}
										?>
									</select>
								</div>
								<div class="col-md-3 col-sm-6">
									<label>Receipt Date <i class="text-danger">*</i></label>
									<input type="date" class="form-control" required name="receipt_date" value="<?= date('Y-m-d') ?>" />
								</div>
								<div class="col-md-3 col-sm-6">
									<label>LPO Number <small>(if available)</small></label>
									<input type="text" maxlength="20" class="form-control" name="lpo_number" placeholder="LPO number from customer" />
								</div>
							</div>
							<hr />
							<div class="row">
								<div class="col-md-12">
									<h4>Add items below </h4>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12" id="items_list">
									<div class="row item-row" id="row1">
										<div class="col-md-3 col-sm-12">
											<label>Item</label>
											<select class="form-control single-select" name="item[]" id="item1" onchange="get_item(1)" required>
												<option value="">Select item</option>
												<?php
												foreach ($items as $it) {
												?>
													<option value="<?= $it->item_id ?>"> <?= $it->item_name ?> </option>
												<?php
												}
												?>
											</select>
										</div>
										<div class="col-md-2 col-sm-6">
											<label>Tax Type</label>
											<select class="form-control single-select" name="tax_type[]" id="tax_type1" onchange="get_item(1)" required>
												<?php
												foreach ($tax_types as $tt) {
												?>
													<option value="<?= $tt->tax_type_id ?>"> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>
												<?php
												}
												?>
											</select>
										</div>
										<div class="col-md-1 col-sm-6">
											<label>Tax Rate</label>
											<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate1" readonly />
										</div>
										<div class="col-md-1 col-sm-6">
											<label>Qty</label>
											<input type="number" step="0.01" class="form-control qty" required value="1" onchange="get_item(1)" onkeyup="get_item(1)" name="qty[]" id="qty1" />
										</div>
										<div class="col-md-2 col-sm-6">
											<label>Unit Price</label>
											<input class="form-control unit_price" required name="unit_price[]" id="unit_price1" readonly />
										</div>
										<div class="col-md-2 col-sm-6">
											<label>Subtotal (+Tax)</label>
											<input class="form-control sub_total" required name="sub_total[]" id="sub_total1" readonly />
										</div>
										<div class="col-md-1">
											<button type="button" onclick="delete_row(this)" class="btn btn-xs btn-outline-danger close-btn"><i class="fa-solid fa-trash"></i></button>
										</div>
									</div>
								</div>
								<div class="col-md-12">
									<br />
									<button type="button" onclick="add_item()" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Item</button>
								</div>
							</div>
							<div class="row">
								<div class="col-md-7 col-sm-12"></div>
								<div class="col-md-5 col-sm-12 table-responsive">
									<table class="table table-hover table-sm">
										<tbody>
											<tr>
												<td colspan="2">Subtotal</td>
												<td>
													<?= $CI->default_currency()->currency_code ?> <span id="subtotal"></span>
													<input type="hidden" name="subtotal" id="isubtotal" />
												</td>
											</tr>
											<tr>
												<td colspan="2">Tax</td>
												<td>
													<?= $CI->default_currency()->currency_code ?> <span id="taxtotal"></span>
													<input type="hidden" name="taxtotal" id="itaxtotal" />
												</td>
											</tr>
											<tr>
												<th>Discount Type</th>
												<th>Discount</th>
												<th>Discount Amount</th>
											</tr>
											<tr>
												<td>
													<select class="form-control" name="discount_type" id="discount_type" onchange="update_total()">
														<option value="flat">Flat</option>
														<option value="percent">Percent</option>
													</select>
												</td>
												<td><input type="number" step="0.01" min="0" onkeyup="update_total()" onchange="update_total()" class="form-control" name="discount_val" id="disc" value="0" /></td>
												<td><input readonly class="form-control" id="totaldiscount" name="totaldiscount" value="0" /></td>
											</tr>
											<tr>
												<td colspan="2">Grand Total</td>
												<td>
													<?= $CI->default_currency()->currency_code ?> <span id="grandtotal"></span>
													<input type="hidden" name="grandtotal" id="igrandtotal" />
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div class="col-md-12">
									<label>Receipt Note:</label>
									<textarea class="form-control" name="narrative" maxlength="300" placeholder="Write something here..."></textarea>
								</div>
								<div class="col-md-12">
									<br />
									<button type="button" onclick="payment_window()" class="btn btn-primary float-end" style="margin-right: 10px;"><i class="las la-money-bill"></i> Proceed </button>
								</div>
							</div>

							<div class="modal fade" id="paymentWindow">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title rgfont">Receipt Payment Options</h4>
											<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
										</div>
										<div class="modal-body">
											<div class="row">
												<div class="col-12">
													<p class="text-info">
														<i class="las la-info-circle"></i> Specify your sale payment receipt mode(s) and amount(s) below
													</p>
													<p class="text-danger float-end" style="font-size: 18px;">
														<b>BILL: <span id="bill_label">0.00</span></b>
													</p>
												</div>
												<div class="col-md-12 table-response">
													<table class="table table-hover table-stripped">
														<thead class="">
															<tr>
																<th class="rgfont"><u>MODE</u></th>
																<th class="rgfont"><u>REFERENCE</u></th>
																<th class="rgfont"><u>AMOUNT</u></th>
															</tr>
														</thead>
														<?php
														$pays = 0;
														foreach ($payment_modes as $pms) {
															$pays++;
														?>
															<tr class="pb-2">
																<th class="rgfont"><?= $pms->payment_mode_name ?>:</th>
																<td style="width: 230px;">
																	<input type="text" class="form-control" name="reference[]">
																</td>
																<td style="width: 200px;">
																	<input type="number" step="0.01" name="paid_amount[]" value="0" class="form-control rgfont kiwango" onchange="get_balance(this)" onkeyup="get_balance(this)" required>
																	<input type="hidden" required name="payment_name[]" value="<?= $pms->payment_mode_id ?>" />
																</td>
															</tr>
														<?php
														}
														?>
													</table>
													<?php if ($pays == 0) : ?>
														<p style="text-align: center;">
															<span class="text-danger"><i class="las la-exclamation-triangle"></i> No payment option set</span>
														</p>
													<?php endif; ?>
												</div>
												<div class="col-md-12 m-2">
													<p class="text-danger float-end" style="font-size: 18px;">
														<b>BALANCE: <span id="bill_balance_label">0.00</span></b>
													</p>
												</div>

												<div class="col-md-12">
													<br />
													<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
													<?php if ($pays > 0) { ?>
														<button type="submit" class="btn btn-primary float-end" id="submit_btn">
															Submit Sale <i class="las la-check-circle"></i>
														</button>
													<?php } else { ?>
														<span class="text-danger"><i class="las la-exclamation-triangle"></i> No payment mode configured</span> <br />
														<a class="text-warning" href="<?= site_url('settings/payment_modes') ?>">Click here to first configure your payment modes</a>
													<?php } ?>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

						</form>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<div id="reg_section"></div>

<script>
	var xrow = 1;

	function customer_option(e) {
		if (e.value == 'new') {
			$.ajax({
				url: '<?php echo site_url('receipts/registration_form'); ?>',
				cache: false,
				success: function(resp) {
					$('#reg_section').html('').html(resp);
					$('#addClient').modal('toggle');
				}
			});
		} else {
			$('#reg_section').html('');
		}
	}

	function add_item() {
		xrow = xrow + 1;
		$("#items_list").append('<div class="row item-row" id="row' + xrow + '">' +
			'<div class="col-md-3 col-sm-12">' +
			'<label>Item</label>' +
			'<select class="form-control single-select" name="item[]" id="item' + xrow + '" onchange="get_item(' + xrow + ')" required>' +
			'<option value="">Select item</option>' +
			<?php foreach ($items as $it) : ?> '<option value="<?= $it->item_id ?>"> <?= $it->item_name ?> </option>' +
			<?php endforeach; ?> '</select>' +
			'</div>' +
			'<div class="col-md-2 col-sm-6">' +
			'<label>Tax Type</label>' +
			'<select class="form-control single-select" name="tax_type[]" id="tax_type' + xrow + '" onchange="get_item(' + xrow + ')" required>' +
			<?php foreach ($tax_types as $tt) : ?> '<option value="<?= $tt->tax_type_id ?>"> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>' +
			<?php endforeach; ?> '</select>' +
			'</div>' +
			'<div class="col-md-1 col-sm-6">' +
			'<label>Tax Rate</label>' +
			'<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate' + xrow + '" readonly />' +
			'</div>' +
			'<div class="col-md-1 col-sm-6">' +
			'<label>Qty</label>' +
			'<input type="number" step="0.01" class="form-control qty" required name="qty[]" onchange="get_item(' + xrow + ')" onkeyup="get_item(' + xrow + ')" value="1" id="qty' + xrow + '" />' +
			'</div>' +
			'<div class="col-md-2 col-sm-6">' +
			'<label>Unit Price</label>' +
			'<input class="form-control unit_price" required name="unit_price[]" id="unit_price' + xrow + '" readonly />' +
			'</div>' +
			'<div class="col-md-2 col-sm-6">' +
			'<label>Subtotal (+Tax)</label>' +
			'<input class="form-control sub_total" required name="sub_total[]" id="sub_total' + xrow + '" readonly />' +
			'</div>' +
			'<div class="col-md-1">' +
			'<button type="button" onclick="delete_row(this)" class="btn btn-xs btn-outline-danger close-btn"><i class="fa-solid fa-trash"></i></button>' +
			'</div>' +
			'</div>');

		$(".single-select").select2();
	}

	function get_item(e) {
		var code = $('#item' + e).val();
		var tax_type = $('#tax_type' + e).val();
		var qty = $('#qty' + e).val();

		if (code == null || code == '') {
			toastr["error"]("Item not selected");
			return;
		}

		$.ajax({
			url: '<?php echo site_url('sys/get_item'); ?>',
			type: 'POST',
			cache: false,
			data: {
				code: code,
				tax_type: tax_type,
				qty: qty,
			},
			success: function(data) {
				//console.log("Resp: " + data);
				var obj = JSON.parse(data);
				if (obj.resp == '0') {
					//no data available. reset form
					swal(
						'Failed',
						obj.message,
						'error'
					);
				} else {
					//data available
					$("#qty" + e).val(obj.qty);
					$("#tax_rate" + e).val(obj.tax_rate);
					$("#unit_price" + e).val(obj.unit_price);
					$("#sub_total" + e).val(obj.sub_total.toFixed(2));

					update_total();
				}
			}
		});
	}
</script>
<script>
	function submit_receipt() {
		if ($("#grandtotal").html() == '' || $("#grandtotal").html() == null) {
			toastr["error"]("Items not properly selected");
			return;
		}

		$('#submit_btn').html('').html('Wait while processing <i class="las la-spinner"></i>');
		$("#submit_btn").attr("disabled", true);

		$.ajax({
			url: '<?php echo site_url(); ?>receipts/add', //this is the submit URL
			type: 'POST',
			data: $('#receipt_form').serialize(),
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
						window.location.replace(obj.whereto);
					}, 3000);
				} else {
					Swal.fire({
						title: 'Error',
						text: obj.message,
						type: 'warning',
						icon: 'warning',
					});

					$('#submit_btn').html('').html('Submit Sale <i class="las la-check-circle"></i>');
					$("#submit_btn").removeAttr('disabled');
				}
				//action_buttons

			}
		});
	}
</script>
<script src="<?= base_url() ?>assets/js/receipts.js"></script>