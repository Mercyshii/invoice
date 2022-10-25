<?php

$CI = &get_instance();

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
// find any active shift
$shift = $this->db->where('active', 1)->get('work_shifts')->row();
$org = $this->db->where('org_id', 1)->get('orgs')->row();
$select_items = null;
$j = 0;
foreach ($all_items as $dt) {
    $select_items .= "<option value='" . $dt->item_id . "'> " . $dt->barcode . " " . $dt->item_name . " </option>";
}

?>
<!DOCTYPE html>
<html class="desktop landscape" data-react-helmet="lang" lang="en-US">
    <head>
        <meta charset="utf-8"><meta content="width=device-width,initial-scale=1,user-scalable=no" name="viewport">
        

        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/invoice.css">


    
    <link href="https://cdn.invoicesimple.com/static/js/main.1b6a2a3a.js" rel="preload" as="script">
    <link href="/static/js/locale2.057bafac.chunk.js" rel="preload" as="script">
</head>
    <body class="app-theme" data-react-helmet="class">
        <div id="modal">

        </div>
        <div id="app">
            <div class="app">

    <div class="spacer">

    </div>
    <div class="invoice-detail edit invoice-detail-draft invoice-loading">
        <div class="container">
    <div class="row">
        <div class="col-lg-9">
        <div class="invoice-actions d-print-none">
    <div class="btn-group btn-group-edit" role="group" aria-label="View Edit Invoice">
    <button class="btn btn-view" type="button" >HOME</button>
</div>

</div>
<div class="invoice-container">
    <div class="invoice-detail-accent" style="background-color:#333"></div><div class="invoice-detail-body">
        <div class="invoice-detail-title content-block">
            <div class="d-flex justify-content-between">
                <div class="invoice-title">
                    <h2>
                    <input type="text" value="Invoice" id="invoice-title"name="invoice-title" placeholder="Invoice">
            </h2>
            </div>
    <div class="invoice-logo">
        <div class="photo-drop" data-testid="photo-drop">
            <div class="photo-drop-zone">
                <input type="file"   style="display:none" tabindex="-1">
                <div class="dropzone-symbols">

<span>upload Logo</span>

<span class="guide-message">
    <b>Add your logo</b>
</span>
</div>
</div>
</div>
</div>
</div>
</div>
    <div class="invoice-detail-header content-block">
        <div class="row"><div class="col-md invoice-address invoice-address-company">
            <h3>From</h3>
            <form>
                <div class="input-with-label-wrapper">
                    <div class="label">
    <label for="invoice-company-name">Name</label>
</div>
<div class="content">
    <input type="text" value="" id="invoice-company-name"  name="invoice-company-name" placeholder="Business Name" autocomplete="organization">
</div>
</div>
<div class="input-with-label-wrapper">
    <div class="label">
        <label for="invoice-company-email">Email</label></div><div class="content"><div class="text-with-icon w-100">
            <input type="email" value="" id="invoice-company-email" name="invoice-company-email" placeholder="name@business.com" autocomplete="email" class="invoice-company-email">
        </div>
    </div>
</div>
<div class="input-with-label-wrapper">
    <div class="label with-baseline">
        <label for="invoice-company-address1">Address</label>
    </div>
    <div class="content">
        <div>
        <input type="text" value="" id="invoice-company-address1" name="invoice-company-address1" placeholder="Street" autocomplete="street-address">
    </div>
</div>
</div>
<div class="input-with-label-wrapper">
    <div class="label">
        <label for="invoice-company-phone">Phone</label>
    </div>
    <div class="content">
        <input type="text" value="" id="invoice-company-phone" name="invoice-company-phone" placeholder="(123) 456 789" autocomplete="tel" data-selector="invoice-company-phone-input">
    </div>
</div>
<div class="input-with-label-wrapper">
    <div class="label with-baseline">
        <label for="invoice-company-business-number" title="Business Number">Business Number</label></div><div class="content">
            <input type="text" value="" id="invoice-company-business-number" name="invoice-company-business-number" placeholder="E.g. 123-45-6789">
        </div>
    </div>
