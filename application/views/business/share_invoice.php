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

  <link rel="stylesheet" href="<?= base_url('assets/plugins/summernote/summernote-bs4.min.css'); ?>">
<!-- include libraries(jQuery, bootstrap) -->
<script type="text/javascript" src="//code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" />
<script type="text/javascript" src="cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- include summernote css/js-->
<link href="summernote-bs5.css" rel="stylesheet">
<script src="summernote-bs5.js"></script>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><a href="<?= site_url('order/add_order') ?>" class="pull-left backbtn" title="Back" ><i class="fa fa-arrow-left" aria-hidden="true"> </i></a>
                      New Invoice</h1>
                  
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?=base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Invoices</li>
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
<?php
$org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
?>
               
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Send Invoice</h3>
                                <div class="card-tools">
                                    <!-- <a href="<?=site_url('business/new_sale'); ?>" class="btn btn-primary btn-xs">New Sale</a> -->
                                   
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                            <div class="row">
                            <form action="<?php echo base_url('business/send_invoice'); ?>" method="POST" >
                            <div class="col-md-12 col-sm-12">
                                <label for="">Subject </label>
                                <input type="hidden" name="invoice_id" class="form-control" value='<?= str_pad($order_id, 4, '0', STR_PAD_LEFT); ?>' readonly />
                                <input type="hidden" name="email" class="form-control" value='<?= $org->email; ?>' readonly />
                                <input type="text" name="subject" class="form-control" value="INVOICE[<?= str_pad($order_id, 4, '0', STR_PAD_LEFT); ?>]- Generated By <?= $org->org_name ?>" />
                            </div>
                            <br/> <br/>  <br/> <br/>
                            <div class="col-md-12 col-sm-12">
                            <label for="">Message </label>
                            <div >
                                <textarea name="body" id="summernote">
                            Dear <b><?= $customer_supplier->firstname . ' ' . $customer_supplier->secondname . ' ' . $customer_supplier->lastname ?>,<br/>
</b>
An invoice has been generated for you from <b><?= $org->org_name ?></b>. Find below the details in brief:-<br/>

Invoice Number : <b><?= str_pad($order_id, 4, '0', STR_PAD_LEFT); ?></b><br/>
Invoice Amount : KES <b><?= number_format($net_amount, 2) ?></b><br/>
Click <a href="" >Here</a> to download the Invoice 
<br/>
<!-- <?php echo base_url('business/sale_invoice/' . $order_id)?> -->
Regards,<br/>
<b><?= $org->org_name ?></b>
</textarea>
                            </div>
                                
                            </div>
                            <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                   <button type="Submit" class="btn btn-primary float-left">Send Invoice</button>
                            </div>
                </form>
                        </div></div>
                        </div>
                    </div>
         

            

                <br />
                <br />
                <br />

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->



<script>
    function void_sale(e) {
        //sales_void
        swal("Are you sure you want to void this sale?", {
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

                        // $("#reconcile_" + ref).html('').html('Wait while processing <i class="fa fa-spinner"></i>');
                        // $("#reconcile_" + ref).attr("disabled", true);

                        $.ajax({
                            url: '<?php echo site_url('business/void_sale'); ?>',
                            type: 'POST',
                            data: {
                                orderid: e,
                            },
                            success: function(resp) {

                                console.log(resp);
                                var obj = JSON.parse(resp);

                                if (obj.resp == "1") {
                                    toastr["success"]("Transaction Voided!");
                                    setTimeout(function() {
                                        location.reload();
                                    }, 3000);
                                } else if (obj.resp == '0') {
                                    toastr["error"]("Sorry!!, an error occured please try again.");
                                    // $("#reconcile_" + ref).html('').html('Reconcile <i class="fa fa-refresh"></i>');
                                    // $("#reconcile_" + ref).removeAttr('disabled');
                                } else if (obj.resp == '2') {
                                    toastr["error"]("Sorry!!, an error caught.");
                                    // $("#reconcile_" + ref).html('').html('Reconcile <i class="fa fa-refresh"></i>');
                                    // $("#reconcile_" + ref).removeAttr('disabled');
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

<script type="text/javascript">
    $(document).ready(function() {

        $('#data_table').DataTable({
            "pageLength": 10, //specify the number of rows to be displayed
            "responsive": true,
            "autoWidth": false,
            "order": [3, 'desc'],
            "ajax": {
                url: "<?php echo site_url("business/all_sales") ?>",
                type: 'GET'
            },
            "buttons": ["csv", "excel", "pdf"]
        }).buttons().container().appendTo(' .col-md-6:eq(1)');
    });
</script>

<script src="<?= base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>

<!-- Bootstrap 4 -->

<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<!-- DataTables  & Plugins -->
<script src="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/dist/js/adminlte.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/summernote/summernote-bs4.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/jszip/jszip.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/pdfmake/pdfmake.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/pdfmake/vfs_fonts.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.html5.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.print.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.colVis.min.js'); ?>"></script>
<script>
  $(function () {
    // Summernote
    $('#summernote').summernote()

    // CodeMirror
    CodeMirror.fromTextArea(document.getElementById("codeMirrorDemo"), {
      mode: "htmlmixed",
      theme: "monokai"
    });
  })
</script>