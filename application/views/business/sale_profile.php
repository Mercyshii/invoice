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
        text-align: right;
        border: unset !important;
    }

    .tb-ru {
        border: unset !important;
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
                      Invoices</h1>
                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= current_url() ?>">Invoices</a></li>
                        <li class="breadcrumb-item active"><?= $transaction_type_name; ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?php
                    if (isset($_SESSION['alert'])) {
                        echo $_SESSION['alert'];
                        unset($_SESSION['alert']);
                    }
                    ?>
                </div>
            </div>

            <div class="row">
                <div class="col-12">

                    <div class="invoice p-3 mb-3" style="border: 1px solid rgba(0,0,0,.125) !important;">

                        <div class="row">
                            <div class="col-12">
                                <h4>
                                    <i class="fas fa-globe"></i> Invoice Details

                                </h4>
                            </div>

                        </div>

                        <div class="row invoice-info">

                            <div class="col-sm-4 invoice-col">
                               Sold To
                                <address>
                                    <strong><?= $customer_supplier->firstname . ' ' . $customer_supplier->secondname . ' ' . $customer_supplier->lastname ?></strong><br>
                                    <?= $customer_supplier->entity_address ?><br>
                                    Phone: <a href="tel: <?= $customer_supplier->phone ?>"> <?= $customer_supplier->phone ?> </a><br>
                                    Email: <a href="mailto: <?= $customer_supplier->email ?>"><?= $customer_supplier->email ?></a>
                                </address>
                            </div>

                            <div class="col-sm-4 invoice-col">
                               By
                                <address>
                                    <strong><?= $org->org_name ?></strong><br>
                                    <?= $org->address ?><br>
                                    Phone: <a href="tel: <?= $org->phone ?>"> <?= $org->phone ?> </a><br>
                                    Email: <a href="mailto: <?= $org->email ?>"><?= $org->email ?></a>
                                </address>
                            </div>

                            <div class="col-sm-4 invoice-col">
                                <b>S/N:<?= str_pad($order_id, 4, '0', STR_PAD_LEFT); ?></b><br>
                                <b>Reference:</b> <?= $bill_no ?><br>
                              
                            </div>

                        </div>


                        <div class="row">
                            <div class="col-12 table-responsive">
                                <table class="table table-condensed table-sm">
                                    <thead style="background-color: #cccccc !important;">
                                        <tr style="line-height: 15px">
                                            <th>#</th>
                                            <th>Product Name</th>
                                            <th>Barcode</th>
                                            <th>Qty</th>
                                            <th>Unit Price</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $total_amount = $total_tax = $total_rate = $total_qty = 0;
                                        $till_no = 860915;
                                        $x = 0;
                                        foreach ($order_items as $dt) {
                                            $total_tax += $dt->tax_id;
                                            $total_rate += $dt->rate;
                                            $total_qty += $dt->qty;
                                            $total_amount += $dt->amount;
                                        ?>
                                            <tr style="line-height: 15px">
                                                <td><?= ++$x ?></td>
                                                <td><?= $dt->item_name ?></td>
                                                <td><?= $dt->barcode ?></td>
                                                <td><?= $dt->qty ?></td>
                                                <td>  <?= number_format($dt->rate, 2) ?></td>
                                                
                                                <td><?= number_format($dt->amount, 2) ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                    <tfoot style="background-color: #cccccc29 !important; display: none !important" >
                                        <tr style="line-height: 15px">
                                            <th colspan="2">TOTALS</th>
                                            <th> <?= number_format($total_tax, 2) ?> </th>
                                            <th> <?= number_format($total_amount, 2) ?> </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        </div>

                        <div class="row">


<br/><br/>

                  

                    </div>

                </div>
            </div>




        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->





<!-- Scripts Start -->

<script>
    $(document).ready(function(){
        setInterval(function(){
            $("#mpesa_payments").load(window.location.href + " #mpesa_payments" );
        }, 3000);
    });

    function reconcile_payment(ref) {
        swal("Are you sure you want to reconcile this payment?", {
                buttons: {
                    no: {
                        text: "No",
                        value: "no",
                    },
                    yes: {
                        text: "Yes",
                        value: "yes",
                    }
                },
            })
            .then((value) => {
                switch (value) {

                    case "no":
                        swal("No!!!", "Pikachu was caught!", "success");
                        break;

                    case "yes":

                        $("#reconcile_" + ref).html('').html('Wait while processing <i class="fa fa-spinner"></i>');
                        $("#reconcile_" + ref).attr("disabled", true);

                        $.ajax({
                            url: '<?php echo site_url('business/reconcile_mpesa_till_payment'); ?>',
                            type: 'POST',
                            data: {
                                mpesaid: ref,
                                orderid: '<?= $order_id ?>',
                            },
                            success: function(resp) {
                                console.log(resp);
                                if (resp.trim() == "success") {
                                    toastr["success"]("Transaction Reconciled!");
                                    setTimeout(function() {
                                        location.reload();
                                    }, 3000);
                                } else if (resp.trim() == 'error') {
                                    toastr["error"]("Sorry!!, an error occured please try again.");
                                    $("#reconcile_" + ref).html('').html('Reconcile <i class="fa fa-refresh"></i>');
                                    $("#reconcile_" + ref).removeAttr('disabled');
                                } else if (resp.trim() == 'caught') {
                                    toastr["error"]("Sorry!!, an error caught.");
                                    $("#reconcile_" + ref).html('').html('Reconcile <i class="fa fa-refresh"></i>');
                                    $("#reconcile_" + ref).removeAttr('disabled');
                                }
                            }
                        });
                        break;

                    default:
                        swal("Got away safely!");
                }
            });
    }
</script>

<script>
    function get_more(e) {
        var pmode = e.value;
        // if (pmode == 1) {
        //     //bank payment
        //     document.getElementById("ttype-1").style = "display: block";
        //     document.getElementById("ttype-3").style = "display: none";
        // } else if (pmode == 2) {
        //     //cash payment
        //     document.getElementById("ttype-3").style = "display: none";
        //     document.getElementById("ttype-1").style = "display: none";
        // } else if (pmode == 3) {
        //     //mpesa payment
        //     document.getElementById("ttype-3").style = "display: block";
        //     document.getElementById("ttype-1").style = "display: none";
        // }
    }
</script>