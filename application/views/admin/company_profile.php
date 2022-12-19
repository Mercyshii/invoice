<?php
$entity_id = null;
$name = null;
$firstname = null;
$secondname = null;
$lastname = null;
$email = null;
$phone = null;
$id_passport = null;
$profile_picture = null;
$gender = null;
$dob = null;
$active = null;
$super_user = null;
$role_id = null;
$role_name = null;
$org_id = null;
$org_name = null;
$modified = null;
$registration = null;

foreach ($active_user as $usr) {
    $org_id = $usr->org_id;
    $org_name = $usr->org_name;
    $address = $usr->address;
    $box_number = $usr->box_number;
    $email = $usr->email;
    $phone = $usr->phone;
   
    $profile_picture = $usr->logo;
    $active = $usr->active;

    $modified = $usr->date_modified;
    $registration = $usr->time_stamp;
}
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
                        <li class="breadcrumb-item active"><?=$page; ?></li>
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
                                                <td class="rm_border_top pd_right"><b>Company Name</b></td>
                                                <td class="rm_border_top bd_left"><?php echo $org_name; ?></td>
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

                <div class="col-md-7 col-sm-12">
                    <div class="card card-outline card-warning">
                        <div class="card-body">
                            <div class="row">
                                <br><br>
                                <div class="col-md-3 col-sm-2"></div>
                                <div class="col-md-6 col-sm-8" style=" text-align: center;">
                                    <img src="<?php echo base_url('assets/images/profile/' . $profile_picture); ?>" alt="<?php echo $profile_picture; ?>" style="max-height: 300px;" />
                                    <br><br><br><br>
                                    <form action="<?php echo site_url('submitform/update_company_picture/' . $org_id); ?>" method="post" enctype="multipart/form-data">
                                        <label for="">Change Company Logo</label>
                                        <input type="file" name="logo" required="required" class="form-control" />
                                        <br>
                                        <input type="submit" class="btn btn-primary " value="Save" />
                                    </form>
                                </div>
                                <div class="col-md-3 col-sm-2"></div>
                            </div>
                        </div><!-- /.card-body -->
                    </div>

                   
                </div>

            
                    <div class="">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <div class="card card-outline card-warning">

                                    <div class="card-header">
                                        <h3 class="card-title">Update information</h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                            <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                        </div>
                                    </div>
                                    <!-- /.card-header -->

                                    <div class="card-body">

                                        <form action="<?php echo site_url('submitform/company_info_update/' . $org_id); ?>" method="post">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="">Company Name <span class="text text-danger">*</span> </label>
                                                    <input type="text" name="org_name" class="form-control" value="<?php echo $org_name; ?>" required />
                                                </div>
                                            
                                                <div class="col-md-3">
                                                    <label for="">Phone <span class="text text-danger">*</span> </label>
                                                    <input type="text" name="phone" class="form-control" value="<?php echo $phone; ?>" required />
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Email <span class="text text-danger">*</span> </label>
                                                    <input type="text" name="email" class="form-control" value="<?php echo $email; ?>" required />
                                                </div>
                                               
                                                <div class="col-md-3">
                                                    <label for="">Address <span class="text text-danger">*</span> </label>
                                                    <input type="text" name="address" class="form-control" value="<?php echo $address; ?>" required />
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="">Address <span class="text text-danger">*</span> </label>
                                                    <input type="text" name="box" class="form-control" value="<?php echo $box_number; ?>" required />
                                                </div>
                                                <!-- <div class="col-md-3">
                                                    <label> Super User <small class="tex text-warning fa fa-warning">changing this might log you out of the system</small> </label>
                                                    <p>
                                                        <input type="checkbox" class="flat" value="1" name="super_user" <?php if ($super_user == '1') echo 'Checked'; ?>>
                                                    </p>
                                                </div>
                                                <div class="col-md-3">
                                                    <label> Active <small class="tex text-warning fa fa-warning">changing this might log you out of the system</small> </label>
                                                    <p>
                                                        <input type="checkbox" class="flat" value="1" name="active" <?php if ($active == '1') echo 'Checked'; ?>>
                                                    </p>
                                                </div>
                                                -->
                                              
                                                <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                                    <button type="Submit" class="btn btn-primary">Update</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->