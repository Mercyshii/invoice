<?php
$CI = &get_instance();
$org = $this->db->where('org_id', 1)->get('orgs')->row();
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
$date_due= $header->date_due;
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

<style>
    .tb-rr {
        text-align: left;
        border: unset !important;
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

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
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
                           
                                
                               
                                <form action="<?= base_url() ?>Business/quote_to_invoice" method="post">
                                <button type="button"  onclick="printPageArea()" class="btn btn-primary float-right" style="margin-right: 5px;">
                                    <i class="fas fa-print"></i> print
                                </button>
                                    <input type="hidden" name="id" value="<?= $order_id; ?>" />
                                <button type="submit" class="btn btn-primary float-right" style="margin-right: 5px;">
                                    <i class="fas fa-calendar-plus"></i> Convert To Invoice
                                </button>
                                </form>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12" style="border-bottom:2px solid#800000">
                                <h4>
                                    <?php
                                     $file = 'logo.PNG';
                                     ?>
                      
                    <img src="<?= base_url('assets/' . $file) ?>" style="height: 40px;" />
            
            
                                    <small class="float-right">Quote Generated at: <?= date('d-m-Y H:i:s') ?></small>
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
                                <b>Quote #<?= str_pad($order_id, 4, '0', STR_PAD_LEFT); ?></b><br>
                             
                                <b>Quote ID:</b> <?= $bill_no ?><br>
                                <b>Quote Date:</b> <?= date('d-m-Y', strtotime($date_due)) ?><br>
                             
                                <b>Payment Due:</b> <?= date('d-m-Y', strtotime($date_time)) ?><br>
                               
                               <?php  echo '<label class="btn btn-success btn-xs">Quoted</label>'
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
                                        $total_amount = $total_tax = $total_rate = $total_qty = $tt_discount = 0;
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
                                            <th class="tb-rr">Grand Total:</th>
                                            <td class="tb-ru"> <?= number_format($total_amount, 2) ?> </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                        </div>


                       
                    </div>

                </div>
            </div>
        </div>

       <script>
        function printPageArea(){
  window.print('width=1500,height=650');
}
    </script>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->