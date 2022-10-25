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

                <?php if ($CI->permissions('general_view')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <!-- <div class="card-header">
                                <h3 class="card-title">List</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div> -->
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 col-xs-12 table-responsive">
                                        <table id="example1" class="table table-striped table-condensed responsive-utilities">
                                            <thead class="bg-primary">
                                                <tr class="headings">
                                                    <th>Bill No</th>
                                                    <th>Reference</th>
                                                    <th>Amount</th>
                                                    <th>Phone</th>
                                                    <th>Name</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $payments = $this->db->select('a.*, b.customer_supplier_id, c.firstname, c.secondname, c.lastname')
                                                    ->from('mpesa_payments as a')
                                                    ->join('orders as b', 'a.ThirdPartyTransID = b.bill_no')
                                                    ->join('entitys as c', 'b.customer_supplier_id = c.entity_id')
                                                    ->order_by('mpesa_payment_id desc')
                                                    ->get()->result();
                                                foreach ($payments as $dt) {
                                                    $order = $this->db->where("bill_no = '$dt->ThirdPartyTransID' ")->get('orders')->row();
                                                ?>
                                                    <tr>
                                                        <td><a href="<?= site_url('business/sale_profile/' . $order->order_id) ?>"> <?= $dt->ThirdPartyTransID ?> </a></td>
                                                        <td><?= $dt->MpesaReceiptNumber ?></td>
                                                        <td><?= number_format($dt->Amount, 2) ?></td>
                                                        <td><?= $dt->PhoneNumber ?></td>
                                                        <td><?= $dt->firstname . ' ' . $dt->secondname . ' ' . $dt->lastname ?></td>
                                                        <td><?= $dt->payment_status ?></td>
                                                        <td><?= date('d M Y H:i:sa', strtotime($dt->TransactionDate)) ?></td>
                                                        <td>
                                                        <?php if($dt->payment_status == 'Unpaid') { ?>
                                                            <button type="button" class="btn btn-xs btn-rgd" onclick="reconcile_payment('<?= $dt->MpesaReceiptNumber ?>')" title="Reconcile Payment">Reconcile <i class="fa fa-refresh"></i></button>
                                                            <?php } else {?>
                                                                <button type="button" diabled class="btn btn-xs btn-rgs" title="Payment Reconciled">Reconciled <i class="fa fa-check"></i></button>
                                                            <?php }?>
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




<div class="modal fade" id="info_modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Information display</h5>
            </div>
            <div class="modal-body">
                <div class="form-content p-2" id="modal_data">

                </div>
            </div>
        </div>
    </div>
</div>


<script>
    function reconcile_payment(ref) {
        swal("Are you sure you want to reconcile this payment?", {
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
                            url: '<?php echo site_url('business/reconcile_mpesa_payment'); ?>',
                            type: 'POST',
                            data: { code : ref },
                            success: function(resp) {
                                console.log(resp);
                                if (resp.trim() == "success") {
                                    toastr["success"]("Transaction Reconciled!");
                                    setTimeout(function() {
                                    	location.reload();
                                    }, 3000);
                                } else if (resp.trim() == 'error') {
                                    toastr["error"]("Sorry!!, an error occured please try again.");
                                } else if (resp.trim() == 'caught') {
                                    toastr["error"]("Sorry!!, an error caught.");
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
    function add_row() {
        $rowno = $("#recipe_table tr").length;
        $rowno = $rowno + 1;
        $("#recipe_table tr:last").after("<tr id='row" + $rowno + "'>  " +
            "<td> " +
            "<select name='item[]' class='select2 form-control' id='item_" + $rowno + "' tabindex='-1' required style='width: 100%;' >" +
            "<option >Select item</option>"
            <?php foreach ($all_items as $itm) : ?> +
                "<option value='<?php echo $itm->item_id ?>' ><?php echo $itm->item_name ?></option>"
            <?php endforeach; ?> +
            "</select> " +
            "</td> " +
            "<td><input type='number' step='0.01' class='form-control' onchange='get_amount(" + $rowno + ")' onkeyup='get_amount(" + $rowno + ")' name='measurement[]' id='measurement_" + $rowno + "' required ></td> " +
            "<td><input step='0.01' onchange='set_amount(" + $rowno + ")' onkeyup='set_amount(" + $rowno + ")' class='form-control rm' name='amount[]' id='amount_" + $rowno + "' style='pointer-events: none;' required ></td> " +
            "<td><button type='button' class='btn btn-sm btn-default' onclick=delete_row('" + $rowno + "')><span class='fa fa-minus'></span></button></td> " +
            "</tr>");

        //$("#recipe_table tr:last").after(html);
        $(".select2").select2({
            allowClear: true
        });

        // refresh_table ();
    }

    function add_row2() {
        $rowno = $("#recipe_table2 tr").length;
        $rowno = $rowno + 1;
        $("#recipe_table2 tr:last").after("<tr id='row2" + $rowno + "'>  " +
            "<td> " +
            "<select name='item[]' class='select2_single form-control' id='item2_" + $rowno + "' tabindex='-1' required style='width: 100%;' >" +
            "<option >Select item</option>"
            <?php foreach ($all_items as $itm) : ?> +
                "<option value='<?php echo $itm->item_id ?>' ><?php echo $itm->item_name ?></option>"
            <?php endforeach; ?> +
            "</select> " +
            "</td> " +
            "<td><input type='number' step='0.01' class='form-control' name='measurement[]' id='measurement2_" + $rowno + "' required ></td> " +
            "<td><input type='number' step='0.01' onchange='set_amount2(" + $rowno + ")' onkeyup='set_amount2(" + $rowno + ")' class='form-control' name='amount[]' id='amount2_" + $rowno + "' style='pointer-events: none;' required ></td> " +
            "<td><button type='button' class='btn btn-sm btn-default' onclick=delete_row2('" + $rowno + "')><span class='fa fa-minus'></span></button></td> " +
            "</tr>");

        //$("#recipe_table tr:last").after(html);
        $(".select2").select2({
            allowClear: true
        });
    }
</script>

<script type="text/javascript">
    function delete_row(rowno) {
        $('#row' + rowno).remove();
        refresh_table();
    }

    function delete_row2(rowno) {
        $('#row2' + rowno).remove();
        refresh_table2();
    }

    function set_amount(e) {
        refresh_table();
    }

    function set_amount2(e) {
        refresh_table2();
    }
</script>

<script>
    function refresh_table() {
        var table = document.getElementById("recipe_table");
        var sumVal = 0;
        var percentage = $('#markup_percentage').val().trim();

        for (var i = 1; i <= table.rows.length; i++) {
            if (($("#amount_" + i).val()) != null) {
                sumVal = sumVal + Number($("#amount_" + i).val());
            }
        }

        if (typeof percentage !== undefined) {
            if (percentage !== '' && percentage !== null) {
                percentage = Number(percentage) + 100;
                var total = sumVal;
                // markup_price
                var marked_price = ((percentage / 100) * total).toFixed(2);
                $('#markup_price').val(marked_price);
                sumVal = Number(marked_price);
            }
        }

        $("#itemstotal").html('').html("Total " + sumVal.toFixed(2));

        console.log(sumVal.toFixed(2));
        console.log('MESSAGE: Success');
    }

    function set_total() {
        var markedprice = $('#markup_price').val();
        $("#itemstotal").html('').html("Total " + Number(markedprice).toFixed(2));
    }

    function set_total2() {
        var markedprice = $('#markup_price2').val();
        $("#itemstotal2").html('').html("Total " + Number(markedprice).toFixed(2));
    }

    function get_refresh_table() {
        var table = document.getElementById("recipe_table");
        var sumVal = 0;

        for (var i = 1; i <= table.rows.length; i++) {
            if (($("#amount_" + i).val()) != null) {
                sumVal = sumVal + Number($("#amount_" + i).val());
            }
        }

        return sumVal;
    }

    function refresh_table2() {
        var table = document.getElementById("recipe_table2");
        var sumVal = 0;
        var percentage = $('#markup_percentage2').val().trim();

        for (var i = 1; i <= table.rows.length; i++) {
            if (($("#amount2_" + i).val()) != null) {
                sumVal = sumVal + Number($("#amount2_" + i).val());
            }
        }

        if (typeof percentage !== undefined) {
            if (percentage !== '' && percentage !== null) {
                percentage = Number(percentage) + 100;
                var total = sumVal;
                // markup_price
                var marked_price = ((percentage / 100) * total).toFixed(2);
                $('#markup_price2').val(marked_price);
                sumVal = Number(marked_price);
            }
        }

        $("#itemstotal2").html('').html("Total " + sumVal.toFixed(2));

        console.log(sumVal.toFixed(2));
        console.log('MESSAGE2: Success');
    }

    $(function() {
        $('#recipe_form').on('submit', function(e) {
            /*for add item*/
            e.preventDefault();

            $.ajax({
                url: '<?php echo site_url(); ?>kitchen/make_recipe', //this is the submit URL
                type: 'POST',
                data: $('#recipe_form').serialize(),
                success: function(data) {
                    var obj = JSON.parse(data);
                    // console.log("resp: " + obj.resp);
                    // console.log("message: " + obj.message);
                    if (obj.resp == '1') {

                        success_sound();

                        swal({
                            icon: 'success',
                            title: 'Success',
                            text: obj.message
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 3000);
                    } else {

                        error_sound();

                        swal({
                            icon: 'warning',
                            title: 'Failed',
                            text: obj.message
                        });
                    }

                }
            });
        }); //end registration
    });
</script>

<script>
    function delete_recipe(code) {
        swal("Are you sure you want to delete ?", {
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
                        return;
                        break;

                    case "yes":
                        $.ajax({
                            url: '<?php echo site_url('kitchen/delete_recipe'); ?>',
                            type: 'POST',
                            data: {
                                data: code
                            },
                            success: function(output) {
                                console.log(output);
                                var obj = JSON.parse(output);
                                console.log("resp: " + obj.resp);
                                console.log("message: " + obj.message);
                                if (obj.resp == 1) {

                                    success_sound();

                                    swal({
                                        icon: 'success',
                                        title: 'Success',
                                        text: obj.message
                                    });
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 3000);
                                } else {

                                    error_sound();

                                    swal({
                                        icon: 'warning',
                                        title: 'Failed',
                                        text: obj.message
                                    });
                                }
                            }
                        });
                        break;

                    default:
                        swal("Got away safely!");
                }
            });
    }

    function get_recipe(e) {
        $.ajax({
            url: '<?php echo site_url('kitchen/get_recipe'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + e,
            success: function(resp) {
                $('#modal_data').html('').html(resp);
                $('#info_modal').modal('toggle');
            }
        });
    }

    function get_amount(e) {
        var itemid = $('#item_' + e).val();
        var measurement = $('#measurement_' + e).val();
        if (!itemid || itemid == null || itemid == '') {
            $('#amount_' + e).val(0);
            $('#measurement_' + e).val(0);
            swal({
                icon: 'error',
                title: 'Warning',
                text: 'Item must be selected'
            });
            return;
        }

        if (!measurement || measurement == null || measurement == '') {
            $('#amount_' + e).val(0);
            $('#measurement_' + e).val(0);
            swal({
                icon: 'error',
                title: 'Warning',
                text: 'Measurement must be filled'
            });
            return;
        }

        $.ajax({
            url: '<?php echo site_url('kitchen/get_price'); ?>',
            type: 'POST',
            cache: false,
            data: {
                id: itemid,
                measurement: measurement
            },
            success: function(resp) {
                $('#amount_' + e).val(resp);
                refresh_table();
            }
        });

    }

    function set_markup(e, cat = null) {
        var percentage = Number(e.value) + 100;
        var total = get_refresh_table();
        // markup_price
        var marked_price = ((percentage / 100) * total).toFixed(2);
        if (cat == 2) {
            $('#markup_price2').val(marked_price);
            refresh_table2();
        } else {
            $('#markup_price').val(marked_price);
            refresh_table();
        }

    }

    function get_edit_recipe(e) {
        $.ajax({
            url: '<?php echo site_url('kitchen/get_edit_recipe'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + e,
            success: function(resp) {
                $('#modal_data').html('').html(resp);
                $('#info_modal').modal('toggle');
            }
        });
    }
</script>