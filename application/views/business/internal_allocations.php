<?php
$CI = &get_instance();

$items = $this->db->select('item_id, item_name, barcode, serial_number')->from('items')->get()->result();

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

                <?php if ($CI->permissions('sale_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title"><?= $page; ?></h3>
                                <div class="card-tools">
                                    <a href="#" data-toggle="modal" data-target="#addAllocation" class="btn btn-primary btn-xs">New Allocation <i class="fa fa-plus"></i></a>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="data_table" class="table table-striped jambo_table">
                                            <thead>
                                                <tr class="headings">
                                                    <th>Ref.</th>
                                                    <th>Item Name</th>
                                                    <th>Barcode</th>
                                                    <th>Serial Number</th>
                                                    <th>Allocation Date</th>
                                                    <th>Allocated To</th>
                                                    <th>Allocated By</th>
                                                    <th>Item Condition</th>
                                                    <th>Status</th>
                                                    <th>Station</th>
                                                    <th>Department</th>
                                                    <th>Narrative</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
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

<div id="modals-view"></div>


<!-- The Modal -->
<div class="modal" id="addAllocation">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">New Internal Allocation</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form method="post" action="<?= site_url('business/add_internal_allocations') ?>">
                    <div class="row">
                        <div class="col-md-12">
                            <label>Employee/Staff <i class="text-danger">*</i></label>
                            <select class="form-control select2" name="employee_id" required>
                                <option value="">~Select Staff~</option>
                                <?php
                                $staffs = $this->db->select('employee_id, first_name, second_name, last_name')->from('employees')->get()->result();
                                foreach ($staffs as $staff) {
                                    echo '<option value="' . $staff->employee_id . '">  ' . $staff->first_name . ' ' . $staff->second_name . ' ' . $staff->last_name . '  </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label>Item <i class="text-danger">*</i></label>
                            <select class="form-control select2" name="item_id" required>
                                <option value="">~Select Item~</option>
                                <?php
                                foreach ($items as $item) {
                                    echo '<option value="' . $item->item_id . '">  [' . $item->barcode . '] ' . $item->item_name . '  </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Quantity <i class="text-danger">*</i></label>
                            <input type="number" class="form-control" name="qty" min="0" required />
                        </div>
                        <div class="col-md-6">
                            <label>Item Condition <i class="text-danger">*</i></label>
                            <select class="form-control select2" name="item_condition" required>
                                <option value="">~Select Condition~</option>
                                <option value="Good"> Good </option>
                                <option value="New"> New </option>
                                <option value="Old"> Old </option>
                                <option value="Broken"> Broken </option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label>Secondary Resposibility <i class="text-danger">*</i></label>
                            <select class="form-control select2" name="secondary_employee_id" required>
                                <option value="">~Select Staff~</option>
                                <?php
                                foreach ($staffs as $staff) {
                                    echo '<option value="' . $staff->employee_id . '">  ' . $staff->first_name . ' ' . $staff->second_name . ' ' . $staff->last_name . '  </option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Allocation Date <i class="text-danger">*</i></label>
                            <input class="form-control" name="allocation_date" value="<?= date('Y-m-d') ?>" required />
                        </div>
                        <div class="col-md-12">
                            <label>Narrative</label>
                            <textarea class="form-control" name="narrative" placeholder="Write here..."></textarea>
                        </div>
                        <div class="col-md-12">
                            <br />
                            <button type="submit" class="btn btn-primary pull-right">Allocate</button>
                            <button type="button" class="btn btn-danger pull-left" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>


<script>
    function delete_allocation(e) {
        //sales_void
        swal("Are you sure you want to delete this allocation?", {
                buttons: {
                    no: {
                        text: "No",
                        value: "no",
                    },
                    yes: {
                        text: "Yes",
                        value: "yes",
                    }
                },
            })
            .then((value) => {
                switch (value) {

                    case "no":
                        swal("No!!!", "Pikachu was caught!", "success");
                        break;

                    case "yes":

                        $.ajax({
                            url: '<?php echo site_url('business/delete_allocation'); ?>',
                            type: 'POST',
                            data: {
                                id: e,
                            },
                            success: function(resp) {

                                console.log(resp);
                                var obj = JSON.parse(resp);

                                if (obj.resp == "1") {
                                    toastr["success"](obj.message);
                                    setTimeout(function() {
                                        location.reload();
                                    }, 3000);
                                } else if (obj.resp == '0') {
                                    toastr["error"](obj.message);
                                } else if (obj.resp == '2') {
                                    toastr["error"](obj.message);
                                }
                            }
                        });
                        break;

                    default:
                        swal("Got away safely!");
                }
            });
    }

    function view_allocation(e) {
        $.ajax({
            url: '<?php echo site_url('business/get_allocation'); ?>',
            type: 'POST',
            data: {
                id: e,
            },
            success: function(resp) {
                $('#modals-view').html('').html(resp);
            }
        });
    }
</script>

<script type="text/javascript">
    $(document).ready(function() {

        $('#data_table').DataTable({
            "pageLength": 10, //specify the number of rows to be displayed
            "responsive": true,
            "autoWidth": false,
            "order": [3, 'desc'],
            "ajax": {
                url: "<?php echo site_url("business/all_allocations") ?>",
                type: 'GET'
            },
        });
    });
</script>