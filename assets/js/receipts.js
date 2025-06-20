function payment_window() {
	update_total();
	$('.kiwango').val(0);
	$('#paymentWindow').modal('toggle');
}

function get_balance(e) {
	var totals = 0;
	var initials = $('#igrandtotal').val();
	var kiwango = document.getElementsByClassName("kiwango");
	var names = [];
	for (var i = 0; i < kiwango.length; ++i) {
		if (typeof kiwango[i].value !== "undefined") {
			totals = totals + Number(kiwango[i].value);
		}
	}

	// get balance
	var balance = initials - totals;
	$('#bill_balance_label').html('').html(balance);
	if(balance < 0) {
		toastr["error"]("Negative balance NOT ACCEPTED");
		$("#submit_btn").attr("disabled", true);
	} else {
		$("#submit_btn").removeAttr('disabled');
	}
}

function delete_row(e) {
	$(e).closest('.item-row').fadeOut(300, function() {
		$(e).remove();
		update_total();
	});
}

function update_total() {
	var sumTax = 0;
	var sumTotals = 0;
	var sumSubtotals = 0;
	var totaldiscount = 0;
	var disc_type = $('#discount_type').val();
	var disc = Number($('#disc').val());

	//get the total prices (including tax)
	var tt = document.getElementsByClassName("sub_total");
	for (var i = 0; i < tt.length; ++i) {
		if (typeof tt[i].value !== "undefined" && tt[i].value != '') {
			sumTotals = sumTotals + Number(tt[i].value);
		}
	}
	
	//get the subtotals (without tax) and tax amounts
	var qtyElements = document.getElementsByClassName("qty");
	var unitPriceElements = document.getElementsByClassName("unit_price");
	var taxAmountElements = document.getElementsByClassName("tax_rate");
	
	for (var i = 0; i < qtyElements.length; ++i) {
		if (typeof qtyElements[i].value !== "undefined" && qtyElements[i].value != '' &&
			typeof unitPriceElements[i].value !== "undefined" && unitPriceElements[i].value != '' &&
			typeof taxAmountElements[i].value !== "undefined" && taxAmountElements[i].value != '') {
			
			var qty = Number(qtyElements[i].value);
			var unitPrice = Number(unitPriceElements[i].value);
			var taxAmount = Number(taxAmountElements[i].value);
			
			var subtotal = qty * unitPrice;
			
			sumSubtotals = sumSubtotals + subtotal;
			sumTax = sumTax + taxAmount;
		}
	}

	if(disc != '' && disc != null) {
		if(disc_type == 'flat') {
			totaldiscount = disc;
		} else if (disc_type == 'percent') {
			totaldiscount = sumTotals * (disc/100);
		}

		if(totaldiscount > sumTotals) {
			swal(
				'Error!',
				'Discount cannot be more than the total amount',
				'error'
			);
			$("#disc").val(0);
			$("#totaldiscount").val(0);
			totaldiscount = 0;
		}
	}

	// Update display values
	$("#totaldiscount").val(totaldiscount.toFixed(2));
	$("#taxtotal").html('').html(sumTax.toFixed(2));
	$("#subtotal").html('').html(sumSubtotals.toFixed(2));
	$("#grandtotal, #bill_label, #bill_balance_label").html('').html((sumTotals - totaldiscount).toFixed(2));

	$("#itaxtotal").val(sumTax.toFixed(2));
	$("#isubtotal").val(sumSubtotals.toFixed(2));
	$("#igrandtotal").val((sumTotals - totaldiscount).toFixed(2));
}

// update_total();