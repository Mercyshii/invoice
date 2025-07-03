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
      width: auto;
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
    <div id="mid">
      <div class="info" style="text-align: center;">
        <p style="line-height: 1.3em">
          <?= $org->address ?> <br>
          Tel: <?= $org->phone ?><br>
          <?php echo 'As at ' . date('d M Y, H:i:s'); ?>
        </p>
      </div>
    </div>
    <div id="bot">
      <div id="table">
        <table style="width: 100%">
          <tbody>
            <tr class="headings">
              <th>No.</th>
              <th>COMPANY</th>
              <th>CONTACT PERSON</th>
              <th>SALES AMOUNT</th>
              <th>BALANCES</th>
            </tr>
            <?php
            $x = 0;
            $total_balance = 0;
            $total_sales = 0;
            foreach ($customer_balances as $dt) {
              $total_balance += $dt->balance ?? 0;
              $total_sales += $dt->total_sales ?? 0;
            ?>
              <tr>
                <td><?= ++$x ?>.</td>
                <td><?= htmlspecialchars($dt->company_name) ?></td>
                <td><?= htmlspecialchars($dt->contact_person_name) ?></td>
                <td><?= number_format($dt->total_sales ?? 0, 2) ?></td>
                <td><?= number_format($dt->balance ?? 0, 2) ?></td>
              </tr>
            <?php
            }
            ?>
            <tr>
              <th colspan="3" class="text-end">Total</th>
              <th><?= number_format($total_sales, 2) ?></th>
              <th><?= number_format($total_balance, 2) ?></th>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div style="break-after:page"></div>
</body>

</html> 