</form>
</div>
<div class="col-md invoice-address invoice-address-client">
    <h3>To</h3><div class="input-with-label-wrapper">
        <div class="label">
            <label for="invoice-client-name">Name</label>
        </div>
        <div class="content"><div class="client-suggest">
            <div class="react-autosuggest__container" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-owns="react-autowhatever-1">
                <input type="text" value="" id="invoice-client-name"placeholder="Client Name" autocomplete="off" class="react-autosuggest__input" aria-autocomplete="list" aria-controls="react-autowhatever-1">
                <div class="react-autosuggest__suggestions-container" id="react-autowhatever-1" role="listbox">

                </div>
            </div>
        </div>
    </div>
</div>
<div class="input-with-label-wrapper">
    <div class="label">
        <label for="invoice-client-email">Email</label>
    </div>
    <div class="content">
        <div class="text-with-icon w-100">
            <input type="email" value="" id="invoice-client-email"name="invoice-client-email" placeholder="name@client.com" autocomplete="off" class="invoice-client-email">
        </div>
    </div>
</div>
<div class="input-with-label-wrapper">
    <div class="label with-baseline">
        <label for="invoice-client-address1">Address</label>
    </div>
    <div class="content"><div><input type="text" value="" id="invoice-client-address1" name="invoice-client-address1" placeholder="Street" autocomplete="">
    </div>
</div>
</div>
<div class="input-with-label-wrapper">
    <div class="label">
        <label for="invoice-client-phone">Phone</label>
    </div><div class="content"><input type="text" value="" id="invoice-client-phone"  name="invoice-client-phone" placeholder="(123) 456 789" autocomplete="" data-selector="invoice-client-phone-input">
    </div>
</div>
</div>
</div>
</div>
<hr class="divider lite margin">
<div class="invoice-detail-terms content-block">
    <div class="row"><div class="col-md-6 invoice-address invoice-address-terms">
        <div class="input-with-label-wrapper"><div class="label with-baseline">
            <label for="invoice-number" class="invoice-number-label">Number</label>
        </div>
        <div class="content">
            <div class="text-with-icon input-with-error"><input type="text" value="INV0001" id="invoice-number"  placeholder="INV0000" class="invoice-number" maxlength="16">
            </div></div>
        </div>
        <div class="input-with-label-wrapper">
            <div class="label"><span>Date</span>
            </div>
            <div class="content">
                <div class="react-datepicker-wrapper">
                    <div class="react-datepicker__input-container"><input type="text" value="Oct 6, 2022" id="invoice-date"  name="invoice-date" class="invoice-detail-date">
                    </div></div>
                </div>
                </div>
                <div class="input-with-label-wrapper">
                    <div class="label"><span>Terms</span>
                    </div><div class="content">
                        <div class="css-2b097c-container" id="invoice-terms-input">
                            <div class="react-select__control css-1g3kglk-control">
                            <div class="react-select__value-container react-select__value-container--has-value css-i1bytc">
                                <div class="react-select__single-value css-1neebod-singleValue">Due On Receipt</div>
                                <div class="css-lwf51m">
                                    <div class="react-select__input" style="display:inline-block">
                                        <input type="text" value="" id="react-select-2-input" autocomplete="off" aria-autocomplete="list" autocapitalize="none" autocorrect="off" spellcheck="false" style="box-sizing:content-box;width:2px;background:0 center;border:0;font-size:inherit;opacity:1;outline:0;padding:0;color:inherit" tabindex="0">
                                        <div style="position:absolute;top:0;left:0;visibility:hidden;height:0;overflow:scroll;white-space:pre;font-size:12px;font-family:Roboto,Helvetica,Arial,sans-serif;font-weight:400;font-style:normal;letter-spacing:normal;text-transform:none">

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="react-select__indicators css-1wy0on6">
                                <span class="react-select__indicator-separator css-1hyfx7x"></span>
                               </div></div>
                                    <input type="hidden" value="0" name="invoice-terms-input"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                                    <div class="invoice-item-list content-block">
                                        <table class="table invoice-table invoice-table-edit" id="order_table">
                                        <thead class="thead">
                                            <tr>
                                                <th class="invoice-detail-margin"> 

                                                </th>
                                                <th class="invoice-detail-summary">Description</th>
                                                <th class="invoice-detail-rate">Rate</th>
                                                <th class="invoice-detail-quantity">Qty</th>
                                                <th class="invoice-detail-total">Amount</th>
                                                <th class="invoice-detail-tax">Tax</th>
                                            </tr>
                                        </thead>
                                        <tbody class="invoice-items">
 <tr class="item-row item-row-1 with-tax" id="row2">
                                        <td class="item-row-actions">
                                        <div class="confirm-delete-button">
                                            <button class="btn disabled btn-remove" title="Remove Item">
                                                -
                                    </button>
                                </div>
                            </td>
         <td >
            <span class="item-row-name">
            <div class="item-suggest">
                <div class="react-autosuggest__container"   >
                <select class="form-control" name="item[]"  onchange="select_item(2)" id="item_2" required style="width: 100%">
                                              
                                                <option value="">Select item</option>
                                                                <?= $select_items ?>
                                            </select>

                                                </div>
             </div>
            </span>
        </td>
                                        <td class="item-row-rate" data-label="Price"><span class="react-numeric-input">
                                            <input type="text" value="" placeholder="0.00"  onkeyup="set_amount(2)" name="rate[]" id="rate_2"  maxlength="20" class="" pattern=".*">
                                            
                                            <b>
                                                <i>

                                                </i>
                                            </b><b>
                                                <i>

                                                </i>
                                            </b></span>
                                        </td>
                                        <td class="item-row-quantity" data-label="Quantity">
                                        <input type="number" step="1.0" class="rm form-control input-sm" onkeyup=qty(2) onchange=qty(2) name="qty[]" id="qty_2" value="1">
                                        </td>
                                        <td class="item-row-amount" data-label="Amount"><input type="text" class="rm form-control input-sm large total" name="amount[]" id="amount_2" style="pointer-events: none;" />
                                        </span>
                                        </td>
                                        <td class="item-row-tax">
                                        <input type="text" class="rm form-control input-sm large tax" name="tax[]" id="tax_2" style="pointer-events: none;" />
                                                            <input type="hidden" readonly class="rm form-control input-sm large" name="taxid[]" id="taxid_2" />
                                        </td>
                                   

