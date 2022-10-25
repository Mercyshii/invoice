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
                    <div class="col-md-5 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Form</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form action="<?= site_url('submitform/add_currency'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="">Currency Code <span class="text text-danger">*</span> </label>
                                            <input type="text" name="currency_code" class="form-control" required />
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Currency Name <span class="text text-danger">*</span> </label>
                                            <input type="text" maxlength="100" required name="narrative" id="" class="form-control" />
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Exchange Rate <small><i>(In reference to the default currency)</i></small> <span class="text text-danger">*</span> </label>
                                            <input type="number" step="0.01" min="1" required name="exchange_rate" class="form-control" />
                                        </div>
                                        <div class="col-md-3">
                                            <label> Make Default Currency </label>
                                            <p>
                                                <input type="checkbox" class="flat" value="1" name="active">
                                            </p>
                                        </div>

                                        <div class="col-md-12">
                                            <p class="text-info">
                                                You can only have one active currency at any given time. Marking another as active will automatically disable the rest.
                                                <br />
                                                The <code>exchange rate</code> is always against the <u>active/default</u> currency.
                                            </p>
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
                                                    <th>Currency Code</th>
                                                    <th>Currency Name </th>
                                                    <th>Echange Rate </th>
                                                    <th>Default </th>
                                                    <th class=" no-link last"><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($all_currencies as $sarafu) {
                                                    $c++;
                                                ?>
                                                    <tr class="even pointer">
                                                        <td><?= $sarafu->currency_code; ?></td>
                                                        <td><?= $sarafu->narrative; ?></td>
                                                        <td><?= $sarafu->exchange_rate; ?></td>
                                                        <td class="a-right a-right ">
                                                            <?php
                                                            if ($sarafu->active == 1) echo "<span class='badge badge-success'>Default</span>";
                                                            else echo "<span class='badge badge-danger'>Not Default</span>";
                                                            ?>
                                                        </td>
                                                        <td class=" last">
                                                            <a href="<?= site_url('sys/currency_profile/' . $sarafu->currency_id); ?>" class="btn btn-xs btn-rgp"><span class="fa fa-eye"></span></a>
                                                            <?php if ($sarafu->active != 1) : ?>
                                                                <a href="<?= site_url('delete/currency/' . $sarafu->currency_id); ?>" class="btn btn-xs btn-rgd"><span class="fa fa-trash"></span></a>
                                                            <?php endif; ?>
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