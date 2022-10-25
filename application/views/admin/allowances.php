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
                                <h3 class="card-title">Form</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form action="<?php echo site_url('submitform/add_allowance'); ?>" method="post">

                                    <div class="row" hidden >
                                        <div class="col-md-12 col-sm-12">
                                            <label for="">Org Name <span class="text text-danger">*</span> </label>
                                            <select name="org_id" class="form-control select2" required>
                                                <?php
                                                foreach ($orgs as $org) {
                                                ?>
                                                    <option value="<?php echo $org->org_id; ?>" <?php if ($org->org_id == 1) echo "selected"; ?>> <?php echo $org->org_name; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 col-sm-12">
                                            <label for="">Allowance Type Name <span class="text text-danger">*</span> </label>
                                            <input type="text" name="allowance_name" class="form-control" required />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 col-sm-12">
                                            <label> Is Taxable </label>
                                            <p>
                                                Yes:<input type="radio" class="flat" name="is_taxable" id="is_taxable" value="1" />
                                                No:<input type="radio" class="flat" name="is_taxable" id="is_taxable" value="0" />
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 col-sm-12">
                                            <label> Active </label>
                                            <p>
                                                <input type="checkbox" class="flat" value="1" name="active">
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12 col-sm-12">
                                            <label for="">Narrative </label>
                                            <textarea name="narrative" id="" class="form-control"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                        <button type="Submit" class="btn btn-primary">Save</button>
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
                                                    <th>Allowance Type Name</th>
                                                    <th>Is Taxable?</th>
                                                    <th>Status </th>
                                                    <th>Time_Stamp </th>
                                                    <th class=" no-link last"><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($allowances as $dt) {
                                                    $c++;
                                                ?>
                                                    <tr class="even pointer">
                                                        <td><?php echo $dt->allowance_name; ?></td>
                                                        <td>
                                                            <?php if ($dt->is_taxable == 1) echo "<span class='badge badge-success'>Yes</span>";
                                                            else echo "<span class='badge badge-danger'>No</span>"; ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($dt->active == 1) echo "Active";
                                                            else echo "Inactive"; ?>
                                                        </td>
                                                        <td><?php echo $dt->time_stamp; ?></td>
                                                        <td class=" last">
                                                            <button class="btn btn-xs btn-rgs" data-toggle="modal" data-target="#myModal<?php echo $dt->allowance_id; ?>"> <span class="fa fa-edit"></span> </button>
                                                            <a href="<?php echo site_url('delete/allowance/' . $dt->allowance_id); ?>" class="btn btn-xs btn-rgd"> <span class="fa fa-trash"></span> </a>
                                                        </td>
                                                    </tr>

                                                    <!-- Modal -->
                                                    <div id="myModal<?php echo $dt->allowance_id; ?>" class="modal fade" role="dialog">
                                                        <div class="modal-dialog">

                                                            <!-- Modal content-->
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
                                                                    <h4 class="modal-title">Details</h4>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form action="<?php echo site_url('submitform/update_allowance/' . $dt->allowance_id); ?>" method="post">

                                                                        <div class="row" hidden>
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label for="">Org Name <span class="text text-danger">*</span> </label>
                                                                                <select name="org_id" class="form-control select2" required>
                                                                                    <?php
                                                                                    foreach ($orgs as $org) {
                                                                                    ?>
                                                                                        <option value="<?php echo $org->org_id; ?>" <?php if ($org->org_id == $dt->org_id) echo "selected"; ?>> <?php echo $org->org_name; ?> </option>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label for="">Allowance Type Name <span class="text text-danger">*</span> </label>
                                                                                <input type="text" name="allowance_name" value="<?php echo $dt->allowance_name; ?>" class="form-control" required />
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label> Is Taxable </label>
                                                                                <p>
                                                                                    Yes:<input type="radio" name="is_taxable" id="is_taxable" value="1" <?php if ($dt->is_taxable == 1) echo "checked"; ?> />
                                                                                    No:<input type="radio" name="is_taxable" id="is_taxable" value="0" <?php if ($dt->is_taxable == 0) echo "checked"; ?> />
                                                                                </p>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label> Active </label>
                                                                                <p>
                                                                                    <input type="checkbox" value="1" <?php if ($dt->active == 1) echo "checked"; ?> name="active">
                                                                                </p>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-md-12 col-sm-12">
                                                                                <label for="">Narrative </label>
                                                                                <textarea name="narrative" id="" class="form-control"><?php echo $dt->narrative; ?></textarea>
                                                                            </div>
                                                                        </div>

                                                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                                                            <button type="Submit" class="btn btn-primary pull-right">Update</button>
                                                                            <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer"></div>
                                                            </div>

                                                        </div>
                                                    </div>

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