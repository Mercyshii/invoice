<?php
$CI = &get_instance();
$reference = $CI->order_reference();

$payments = $this->db->select('a.*, b.payment_mode_name')
	->from('order_payments as a')
	->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id', 'left')
	->where('a.order_id', $invoice_header->order_id)
	->get()->result();
$total_payments = $paying_balance = 0;
$total_payments = $this->db->select_sum('payment_amount')->where('order_id', $invoice_header->order_id)->get('order_payments')->row('payment_amount');
$paying_balance = $invoice_header->sub_total - $total_payments;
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
				<div class="card">
					<div class="card-header border-0">
						<button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
						<h4 class="heading mb-0"><?= $page ?></h4>
					</div>
					<div class="card-body p-4">
						<form id="invoice_form" onsubmit="event.preventDefault(); submit_invoice();">
							<div class="row">
								<div class="col-md-4 col-sm-6">
									<label>Client/Company Name <i class="text-danger">*</i></label>
									<select class="form-control single-select" name="client" required>
										<option value="">Select client</option>
										<?php
										foreach ($clients as $cl) {
										?>
											<option value="<?= $cl->client_id ?>" <?= ($invoice_header->client_id == $cl->client_id) ? 'selected' : '' ?>> <?= $cl->company_name . ' [' . $cl->contact_person_name . ']' ?> </option>
										<?php
										}
										?>
									</select>
								</div>

								<div class="col-md-2 col-sm-6">
									<label>Change Status <i class="text-danger">*</i></label>
									<select class="form-control" name="status" required>
										<?php
										foreach ($statuses as $stat) {
										?>
											<option value="<?= $stat->status_id ?>" <?= ($stat->status_id == $invoice_header->status_id) ? 'selected' : '' ?>><?= $stat->status_name ?></option>
										<?php
										}
										?>
									</select>
								</div>

								<div class="col-md-2 col-sm-6">
									<label>Due days <i class="text-danger">*</i></label>
									<input type="number" min="1" max="90" class="form-control" name="due_days" id="due_days" value="<?=$invoice_header->due_days?>" required placeholder="Due after _ days?" />
								</div> 

								<div class="col-md-4 col-sm-6">
									<label>Frequency <i class="text-danger">*</i></label>
									<select class="form-control single-select" onchange="set_frequency(this)" name="frequency" id="frequency" required>
										<option value="Annually" <?= ($invoice_header->recurrent_frequency == 'Annually') ? "selected" : "" ?>>Annually</option>
										<option value="Monthly" <?= ($invoice_header->recurrent_frequency == 'Monthly') ? "selected" : "" ?>>Monthly</option>
									</select>
								</div>

								<div class="col-md-4 col-sm-6 pt-3">
									<label>Recurrent day <i class="text-danger">*</i> <small>(On which DAY would you like this invoice to be automatically generated?)</small></label>
									<input type="number" min="1" max="28" required placeholder="Invoice should be regenerate on which DAY? e.g 25" class="form-control" name="recurrent_day" value="<?= $invoice_header->recurrent_day ?>" />
								</div>
								<div class="col-md-4 col-sm-6 pt-3" id="rmonth">
									<?php if ($invoice_header->recurrent_frequency == 'Annually') : ?>
										<label>Recurrent month <i class="text-danger">*</i> <small>(On which MONTH would you like this invoice to be automatically generated?)</small></label>
										<input type="number" min="1" max="12" value="<?= $invoice_header->recurrent_month ?>" required placeholder="Invoice should be regenerate on which MONTH? e.g 25" class="form-control" name="recurrent_month" />
									<?php endif; ?>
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
									<!-- loop -->
									<?php
									$x = $subtotals = 0;
									$order_items = $this->invoice->invoice_items($invoice_header->order_id);
									foreach ($order_items as $dt) {
										$x++;
										$subtotals += $dt->unit_price * $dt->qty;
									?>
										<div class="row item-row" id="row<?= $x ?>">
											<div class="col-md-2 col-sm-12">
												<label>Item</label>
												<input type="text" class="form-control" name="item[]" id="item<?= $x ?>" minlength="2" maxlength="150" required placeholder="Enter item name" value="<?= htmlspecialchars($dt->item_name) ?>" />
											</div>
											<div class="col-md-3 col-sm-12">
												<label>Description</label>
												<textarea class="form-control" name="description[]" id="description<?= $x ?>" maxlength="300" placeholder="Enter item description" rows="1" oninput="autoResize(this)"><?= htmlspecialchars($dt->description) ?></textarea>
											</div>
											<div class="col-md-2 col-sm-6">
												<label>Tax Type</label>
												<select class="form-control single-select" name="tax_type[]" id="tax_type<?= $x ?>" onchange="get_item(<?= $x ?>, 'tax')" required>
													<?php foreach ($tax_types as $tt) { ?>
														<option value="<?= $tt->tax_type_id ?>" <?= ($dt->tax_type_id == $tt->tax_type_id) ? 'selected' : '' ?>> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>
													<?php } ?>
												</select>
											</div>
											<div class="col-md-1 col-sm-6">
												<label>Tax Rate</label>
												<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate<?= $x ?>" readonly value="<?= $dt->tax_amount ?>" />
											</div>
											<div class="col-md-1 col-sm-6">
												<label>Qty</label>
												<input type="number" step="0.01" class="form-control qty" required name="qty[]" onchange="get_item(<?= $x ?>, 'qty')" onkeyup="get_item(<?= $x ?>, 'qty')" value="<?= $dt->qty ?>" id="qty<?= $x ?>" />
											</div>
											<div class="col-md-1 col-sm-5">
												<label>Unit Price</label>
												<input class="form-control unit_price" required name="unit_price[]" id="unit_price<?= $x ?>" type="number" step="0.01" min="0" onchange="get_item(<?= $x ?>, 'price')" onkeyup="get_item(<?= $x ?>, 'price')" value="<?= $dt->unit_price ?>" />
											</div>
											<div class="col-md-2 col-sm-6" style="display: flex; align-items: flex-end;">
												<div style="width: 100%;">
													<label>Subtotal (+Tax)</label>
													<input class="form-control sub_total" required name="sub_total[]" id="sub_total<?= $x ?>" readonly value="<?= $dt->total_amount ?>" />
												</div>
												<button type="button" onclick="delete_row(this)" class="btn btn-xs btn-outline-danger close-btn" style="margin-left: 5px;"><i class="fa-solid fa-trash"></i></button>
											</div>
										</div>
									<?php
									}
									?>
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
													<?= $CI->default_currency()->currency_code ?> <span id="subtotal"><?= number_format($subtotals, 2) ?></span>
													<input type="hidden" name="subtotal" id="isubtotal" value="<?= $subtotals ?>" />
												</td>
											</tr>
											<tr>
												<td colspan="2">Tax</td>
												<td>
													<?= $CI->default_currency()->currency_code ?> <span id="taxtotal"><?= number_format($invoice_header->tax_amount, 2) ?></span>
													<input type="hidden" name="taxtotal" id="itaxtotal" value="<?= $invoice_header->tax_amount ?>" />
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
														<option value="flat" <?= ($invoice_header->discount_type == 'flat') ? 'selected' : '' ?>>Flat</option>
														<option value="percent" <?= ($invoice_header->discount_type == 'percent') ? 'selected' : '' ?>>Percent</option>
													</select>
												</td>
												<td><input type="number" step="0.01" min="0" onkeyup="update_total()" onchange="update_total()" class="form-control" name="discount_val" id="disc" value="<?= $invoice_header->discount_field ?>" /></td>
												<td><input readonly class="form-control" id="totaldiscount" name="totaldiscount" value="<?= $invoice_header->discount_amount ?>" /></td>
											</tr>
											<tr>
												<td colspan="2">Grand Total</td>
												<td>
													<?= $CI->default_currency()->currency_code ?> <span id="grandtotal"><?= number_format($invoice_header->sub_total, 2) ?></span>
													<input type="hidden" name="grandtotal" id="igrandtotal" value="<?= $invoice_header->sub_total ?>" />
												</td>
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
								<div class="col-md-12">
									<label>Invoice Note:</label>
									<textarea class="form-control" name="narrative" maxlength="300" placeholder="Write something here..."><?= $invoice_header->narrative ?></textarea>
								</div>
								<div class="col-md-12">
									<br />
									<button type="submit" id="submit_btn" class="btn btn-primary float-end"><i class="las la-check-square"></i> Update Template</button>
									<a href="<?= site_url('invoice/profile/' . $this->CI->encryptStringArray($invoice_header->order_id, 2)) ?>" class="btn btn-info float-end" style="margin-right: 10px;"><i class="las la-eye"></i> Profile</a>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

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

