<!DOCTYPE html>
<?php
$header = $order_header;
$order_id = $header->order_id;
$customer_supplier_id = $header->customer_supplier_id;
$bill_no = $header->bill_no;
$customer_name = $header->customer_supplier_name;
$date_time = $header->date_time;
$service_charge = $header->service_charge;
$tax_charge = $header->tax_charge;
$net_amount = $header->net_amount;
$paid_amount = $header->paid_amount;
$paying_balance = $header->paying_balance;
$change_return = $header->change_return;
$discount = $header->discount;
$transaction_type_name = $header->transaction_type_name;
$paid_status = $header->paid_status;
$time_stamp = $header->time_stamp;
$cashier_name = $header->firstname . ' ' . $header->secondname;
$from_date = $header->from_date;
$to_date = $header->to_date;
$narrative = $header->narrative;


$org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
?>

<html lang="en">

<head>
  <title>Receipt</title>

  <style>
    #invoice-POS {
      box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
      padding: 2mm;
      margin: 0 auto;
      /* width: 58mm; */
      background: #FFF;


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
        font-size: 1.2em;
        font-weight: 300;
        line-height: 2em;
      }

      p {
        font-size: .7em;
        color: #666;
        line-height: 1.2em;
      }

      #top,
      #mid,
      #bot {
        /* Targets all id with 'col-' */
        border-bottom: 1px solid #EEE;
      }

      #top {
        min-height: 100px;
      }

      #mid {
        min-height: 80px;
      }

      #bot {
        min-height: 50px;
      }

      #top .logo {
        height: 60px;
        width: 60px;
        background: url(http://michaeltruong.ca/images/logo1.png) no-repeat;
        background-size: 60px 60px;
      }

      .clientlogo {
        float: left;
        height: 60px;
        width: 60px;
        background: url(http://michaeltruong.ca/images/client.jpg) no-repeat;
        background-size: 60px 60px;
        border-radius: 50px;
      }

      .info {
        display: block;
        margin-left: 0;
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
      }

      .tabletitle {
        font-size: .5em;
        background: #EEE;
      }

      .service {
        border-bottom: 1px solid #EEE;
      }

      .item {
        width: 24mm;
      }

      .itemtext {
        font-size: .5em;
      }

      #legalcopy {
        margin-top: 5mm;
        text-align: center !important;
      }

    }
  </style>

</head>

<body onload="window.print()">

  <div class="">

    <div class="invoice-POS" id="invoice-POS">

      <center id="top">
        <div class="logo"></div>
        <div class="info">
          <h2><?= $_SESSION['orgname'] ?></h2>
        </div>
        <!--End Info-->
      </center>
      <!--End InvoiceTop-->

      <div id="mid">
        <div class="info" style="text-align: center;">
          <p>
            <?= $org->box_number ?> <br>
            <?= $org->address ?> <br>
            Tel: <?= $org->phone ?><br>
            <?= $transaction_type_name; ?>
          </p>
          <p style="font-size: 15px;">
            Code: <?php echo $bill_no; ?> <br>
            Date: <?php echo $date_time; ?> <br>
            Cashier: <?php echo $cashier_name; ?> <br>
            Time: <?php echo $time_stamp; ?> <br>
            Currency: KES <br>
          </p>

        </div>
      </div>
      <!--End Invoice Mid-->

      <div id="bot">

        <div id="table">
          <table>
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
                <td class="tableitem" >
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
                <h2><?php echo number_format($tax, 2); ?></h2>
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
                <h2>Paying Balance</h2>
              </td>
              <td class="payment right">
                <h2>Ksh <?php echo number_format($paying_balance, 2); ?></h2>
              </td>
            </tr>

            <tr class="tabletitle">
              <td colspan="3" class="Rate right">
                <h2>Change Returned</h2>
              </td>
              <td class="payment right">
                <h2>Ksh <?php echo number_format($change_return, 2); ?></h2>
              </td>
            </tr>

          </table>
        </div>
        <!--End Table-->

        <div id="legalcopy" style="text-align: center !important" >
          <p>
          <h3><?php echo $org->mpesa_details; ?></h3>
          <strong>Thank you <?= ($customer_supplier_id != 0) ? $customer_name : ''; ?> for your business!</strong> Always giving you the best.
          <br />
          <b>JiPOS</b>
          </p>
        </div>

      </div>
      <!--End InvoiceBot-->
    </div>
    <!--End Invoice-->

