<?php
$CI = &get_instance();


$from_store = $to_store = $salesperson = $driver = $registration_number = $movement_date = $created_by = $status_id = $status_name = $reference = $narrative = null;
$received_by = null;
$itemids = array();
foreach ($movement as $dt) {
    $from_store = $dt->from_store_name;
    $to_store = $dt->to_store_name;
    $salesperson = $dt->salesperson_name;
    $driver = $dt->driver_name;
    $registration_number = $dt->registration_number;
    $movement_date = $dt->movement_date;
    $created_by = $dt->firstname . ' ' . $dt->secondname . ' ' . $dt->lastname;
    $status_name = $dt->status_name;
    $status_id = $dt->status_id;
    $reference = $dt->reference;
    $narrative = $dt->narrative;

    if ($dt->received_by != null) {
        $received_by = $this->db->select('firstname, secondname, lastname')
            ->from('entitys')
            ->where('entity_id', $dt->received_by)
            ->get()->row();
        $received_by = $received_by->firstname . ' ' . $received_by->secondname . ' ' . $received_by->lastname;
    }
}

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

                <div class="col-md-12 col-sm-12">
                    <div class="card card-outline card-warning">
                        <!-- /.card-header -->
                        <div class="card-body">

                            <form method="post" action="<?= site_url('stocks/receive_transfer'); ?>">
                                <input type="hidden" name="reference" value="<?= $reference ?>" />

                                <div class="row">
                                    <div class="col-md-2"><b>Ref: #</b><?= $reference ?></div>
                                    <div class="col-md-2"><b>Vehicle Reg. #</b><?= $registration_number ?></div>
                                    <div class="col-md-2"><b>Movement Date:</b> <?= date('d-m-Y', strtotime($movement_date)) ?></div>
                                    <div class="col-md-2"><b>From store:</b> <?= $from_store ?></div>
                                    <div class="col-md-2"><b>To store:</b> <?= $to_store ?></div>
                                    <div class="col-md-2"><b>Status:</b> <?= ($status_id == 4) ? '<span class="badge badge-danger">'.$status_name.'</span>' : $status_name; ?></div>
                                    <div class="col-md-2"><b>Driver:</b> <?= $driver ?></div>
                                    <div class="col-md-2"><b>Co-Driver:</b> <?= $salesperson ?></div>
                                    <div class="col-md-2"><b>Initiator:</b> <?= $created_by ?></div>
                                    <div class="col-md-2"><b>Received By:</b> <?= $received_by ?></div>
                                    <div class="col-md-4"><b>Narrative:</b> <?= $narrative ?></div>
                                </div>

                                <hr />

                                <div class="row">
                                    <div class="col-md-12">
                                        <p class="text text info">Items List
                                        <p>
                                    </div>
                                    <div class="col-md-12 table-responsive">
                                        <table id="order_table" class="table table-stripped table-bordered table-sm table-hover">
                                            <thead class="">
                                                <tr id="row1">
                                                    <th style="min-width: 150px">Item Name</th>
                                                    <th style="min-width: 70px">Unit Qty</th>
                                                    <th style="min-width: 70px">Recieved Unit Qty</th>
                                                    <th style="min-width: 70px">Unit/Pieces Count(total number)</th>
                                                    <th style="min-width: 70px">Received Unit/Pieces Count</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                foreach ($movement as $dt) {
                                                ?>
                                                    <tr id="row2">
                                                        <td> <?= $dt->item_name ?> </td>
                                                        <td> <?= $dt->unit_qty ?> </td>
                                                        <td>
                                                            <?php if ($dt->status_id != 1) { ?>
                                                                <input type="hidden" readonly name="item_id[]" value="<?= $dt->item_id ?>" required />
                                                                <input type="number" step="0.01" min="1" name="received_unit_qty[]" required />
                                                            <?php
                                                            } else {
                                                                echo $dt->unit_qty_received;
                                                                $diff = $dt->unit_qty - $dt->unit_qty_received;
                                                                if ($dt->unit_qty > $dt->unit_qty_received) {
                                                                    echo ' <small class="text-danger">(' . $diff . ')</small>';
                                                                } else {
                                                                    echo ' <small class="text-success">(' . $diff . '<i class="fa fa-check"></i>)</small>';
                                                                }
                                                            }
                                                            ?>
                                                        </td>
                                                        <td><?= $dt->pieces_qty ?></td>
                                                        <td>
                                                            <?php if ($dt->status_id != 1) { ?>
                                                                <input type="number" step="0.01" min="1" name="received_pieces_qty[]" required />
                                                            <?php
                                                            } else {
                                                                echo $dt->pieces_qty_received;
                                                                $diff = $dt->pieces_qty - $dt->pieces_qty_received;
                                                                if ($dt->pieces_qty > $dt->pieces_qty_received) {
                                                                    echo ' <small class="text-danger">(' . $diff . ')</small>';
                                                                } else {
                                                                    echo ' <small class="text-success">(' . $diff . '<i class="fa fa-check"></i>)</small>';
                                                                }
                                                            }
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

                                <div class="row no-print">
                                    <?php if ($status_id != 1) { ?>
                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                            <button type="Submit" class="btn btn-primary"><span class="fa fa-save"></span> Submit</button>
                                        </div>
                                    <?php } else {
                                    ?>
                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                            <button type="button" data-toggle="modal" data-target="#openModal" class="btn btn-primary"><span class="fa fa-refresh"></span> Return</button>
                                            <button type="button" onclick="window.print();return false;" class="btn btn-rgd"><span class="fa fa-print"></span> Print</button>
                                        </div>
                                    <?php
                                    } ?>
                                </div>

                            </form>

                        </div><!-- /.card-body -->
                    </div>

                </div>

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->

<!-- Modal -->
<div id="openModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-body">
        <p style="text-align: center;">
            Are you sure you want to undo this transfer?
            <br/>
            <br/>
            <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">No</button>
            <a href="<?=site_url('stocks/undo_movement/' . $reference)?>" class="btn btn-primary btn-sm">Yes</a>
        </p>
      </div>
    </div>

  </div>
</div>