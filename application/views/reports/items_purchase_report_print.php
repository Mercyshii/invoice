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
  </style>
</head>

<?php
$org = $this->db->where('org_id', 1)->get('orgs')->row();
?>

<body onload="window.print()">
  <div id="invoice-POS">

    <center id="top">
      <h2><?= $_SESSION['orgname'] ?></h2>
      <h2><?=$page?></h2>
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
            <tr class="tabletitle">
              <td class="item"><b>No.</b></td>
              <td class="item"><b>Item</b></td>
              <td class="Hours"><b>Qty Sold</b></td>
              <td class="Rate"><b> Amount </b></td>
            </tr>

            <?php
            $x = 1;
            $tt = 0;
            foreach ($items as $dt) {
            ?>
              <tr>
                <td class=""><?= $x++; ?> </td>
                <td class=""><?= strtoupper($dt->item_name) ?></td>
                <td class="right"><?= $dt->qty ?></td>
                <td class="right"><?= number_format($dt->amount); ?></td>
              </tr>
            <?php
              $tt += $dt->amount;
            }
            ?>
            <tr>
              <th colspan="3">Total </th>
              <th class="right"><?= number_format($tt); ?></th>
            </tr>
          </body>

        </table>

        <table style="width: 100%; margin-top: 10px !important;">

          <body>
            <tr class="tabletitle">
            <td class=""><?= $x++; ?> </td>
              <td class="item"><b>Expense Name</b></td>
              <td class="Rate"><b>Amount</b></td>
            </tr>

            <?php
            $x = 1;
            $tt_ex = 0;
            foreach ($expenses as $ex) {
            ?>
              <tr>
                <td class=""><?= $x++; ?> </td>
                <td class=""><?= strtoupper($ex->account_name) ?></td>
                <td class="right"><?= number_format($ex->total_amount); ?></td>
              </tr>
            <?php
              $tt_ex += $ex->total_amount;
            }
            ?>
            <tr>
              <th colspan="2">Total </th>
              <th class="right"><?= number_format($tt_ex); ?></th>
            </tr>
          </body>

        </table>

        <p>
          <b>Grand Total: <?=number_format(($tt+$tt_ex))?></b>
        </p>

      </div>
      <!--End Table-->



    </div>
    <!--End InvoiceBot-->
  </div>
  <!--End Invoice-->

  <div style="break-after:page"></div>
</body>

</html>