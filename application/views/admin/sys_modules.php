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

                <?php if ($CI->permissions('general_view')) : ?>
                    <div class="col-md-7 col-sm-12">
                        <div class="card card-outline card-warning">
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="" class="table table-striped responsive-utilities jambo_table">
                                            <thead>
                                                <tr class="headings">
                                                    <th>No.</th>
                                                    <th>Module Name</th>
                                                    <th>Narrative </th>
                                                    <th>Status </th>
                                                    <th class=" no-link last"><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($modules as $dt) {
                                                    $c++;
                                                ?>
                                                    <tr>
                                                        <td><?= $c; ?></td>
                                                        <td><?= ucwords($dt->mod_name); ?></td>
                                                        <td><?= $dt->narrative; ?></td>
                                                        <td>
                                                            <?php
                                                            if ($dt->active == 1) echo "<span class='badge badge-success' >Enabled</span>";
                                                            else echo "<span class='badge badge-danger' >Disabled</span>";
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            if ($dt->active == 1) echo '<a href="'.site_url('submitform/module_action/0/'.$dt->id).'" class="text-danger" title="Do you want to DISABLE?" >Disable <i class="fa fa-minus-circle"></i></a>';
                                                            else echo  '<a href="'.site_url('submitform/module_action/1/'.$dt->id).'" class="text-primary" title="Do want to ENABLE?" >Enable <i class="fa fa-check-circle-o"></i></a>';
                                                            ?>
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
            <h3>
                Categories
            </h3>
        </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">

        <div class="col-md-12">
            <div class="col-md-12">
                <?php
                if (isset($_SESSION['alert'])) {
                    echo $_SESSION['alert'];
                    unset($_SESSION['alert']);
                }
                ?>
            </div>
        </div>

        <div class="col-md-5 col-sm-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Register Categories </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">

                </div>
            </div>
        </div>

        <div class="col-md-7 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Registered Categories </h2>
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