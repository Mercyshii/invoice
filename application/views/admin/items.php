<?php
$CI = &get_instance();
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <!-- <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><button class="pull-left backbtn" title="Back" onclick="goBack()" style="border:1px solid #F56617;"><i class="fa fa-arrow-left" aria-hidden="true" style="color:#F56617"> </i></button>
                    Products</h1>
                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </div>/.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Products</li>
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

                <div class="col-md-12 col-sm-12">
                    <div class="card card-outline card-warning">
                        <div class="card-header">
                            <h3 class="card-title">Products</h3>
                            <div class="card-tools">
                                <a href="<?php echo site_url('sys/add_item'); ?>" class="btn btn-primary btn-xs">Add Item</a>

                                <a href="<?php echo site_url('SysCsvs/items'); ?>" class="btn btn-primary btn-xs" style="border:1px solid #F56617; background:#F56617">Export Csv</a>
  
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <?php if ($CI->permissions('item_view')) : ?>
                        <div class="card-body">
                            <div class="row">
                                <div class="table-responsive">
                                    <table id="itemtable" class="table">
                                        <thead>
                                            <tr class="headings">
                                               <th>#</th> 
                                                    <th>Name</th>
                                                    <th>Price</th>
                                                    <th>Tax Type</th>
                                                <th >Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div><!-- /.card-body -->
                        <?php endif;?>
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


<script type="text/javascript">
    $(document).ready(function() {

        $('#itemtable').DataTable({
            "pageLength": 10, //specify the number of rows to be displayed
            // "responsive": true,
            language: {
                processing: '<div class="text-primary bg-primary" style="position: relative;z-index:100;overflow: visible;">Processing...</div>'
            },
            "ajax": {
                url: "<?php echo site_url("sys/all_items") ?>",
                type: 'GET'
            },
        });
    });
</script>