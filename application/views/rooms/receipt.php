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

$others = $this->db->select('a.*')
  ->from('orders as a')
  // ->join('accounts as b', 'a.account_id = b.account_id')
  ->where('a.booking_id', $order_id)
  ->get()->result();
$orderTotal = $orderPaid = $orderBalance = 0;
foreach ($others as $other) {
  $orderTotal += $other->net_amount;
  $orderPaid += $other->paid_amount;
  $orderBalance += $other->paying_balance;
}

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
        <p style="line-height: 1.3em">
          <?= ($paying_balance > 0) ? 'INVOICE' : 'RECEIPT' ?> <br />
          <?= $org->box_number ?> <br>
          <?= $org->address ?> <br>
          Tel: <?= $org->phone ?><br>
          <!-- <u><?= $transaction_type_name; ?></u> <br> -->
          <u>Code: <b><?php echo $bill_no; ?></b> </u> <br>
          Attendant: <?php echo $cashier_name; ?> <br>
          Time: <?php echo $time_stamp; ?> <br>
        </p>

      </div>
    </div>
    <!--End Invoice Mid-->

    <div id="bot">

      <div id="table">
        <table style="width: 100%">

          <tr class="tabletitle">
            <td class="item" colspan="2">
              <h2>Room</h2>
            </td>
            <td class="item">
              <h2>Days</h2>
            </td>
            <td class="Rate right">
              <h2>Amount</h2>
            </td>
          </tr>

          <?php
          $total = null;
          $tax = null;
          foreach ($order_items as $item) {

            $total += $item->amount;
            $tax += $item->tax;
          ?>
            <tr class="service">
              <td class="tableitem" colspan="2">
                <p class="itemtext"><?php echo $item->room_name . ' ' . $item->room_type_name; ?></p>
              </td>
              <td class="tableitem">
                <p class="itemtext"><?php echo $item->days_booked; ?></p>
              </td>
              <td class="tableitem right">
                <p class="itemtext">Ksh <?php echo number_format($item->amount, 2); ?></p>
              </td>
            </tr>
          <?php
          }
          ?>

          <tr class="tabletitle" style="display: none;">
            <td colspan="3" class="Rate right">
              <h2>Tax</h2>
            </td>
            <td class="payment right">
              <h2><?php //echo number_format($tax, 2); 
                  ?></h2>
            </td>
          </tr>

          <tr class="tabletitle">
            <td colspan="3" class="Rate right">
              <h2>Total</h2>
            </td>
            <td class="payment right">
              <h2><?php echo number_format($total, 2); ?></h2>
            </td>
          </tr>

          <tr class="tabletitle">
            <td colspan="3" class="Rate right">
              <h2>Amount Paid</h2>
            </td>
            <td class="payment right">
              <h2>Ksh <?php echo number_format($paid_amount, 2); ?></h2>
            </td>
          </tr>

          <tr class="tabletitle">
            <td colspan="3" class="Rate right">
              <h2>Room Balance</h2>
            </td>
            <td class="payment right">
              <h2>Ksh <?php echo number_format($paying_balance, 2); ?></h2>
            </td>
          </tr>

          <tr class="tabletitle">
            <td colspan="3" class="Rate right">
              <h2>Food Balance</h2>
            </td>
            <td class="payment right">
              <h2>Ksh <?php echo number_format(($orderBalance), 2); ?></h2>
            </td>
          </tr>

          <tr class="tabletitle">
            <td colspan="3" class="Rate right">
              <h2>Total Balance</h2>
            </td>
            <td class="payment right">
              <h2>Ksh <?php echo number_format(($paying_balance + $orderBalance), 2); ?></h2>
            </td>
          </tr>

          <!-- <tr class="tabletitle">
            <td colspan="3" class="Rate right">
              <h2>Change Returned</h2>
            </td>
            <td class="payment right">
              <h2>Ksh <?php echo number_format($change_return, 2); ?></h2>
            </td>
          </tr> -->

        </table>
      </div>
      <!--End Table-->

      <div id="legalcopy" style="text-align: center !important">
        <p style="padding-top: 10px; padding-bottom: 10px;">
          Signature/Stamp ....................
        </p>
        <p>
        <h2><?php echo $org->mpesa_details; ?></h2>
        <strong>Thank you <?= ($customer_supplier_id != 0) ? $customer_name : ''; ?> for your business!</strong> Always giving you the best.
        <br />
        <b>JiPOS</b>
        </p>
      </div>

    </div>
    <!--End InvoiceBot-->
  </div>
  <!--End Invoice-->

  <div style="break-after:page"></div>
</body>

</html>