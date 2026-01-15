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
						<form id="purchase_form" onsubmit="event.preventDefault(); submit_purchase();">
							<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
							<div class="row">
								<div class="col-md-3 col-sm-6">
									<label>P.O Number <i class="text-danger">*</i></label>
									<input type="text" class="form-control" maxlength="20" minlength="3" required name="purchase_number" value="<?= $reference ?>" placeholder="e.g PO/001/0202" />
								</div>
								<div class="col-md-3 col-sm-6">
									<label>Supplier/Company Name <i class="text-danger">*</i></label>
									<select class="form-control single-select" name="supplier" id="supplier_select" required>
										<option value="">Select supplier</option>
										<option value="add_new">ADD NEW SUPPLIER</option>
										<?php
										foreach ($suppliers as $cl) {
										?>
											<option value="<?= $cl->supplier_id ?>"><?= "{$cl->company_name} [{$cl->contact_person_name}]" ?></option>
										<?php
										}
										?>
									</select>
								</div>
								<div class="col-md-3 col-sm-6">
									<label>P.O Date <i class="text-danger">*</i></label>
									<input type="date" class="form-control" required name="purchase_date" />
								</div>
								<div class="col-md-3 col-sm-6">
									<label>Quotation Number <small>(if available)</small></label>
									<input type="text" maxlength="20" class="form-control" name="quote_number" placeholder="Quotation number from supplier" />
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
												<?php foreach ($tax_types as $tt) { ?>
													<option value="<?= $tt->tax_type_id ?>"> <?= $tt->tax_type_name . '(' . (int)$tt->tax_rate . '%)' ?> </option>
												<?php } ?>
											</select>
										</div>
										<div class="col-md-1 col-sm-6">
											<label>Tax Amount</label>
											<input type="text" class="form-control tax_rate" required name="tax_rate[]" id="tax_rate1" readonly />
										</div>
										<div class="col-md-1 col-sm-6">
											<label>Qty</label>
											<input type="number" step="0.01" class="form-control qty" required name="qty[]" value="1" id="qty1" onchange="update_row_total(1)" onkeyup="update_row_total(1)" />
										</div>
										<div class="col-md-1 col-sm-5">
											<label>Unit Price</label>
											<input class="form-control unit_price" required name="unit_price[]" id="unit_price1" type="number" step="0.01" min="0" onchange="update_row_total(1)" onkeyup="update_row_total(1)" />
										</div>
										<div class="col-md-2 col-sm-6" style="display: flex; align-items: flex-end;">
											<div style="width: 100%;">
												<label>Subtotal (+Tax)</label>
												<input class="form-control sub_total" required name="sub_total[]" id="sub_total1" readonly />
											</div>
											<button type="button" onclick="delete_row(this)" class="btn btn-xs btn-outline-danger" style="margin-left: 5px;"><i class="fa-solid fa-trash"></i></button>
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
									<label>Purchase Order Note:</label>
									<textarea class="form-control" name="narrative" maxlength="300" placeholder="Write something here..."></textarea>
								</div>
								<div class="col-md-12">
									<br />
									<button type="submit" id="submit_btn" class="btn btn-primary float-end"><i class="las la-check-square"></i> Submit P.O</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>

		<!-- Add Supplier Modal -->
		<div class="modal fade" id="addSupplier">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Register Supplier/Vendor</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
					</div>
					<div class="modal-body">
						<form class="form" action="<?= site_url('suppliers/add') ?>" method="post">
							<div class="row">
								<div class="col-md-6">
									<label>Company name <i class="text-danger">*</i></label>
									<input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="enter company name" name="company_name">
								</div>
								<div class="col-md-6">
									<label>Company phone or tel <i class="text-danger">*</i></label>
									<input type="text" maxlength="50" minlength="3" required class="form-control" placeholder="enter phone number" name="company_phone">
								</div>
								<div class="col-md-6">
									<label>Company email </label>
									<input type="email" maxlength="50" minlength="3" class="form-control" placeholder="enter email address" name="company_email">
								</div>
								<div class="col-md-3">
									<label>Zip Code </label>
									<input type="text" maxlength="10" minlength="3" class="form-control" placeholder="enter zip code" name="zip_code">
								</div>
								<div class="col-md-3">
									<label>City </label>
									<input type="text" maxlength="10" minlength="3" class="form-control" placeholder="enter city name" name="city">
								</div>
								<div class="col-md-6">
									<label>Full address <i class="text-danger">*</i></label>
									<input type="text" maxlength="140" minlength="10" required class="form-control" placeholder="enter full address" name="address">
								</div>
								<div class="col-md-6">
									<label>Country <i class="text-danger">*</i></label>
									<select class="form-control select2" name="country" required>
										<option value="">~Select country~</option>
										<?php foreach ($countries as $cn) { ?>
											<option value="<?= $cn->country_id ?>"> <?= $cn->name ?> </option>
										<?php } ?>
									</select>
								</div>
								<div class="col-md-12">
									<br />
									<h4>Contact person details</h4>
								</div>
								<div class="col-md-6">
									<label>Full name <i class="text-danger">*</i> </label>
									<input type="text" maxlength="50" minlength="3" required class="form-control" name="contact_person_name">
								</div>
								<div class="col-md-6">
								 label>Phone <i class="text-danger">*</i> </label>
									<input type="text" maxlength="50" minlength="3" required class="form-control" name="contact_person_phone">
								</div>
								<div class="col-md-6">
									<label>Email </label>
									<input type="text" maxlength="50" minlength="3" class="form-control" name="contact_person_email">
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
	</div>
