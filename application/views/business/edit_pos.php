<?php
$CI = &get_instance();
$shift = $this->db->where('active', 1)->get('work_shifts')->row();
$org = $this->db->where('org_id', 1)->get('orgs')->row();
$select_items = null;
$j = 0;
foreach ($all_items as $dt) {
    $select_items .= "<option value='" . $dt->item_id . "'> " . $dt->barcode . " " . $dt->item_name . " </option>";
}

foreach ($active_user as $usr) {
    $entity_id = $usr->entity_id;
    $firstname = $usr->firstname;
    $secondname = $usr->secondname;
    $lastname = $usr->lastname;
    $name = $usr->firstname . ' ' . $usr->secondname . ' ' . $usr->lastname;
    $profile_picture = $usr->profile_picture;
    $role_name = $usr->role_name;
    $org_name = $usr->org_name;
}
$print_session = date('dmYHis');
$header = $order_profile;

$order_id = $header->order_id;
$org_address = $header->org_address;
$customer_supplier_id = $header->customer_supplier_id;
$date_time = $header->date_time;
$payment_due = $header->payment_due;
$service_charge = $header->service_charge;
$tax_charge = $header->tax_charge;
$net_amount = $header->net_amount;
$discount = $header->discount;
$paid_status = $header->paid_status;
$entity_id = $header->entity_id;
$c_id = $header->customer_id;
$item_id = $header->customer_id;
$transaction_type_id = $header->transaction_type_id;
$payment_mode_id = $header->payment_mode_id;
$paid_amount = $header->paid_amount;
$paying_balance = $header->paying_balance;
$change_return = $header->change_return;
$narrative = $header->narrative;
$date_modified = $header->date_modified;
$time_stamp = $header->time_stamp;
$cashier_name = $header->firstname . ' ' . $header->secondname;
$phone = $header->phone;
$id_passport = $header->id_passport;
$email = $header->email;
$payment_mode_name = '';
$transaction_type_name = $header->transaction_type_name;
$customer_name = $header->customer_supplier_name;
#get customer_supplier details
$customer_supplier = $this->db->where('entity_id', $customer_supplier_id)->get('entitys')->row();
?>
<style>
    .my-form {
        border-top: none;
        border-left: none;
        border-right: none;
        border-color: #008394;
    }

    .my-color {
        color: #000;
    }

    .rm,
    td .select2-selection {
        border: none !important;
    }

    .td {
        min-width: 250px;
    }

    .large {
        font-weight: bold;
    }

    .input-sm,
    .select2-selection {
        height: 30px !important;
        font-size: 15px !important;
        line-height: 30px !important;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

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

                <div class="col-md-12 col-sm-12">

                    <div class="card card-outline mt-2">

                        <div class="card-body">
                         

                            <?php if (isset($_SESSION['shop_id'])) { ?>
                                <form class="form-horizontal form-label-left" id="place_order_form" method="post" enctype="multipart/form-data" onsubmit="return false;" onkeydown="return !(event.keyCode==13)">
                                    <input type="hidden" name="order_type" value="sale" required readonly>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="control-label" style="padding-top: 10px; display: none;">Date</label>
                                            <div style="padding-top: 10px; display: none;">
                                                <input type="date" class="form-control input-sm" readonly name="date_time" value="<?php echo date('Y-m-d'); ?>" required />
                                            </div>

                                            <input type="number" class="form-control input-sm" id="transaction_type" name="transaction_type_id" value="1" readonly required style="visibility: hidded; display: none;" />
                                            <?php if (isset($_SESSION['shop_id'])) : ?>
                                                <input type="number" class="form-control" id="store_id" name="store_id" value="<?= $_SESSION['shop_id'] ?>" readonly required style="visibility: hidded; display: none;" />
                                            <?php endif; ?>

                                        </div>

                                    </div>

                                    <div class="row">
                                    <div class="col-md-12">
                                        <h4><u>Edit Invoice</u></h4>
                                        Invoice Reference: <u><?= $order_profile->bill_no ?> </u>
                                        <br />
                                        Invoice Date: <u><?= date('d M Y', strtotime($order_profile->date_time)) ?></u>
                                        <br />
                                
                                    </div>
                                </div>
                                <br/>
                                    <div class="row" id="customer_details" >
                                        <div class="col-md-4" >
                                            <label class="">Select customer <span class="text text-danger">*</span> </label>
                                            <select class="select2 form-control" name="customer_id"  id="customer_id" required style="width: 100%">
                                                <option value="0" selected>Walk in customer</option>
                                                <?php
                                                $customers = $this->db->select('entity_id, firstname, secondname, lastname, phone, email')->from('entitys')->where("system_role = 4 ")->get()->result();
                                                foreach ($customers as $c) {
                                                ?>  <option value="<?php echo $c->entity_id ?>" <?php if ($c->entity_id==$c_id ) echo "selected = 'selected'"?>><?= $c->firstname . ' ' . $c->secondname . ' ' . $c->lastname ?></option>

                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
  
                                        <div class="col-md-4" >
                                            <label class="">Invoice Date <span class="text text-danger">*</span> </label>
                                            <input type="date" class="form-control input-sm"   name="invoice_date" id="invoice_date" value="<?= $order_profile->date_time ?>"  required>
                                        </div>
                                        <div class="col-md-4" >
                                            <label class="">Date Due<span class="text text-danger">*</span> </label>
                                            <input type="date" class="form-control input-sm" name="date_due" id="date_due" value="<?= $order_profile->date_due ?>"   required>
                                           
                                        </div>
 

                                    </div>

                                    <br />


                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 table-responsive">
                                            <table class="table table-bordered table-striped table-sm" id="order_table">
                                                <thead>
                                                    <tr id="row1">
                                                   
                                                    <td style="min-width: 70px;"><b>Product</b></td>
                                                   
                                                         <td style="min-width: 70px;"><b>Qty</b></td>
                                                        <td style="min-width: 100px;"><b>Unit Price</b></td>
                                                        <td style="min-width: 100px"><b>Disc(%)</b></td>
                                                        <td style="min-width: 100px"><b>Tax</b></td>
                                                        <td style="min-width: 120px"><b>Amount + Tax</b></td>
                                                        <td>
                                                            <button type="button" class="btn btn-default btn-xs" id="add_row_button" onclick="add_row(null)"><span class="fa fa-plus"></span></button>
                                                        </td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                                                $x = 1;
                                                foreach ($order_items as $dt) {
                                                    $x++;
                                                ?>
                                                    <tr id='row<?= $x ?>'>
                                                        <input type="hidden" name="is_editted[]" value="0" readonly required />
                                                        <input type="hidden" name="print_session[]" value="jipos" readonly required />
                                                        <td class="td">
                                                            <input name='item[]' type='hidden' class='rm form-control' id='item_<?= $x ?>' value='<?= $dt->item_id ?>' style='pointer-events: none;' required />
                                                            <input name='item_name[]' class='rm form-control' id='item_name<?= $x ?>' value="<?= $dt->item_name . ' - ' . $dt->barcode ?>" style='pointer-events: none;' required />
                                                        </td>
                                                        <td>
                                                            <input style="pointer-events: none;" class='rm form-control' onkeyup=qty(<?= $x ?>) onchange=qty(<?= $x ?>) name='qty[]' id='qty_<?= $x ?>' value='<?= $dt->qty ?>'>
                                                        </td>
                                                        <td>
                                                            <input type='text' class='rm form-control' onkeyup='set_amount(<?= $x ?>)' name='rate[]' id='rate_<?= $x ?>' value="<?= $dt->rate ?>" style="pointer-events: none;">
                                                            <input type='hidden' class='rm form-control' readonly id='rateb_<?= $x ?>' style='pointer-events: none;' value="<?= $dt->buying_price ?>">
                                                            <input type='hidden' class='rm form-control' readonly id='ratec_<?= $x ?>' name='buying_price[]' style='pointer-events: none;' value="<?= $dt->buying_price ?>">
                                                        </td>
                                                        <td><input type='text' class='rm form-control total' name='amount[]' id='amount_<?= $x ?>' style='pointer-events: none;' value="<?= $dt->discount ?>"></td>
                                                     
                                                        <td>
                                                            <input type='text' class='rm form-control tax' name='tax[]' id='tax_<?= $x ?>' style='pointer-events: none;' value="<?= $dt->tax_id ?>">
                                                            <input type='hidden' readonly class='rm form-control' id='taxrate_<?= $x ?>' style='pointer-events: none;' value="<?= $dt->tax_id ?>">
                                                        </td>
                       
                                                        <td><input type='text' class='rm form-control total' name='amount[]' id='amount_<?= $x ?>' style='pointer-events: none;' value="<?= $dt->amount ?>"></td>
                                                     
                                                        <td>
                                                            <button type="button" disabled class="btn btn-xs" title="Disabled"> <i class="fa fa-minus-circle"></i> </button>
                                                        </td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top: 20px  ; padding: 15px; background-color: aliceblue; border-radius: 5px; border: 2px solid #800000">
                                    <div class="col-md-12" style="float:right">
                                          <div class="col-md-4 pull-right">
                                            <label>Tax: </label>                                                                                                              
                                            <input type="text" readonly name="itemstax" id="itemstax" value="<?= $order_profile->tax_charge ?>"  class="money form-control input-sm" style="width: 100%;">
                                        </div>
                                        </div>
                                        <div class="col-md-4" hidden>
                                            <label>Discount: </label>
                                            <input type="text" readonly name="itemsdiscount" id="itemsdiscount" class="money form-control input-sm" style="width: 100%;">
                                        </div>
                                        <div class="col-md-12">
                                        <div class="col-md-4  pull-right">
                                            <label style="font-weight:900">Grand Total: </label>
                                            <input type="text" readonly name="total" id="itemstotal" value="<?= $order_profile->net_amount ?>" class="money form-control input-sm" style="width: 100%;">
                                        </div></div>
                                      
  
                                      
                                    
                                       
                                        <div class="col-md-12">
                                            <label>Invoice Note: <span class="text text-danger">*</span> </label>
                                            <textarea  height="150" name="narrative" id="narrative" required placeholder="Write something here..." class="form-control input-lg" style="width: 100%;"><?= $order_profile->narrative ?></textarea>

                                        </div>
                                        <div class="col-xs-12 col-md-12">
<br/>
                                            <p style="padding-right: 30px" id="action_buttons">
                                            <button type="submit" class="btn btn-app bg-primary btn-lg pull-right btnapp-rg " id="submit" title="Submit Data"><i class="fa fa-check-circle-o"></i> Update</button>
                                                </p>
                                        </div>
                                    </div>

                                </form>
                            <?php } else { ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <span class="text-danger fa fa-warning"> No selling point selected. Kindly click the button at the top-right to select your selling point. <i class="fa fa-external-link"></i> </span>
                                    </div>
                                </div>
                            <?php } ?>

                        </div><!-- /.card-body -->
                    </div>

                </div>

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->


<script>
    var user = 0;

    function add_customer() {
        // show the customer form
        if (user == 0) {
            $('#customer_details').removeAttr('hidden');
            user = 1;
        } else {
            $("#customer_details").attr("hidden", true);
            user = 0;
        }
        console.log("User: " + user);
    }

    function set_org(e) {
        $.ajax({
            url: '<?php echo site_url('data/set_org'); ?>',
            type: 'POST',
            cache: false,
            data: {
                id: e.value
            },
            success: function(html) {
                //$('#item_description').html(html);
                console.log("Response: " + html);
                location.reload();
            }
        });
    }
</script>

<script type="text/javascript">
    function get_stock(reag) {
        var searchtxt = reag.value;
        var searchtype = 1;
        //get the search type
        if (document.getElementById('search_type1').checked) {
            searchtype = document.getElementById('search_type1').value;
        } else if (document.getElementById('search_type2').checked) {
            searchtype = document.getElementById('search_type2').value;
        }
        console.log("Search text: " + searchtxt);
        console.log("Search type: " + searchtype);

        $.ajax({
            url: '<?php echo site_url('data/get_stock'); ?>',
            type: 'POST',
            cache: false,
            data: {
                stxt: searchtxt,
                stype: searchtype,
                spurpose: 'sale'
            },
            success: function(html) {
                //$('#item_description').html(html);
                console.log("Response: " + html);
                document.getElementById('x_content').innerHTML = html;
            }
        });
    }

    $(document).ready(function() {
        //get the general stock
        var searchtxt = '';
        var searchtype = 1;
        // $.ajax({
        //     url: '<?php echo site_url('data/get_stock'); ?>',
        //     type: 'POST',
        //     cache: false,
        //     data: { stxt : searchtxt, stype : searchtype },
        //     success: function(html){
        //         //$('#item_description').html(html);
        //         console.log("Response: " + html);
        //         document.getElementById('x_content').innerHTML = html;
        //     }
        // });
    });
</script>

<script type="text/javascript">
    function add_row(e) {
        //where 'e' is the item_id
        console.log("ItemID: " + e);

        $rowno = $("#order_table tr").length;
        $rowno = $rowno + 1;

        $("#order_table tr:last").after("<tr id='row" + $rowno + "' >  " +
            "<td class='td'> " +
            "<input type='hidden' name='is_editted[]' value='1' readonly required /> " +
            "<input type='hidden' name='print_session[]' value='<?= $print_session ?>' readonly required />" +
            "<td class='td'>" +
            "<select name='item[]' class='rm select2 form-control' onchange='select_item(" + $rowno + ")' id='item_" + $rowno + "' required style='width: 100%' >" +
            "<option value=''>Select item</option> <?= $select_items ?> " +
            "</select>" +
            
            "</td>" +   "<input name='item_name[]' class='rm form-control' id='item_name" + $rowno + "' style='pointer-events: none;'  required />" +
            "</td> " +
            "<td><input type='number' class='rm form-control' onkeyup=qty('" + $rowno + "') onchange=qty('" + $rowno + "') name='qty[]' id='qty_" + $rowno + "' value='1'></td> " +
            "<td> " +
            "<input type='text' class='rm form-control' onkeyup='set_amount(" + $rowno + ")' name='rate[]' id='rate_" + $rowno + "' style='pointer-events: none;' > " +
            "<input type='hidden' class='rm form-control' readonly id='rateb_" + $rowno + "' style='pointer-events: none;' >" +
            "<input type='hidden' class='rm form-control' readonly id='ratec_" + $rowno + "' name='buying_price[]' style='pointer-events: none;' >" +
            "</td> " +
            "<td> " +
            "<input type='text' class='rm form-control tax' name='tax[]' id='tax_" + $rowno + "' style='pointer-events: none;' >" +
            "<input type='hidden' readonly class='rm form-control' id='taxrate_" + $rowno + "' style='pointer-events: none;' >" +
            "</td> " +
            "<td><input type='text' class='rm form-control total' name='amount[]' id='amount_" + $rowno + "' style='pointer-events: none;' ></td> " +
            "<td><button type='button' class='btn btn-xs btn-rgd' title='Remove Item?' onclick=delete_row('" + $rowno + "')><span class='fa fa-minus'></span></button></td> " +
            "</tr>");

        if (e != null || e != 0) {
            //get item details
            $.ajax({
                url: '<?php echo site_url('data/specific_item'); ?>',
                type: 'POST',
                cache: false,
                data: 'data=' + e,
                success: function(data) {
                    console.log("Resp: " + data);
                    var obj = JSON.parse(data);
                    if (obj.data_control == '0') {
                        //no data available
                    } else {
                        //data available
                        //$("#item_"+e).val(obj.item_id);
                        var amountt = (obj.marked_price * (obj.tax_rate / 100)) + Number(obj.marked_price);
                        $("#barcode_" + $rowno).val(obj.barcode);
                        $("#item_" + $rowno).val(obj.item_id).change();
                        $("#item_name" + $rowno).val(obj.item_name + ' - ' + obj.barcode);
                        $("#qty_" + $rowno).val(1);
                        $("#rate_" + $rowno).val(obj.marked_price);
                        $("#rateb_" + $rowno).val(obj.marked_price);
                        $("#ratec_" + $rowno).val(obj.buying_price);
                        $("#tax_" + $rowno).val(obj.marked_price * (obj.tax_rate / 100));
                        $("#taxrate_" + $rowno).val(obj.marked_price * (obj.tax_rate / 100));
                        $("#amount_" + $rowno).val(amountt);
                        console.log("Cell Amount Value1: " + amountt);
                        console.log("Cell Amount Value2: " + $("#amount_" + $rowno).val());

                        refresh_table();
                    }
                }
            });
        } else {
            //do nothing
        }

        //$("#order_table tr:last").after(html);
        $(".select2").select2({
            placeholder: "Select a state",
            allowClear: true
        });

        //remove focus from the button
        //document.getElementById("add_row_button").blur(); 
        //focus on the input field
        //document.getElementById("barcode_"+$rowno).focus(); 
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
</script>

<script type="text/javascript">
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

    function get_this_item(e) {
        //search item by barcode
        var barcode = $("#barcode_" + e).val();

        if (event.keyCode === 13) {
            // Cancel the default action, if needed
            event.preventDefault();
            return false;
        }

        console.log("Search Barcode: " + barcode);
        if (barcode == null || barcode == '') {
            refresh_table();
            return;
        }
        $.ajax({
            url: '<?php echo site_url('data/search_barcode'); ?>',
            type: 'POST',
            cache: false,
            data: 'data=' + barcode,
            success: function(data) {
                console.log("Resp: " + data);
                var obj = JSON.parse(data);
                if (obj.data_control == '0') {
                    //no data available. reset form
                    //console.log("No data available: " + obj.data_control);
                    //alert('No data');
                } else {
                    //data available
                    // get barcode

                    var barcode = obj.barcode;

                    if (localStorage.getItem(barcode) === null) {
                        // set the item in session
                        sessionStorage.setItem(barcode, 1); // set the default qty of this item
                        sessionStorage.setItem('itemID' + obj.item_id, e); // set the row number of this item

                        // continue adding the new row
                        var amountt = (obj.marked_price * (obj.tax_rate / 100)) + Number(obj.marked_price);
                        //$("#barcode_"+e).val(obj.barcode);
                        $("#item_" + e).val(obj.item_id).change();
                        //$("#item_name"+e).val(obj.item_name);  
                        $("#qty_" + e).val(1);
                        $("#rate_" + e).val(obj.marked_price);
                        $("#rateb_" + e).val(obj.marked_price);
                        $("#tax_" + e).val(obj.marked_price * (obj.tax_rate / 100));
                        $("#amount_" + e).val(amountt);
                        //console.log("#amount_"+ e + $("#amount_"+e).val());

                        add_row(null);
                        refresh_table();
                    } else {
                        //just update the qty of existing item
                        var initialQty = localStorage.getItem(barcode);
                    }
                }
            }
        });
    }
</script>

<script>
    function select_item(e) {
        //alert(e);
        var itemid = $("#item_" + e).val();
        console.log("Search ItemID: " + itemid);
        if (itemid == null || itemid == '') {
            console.log("No search item...");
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
                    toastr["error"]('No data available');
                } else {
                    //data available
                    success_sound();
                    $("#qty_" + e).val(1);
                    // if (obj.batch_balance == 0) {
                    //     toastr["error"]('Stock Balance is ZERO. You must check and update your stock to proceed');
                    //     $("#qty_" + e).val(0);
                    // } else {
                    //     toastr["success"]('Batch balance is ' + obj.batch_balance);
                    //     $("#qty_" + e).val(1);
                    // }
                    // set max and min qty
                    // $("#qty_" + e).attr({
                    //     "max": obj.batch_balance,
                    //     "min": 1
                    // });
                    var amountt = (obj.marked_price * (obj.tax_rate / 100)) + Number(obj.marked_price);
                    $("#barcode_" + e).val(obj.barcode);
                    //$("#item_"+e).val(obj.item_id).change();
                    //$("#item_name"+e).val(obj.item_name);                     
                    $("#rate_" + e).val(obj.marked_price);
                    $("#rateb_" + e).val(obj.marked_price);
                    $("#taxid_" + e).val(obj.tax_rate);
                    $("#tax_" + e).val(obj.marked_price * (obj.tax_rate / 100));
                    $("#amount_" + e).val(amountt);
                    //console.log("#amount_"+ e + $("#amount_"+e).val());
                }
            }
        });

        setTimeout(function() {
            refresh_table();
        }, 2000);
    }
</script>

<script>
    function get_change_return(e) {
        var paidAmount = Number(e.value);
        var itemstotal = Number($("#itemstotal").val());
        
        var balance = paidAmount - itemstotal;
        if (balance < 0) {
            //kuna deficit, deni
            document.getElementById("btnSubmit").disabled = false;
            balance = balance * -1;
            $("#paying_balance").val(balance.toFixed(2));
            $("#change_return").val(0.00);

            //set transaction_type to cash sale
            $("#transaction_type").val(3);

        } else if (balance == 0) {
            //hakuna change
            document.getElementById("btnSubmit").disabled = false;
            $("#paying_balance").val(balance.toFixed(2));
            $("#change_return").val(0.00);

            //set transaction_type to cash sale
            $("#transaction_type").val(1);

        } else if (balance > 0) {
            //kuna change
            document.getElementById("btnSubmit").disabled = false;
            $("#paying_balance").val(0.00);
            $("#change_return").val(balance.toFixed(2));

            //set transaction_type to cash sale
            $("#transaction_type").val(1);
        }
    }
</script>


<script>
    $(function() {
        $('#place_order_form').on('submit', function(e) {
            /*for add item*/
            e.preventDefault();

            $('#submit').html('').html('Wait while updating <i class="fa fa-spinner"></i>');
            $("#submit").attr("disabled", true);

            var orgtype = '<?= $_SESSION['organizationtype'] ?>';

            $.ajax({
                url: '<?php echo site_url('business/update_sale_order/' . $order_profile->order_id); ?>', //this is the submit URL
                type: 'POST',
                data: $('#place_order_form').serialize(),
                success: function(data) {
                    console.log("Response: " + data);
                    var obj = JSON.parse(data);
                    //$('#alert').html(data);
                    console.log("resp: " + obj.resp);
                    console.log("message: " + obj.message);
                    console.log("print_option: " + obj.print_option);
                    if (obj.resp == '1') {
                        //success. then print receipt
                        success_sound();
                        
                        if(obj.print_option == 'Both') {
                            window.open("<?php echo site_url('business/sales_receipt/' . $order_profile->order_id); ?>", "receipt", "width=400, height=800");
                        } else if(obj.print_option == 'Captain Only') {
                            window.open("<?php echo site_url('business/sales_receipt_captain/' . $order_profile->order_id); ?>", "receipt", "width=400, height=800");
                        } else if(obj.print_option == 'Receipt Only') {
                            window.open("<?php echo site_url('business/sales_receipt_only/' . $order_profile->order_id); ?>", "receipt", "width=400, height=800");
                        } else {
                            window.open("<?php echo site_url('business/sales_receipt/' . $order_profile->order_id); ?>", "receipt", "width=400, height=800");
                        }

                        if (orgtype == 'Restaurant') {
                            // logout now
                            window.location.replace("<?= site_url('pages/pos_signin') ?>");
                        }

                    } else {

                        error_sound();
                        swal({
                            icon: 'error',
                            title: 'Error',
                            text: obj.message
                        });

                        $('#submit').html('').html('Update <span class="fa fa-check-circle-o"></span>');
                        $("#submit").removeAttr('disabled');
                    }
                    //action_buttons

                }
            });
        }); //end registration
    });
</script>

<script type="text/javascript">
    function refresh_table() {
        var table = document.getElementById("order_table");
        var sumTax = 0;
        var sumVal = 0;

        console.log("Table Length: " + table.rows.length);
        //get the total prices
        var tt = document.getElementsByClassName("total");
        for (var i = 0; i < tt.length; ++i) {
            if (typeof tt[i].value !== "undefined") {
                //names.push(elem[i].value);
                sumVal = sumVal + Number(tt[i].value);
            }
        }
        //get the total taxes
        var tax = document.getElementsByClassName("tax");
        var names = [];
        for (var i = 0; i < tax.length; ++i) {
            if (typeof tax[i].value !== "undefined") {
                //names.push(elem[i].value);
                sumTax = sumTax + Number(tax[i].value);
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
        // $("#paid_amount").val(grandTotal);
        $("#paid_amount").val(0.00); // make zero be default
        $("#paying_balance").val(grandTotal);
        // $("#change_return").val(0.00);

        //set transaction_type to cash sale
        // $("#transaction_type").val(1);
    }
</script>