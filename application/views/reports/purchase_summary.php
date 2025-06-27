<?php
$CI = &get_instance();
$this->data['sales'] = $this->db->select("sum(a.total_amount) as total_amount, sum(a.qty) as total_qty, b.order_date, a.item_name")
    ->from('order_items as a')
    ->join('orders as b', 'a.order_id = b.order_id')
    ->where("a.transaction_type_id IN (2,9) AND a.org_id = '$_SESSION[orgid]'")
    ->where("b.order_date BETWEEN '$from_date' AND '$to_date'")
    ->group_by('a.item_name')
    ->order_by('a.item_name asc')
    ->get()->result();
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
                        <form method="post" action="<?= site_url('reports/purchase_summary') ?>">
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
                                    <button type="button" onclick="window.open('<?= site_url('reports/purchase_summary_print/' . $from_date . '/' . $to_date) ?>','Purchase Summary','width=500')" class="btn btn-sm btn-danger">Print report <i class="fa fa-print"></i></button>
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
                                        <tr class="headings">
                                            <th>No.</th>
                                            <th>ITEM NAME</th>
                                            <!-- <th>BARCODE</th> -->
                                            <th>QTY</th>
                                            <th>AMOUNT</th>
                                        </tr>

                                        <?php
                                        $total_sales = $x = 0;
                                        foreach ($sales as $dt) {
                                            $total_sales += $dt->total_amount;
                                        ?>
                                            <tr>
                                                <td><?= ++$x ?>.</td>
                                                <td><?= $dt->item_name ?></td>
                                                <!-- <td><?= isset($dt->barcode) ? $dt->barcode : '' ?></td> -->
                                                <td><?= $dt->total_qty ?></td>
                                                <td><?= number_format($dt->total_amount) ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>

                                        <tr>
                                            <td></td>
                                            <th colspan="2">Total sales</th>
                                            <td><u><?= number_format($total_sales) ?></u></td>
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