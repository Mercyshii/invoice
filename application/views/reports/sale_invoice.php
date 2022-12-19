<?php
$CI = &get_instance();
$org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
?>

<?php
$header = $order_header;

$order_id = $header->order_id;
$bill_no = $header->bill_no;

$org_name = $header->org_name;
$org_email = $header->org_email;
$org_phone = $header->org_phone;
$org_address = $header->org_address;
$customer_supplier_id = $header->customer_supplier_id;
$date_time = $header->date_time;
$date_due = $header->date_due;
$payment_due = $header->payment_due;
$service_charge = $header->service_charge;
$tax_charge = $header->tax_charge;
$net_amount = $header->net_amount;
$discount = $header->discount;
$paid_status = $header->paid_status;

$entity_id = $header->entity_id;
$transaction_type_id = $header->transaction_type_id;
$payment_mode_id = $header->payment_mode_id;
$paid_amount = $header->paid_amount;
$paying_balance = $header->paying_balance;
$paid_status=$header->paid_status;
$change_return = $header->change_return;
$narrative = $header->narrative;
$date_modified = $header->date_modified;
$time_stamp = $header->time_stamp;
$cashier_name = $header->firstname . ' ' . $header->secondname;
$phone = $header->phone;
$id_passport = $header->id_passport;
$email = $header->email;

$payment_mode_name = '';
$transaction_type_name = $header->transaction_type_name;
$customer_name = $header->customer_supplier_name;
#get customer_supplier details
$customer_supplier = $this->db->where('entity_id', $customer_supplier_id)->get('entitys')->row();
?>
 <link href='https://fonts.googleapis.com/css?family=Barlow' rel='stylesheet'>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<style>
    .tb-rr {
        text-align: left;
        border: unset !important;
    }
    .ui-button{
 padding:5px;   
 border:none;
}
    .tb-ru {
        border: unset !important;
    }
    .content {
    min-height: 250px;
    padding: 15px;
    margin-right: auto;
    margin-left: auto;
    padding-left: 15px;
    padding-right: 15px;
    font-family: 'Barlow';font-size: 22px;
}

