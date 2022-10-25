<?php
$x = 0;
$op = $order_profile;
$x++;
$order_id = $op->order_id;
$bill_no = $op->bill_no;
$customer_supplier_id = $op->customer_supplier_id;
$customer_name = $op->customer_supplier_name;
$date_time = $op->date_time;
$service_charge = $op->service_charge;
$tax_charge = $op->tax_charge;
$net_amount = $op->net_amount;
$paid_amount = $op->paid_amount;
$paying_balance = $op->paying_balance;
$change_return = $op->change_return;
$discount = $op->discount;
$payment_mode_id = $op->payment_mode_id;
$transaction_type_name = $op->transaction_type_name;
$paid_status = $op->paid_status;
$time_stamp = $op->time_stamp;
$cashier_name = $op->firstname . ' ' . $op->secondname;

$taxtypes = $this->db->query("SELECT * FROM tax_types")->result();
$tax_types = null;
foreach ($taxtypes as $tps) $tax_types .= "<option value='" . $tps->tax_rate . "' > " . $tps->tax_type_name . " </option>";
#if($x < 1) redirect($this->session->userdata('referred_from'));
?>
<style>
    .td {
        width: 350px;
    }

    .item_div {
        background-color: #1ABB9C;
    }

    #item_description {
        padding: 15px;
        color: #fff;
    }

    .money {
        font-size: 25px !important;
        font-weight: bold;
    }

    .tdh {
        width: 60px;
        display: none;
    }

    .hide {
        display: none;
    }

    .noHover {
        pointer-events: none;
    }

    .input-sm,
    .select2-selection {
        height: 30px !important;
        font-size: 15px !important;
        line-height: 30px !important;
    }
</style>

<?php
$CI = &get_instance();
?>

<script>
    $(function() {
        success_sound();
    });
