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
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/AdminLTE.css">
 
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/skin-green.css">
  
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
										<input type="text" class="form-control margin-bottom required" name="customer_name_ship" id="customer_name_ship" value="<?= $org->org_name ?>" tabindex="9">
									</div>
									<div class="form-group">
										<input type="text" class="form-control margin-bottom" name="customer_address_2_ship" id="customer_address_2_ship" value="<?= $org->address ?>" tabindex="11">	
									</div>
									<div class="form-group no-margin-bottom">
										<input type="text" class="form-control required" name="customer_county_ship" id="customer_county_ship" VALUE="<?= $org->email ?>" tabindex="13">
									</div>
								</div>
								<div class="col-xs-6">
									<div class="form-group">
								    	<input type="text" class="form-control margin-bottom required" name="customer_address_1_ship" id="customer_address_1_ship" value="<?= $org->phone ?>" tabindex="10">
									</div>
									<div class="form-group">
										<input type="text" class="form-control margin-bottom required" name="customer_town_ship" id="customer_town_ship" value="<?= $org->phone ?>" tabindex="12">							
								    </div>
								    <div class="form-group no-margin-bottom">
								    	<input type="text" class="form-control required" name="customer_postcode_ship" id="customer_postcode_ship" value="Kenya" tabindex="14">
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
										<input type="text" class="form-control margin-bottom copy-input required" name="name" id="name" placeholder="Enter Name" tabindex="1">
									</div>
									<div class="form-group">
										<input type="text" class="form-control margin-bottom copy-input required" name="customer_address_1" id="customer_address" placeholder="Address 1" tabindex="3">	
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
								    	<input type="text" class="form-control margin-bottom copy-input" name="customer_address_2" id="customer_address_2" placeholder="Address 2" tabindex="4">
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
			<table class="table table-bordered table-hover table-striped" id="invoice_table">
				<thead>
					<tr>
						<th width="500">
							<h4><a href="#" class="btn btn-success btn-xs add-row"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span></a> Product</h4>
						</th>
						<th>
							<h4>Qty</h4>
						</th>
						<th>
							<h4>Price</h4>
						</th>
						<th width="300">
							<h4>Discount</h4>
						</th>
						<th>
							<h4>Sub Total</h4>
						</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>
							<div class="form-group form-group-sm  no-margin-bottom">
								<a href="#" class="btn btn-danger btn-xs delete-row"><span class="fas fa-minus" aria-hidden="true"></span></a>
								<input type="text" class="form-control form-group-sm item-input invoice_product" name="invoice_product[]" placeholder="Enter Product Name OR Description">
								<p class="item-select">or <a href="#">select a product</a></p>
							</div>
						</td>
						<td class="text-right">
							<div class="form-group form-group-sm no-margin-bottom">
								<input type="number" class="form-control invoice_product_qty calculate" name="invoice_product_qty[]" value="1">
							</div>
						</td>
						<td class="text-right">
							<div class="form-group form-group-sm no-margin-bottom">
								
								<input type="number" class="form-control calculate invoice_product_price required" name="invoice_product_price[]"  placeholder="0.00" style="width:100px">
							</div>
						</td>
						<td class="text-right">
							<div class="form-group form-group-sm  no-margin-bottom">
								<input type="text" class="form-control calculate" name="invoice_product_discount[]" placeholder="Enter % OR value (ex: 10% or 10.50)" >
							</div>
						</td>
						<td class="text-right">
                        <div class="form-group form-group-sm  no-margin-bottom">
								
								<input type="text" class="form-control calculate-sub" name="invoice_product_sub[]" id="invoice_product_sub" value="0.00"  disabled>
							</div>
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

				
				<div class="col-xs-6 no-padding-right">
					<div class="row">
						<div class="col-xs-4 col-xs-offset-5">
							<strong>Sub Total:</strong>
						</div>
						<div class="col-xs-3">
							<?php echo CURRENCY ?><span class="invoice-sub-total">0.00</span>
							<input type="hidden" name="invoice_subtotal" id="invoice_subtotal">
						</div>
					</div>
					<div class="row">
						<div class="col-xs-4 col-xs-offset-5">
							<strong>Discount:</strong>
						</div>
						<div class="col-xs-3">
							<?php echo CURRENCY ?><span class="invoice-discount">0.00</span>
							<input type="hidden" name="invoice_discount" id="invoice_discount">
						</div>
					</div>
					<div class="row">
						<div class="col-xs-4 col-xs-offset-5">
							<strong class="shipping">Shipping:</strong>
						</div>
						<div class="col-xs-3">
							<div class="input-group input-group-sm">
								<span class="input-group-addon"><?php echo CURRENCY ?></span>
								<input type="text" class="form-control calculate shipping" name="invoice_shipping" aria-describedby="sizing-addon1" placeholder="0.00">
							</div>
						</div>
					</div>
					
					<div class="row">
						<div class="col-xs-4 col-xs-offset-5">
							<strong>TAX/VAT:</strong><br>Remove TAX/VAT <input type="checkbox" class="remove_vat">
						</div>
						<div class="col-xs-3">
							<?php echo CURRENCY ?><span class="invoice-vat" data-enable-vat="<?php echo ENABLE_VAT ?>" data-vat-rate="<?php echo VAT_RATE ?>" data-vat-method="<?php echo VAT_INCLUDED ?>">0.00</span>
							<input type="hidden" name="invoice_vat" id="invoice_vat">
						</div>
					</div>
					
					<div class="row">
						<div class="col-xs-4 col-xs-offset-5">
							<strong>Total:</strong>
						</div>
						<div class="col-xs-3">
							<?php echo CURRENCY ?><span class="invoice-total">0.00</span>
							<input type="hidden" name="invoice_total" id="invoice_total">
						</div>
					</div>
				</div>

		
					<div class="col-xs-6" style="border:1px solid #56be78; border-radius:">
                    <p>Payments can be done by mpesa,cash or cheque via paybill no:1234 or Bank Accnt: 02342424242. 
                       All invoices are to be within 15 days of receipt.A 3% interest per month will be charged on all overduew accounts
                    </p>
					</div>

					<div class="col-xs-6 margin-top btn-group">
						<input type="submit" id="action_create_invoice" class="btn btn-success float-right" value="Create Invoice" data-loading-text="Creating...">
					</div>
			

			</div>
			<div class="row">
				
			</div>
		</form>

        <div id="insert" class="modal fade">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		        <h4 class="modal-title">Select Product</h4>
		      </div>
		      <div class="modal-body">
              <label class="">Select Product <span class="text text-danger">*</span> </label>

