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

<?php
if ($paying_balance > 0) {
  $pages = 2;
} else {
  $pages = 1;
}
?>

<?php if ($pages == 1) { ?>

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
            <u>Code: <b><?php echo $bill_no; ?></b> </u> <br>
            Attendant: <?php echo $cashier_name; ?> <br>
            Date: <?php echo $time_stamp; ?> <br>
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
              <td class="Rate"><b>Subtotal</b></td>
            </tr>

            <?php
            $total = null;
            $tax = null;
            $till_no = $org->mpesa_details;
            foreach ($order_items as $item) {

              // find if this is editted sale
              if (isset($_SESSION['print_session']) && $item->print_session != $_SESSION['print_session'])
                continue;

              $total += $item->amount;
            ?>
              <tr class="service">
                <td class="tableitem">
                  <p class="itemtext"><?= strtoupper($item->item_name) ?></p>
                </td>
                <td class="tableitem right">
                  <p class="itemtext"><?php echo $item->qty; ?></p>
                </td>
                <td class="tableitem right">
                  <p class="itemtext"><?php echo number_format($item->amount, 2); ?></p>
                </td>
              </tr>
            <?php
            }
            ?>

            <tr class="tabletitle" hidden>
              <td colspan="2" class="Rate right">Tax</td>
              <td class="payment rightt"><b><?php echo number_format($tax_charge, 2); ?></b></td>
            </tr>

            <tr class="tabletitle">
              <td colspan="2" class="Rate right">Total</td>
              <td class="payment rightt"><b><?php echo number_format($total + $tax_charge, 2); ?></b></td>
            </tr>

            <tr class="tabletitle">
              <td colspan="2" class="Rate right">Amount Paid</td>
              <td class="payment rightt"><b><?= number_format($total_payments, 2); ?></b></td>
            </tr>

            <tr class="tabletitle">
              <td colspan="2" class="Rate right">Discount</td>
              <td class="payment rightt"><b><?php echo number_format($discount, 2); ?></b></td>
            </tr>

            <tr class="tabletitle" hidden>
              <td colspan="2" class="Rate right">Paying Balance</td>
              <td class="payment rightt"><b><?php echo number_format($paying_balance, 2); ?></b></td>
            </tr>

            <tr class="tabletitle" hidden>
              <td colspan="2" class="Rate right">Change Returned</td>
              <td class="payment rightt"><b><?php echo number_format($change_return, 2); ?></b></td>
            </tr>

          </table>
        </div>
        <!--End Table-->

        <div id="legalcopy" style="text-align: center !important">

          <?php
          if ($customer_supplier_id != 0) {
          ?>
            <p>Points: <?php echo number_format($points); ?></p>
          <?php
          }
          ?>
          <p>
            <b><?php echo $org->mpesa_details; ?></b>
            <br />
            <br>
            <!-- <strong>Thank you <?= ($customer_supplier_id != 0) ? $customer_name : ''; ?> for your business!</strong> Always giving you the best. -->
            <br />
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
  <?php } else {
  for ($x = 0; $x < $pages; $x++) {
  ?>

    <body onload="window.print()">
      <div id="invoice-POS">

        <center id="top">
          <h2><?= $_SESSION['orgname'] ?></h2>
        </center>
        <!--End InvoiceTop-->

        <div id="mid">
          <div class="info" style="text-align: center;">
            <?php
            if ($x == 0) {
              echo 'CAPTAIN ORDER<br/>';
            ?>
              <p style="line-height: 1.3em">
                <u>Code: <b><?php echo $bill_no; ?></b> </u> <br>
                Date: <?php echo $time_stamp; ?> <br>
                Attendant: <?php echo $cashier_name; ?> <br />
                Table: <?= $eating_table_name ?>
              </p>
            <?php
            } elseif ($x == 1) {
              echo 'INVOICE<br/>';
            ?>
              <p style="line-height: 1.3em">
                <?= $org->box_number ?> <br>
                <?= $org->address ?> <br>
                Tel: <?= $org->phone ?><br>
                <!-- <u><?= $transaction_type_name; ?></u> <br> -->
                <u>Code: <b><?php echo $bill_no; ?></b> </u> <br>
                Attendant: <?php echo $cashier_name; ?> <br>
                Date: <?php echo $time_stamp; ?> <br>
                Table: <?= $eating_table_name ?>
              </p>
            <?php
            } else {
              echo 'NULL';
            }
            ?>
          </div>
        </div>
        <!--End Invoice Mid-->

        <div id="bot">

          <div id="table">
            <table style="width: 100%">
              <tr class="tabletitle">
                <td class="item"><b>Item</b></td>
                <td class="Hours"><b>Qty</b></td>
                <?php if ($x != 0) : ?>
                  <td class="Rate"><b>Subtotal</b></td>
                <?php endif; ?>
              </tr>

              <?php
              $total = null;
              $tax = null;
              $till_no = $org->mpesa_details;
              foreach ($order_items as $item) {

                // find if this is editted sale
                if (isset($_SESSION['print_session']) && $item->print_session != $_SESSION['print_session'])
                  continue;

                $total += $item->amount;
              ?>
                <tr class="service">
                  <td class="tableitem">
                    <p class="itemtext"><?= strtoupper($item->item_name) ?></p>
                  </td>
                  <td class="tableitem right">
                    <p class="itemtext"><?php echo $item->qty; ?></p>
                  </td>
                  <?php if ($x != 0) : ?>
                    <td class="tableitem right">
                      <p class="itemtext"><?php echo number_format($item->amount, 2); ?></p>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php
              }
              ?>

              <?php if ($x == 1) : ?>

                <tr class="tabletitle" hidden>
                  <td colspan="2" class="Rate right">Tax</td>
                  <td class="payment rightt"><b><?php echo number_format($tax_charge, 2); ?></b></td>
                </tr>

                <tr class="tabletitle">
                  <td colspan="2" class="Rate right">Total</td>
                  <td class="payment rightt"><b><?php echo number_format($total + $tax_charge, 2); ?></b></td>
                </tr>

                <tr class="tabletitle">
                  <td colspan="2" class="Rate right">Amount Paid</td>
                  <td class="payment rightt"><b><?= number_format($total_payments, 2); ?></b></td>
                </tr>

                <tr class="tabletitle">
                  <td colspan="2" class="Rate right">Discount</td>
                  <td class="payment rightt"><b><?php echo number_format($discount, 2); ?></b></td>
                </tr>

                <tr class="tabletitle" hidden>
                  <td colspan="2" class="Rate right">Paying Balance</td>
                  <td class="payment rightt"><b><?php echo number_format($paying_balance, 2); ?></b></td>
                </tr>

                <tr class="tabletitle" hidden>
                  <td colspan="2" class="Rate right">Change Returned</td>
                  <td class="payment rightt"><b><?php echo number_format($change_return, 2); ?></b></td>
                </tr>

              <?php endif; ?>

            </table>
          </div>
          <!--End Table-->

          <?php if ($x == 1) : ?>
            <div id="legalcopy" style="text-align: center !important">

              <?php
              if ($customer_supplier_id != 0) {
              ?>
                <p>Points: <?php echo number_format($points); ?></p>
              <?php
              }
              ?>
              <p>
                <b><?php echo $org->mpesa_details; ?></b>
                <br />
                <br>
                <!-- <strong>Thank you <?= ($customer_supplier_id != 0) ? $customer_name : ''; ?> for your business!</strong> -->
                <br />
                <b style="margin-bottom: 5px;">JiPOS</b>
              </p>
            </div>
          <?php endif; ?>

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
<?php
  }
}
?>

</html>