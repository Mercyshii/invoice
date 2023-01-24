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

                <?php if ($CI->permissions('stock_view')) : ?>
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
                                                    <th>#Ref</th>
                                                    <th>From Store</th>
                                                    <th>To Store</th>
                                                    <th>Movement Date</th>
                                                    <th>Status</th>
                                                    <th>Initiated By</th>
                                                    <th>Vehicle</th>
                                                    <th>Driver</th>
                                                    <th>Co-driver</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($movements as $dt) {
                                                    $c++;
                                                ?>
                                                    <tr class="even pointer">
                                                        <td> <a href="<?=site_url('stocks/movement_profile/'. $dt->reference)?>" > <?= $dt->reference; ?> </a> </td>
                                                        <td><?= $dt->from_store_name ?></td>
                                                        <td><?= $dt->to_store_name ?></td>
                                                        <td><?= date('d-m-Y', strtotime($dt->movement_date)); ?></td>
                                                        <td><?= $dt->status_name; ?></td>
                                                        <td><?= $dt->firstname.' '.$dt->secondname.' '.$dt->lastname; ?></td>
                                                        <td><?= $dt->registration_number; ?></td>
                                                        <td><?= $dt->driver_name; ?></td>
                                                        <td><?= $dt->salesperson_name; ?></td>
                                                        <td class=" last">
                                                            <div class="dropdown">
                                                                <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                                                                    <span class="caret"></span></button>
                                                                <ul class="dropdown-menu">
                                                                    <!-- <li><a href="" onclick="window.open('<?= site_url('stocks/stock_report/' . $dt->id); ?>','stock','width=1000, height=1000')"><span class="fa fa-print"> Print</span></a></li> -->
                                                                    <li><a href="<?=site_url('stocks/movement_profile/'. $dt->reference)?>"><span class="fa fa-eye"> View</span></a></li>
                                                                    <!-- <li><a href="" data-toggle="modal" data-target="#stockModal<?= $dt->id; ?>"><span class="fa fa-pencil"> Edit</span></a></li> -->
                                                                    <?php if($dt->status_id > 2 && $dt->status_id != 4):?>
                                                                    <li><a href="#" onclick="delete_movement('<?=$dt->reference?>')" ><span class="fa fa-trash"> Delete</span></a></li>
                                                                    <?php endif;?>
                                                                </ul>
                                                            </div>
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
    function delete_movement (e) {
        if (confirm('Ar you sure you want to delete this record?')) {
            $.ajax({
                url: '<?php echo site_url('stocks/delete_movement/'); ?>' + e,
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