<select  class="form-control item-select" name="item[]"  onchange="select_item(2)" id="item_2" required style="width: 100%">
  
    <option value="">Select item</option>
                    <?= $select_items ?>
</select>
		      </div>
		      <div class="modal-footer">
		        <button type="button" data-dismiss="modal" class="btn btn-primary" id="selected">Add</button>
				<button type="button" data-dismiss="modal" class="btn">Cancel</button>
		      </div>
		    </div><!-- /.modal-content -->
		  </div><!-- /.modal-dialog -->
		</div><!-- /.modal -->
		
        </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  
  
</div></div>
<!-- ./wrapper -->
<script>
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
</body>
</html>
<?php
$company = $this->db->where('id', 1)->get('company')->row();
?>
<!-- Modal Start -->

<!-- Modal -->
<div id="contact" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Contact</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form action="<?php echo site_url('sys/contact_support') ?>" method="post">
          <div class="row">
            <div class="col-md-12">
              <label>Subject <i class="text-danger">*</i> </label>
              <input class="form-control" maxlength="100" type="text" name="subject" placeholder="Enter subject" required />
            </div>
            <div class="col-md-12">
              <label>Narrative <i class="text-danger">*</i> </label>
              <textarea class="form-control" name="narrative" required maxlength="400" placeholder="Write here...(max 400 characters)"></textarea>
            </div>
            <div class="col-md-12">
              <br />
              <button type="button" class="btn btn-sm btn-danger" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-sm btn-info">Submit</button>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer" style="display:block !important">
        <small>
          Email: <a href="mailto:<?= $company->email ?>"><?= $company->email ?></a> | Phone: <a href="tel:<?= $company->phone ?>"><?= $company->phone ?></a> | Address: <?= $company->address ?>
        </small>
      </div>
    </div>

  </div>
</div>

<?php
// find any active shift
$shift = $this->db->where('active', 1)->get('work_shifts')->row();
$org = $this->db->where('org_id', 1)->get('orgs')->row();
?>
<div id="shiftModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Work Shift</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <form method="post" action="<?php echo site_url('submitform/open_shift'); ?>">
            <div class="col-md-12 col-xs-12">
              <p class="text-info">
                <i class="fa fa-info-circle"></i> System preferred shift session should run between <code><?= $org->shift_start ?></code> and <code><?= $org->shift_end ?></code>
                <br />
                You can hit the button below<i class="fa fa-hand-o-down"></i> to start/open a new shift.
                <br />
                <b>Note:</b> This action will automatically close the initial shift session.
              </p>
            </div>
            <div class="col-md-12 col-xs-12">
              <br />
              <button type="submit" class="btn btn-block btn-primary">Start/Open Shift</button>
              <button type="button" class="btn btn-block btn-danger" data-dismiss="modal">Exit Popup</button>
            </div>
          </form>
        </div>
      </div>
      <div class="modal-footer">

      </div>
    </div>

  </div>
</div>