</div>

<!--**********************************
            Content body end
        ***********************************-->

<script>
	var TAX_RATES = {
	<?php foreach ($tax_types as $i => $tt): ?>
		"<?= $tt->tax_type_id ?>": <?= (float)$tt->tax_rate ?><?= $i < count($tax_types) - 1 ? ',' : '' ?>
	<?php endforeach; ?>
	};
</script>
<script>
	var xrow = 1;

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

		$("#items_list").append(new_row);
		$(".single-select").select2();
		attachChangeListeners();
		calculateTotalsAjax();
	}

	function update_row_total(e) {
		var qty = parseFloat($('#qty' + e).val()) || 0;
		var unit_price = parseFloat($('#unit_price' + e).val()) || 0;
		var tax_type_id = $('#tax_type' + e).val();
		var tax_rate = 0;
		<?php foreach ($tax_types as $tt) : ?>
		if (tax_type_id == '<?= $tt->tax_type_id ?>') tax_rate = <?= (float)$tt->tax_rate ?>;
		<?php endforeach; ?>
		var subtotal = qty * unit_price;
		var tax_amount = subtotal * (tax_rate / 100);
		$('#tax_rate' + e).val(tax_amount.toFixed(2));
		$('#sub_total' + e).val((subtotal + tax_amount).toFixed(2));
		calculateTotalsAjax();
	}

	function attachChangeListeners() {
		$("#items_list").find('input[name="unit_price[]"], input[name="qty[]"], select[name="tax_type[]"]').off('input change').on('input change', function() {
			calculateTotalsAjax();
		});
		$("#items_list").find('select[name="tax_type[]"]').off('change.taxrate').on('change.taxrate', function() {
			var rate = $(this).find('option:selected').text().match(/([0-9]+)%/);
			var taxRate = rate ? rate[1] : 0;
			$(this).closest('.item-row').find('.tax_rate').val(taxRate);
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
				tax_type: tax_types,
				'<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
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
		// Initialize Select2 for existing dropdowns
		$('.single-select').select2();

		// Handle supplier dropdown change to trigger modal
		$('#supplier_select').on('change', function() {
			if ($(this).val() === 'add_new') {
				$('#addSupplier').modal('show');
				// Reset to default option to prevent form submission with 'add_new'
				$(this).val('').trigger('change');
			}
		});

		// Initialize Select2 for country dropdown when modal is shown
		$('#addSupplier').on('shown.bs.modal', function() {
			$(this).find('select[name="country"]').select2({
				dropdownParent: $('#addSupplier'),
				width: '100%'
			});
		});

		// Destroy Select2 for country dropdown when modal is hidden to prevent conflicts
		$('#addSupplier').on('hidden.bs.modal', function() {
			$(this).find('select[name="country"]').select2('destroy');
		});

		attachChangeListeners();
		calculateTotalsAjax();
	});

	function delete_row(btn) {
		$(btn).closest('.item-row').remove();
		attachChangeListeners();
		calculateTotalsAjax();
	}

	function autoResize(textarea) {
		textarea.style.height = 'auto';
		textarea.style.height = (textarea.scrollHeight) + 'px';
	}
</script>
<script src="<?= base_url() ?>assets/js/quote.js"></script>
<script>
	function submit_purchase() {
		if ($("#grandtotal").html() == '' || $("#grandtotal").html() == null) {
			toastr["error"]("Items not properly selected");
			return;
		}

		$('#submit_btn').html('').html('Wait while processing <i class="las la-spinner"></i>');
		$("#submit_btn").attr("disabled", true);

		$.ajax({
			url: '<?php echo site_url(); ?>purchase/add',
			type: 'POST',
			data: $('#purchase_form').serialize(),
			success: function(response) {
				var obj = JSON.parse(response);
				if (obj.resp == '1') {
					Swal.fire({
						title: 'Success',
						text: obj.message,
						type: 'success',
						icon: 'success',
					});

					setTimeout(function() {
						window.location.replace("<?= site_url('purchase/profile/') ?>" + obj.code);
					}, 3000);
				} else {
					Swal.fire({
						title: 'Error',
						text: obj.message,
						type: 'warning',
						icon: 'warning',
					});

					$('#submit_btn').html('').html('<i class="las la-check-square"></i> Submit P.O');
					$("#submit_btn").removeAttr('disabled');
				}
			}
		});
	}
</script>