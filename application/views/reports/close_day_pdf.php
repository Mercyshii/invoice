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
$org = $this->db->where('org_id', 1)->get('orgs')->row();
$shift = $this->db->where('id', $_SESSION['shift_id'])->get('work_shifts')->row();
$initiator = $this->db->where('entity_id', $shift->created_by)->get('entitys')->row();
$closer = $this->db->where('entity_id', $shift->closed_by)->get('entitys')->row();
?>

<body onload="window.print()">
  <div id="invoice-POS">

    <center id="top">
      <h2><?= $_SESSION['orgname'] ?></h2>
      <h2>Close Day Report</h2>
      <br />
      Initiated by: <?= $initiator->firstname . ' ' . $initiator->secondname . ' ' . $initiator->lastname ?>
      <br />
      <?php if ($shift->closed_by != null) : ?>
        Closed by: <?= $closer->firstname . ' ' . $closer->secondname . ' ' . $closer->lastname ?>
      <?php endif; ?>
    </center>
    <!--End InvoiceTop-->

    <div id="mid">
      <div class="info" style="text-align: center;">
        <p style="line-height: 1.3em">
          <?= $org->address ?> <br>
          Tel: <?= $org->phone ?><br>
          <?php
          if ($_SESSION['option'] == 'shift') {
            $shift = $this->db->where('id', $_SESSION['shift_id'])->get('work_shifts')->row();
            echo 'Shift between<br/>';
            echo $shift->from_time;
            echo '<br>and<br>';
            echo $shift->to_time;
          } elseif ($_SESSION['option'] == 'date') {
            echo 'From ' . $_SESSION['from_date'] . ' to ' . $_SESSION['to_date'];
          }
          ?>
        </p>

      </div>
    </div>
    <!--End Invoice Mid-->

    <div id="bot">

      <div id="table">
        <table style="width: 100%">

          <body>
            <tbody>
              <tr class="headings">
                <th colspan="2">Sales</th>
              </tr>
              <tr>
                <td>Sales Total</td>
                <td><?= number_format($sales->net_amount, 2) ?></td>
              </tr>

              <tr class="headings">
                <th colspan="2">Incomes</th>
              </tr>
              <?php
              $ttIncome = 0;
              foreach ($incomes as $in) {
                $ttIncome += $in->voucher_amount;
              ?>
                <tr>
                  <td><?= $in->account_name ?></td>
                  <td><?= number_format($in->voucher_amount, 2) ?></td>
                </tr>
              <?php
              }
              ?>
              <tr>
                <td>Total</td>
                <td><u><?= number_format($ttIncome, 2) ?></u></td>
              </tr>

              <tr class="headings">
                <th colspan="2">General Information</th>
              </tr>
              <tr>
                <td>Discounts</td>
                <td><?= number_format($sales->discount, 2) ?></td>
              </tr>
              <tr>
                <td>Voided</td>
                <td><?= number_format($voided->net_amount, 2) ?></td>
              </tr>
              <tr>
                <td>Paid</td>
                <td><?= number_format($sales->paid_amount, 2) ?></td>
              </tr>
              <tr>
                <td>Balance</td>
                <td><?= number_format($sales->paying_balance, 2) ?></td>
              </tr>

              <tr class="headings">
                <th colspan="2">User Sales</th>
              </tr>
              <?php
              foreach ($staff_sales as $st) {
              ?>
                <tr>
                  <td><?= $st->firstname . ' ' . $st->secondname . ' ' . $st->lastname ?></td>
                  <td><?= number_format($st->paid_amount, 2) ?></td>
                </tr>
              <?php
              }
              ?>

              <tr class="headings">
                <th colspan="2">Items Sales</th>
              </tr>
              <?php
              $ttSaleItems = 0;
              foreach ($items as $item) {
                $ttSaleItems += $item->amount;
              ?>
                <tr>
                  <td><?= $item->cat_name ?></td>
                  <td><?= number_format($item->amount, 2) ?></td>
                </tr>
              <?php
              }
              ?>
              <tr>
                <td>TOTAL</td>
                <td><?= number_format($ttSaleItems, 2) ?></td>
              </tr>

              <tr class="headings">
                <th colspan="2">Expenses</th>
              </tr>
              <?php
              $ttExpenses = 0;
              foreach ($expenses as $ex) {
                $ttExpenses += $ex->voucher_amount;
              ?>
                <tr>
                  <td><?= $ex->account_name ?></td>
                  <td><?= number_format($ex->voucher_amount, 2) ?></td>
                </tr>
              <?php
              }
              ?>
              <tr>
                <td>Total</td>
                <td><?= number_format($ttExpenses, 2) ?></td>
              </tr>
            </tbody>
          </body>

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