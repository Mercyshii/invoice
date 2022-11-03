<?php
$CI = &get_instance();
$org = $this->db->where('org_id', 1)->get('orgs')->row();
?>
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
                            <h3 class="card-title">Products | Add item </h3>
                            <div class="card-tools">
                                <a href="<?php echo site_url('sys/items'); ?>" class="btn btn-primary btn-xs">Manage Items </a>
                                  </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <?php if ($CI->permissions('item_add')) : ?>
                                <div class="row">
                                    <form action="<?php echo site_url('submitform/add_item'); ?>" method="post" enctype="multipart/form-data">
                                        <div class="row">

                                            <div class="col-md-6 col-sm-12 col-xs-12" hidden >
                                                <label for="">Default Organization/ Store <span class="text text-danger">*</span> </label>
                                                <select name="org_id" class="select2 form-control" required tabindex="-1">
                                                    <option value="">Select store</option>
                                                    <?php
                                                    foreach ($all_stores as $store) {
                                                        if ($store->org_id != 1) continue;
                                                    ?>
                                                        <option value="<?php echo $store->org_id; ?>" <?php if ($store->org_id == $_SESSION['orgid']) echo 'selected'; ?>> <?php echo $store->org_name; ?> </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>

 <div class="col-md-6 col-sm-12 col-xs-12">
                                                <label for="">Product Name <span class="text text-danger">*</span> </label>
                                                <input type="text" name="itemname" id="itemname" class="form-control" required />
                                            </div>
                                            <div class="col-md-6 col-sm-12 col-xs-12">
                                                <label for="">Tax Type <span class="text text-danger">*</span> </label>
                                                <select name="tax_type_id" class="select2 form-control" required tabindex="-1">
                                                    <option value="">Select tax type</option>
                                                    <?php
                                                    foreach ($all_tax_types as $tax) {
                                                    ?>
                                                        <option value="<?php echo $tax->tax_type_id; ?>"   <?php if($tax->tax_type_id == 2) echo 'selected';?>   > <?php echo $tax->tax_type_name; ?> </option>
                                                    <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                <label for="">Price <span class="text text-danger">*</span> </label>
                                                <input type="text" name="price" id="price" class="form-control" required />
                                            </div>

                                           


                                            

                                            <script>
                                                $(".bInput").keypress(function(event) {
                                                    if (event.which == '10' || event.which == '13') {
                                                        event.preventDefault();
                                                    }
                                                });
                                            </script>

                                           
                                            

                                          

                                           

                                            

                                        </div>

                                     

                                        <hr>


                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="">Narrative</label>
                                                <textarea name="narrative" class="form-control" placeholder="Short item description..."></textarea>
                                            </div>

                                            <div class="col-md-3 col-sm-4 col-xs-6">
                                                <label> Active </label>
                                                <p>
                                                    <input type="checkbox" class="flat" value="1" checked name="active">
                                                </p>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                                <button type="Submit" class="btn btn-default btn-lg pull-right" style="border: 2px solid green;">Save <span class="fa fa-save"></span></button>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            <?php endif; ?>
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
