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
                        <button type="button" onclick="window.open('<?= site_url('reports/stock_balances_print/') ?>','Stock Balances','width=800')" class="btn btn-sm btn-danger float-end">Print report <i class="fa fa-print"></i></button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <span class="">As at <?= date('d M Y, H:i:s') ?></span>
                            <div class="col-md-12 table-responsive">
                                <table class="display table table-striped table-sm">
                                    <tbody>
                                        <tr class="headings">
                                            <th>No.</th>
                                            <th>PRODUCT NAME</th>
                                            <th>BARCODE</th>
                                            <th>PRICE</th>
                                            <th>UNITS</th>
                                            <th>QTY</th>
                                        </tr>

                                        <?php
                                        $x = 0;
                                        foreach ($items as $dt) {
                                        ?>
                                            <tr>
                                                <td><?= ++$x ?>.</td>
                                                <td><?= $dt->item_name ?></td>
                                                <td><?= $dt->barcode ?></td>
                                                <td><?= $dt->selling_price ?></td>
                                                <td><?= $dt->unit_name ?></td>
                                                <td><?= $dt->available_qty ?></td>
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

        </div>

    </div>
</div>
<!--**********************************
            Content body end
        ***********************************-->