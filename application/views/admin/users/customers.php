<?php
$CI = &get_instance();
$currencies = $this->db->get('currencies')->result();
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa fa-arrow-left" aria-hidden="true"> </i></button>
                    Clients</h1>
                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Clients</li>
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

                <?php if ($CI->permissions('customer_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Clients List</h3>
                                <div class="card-tools">
                                    <?php if ($CI->permissions('customer_add')) : ?>
                                        <button class="btn btn-xs btn-info pull-right" data-toggle="modal" data-target="#addCustomer">New Client</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="table-responsive">
                                        <table id="example1 tb" class="table">
                                            <thead>
                                                <tr class="headings">
                                                <th>#</th>
                                                    <th>Company</th>
                                                    <th>Client</th>
                                                    <th>Email </th>
                                                    <th>Phone </th>
                                                    <th>ID/Passport </th>
                                                    <th>PIN </th>
                                                    <th>Address</th>

                                                    <th>Currency</th>
                                               
                                                    <th>Status </th>
                                                    <th class=""><span class="nobr">Action</span></th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $c = 0;
                                                foreach ($business_users as $usr) {
                                                    $c++;
                                                    #skip me as the user logged in
                                                    if ($usr->email != $_SESSION['username']) {
                                                ?>
                                                        <tr >
                                                        <td><?= $c; ?></td>
                                                        <td><?= $usr->company_name; ?></td>
                                                            <td>
                                                                <a href="#" data-toggle="modal" data-target="#editUser<?= $usr->entity_id; ?>">
                                                                    <?= $usr->firstname . ' ' . $usr->secondname . ' ' . $usr->lastname; ?>
                                                                </a>
                                                            </td>
                                                            <td><a href="mailto:<?= $usr->email; ?>" target="_blank"> <?= $usr->email; ?></a></td>
                                                            <td><a href="tel:<?= $usr->phone; ?>"><?= $usr->phone; ?></a> </td>
                                                            <td><?= $usr->id_passport; ?></td>
                                                            <td><?= $usr->kra_pin; ?></td>
                                                            <td><?= $usr->entity_address; ?></td>
                                                        
                                                            <td><?= $usr->currency_code; ?></td>
                                                          
                                                            <td class="">
                                                                <?php
                                                                if ($usr->active == 1) echo "True";
                                                                else echo "False";
                                                                ?>
                                                            </td>
                                                            <td class="">
                                                                <div class="d-flex" >
                                                                  
                                                                       
                                                                   
                                                                        <?php if ($CI->permissions('customer_edit')) : ?>
                                                                           <a href="<?= $usr->entity_id; ?>"><span class="fa fa-pencil" style="color:dodgerblue"></span></a>
                                                                        <?php endif; ?>
                                                                        &nbsp; &nbsp; &nbsp;
                                                                       <a href="<?= site_url('business/user_orders/' . $usr->entity_id); ?>" ><span class="fas fa-file-pdf text-primary" ></span></a>
                                                                        <!-- <li><a href="<?= site_url('users/user_payments/' . $usr->entity_id); ?>"><span class="fa fa-money"></span> Payments</a></li> -->
                                                                        &nbsp; &nbsp; &nbsp;
                                                                         <?php if ($CI->permissions('customer_delete')) : ?>
                                                                           <a href="#" onclick="delete_user(<?= $usr->entity_id ?>);"><span class="fa fa-trash text-danger" ></span></a>
                                                                        <?php endif; ?>
                                                                    </ul>
                                                                </div>
                                                            </td>

                                                            <!-- Modal -->
                                                            <div class="modal fade" id="editUser<?= $usr->entity_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <form action="<?= site_url('users/update_supplier_customer/' . $usr->entity_id); ?>" method="post">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                                            <label for="">Company Name <span class="text text-danger">*</span> </label>
                                                                                            <input type="text" name="company_name" class="form-control"  value="<?= $usr->company_name; ?>" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                                            <label for="">Client Name <span class="text text-danger">*</span> </label>
                                                                                            <input type="text" name="name" class="form-control" required value="<?= $usr->firstname . ' ' . $usr->secondname . ' ' . $usr->lastname; ?>" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Phone <span class="text text-danger">*</span> </label>
                                                                                            <input type="text" name="phone" class="form-control" required value="<?= $usr->phone; ?>" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Email <span class="text text-danger">*</span> </label>
                                                                                            <input type="text" name="email" class="form-control" required value="<?= $usr->email; ?>" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">ID/ Passport</label>
                                                                                            <input type="text" name="id_passport" class="form-control" required value="<?= $usr->id_passport; ?>" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Address </label>
                                                                                            <input type="text" name="entity_address" class="form-control" value="<?= $usr->entity_address; ?>" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">KRA PIN </label>
                                                                                            <input type="text" name="kra_pin" class="form-control" value="<?= $usr->kra_pin; ?>" />
                                                                                        </div>
                                                                                       
                                                                                        <div class="col-md-6 col-sm-6 col-xs-6">
                                                                                            <label for="">Currency </label>
                                                                                            <select class="form-control select2" name="currency_id">
                                                                                                <option value=""> ~Select currency~ </option>
                                                                                                <?php
                                                                                                foreach ($currencies as $cu) {
                                                                                                ?>
                                                                                                    <option value="<?= $cu->currency_id ?>" <?php if ($cu->currency_id == $usr->currency_id) echo 'selected'; ?>> <?= $cu->currency_code . ' ' . $cu->narrative ?> </option>
                                                                                                <?php
                                                                                                }
                                                                                                ?>
                                                                                            </select>
                                                                                        </div>
                                                                                        <div class="col-md-12" style="padding-top: 30px;">
                                                                                            <label> Active </label>
                                                                                            <input type="checkbox" class="" value="1" name="active" <?= ($usr->active == 1) ? 'checked' : null ?>>
                                                                                        </div>
                                                                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                                            <button type="Submit" class="btn btn-primary float-right">Update</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </tr>
                                                <?php
                                                    }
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


<!-- Modal -->
<div class="modal fade" id="addCustomer" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
                <h4 class="modal-title" id="myModalLabel">New Client</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form action="<?= site_url('users/add_supplier_customer/4'); ?>" method="post">
                        <div class="row">
                        <div class="col-md-6 col-sm-12 col-xs-12">
                          <label for="">Company Name <span class="text text-danger">*</span> </label>
                        <input type="text" name="company_name" class="form-control" value="" />
                         </div>
                            <div class="col-md-6 col-sm-12">
                                <label for="">Client Name <span class="text text-danger">*</span> </label>
                                <input type="text" name="name" class="form-control" required />
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <label for="">Phone <span class="text text-danger">*</span> </label>
                                <input type="text" name="phone" class="form-control" required />
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <label for="">Email <span class="text text-danger">*</span> </label>
                                <input type="text" name="email" class="form-control" required />
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <label for="">ID/ Passport </label>
                                <input type="text" name="id_passport" class="form-control" />
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <label for="">Address </label>
                                <input type="text" name="entity_address" class="form-control" />
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <label for="">KRA PIN </label>
                                <input type="text" name="kra_pin" class="form-control" />
                            </div>
                           
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <label for="">Currency </label>
                                <select class="form-control select2" name="currency_id">
                                    <option value=""> ~Select currency~ </option>
                                    <?php
                                    foreach ($currencies as $cu) {
                                        echo '<option value="' . $cu->currency_id . '"> ' . $cu->currency_code . ' ' . $cu->narrative . ' </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12" style="padding-top: 30px;">
                                <label> Active </label>
                                <input type="checkbox" class="" value="1" name="active">
                            </div>
                            <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                <button type="Submit" class="btn btn-primary float-right">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {

        $('#tb').DataTable({
            "pageLength": 10, //specify the number of rows to be displayed
            // "responsive": true,
            language: {
                processing: '<div class="text-primary bg-primary" style="position: relative;z-index:100;overflow: visible;">Processing...</div>'
            },
           
        });
    });
</script>
<script>
    function delete_user(e) {
        swal("Are you sure you want to delete this record?", {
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
                            url: '<?php echo site_url('users/delete2'); ?>',
                            type: 'POST',
                            data: {
                                id: e,
                            },
                            success: function(resp) {

                                console.log(resp);
                                var obj = JSON.parse(resp);

                                if (obj.resp == "1") {
                                    toastr["success"]("Data deleted!");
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
</script>