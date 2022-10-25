<style>
    .td {
        width: 80px;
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

    /* .input-rg, .select2 {
        border: none !important;
    } */

    .input-sm,
    .select2-selection {
        height: 30px !important;
        font-size: 15px !important;
        line-height: 30px !important;
    }
</style>

<?php
$taxtypes = $this->db->query("SELECT * FROM tax_types ORDER BY tax_type_id DESC")->result();
$tax_types = null;
foreach ($taxtypes as $tps) $tax_types .= "<option value='" . $tps->tax_rate . "' > " . $tps->tax_type_name . " </option>";

date_default_timezone_set('Africa/Nairobi');

$select_items = null;
$j =0;
foreach ($all_items as $dt) {
    $select_items .= "<option value='" . $dt->item_id . "'> " . $dt->barcode . " " . $dt->item_name . " </option>";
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

                <?php if ($CI->permissions('purchase_add')) : ?>
                    <div class="col-md-12 col-sm-12">
                        <div class="card card-outline card-warning">
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form method="post" id="place_order_form" enctype="multipart/form-data">
                                    <input type="hidden" name="order_type" value="quote" required readonly>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="col-md-12">
                                                <label>Customer name <i class="text-danger">*</i></label>
                                                <select class="form-control select2 input-sm" name="cutomer_supplier_id" required>
                                                    <option value="">Select customer</option>
                                                    <?php
                                                    foreach ($buyers as $buyer) {
                                                        if ($buyer->entity_id == 0) continue;
                                                        echo '<option value="' . $buyer->entity_id . '" >  ' . $buyer->phone . ' - ' . $buyer->firstname . ' ' . $buyer->secondname . ' ' . $buyer->lastname . '  </option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-12">
                                                <label>Store/Shop <i class="text-danger">*</i></label>
                                                <select class="form-control input-sm" name="store_id" required>
                                                    <option value="">Select store/shop</option>
                                                    <?php
                                                    $stores = $this->db->get('orgs')->result();
                                                    $selected = null;
                                                    foreach ($stores as $org) {
                                                        if ($org->parent_org == null) continue;
                                                        if ($org->default_sp == 'yes') $selected = 'selected';
                                                        echo '<option value="' . $org->org_id . '" ' . $selected . ' >  ' . $org->org_name . '  </option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <input type="hidden" class="form-control" id="transaction_type" name="transaction_type_id" value="10" readonly required style="visibility: hidded; display: none;" />

                                        </div>
                                        <div class="col-md-6">
                                            <p style="padding-left: 35px; text-align: right;">
                                                Date: <?php echo date('d-m-Y'); ?>
                                                Time: <?php echo date('H:m:s'); ?>
                                            </p>
                                            <hr />
                                            <p style="padding-left: 35px; text-align: right;">
                                                <a href="<?php echo site_url('users/customers'); ?>" class="btn btn-default" style="border: 1px solid #1ABB9C;">Register customer <span class="fa fa-user"></span></a>
                                                <a href="<?php echo site_url('sys/add_item'); ?>" class="btn btn-default" style="border: 1px solid #1ABB9C;">Register a new item <span class="fa fa-plus"></span></a>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top: 30px;">
                                        <div class="col-md-12 table-responsive">
                                        <table class="table table-bordered table-striped table-sm" id="order_table">
                                                <thead>
                                                    <tr id="row1">
                                                        <td class="td" hidden><b>Barcode</b></td>
                                                        <td style="min-width: 100px;"><b>Item</b></td>
                                                        <td style="min-width: 70px;"><b>Qty</b></td>
                                                        <td style="min-width: 100px;"><b>Unit Price</b></td>
                                                        <td style="min-width: 100px"><b>Disc(%)</b></td>
                                                        <td style="min-width: 100px"><b>Tax</b></td>
                                                        <td style="min-width: 100px"><b>Amount + Tax</b></td>
                                                        <td>
                                                            <button type="button" class="btn btn-default btn-xs" id="add_row_button" onclick="add_row(null)"><span class="fa fa-plus"></span></button>
                                                        </td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr id="row2">
                                                        <td class="td" hidden>
                                                            <input name="barcode[]" autofocus type="text" class="rm form-control input-sm" id="barcode_2" onkeyup="get_this_item(2)" />
                                                        </td>
                                                        <td class="td">
                                                            <select name="item[]" class="rm select2 form-control input-sm" onchange="select_item(2)" id="item_2" required style="width: 100%">
                                                                <option value="">Select item</option>
                                                                <?= $select_items ?>
                                                            </select>
                                                        </td>
                                                        <td><input type="number" step="0.01" class="rm form-control input-sm" onkeyup=qty(2) onchange=qty(2) name="qty[]" id="qty_2" required value="1"></td>
                                                        <td>
                                                            <input type="text" class="rm form-control input-sm" onkeyup="qty(2)" onchange="qty(2)" name="rate[]" id="rate_2" required >
                                                            <input type="text" class="rm form-control input-sm" readonly id="rateb_2" name="rateb[]" style="display:none;">
                                                        </td>
                                                        <td><input type="number" step="0.01" class="rm form-control input-sm" onkeyup=qty(2) onchange=qty(2) name="disc[]" id="disc_2" value="0" max="100" min="0"></td>
                                                        <td>
                                                            <input type="text" class="rm form-control input-sm large" name="tax[]" id="tax_2" style="pointer-events: none;" />
                                                            <input type="hidden" readonly class="rm form-control input-sm large" name="taxid[]" id="taxid_2"/>
                                                        </td>
                                                        <td><input type="text" class="rm form-control input-sm large" name="amount[]" id="amount_2" style="pointer-events: none;" /></td>
                                                        <td><button type="button" class="btn btn-rgd btn-xs" onclick=delete_row(2)><span class="fa fa-minus"></span></button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="row" style="margin: 50px; padding: 15px; background-color: aliceblue; border-radius: 5px;">
                                        <div class="col-md-6">
                                            <label>Tax: <small>(In %)</small> </label>
                                            <input type="text" readonly name="itemstax" id="itemstax" class="money form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Total: </label>
                                            <input type="text" readonly name="total" id="itemstotal" class="money form-control">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <br />
                                            <p id="action_buttons">
                                                <button type="submit" class="btn btn-primary pull-right" id="submit" value="Submit">Submit</button>
                                            </p>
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


<!-- Create Invoice Modal -->
<div id="createInvoice" class="modal fade" role="dialog">
    <div class="modal-dialog" style="opacity: 0.9;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                <h4 class="modal-title">Add Item</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="create_invoice_form">

                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <label for="">Client <span class="text text-danger">*</span> </label>
                                <select class="select2 form-control" name="cutomer_supplier_id" required style="width: 100%">
                                    <option value="">Select client</option>
                                    <?php
                                    foreach ($buyers as $buyer) {
                                        if ($buyer->entity_id == 0) continue;
                                        echo '<option value="' . $buyer->entity_id . '" >  ' . $buyer->phone . ' - ' . $buyer->firstname . ' ' . $buyer->secondname . ' ' . $buyer->lastname . '  </option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <label for="">Amount paid <span class="text text-danger">*</span> </label>
                                <input type="number" name="paid_amount" id="paid_amount" class="form-control" required />
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <label for="">Paying balance </label>
                                <input type="number" name="paying_balance" id="paying_balance" class="form-control" />
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <label for="">Payment Mode <span class="text text-danger">*</span> </label>
                                <select class="select2 form-control" name="payment_mode_id" required style="width: 100%">
                                    <option value=""> Select payment mode </option>
                                    <?php
                                    foreach ($payment_modes as $pm) {
                                    ?>
                                        <option value="<?php echo $pm->payment_mode_id; ?>" <?php if ($pm->payment_mode_id == 2) echo "selected"; ?>> <?php echo $pm->payment_mode_name; ?> </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <label for="">Payment date <span class="text text-danger">*</span> </label>
                                <input type="date" class="form-control" name="date_time" required />
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <label for="">Payment due date </label>
                                <input type="date" class="form-control" name="payment_due" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <label for="">Paid status <span class="text text-danger">*</span> </label>
                                <p>
                                    Yes <span class="fa fa-check"></span> <input type="radio" name="paidStatus" id="paidStatus" value="1" checked="" required />
                                    &nbsp;&nbsp;&nbsp;
                                    No <span class="fa fa-close"></span> <input type="radio" name="paidStatus" id="paidStatus" value="0" />
                                </p>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <label for="">Narrative <span class="text text-danger">*</span> </label>
                                <textarea class="form-control" name="narrative" placeholder="Narrate here..."></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                <button type="submit" class="btn btn-success  pull-right"><span class="fa fa-plus"> Save</span></button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>


<script type="text/javascript">
    function select_item(e) {
        //alert(e);
        var itemid = $("#item_" + e).val();
        console.log("Search ItemID: " + itemid);
        if (itemid == null || itemid == '') {
            console.log("No item selected...");
            return;
        }

        $.ajax({
            url: '<?php echo site_url('data/specific_item'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + itemid,
            success: function(data) {
                console.log("Resp: " + data);
                var obj = JSON.parse(data);
                if (obj.data_control == '0') {
                    //no data available. reset form
                    console.log("No data available: " + obj.data_control);
                    //alert('No data');
                } else {
                    var amountt = (obj.marked_price * (obj.tax_rate / 100)) + Number(obj.marked_price);
                    $("#rate_" + e).val(obj.marked_price);
                    $("#rateb_" + e).val(obj.marked_price);
                    $("#taxid_" + e).val(obj.tax_rate);
                    $("#tax_" + e).val(Number(obj.marked_price) * (Number(obj.tax_rate) / 100));
                    $("#amount_" + e).val(amountt);
                    //console.log("#amount_"+ e + $("#amount_"+e).val());
                }
            }
        });
        // refresh_table();
        // setTimeout(qty(e), 4000);

        window.swal({
        title: "Checking...",
        text: "Please wait",
        showConfirmButton: false,
        allowOutsideClick: false
        });

        //using setTimeout to simulate ajax request
        setTimeout(() => {
        window.swal({
            title: "Finished!",
            showConfirmButton: false,
            timer: 1000
        });
        // now call this function
        qty(e);
        }, 2000);

    }

    function add_row() {

        $rowno = $("#order_table tr").length;
        $rowno = $rowno + 1;
        $("#order_table tr:last").after("<tr id='row" + $rowno + "'>" +
            "<td class='td' hidden>" +
            "<input name='barcode[]' type='text' class='rm form-control input-sm' id='barcode_" + $rowno + "' onkeyup='get_this_item(" + $rowno + ")' />" +
            "</td>" +
            "<td class='td'>" +
            "<select name='item[]' class='rm select2 form-control' onchange='select_item(" + $rowno + ")' id='item_" + $rowno + "' required style='width: 100%' >" +
            "<option value=''>Select item</option> <?= $select_items ?> " +
            "</select>" +
            "</td>" +
            "<td><input type='number' step='0.01' class='rm form-control input-sm' onkeyup=qty(" + $rowno + ") onchange=qty(" + $rowno + ") name='qty[]' id='qty_" + $rowno + "' value='1'></td>" +
            "<td>" +
            "<input type='text' class='rm form-control input-sm' onkeyup='set_amount(" + $rowno + ")' name='rate[]'  id='rate_" + $rowno + "' >" +
            "<input type='text' class='rm form-control input-sm' readonly id='rateb_" + $rowno + "' name='rateb[]' style='display:none;' >" +
            "</td>" +
            "<td><input type='number' step='0.01' class='rm form-control input-sm' onkeyup=qty(" + $rowno + ") onchange=qty(" + $rowno + ") name='disc[]' id='disc_" + $rowno + "' value='0'></td>" +
            "<td> " +
                "<input type='text' class='rm form-control input-sm large' name='tax[]' id='tax_" + $rowno + "' style='pointer-events: none;' >" +
                "<input type='hidden' readonly class='rm form-control input-sm large' name='taxid[]' id='taxid_" + $rowno + "'  >" +
            "</td>" +
            "<td><input type='text' class='rm form-control input-sm large' name='amount[]' id='amount_" + $rowno + "' style='pointer-events: none;' ></td>" +
            "<td><button type='button' class='btn btn-rgd btn-xs' onclick=delete_row(" + $rowno + ")><span class='fa fa-minus'></span></button></td>" +
            "</tr>");

        //$("#order_table tr:last").after(html);
        $(".select2").select2({
            allowClear: true
        });

        refresh_table();
    }
</script>

<script type="text/javascript">
    function delete_row(rowno) {
        $('#row' + rowno).remove();
        refresh_table();
    }
</script>

<script type="text/javascript">
    function set_amount(e) {
        var disc = $("#disc_" + e).val();
        var itemid = $("#item_" + e).val();
        var itemqty = Number($("#qty_" + e).val());
        var itemprice = Number($("#rate_" + e).val());
        var itemprice2 = Number($("#rateb_" + e).val());
        var itemtaxid = Number($("#taxid_" + e).val());
        var itemtax = Number($("#tax_" + e).val());
        var paidAmount = document.getElementById("paid_amount").value;
        var total = null;

        //check whether this amount is less than the marked price, then reassign the original value
        if (itemprice < itemprice2) {
            itemprice = itemprice2;
            $("#rate_" + e).val(itemprice2);
        }

        total = (itemprice + itemtax) * itemqty;

        $("#qty_" + e).val(itemqty);
        $("#tax_" + e).val(itemtax);
        $("#amount_" + e).val(total.toFixed(2));

        refresh_table();
    }
    
    function qty(e) {
        //get the qty and increase appropriately
        var disc = Number($("#disc_" + e).val());
        var itemqty = Number($("#qty_" + e).val());
        var itemprice = Number($("#rate_" + e).val());
        var itemtax = Number($("#tax_" + e).val());
        var itemtaxid = Number($("#taxid_" + e).val());
        var total = null;
        var discount = itemprice * (disc / 100);
        // new itemprice
        itemprice = itemprice - discount;
        itemtax = itemprice * itemqty * itemtaxid / 100;
        total = ((itemprice * (itemtaxid / 100)) + itemprice) * itemqty;
        $("#tax_" + e).val(itemtax);
        $("#amount_" + e).val(total.toFixed(2));

        refresh_table();
    }
</script>

<script type="text/javascript">
    function refresh_table() {
        var table = document.getElementById("order_table");
        var sumTax = 0;
        var sumVal = 0;
        var sumDiscount = 0;

        console.log("Table Length: " + table.rows.length);
        for (var i = 1; i <= table.rows.length; i++) {
            if ($("#amount_" + i).val() != null) {
                console.log("#Amount_" + i + " : " + $("#amount_" + i).val());
                console.log("#Tax_" + i + " : " + ($("#tax_" + i).val()));
                console.log("#Disc_" + i + " : " + ($("#disc_" + i).val()));
                sumVal = sumVal + Number($("#amount_" + i).val());
                sumTax = sumTax + Number($("#tax_" + i).val());
            }
        }
        $("#itemstotal").val(sumVal.toFixed(2));
        $("#itemstax").val(sumTax.toFixed(2));
        console.log(sumVal.toFixed(2));
        console.log(sumTax.toFixed(2));
        console.log('MESSAGE: Success');

        //update then payment part too
        var grandTotal = (sumVal + sumTax).toFixed(2);
        console.log("Grand Total: " + grandTotal);
        document.getElementById("submit").disabled = false;
        // $("#paid_amount").val(grandTotal);
        // $("#paying_balance").val(0.00);
        // $("#change_return").val(0.00);

        //set transaction_type to cash sale
        // $("#transaction_type").val(1);
    }
</script>

<script type="text/javascript">
    function get_item(e) {
        var item = e.value;
        console.log("Search: " + item);
        $.ajax({
            url: '<?php echo site_url('data/search_item'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + item,
            success: function(html) {
                $('#item_description').html(html);
            }
        });
    }
</script>

<script>
    function get_change_return(e) {
        var paidAmount = Number(e.value);
        var itemstotal = Number($("#itemstotal").val());
        var balance = paidAmount - itemstotal;
        if (balance < 0) {
            //kuna deficit
            document.getElementById("submit").disabled = false;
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
        $('#place_order_form').on('submit', function(e) {
            /*for add item*/
            // alert("Hello world!");
            e.preventDefault();

            $('#submit').html('').html('Wait while processing <i class="fa fa-spinner"></i>');
            $("#submit").attr("disabled", true);

            $.ajax({
                url: '<?php echo site_url(); ?>business/place_order', //this is the submit URL
                type: 'POST',
                data: $('#place_order_form').serialize(),
                success: function(data) {
                    console.log("Response: " + data);
                    var obj = JSON.parse(data);
                    if (obj.resp == '1') {
                        // success

                        success_sound();
                        swal({
                            icon: 'success',
                            title: 'Success',
                            text: 'Transaction complete'
                        });
                        setTimeout(
                            window.location.replace("<?php echo site_url('business/quote_profile/'); ?>" + obj.last_id),
                            4000);
                        $("#submit").removeAttr('disabled');

                    } else {
                        error_sound();
                        swal({
                            icon: 'error',
                            title: 'Error',
                            text: obj.message
                        });

                        $('#submit').html('').html('Submit');
                        $("#submit").removeAttr('disabled');
                    }
                    //action_buttons

                }
            });
        }); //end registration
    });
</script>