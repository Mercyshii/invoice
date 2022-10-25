<?php
$CI = &get_instance();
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
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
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

                <?php if ($CI->permissions('waste_add')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Form</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form class="" method="post" action="<?=site_url('stocks/add_waste')?>">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="text-info">
                                                <i class="fa fa-info-circle"></i> Recording waste items in this section will reduce the items/products stock balance.
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <label>Store/Shop <i class="text text-danger">*</i></label>
                                            <select class="select2 form-control" name="org_id" id="org_id3" onchange="get_items2()" required>
                                                <option value="">~Select store/shop~</option>
                                                <?php
                                                foreach ($all_orgs as $org) {
                                                    if($org->org_id == 1) continue;
                                                ?>
                                                    <option value="<?= $org->org_id ?>"> <?= $org->org_name ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label>Item <i class="text text-danger">*</i></label>
                                            <select class="select2 form-control" name="item_id" id="org_items3" required>
                                                <option value="">~Select item~</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label>Date <i class="text text-danger">*</i></label>
                                            <input type="date" class="form-control" name="waste_date" value="<?=date('Y-m-d')?>" required />
                                        </div>
                                        <div class="col-md-4">
                                            <label>Wasted Quantity <i class="text text-danger">*</i></label>
                                            <input type="number" step="0.01" class="form-control" name="qty" required />
                                        </div>
                                        <div class="col-md-4">
                                            <label>Narrative <i class="text text-danger">*</i></label>
                                            <textarea class="form-control" name="narrative" placeholder="Write here..."></textarea>
                                        </div>

                                        <div class="col-md-12 mt-2">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>

                                    </div>
                                </form>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
                <?php endif; ?>

                <?php if ($CI->permissions('waste_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">List</h3>
                                <div class="card-tools">
                                    <!-- <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button> -->
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="example1" class="table table-striped table-bordered table-hover table-sm responsive-utilities">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Store/Shop</th>
                                                    <th>Item Name</th>
                                                    <th>Item Code</th>
                                                    <th>Created By</th>
                                                    <th>Date</th>
                                                    <th>Narrative</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($wastes as $dt) {
                                                    $c++;
                                                ?>
                                                    <tr class="even pointer">
                                                        <td><?= $c ?></td>
                                                        <td><?= $dt->org_name ?></td>
                                                        <td><?= $dt->item_name ?></td>
                                                        <td><?= $dt->barcode ?></td>
                                                        <td><?= $dt->firstname . ' ' . $dt->secondname . ' ' . $dt->lastname; ?></td>
                                                        <td><?= date('d-m-Y', strtotime($dt->waste_date)); ?></td>
                                                        <td><?= $dt->narrative ?></td>
                                                        <td>
                                                        <?php if ($CI->permissions('waste_delete')) : ?>
                                                            <button type="button" onclick="delete_waste(<?=$dt->id?>)" class="btn btn-xs btn-rgd">Delete <i class="fa fa-trash"></i> </button>
                                                            <?php endif;?>
                                                        </td>
                                                    </tr>

                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
                <?php endif; ?>

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->


<script>
    function delete_waste (e) {
        if (confirm('Ar you sure you want to delete this record?')) {
            $.ajax({
                url: '<?php echo site_url('stocks/delete_waste/'); ?>' + e,
                // type: 'POST',
                cache: false,
                success: function(html) {

                    success_sound();

                    swal({
                        icon: 'success',
                        title: 'Success',
                        text: 'Record Deleted'
                    });

                    setTimeout(function() {
                        window.location.reload(true);
                    }, 2000);
                }
            });
        } else {
            return;
        }
    }
</script>