<div id="closeShift" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Work Shift</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <form method="post" action="<?php echo site_url('submitform/close_shift'); ?>">
            <div class="col-md-12 col-xs-12">
              <p class="text-info">
                <i class="fa fa-info-circle"></i> System preferred shift session should run between <code><?= $org->shift_start ?></code> and <code><?= $org->shift_end ?></code>
                <br />
                You can hit the button below<i class="fa fa-hand-o-down"></i> to stop/close the running shift.
              </p>
            </div>
            <div class="col-md-12 col-xs-12">
              <br />
              <button type="submit" class="btn btn-block btn-primary">Stop/Close Shift</button>
              <button type="button" class="btn btn-block btn-danger" data-dismiss="modal">Exit Popup</button>
            </div>
          </form>
        </div>
      </div>
      <div class="modal-footer">

      </div>
    </div>

  </div>
</div>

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

<!-- Sound Script Start -->
<script>
  function success_sound() {
    jQuery("<audio>").attr({ //create the audio object
      "hidden": true,
      "autostart": true,
      "loop": false,
      "src": "<?php echo site_url('assets/sound/success.mp3') ?>"
    }).bind("ended", function() {
      // do nothing
    }).appendTo("#body"); //add the audio to the DOM

    jQuery("audio")[0].play();
  }

  function error_sound() {
    jQuery("<audio>").attr({ //create the audio object
      "hidden": true,
      "autostart": true,
      "loop": false,
      "src": "<?php echo site_url('assets/sound/failed.mp3') ?>"
    }).bind("ended", function() {
      // do nothing
    }).appendTo("#body"); //add the audio to the DOM

    jQuery("audio")[0].play();
  }

  function login_sound() {
    jQuery("<audio>").attr({ //create the audio object
      "hidden": true,
      "autostart": true,
      "loop": false,
      "src": "<?php echo site_url('assets/sound/login.mp3') ?>"
    }).bind("ended", function() {
      // do nothing
    }).appendTo("#body"); //add the audio to the DOM

    jQuery("audio")[0].play();
  }
</script>
<!-- Sound Script End -->

<!-- Page script -->
<script>
  $(function() {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', {
      'placeholder': 'dd/mm/yyyy'
    })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', {
      'placeholder': 'mm/dd/yyyy'
    })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date range picker
    $('#reservationdate').datetimepicker({
      format: 'L'
    });
    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker({
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate: moment()
      },
      function(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    });

    $("input[data-bootstrap-switch]").each(function() {
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    });

  })
</script>

<!-- For Datatables -->
<script>
  $(function() {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>


<!-- Custom JS Start -->
<!-- 
  By JiPOS
  Author: Reagan Omondi
  Site: www.jiwanitech.com
 -->

<script type="text/javascript">
  function get_org_orders() {
    console.log($('#orgid').val());
    var orgid = $('#orgid').val();
    $.ajax({
      url: '<?php echo site_url('data/store_orders'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#orders').html(html);
      }
    });
  }

  function get_org_stock() {
    console.log($('#orgid').val());
    var orgid = $('#orgid').val();
    $.ajax({
      url: '<?php echo site_url('data/store_stock'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#stocks').html(html);
      }
    });
  }

  function get_items2() {
    console.log($('#org_id3').val());
    var orgid = $('#org_id3').val();
    $.ajax({
      url: '<?php echo site_url('data/org_items'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#org_items3').html(html);
        //select2();
      }
    });
  }

  function get_items3() {
    console.log($('#org_id1').val());
    var orgid = $('#org_id1').val();
    $.ajax({
      url: '<?php echo site_url('data/org_items'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#org_items2').html(html);
        //select2();
      }
    });
  }

  function get_store_items() {
    console.log($('#storeid').val());
    var storeid = $('#storeid').val();
    $.ajax({
      url: '<?php echo site_url('data/store_items'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + storeid,
      success: function(html) {
        $('#store_items').html(html);
        //select2();
      }
    });
  }

  function get_items4() {
    console.log($('#org_id2').val());
    var orgid = $('#org_id2').val();
    $.ajax({
      url: '<?php echo site_url('data/org_items'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#org_items4').html(html);
      }
    });
  }

  function get_item_quantity() {
    console.log($('#org_items3').val());
    var itemid = $('#org_items3').val();
    var orgid = $('#org_id3').val();
    console.log("Item: " + itemid);
    console.log("Org: " + orgid);

    $.ajax({
      url: '<?php echo site_url('data/this_item'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + itemid + '&orgid=' + orgid,
      success: function(html) {
        console.log('Response: ' + html);
        $('#availability').val(html);
      }
    });
  }

  /* Example */
  $(function() {
    $('#registerform').on('submit', function(e) {
      /*for add item*/
      e.preventDefault();

      $.ajax({
        url: 'functions/register.php', //this is the submit URL
        type: 'POST',
        data: $('#registerform').serialize(),
        success: function(html) {
          //alert(data);
          $('#alert').html(html);
        }
      });
    }); //end registration
  });
</script>

<!-- Custom JS End-->

<?php
if (isset($_SESSION['login'])) {
  echo $_SESSION['login'];
  unset($_SESSION['login']);
}
?>

</body>

</html>