</style>
<script>
    
			function generatePDF() {
                document.getElementById("btn1").remove();
                document.getElementById("btn2").remove();
                document.getElementById("btn3").remove();
                
//                 var style = "<style>";
//   style = style + "#ui-button {display: none !important;}";
				// Choose the element that our invoice is rendered in.
				const element = document.getElementById('invoice');
				// Choose the element and save the PDF for our user.
				html2pdf().from(element).save();
			}
		</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" id="invoice">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa fa-arrow-left" aria-hidden="true"> </i></button>
                        <?= $page ?></h1>
                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active"><?= $page; ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content" id="printableArea">
        <div class="container-fluid" style="font-size:16px; font-family: 'Source Sans Pro', 'Helvetica Neue', Helvetica, Arial, sans-serif;">
            <div class="row">
                <div class="col-12">

                    <div class="invoice p-3 mb-3" style="border: 1px solid rgba(0,0,0,.125) !important;">
                    <div class="row no-print">
                            <div class="col-12">
                            <div class="no-print" >
        <button  class="ui-button" data-exclude="true"  onclick="generatePDF()" style="background: dodgerblue; color:white;"><i class="fa  fa-file-pdf-o"><span style="margin-left:5px">Download</span></i></button>
        <button class="ui-button" id="btn2" style="background: #E1341E; color:white;" onclick="window.print()"><i class="fa  fa-print"><span style="margin-left:5px">Print</span></i></button>
        <a href="<?php echo base_url('Business/share_invoice/'.$order_profile->order_id )?>" class="ui-button" id="btn3" style="background:#4BE41B; color:white"><i class="fa  fa-envelope"><span style="margin-left:5px">Email</span></i></a>

    </div> 
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12" style="border-bottom:2px solid#800000">
                                <h4>
                                    <?php
                                    $org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
                                    $file = $org->logo;
                                     ?>
                      
                    <img src="<?= base_url('assets/images/profile/' . $file) ?>" style="height: 40px;" />
            
            
                                    <small class="float-right">System Generated at: <?= date('d-m-Y H:i:s') ?></small>
                                </h4>
                            </div>

                        </div>
                        <br/>
                        <div class="row invoice-info">

                          

                            <div class="col-sm-4 invoice-col">
                            From<br/>
                            <strong><?= $org->org_name ?></strong><br>
                          <?= $org->phone ?><br>
                               <?= $org->address ?><br>
                              <?= $org->email ?>
                                </address>
                            </div>
                            <div class="col-sm-4 invoice-col">
                                To
                                <address>

                                <strong><?= $customer_supplier->firstname . ' ' . $customer_supplier->secondname . ' ' . $customer_supplier->lastname ?></strong>
                            
                          <?= $customer_supplier->entity_address ?><br>
                                 <?= $customer_supplier->phone ?><br>
                               <?= $customer_supplier->email ?>
                                </address>
                            </div>
                            <div class="col-sm-4 invoice-col">
                                <b>Invoice #<?= str_pad($order_id, 4, '0', STR_PAD_LEFT); ?></b><br>
                             
                                <b>Order ID:</b> <?= $bill_no ?><br>
                                <b>Invoice Date:</b> <?= date('d-m-Y', strtotime($date_due)) ?><br>
                             
                                <b>Payment Due:</b> <?= date('d-m-Y', strtotime($date_time)) ?><br>
                               
                               <?php  if ($paid_status == 1) echo '<label class="btn btn-success btn-xs">Paid</label>';
            elseif ($paid_status == 0) echo '<label class="btn btn-danger btn-xs">Unpaid</label>';
            else echo '<label class="btn btn-primary btn-xs">Partial</label>';
       ?>
                            </div>

                        </div>


                        <div class="row">
                            <div class="col-12 table-responsive">
                                <table class="table table-condensed">
                              
                                    <thead style="background-color: #800000; color:black;border:none; !important;">
                                        <tr style="line-height: 15px ">
                                            <th>#</th>
                                            <th>Product</th>
                                           
                                            <th>Qty</th>
                                           
                                            <th>Unit Price</th>
                                            <th>Disc(%)</th>
                                            <th>Tax</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $total_amount = $total_tax= $total_rate = $total_qty = $tt_discount = 0;
                                        $till_no = 860915;
                                        $x = 0;
                                        foreach ($order_items as $dt) {
                                            $total_tax += $dt->tax_id;
                                            $total_rate += $dt->rate;
                                            $total_qty += $dt->qty;
                                            $total_amount += $dt->amount;
                                           
                                            $tt_discount += $dt->discount;
                                        ?>
                                            <tr style="line-height: 15px ;background:#cccccc">
                                                <td><?= ++$x ?></td>
                                                <td><?= $dt->item_name ?></td>
                                
                                                <td><?= $dt->qty ?></td>
                                       
                                                <td><?= number_format($dt->rate, 2) ?></td>
                                                <td><?= number_format($dt->discount_percentage) ?></td>
                                                <td><?= number_format($dt->tax_id, 2) ?></td>
                                                <td><?= number_format($dt->amount, 2) ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                    
                                </table>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-6">
                            <div style="background:whitesmoke; padding:4px; border:2px solid whitesmoke">
                            <p><?= $narrative ?></p>
</div>
                              
<br/>
<div style="background:whitesmoke; padding:4px; border:2px solid whitesmoke">
<h4><b>Payment To</b></h4>
<p >Account Name: IOSOFT SOLUTIONS LTD<br/>
Paybill No: 522522 >> Account Number: 5945697<br/>
OR:<br/>
KCB BANK Account Number: 1298007968<br/>
Branch: Hurlingham >> Bank Code: 01 >> Branch Code: 306<br/>
Swift Code: KCBLKENX</p>
</div>
                            </div>

                            <div class="col-6">
                                <!-- <p class="lead">Summary</p> -->
                                <div class="table-responsive">
                                    <table class="table">
                                        <tr>
                                            <th class="tb-rr">Tax (16%)</th>
                                            <td class="tb-ru"> <?= number_format($total_tax, 2) ?> </td>
                                        </tr>
                                      
                                        <tr>
                                            <th class="tb-rr">Discount:</th>
                                            <td class="tb-ru"> <?= number_format($discount, 2) ?> </td>
                                        </tr>
                                        <tr>
                                            <th class="tb-rr">Total Due:</th>
                                            <td class="tb-ru"> <?= number_format($total_amount, 2) ?> </td>
                                        </tr>
                                        <?php if ($paid_status == 2) echo
                                        '<tr>
                                            <th class="tb-rr">Amount Paid :</th>
                                            <td class="tb-ru"> '.number_format($paid_amount, 2).'</td>
                                        </tr>
                                        <tr>
                                            <th class="tb-rr">Total Due:</th>
                                            <td class="tb-ru">'.number_format($paying_balance, 2).' </td>
                                        </tr>'
                                        ?>
                                    </table>
                                </div>
                            </div>

                        </div>


                       
                    </div>

                </div>
            </div>
        </div>
    </section>

       <script>
        function printPageArea(){
  window.print('width=1500,height=650');
}
    </script>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->