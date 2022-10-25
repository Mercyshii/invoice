<?php

// use function PHPSTORM_META\type;

$CI = &get_instance();
?>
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
                <div class="col-md-6 col-sm-12">
                    <div class="card card-outline">
                        <div class="card-body">
                            <form method="post" action="<?= site_url('reports/items_purchase_report') ?>">
                                <div class="row">
                                    <div class="col-md-12 text-info">
                                        Filter by date range
                                    </div>
                                    <div class="col-md-6">
                                        <label> From Date <i class="fa fa-calendar"></i> *</label>
                                        <input type="date" value="<?= $_SESSION['from_date'] ?>" name="from_date" class="form-control" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label> To Date <i class="fa fa-calendar"></i> *</label>
                                        <input type="date" value="<?= $_SESSION['to_date'] ?>" name="to_date" class="form-control" required />
                                    </div>
                                    <div class="col-md-12">
                                        <br />
                                        <input type="hidden" name="option" value="date" required />
                                        <button type="submit" class="btn btn btn-primary">Filter <i class="fa fa-filter"></i></button>
                                        <button type="button" onclick="window.open('<?= site_url('reports/items_purchase_report_print/date') ?>','Sales Summary','width=700')" class="btn btn btn-danger">Print <i class="fa fa-print"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div><!-- /.card-body -->
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="card card-outline">
                        <div class="card-body">
                            <form method="post" action="<?= site_url('reports/items_purchase_report') ?>">
                                <div class="row">
                                    <div class="col-md-12 text-info">
                                        Filter by shift
                                    </div>
                                    <div class="col-md-12">
                                        <label> Select Shift <i class="fa fa-calendar"></i> *</label>
                                        <select class="form-control select2" required name="shift_id">
                                            <option value=""> ~Select shift~ </option>
                                            <?php
                                            $shifts = $this->db->order_by('id desc')->get('work_shifts')->result();
                                            foreach ($shifts as $sh) {
                                            ?>
                                                <option value="<?= $sh->id ?>" <?php if ($sh->id == $_SESSION['shift_id']) echo 'selected'; ?>> <?= date('d-m-Y H:i:sa', strtotime($sh->from_time)) ?> </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <br />
                                        <input type="hidden" name="option" value="shift" required />
                                        <button type="submit" class="btn btn btn-primary">Filter <i class="fa fa-filter"></i></button>
                                        <button type="button" onclick="window.open('<?= site_url('reports/items_purchase_report_print/shift') ?>','Sales Summary','width=700')" class="btn btn btn-danger">Print <i class="fa fa-print"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div><!-- /.card-body -->
                    </div>

                </div>
            </div>

            <div class="row">

                <div class="col-md-8 col-sm-12">
                    <div class="card card-outline card-warning">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table id="example1" class="table table-striped responsive-utilities jambo_table">
                                        <thead>
                                            <tr class="headings">
                                                <th>Name</th>
                                                <th>Item Code</th>
                                                <th>Quantity Sold</th>
                                                <th>Value </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total_purchase = 0;
                                            foreach ($items as $dt) {
                                                $total_purchase += $dt->amount;
                                            ?>
                                                <tr>
                                                    <td><?= $dt->item_name; ?></td>
                                                    <td><?= $dt->barcode; ?></td>
                                                    <td><?= $dt->qty . ' ' . $dt->unit_name; ?></td>
                                                    <td><?= number_format($dt->amount,2); ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="3">Total</th>
                                                <th><?= number_format($total_purchase,2); ?></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div><!-- /.card-body -->
                    </div>
                </div>

                <div class="col-md-4 col-sm-12">
                    <div class="card card-outline card-warning">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <b>Purchase Expenses <i class="fa fa-hand-o-down"></i></b>
                                </div>
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-stripped table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $total_expense = 0;
                                            foreach ($expenses as $ex) {
                                                $total_expense += $ex->total_amount;
                                            ?>
                                                <tr>
                                                    <td><?= $ex->account_name ?></td>
                                                    <td><?= number_format($ex->total_amount, 2) ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Total</th>
                                                <th><?= number_format($total_expense, 2) ?></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>