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

                <?php if ($CI->permissions('general_add')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Registration Form</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form action="<?= site_url('submitform/add_vehicle'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="">Registration Number <span class="text text-danger">*</span> </label>
                                            <input type="text" name="registration_number" class="form-control" required />
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Engine Number </label>
                                            <input type="text" name="engine_number" class="form-control" />
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Engine Type </label>
                                            <input type="text" name="engine_type" class="form-control" />
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Number of Seats </label>
                                            <input type="text" name="seats" class="form-control" />
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Transmission Type</label>
                                            <input type="text" name="transmission_type" class="form-control" />
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Narrative</label>
                                            <textarea name="narrative" class="form-control" placeholder="Write here..."></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Active </label>
                                            <input type="checkbox" name="active" value="1" class="form-control" />
                                        </div>
                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                            <button type="Submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
                <?php endif; ?>

                <?php if ($CI->permissions('general_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="example1" class="table table-striped responsive-utilities table-sm">
                                            <thead>
                                                <tr class="headings">
                                                    <th> Registration Number</th>
                                                    <th> Engine Number</th>
                                                    <th> Engine Type</th>
                                                    <th> Seats</th>
                                                    <th> Transmission Type</th>
                                                    <th> Active</th>
                                                    <th> Narrative</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;

                                                foreach ($vehicles as $dt) {
                                                    $c++;
                                                ?>
                                                    <tr>
                                                        <td><?= $dt->registration_number; ?></td>
                                                        <td><?= $dt->engine_number; ?></td>
                                                        <td><?= $dt->engine_type; ?></td>
                                                        <td><?= $dt->seats; ?></td>
                                                        <td><?= $dt->transmission_type; ?></td>
                                                        <td><?= ($dt->active == 1) ? 'Active' : 'Inactive'; ?></td>
                                                        <td><?= $dt->narrative; ?></td>
                                                        <td>
                                                            <button class="btn btn-info btn-xs" data-toggle="modal" data-target="#myModal<?= $dt->id; ?>"> <span class="fa fa-edit"></span> </button>
                                                            <a href="<?= site_url('submitform/delete_vehicle/' . $dt->id); ?>" class="btn btn-xs btn-rgd"><span class="fa fa-trash"></span></a>
                                                        </td>

                                                        <!-- Modal -->
                                                        <div class="modal fade" id="myModal<?= $dt->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title" id="myModalLabel">Edit <?= $dt->registration_number ?></h4>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form action="<?= site_url('submitform/update_vehicle/' . $dt->id); ?>" method="post">
                                                                            <div class="row">
                                                                                <div class="col-md-6">
                                                                                    <label for="">Registration Number <span class="text text-danger">*</span> </label>
                                                                                    <input type="text" name="registration_number" class="form-control" required value="<?= $dt->registration_number ?>" />
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label for="">Engine Number </label>
                                                                                    <input type="text" name="engine_number" class="form-control" value="<?= $dt->engine_number ?>" />
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label for="">Engine Type </label>
                                                                                    <input type="text" name="engine_type" class="form-control" value="<?= $dt->engine_type ?>" />
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label for="">Number of Seats </label>
                                                                                    <input type="text" name="seats" class="form-control" value="<?= $dt->seats ?>" />
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label for="">Transmission Type</label>
                                                                                    <input type="text" name="transmission_type" class="form-control" value="<?= $dt->transmission_type ?>" />
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label for="">Active </label>
                                                                                    <input type="checkbox" name="active" value="1" <?= ($dt->active == 1) ? 'checked' : '' ?> class="form-control" />
                                                                                </div>
                                                                                <div class="col-md-12">
                                                                                    <label for="">Narrative</label>
                                                                                    <textarea name="narrative" class="form-control" placeholder="Write here..."> <?= $dt->narrative ?> </textarea>
                                                                                </div>
                                                                               
                                                                                <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                    <button type="Submit" class="btn btn-primary pull-right">Update</button>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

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



<div class="">
    <div class="page-title">
        <div class="title_left">
            <h3><?= $page; ?></h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
        <div class="col-md-5">
            <?php
            if (isset($_SESSION['alert'])) {
                echo $_SESSION['alert'];
                unset($_SESSION['alert']);
            }
            ?>
        </div>
    </div>

    <div class="row">

        <div class="col-md-5 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Add <?= $page; ?> </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">

                </div>
            </div>
        </div>

        <div class="col-md-7 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2><?= $page; ?> List </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">

                </div>
            </div>
        </div>

        <br />
        <br />
        <br />

    </div>
</div>