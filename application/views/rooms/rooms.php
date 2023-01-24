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
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active"><?=$page; ?></li>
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
                    <div class="col-md-5 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Register Room</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form action="<?php echo site_url('rooms/add_room'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="">Type name <span class="text text-danger">*</span> </label>
                                            <select class="form-control select2" name="room_type_id" required>
                                                <option value="">Select room type</option>
                                                <?php
                                                foreach ($room_types as $rt) {
                                                ?>
                                                    <option value="<?php echo $rt->room_type_id; ?>"> <?php echo $rt->room_type_name; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Room name <span class="text text-danger">*</span> </label>
                                            <input type="text" name="room_name" class="form-control" required />
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Room rate <span class="text text-danger">*</span> <small>(per night)</small> </label>
                                            <input type="number" name="room_rate" class="form-control" required />
                                        </div>
                                        <div class="col-md-3">
                                            <label> Active </label>
                                            <p>
                                                <input type="checkbox" class="flat" value="1" name="active">
                                            </p>
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Narrative </label>
                                            <textarea name="narrative" id="" class="form-control"></textarea>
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
                    <div class="col-md-7 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">List</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="example" class="table table-striped responsive-utilities jambo_table">
                                            <thead>
                                                <tr class="headings">
                                                    <th>Room Name</th>
                                                    <th>Room Type</th>
                                                    <th>Rate</th>
                                                    <th>Narrative </th>
                                                    <th>Active </th>
                                                    <th class=" no-link last"><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($rooms as $dt) {
                                                    $c++;
                                                ?>
                                                    <tr class="even pointer">
                                                        <td><?php echo $dt->room_name; ?></td>
                                                        <td><?php echo $dt->room_type_name; ?></td>
                                                        <td><?php echo $dt->room_rate; ?></td>
                                                        <td><?php echo $dt->narrative; ?></td>
                                                        <td class="a-right a-right ">
                                                            <?php
                                                            if ($dt->active == 1) echo '<a href="' . site_url('rooms/deactivate_room/' . $dt->room_id) . '" class="btn btn-xs btn-success">Active</a>';
                                                            else echo '<a href="' . site_url('rooms/activate_room/' . $dt->room_id) . '" class="btn btn-xs btn-warning">Inactive</a>';
                                                            ?>
                                                        </td>
                                                        <td class=" last">
                                                            <button class="btn btn-info btn-xs" data-toggle="modal" data-target="#myModal<?php echo $dt->room_id; ?>"> <span class="fa fa-pencil"></span> </button>
                                                            <a href="<?php echo site_url('rooms/delete_room/' . $dt->room_id); ?>" class="btn btn-xs btn-danger"><span class="fa fa-close"></span></a>
                                                        </td>

                                                        <!-- Modal -->
                                                        <div class="modal fade" id="myModal<?php echo $dt->room_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
                                                                        <h4 class="modal-title" id="myModalLabel">Details</h4>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form action="<?php echo site_url('rooms/update_room/' . $dt->room_id); ?>" method="post">
                                                                            <div class="row">
                                                                                <div class="col-md-12">
                                                                                    <label for="">Type name <span class="text text-danger">*</span> </label>
                                                                                    <select class="form-control select2" name="room_type_id" required style="width: 100%;">
                                                                                        <option value="">Select room type</option>
                                                                                        <?php
                                                                                        foreach ($room_types as $rt) {
                                                                                        ?>
                                                                                            <option value="<?php echo $rt->room_type_id; ?>" <?php if ($rt->room_type_id == $dt->room_type_id) echo "selected"; ?>> <?php echo $rt->room_type_name; ?> </option>
                                                                                        <?php
                                                                                        }
                                                                                        ?>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="col-md-12">
                                                                                    <label for="">Room Name <span class="text text-danger">*</span> </label>
                                                                                    <input type="text" name="room_name" class="form-control" value="<?php echo $dt->room_name; ?>" required />
                                                                                </div>
                                                                                <div class="col-md-12">
                                                                                    <label for="">Room rate <span class="text text-danger">*</span> <small>(per night)</small> </label>
                                                                                    <input type="number" name="room_rate" class="form-control" value="<?php echo $dt->room_rate; ?>" required />
                                                                                </div>
                                                                                <div class="col-md-3">
                                                                                    <label> Active </label>
                                                                                    <p>
                                                                                        <input type="checkbox" class="" value="1" name="active" <?php if ($dt->active == 1) echo "checked"; ?>>
                                                                                    </p>
                                                                                </div>
                                                                                <div class="col-md-12">
                                                                                    <label for="">Narrative </label>
                                                                                    <textarea name="narrative" id="" class="form-control"><?php echo $dt->narrative; ?></textarea>
                                                                                </div>
                                                                                <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                    <button type="Submit" class="btn btn-primary">Update</button>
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


            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->
