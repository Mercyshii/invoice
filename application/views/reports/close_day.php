<?php
$CI = &get_instance();
?>

<style>
    .headings {
        border-bottom: 2px dotted;
    }
</style>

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
                            <form method="post" action="<?= site_url('reports/close_day') ?>">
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
                                        <button type="button" onclick="window.open('<?= site_url('reports/close_day_print') ?>','Sales Summary','width=700')" class="btn btn btn-danger">Print <i class="fa fa-print"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div><!-- /.card-body -->
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="card card-outline">
                        <div class="card-body">
                            <form method="post" action="<?= site_url('reports/close_day') ?>">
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
                                        <button type="button" onclick="window.open('<?= site_url('reports/close_day_print') ?>','Sales Summary','width=700')" class="btn btn btn-danger">Print <i class="fa fa-print"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div><!-- /.card-body -->
                    </div>

                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="card card-outline">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-sm table-hover responsive-utilities">
                                        <tbody>
                                            <tr class="headings">
                                                <th colspan="2">Sales</th>
                                            </tr>
                                            <tr>
                                                <td>Sales Total</td>
                                                <td><?= number_format($sales->net_amount, 2) ?></td>
                                            </tr>

                                            <tr class="headings">
                                                <th colspan="2">Incomes</th>
                                            </tr>
                                            <?php
                                            $ttIncome = 0;
                                            foreach ($incomes as $in) {
                                                $ttIncome += $in->voucher_amount;
                                            ?>
                                                <tr>
                                                    <td><?= $in->account_name ?></td>
                                                    <td><?= number_format($in->voucher_amount, 2) ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                            <tr>
                                                <td>Total</td>
                                                <td><u><?= number_format($ttIncome, 2) ?></u></td>
                                            </tr>

                                            <tr class="headings">
                                                <th colspan="2">General Information</th>
                                            </tr>
                                            <tr>
                                                <td>Discounts</td>
                                                <td><?= number_format($sales->discount, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Voided</td>
                                                <td><?= number_format($voided->net_amount, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Paid</td>
                                                <td><?= number_format($sales->paid_amount, 2) ?></td>
                                            </tr>
                                            <tr>
                                                <td>Balance</td>
                                                <td><?= number_format($sales->paying_balance, 2) ?></td>
                                            </tr>

                                            <tr class="headings">
                                                <th colspan="2">User Sales</th>
                                            </tr>
                                            <?php
                                            foreach ($staff_sales as $st) {
                                            ?>
                                                <tr>
                                                    <td><?= $st->firstname . ' ' . $st->secondname . ' ' . $st->lastname ?></td>
                                                    <td><?= number_format($st->paid_amount, 2) ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>

                                            <tr class="headings">
                                                <th colspan="2">Items Sales</th>
                                            </tr>
                                            <?php
                                            $ttSaleItems = 0;
                                            foreach ($items as $item) {
                                                $ttSaleItems += $item->amount;
                                            ?>
                                                <tr>
                                                    <td><?= $item->cat_name ?></td>
                                                    <td><?= number_format($item->amount, 2) ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                            <tr>
                                                <td>Total</td>
                                                <td><?= number_format($ttSaleItems, 2) ?></td>
                                            </tr>

                                            <tr class="headings">
                                                <th colspan="2">Expenses</th>
                                            </tr>
                                            <?php
                                            $ttExpenses = 0;
                                            foreach ($expenses as $ex) {
                                                $ttExpenses += $ex->voucher_amount;
                                            ?>
                                                <tr>
                                                    <td><?= $ex->account_name ?></td>
                                                    <td><?= number_format($ex->voucher_amount, 2) ?></td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                            <tr>
                                                <td>Total</td>
                                                <td><?= number_format($ttExpenses, 2) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div><!-- /.card-body -->
                    </div>
                </div>

            </div>
            <!--/. container-fluid -->
    </section>
    <!-- /.content -->
</div>