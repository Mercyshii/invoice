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
                                <form action="<?php echo site_url('documents/add_type'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="">Document Type Name <span class="text text-danger">*</span> </label>
                                            <input type="text" name="document_type_name" class="form-control" required />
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
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="example1" class="table table-striped responsive-utilities table-sm">
                                            <thead>
                                                <tr class="headings">
                                                    <th>Doc. Type Name</th>
                                                    <th>Narrative </th>
                                                    <th class=" no-link last"><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($types as $dt) {
                                                    $c++;
                                                ?>
                                                    <tr class="even pointer">
                                                        <td><?php echo $dt->document_type_name; ?></td>
                                                        <td><?php echo $dt->narrative; ?></td>
                                                        <td>
                                                            <a href="#" data-toggle="modal" data-target="#editModal<?= $dt->id ?>" class="btn btn-xs btn-primary"><span class="fa fa-edit"></span></a>
                                                            <a href="<?php echo site_url('documents/delete_type/' . $dt->id); ?>" class="btn btn-xs btn-danger"><span class="fa fa-trash"></span></a>
                                                        </td>
                                                    </tr>

                                                    <!-- The Modal -->
                                                    <div class="modal" id="editModal<?= $dt->id ?>"">
                                                        <div class=" modal-dialog">
                                                        <div class="modal-content">

                                                            <!-- Modal Header -->
                                                            <div class="modal-header">
                                                                <h4 class="modal-title">Edit Document Type</h4>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <!-- Modal body -->
                                                            <div class="modal-body">
                                                                <form action="<?php echo site_url('documents/edit_type'); ?>" method="post">
                                                                    <input type="hidden" readonly name="id" value="<?= $dt->id ?>" required />
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <label for="">Document Type Name <span class="text text-danger">*</span> </label>
                                                                            <input type="text" name="document_type_name" class="form-control" required value="<?=$dt->document_type_name?>" />
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <label for="">Narrative </label>
                                                                            <textarea name="narrative" id="" class="form-control"> <?=$dt->narrative?> </textarea>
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