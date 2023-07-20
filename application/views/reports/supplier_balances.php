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
                        <button type="button" onclick="window.open('<?= site_url('reports/supplier_balances_print') ?>','Supplier Balances','width=1200')" class="btn btn-sm btn-danger float-end">Print report <i class="fa fa-print"></i></button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <span class="">As at <?= date('d M Y, H:i:s') ?></span>
                            <div class="col-md-12 table-responsive">
                                <table class="table table-striped table-sm">
                                    <tbody>
                                        <tr class="headings">
                                            <th>No.</th>
                                            <th>COMPANY</th>
                                            <th>CONTACT PERSON</th>
                                            <th>PURCHASE VALUE</th>
                                            <th>BALANCES</th>
                                        </tr>

                                        <?php
                                        $x = 0;
                                        foreach ($balances as $dt) {
                                        ?>
                                            <tr>
                                                <td><?= ++$x ?>.</td>
                                                <td><?= $dt->company_name_name ?></td>
                                                <td><?= $dt->contact_person_name ?></td>
                                                <td><?= $dt->total_value ?></td>
                                                <td><?= $dt->total_balance ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>

                                    </tbody>
                                </table>
                            </div>  
                            <div class="col-12">
                                <?php
                                    if($x == 0) {
                                        echo '<p class="text-danger" style="text-align: center;">No data available</p>';
                                    }
                                ?>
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