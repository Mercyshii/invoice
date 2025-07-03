<?php
$CI = &get_instance();
$reference = $CI->order_reference();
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
						<form id="quote_form" onsubmit="event.preventDefault(); submit_quote();">
							<div class="row">
								<div class="col-md-3 col-sm-6">
									<label>Quote Number <i class="text-danger">*</i></label>
									<input type="text" class="form-control" readonly value="<?= $quote_header->bill_no ?>" placeholder="e.g INV/001/0202" />
								</div>
								<div class="col-md-3 col-sm-6">
									<label>Client/Company Name <i class="text-danger">*</i></label>
									<select class="form-control single-select" name="client" required>
										<option value="">Select client</option>
										<?php
										foreach ($clients as $cl) {
										?>
											<option value="<?= $cl->client_id ?>" <?= ($quote_header->client_id == $cl->client_id) ? 'selected' : '' ?>> <?= $cl->company_name . ' [' . $cl->contact_person_name . ']' ?> </option>
										<?php
										}
										?>
									</select>
								</div>
								<div class="col-md-3 col-sm-6">
									<label>Quotation Date <i class="text-danger">*</i></label>
									<input type="date" class="form-control" required name="quotation_date" value="<?= $quote_header->order_date ?>" />
								</div>
								<div class="col-md-3 col-sm-6">
									<label>Due Date <i class="text-danger">*</i></label>
									<input type="date" class="form-control" required name="due_date" value="<?= $quote_header->due_date ?>" />
								</div>

								<div class="col-md-3 col-sm-6">
									<label>LPO Number <small>(if available)</small></label>
									<input type="text" maxlength="20" class="form-control" name="lpo_number" value="<?= $quote_header->lpo_number ?>" placeholder="LPO number from customer" />
								</div>

								<div class="col-md-3 col-sm-6">
									<label>Change Approval Status <i class="text-danger">*</i></label>
									<select class="form-control" name="status" required>
										<?php
										foreach ($statuses as $stat) {
										?>
											<option value="<?= $stat->status_id ?>" <?= ($stat->status_id == $quote_header->status_id) ? 'selected' : '' ?>><?= $stat->status_name ?></option>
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
											<option value="<?= $cu->currency_id ?>" <?= ($cu->currency_id == $quote_header->currency_id) ? 'selected' : '' ?>> <?= $cu->narrative . ' - ' . $cu->currency_code ?> </option>
										<?php
										}
										?>
									</select>
								</div>

								<div class="col-md-3 col-sm-6">
									<label>Convert Quotation to INVOICE ?</label>
									<br />
									<small class="text-info">
										<i class="fa fa-info-circle"></i> Converting this to invoice will push this quote into the invoice list
									</small>
									<div>
										<label><input type="radio" name="convert_quote" value="yes" style="width: 19px; height: 19px;" /> Yes</label>
										<label><input type="radio" name="convert_quote" value="no" checked style="width: 19px; height: 19px; margin-left: 25px" /> No</label>
									</div>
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
									$order_items = $this->quote->quote_items($quote_header->order_id);
									foreach ($order_items as $dt) {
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
												<textarea class="form-control" name="description[]" id="description<?= $x ?>" maxlength="300" placeholder="Enter item description" rows="1" oninput="autoResize(this)"><?= htmlspecialchars($dt->description) ?></textarea>
											</div>
											<div class="col-md-2 col-sm-6">
												<label>Tax Type</label>
												<select class="form-control single-select" name="tax_type[]" id="tax_type<?= $x ?>" onchange="update_row_total(<?= $x ?>)" required>
													<?php foreach ($tax_types as $tt) : ?>
														<option value="<?= $tt->tax_type_id ?>" <?= ($dt->tax_type_id == $tt->tax_type_id) ? 'selected' : '' ?>> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>
													<?php endforeach; ?>
												</select>
											</div>
											<div class="col-md-1 col-sm-6">
												<label>Tax Rate</label>
												<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate<?= $x ?>" readonly value="<?= $dt->tax_amount ?>" />
											</div>
											<div class="col-md-1 col-sm-6">
												<label>Qty</label>
												<input type="number" step="0.01" class="form-control qty" required onchange="update_row_total(<?= $x ?>)" onkeyup="update_row_total(<?= $x ?>)" name="qty[]" id="qty<?= $x ?>" value="<?= $dt->qty ?>" />
											</div>
											<div class="col-md-1 col-sm-5">
												<label>Unit Price</label>
												<input class="form-control unit_price" required name="unit_price[]" id="unit_price<?= $x ?>" type="number" step="0.01" min="0" onchange="update_row_total(<?= $x ?>)" onkeyup="update_row_total(<?= $x ?>)" value="<?= $dt->unit_price ?>" />
											</div>
											<div class="col-md-2 col-sm-6" style="display: flex; align-items: flex-end;">
												<div style="width: 100%;">
													<label>Subtotal (+Tax)</label>
													<input class="form-control sub_total" required name="sub_total[]" id="sub_total<?= $x ?>" readonly value="<?= $dt->total_amount ?>" />
												</div>
												<button type="button" onclick="delete_row(this, <?= isset($dt->id) ? $dt->id : 0 ?>)" class="btn btn-xs btn-outline-danger" style="margin-left: 5px;"><i class="fa-solid fa-trash"></i></button>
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
													<?= $CI->order_currency($quote_header->order_id) ?> <span id="subtotal"><?= number_format($subtotals, 2) ?></span>
													<input type="hidden" name="subtotal" id="isubtotal" value="<?= $subtotals ?>" />
												</td>
											</tr>
											<tr>
												<td colspan="2">Tax</td>
												<td>
													<?= $CI->order_currency($quote_header->order_id) ?> <span id="taxtotal"><?= number_format($quote_header->tax_amount, 2) ?></span>
													<input type="hidden" name="taxtotal" id="itaxtotal" value="<?= $quote_header->tax_amount ?>" />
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
														<option value="flat" <?= ($quote_header->discount_type == 'flat') ? 'selected' : '' ?>>Flat</option>
														<option value="percent" <?= ($quote_header->discount_type == 'percent') ? 'selected' : '' ?>>Percent</option>
													</select>
												</td>
												<td><input type="number" step="0.01" min="0" onkeyup="update_total()" onchange="update_total()" class="form-control" name="discount_val" id="disc" value="<?= $quote_header->discount_field ?>" /></td>
												<td><input readonly class="form-control" id="totaldiscount" name="totaldiscount" value="<?= $quote_header->discount_amount ?>" /></td>
											</tr>
											<tr>
												<td colspan="2">Grand Total</td>
												<td>
													<?= $CI->order_currency($quote_header->order_id) ?> <span id="grandtotal"><?= number_format($quote_header->sub_total, 2) ?></span>
													<input type="hidden" name="grandtotal" id="igrandtotal" value="<?= $quote_header->sub_total ?>" />
												</td>
											</tr>
										</tbody>
									</table>
								</div>
								<div class="col-md-12">
									<label>Quote Note:</label>
									<textarea class="form-control" name="narrative" maxlength="300" placeholder="Write something here..."><?= $quote_header->narrative ?></textarea>
								</div>
								<div class="col-md-12">
									<br />
									<button type="submit" id="submit_btn" class="btn btn-primary float-end"><i class="las la-check-square"></i> Update Quote</button>
									<a href="<?= site_url('quotation/profile/' . $this->CI->encryptStringArray($quote_header->order_id, 2)) ?>" class="btn btn-info float-end" style="margin-right: 10px;"><i class="las la-eye"></i> Quote Profile</a>
								</div>
							</div>
						</form>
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
	var xrow = <?= $x ?>;

	function add_item() {
		xrow = xrow + 1;
		$("#items_list").append('<div class="row item-row" id="row' + xrow + '">' +
			'<div class="col-md-2 col-sm-6">' +
			'<label>Item</label>' +
			'<input type="text" class="form-control" name="item[]" id="item' + xrow + '" required oninput="update_row_total(' + xrow + ')" />' +
			'</div>' +
			'<div class="col-md-3 col-sm-12">' +
			'<label>Description</label>' +
			'<textarea class="form-control" name="description[]" id="description' + xrow + '" rows="1" oninput="autoResize(this)"></textarea>' +
			'</div>' +
			'<div class="col-md-2 col-sm-6">' +
			'<label>Tax Type</label>' +
			'<select class="form-control single-select" name="tax_type[]" id="tax_type' + xrow + '" onchange="update_row_total(' + xrow + ')" required>' +
			<?php foreach ($tax_types as $tt) : ?> '<option value="<?= $tt->tax_type_id ?>"> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>' +
			<?php endforeach; ?> '</select>' +
			'</div>' +
			'<div class="col-md-1 col-sm-6">' +
			'<label>Tax Rate</label>' +
			'<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate' + xrow + '" readonly />' +
			'</div>' +
			'<div class="col-md-1 col-sm-6">' +
			'<label>Qty</label>' +
			'<input type="number" step="0.01" class="form-control qty" required name="qty[]" onchange="update_row_total(' + xrow + ')" onkeyup="update_row_total(' + xrow + ')" value="1" id="qty' + xrow + '" />' +
			'</div>' +
			'<div class="col-md-1 col-sm-5">' +
			'<label>Unit Price</label>' +
			'<input class="form-control unit_price" required name="unit_price[]" id="unit_price' + xrow + '" type="number" step="0.01" min="0" value="1" onchange="update_row_total(' + xrow + ')" onkeyup="update_row_total(' + xrow + ')" />' +
			'</div>' +
			'<div class="col-md-2 col-sm-6" style="display: flex; align-items: flex-end;">' +
			'<div style="width: 100%;">' +
			'<label>Subtotal (+Tax)</label>' +
			'<input class="form-control sub_total" required name="sub_total[]" id="sub_total' + xrow + '" readonly />' +
			'</div>' +
			'<button type="button" onclick="delete_row(this)" class="btn btn-xs btn-outline-danger" style="margin-left: 5px;"><i class="fa-solid fa-trash"></i></button>' +
			'</div>' +
			'</div>');

		$(".single-select").select2();
		update_row_total(xrow);
	}

	function update_row_total(row) {
		var qty = parseFloat($('#qty' + row).val()) || 0;
		var unit_price = parseFloat($('#unit_price' + row).val()) || 0;
		var tax_type_id = $('#tax_type' + row).val();
		var tax_rate = 0;
		<?php foreach ($tax_types as $tt) : ?>
		if (tax_type_id == '<?= $tt->tax_type_id ?>') tax_rate = <?= (float)$tt->tax_rate ?>;
		<?php endforeach; ?>
		var subtotal = qty * unit_price;
		var tax_amount = subtotal * (tax_rate / 100);
		$('#tax_rate' + row).val(tax_amount.toFixed(2));
		$('#sub_total' + row).val((subtotal + tax_amount).toFixed(2));
		update_total();
	}
</script>

<script>
	function submit_quote
	() {
		if ($("#grandtotal").html() == '' || $("#grandtotal").html() == null) {
			toastr["error"]("Items not properly selected");
			return;
		}

		$('#submit_btn').html('').html('Wait while processing <i class="las la-spinner"></i>');
		$("#submit_btn").attr("disabled", true);

		$.ajax({
			url: '<?php echo site_url(); ?>quotation/update_quote/' + '<?= $this->CI->encryptStringArray($quote_header->order_id, 2) ?>', //this is the submit URL
			type: 'POST',
			data: $('#quote_form').serialize(),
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

					$('#submit_btn').html('').html('<i class="las la-check-square"></i> Submit Quote');
					$("#submit_btn").removeAttr('disabled');
				}
				//action_buttons

			}
		});
	}
