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

                <?php if ($CI->permissions('staff_add')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Employee Registration Form</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body" style="display: none;">
                                <form action="<?= site_url('staff/add_staff'); ?>" method="post">

                                    <div class="row">
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Organization <span class="text text-danger">*</span> </label>
                                            <select class="form-control select2" name="org_id" onchange="get_stations(this)" required>
                                                <option value=""> ~Select Org~ </option>
                                                <?php
                                                foreach ($orgs as $org) {
                                                ?>
                                                    <option value="<?= $org->org_id; ?>" <?php if ($org->org_id == 1) echo "selected"; ?>> <?= $org->org_name; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Station <span class="text text-danger">*</span> </label>
                                            <select class="form-control select2" name="station_id" id="station_id" onchange="get_departments(this)" required>
                                                <option value=""> ~Select Station~ </option>
                                                <?php
                                                foreach ($stations as $station) {
                                                ?>
                                                    <option value="<?= $station->station_id ?>"> <?= $station->station_name ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Department <span class="text text-danger">*</span> </label>
                                            <select class="form-control select2" name="department_id" id="department_id" required>
                                                <option value=""> ~Select Department~ </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">First Name <span class="text text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="first_name" required />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Second Name </label>
                                            <input type="text" class="form-control" name="second_name" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Last Name</label>
                                            <input type="text" class="form-control" name="last_name" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">ID Number <span class="text text-danger">*</span> </label>
                                            <input type="number" class="form-control" name="id_number" required />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Date of Birth <span class="text text-danger">*</span> </label>
                                            <input type="date" class="form-control" name="dob" required />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Email <span class="text text-danger">*</span> </label>
                                            <input type="email" class="form-control" name="email" required />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Primary Phone <span class="text text-danger">*</span> </label>
                                            <input type="" class="form-control" name="primary_phone" required />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Secondary Phone </label>
                                            <input type="number" class="form-control" name="secondary_phone" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Gender <span class="text text-danger">*</span> </label>
                                            <p>
                                                Male:<input type="radio" class="flat" name="gender" id="yes" value="M" required />
                                                Female:<input type="radio" class="flat" name="gender" id="no" value="F" required />
                                            </p>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Address </label>
                                            <input type="text" class="form-control" name="address" />
                                        </div>

                                        <div class="col-md-3 col-sm-6">
                                            <label for="">KRA Pin </label>
                                            <input type="text" class="form-control" name="kra_pin" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">NSSF </label>
                                            <input type="number" class="form-control" name="nssf" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">NHIF </label>
                                            <input type="number" class="form-control" name="nhif" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Job Grade </label>
                                            <input type="text" class="form-control" name="job_grade" />
                                        </div>

                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Joining Date </label>
                                            <input type="date" class="form-control" name="joining_date" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Leaving Date </label>
                                            <input type="date" class="form-control" name="leaving_date" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Marital Status </label>
                                            <select class="form-control select2" name="marital_status" required>
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced/ Separated</option>
                                                <option value="Widowed">Widowed</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Disabled? </label>
                                            <p>
                                                Yes:<input type="radio" class="flat" name="disability" id="yes" value="1" />
                                                No:<input type="radio" class="flat" name="disability" id="no" value="0" />
                                            </p>
                                        </div>

                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Designations <span class="text text-danger">*</span> </label>
                                            <select class="form-control select2" name="designation_id" required>
                                                <option value=""> ~Select Designation~ </option>
                                                <?php
                                                $roles = $this->db->get('roles')->result();
                                                foreach ($roles as $des) {
                                                ?>
                                                    <option value="<?= $des->role_id; ?>"> <?= $des->role_name; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Employment No./ID </label>
                                            <input type="text" class="form-control" name="employment_number" />
                                        </div>
                                        <div class="col-md-3 col-sm-6">
                                            <label for="">Basic Salary </label>
                                            <input type="number" class="form-control" name="basic_salary" />
                                        </div>
                                        <div class="col-md-12 col-sm-12">
                                            <label> Make a system user? </label>
                                            <p>
                                                <label>Yes <input type="radio" class="flat" name="system_user" value="1" required /></label>
                                                <label>No <input type="radio" class="flat" name="system_user" value="0" checked required /></label>
                                            </p>
                                        </div>
                                        <div class="col-md-12 col-sm-12">
                                            <label> Active </label>
                                            <p>
                                                <input type="checkbox" class="flat" value="1" name="active">
                                            </p>
                                        </div>
                                    </div>

                                    <hr />
                                    <div class="row" hidden>
                                        <div class="col-md-3 col-sm-6 col-xs-12">
                                            <label>PAYE <i class="text-danger">*</i></label>
                                            <input type="number" class="form-control" step="0.01" value="0" name="paye" required />
                                        </div>
                                        <div class="col-md-3 col-sm-6 col-xs-12">
                                            <label>NSSF Amount <i class="text-danger">*</i></label>
                                            <input type="number" class="form-control" step="0.01" value="0" name="nssf_amount" required />
                                        </div>
                                        <div class="col-md-3 col-sm-6 col-xs-12">
                                            <label>NHIF Amount <i class="text-danger">*</i></label>
                                            <input type="number" class="form-control" step="0.01" value="0" name="nhif_amount" required />
                                        </div>
                                        <div class="col-md-3 col-sm-6 col-xs-12">
                                            <label>Tax Relief <i class="text-danger">*</i></label>
                                            <input type="number" class="form-control" step="0.01" value="0" name="tax_relief_amount" required />
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3 col-sm-6 col-xs-12" hidden>
                                            <label>Insurance Relief <i class="text-danger">*</i></label>
                                            <input type="number" class="form-control" step="0.01" name="insurance_relief_amount" value="0" required />
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <label for="">Narrative </label>
                                            <textarea class="form-control" name="narrative" placeholder="Type here..."></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                        <button type="Submit" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
                <?php endif; ?>

                <?php if ($CI->permissions('staff_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">List</h3>
                                <div class="card-tools">
                                    <?php if ($CI->permissions('archivestaff_view')) : ?>
                                        <a href="<?= site_url('staff/archive_staff'); ?>" class="btn btn-sm btn-primary pull-right">Archived Staff <i class="fa fa-random"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-responsive">
                                        <table id="example1" class="table table-striped table-sm">
                                            <thead>
                                                <tr class="headings">
                                                    <th>Name</th>
                                                    <th>Desig.</th>
                                                    <th>ID No. </th>
                                                    <th>Phone</th>
                                                    <th>Email</th>
                                                    <th>Gender</th>
                                                    <th>Address</th>
                                                    <th>Active</th>
                                                    <th class=" no-link last"><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($staff as $dt) {
                                                    $c++;
                                                ?>
                                                    <tr class="even pointer">
                                                        <td><a href="<?= site_url('staff/profile/' . $dt->employee_id); ?>"><?= $dt->first_name . ' ' . $dt->second_name . ' ' . $dt->last_name; ?></a></td>
                                                        <td><?= $dt->role_name; ?></td>
                                                        <td><?= $dt->id_number; ?></td>
                                                        <td><?= $dt->primary_phone; ?></td>
                                                        <td><?= $dt->email; ?></td>
                                                        <td><?= $dt->gender; ?></td>
                                                        <td><?= $dt->address; ?></td>
                                                        <td>
                                                            <?php if ($dt->active == 1) echo "<span class='fa fa-check'></span>";
                                                            else echo "<span class='fa fa-check'></span>"; ?>
                                                        </td>
                                                        <td class=" last">
                                                            <div class="dropdown">
                                                                <button class="btn btn-primary btn-xs dropdown-toggle" type="button" data-toggle="dropdown">Action
                                                                    <span class="caret"></span></button>
                                                                <ul class="dropdown-menu">
                                                                    <?php if ($CI->permissions('staff_view')) : ?>
                                                                        <li><a href="<?= site_url('staff/profile/' . $dt->employee_id); ?>"><span class="fa fa-eye"></span> View</a></li>
                                                                    <?php endif; ?>
                                                                    <?php if ($CI->permissions('staff_delete')) : ?>
                                                                        <li><a href="<?= site_url('staff/delete_staff/' . $dt->employee_id); ?>"><span class="fa fa-trash"></span> Delete</a></li>
                                                                    <?php endif; ?>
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


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->

<script>
    function get_departments(e) {
        var stationid = e.value;
        $.ajax({
            url: '<?= site_url('data/get_departments'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + stationid,
            success: function(html) {
                $('#department_id').html('').html(html);
            }
        });
    }

    function get_stations(e) {
        var orgid = e.value;
        $.ajax({
            url: '<?= site_url('data/get_stations'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + orgid,
            success: function(html) {
                $('#station_id').html('').html(html);
            }
        });
    }
</script>