<?php
$CI = &get_instance();
// $org = $this->db->where('org_id', 1)->get('orgs')->row();
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <!-- <h1 class="m-0 text-dark"><button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa fa-arrow-left" aria-hidden="true"> </i></button>
                       Activation</h1>
                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script> -->
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Activation</li>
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

                <div class="col-md-12 col-sm-12  d-flex justify-content-center align-items-center">
                    <div class="card card-outline card-warning">
                        <div class="card-header">
                            <h3 class="card-title">Activation </h3>
                            <!-- <div class="card-tools">
                                <a href="<?php echo site_url('sys/items'); ?>" class="btn btn-primary btn-xs">Manage Items </a>
                            </div> -->
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           
                                <div class="row">
                                    <form action="<?php echo site_url('Activation/pay'); ?>" method="post" enctype="multipart/form-data">
                                        <div class="row ">
                                            <div class="col-md-12 col-sm-12 col-xs-12 ">
                                                <label for="">Payment Account </label>
                                                <input type="text" name="phone" id="price" class="form-control" required />
                                            </div>
                                            </div>
                                            <div class="row ">
                                            <div class="col-md-12 col-sm-12 col-xs-12 ">
                                                <label for="">Amount <span class="text text-danger">*</span> </label>
                                                <input type="text" name="amount" id="price" value="1000" class="form-control" readonly />
                                            </div>
                                            </div>
                                        <div class="row">
                                            <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                                <button type="Submit" class="btn btn-default btn-lg pull-right" style="border: 2px solid green;">Activate </button>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                           
                        </div><!-- /.card-body -->
                    </div>

                </div>

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->



<script>
    $(document).ready(function() {
        $(document).on("keyup", "#itemname", function() {
            $("#itemname").val($("#itemname").val().replace(/[^a-z0-9\s]/gi, '').replace(/[_\s]/g, ' ').toLowerCase());
        });
    });
</script>
