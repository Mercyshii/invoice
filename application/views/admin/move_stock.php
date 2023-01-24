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

                <?php if ($CI->permissions('move_stock')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Fill in the form</h3>
                                <div class="card-tools">
                                    <a href="<?php echo site_url('stocks/movement_list'); ?>" class="btn btn-sm btn-rgp" style="color: black;">Movement List <i class="fa fa-external-link"></i> </a>
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <!-- <form action="<?php //echo site_url('stocks/move_stock'); 
                                                    ?>" method="post" enctype="multipart/form-data"> -->
                                <form action="<?php echo site_url('stocks/move_stock2'); ?>" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="">From which store <span class="text text-danger">*</span> </label>
                                            <select name="from_store" id="from_store" onchange="get_this_store_items(this)" class="select2 form-control" required>
                                                <option value="">Select store</option>
                                                <?php
                                                foreach ($all_stores as $fstore) {
                                                    $selected = null;
                                                    if ($fstore->parent_org == null) continue; //this is not for the parent

                                                    if (isset($_SESSION['from_store'])) {
                                                        if ($_SESSION['from_store'] == $fstore->org_id) $selected = 'selected';
                                                    }
                                                ?>
                                                    <option value="<?php echo $fstore->org_id; ?>" <?= $selected ?>> <?php echo $fstore->org_name; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">To which store <span class="text text-danger">*</span> </label>
                                            <select name="to_store" id="to_store" onchange="get_items4()" class="select2 form-control" required>
                                                <option value="">Select store</option>
                                                <?php
                                                foreach ($all_stores as $tstore) {
                                                    if ($tstore->parent_org == null) continue; //this is not for the parent
                                                    if (isset($_SESSION['from_store'])) { // you cannot move into the same store
                                                        if ($_SESSION['from_store'] == $tstore->org_id) continue;
                                                    }
                                                ?>
                                                    <option value="<?php echo $tstore->org_id; ?>"> <?php echo $tstore->org_name; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Vehicle Registration <span class="text text-danger">*</span> </label>
                                            <select name="vehicle_id" id="vehicle_id" class="select2 form-control" required>
                                                <option value="">Select vehicle</option>
                                                <?php
                                                $vehicles = $this->db->where('active', 1)->get('vehicles')->result();
                                                foreach ($vehicles as $vh) {
                                                ?>
                                                    <option value="<?= $vh->id; ?>"> <?= $vh->registration_number; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Driver <span class="text text-danger">*</span> </label>
                                            <select name="driver_id" id="driver_id" class="select2 form-control" required>
                                                <option value="">Select driver</option>
                                                <?php
                                                $users = $this->db->from('entitys')
                                                    ->where(" (system_role != 3 AND system_role != 4) AND entity_id > 2")
                                                    ->get()->result();
                                                foreach ($users as $user) {
                                                ?>
                                                    <option value="<?= $user->entity_id; ?>"> <?= $user->firstname . ' ' . $user->secondname . ' ' . $user->lastname; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Co-driver <span class="text text-danger">*</span> </label>
                                            <select name="salesperson_id" id="salesperson_id" class="select2 form-control" required>
                                                <option value="">Select co-driver</option>
                                                <?php
                                                foreach ($users as $user) {
                                                ?>
                                                    <option value="<?= $user->entity_id; ?>"> <?= $user->firstname . ' ' . $user->secondname . ' ' . $user->lastname; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Movement Date <span class="text text-danger">*</span> </label>
                                            <input type="date" name="movement_date" class="form-control" value="<?= date('Y-m-d') ?>" required />
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Narrative </label>
                                            <textarea name="narrative" class="form-control" placeholder="Write here..."></textarea>
                                        </div>
                                    </div>

                                    <hr />

                                    <div class="row">
                                        <div class="col-md-12">
                                            <small class="text text info">Move the item here</small>
                                        </div>
                                        <div class="col-md-12 table-responsive">
                                            <table id="order_table" class="table table-stripped table-bordered table-sm table-hover">
                                                <thead class="">
                                                    <tr id="row1">
                                                        <th style="min-width: 200px">Item Name</th>
                                                        <th style="min-width: 70px">Unit Qty</th>
                                                        <th style="min-width: 70px">Unit/Pieces Count(total number)</th>
                                                        <th><button type="button" onclick="add_row()" class="btn btn-xs btn-rgp" title="Add new row">Add row <i class="fa fa-plus"></i></button> </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr id="row2">
                                                        <td>
                                                            <select class="select2 form-control required" name="item_id[]">
                                                                <option value="">Select item</option>
                                                                <?php
                                                                foreach ($org_items as $it) {
                                                                ?>
                                                                    <option value="<?= $it->item_id ?>"> <?= $it->item_name . ' [Qty: ' . $it->available_qty . $it->unit_name . ']' ?> </option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" step="0.01" min="1" name="unit_qty[]" required />
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" step="0.01" min="1" name="pieces_qty[]" required />
                                                        </td>
                                                        <td><button type="button" class="btn btn btn-xs btn-rgd" onclick="delete_row(2)" title="Remove?">Remove <i class="fa fa-close"></i></button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                            <button type="Submit" class="btn btn-primary"><span class="fa fa-save"></span> Submit</button>
                                        </div>
                                    </div>

                                </form>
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

<script>
    function get_this_store_items(e) {
        var orgid = e.value;
        $.ajax({
            url: '<?php echo site_url('stocks/set_from_store'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + orgid,
            success: function(resp) {
                console.log(resp);
                location.reload();
            }
        });
    }
</script>
<script type="text/javascript">
    function delete_row(rowno) {
        $('#row' + rowno).remove();
        refresh_table();
    }
</script>
<script type="text/javascript">
    function add_row() {

        $rowno = $("#order_table tr").length;
        $rowno = $rowno + 1;

        $("#order_table tr:last").after("<tr id='row" + $rowno + "'>" +
            "<td class='td'>" +
            "<select name='item_id[]' class='select2 form-control' required >" +
            "<option value=''>Select item</option>"
            <?php foreach ($org_items as $dt) : ?> +
                "<option value='<?php echo $dt->item_id; ?>'> <?php echo $dt->item_name . ' [Qty: ' . $dt->available_qty . ' ' . $dt->unit_name . ']'; ?> </option>"
            <?php endforeach; ?> +
            "</select>" +
            "</td>" +
            "<td><input type='number' step='0.01' min='1' class='form-control' name='unit_qty[]' required ></td>" +
            "<td><input type='number' step='0.01' min='1' class='form-control' name='pieces_qty[]' required ></td>" +
            "<td><button type='button' class='btn btn-rgd btn-xs' onclick=delete_row(" + $rowno + ")>Remove <span class='fa fa-close'></span></button></td>" +
            "</tr>");

        //$("#order_table tr:last").after(html);
        $(".select2").select2({
            placeholder: "Select a item",
            allowClear: true
        });

    }
</script>