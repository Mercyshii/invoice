<?php
$CI = &get_instance();
?>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css'); ?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css'); ?>">
  <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css'); ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css'); ?>">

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

                <?php if ($CI->permissions('sale_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Invoices</h3>
                                <div class="card-tools">
                                    <!-- <a href="<?=site_url('business/new_sale'); ?>" class="btn btn-primary btn-xs">New Sale</a> -->
                                   
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                            
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                 
                                        <table id="data_table" class="table table-striped jambo_table example1 data">
                                            <thead>
                                                <tr class="headings">
                                                    <th>Invoice #</th>
                                                    <th>Client</th>
                                                    <th>Total</th>
                                                    <th>Pending Amount</th>
                                                    <th>Invoice Date</th>
                                                  
                                                    <th>Date Due</th>
                                                   <th>Status</th>
                                                 
                                                    <th class=" no-link last"><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody id="orders">
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
         

                <?php endif; ?>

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



<script src="<?= base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<!-- DataTables  & Plugins -->
<script src="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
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
<!-- AdminLTE App -->

<script type="text/javascript">
    $(document).ready(function() {

        $('#data_table').DataTable({
            
            "pageLength": 10, //specify the number of rows to be displayed
            //"responsive": true,
            "autoWidth": false,
            "order": [3, 'desc'],
         
            "buttons": ["csv", "excel", "pdf"],
            "ajax": {
                "url": "<?php echo site_url("business/all_sales") ?>",
                type: 'GET'
            },
            
        }).buttons().container().appendTo('.col-md-6:eq(0)');
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
      //datatables
      var table = $('#example2').DataTable({

        /* FOR EXPORT BUTTONS START*/
        dom: '<"row margin-bottom-12"<"col-sm-12"<"pull-left"l><"pull-right"fr><"pull-right margin-left-10 "B>>>tip',
        /* dom:'<"row"<"col-sm-12"<"pull-left"B><"pull-right">>> <"row margin-bottom-12"<"col-sm-12"<"pull-left"l><"pull-right"fr>>>tip',*/
        buttons: {
          buttons: [{
              className: 'btn bg-red color-palette btn-flat hidden delete_btn pull-left',
              text: 'Delete',
              action: function(e, dt, node, config) {
                multi_delete();
              }
            },
            {
              extend: 'copy',
              className: 'btn bg-teal color-palette btn-flat',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
              }
            },
            {
              extend: 'excel',
              className: 'btn bg-teal color-palette btn-flat',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
              }
            },
            {
              extend: 'pdf',
              className: 'btn bg-teal color-palette btn-flat',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
              }
            },
            {
              extend: 'print',
              className: 'btn bg-teal color-palette btn-flat',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
              }
            },
            {
              extend: 'csv',
              className: 'btn bg-teal color-palette btn-flat',
              exportOptions: {
                columns: [1, 2, 3, 4, 5, 6, 7, 8, 9]
              }
            },
            {
              extend: 'colvis',
              className: 'btn bg-teal color-palette btn-flat',
              text: 'Columns'
            },

          ]
        },
        /* FOR EXPORT BUTTONS END */

        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.
        "responsive": true,
        language: {
          processing: '<div class="text-primary bg-primary" style="position: relative;z-index:100;overflow: visible;">Processing...</div>'
        },
        // Load data for the table's content from an Ajax source
        "ajax": {
            "ajax": {
                "url": "<?php echo site_url("business/all_sales") ?>",
          "type": "POST",

          complete: function(data) {
            $('.column_checkbox').iCheck({
              checkboxClass: 'icheckbox_square-orange',
              /*uncheckedClass: 'bg-white',*/
              radioClass: 'iradio_square-orange',
              increaseArea: '10%' // optional
            });
            call_code();
            //$(".delete_btn").hide();
          },

        },

        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [0, 9], //first column / numbering column
            "orderable": false, //set not orderable
          },
          {
            "targets": [0],
            "className": "text-center",
          },

        ],
      });
      new $.fn.dataTable.FixedHeader(table);
    });
  </script>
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