</script>

<script src="<?= base_url('assets/js/quote.js') ?>"></script>

<script>
	function delete_row(btn) {
		Swal.fire({
			title: 'Are you sure?',
			text: 'Do you want to delete this item?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, delete it!',
			cancelButtonText: 'No, cancel',
		}).then((result) => {
			if (result.value) {
				var $row = $(btn).closest('.item-row');
				$row.remove();
				update_total();
			}
		});
	}

	function update_total() {
		$.ajax({
			url: '<?= site_url('quotation/calculate_totals') ?>',
			type: 'POST',
			data: $('#quote_form').serialize(),
			dataType: 'json',
			success: function(data) {
				$('#subtotal').text(parseFloat(data.sub_total).toFixed(2));
				$('#isubtotal').val(parseFloat(data.sub_total).toFixed(2));
				$('#taxtotal').text(parseFloat(data.tax_total).toFixed(2));
				$('#itaxtotal').val(parseFloat(data.tax_total).toFixed(2));
				$('#totaldiscount').val(parseFloat(data.discount_amount).toFixed(2));
				$('#grandtotal').text(parseFloat(data.grand_total).toFixed(2));
				$('#igrandtotal').val(parseFloat(data.grand_total).toFixed(2));
			}
		});
	}
</script>

<datalist id="itemlist">
<?php foreach ($items as $item): ?>
    <option value="<?= htmlspecialchars($item->item_name) ?>">
<?php endforeach; ?>
</datalist>