</script>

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

                <?php if ($CI->permissions('purchase_edit')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card direct-chat direct-chat-warning">
                            <div class="card-header">
                                <h3 class="card-title">Business | Purchase | <?= $transaction_type_name; ?></h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form method="post" id="update_order_form" enctype="multipart/form-data">
                                    <div class="row">

                                        <div class="col-md-6">
                                            <label>Supplier name</label>
                                            <select class="select2 form-control" name="cutomer_supplier_id" required>
                                                <option value="">Select supplier</option>
                                                <?php
                                                foreach ($buyers as $buyer) {
                                                    if ($buyer->entity_id == 0) continue;
                                                ?>
                                                    <option value="<?= $buyer->entity_id; ?>" <?php if ($buyer->entity_id == $customer_supplier_id) echo "selected"; ?>>
                                                        <?= $buyer->phone . ' - ' . $buyer->firstname . ' ' . $buyer->secondname . ' ' . $buyer->lastname; ?>
                                                    </option>';
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="col-md-6" hidden>
                                            <label>Date</label>
                                            <input type="hidden" class="form-control" readonly name="date_time" value="<?= date('Y-m-d'); ?>" required />
                                            <input type="hidden" class="form-control" name="transaction_type_id" value="9" readonly required />
                                        </div>

                                        <div class="col-md-6">
                                            <p style="text-align: right;">
                                                <b>Reference: </b> <?= $bill_no; ?> <br />
                                                <b>Cashier: </b> <?= $cashier_name; ?> <br />
                                                <b>Transaction Type: </b> <?= $transaction_type_name; ?> <br />
                                                <b>Date Time: </b> <?= $time_stamp; ?> <br />
                                            </p>
                                        </div>

                                        <div class="col-md-12">
                                            <!-- <button type="button" class="btn btn-default" data-toggle="modal" data-target="#createInvoice" style="border: 1px solid #4608AD; margin-left: 50px;" >New invoice <span class="fa fa-globe"></span></button> -->
                                            <!-- <button type="button" onclick="window.open('<?= site_url('business/purchase_invoice/' . $order_id); ?>','invoice','width=1000, height=480')" class="btn btn-default" style="border: 1px solid red;">Print invoice <span class="fa fa-print"></span></button> -->
                                            <!-- <a href="<?= site_url('business/purchase_invoice/' . $order_id); ?>" class="btn btn-default" style="border: 1px solid red;">Print invoice <span class="fa fa-print"></span></a> -->
                                            <a href="<?= site_url('sys/add_item'); ?>" class="btn btn-default" style="border: 1px solid #000;">Add Item <span class="fa fa-plus"></span></a>
                                            <a href="<?= site_url('business/new_lpo'); ?>" class="btn btn-default" style="border: 1px solid #1ABBA7;">New LPO <span class="fa fa-shopping-cart"></span></a>
                                        </div>

                                    </div>

                                    <div class="row" style="border-top: 1px solid #DDDDDD; margin-top: 30px;">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped" id="order_table">
                                                <thead>
                                                    <tr id="row1">
                                                        <td class="td"><b>Item</b></td>
                                                        <td><b>Qty</b></td>
                                                        <td><b>Unit Price</b></td>
                                                        <td><b>Tax (%)</b></td>
                                                        <td><b>Amount</b></td>
                                                        <td>
                                                            <button type="button" class="btn btn-default btn-xs" onclick="add_row()" title="Add Row"><span class="fa fa-plus"></span></button>
                                                        </td>
                                                    </tr>
                                                </thead>

                                                <?php
                                                $x = 1;
                                                foreach ($order_items as $itm) {
                                                    $x++;
                                                ?>
                                                    <tr id="row<?= $x; ?>">
                                                        <td class="td">
                                                            <select name="item[]" class="select2 form-control noHover" onchange="set_qty(<?= $x; ?>)" id="item_<?= $x; ?>" readonly required>
                                                                <option value="<?= $itm->item_id; ?>"> <?= $itm->item_name; ?> </option>
                                                                <?php
                                                                foreach ($all_items as $item) {
                                                                ?>
                                                                    <option value="<?= $item->item_id; ?>" <?php if ($itm->item_id == $item->item_id) echo "selected"; ?>> <?= $item->item_name . ' ' . $item->barcode; ?> </option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td><input type="number" class="form-control input-sm" onchange="qty(<?= $x; ?>)" name="qty[]" id="qty_<?= $x; ?>" value="<?= $itm->qty; ?>" /></td>
                                                        <td>
                                                            <input type="number" step="0.01" class="form-control input-sm" onkeyup="set_amount(<?= $x; ?>)" name="rate[]" id="rate_<?= $x; ?>" value="<?= $itm->rate; ?>" />
                                                            <input type="number" step="0.01" class="form-control input-sm" id="rateb_<?= $x; ?>" readonly style="display: none; visibility: hidden;" value="<?= $itm->selling_price; ?>" />
                                                        </td>
                                                        <td>
                                                            <select class="form-control input-sm" name="tax[]" id="tax_<?= $x; ?>" onchange="qty(<?= $x; ?>)" required>
                                                                <?php foreach ($taxtypes as $ps) : ?>
                                                                    <option value="<?= $ps->tax_rate; ?>" <?php if ($ps->tax_rate == $itm->tax_id) echo "selected"; ?>> <?= $ps->tax_type_name; ?> </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </td>
                                                        <td><input type="text" class="form-control input-sm" readonly name="amount[]" id="amount_<?= $x; ?>" value="<?= $itm->rate * $itm->qty; ?>" /></td>
                                                        <td><button class="btn btn-rgd btn-xs" type="button" onclick="delete_row(<?= $x; ?>)" title="Remove Row"><span class="fa fa-minus"></span></button></td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="row" style="margin: 50px; padding: 15px; background-color: aliceblue; border-radius: 5px;">
                                        <div class="col-md-6">
                                            <label>Tax: <small>(In %)</small> </label>
                                            <input type="text" readonly name="itemstax" id="itemstax" class="money form-control" value="<?= $tax_charge ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Total: </label>
                                            <input type="text" readonly name="total" id="itemstotal" class="money form-control" value="<?= $net_amount; ?>">
                                        </div>
                                        <div class="col-md-12">
                                            <label>Move to purchase order? <br /><small>This is to change the status of the order to continue with the purchasing process. If <code>yes</code>, this order will be moved to purchase list</small> </label>
                                            <p>
                                                <label><input type="radio" name="move_transaction" value="Yes" required /> Yes </label>
                                                <br />
                                                <label><input type="radio" name="move_transaction" value="No" checked required /> No </label>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <!-- <input type="button" class="btn btn-danger pull-right m-2" onclick="window.open('<?= site_url('business/purchase_receipt/' . $order_id); ?>','receipt','width=400, height=800')" value="Print LPO" /> -->
                                            <input type="button" class="btn btn-danger pull-right m-2" onclick="window.open('<?= site_url('business/lpo_print/' . $order_id); ?>','receipt','width=900')" value="Print LPO" />
                                            <input type="submit" class="btn btn-primary pull-right m-2" id="submit" value="Update" />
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


<script type="text/javascript">
    var $rowno = <?= $x ?>;

    function add_row() {
        // $rowno = $("#order_table tr").length;

        $rowno = $rowno + 1;
        console.log($rowno);
        //return;

        //$rowno=$rowno+1;
        $("#order_table tr:last").after("<tr id='row" + $rowno + "'>  " +
            "<td class='td'> " +
            "<select name='item[]' class='select2 form-control' onchange='set_qty(" + $rowno + ")' id='item_" + $rowno + "' tabindex='-1' required >" +
            "<option ></option>"
            <?php foreach ($all_items as $itm) : ?> +
                "<option value='<?= $itm->item_id ?>' ><?= $itm->item_name . ' ' . $itm->barcode; ?></option>"
            <?php endforeach; ?> +
            "</select> " +
            "</td> " +
            "<td><input type='number' class='form-control input-sm' onchange=qty('" + $rowno + "') name='qty[]' id='qty_" + $rowno + "' value='1' ></td> " +
            "<td> " +
            "<input type='text' class='form-control input-sm' onkeyup='set_amount(" + $rowno + ")' name='rate[]' id='rate_" + $rowno + "' > " +
            "<input type='text' class='form-control input-sm' readonly id='rateb_" + $rowno + "' style='display:none;' >" +
            "</td> " +
            "<td> " +
            "<select class='form-control input-sm' name='tax[]' onchange='qty(" + $rowno + ")' id='tax_" + $rowno + "' tabindex='-1' required>" +
            "<?php foreach ($taxtypes as $tps) {
                    $xxx = 1; ?>" +
            "<option value='<?= $tps->tax_rate; ?>'  <?php if ($xxx == 1) echo 'selected'; ?>  > <?= $tps->tax_type_name; ?> </option>" +
            "<?php $xxx++;
                } ?>" +
            "</select> " +
            "</td> " +
            "<td><input type='text' class='form-control input-sm' name='amount[]' id='amount_" + $rowno + "' readonly></td> " +
            "<td><button type='button' class='btn btn-rgd btn-xs' onclick=delete_row('" + $rowno + "')><span class='fa fa-close'></span></button></td> " +
            "</tr>");

        //$("#order_table tr:last").after(html);
        $(".select2").select2({
            allowClear: true
        });
    }
</script>

<script type="text/javascript">
    function delete_row(rowno) {
        console.log("Row No: " + rowno);
        $('#row' + rowno).remove();

        refresh_table();
    }
</script>

<script>
    function set_qty(e) {
        var itemID = $("#item_" + e).val();
        console.log("Search: " + itemID);
        $.ajax({
            url: '<?= site_url('data/specific_item'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + itemID,
            success: function(data) {
                console.log("Response: " + data);
                var obj = JSON.parse(data);

                // $("#item_"+$rowno).val(obj.item_id).change();
                // $("#item_name"+$rowno).val(obj.item_name);  
                // $("#qty_"+$rowno).val(1);
                // $("#rate_"+$rowno).val(obj.marked_price);
                // $("#rateb_"+$rowno).val(obj.marked_price);
                // $("#tax_"+$rowno).val(obj.marked_price * (obj.tax_rate/100));
                $("#tax_" + $rowno).val(obj.tax_rate);
                //$("#amount_"+$rowno).val(amountt);

                refresh_table();
            }
        });
    }
</script>

<script type="text/javascript">
    function set_amount(e) {
        var rate = Number($("#rate_" + e).val());
        var qty = Number($("#qty_" + e).val());
        var tt = rate * qty;
        var tax = $("#tax_" + e).val();
        var ttax = (tt * (tax / 100));
        var total = ttax + tt;

        // console.log("Rate: " + rate);
        // console.log("QTY: " + qty);
        // console.log("Tax: " + tax);
        // console.log("TT Amount: " + total);

        $("#amount_" + e).val(Number(total));
        $("#itemstax").val(Number(ttax));

        refresh_table();
    }

    function qty(e) {
        //get the qty and increase appropriately
        var itemqty = Number($("#qty_" + e).val());
        var itemprice = $("#rate_" + e).val();
        var tax = Number($("#tax_" + e).val());
        if (itemprice != 0 || itemprice != null || itemprice != '') {
            itemprice = Number($("#rate_" + e).val());
            console.log("Itemprice: " + itemprice);
        } else {
            itemprice = 0;
        }
        var total = 0.00;
        total = (itemprice * itemqty) * ((tax + 100) / 100);
        $("#amount_" + e).val(total.toFixed(2));

        console.log(itemqty + " : " + itemprice + " : TT = " + total);

        refresh_table();

        //to balance the second part of footer section
        var paidAmount = Number($("#paid_amount").val());
        var itemstotal = Number($("#itemstotal").val());
        var balance = paidAmount - itemstotal;
        if (balance < 0) {
            //kuna deficit
            //document.getElementById("submit").disabled = true; 
            balance = balance * -1;
            $("#paying_balance").val(balance.toFixed(2));
            $("#change_return").val(0.00);

        } else if (balance == 0) {
            //hakuna change
            // document.getElementById("submit").disabled = false;
            $("#paying_balance").val(balance.toFixed(2));
            $("#change_return").val(0.00);

        } else if (balance > 0) {
            //kuna change
            //document.getElementById("submit").disabled = false;
            $("#paying_balance").val(0.00);
            $("#change_return").val(balance.toFixed(2));
        }

    }
</script>
<script type="text/javascript">
    function refresh_table() {
        var table = document.getElementById("order_table");
        var sumTax = 0;
        var sumVal = 0;

        for (var i = 1; i <= table.rows.length; i++) {

            if (($("#amount_" + i).val()) != null) {
                sumVal = sumVal + Number($("#amount_" + i).val());
                sumTax = sumTax + Number($("#tax_" + i).val());
            }
        }
        $("#itemstotal").val(sumVal.toFixed(2));
        $("#itemstax").val(sumTax.toFixed(2));

        //console.log("Table Length: " + table.rows.length);
        //console.log("Total Sum: " + sumVal.toFixed(2));
        //console.log(sumTax.toFixed(2));
        console.log('Table Refreshed Successful');
    }
</script>

<script type="text/javascript">
    function get_item(e) {
        var item = e.value;
        console.log("Search: " + item);
        $.ajax({
            url: '<?= site_url('data/search_item'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + item,
            success: function(html) {
                $('#item_description').html(html);
            }
        });
    }

    function select_item(e) {
        //alert(e);
    }
</script>

<script>
    function get_change_return(e) {
        var paidAmount = Number(e.value);
        var itemstotal = Number($("#itemstotal").val());
        var balance = paidAmount - itemstotal;
        if (balance < 0) {
            //kuna deficit
            document.getElementById("submit").disabled = true;
            balance = balance * -1;
            $("#paying_balance").val(balance.toFixed(2));
            $("#change_return").val(0.00);

        } else if (balance == 0) {
            //hakuna change
            document.getElementById("submit").disabled = false;
            $("#paying_balance").val(balance.toFixed(2));
            $("#change_return").val(0.00);

        } else if (balance > 0) {
            //kuna change
            document.getElementById("submit").disabled = false;
            $("#paying_balance").val(0.00);
            $("#change_return").val(balance.toFixed(2));

        }
    }
</script>

<script>
    $(function() {
        $('#update_order_form').on('submit', function(e) {
            /*for add item*/
            e.preventDefault();
            console.log("Something posted");
            $.ajax({
                url: "<?= site_url('business/update_order/' . $order_id); ?>", //this is the submit URL
                type: 'POST',
                data: $('#update_order_form').serialize(),
                success: function(data) {
                    console.log("Response: " + data);
                    var obj = JSON.parse(data);
                    //$('#alert').html(data);
                    console.log("resp: " + obj.resp);
                    console.log("message: " + obj.message);
                    if (obj.resp == '1') {
                        //success. then print receipt
                        swal({
                            icon: 'success',
                            title: 'Success',
                            text: 'Transaction complete'
                        });

                        // refresh page
                        setTimeout(
                            location.reload(), 
                        3000);

                    }
                    //action_buttons

                }
            });
        }); //end registration
    });
</script>