<?php
$CI = &get_instance();
?>
<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
    <!-- row -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <?php
                if (isset($_SESSION['alert'])) {
                    echo $_SESSION['alert'];
                    unset($_SESSION['alert']);
                }
                ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card card-outline">
                    <div class="card-header border-0">
                        <button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
                        <h4 class="heading mb-0"><?= $page ?></h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="<?= site_url('reports/activity_summary') ?>">
                            <div class="row">
                                <div class="col-md-12 text-info">
                                    Filter by date range
                                </div>
                                <div class="col-md-6">
                                    <label> From Date <i class="fa fa-calendar"></i> *</label>
                                    <input type="date" value="<?= $from_date ?>" name="from_date" class="form-control" required />
                                </div>
                                <div class="col-md-6">
                                    <label> To Date <i class="fa fa-calendar"></i> *</label>
                                    <input type="date" value="<?= $to_date ?>" name="to_date" class="form-control" required />
                                </div>
                                <div class="col-md-12">
                                    <br />
                                    <input type="hidden" name="option" value="date" required />
                                    <button type="submit" class="btn btn-sm btn-primary">Filter report <i class="fa fa-filter"></i></button>
                                    <button type="button" onclick="window.open('<?= site_url('reports/activity_summary_print/' . $from_date . '/' . $to_date) ?>','Activity Summary','width=700')" class="btn btn-sm btn-danger">Print report <i class="fa fa-print"></i></button>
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
                                <table class="table table-hover responsive-utilities">
                                    <tbody>
                                        <tr>
                                            <th>Purchase Orders</th>
                                            <td>
                                                Total amount: <?= number_format($pos->total_value) ?>
                                                <br />
                                                <small class="text-danger">Balance: <?= number_format($pos->total_balance) ?></small>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Receipts</th>
                                            <td>
                                                Total amount: <?= number_format($receipts->total_value) ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Invoices</th>
                                            <td>
                                                Total amount: <?= number_format($invoices->total_value) ?>
                                                <br />
                                                <small class="text-danger">Balance: <?= number_format($invoices->total_balance) ?></small>
                                            </td>
                                        </tr>

                                        <tr>
                                            <th>Quotation</th>
                                            <td>
                                                Total amount: <?= number_format($quotations->total_value) ?>
                                            </td>
                                        </tr>

                                        <tr class="headings">
                                            <th colspan="2">Amounts collected per payment mode</th>
                                        </tr>

                                        <?php
                                        $total_payment = 0;
                                        foreach ($payments as $pay) {
                                            $total_payment += $pay->payment_amount;
                                        ?>
                                            <tr>
                                                <td><?= $pay->payment_mode_name ?></td>
                                                <td><?= number_format($pay->payment_amount) ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>

                                        <tr>
                                            <th>Total payments</th>
                                            <td><u><?= number_format($total_payment) ?></u></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div><!-- /.card-body -->
                </div>
            </div>

        </div>

    </div>
</div>
<!--**********************************
            Content body end
        ***********************************-->