function delete_row(e, item_id) {
	Swal.fire({
		title: 'Are you sure?',
		text: 'Do you want to delete this item?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!',
		cancelButtonText: 'Cancel'
	}).then((result) => {
		if (result.isConfirmed) {
			if (item_id && item_id > 0) {
				$.ajax({
					url: base_url + 'quotation/delete_item',
					type: 'POST',
					data: { item_id: item_id },
					success: function(response) {
						var obj = JSON.parse(response);
						if (obj.resp == 1) {
							$(e).closest('.item-row').remove();
							update_total();
							Swal.fire('Deleted!', 'The item has been deleted.', 'success');
						} else {
							Swal.fire('Error', obj.message, 'error');
						}
					},
					error: function() {
						Swal.fire('Error', 'Could not connect to server.', 'error');
					}
				});
			} else {
				$(e).closest('.item-row').remove();
				update_total();
				Swal.fire('Deleted!', 'The item has been deleted.', 'success');
			}
		}
	});
}

function update_total() {
	var sumTax = 0;
	var sumTotals = 0;
	var totaldiscount = 0;
	var disc_type = $('#discount_type').val();
	var disc = Number($('#disc').val());

	//get the total prices
	var tt = document.getElementsByClassName("sub_total");
	for (var i = 0; i < tt.length; ++i) {
		if (typeof tt[i].value !== "undefined") {
			sumTotals = sumTotals + Number(tt[i].value);
		}
	}
	//get the total taxes
	var tax = document.getElementsByClassName("tax_rate");
	var names = [];
	for (var i = 0; i < tax.length; ++i) {
		if (typeof tax[i].value !== "undefined") {10
			sumTax = sumTax + Number(tax[i].value);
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

	if (sumTotals > 0) {
		$("#totaldiscount").val(totaldiscount.toFixed(2));
		$("#taxtotal").html('').html(sumTax.toFixed(2));
		$("#subtotal").html('').html((sumTotals - sumTax).toFixed(2));
		$("#grandtotal").html('').html((sumTotals - totaldiscount).toFixed(2));
		
		$("#itaxtotal").val(sumTax.toFixed(2));
		$("#isubtotal").val((sumTotals - sumTax).toFixed(2));
		$("#igrandtotal").val((sumTotals - totaldiscount).toFixed(2));
	}
}

// update_total();