<?php
foreach ($this_user as $usr) {
    $entity_id = $usr->entity_id;
    $points = $usr->loyalty_points;
    $firstname = $usr->firstname;
    $secondname = $usr->secondname;
    $lastname = $usr->lastname;
    $name = $usr->firstname . ' ' . $usr->secondname . ' ' . $usr->lastname;
    $email = $usr->email;
    $phone = $usr->phone;
    $id_passport = $usr->id_passport;
    $profile_picture = $usr->profile_picture;
    $gender = $usr->gender;
    $dob = $usr->dob;
    $active = $usr->active;
    $super_user = $usr->super_user;
    $role_id = $usr->system_role;
    $role_name = $usr->role_name;
    $org_id = $usr->org_id;
    $org_name = $usr->org_name;
    $station_id = $usr->station_id;
    $station_name = $usr->station_name;
    $department_id = $usr->department_id;
    $department_name = $usr->department_name;
    $sub_department_id = $usr->sub_department_id;
    $sub_department_name = $usr->sub_department_name;
    $modified = $usr->date_modified;
    $registration = $usr->time_stamp;
}
?>
<?php
$roles_arr = array(1, 3, 4, 7);
?>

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
                        Client Profile</h1>
                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Client Profile</li>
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

                <?php if ($CI->permissions('orgs_add')) : ?>
                    <div class="col-md-5 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Details</h3>
                                <div class="card-tools">
                                       <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-repsonsive">
                                        <table class="table">
                                            <tbody>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b>Name</b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $name; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b>Email</b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $email; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b>Phone</b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $phone; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b>ID/ Passport</b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $id_passport; ?></td>
                                                </tr>
                                              
                                
                                                <!-- <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Organization</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $org_name; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Station</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $station_name; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Department</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $department_name; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Sub Department</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $sub_department_name; ?></td>
                                                </tr> -->
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Active</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php if ($active == 1) echo "Yes";
                                                                                        else echo "No"; ?></td>
                                                </tr>
                                               
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Last Modified</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $modified; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Registration</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $registration; ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div><!-- /.card-body -->
                        </div>
                    </div>
                <?php endif; ?>

                 <?php if ($CI->permissions('orgs_add')) : ?>
                    <div class="col-md-7 col-sm-12">
                            <div class="card card-outline card-warning">
                        <div class="card-header">
                            <h3 class="card-title">Details</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="<?php echo site_url('users/user_info_update/' . $entity_id); ?>" method="post">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="">First Name <span class="text text-danger">*</span> </label>
                                        <input type="text" name="firstname" class="form-control" value="<?php echo $firstname; ?>" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Second Name <span class="text text-danger">*</span> </label>
                                        <input type="text" name="secondname" class="form-control" value="<?php echo $secondname; ?>" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Last Name </label>
                                        <input type="text" name="lastname" class="form-control" value="<?php echo $lastname; ?>" />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Phone <span class="text text-danger">*</span> </label>
                                        <input type="text" name="phone" class="form-control" value="<?php echo $phone; ?>" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Email <span class="text text-danger">*</span> </label>
                                        <input type="text" name="email" class="form-control" value="<?php echo $email; ?>" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">ID/ Passport <span class="text text-danger">*</span> </label>
                                        <input type="text" name="id_passport" class="form-control" value="<?php echo $id_passport; ?>" required />
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Gender <span class="text text-danger">*</span> </label>
                                        <p>
                                            M:<input type="radio" class="flat" name="gender" id="genderM" value="M" <?php if ($gender == 'M') echo 'Checked'; ?> required />
                                            F:<input type="radio" class="flat" name="gender" id="genderF" value="F" <?php if ($gender == 'F') echo 'Checked'; ?> required />
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Date of birth </label>
                                        <input type="date" class="form-control" name="dob" value="<?php echo $dob; ?>" />
                                    </div>

            
                                    <div class="col-md-3">
                                        <label> Active </label>
                                        <p>
                                            <input type="checkbox" class="flat" value="1" name="active" <?php if ($active == '1') echo 'Checked'; ?>>
                                        </p>
                                    </div>

                                    <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                        <button type="Submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div><!-- /.card-body -->
                </div>

                    </div>
                <?php endif; ?> 




        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->