</tr>
                                    <tr class="item-row item-row-n">
                                        <td class="item-row-actions" colspan="6">
                                        <button type="button" class="btn btn-default btn-xs" id="add_row_button" onclick="add_row(null)"><span class="fa fa-plus"></span></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <hr class="divider margin">
                        <div class="invoice-totals-container content-block">
                            <div class="invoice-totals-row invoice-summary-subtotal desktop">
                                <div class="invoice-summary-label">Subtotal</div>
                                <div class="invoice-summary-value"><span class="currency"><span class="localized-number">$0.00</span></span>
                                </div>
                            </div>
                            <div class="invoice-totals-row invoice-summary-tax desktop" data-selector="invoice-summary-tax">
                                <div class="invoice-summary-label">Tax (0%)</div><div class="invoice-summary-value">
                                    <span class="currency">
                                        <span class="localized-number">$0.00</span></span></div>
                                    </div>
                                    <div class="invoice-totals-row desktop" data-selector="invoice-total">
                                        <div class="invoice-summary-label">Total</div><div class="invoice-summary-value">
                                            <span class="currency">
                                                <span class="localized-number">$0.00</span></span>
                                            </div>
                                        </div>
                                        <div class="invoice-totals-row invoice-summary-balance invoice-balance bold desktop" data-selector="invoice-balance"><div class="invoice-summary-label">Balance Due</div><div class="invoice-summary-value">
                                            <span class="currency"><span class="localized-number">$0.00</span></span></div></div>
                                        </div>
                                        <div class="content-block"><div class="invoice-detail-notes clearfix">
                                            <h3 class="invoice-notes-header">Notes</h3>
                                            <textarea style="height:88px!important" class="invoice-notes-input"placeholder="Notes - any relevant information not covered, additional terms and conditions" id="invoice-notes">

                                            </textarea>
                                        </div></div>
                                    </div></div>
                                    <div class="invoice-footer d-print-none">
                                        <button class="btn btn-close">Close Invoice</button>
                                        <div class="confirm-delete-button">
                                            <button class="btn disabled btn-remove" title="Delete Invoice">
                                                <span>Delete Invoice</span>
                                            </button>
                                        </div>
                                        </div>
                                    </div>
                                            <div class="col-lg-3 d-print-none"><div class="invoice-sidebar">
                                                <div class="invoice-settings">
                                                    <div>
                                                        <h4>
                                                            Preview via Email</h4>
                                                            <form>
                                                                <div style="margin-bottom:8px"><div class="text-with-icon w-100"><input type="email" value="" id="self-email"  name="self-email" placeholder="name@business.com" autocomplete="email" class="self-email">
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <button class="btn btn-prime btn-block btn-send-email-preview" type="button">Send</button>
                                                </div>
                                              
                                                        <h4>options</h4>
                                                        <table class="invoice-detail-about">
                                                            <tbody>
                                                                <tr>
                                                                    <td>
                                                                        <button class="btn btn-share btn-block btn-invoice-share btn-prime" title="Get a link to your invoice to share with your client">
                                                            <span>Get Link</span>
                                                        </button>
                                                        <button class="btn btn-print btn-block"  title="Print your invoice"><span>Print Invoice</span>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-print-none seo-content" id="seo-content">
                <div class="container d-print-none">
                                                        <div class="col-md">
                                                            <div>
                                                   
                                                            
                                                           
                                               
                                                            </body>
                                                            </html>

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

        $("#order_table tr:last").after("<tr class='item-row item-row-1 with-tax' id='row" + $rowno + "'>" +
        "<td >"+
            "<span class='item-row-name'>"+
            "<div class='item-suggest'>" +
                "<div class='react-autosuggest__container'>" +
                "<select class='form-control'  onchange='select_item(" + $rowno + ")' id='item_" + $rowno + "' required style='width: 100%' >" +
                                              
                "<option >Select item</option>" +
                "<?= $select_items ?>" +
                                                                "</select>" +

                                            "</div>" +
                                                "</div>" +
             "</span>" +
       "</td>" +
         
               "<td class='item-row-rate'><span class='react-numeric-input'>"+
            "<input type='text' class='rm form-control input-sm' onkeyup='set_amount(" + $rowno + ")' name='rate[]'  id='rate_" + $rowno + "' >" +
            "<input type='text' class='rm form-control input-sm' readonly id='rateb_" + $rowno + "' name='rateb[]' style='display:none;' >" +
            "</td>" +
            "<td class='item-row-quantity' ><input type='number' step='0.01' class='rm form-control input-sm' onkeyup=qty(" + $rowno + ") onchange=qty(" + $rowno + ") name='qty[]' id='qty_" + $rowno + "' value='1'></td>" +
       
            "<td class='item-row-tax'>"+
            "<input type='text' class='rm form-control input-sm large tax' name='tax[]' id='tax_" + $rowno + "' style='pointer-events: none;' >" +
            "<input type='hidden' readonly class='rm form-control input-sm large' name='taxid[]' id='taxid_" + $rowno + "'  >" +
            "</td>" +
            "<td class='item-row-tax'><input type='text' class='rm form-control input-sm large total' name='amount[]' id='amount_" + $rowno + "' style='pointer-events: none;' ></td>" +
            
            "</tr>");

        if (e != null && e != 0) {
            // alert('Yey');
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
                        //$("#item_name"+$rowno).val(obj.item_name);  
                        $("#qty_" + $rowno).val(1);
                        $("#rate_" + $rowno).val(obj.marked_price);
                        $("#rateb_" + $rowno).val(obj.marked_price);
                        $("#taxid_" + $rowno).val(obj.tax_rate);
                        $("#tax_" + $rowno).val(obj.marked_price * (obj.tax_rate / 100));
                        $("#amount_" + $rowno).val(amountt);
                        console.log("Cell Amount Value1: " + amountt);
                        console.log("Cell Amount Value2: " + $("#amount_" + $rowno).val());

                        refresh_table();
                    }
                }
            });
        }

        //$("#order_table tr:last").after(html);
        $(".select2").select2({
            placeholder: "Select an item",
            allowClear: true
        });

        //remove focus from the button
        //document.getElementById("add_row_button").blur(); 
        //focus on the input field
        document.getElementById("barcode_" + $rowno).focus();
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

            if (e.keyCode === 13) {
                alert('Pikachu caught!');
                // Cancel the default action, if needed, especially by enter button
                e.preventDefault();
                // add_row(null);
                return false;
            }

           
            $.ajax({
                url: '<?php echo site_url('business/place_order'); ?>', //this is the submit URL
                type: 'POST',
                data: $('#place_order_form').serialize(),
                success: function(data) {
                    console.log("Response: " + data);
                    var obj = JSON.parse(data);
                    //$('#alert').html(data);
                    console.log("resp: " + obj.resp);
                    console.log("message: " + obj.message);
                    if (obj.resp == '1') {
                        success_sound();
                        var urll = null;
                       
   swal({
                            icon: 'success',
                            title: 'Success',
                            text: 'Transaction complete'
                        });

                        $("#submit").removeAttr('disabled');

                        //reset form
                        $('#order_table > tr').remove();
                        $('#place_order_form').trigger("reset");

                        if (orgtype == 'Restaurant') {
                            // logout now
                            window.location.replace("<?= site_url('pages/pos_signin') ?>");
                        }

                        // redirect to sale profile view
                        setTimeout(function() {
                            window.location.replace("<?= site_url('business/sale_profile/') ?>" + obj.last_id);
                        }, 3000);

                    } else {

                        error_sound();

                        swal({
                            icon: 'error',
                            title: 'Error',
                            text: 'Transaction failed!'
                        });

                        $('#btnSubmit').html('').html('Sell <span class="fa fa-money"></span>');
                        $("#btnSubmit").removeAttr('disabled');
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
        // var tt = document.getElementsByClassName("total");
        var tt = $(".total");
        console.log('Total Length: ' + tt.length);
        for (var i = 0; i < tt.length; ++i) {
            if (typeof tt[i].value !== "undefined") {
                //names.push(elem[i].value);
                sumVal = sumVal + Number(tt[i].value);
                // console.log("Total Value..: " + $(tt[i]).val());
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
        document.getElementById("btnSubmit").disabled = false;
        // $("#paid_amount").val(grandTotal);
        $("#paid_amount").val(0.00); // make zero be default
        $("#paying_balance").val(grandTotal);
        // $("#change_return").val(0.00);

        //set transaction_type to cash sale
        // $("#transaction_type").val(1);
    }
</script>

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<!-- <script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script> -->
<!-- Bootstrap -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo base_url(); ?>assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- Select2 -->
<script src="<?php echo base_url(); ?>assets/plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
<!-- InputMask -->
<script src="<?php echo base_url(); ?>assets/plugins/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/inputmask/min/jquery.inputmask.bundle.min.js"></script>
<!-- date-range-picker -->
<script src="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap color picker -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo base_url(); ?>assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Bootstrap Switch -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>

<!-- DataTables -->
<script src="<?php echo base_url(); ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/dist/js/adminlte.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="<?php echo base_url(); ?>assets/dist/js/demo.js"></script>

<!-- PAGE <?php echo base_url(); ?>assets/PLUGINS -->
<!-- jQuery Mapael -->
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/raphael/raphael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- ChartJS -->
<!-- <script src="<?php echo base_url(); ?>assets/plugins/chart.js/Chart.min.js"></script> -->

<!-- Sound Script Start -->
<script>
  function success_sound() {
    jQuery("<audio>").attr({ //create the audio object
      "hidden": true,
      "autostart": true,
      "loop": false,
      "src": "<?php echo site_url('assets/sound/success.mp3') ?>"
    }).bind("ended", function() {
      // do nothing
    }).appendTo("#body"); //add the audio to the DOM

    jQuery("audio")[0].play();
  }

  function error_sound() {
    jQuery("<audio>").attr({ //create the audio object
      "hidden": true,
      "autostart": true,
      "loop": false,
      "src": "<?php echo site_url('assets/sound/failed.mp3') ?>"
    }).bind("ended", function() {
      // do nothing
    }).appendTo("#body"); //add the audio to the DOM

    jQuery("audio")[0].play();
  }

  function login_sound() {
    jQuery("<audio>").attr({ //create the audio object
      "hidden": true,
      "autostart": true,
      "loop": false,
      "src": "<?php echo site_url('assets/sound/login.mp3') ?>"
    }).bind("ended", function() {
      // do nothing
    }).appendTo("#body"); //add the audio to the DOM

    jQuery("audio")[0].play();
  }
</script>
<!-- Sound Script End -->

<!-- Page script -->
<script>
  $(function() {
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

    //Datemask dd/mm/yyyy
    $('#datemask').inputmask('dd/mm/yyyy', {
      'placeholder': 'dd/mm/yyyy'
    })
    //Datemask2 mm/dd/yyyy
    $('#datemask2').inputmask('mm/dd/yyyy', {
      'placeholder': 'mm/dd/yyyy'
    })
    //Money Euro
    $('[data-mask]').inputmask()

    //Date range picker
    $('#reservationdate').datetimepicker({
      format: 'L'
    });
    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({
      timePicker: true,
      timePickerIncrement: 30,
      locale: {
        format: 'MM/DD/YYYY hh:mm A'
      }
    })
    //Date range as a button
    $('#daterange-btn').daterangepicker({
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate: moment()
      },
      function(start, end) {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )

    //Timepicker
    $('#timepicker').datetimepicker({
      format: 'LT'
    })

    //Bootstrap Duallistbox
    $('.duallistbox').bootstrapDualListbox()

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    $('.my-colorpicker2').on('colorpickerChange', function(event) {
      $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
    });

    $("input[data-bootstrap-switch]").each(function() {
      $(this).bootstrapSwitch('state', $(this).prop('checked'));
    });

  })
</script>

<!-- For Datatables -->
<script>
  $(function() {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>


<!-- Custom JS Start -->
<!-- 
  By JiPOS
  Author: Reagan Omondi
  Site: www.jiwanitech.com
 -->

<script type="text/javascript">
  function get_org_orders() {
    console.log($('#orgid').val());
    var orgid = $('#orgid').val();
    $.ajax({
      url: '<?php echo site_url('data/store_orders'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#orders').html(html);
      }
    });
  }

  function get_org_stock() {
    console.log($('#orgid').val());
    var orgid = $('#orgid').val();
    $.ajax({
      url: '<?php echo site_url('data/store_stock'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#stocks').html(html);
      }
    });
  }

  function get_items2() {
    console.log($('#org_id3').val());
    var orgid = $('#org_id3').val();
    $.ajax({
      url: '<?php echo site_url('data/org_items'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#org_items3').html(html);
        //select2();
      }
    });
  }

  function get_items3() {
    console.log($('#org_id1').val());
    var orgid = $('#org_id1').val();
    $.ajax({
      url: '<?php echo site_url('data/org_items'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#org_items2').html(html);
        //select2();
      }
    });
  }

  function get_store_items() {
    console.log($('#storeid').val());
    var storeid = $('#storeid').val();
    $.ajax({
      url: '<?php echo site_url('data/store_items'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + storeid,
      success: function(html) {
        $('#store_items').html(html);
        //select2();
      }
    });
  }

  function get_items4() {
    console.log($('#org_id2').val());
    var orgid = $('#org_id2').val();
    $.ajax({
      url: '<?php echo site_url('data/org_items'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + orgid,
      success: function(html) {
        $('#org_items4').html(html);
      }
    });
  }

  function get_item_quantity() {
    console.log($('#org_items3').val());
    var itemid = $('#org_items3').val();
    var orgid = $('#org_id3').val();
    console.log("Item: " + itemid);
    console.log("Org: " + orgid);

    $.ajax({
      url: '<?php echo site_url('data/this_item'); ?>',
      type: 'POST',
      cache: false,
      data: 'data=' + itemid + '&orgid=' + orgid,
      success: function(html) {
        console.log('Response: ' + html);
        $('#availability').val(html);
      }
    });
  }

  /* Example */
  $(function() {
    $('#registerform').on('submit', function(e) {
      /*for add item*/
      e.preventDefault();

      $.ajax({
        url: 'functions/register.php', //this is the submit URL
        type: 'POST',
        data: $('#registerform').serialize(),
        success: function(html) {
          //alert(data);
          $('#alert').html(html);
        }
      });
    }); //end registration
  });
</script>

<!-- Custom JS End-->

<?php
if (isset($_SESSION['login'])) {
  echo $_SESSION['login'];
  unset($_SESSION['login']);
}
?>