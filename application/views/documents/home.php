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

                <?php if ($CI->permissions('document_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <!-- <div class="card-header">
                                <h3 class="card-title">Form</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div> -->
                            <!-- /.card-header -->
                            <div class="card-body">
                                ...
                            </div><!-- /.card-body -->
                        </div>

                    </div>
                <?php endif; ?>

                <?php if ($CI->permissions('document_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">List</h3>
                                <div class="card-tools">
                                    <button data-toggle="modal" data-target="#addDocument" class="btn btn-xs btn-primary">Add Document <i class="fa fa-plus"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="example1" class="table table-striped table-sm">
                                            <thead>
                                                <tr class="headings">
                                                    <th>Type</th>
                                                    <th>Document Name</th>
                                                    <th>Station</th>
                                                    <th>Department</th>
                                                    <th>Staff</th>
                                                    <th>Status</th>
                                                    <!-- <th>Source</th> -->
                                                    <th>Upload By</th>
                                                    <th>Date Uploaded</th>
                                                    <th>Narrative </th>
                                                    <th class=" no-link last"><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $documents = $this->db->select('a.*, 
                                                                        b.document_type_name,
                                                                        c.station_name,
                                                                        d.department_name,
                                                                        e.first_name, e.second_name, e.last_name,
                                                                        f.status_name,
                                                                        g.firstname, g.secondname, g.lastname
                                                                        
                                                                        ')
                                                    ->from('documents as a')
                                                    ->join('document_types as b', 'a.document_type_id = b.id', 'left')
                                                    ->join('stations as c', 'a.station_id = c.station_id', 'left')
                                                    ->join('departments as d', 'a.department_id = d.department_id', 'left')
                                                    ->join('employees as e', 'a.employee_id = e.employee_id', 'left')
                                                    ->join('status as f', 'a.status_id = f.status_id', 'left')
                                                    ->join('entitys as g', 'a.created_by = g.entity_id', 'left')
                                                    ->get()->result();
                                                foreach ($documents as $dt) {
                                                ?>
                                                    <tr>
                                                        <td><?= $dt->document_type_name ?></td>
                                                        <td><a href="<?= $dt->document_path ?>" target="_blank"><?= $dt->document_name ?></a></td>
                                                        <td><?= $dt->station_name ?></td>
                                                        <td><?= $dt->department_name ?></td>
                                                        <td><?= $dt->first_name . ' ' . $dt->second_name . ' ' . $dt->last_name ?></td>
                                                        <td><?= $dt->status_name ?></td>
                                                        <td><?= $dt->firstname . ' ' . $dt->secondname . ' ' . $dt->lastname ?></td>
                                                        <td><?= $dt->time_stamp ?></td>
                                                        <td><?= $dt->narrative ?></td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                                                                    <span class="caret"></span></button>
                                                                <ul class="dropdown-menu p-2">
                                                                    <li><a href="<?= $dt->document_path ?>"> Download </a></li>
                                                                    <li><a href="#" onclick="change_status(<?=$dt->id?>)" > Change Status </a></li>
                                                                    <div class="dropdown-divider"></div>
                                                                    <li><a href="#" onclick="delete_document(<?= $dt->id ?>)" > <i class="fa fa-trash"></i> Delete</a></li>
                                                                </ul>
                                                            </div>
                                                        </td>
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
                <?php endif; ?>

            </div>


            <!-- The Modal -->
            <div class="modal" id="addDocument">
                <div class=" modal-dialog">
                    <div class="modal-content">

                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h4 class="modal-title">Add Document</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>

                        <!-- Modal body -->
                        <div class="modal-body">
                            <form action="<?php echo site_url('documents/add_document'); ?>" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="">Document Type <span class="text text-danger">*</span> </label>
                                        <select class="form-control select2" name="document_type_id" required>
                                            <option value=""> ~Select option~ </option>
                                            <?php
                                            foreach ($types as $type) {
                                            ?>
                                                <option value="<?= $type->id ?>"> <?= $type->document_type_name ?> </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Document <span class="text text-danger">*</span> </label>
                                        <input type="file" name="attachment" class="form-control" required />
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Station <span class="text text-danger">*</span> </label>
                                        <select class="form-control select2" name="station_id" onchange="get_departments(this)" required>
                                            <option value=""> ~Select station~ </option>
                                            <?php
                                            foreach ($stations as $station) {
                                            ?>
                                                <option value="<?= $station->station_id ?>"> <?= $station->station_name ?> </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Department <span class="text text-danger">*</span> </label>
                                        <select class="form-control select2" name="department_id" id="department_id" required>
                                            <option value=""> ~Select station first~ </option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Staff </label>
                                        <select class="form-control select2" name="employee_id" id="employee_id">
                                            <option value=""> ~Select staff~ </option>
                                            <?php
                                            foreach ($employees as $emp) {
                                            ?>
                                                <option value="<?= $emp->employee_id ?>"> <?= $emp->first_name . ' ' . $emp->second_name . ' ' . $emp->last_name ?> </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="">Narrative </label>
                                        <textarea name="narrative" id="" class="form-control" placeholder="Write here..."> </textarea>
                                    </div>
                                    <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                        <button type="Submit" class="btn btn-primary pull-right">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>


            </div>

            <div id="otherModals"></div>
            <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->

<script>
    function delete_document(e) {
        //sales_void
        swal("Are you sure you want to delete this attachment?", {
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
                            url: '<?php echo site_url('documents/delete_file'); ?>',
                            type: 'POST',
                            data: {
                                id: e,
                            },
                            success: function(resp) {

                                console.log(resp);
                                var obj = JSON.parse(resp);

                                if (obj.resp == "1") {
                                    toastr["success"]("File Deleted!");
                                    setTimeout(function() {
                                        location.reload();
                                    }, 3000);
                                } else if (obj.resp == '0') {
                                    toastr["error"]("Sorry!!, an error occured please try again.");
                                    // $("#reconcile_" + ref).html('').html('Reconcile <i class="fa fa-refresh"></i>');
                                    // $("#reconcile_" + ref).removeAttr('disabled');
                                } else if (obj.resp == '2') {
                                    toastr["error"]("Sorry!!, an error caught.");
                                    // $("#reconcile_" + ref).html('').html('Reconcile <i class="fa fa-refresh"></i>');
                                    // $("#reconcile_" + ref).removeAttr('disabled');
                                }
                            }
                        });
                        break;

                    default:
                        swal("Got away safely!");
                }
            });
    }
</script>

<script>
    function get_departments(e) {
        $.ajax({
            url: '<?php echo site_url('data/get_departments'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + e.value,
            success: function(html) {
                $('#department_id').html('').html(html);
            }
        });
    }

    function change_status(e) {
        $.ajax({
            url: '<?php echo site_url('documents/change_status'); ?>',
            type: 'POST',
            cache: false,
            data: 'id=' + e,
            success: function(html) {
                $('#otherModals').html('').html(html);
            }
        });
    }
</script>