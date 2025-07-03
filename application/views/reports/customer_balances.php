<?php $CI = &get_instance(); ?>
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-outline">
                    <div class="card-header border-0 d-flex justify-content-between align-items-center">
                        <h4 class="heading mb-0">Customer Balances</h4>
                        <button class="btn btn-primary btn-sm" onclick="window.open('<?= site_url('reports/customer_balances_print') ?>','_blank')"><i class="fa fa-print"></i> Print</button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead>
                                    <tr>
                                        <th>Client/Company Name</th>
                                        <th>Contact Person</th>
                                        <th>Sales Amount</th>
                                        <th>Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                $total_balance = 0;
                                $total_sales = 0;
                                if (!empty($customer_balances)) {
                                    foreach ($customer_balances as $cb) { 
                                        $total_balance += $cb->balance ?? 0;
                                        $total_sales += $cb->total_sales ?? 0;
                                ?>
                                        <tr>
                                            <td><?= htmlspecialchars($cb->company_name) ?></td>
                                            <td><?= htmlspecialchars($cb->contact_person_name) ?></td>
                                            <td><?= number_format($cb->total_sales ?? 0, 2) ?></td>
                                            <td><?= number_format($cb->balance ?? 0, 2) ?></td>
                                        </tr>
                                <?php } 
                                } else { ?>
                                    <tr><td colspan="4">No customer balances found.</td></tr>
                                <?php } ?>
                                </tbody>
                                <?php if (!empty($customer_balances)) { ?>
                                <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-end">Total</th>
                                        <th><?= number_format($total_sales, 2) ?></th>
                                        <th><?= number_format($total_balance, 2) ?></th>
                                    </tr>
                                </tfoot>
                                <?php } ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
@media print {
    .btn, .card-header .btn { display: none !important; }
    .header, .nav-header { display: none !important; }
}
</style> 