<div id="reg_section"></div>

<!--**********************************
            Content body end
        ***********************************-->

<script>
	function set_frequency(e) {
		var optn = e.value;
		// alert(opt);
		if (optn == 'Monthly') {
			$('#rmonth').html('');
		} else if (optn == 'Annually') {
			var optdt = '<label>Recurrent month <i class="text-danger">*</i> <small>(On which MONTH would you like this invoice to be automatically generated?)</small></label>' +
				'<input type="number" min="1" max="12" value="<?= $invoice_header->recurrent_month ?>" required placeholder="Invoice should be regenerate on which MONTH? e.g 25" class="form-control" name="recurrent_month" />';
			$('#rmonth').html('').html(optdt);
		}
	}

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
<script>
	function delete_row(btn) {
    // Find the closest parent with class 'item-row' and remove it
    var row = btn.closest('.item-row');
    if(row) row.remove();
    update_total && update_total(); // update totals if function exists
}

	var xrow = <?= $x ?>;

	function add_item() {
		xrow = xrow + 1;
		$("#items_list").append('<div class="row item-row" id="row' + xrow + '">' +
			'<div class="col-md-2 col-sm-12">' +
			'<label>Item</label>' +
			'<input type="text" class="form-control" name="item[]" id="item' + xrow + '" minlength="2" maxlength="150" required placeholder="Enter item name">' +
			'</div>' +
			'<div class="col-md-3 col-sm-12">' +
			'<label>Description</label>' +
			'<textarea class="form-control" name="description[]" id="description' + xrow + '" maxlength="300" placeholder="Enter item description" rows="1" oninput="autoResize(this)"></textarea>' +
			'</div>' +
			'<div class="col-md-2 col-sm-6">' +
			'<label>Tax Type</label>' +
			'<select class="form-control single-select" name="tax_type[]" id="tax_type' + xrow + '" onchange="get_item(' + xrow + ')" required>' +
			<?php foreach ($tax_types as $tt) : ?> '<option value="<?= $tt->tax_type_id ?>"> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>' + <?php endforeach; ?> '</select>' +
			'</div>' +
			'<div class="col-md-1 col-sm-6">' +
			'<label>Tax Rate</label>' +
			'<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate' + xrow + '" readonly />' +
			'</div>' +
			'<div class="col-md-1 col-sm-6">' +
			'<label>Qty</label>' +
			'<input type="number" step="0.01" class="form-control qty" required name="qty[]" onchange="get_item(' + xrow + ')" onkeyup="get_item(' + xrow + ')" value="1" id="qty' + xrow + '" />' +
			'</div>' +
			'<div class="col-md-1 col-sm-5">' +
			'<label>Unit Price</label>' +
			'<input class="form-control unit_price" required name="unit_price[]" id="unit_price' + xrow + '" type="number" step="0.01" min="0" onchange="get_item(' + xrow + ', \"price\")" onkeyup="get_item(' + xrow + ', \"price\")" />' +
			'</div>' +
			'<div class="col-md-2 col-sm-6" style="display: flex; align-items: flex-end;">' +
			'<div style="width: 100%;">' +
			'<label>Subtotal (+Tax)</label>' +
			'<input class="form-control sub_total" required name="sub_total[]" id="sub_total' + xrow + '" readonly />' +
			'</div>' +
			'<button type="button" onclick="delete_row(this)" class="btn btn-xs btn-outline-danger close-btn" style="margin-left: 5px;"><i class="fa-solid fa-trash"></i></button>' +
			'</div>' +
			'</div>');
		$(".single-select").select2();
	}

	function get_item(e, trigger) {
		var code = $('#item' + e).val();
		var tax_type_id = $('#tax_type' + e).val();
		var qty = parseFloat($('#qty' + e).val()) || 0;
		var unit_price = parseFloat($('#unit_price' + e).val()) || 0;
		var tax_rate = 0;
		// Find tax rate from tax_types PHP array
		<?php foreach ($tax_types as $tt) : ?>
		if (tax_type_id == '<?= $tt->tax_type_id ?>') tax_rate = <?= (float)$tt->tax_rate ?>;
		<?php endforeach; ?>

		// If trigger is 'tax', 'qty', or 'price', just update tax and subtotal fields
		if (trigger === 'tax' || trigger === 'qty' || trigger === 'price') {
			var item_subtotal = qty * unit_price;
			var item_tax = item_subtotal * (tax_rate / 100);
			$('#tax_rate' + e).val(item_tax.toFixed(2));
			$('#sub_total' + e).val((item_subtotal + item_tax).toFixed(2));
			update_total();
			return;
		}

		// Only call AJAX when item name changes
		if (!code) {
			return;
		}
		$.ajax({
			url: '<?php echo site_url('sys/get_item'); ?>',
			type: 'POST',
			cache: false,
			data: {
				code: code,
				tax_type: tax_type_id,
				qty: qty,
			},
			success: function(data) {
				var obj = JSON.parse(data);
				if (obj.resp == '0') {
					swal('Failed', obj.message, 'error');
				} else {
					$("#qty" + e).val(obj.qty);
					$("#tax_rate" + e).val(obj.tax_rate);
					$("#unit_price" + e).val(obj.unit_price);
					$("#sub_total" + e).val(obj.sub_total.toFixed(2));
					update_total();
				}
			}
		});
	}

	// Update event handlers for item, tax_type, qty, unit_price fields
	$(document).ready(function() {
		$(document).on('change', 'input[name="item[]"]', function() {
			var e = $(this).attr('id').replace('item', '');
			get_item(e, 'item');
		});
		$(document).on('change', 'select[name="tax_type[]"]', function() {
			var e = $(this).attr('id').replace('tax_type', '');
			get_item(e, 'tax');
		});
		$(document).on('input change', 'input[name="qty[]"]', function() {
			var e = $(this).attr('id').replace('qty', '');
			get_item(e, 'qty');
		});
		$(document).on('input change', 'input[name="unit_price[]"]', function() {
			var e = $(this).attr('id').replace('unit_price', '');
			get_item(e, 'price');
		});
	});
</script>
<script>
	function submit_invoice() {
		if ($("#grandtotal").html() == '' || $("#grandtotal").html() == null) {
			toastr["error"]("Items not properly selected");
			return;
		}

		$('#submit_btn').html('').html('Wait while processing <i class="las la-spinner"></i>');
		$("#submit_btn").attr("disabled", true);

		$.ajax({
			url: '<?php echo site_url(); ?>invoice/update_rinvoice/' + '<?= $this->CI->encryptStringArray($invoice_header->order_id, 2) ?>', //this is the submit URL
			type: 'POST',
			data: $('#invoice_form').serialize(),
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

					$('#submit_btn').html('').html('<i class="las la-check-square"></i> Update Template');
					$("#submit_btn").removeAttr('disabled');
				}
				//action_buttons

			}
		});
	}
</script>

<script src="<?= base_url('assets/js/quote.js') ?>"></script>