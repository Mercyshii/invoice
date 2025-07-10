<?php
$CI = &get_instance();
$reference = $CI->order_reference();

$payments = $this->db->select('a.*, b.payment_mode_name')
	->from('order_payments as a')
	->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id', 'left')
	->where('a.order_id', $purchase_header->order_id)
	->get()->result();
$total_payments = $paying_balance = 0;
$total_payments = $this->db->select_sum('payment_amount')->where('order_id', $purchase_header->order_id)->get('order_payments')->row('payment_amount');
$paying_balance = $purchase_header->sub_total - $total_payments;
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
						<form id="purchase_form" onsubmit="event.preventDefault(); submit_invoice();">
							<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
							<div class="row">
								<div class="col-md-3 col-sm-6">
									<label>P.O Number <i class="text-danger">*</i></label>
									<input type="text" class="form-control" readonly value="<?= $purchase_header->bill_no ?>" placeholder="e.g PO/001/0202" />
								</div>
								<div class="col-md-3 col-sm-6">
									<label>Supplier/Company Name <i class="text-danger">*</i></label>
									<select class="form-control single-select" name="client" required>
										<option value="">Select client</option>
										<?php
										foreach ($clients as $cl) {
										?>
											<option value="<?= $cl->client_id ?>" <?= ($purchase_header->client_id == $cl->client_id) ? 'selected' : '' ?>> <?= $cl->company_name . ' [' . $cl->contact_person_name . ']' ?> </option>
										<?php
										}
										?>
									</select>
								</div>
								<div class="col-md-3 col-sm-6">
									<label>P.O Date <i class="text-danger">*</i></label>
									<input type="date" class="form-control" required name="purchase_date" value="<?= $purchase_header->order_date ?>" />
								</div>

								<div class="col-md-3 col-sm-6">
									<label>Quotation Number <small>(if available)</small></label>
									<input type="text" maxlength="20" class="form-control" name="quote_number" value="<?= $purchase_header->lpo_number ?>" placeholder="Quotation number from supplier" />
								</div>

								<div class="col-md-3 col-sm-6">
									<label>Change Approval Status <i class="text-danger">*</i></label>
									<select class="form-control" name="status" required>
										<?php
										foreach ($statuses as $stat) {
										?>
											<option value="<?= $stat->status_id ?>" <?= ($stat->status_id == $purchase_header->status_id) ? 'selected' : '' ?>><?= $stat->status_name ?></option>
										<?php
										}
										?>
									</select>
								</div>

								<div class="col-md-3 col-sm-6">
									<label>Change the currency <i class="text-danger">*</i></label>
									<select class="form-control" name="currency" required>
										<?php
										$currencies = $this->db->get('currencies')->result();
										foreach ($currencies as $cu) {
										?>
											<option value="<?= $cu->currency_id ?>" <?= ($cu->currency_id == $purchase_header->currency_id) ? 'selected' : '' ?>> <?= $cu->narrative . ' - ' . $cu->currency_code ?> </option>
										<?php
										}
										?>
									</select>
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
									$purchase_items = $this->po->purchase_items($purchase_header->order_id);
									foreach ($purchase_items as $dt) {
										$x++;
										$subtotals += $dt->unit_price * $dt->qty;
									?>
										<div class="row item-row" id="row<?= $x ?>">
											<div class="col-md-2 col-sm-12">
												<label>Item</label>
												<input type="text" class="form-control" name="item[]" id="item<?= $x ?>" minlength="2" maxlength="150" required placeholder="Enter item name" value="<?= htmlspecialchars($dt->item_name) ?>">
											</div>
											<div class="col-md-3 col-sm-12">
												<label>Description</label>
												<textarea class="form-control" name="description[]" id="description<?= $x ?>" maxlength="300" placeholder="Enter item description" rows="1" oninput="autoResize(this)"><?= isset($dt->description) ? htmlspecialchars($dt->description) : '' ?></textarea>
											</div>
											<div class="col-md-2 col-sm-6">
												<label>Tax Type</label>
												<select class="form-control single-select" name="tax_type[]" id="tax_type<?= $x ?>" required>
													<?php foreach ($tax_types as $tt) { ?>
														<option value="<?= $tt->tax_type_id ?>" <?= ($dt->tax_type_id == $tt->tax_type_id) ? 'selected' : '' ?>> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>
													<?php } ?>
												</select>
											</div>
											<div class="col-md-1 col-sm-6">
												<label>Tax Amount</label>
												<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate<?= $x ?>" readonly value="<?= $dt->tax_amount ?>" />
											</div>
											<div class="col-md-1 col-sm-6">
												<label>Qty</label>
												<input type="number" step="0.01" class="form-control qty" required name="qty[]" value="<?= $dt->qty ?>" id="qty<?= $x ?>" />
											</div>
											<div class="col-md-1 col-sm-5">
												<label>Unit Price</label>
												<input class="form-control unit_price" required name="unit_price[]" id="unit_price<?= $x ?>" type="number" step="0.01" min="0" value="<?= $dt->unit_price ?>" />
											</div>
											<div class="col-md-2 col-sm-6" style="display: flex; align-items: flex-end;">
												<div style="width: 100%;">
													<label>Subtotal (+Tax)</label>
													<input class="form-control sub_total" required name="sub_total[]" id="sub_total<?= $x ?>" readonly value="<?= $dt->total_amount ?>" />
												</div>
												<button type="button" onclick="delete_row(this)" class="btn btn-xs btn-outline-danger" style="margin-left: 5px;"><i class="fa-solid fa-trash"></i></button>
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
													<?= $CI->order_currency($purchase_header->order_id) ?> <span id="subtotal"><?= number_format($subtotals, 2) ?></span>
													<input type="hidden" name="subtotal" id="isubtotal" value="<?= $subtotals ?>" />
												</td>
											</tr>
											<tr>
												<td colspan="2">Tax</td>
												<td>
													<?= $CI->order_currency($purchase_header->order_id) ?> <span id="taxtotal"><?= number_format($purchase_header->tax_amount, 2) ?></span>
													<input type="hidden" name="taxtotal" id="itaxtotal" value="<?= $purchase_header->tax_amount ?>" />
												</td>
											</tr>
											<tr>
												<td colspan="2">Grand Total</td>
												<td>
													<?= $CI->order_currency($purchase_header->order_id) ?> <span id="grandtotal"><?= number_format($purchase_header->sub_total, 2) ?></span>
													<input type="hidden" name="grandtotal" id="igrandtotal" value="<?= $purchase_header->sub_total ?>" />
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
													<td class="right"><strong><?= $CI->order_currency($purchase_header->order_id) ?> <?= number_format($pay->payment_amount, 2) ?></strong></td>
												</tr>
											<?php
											}
											?>

											<tr>
												<td class="left"><strong>Balance</strong></td>
												<td class="right"><strong><?= $CI->order_currency($purchase_header->order_id) ?> <?= number_format($paying_balance, 2) ?></strong></td>
											</tr>

										</tbody>
									</table>
								</div>
								<div class="col-md-12">
									<label>Purchase Order Note / Description:</label>
									<textarea class="form-control" name="narrative" maxlength="300" placeholder="Write something here..."><?= $purchase_header->narrative ?></textarea>
								</div>
								<div class="col-md-12">
									<br />
									<button type="submit" id="submit_btn" class="btn btn-primary float-end"><i class="las la-check-square"></i> Update P.O</button>
									<a href="<?= site_url('purchase/profile/' . $this->CI->encryptStringArray($purchase_header->order_id, 2)) ?>" class="btn btn-info float-end" style="margin-right: 10px;"><i class="las la-eye"></i> P.O Profile</a>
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
	function get_payment(ex) {
		$.ajax({
			url: '<?php echo site_url('purchase/get_payment'); ?>',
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
					url: '<?php echo site_url('purchase/delete_payment'); ?>',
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
	var TAX_RATES = {
	<?php foreach ($tax_types as $tt): ?>
		"<?= $tt->tax_type_id ?>": <?= (float)$tt->tax_rate ?>,
	<?php endforeach; ?>
	};
</script>
<script>
	var xrow = <?= $x ?>;
	function add_item() {
		xrow = xrow + 1;
		var new_row = document.createElement('div');
		new_row.className = 'row item-row';
		new_row.id = 'row' + xrow;
		new_row.innerHTML = '<div class="col-md-2 col-sm-12">' +
			'<label>Item</label>' +
			'<input type="text" class="form-control" name="item[]" id="item' + xrow + '" minlength="2" maxlength="150" required placeholder="Enter item name">' +
			'</div>' +
			'<div class="col-md-3 col-sm-12">' +
			'<label>Description</label>' +
			'<textarea class="form-control" name="description[]" id="description' + xrow + '" maxlength="300" placeholder="Enter item description" rows="1" oninput="autoResize(this)"></textarea>' +
			'</div>' +
			'<div class="col-md-2 col-sm-6">' +
			'<label>Tax Type</label>' +
			'<select class="form-control single-select" name="tax_type[]" id="tax_type' + xrow + '" onchange="update_row_total(' + xrow + ')" required>' +
			'<?php foreach ($tax_types as $tt) { ?>' +
			'<option value="<?= $tt->tax_type_id ?>"> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>' +
			'<?php } ?>' +
			'</select>' +
			'</div>' +
			'<div class="col-md-1 col-sm-6">' +
			'<label>Tax Amount</label>' +
			'<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate' + xrow + '" readonly />' +
			'</div>' +
			'<div class="col-md-1 col-sm-6">' +
			'<label>Qty</label>' +
			'<input type="number" step="0.01" class="form-control qty" required name="qty[]" value="1" id="qty' + xrow + '" onchange="update_row_total(' + xrow + ')" onkeyup="update_row_total(' + xrow + ')" />' +
			'</div>' +
			'<div class="col-md-1 col-sm-5">' +
			'<label>Unit Price</label>' +
			'<input class="form-control unit_price" required name="unit_price[]" id="unit_price' + xrow + '" type="number" step="0.01" min="0" onchange="update_row_total(' + xrow + ')" onkeyup="update_row_total(' + xrow + ')" />' +
			'</div>' +
			'<div class="col-md-2 col-sm-6" style="display: flex; align-items: flex-end;">' +
			'<div style="width: 100%;">' +
			'<label>Subtotal (+Tax)</label>' +
			'<input class="form-control sub_total" required name="sub_total[]" id="sub_total' + xrow + '" readonly />' +
			'</div>' +
			'<button type="button" onclick="delete_row(this)" class="btn btn-xs btn-outline-danger" style="margin-left: 5px;"><i class="fa-solid fa-trash"></i></button>' +
			'</div>';
		document.getElementById('items_list').appendChild(new_row);
		// Only set default tax type for new rows, not for existing rows or on every update
		var exemptId = null;
		<?php foreach ($tax_types as $tt) { if ((int)$tt->tax_rate === 0) { ?>
			exemptId = '<?= $tt->tax_type_id ?>';
		<?php break; } } ?>
		if (exemptId) {
			$('#tax_type' + xrow).val(exemptId); // Do NOT trigger('change') here
		}

		if (typeof $().select2 === 'function') {
			$('.single-select').select2();
		}

		attachChangeListeners();
		calculateTotalsAjax();
	}
	function attachChangeListeners() {
		$("#items_list").find('input[name="unit_price[]"], input[name="qty[]"], select[name="tax_type[]"]').off('input change').on('input change', function() {
			calculateTotalsAjax();
		});
	}
	function calculateTotalsAjax() {
		var items = [];
		var qtys = [];
		var unit_prices = [];
		var tax_types = [];
		$('.item-row').each(function() {
			items.push($(this).find('input[name="item[]"]').val());
			qtys.push($(this).find('input[name="qty[]"]').val());
			unit_prices.push($(this).find('input[name="unit_price[]"]').val());
			tax_types.push($(this).find('select[name="tax_type[]"]').val());
		});
		$.ajax({
			url: '<?php echo site_url(); ?>purchase/calculate_totals',
			type: 'POST',
			data: {
				item: items,
				qty: qtys,
				unit_price: unit_prices,
				tax_type: tax_types
			},
			success: function(response) {
				var obj = {};
				try { obj = JSON.parse(response); } catch (e) { return; }
				$('#subtotal').html(obj.subtotal);
				$('#isubtotal').val(obj.subtotal);
				$('#taxtotal').html(obj.tax);
				$('#itaxtotal').val(obj.tax);
				$('#grandtotal').html(obj.grandtotal);
				$('#igrandtotal').val(obj.grandtotal);
				if (obj.items) {
					$('.item-row').each(function(i) {
						$(this).find('.tax_rate').val(obj.items[i] ? obj.items[i].tax : '');
						$(this).find('.sub_total').val(obj.items[i] ? obj.items[i].total : '');
					});
				}
			}
		});
	}
	$(document).ready(function() {
		attachChangeListeners();
		calculateTotalsAjax();
	});
	function delete_row(btn) {
		Swal.fire({
			title: 'Are you sure?',
			text: 'This item will be removed from the purchase order.',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, delete it!',
			cancelButtonText: 'No, cancel',
		}).then((result) => {
			if (result.value) {
				var $row = $(btn).closest('.item-row');
				console.log('Deleting row:', $row.attr('id'));
				$row.remove();
				attachChangeListeners();
				calculateTotalsAjax();
			}
		});
	}
	function autoResize(textarea) {
		textarea.style.height = 'auto';
		textarea.style.height = (textarea.scrollHeight) + 'px';
	}
</script>
<script>
	function update_row_total(e) {
		var qty = parseFloat($('#qty' + e).val()) || 0;
		var unit_price = parseFloat($('#unit_price' + e).val()) || 0;
		var tax_type_id = $('#tax_type' + e).val();
		var tax_rate = 0;
		// Find tax rate from tax_types PHP array
		<?php foreach ($tax_types as $tt) : ?>
		if (tax_type_id == '<?= $tt->tax_type_id ?>') tax_rate = <?= (float)$tt->tax_rate ?>;
		<?php endforeach; ?>
		var subtotal = qty * unit_price;
		var tax_amount = subtotal * (tax_rate / 100);
		$('#tax_rate' + e).val(tax_amount.toFixed(2));
		$('#sub_total' + e).val((subtotal + tax_amount).toFixed(2));
		// Optionally, call a function to update overall totals if needed
	}
</script>
<script>
	function submit_invoice() {
		if ($("#grandtotal").html() == '' || $("#grandtotal").html() == null) {
			toastr["error"]("Items not properly selected");
			return;
		}

		$('#submit_btn').html('').html('Wait while processing <i class="las la-spinner"></i>');
		$("#submit_btn").attr("disabled", true);

		var items = [];
		$('input[name="item[]"]').each(function() {
			items.push($(this).val());
		});
		console.log('Submitting items:', items);

		$.ajax({
			url: '<?php echo site_url(); ?>purchase/update_purchase/' + '<?= $this->CI->encryptStringArray($purchase_header->order_id, 2) ?>', //this is the submit URL
			type: 'POST',
			data: $('#purchase_form').serialize(),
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

					$('#submit_btn').html('').html('<i class="las la-check-square"></i> Update P.O');
					$("#submit_btn").removeAttr('disabled');
				}
				//action_buttons

			}
		});
	}
</script>

<script src="<?= base_url('assets/js/quote.js') ?>"></script>