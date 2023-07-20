<!DOCTYPE html>
<html lang="en">

<head>
  <style>
    html,
    body {
      background: #FFF;
      font-size: 12px;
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
      font-size: 12px;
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

    table,
    td,
    th {
      border: 1px solid #b0e0d7;
    }

    table {
      border-collapse: collapse;
      width: 100%;
    }

    tr,
    th,
    td {
      font-size: 12px;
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

    .right {
      text-align: right !important;
      padding-right: 10px;
    }

    .rightt {
      text-align: right !important;
      padding-right: 10px;
    }

    .itemtext {
      font-size: 12px !important;
    }

    .headings {
      border-bottom: 1px dotted;
    }
  </style>
</head>

<?php
$org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
?>

<body onload="window.print()">
  <div id="invoice-POS">

    <center id="top">
      <h2><?= $org->org_name ?></h2>
      <h2><?= $page ?></h2>
    </center>
    <!--End InvoiceTop-->

    <div id="mid">
      <div class="info" style="text-align: center;">
        <p style="line-height: 1.3em">
          <?= $org->address ?> <br>
          Tel: <?= $org->phone ?><br>
          <?php
          echo 'From ' . $from_date . ' to ' . $to_date;
          ?>
        </p>
      </div>
    </div>
    <!--End Invoice Mid-->

    <div id="bot">

      <div id="table">
        <table style="width: 100%">
          <tbody>
            <tr>
              <th>Purchase Orders</th>
              <td>
                Total amount: <?= number_format($pos->total_value) ?>
                <br />
                <small class="text-danger">Balance: <?= number_format($pos->total_balance) ?></small>
              </td>
            </tr>

            <tr>
              <th>Receipts</th>
              <td>
                Total amount: <?= number_format($receipts->total_value) ?>
              </td>
            </tr>

            <tr>
              <th>Invoices</th>
              <td>
                Total amount: <?= number_format($invoices->total_value) ?>
                <br />
                <small class="text-danger">Balance: <?= number_format($invoices->total_balance) ?></small>
              </td>
            </tr>

            <tr>
              <th>Quotation</th>
              <td>
                Total amount: <?= number_format($quotations->total_value) ?>
              </td>
            </tr>

            <tr class="headings">
              <th colspan="2">Amounts collected per payment mode</th>
            </tr>

            <?php
            $total_payment = 0;
            foreach ($payments as $pay) {
              $total_payment += $pay->payment_amount;
            ?>
              <tr>
                <td><?= $pay->payment_mode_name ?></td>
                <td><?= number_format($pay->payment_amount) ?></td>
              </tr>
            <?php
            }
            ?>

            <tr>
              <th>Total payments</th>
              <td><u><?= number_format($total_payment) ?></u></td>
            </tr>

          </tbody>
        </table>
      </div>
      <!--End Table-->

    </div>
    <!--End InvoiceBot-->
  </div>
  <!--End Invoice-->

  <div style="break-after:page"></div>
</body>

</html>