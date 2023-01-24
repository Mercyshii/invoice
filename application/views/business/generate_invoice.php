<!DOCTYPE html>

<?php 
$org = $this->db->where('org_id', 1)->get('orgs')->row();


$i=$this->db->limit(1)->order_by('order_id','DESC')->get('orders')->row();
$invoice=($i->order_id)+1;
$month = date('m');
$day = date('d');
$year = date('Y');

$today = $year . '-' . $month . '-' . $day;

foreach ($all_items as $dt) {
    $select_items .= "<option value='" . $dt->item_id. "'> " . $dt->barcode . " " . $dt->item_name . " </option>";
}
?>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Invoice Management System</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
 
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->

 

  
  	<!-- JS -->
	<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/moment.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/bootstrap.min.js"></script>
	<script src="//cdn.datatables.net/1.10.7/js/jquery.dataTables.js"></script>
	<script src="//cdn.datatables.net/plug-ins/1.10.7/integration/bootstrap/3/dataTables.bootstrap.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/bootstrap.datetime.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/bootstrap.password.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/scripts.js"></script>
	
	<!-- AdminLTE App -->
	<script src="<?php echo base_url(); ?>assets/js/app.min.js"></script>

	<!-- CSS -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.datetimepicker.css">
	<link rel="stylesheet" href="//cdn.datatables.net/1.10.7/css/jquery.dataTables.css">
	<link rel="stylesheet" href="//cdn.datatables.net/plug-ins/1.10.7/integration/bootstrap/3/dataTables.bootstrap.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/styles.css">
    </head>

<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">



  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
   
 <!-- Main content -->
 <section class="content">
        
    <!-- Main content -->
    <div class="container-fluid">

      <!-- Your Page Content Here -->

      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.min.css">
		<form method="post" id="create_invoice">
			<input type="hidden" name="action" value="create_invoice">
			
			<div class="row">
				<div class="col-xs-4">
				
				</div>
				<div class="col-xs-8 text-right">
					<div class="row">
						<div class="col-xs-6">
							<h2 class="">Select Type:</h2>
						</div>
						<div class="col-xs-3">
							<select name="invoice_type" id="invoice_type" class="form-control">
								<option value="invoice" selected>Invoice</option>
								<option value="quote">Quote</option>
								<option value="receipt">Receipt</option>
							</select>
						</div>
						<div class="col-xs-3">
							<select name="invoice_status" id="invoice_status" class="form-control">
								<option value="open" selected>Open</option>
								<option value="paid">Paid</option>
							</select>
						</div>
					</div>
					<div class="col-xs-4 no-padding-right">
				        <div class="form-group">
				            <div class="input-group date" id="invoice_date">
				                <input type="date" class="form-control required" name="invoice_date" value="<?php echo $today; ?>" placeholder="Invoice Date"  />
				                <span class="input-group-addon">
				                    <span class="fas fa-calendar"></span>
				                </span>
				            </div>
				        </div>
				    </div>
				    <div class="col-xs-4">
				        <div class="form-group">
				            <div class="input-group date" id="invoice_due_date">
				                <input type="date" class="form-control required" name="invoice_due_date" value="<?php echo $today; ?>" />
				                <span class="input-group-addon">
                                <span class="fas fa-calendar"></span>
				                </span>
				            </div>
				        </div>
				    </div>
					<div class="input-group col-xs-4 float-right">
						<span class="input-group-addon">#INVOICE NO</span>
						<input type="text" name="invoice_id" id="invoice_id" class="form-control required" placeholder="Invoice Number" aria-describedby="sizing-addon1" value="00<?= $invoice?>">
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-6">
                <div class="panel panel-default">
						<div class="panel-heading">
							<h4>Company Information</h4>
						</div>
						<div class="panel-body form-group form-group-sm">
                       
							<div class="row">
								<div class="col-xs-6">
									<div class="form-group">
										<input type="text" class="form-control margin-bottom required" name="customer_name_ship" id="" value="<?= $org->org_name ?>" tabindex="9" readonly>
									</div>
									<div class="form-group">
										<input type="text" class="form-control margin-bottom" name="customer_address_2_ship" id="" value="<?= $org->address ?>" tabindex="11" readonly>	
									</div>
									<div class="form-group no-margin-bottom">
										<input type="text" class="form-control required" name="customer_county_ship" id="" VALUE="<?= $org->email ?>" tabindex="13" readonly>
									</div>
								</div>
								<div class="col-xs-6">
									<div class="form-group">
								    	<input type="text" class="form-control margin-bottom required" name="customer_address_1_ship" id="" value="<?= $org->phone ?>" tabindex="10" readonly>
									</div>
									<div class="form-group">
										<input type="text" class="form-control margin-bottom required" name="customer_town_ship" id="" value="<?= $org->phone ?>" tabindex="12" readonly>							
								    </div>
								    <div class="form-group no-margin-bottom">
								    	<input type="text" class="form-control required" name="customer_postcode_ship" id="" value="Kenya" tabindex="14" readonly>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
         
		
				<div class="col-xs-6">
                <div class="panel panel-default">
						<div class="panel-heading">
							<h4 class="float-left">Customer Information</h4>
