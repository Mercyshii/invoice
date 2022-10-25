<?php
$discount = 0;
$order_id = $order_header->order_id;
$bill_no = $order_header->bill_no;
$eating_table_name = $order_header->eating_table_name;
$points = $order_header->points;
$customer_supplier_id = $order_header->customer_supplier_id;
$customer_name = $order_header->customer_supplier_name;
$date_time = $order_header->date_time;
$service_charge = $order_header->service_charge;
$tax_charge = $order_header->tax_charge;
$net_amount = $order_header->net_amount;
$paid_amount = $order_header->paid_amount;
$paying_balance = $order_header->paying_balance;
$change_return = $order_header->change_return;
$discount = $order_header->discount;
$transaction_type_id = $order_header->transaction_type_id;
$transaction_type_name = $order_header->transaction_type_name;
$paid_status = $order_header->paid_status;
$time_stamp = $order_header->time_stamp;
$cashier_name = $order_header->firstname . ' ' . $order_header->secondname;

$total_payments = $this->db->select_sum('payment_amount')->where('order_id', $order_id)->get('order_payments')->row('payment_amount');

$org = $this->db->where('org_id', 1)->get('orgs')->row();

if ($discount == 0 || $discount == '' || $discount == null) $discount = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <style>
    html,
    body {
      background: #FFF;
      font-size: 10px;
      line-height: .9em;
      color: #000 !important;
      font-family: 'Fake Receipt', sans-serif;
      letter-spacing: 2px;
      font-weight: 200;
    }

    #invoice-POS {
      box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
      padding: 2px;
      margin: 0 auto;
      /* width: 58mm; */
      width: 88mm;
      background: #FFF;
      font-size: 10px;
      line-height: .9em;
    }

    ::selection {
      background: #f31544;
      color: #FFF;
    }


    ::moz-selection {
      background: #f31544;
      color: #FFF;
    }

    h1 {
      font-size: 1.5em;
      color: #222;
    }

    h2 {
      font-size: .9em;
    }

    h3 {
      font-size: .7em;
      font-weight: 300;
      line-height: .8em;
    }

    p {
      color: #000;
      line-height: .8em;
    }

    tr,
    th,
    td {
      font-size: 15px;
    }

    #top,
    #mid,
    #bot {
      /* Targets all id with 'col-' */
      border-bottom: 1px solid #EEE;
    }

    .title {
      float: right;
    }

    .title p {
      text-align: right;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      line-height: 1.5em !important;
    }

    .tabletitle {
      font-size: .5em;
      background: #EEE;
    }

    .service {
      border-bottom: 1px solid #EEE;
    }

    .item {
      /* width: 24mm; */
    }

    .right {
      text-align: right !important;
      padding-right: 10px;
    }

    .rightt {
      text-align: right !important;
      padding-right: 10px;
    }

    .itemtext {
      font-size: 10px !important;
    }

    small {
      font-size: 8px !important;
    }

    #legalcopy {
      margin-top: 10px;
      text-align: center !important;
    }
  </style>
</head>


<body onload="window.print()">
  <div id="invoice-POS">

    <center id="top">
      <h2><?= $_SESSION['orgname'] ?></h2>
    </center>
    <!--End InvoiceTop-->

    <div id="mid">
      <div class="info" style="text-align: center;">
        CAPTAIN ORDER<br />
        <p style="line-height: 1.3em">
          <u>Code: <b><?php echo $bill_no; ?></b> </u> <br>
          Date: <?php echo $time_stamp; ?> <br>
          Attendant: <?php echo $cashier_name; ?> <br />
          Table: <?= $eating_table_name ?>
        </p>
      </div>
    </div>
    <!--End Invoice Mid-->

    <div id="bot">

      <div id="table">
        <table style="width: 100%">
          <tr class="tabletitle">
            <td class="item"><b>Item</b></td>
            <td class="Hours"><b>Qty</b></td>
          </tr>

          <?php
          $total = null;
          $tax = null;
          $till_no = $org->mpesa_details;
          foreach ($order_items as $item) {
            // find if this is editted sale
            if (isset($_SESSION['print_session']) && $item->print_session != $_SESSION['print_session'])
              continue;
            
            if($item->for_bar != 1) continue;
          ?>
            <tr class="service">
              <td class="tableitem">
                <p class="itemtext"><?= strtoupper($item->item_name) ?></p>
              </td>
              <td class="tableitem right">
                <p class="itemtext"><?php echo $item->qty; ?></p>
              </td>
            </tr>
          <?php
          }
          ?>

        </table>
      </div>
      <!--End Table-->

      <div id="legalcopy" style="text-align: center !important">
        <p>
          <br>
          <b style="margin-bottom: 5px;">JiPOS</b>
        </p>
      </div>

    </div>
    <!--End InvoiceBot-->
  </div>
  <!--End Invoice-->
  <?php
  // unset session
  if (isset($_SESSION['print_session'])) unset($_SESSION['print_session']);
  ?>
  <div style="break-after:page"></div>
</body>

</html>