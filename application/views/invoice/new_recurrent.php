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
						<form id="invoice_form" onsubmit="event.preventDefault(); submit_invoice();">
							<div class="row">

								<div class="col-md-4 col-sm-6">
									<label>Client/Company Name <i class="text-danger">*</i></label>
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
								<div class="col-md-2 col-sm-6">
									<label>Status <i class="text-danger">*</i></label>
									<select class="form-control single-select" name="status" id="status" required>
										<option value="">Select status</option>
										<?php
										$status = $this->db->where('status_id IN (2,3,4)')->get('status')->result();
										foreach ($status as $st) {
										?>
											<option value="<?= $st->status_id ?>"> <?= $st->status_name ?> </option>
										<?php
										}
										?>
									</select>
								</div>
								<div class="col-md-2 col-sm-6">
									<label>Due days <i class="text-danger">*</i></label>
									<input type="number" min="1" max="90" class="form-control" name="due_days" id="due_days" required placeholder="Due after _ days?" />
								</div> 
								<div class="col-md-4 col-sm-6">
									<label>Frequency <i class="text-danger">*</i></label>
									<select class="form-control single-select" onchange="set_frequency(this)" name="frequency" id="frequency" required>
										<option value="Annually">Annually</option>
										<option value="Monthly" selected>Monthly</option>
									</select>
								</div>
								<div class="col-md-4 col-sm-6 pt-3">
									<label>Recurrent day <i class="text-danger">*</i> <small>(On which DAY would you like this invoice to be automatically generated?)</small></label>
									<input type="number" min="1" max="28" required placeholder="Invoice should be regenerate on which DAY? e.g 25" class="form-control" name="recurrent_day" />
								</div>
								<div class="col-md-4 col-sm-6 pt-3" id="rmonth">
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
										<div class="col-md-2 col-sm-12">
											<label>Item</label>
											<input type="text" class="form-control" name="item[]" id="item1" minlength="2" maxlength="150" required placeholder="Enter item name">
										</div>
										<div class="col-md-3 col-sm-12">
											<label>Description</label>
											<textarea class="form-control" name="description[]" id="description1" maxlength="300" placeholder="Enter item description" rows="1" oninput="autoResize(this)"></textarea>
										</div>
										<div class="col-md-2 col-sm-6">
											<label>Tax Type</label>
											<select class="form-control single-select" name="tax_type[]" id="tax_type1" onchange="update_row_total(1)" required>
												<?php foreach ($tax_types as $tt) : ?>
													<option value="<?= $tt->tax_type_id ?>"> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>
												<?php endforeach; ?>
											</select>
										</div>
										<div class="col-md-1 col-sm-6">
											<label>Tax Rate</label>
											<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate1" readonly />
										</div>
										<div class="col-md-1 col-sm-6">
											<label>Qty</label>
											<input type="number" step="0.01" class="form-control qty" required name="qty[]" onchange="update_row_total(1)" onkeyup="update_row_total(1)" value="1" id="qty1" />
										</div>
										<div class="col-md-1 col-sm-5">
											<label>Unit Price</label>
											<input class="form-control unit_price" required name="unit_price[]" id="unit_price1" type="number" step="0.01" min="0" onchange="update_row_total(1)" onkeyup="update_row_total(1)" />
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
									<label>Invoice Note:</label>
									<textarea class="form-control" name="narrative" maxlength="300" placeholder="Write something here..."></textarea>
								</div>
								<div class="col-md-12">
									<br />
									<button type="submit" id="submit_btn" class="btn btn-primary float-end"><i class="las la-check-square"></i> SAVE</button>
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

	function set_frequency(e) {
		var optn = e.value;
		// alert(opt);
		if (optn == 'Monthly') {
			$('#rmonth').html('');
		} else if (optn == 'Annually') {
			var optdt = '<label>Recurrent month <i class="text-danger">*</i> <small>(On which MONTH would you like this invoice to be automatically generated?)</small></label>'
						+'<input type="number" min="1" max="12" required placeholder="Invoice should be regenerate on which MONTH? e.g 25" class="form-control" name="recurrent_month" />';
			$('#rmonth').html('').html(optdt);
		}
	}

	function add_item() {
		xrow = xrow + 1;
		$("#items_list").append('<div class="row item-row" id="row' + xrow + '">' +
			'<div class="col-md-2 col-sm-6">' +
			'<label>Item</label>' +
			'<input type="text" class="form-control" name="item[]" id="item' + xrow + '" required />' +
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
			'<input type="number" step="0.01" class="form-control unit_price" required name="unit_price[]" id="unit_price' + xrow + '" />' +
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
		update_total();
	}

	function autoResize(textarea) {
		textarea.style.height = 'auto';
		textarea.style.height = (textarea.scrollHeight) + 'px';
	}
</script>
<script>
	function delete_row(btn) {
    // Find the closest parent with class 'item-row' and remove it
    var row = btn.closest('.item-row');
    if(row) row.remove();
    update_total && update_total(); // update totals if function exists
}

	function submit_invoice() {
		if ($("#grandtotal").html() == '' || $("#grandtotal").html() == null) {
			toastr["error"]("Items not properly selected");
			return;
		}

		$('#submit_btn').html('').html('Wait while processing <i class="las la-spinner"></i>');
		$("#submit_btn").attr("disabled", true);

		$.ajax({
			url: '<?php echo site_url(); ?>invoice/add_recurrent', //this is the submit URL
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
						window.location.replace("<?= site_url('invoice/profile/') ?>" + obj.code);
					}, 3000);
				} else {
					Swal.fire({
						title: 'Error',
						text: obj.message,
						type: 'warning',
						icon: 'warning',
					});

					$('#submit_btn').html('').html('<i class="las la-check-square"></i> SAVE');
					$("#submit_btn").removeAttr('disabled');
				}
				//action_buttons

			}
		});
	}
</script>
<script src="<?= base_url() ?>assets/js/quote.js"></script>