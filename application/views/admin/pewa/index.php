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
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header border-0">
                        <button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
                        <h4 class="heading mb-0"><?= $page ?></h4>
                        <?php if ($CI->permissions('roles_add')) { ?>
                            <a href="<?php echo site_url('portal/pewa/new') ?>" class="btn btn-sm btn-primary float-end">Add role</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="row p-4">
                            <div class="col-xl-12 table-responsive">
                                <table id="example1" class="table table-sm table-striped">
                                    <thead>
                                        <tr>
                                            <th>Role Name</th>
                                            <th>Active </th>
                                            <th>Narrative </th>
                                            <th>Timestamp </th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $c = 0;
                                        $exempt = array(1, 3, 4);
                                        foreach ($roles as $dt) {
                                            $c++;
                                        ?>
                                            <tr class="even pointer">
                                                <td><?php echo $dt->role_name; ?></td>
                                                <td class="a-right a-right ">
                                                    <?php
                                                    if ($dt->active == 't' || $dt->active == '1') echo "True";
                                                    else echo "False";
                                                    ?>
                                                </td>
                                                <td><?php echo $dt->narrative; ?></td>
                                                <!-- <td style="filter: blur(1.5px);" ><?php echo str_replace("[", "", mb_strimwidth($dt->permission, 0, 100, "...")); ?></td> -->
                                                <td><?= $dt->time_stamp; ?></td>
                                                <td class=" last">
                                                    <?php if ($CI->permissions('roles_edit')) : ?>
                                                        <a href="<?php echo site_url('systemroles/edit_role/' . $this->CI->encryptStringArray($dt->role_id)); ?>" class="btn btn-xs btn-rgp">Edit <span class="fa fa-edit"></span> </a>
                                                    <?php endif; ?>

                                                    <?php if ($CI->permissions('roles_delete')) : ?>
                                                        <?php
                                                        if (!in_array($dt->role_id, $exempt)) { //Administrator role cannot be deleted
                                                        ?>
                                                            <a href="<?php echo site_url('systemroles/delete/' . $this->CI->encryptStringArray($dt->role_id)); ?>" class="btn btn-xs btn-rgd">Delete <span class="fa fa-trash"></span> </a>
                                                        <?php
                                                        }
                                                        ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>


                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!--**********************************
            Content body end
        ***********************************-->