<br/><br/><br/>
						
                            <select class="select2 form-control" name="customer_id"  id="customer_id" required onchange="customer()">
                                                <option value="0" selected>Select Existing Customer</option>
                                                <?php
                                                $customers = $this->db->select('entity_id, firstname, secondname, lastname, phone, email')->from('entitys')->where("system_role = 4 ")->get()->result();
                                                foreach ($customers as $c) {
                                                ?>
                                                    <option value="<?= $c->entity_id ?>"> <?= $c->firstname . ' ' . $c->secondname . ' ' . $c->lastname ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
						
						</div>
						<div class="panel-body form-group form-group-sm">
							<div class="row">
								<div class="col-xs-6">
									<div class="form-group">
										<input type="text" class="form-control margin-bottom copy-input required" name="fullname" id="fullname" placeholder="Enter Name" tabindex="1">
									</div>
									<div class="form-group">
										<input type="text" class="form-control margin-bottom copy-input required" name="address_1" id="address_1" placeholder="Address 1" tabindex="3">	
									</div>
									<div class="form-group">
										<input type="text" class="form-control margin-bottom copy-input required" name="customer_town" id="customer_town" placeholder="Town" tabindex="5">		
									</div>
									<div class="form-group no-margin-bottom">
										<input type="text" class="form-control copy-input required" name="customer_postcode" id="customer_postcode" placeholder="Postcode" tabindex="7">					
									</div>
								</div>
								<div class="col-xs-6">
									<div class="input-group float-right margin-bottom">
										<span class="input-group-addon"><i class="fa fa-envelope"></i></span>
										<input type="email" class="form-control copy-input required" name="customer_email" id="customer_email" placeholder="E-mail Address" aria-describedby="sizing-addon1" tabindex="2">
									</div>
								    <div class="form-group">
								    	<input type="text" class="form-control margin-bottom copy-input" name="address_2" id="address_2" placeholder="Address 2" tabindex="4">
								    </div>
								    <div class="form-group">
								    	<input type="text" class="form-control margin-bottom copy-input required" name="customer_county" id="customer_county" placeholder="Country" tabindex="6">
								    </div>
								    <div class="form-group no-margin-bottom">
								    	<input type="text" class="form-control required" name="customer_phone" id="customer_phone" placeholder="Phone Number" tabindex="8">
									</div>
								</div>
							</div>
						</div>
					</div>

			
				</div>
			</div>
            
			<!-- / end client details section -->
			<table class="table table-bordered table-hover table-striped" id="order_table">
				<thead>
				<tr> <td style="min-width: 70px;"><b>Product</b></td>
                <td style="min-width: 70px;"><b>Qty</b></td>
                                                        <td style="min-width: 100px;"><b>Unit Price</b></td>
                                                        <td style="min-width: 100px"><b>Disc(%)</b></td>
                                                        <td style="min-width: 100px"><b>Tax</b></td>
                                                        <td style="min-width: 120px"><b>Amount + Tax</b></td>
                                                        <td>
                                                            <button type="button" class="btn btn-default btn-xs" id="add_row_button" onclick="add_row(null)"><span class="fa fa-plus"></span></button>
                                                        </td>
				</thead>
				<tbody>
                <tr class="item-row item-row-1 with-tax" id="row2">
                                
         <td> 
<select class="select2 form-control" name="item[]"  onchange="select_item(2)" id="item_2" required style="width: 100%">
  
    <option value="">Select item</option>
                    <?= $select_items ?>
</select></td>
<td><input type="number" step="1.0" class="rm form-control input-sm" onkeyup=qty(2) onchange=qty(2) name="qty[]" id="qty_2" value="1"></td>
                                                        <td>
                                                            <input type="text" class="rm form-control input-sm" onkeyup="set_amount(2)" name="rate[]" id="rate_2">
                                                            <input type="text" class="rm form-control input-sm" readonly id="rateb_2" name="rateb[]" style="display:none;">
                                                        </td>
                                                        <td><input type="number" step="1.0" class="rm form-control input-sm" onkeyup=qty(2) onchange=qty(2) name="disc[]" id="disc_2" value="0" max="100" min="0"></td>
                                                        <td>
                                                            <input type="text" class="rm form-control input-sm large tax" name="tax[]" id="tax_2" style="pointer-events: none;" />
                                                            <input type="hidden" readonly class="rm form-control input-sm large" name="taxid[]" id="taxid_2" />
                                                        </td>
                                                        <td><input type="text" class="rm form-control input-sm large total" name="amount[]" id="amount_2" style="pointer-events: none;" /></td>
                                                        <td><button type="button" class="btn btn-rgd btn-xs" onclick=delete_row(2)><span class="fa fa-minus"></span></button></td>
                                              
</tr>
                                    <tr class="item-row item-row-n">
                                        <td class="item-row-actions" colspan="6">
                                        <button type="button" class="btn btn-default btn-xs" id="add_row_button" onclick="add_row(null)"><span class="fa fa-plus"></span></button>
                                        </td>
                                    </tr>
				</tbody>
			</table>
			<div id="invoice_totals" class="padding-right row text-right">
				<div class="col-xs-6">
					<div class="input-group form-group-sm textarea no-margin-bottom">
						<textarea class-"form-control" name="invoice_notes" placeholder="Additional Notes..."></textarea>
					</div>

					
				</div>

				<script>
       function select_item(e) {
        //alert(e);
        var itemid = $("#item_" + e).val();
        console.log("Search ItemID: " + itemid);
        if (itemid == null || itemid == '') {
            console.log("No search item...");
            return;
        }
        $.ajax({
            url: '<?php echo site_url('data/specific_item'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + itemid,
            success: function(data) {
                console.log("Resp: " + data);
                var obj = JSON.parse(data);
                if (obj.data_control == '0') {
                    //no data available. reset form
                    console.log("No data available: " + obj.data_control);
                    toastr["error"]('No data available');
                } else {
                    //data available
                   // success_sound();
                    $("#qty_" + e).val(1);
                    // if (obj.batch_balance == 0) {
                    //     toastr["error"]('Stock Balance is ZERO. You must check and update your stock to proceed');
                    //     $("#qty_" + e).val(0);
                    // } else {
                    //     toastr["success"]('Batch balance is ' + obj.batch_balance);
                    //     $("#qty_" + e).val(1);
                    // }
                    // set max and min qty
                    // $("#qty_" + e).attr({
                    //     "max": obj.batch_balance,
                    //     "min": 1
                    // });
                    var amountt = (obj.marked_price * (obj.tax_rate / 100)) + Number(obj.marked_price);
                    $("#barcode_" + e).val(obj.barcode);
                    //$("#item_"+e).val(obj.item_id).change();
                    //$("#item_name"+e).val(obj.item_name);                     
                    $("#rate_" + e).val(obj.marked_price);
                    $("#rateb_" + e).val(obj.marked_price);
                    $("#taxid_" + e).val(obj.tax_rate);
                    $("#tax_" + e).val(obj.marked_price * (obj.tax_rate / 100));
                    $("#amount_" + e).val(amountt);
                    //console.log("#amount_"+ e + $("#amount_"+e).val());
                }
            }
        });

        setTimeout(function() {
            refresh_table();
        }, 2000);
    }
</script>
				<div class="col-xs-6 no-padding-right">
					<div class="row">
						<div class="col-xs-4 col-xs-offset-5">
							<strong>Sub Total:</strong>
						</div>
						<div class="col-xs-3">
						
                            <input type="text" readonly name="total" id="itemstotal" class="money form-control input-sm" style="width: 100%;">
						</div>
					</div>
					<br/>
					<div class="row">
						<div class="col-xs-4 col-xs-offset-5">
							<strong>TAX/VAT:</strong>
						</div>
						<div class="col-xs-3">
							
                            <input type="text" readonly name="itemstax" id="itemstax" class="money form-control input-sm" style="width: 100%;">
						</div>
					</div>
					<br/>
					<div class="row">
						<div class="col-xs-4 col-xs-offset-5">
							<strong>Total:</strong>
						</div>
						<div class="col-xs-3">
							
                            <input type="text" readonly name="total" id="grandtotal" class="money form-control input-sm" style="width: 100%;">
			              
						</div>
					</div>
				</div>

		
					<div class="col-xs-6" >
                    <div class="input-group form-group-sm textarea no-margin-bottom">
						<textarea class-"form-control" name="invoice_notes" placeholder="Payment Details..."></textarea>
					</div>
					</div>

					<div class="col-xs-6 margin-top btn-group">
						<input type="submit" id="action_create_invoice" class="btn btn-success float-right" value="Create Invoice" data-loading-text="Creating...">
					</div>
			
                   
			</div>
			<div class="row">
				
			</div>
		</form>

        <script type="text/javascript">

function customer(e) {
   //alert(e);
   var id = $("#customer_id").val();
   // console.log("Search ItemID: " + id);
   // if (id == null || id == '') {
   //     console.log("No search item...");
   //     return;
   // }
   $.ajax({
       url: '<?php echo site_url('order/select_customer'); ?>',
       type: 'POST',
       cache: false,
       data: 'data=' +id,
       success: function(data) {
           console.log("Resp: " + data);
           var obj = JSON.parse(data);
           if (obj.data_control == '0') {
               //no data available. reset form
               console.log("No data available: " + obj.data_control);
               toastr["error"]('No data available');
           } else {
               //data available
                   var customer_name=  obj.firstname + " " +obj.lastname ;                
               $("#name").val(customer_name);
               $("#customer_email").val(obj.email); 
               $("#customer_phone").val(obj.phone);
               $("#customer_address").val(obj.address);
          
               //console.log("#amount_"+ e + $("#amount_"+e).val());
           }
       }
   });

}
</script>
<script>
    var user = 0;

    function add_customer() {
        // show the customer form
        if (user == 0) {
            $('#customer_details').removeAttr('hidden');
            user = 1;
        } else {
            $("#customer_details").attr("hidden", true);
            user = 0;
        }
        console.log("User: " + user);
    }

    function set_org(e) {
        $.ajax({
            url: '<?php echo site_url('data/set_org'); ?>',
            type: 'POST',
            cache: false,
            data: {
                id: e.value
            },
            success: function(html) {
                //$('#item_description').html(html);
                console.log("Response: " + html);
                location.reload();
            }
        });
    }
</script>

<script type="text/javascript">
    function get_stock(reag) {
        var searchtxt = reag.value;
        var searchtype = 1;
        //get the search type
        if (document.getElementById('search_type1').checked) {
            searchtype = document.getElementById('search_type1').value;
        } else if (document.getElementById('search_type2').checked) {
            searchtype = document.getElementById('search_type2').value;
        }
        console.log("Search text: " + searchtxt);
        console.log("Search type: " + searchtype);

        $.ajax({
            url: '<?php echo site_url('data/get_stock'); ?>',
            type: 'POST',
            cache: false,
            data: {
                stxt: searchtxt,
                stype: searchtype,
                spurpose: 'sale'
            },
            success: function(html) {
                //$('#item_description').html(html);
                console.log("Response: " + html);
                document.getElementById('x_content').innerHTML = html;
            }
        });
    }

    $(document).ready(function() {
        //get the general stock
        var searchtxt = '';
        var searchtype = 1;
        // $.ajax({
        //     url: '<?php echo site_url('data/get_stock'); ?>',
        //     type: 'POST',
        //     cache: false,
        //     data: { stxt : searchtxt, stype : searchtype },
        //     success: function(html){
        //         //$('#item_description').html(html);
        //         console.log("Response: " + html);
        //         document.getElementById('x_content').innerHTML = html;
        //     }
        // });
    });
</script>

<script type="text/javascript">
    function add_row(e) {
        //where 'e' is the item_id
        console.log("ItemID: " + e);

        $rowno = $("#order_table tr").length;
        $rowno = $rowno + 1;

        $("#order_table tr:last").after("<tr id='row" + $rowno + "'>" +
           
            "<td class='td'>" +
            "<select name='item[]' class='rm select2 form-control' onchange='select_item(" + $rowno + ")' id='item_" + $rowno + "' required style='width: 100%' >" +
            "<option value=''>Select item</option> <?= $select_items ?> " +
            "</select>" +
            "</td>" +
            "<td><input type='number' step='0.01' class='rm form-control input-sm' onkeyup=qty(" + $rowno + ") onchange=qty(" + $rowno + ") name='qty[]' id='qty_" + $rowno + "' value='1'></td>" +
            "<td>" +
            "<input type='text' class='rm form-control input-sm' onkeyup='set_amount(" + $rowno + ")' name='rate[]'  id='rate_" + $rowno + "' >" +
            "<input type='text' class='rm form-control input-sm' readonly id='rateb_" + $rowno + "' name='rateb[]' style='display:none;' >" +
            "</td>" +
            "<td><input type='number' step='0.01' class='rm form-control input-sm' onkeyup=qty(" + $rowno + ") onchange=qty(" + $rowno + ") name='disc[]' id='disc_" + $rowno + "' value='0'></td>" +
            "<td> " +
            "<input type='text' class='rm form-control input-sm large tax' name='tax[]' id='tax_" + $rowno + "' style='pointer-events: none;' >" +
            "<input type='hidden' readonly class='rm form-control input-sm large' name='taxid[]' id='taxid_" + $rowno + "'  >" +
            "</td>" +
            "<td><input type='text' class='rm form-control input-sm large total' name='amount[]' id='amount_" + $rowno + "' style='pointer-events: none;' ></td>" +
            "<td><button type='button' class='btn btn-rgd btn-xs' onclick=delete_row(" + $rowno + ")><span class='fa fa-minus'></span></button></td>" +
            "</tr>");

        if (e != null && e != 0) {
            // alert('Yey');
            //get item details
            $.ajax({
                url: '<?php echo site_url('data/specific_item'); ?>',
                type: 'POST',
                cache: false,
                data: 'data=' + e,
                success: function(data) {
                    console.log("Resp: " + data);
                    var obj = JSON.parse(data);
                    if (obj.data_control == '0') {
                        //no data available
                    } else {
                        //data available
                        //$("#item_"+e).val(obj.item_id);
                        var amountt = (obj.marked_price * (obj.tax_rate / 100)) + Number(obj.marked_price);
                        $("#barcode_" + $rowno).val(obj.barcode);
                        $("#item_" + $rowno).val(obj.item_id).change();
                        //$("#item_name"+$rowno).val(obj.item_name);  
                        $("#qty_" + $rowno).val(1);
                        $("#rate_" + $rowno).val(obj.marked_price);
                        $("#rateb_" + $rowno).val(obj.marked_price);
                        $("#taxid_" + $rowno).val(obj.tax_rate);
                        $("#tax_" + $rowno).val(obj.marked_price * (obj.tax_rate / 100));
                        $("#amount_" + $rowno).val(amountt);
                        console.log("Cell Amount Value1: " + amountt);
                        console.log("Cell Amount Value2: " + $("#amount_" + $rowno).val());

                        refresh_table();
                    }
                }
            });
        }

        //$("#order_table tr:last").after(html);
        $(".select2").select2({
            placeholder: "Select an item",
            allowClear: true
        });

        //remove focus from the button
        //document.getElementById("add_row_button").blur(); 
        //focus on the input field
        document.getElementById("barcode_" + $rowno).focus();
    }
</script>

<script type="text/javascript">
    function delete_row(rowno) {
        $('#row' + rowno).remove();
        refresh_table();
    }
</script>

<script type="text/javascript">
    function set_amount(e) {
        var disc = $("#disc_" + e).val();
        var itemid = $("#item_" + e).val();
        var itemqty = Number($("#qty_" + e).val());
        var itemprice = Number($("#rate_" + e).val());
        var itemprice2 = Number($("#rateb_" + e).val());
        var itemtaxid = Number($("#taxid_" + e).val());
        var itemtax = Number($("#tax_" + e).val());
        var paidAmount = document.getElementById("paid_amount").value;
        var total = null;

        //check whether this amount is less than the marked price, then reassign the original value
        if (itemprice < itemprice2) {
            itemprice = itemprice2;
            $("#rate_" + e).val(itemprice2);
        }

        total = (itemprice + itemtax) * itemqty;

        $("#qty_" + e).val(itemqty);
        $("#tax_" + e).val(itemtax);
        $("#amount_" + e).val(total.toFixed(2));



        refresh_table();

    }
</script>

<script type="text/javascript">
    function qty(e) {
        //get the qty and increase appropriately
        var disc = Number($("#disc_" + e).val());
        var itemqty = Number($("#qty_" + e).val());
        var itemprice = Number($("#rate_" + e).val());
        var itemtax = Number($("#tax_" + e).val());
        var itemtaxid = Number($("#taxid_" + e).val());
        var total = null;
        var discount = itemprice * (disc / 100);
        // new itemprice
        itemprice = itemprice - discount;
        itemtax = itemprice * itemqty * itemtaxid / 100;
        total = ((itemprice * (itemtaxid / 100)) + itemprice) * itemqty;
        $("#tax_" + e).val(itemtax);
        $("#amount_" + e).val(total.toFixed(2));

        refresh_table();
    }
</script>

<script type="text/javascript">
    function get_item(e) {
        var item = e.value;
        console.log("Search: " + item);
        $.ajax({
            url: '<?php echo site_url('data/search_item'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + item,
            success: function(html) {
                $('#item_description').html(html);
            }
        });
    }

    function get_this_item(e) {
        //search item by barcode
        var barcode = $("#barcode_" + e).val();

        if (event.keyCode === 13) {
            // Cancel the default action, if needed
            event.preventDefault();
            return false;
        }

        console.log("Search Barcode: " + barcode);
        if (barcode == null || barcode == '') {
            refresh_table();
            return;
        }
        $.ajax({
            url: '<?php echo site_url('data/search_barcode'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + barcode,
            success: function(data) {
                console.log("Resp: " + data);
                var obj = JSON.parse(data);
                if (obj.data_control == '0') {
                    //no data available. reset form
                    //console.log("No data available: " + obj.data_control);
                    //alert('No data');
                } else {
                    //data available
                    // get barcode

                    var barcode = obj.barcode;

                    if (localStorage.getItem(barcode) === null) {
                        // set the item in session
                        sessionStorage.setItem(barcode, 1); // set the default qty of this item
                        sessionStorage.setItem('itemID' + obj.item_id, e); // set the row number of this item

                        // continue adding the new row
                        var amountt = (obj.marked_price * (obj.tax_rate / 100)) + Number(obj.marked_price);
                        //$("#barcode_"+e).val(obj.barcode);
                        $("#item_" + e).val(obj.item_id).change();
                        //$("#item_name"+e).val(obj.item_name);  
                        $("#qty_" + e).val(1);
                        $("#rate_" + e).val(obj.marked_price);
                        $("#rateb_" + e).val(obj.marked_price);
                        $("#tax_" + e).val(obj.marked_price * (obj.tax_rate / 100));
                        $("#amount_" + e).val(amountt);
                        //console.log("#amount_"+ e + $("#amount_"+e).val());

                        add_row(null);
                        refresh_table();
                    } else {
                        //just update the qty of existing item
                        var initialQty = localStorage.getItem(barcode);
                    }
                }
            }
        });
    }
</script>



<script>
    function get_change_return(e) {
        var paidAmount = Number(e.value);
        var itemstotal = Number($("#itemstotal").val());
        var balance = paidAmount - itemstotal;
        if (balance < 0) {
            //kuna deficit, deni
            document.getElementById("btnSubmit").disabled = false;
            balance = balance * -1;
            $("#paying_balance").val(balance.toFixed(2));
            $("#change_return").val(0.00);

            //set transaction_type to cash sale
            $("#transaction_type").val(3);

        } else if (balance == 0) {
            //hakuna change
            document.getElementById("btnSubmit").disabled = false;
            $("#paying_balance").val(balance.toFixed(2));
            $("#change_return").val(0.00);

            //set transaction_type to cash sale
            $("#transaction_type").val(1);

        } else if (balance > 0) {
            //kuna change
            document.getElementById("btnSubmit").disabled = false;
            $("#paying_balance").val(0.00);
            $("#change_return").val(balance.toFixed(2));

            //set transaction_type to cash sale
            $("#transaction_type").val(1);
        }
    }
</script>

<script>
    $(function() {
        $('#place_order_form').on('submit', function(e) {
            /*for add item*/

            if (e.keyCode === 13) {
                alert('Pikachu caught!');
                // Cancel the default action, if needed, especially by enter button
                e.preventDefault();
                // add_row(null);
                return false;
            }

           
            $.ajax({
                url: '<?php echo site_url('business/place_order'); ?>', //this is the submit URL
                type: 'POST',
                data: $('#place_order_form').serialize(),
                success: function(data) {
                    console.log("Response: " + data);
                    var obj = JSON.parse(data);
                    //$('#alert').html(data);
                    console.log("resp: " + obj.resp);
                    console.log("message: " + obj.message);
                    if (obj.resp == '1') {
                        success_sound();
                        var urll = null;
                       
   swal({
                            icon: 'success',
                            title: 'Success',
                            text: 'Transaction complete'
                        });

                        $("#submit").removeAttr('disabled');

                        //reset form
                        $('#order_table > tr').remove();
                        $('#place_order_form').trigger("reset");

                        if (orgtype == 'Restaurant') {
                            // logout now
                            window.location.replace("<?= site_url('pages/pos_signin') ?>");
                        }

                        // redirect to sale profile view
                        setTimeout(function() {
                            window.location.replace("<?= site_url('business/sale_profile/') ?>" + obj.last_id);
                        }, 3000);

                    } else {

                        error_sound();

                        swal({
                            icon: 'error',
                            title: 'Error',
                            text: 'Transaction failed!'
                        });

                        $('#btnSubmit').html('').html('Sell <span class="fa fa-money"></span>');
                        $("#btnSubmit").removeAttr('disabled');
                    }
                    //action_buttons

                }
            });
        }); //end registration
    });
</script>

<script type="text/javascript">
    function refresh_table() {
        var table = document.getElementById("order_table");
        var sumTax = 0;
        var sumVal = 0;

        console.log("Table Length: " + table.rows.length);
        //get the total prices
        // var tt = document.getElementsByClassName("total");
        var tt = $(".total");
        console.log('Total Length: ' + tt.length);
        for (var i = 0; i < tt.length; ++i) {
            if (typeof tt[i].value !== "undefined") {
                //names.push(elem[i].value);
                sumVal = sumVal + Number(tt[i].value);
                // console.log("Total Value..: " + $(tt[i]).val());
            }
        }
        //get the total taxes
        var tax = document.getElementsByClassName("tax");
        var names = [];
        for (var i = 0; i < tax.length; ++i) {
            if (typeof tax[i].value !== "undefined") {
                //names.push(elem[i].value);
                sumTax = sumTax + Number(tax[i].value);
            }
        }

        $("#itemstotal").val(sumVal.toFixed(2));
        $("#itemstax").val(sumTax.toFixed(2));
        $("#grandtotal").val(sumVal.toFixed(2));
        
        console.log(sumVal.toFixed(2));
        console.log(sumTax.toFixed(2));
        console.log('MESSAGE: Success');

        //update then payment part too
        var grandTotal = (sumVal + sumTax).toFixed(2);
        console.log("Grand Total: " + grandTotal);
        document.getElementById("btnSubmit").disabled = false;
        // $("#paid_amount").val(grandTotal);
        $("#paid_amount").val(0.00); // make zero be default
        $("#paying_balance").val(grandTotal);
        // $("#change_return").val(0.00);

        //set transaction_type to cash sale
        // $("#transaction_type").val(1);
    }
</script>	
        </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  
  
</div></div>

</body>
</html>

<!-- Modal Start -->




<!-- Modal End -->


<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->

<!-- Main Footer -->
<footer class="main-footer no-print">

  <strong><?= $company->company_name ?></strong>
  <div class="float-right d-none d-sm-inline-block">
    <b><a href="#">JiPOS</a> Version 2.0 | Copyright &copy; <?= date('Y') ?></b> All rights reserved.
  </div>
</footer>
</div>
<!-- ./wrapper -->

<script src="<?php echo base_url(); ?>assets/plugins/select2/js/select2.full.min.js"></script>

<!-- DataTables -->
<script src="<?php echo base_url(); ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/dist/js/adminlte.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="<?php echo base_url(); ?>assets/dist/js/demo.js"></script>

<!-- PAGE <?php echo base_url(); ?>assets/PLUGINS -->
<!-- jQuery Mapael -->
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/raphael/raphael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- ChartJS -->
<!-- <script src="<?php echo base_url(); ?>assets/plugins/chart.js/Chart.min.js"></script> -->


<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<!-- <script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script> -->
<!-- Bootstrap -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo base_url(); ?>assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- Select2 -->
<script src="<?php echo base_url(); ?>assets/plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
<!-- InputMask -->
<script src="<?php echo base_url(); ?>assets/plugins/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/inputmask/min/jquery.inputmask.bundle.min.js"></script>
<!-- date-range-picker -->
<script src="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap color picker -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo base_url(); ?>assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Bootstrap Switch -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>

<!-- DataTables -->
<script src="<?php echo base_url(); ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/dist/js/adminlte.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="<?php echo base_url(); ?>assets/dist/js/demo.js"></script>

<!-- PAGE <?php echo base_url(); ?>assets/PLUGINS -->
<!-- jQuery Mapael -->
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/raphael/raphael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- ChartJS -->
<!-- <script src="<?php echo base_url(); ?>assets/plugins/chart.js/Chart.min.js"></script> -->


<!-- Custom JS End-->

</body>

</html>