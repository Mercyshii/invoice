<!DOCTYPE html>
<html lang="en">

<head>
<style>
    html,
    body {
      background: #FFF;
      font-size: 15px;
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
      font-size: 10px;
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
      font-size: 10px !important;
    }
  </style>
</head>

<?php
$org = $this->db->where('org_id', 1)->get('orgs')->row();
$store = $this->db->where('org_id', $_SESSION['storeid'])->get('orgs')->row('org_name');
?>

<body onload="window.print()">
  <div id="invoice-POS">

    <center id="top">
      <h2><?= $_SESSION['orgname'] ?></h2>
      <h2>Stock Report</h2>
    </center>
    <!--End InvoiceTop-->

    <div id="mid">
      <div class="info" style="text-align: center;">
        <p style="line-height: 1.3em">
          <?= $org->address ?> <br>
          <b>STORE: <?= $store ?></b> <br>
          Tel: <?= $org->phone ?><br>
          Time: <?php echo date('d-m-Y H:i:s'); ?> <br>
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
              <td class="item"><b>Price</b></td>
              <td class="Hours"><b>Qty</b></td>
              <td class="Rate"><b> # </b></td>
            </tr>

            <?php
            $x = 1;
            if (isset($_SESSION['storeid'])) {
              foreach ($stock_items as $item) {
            ?>
                <tr class="">
                  <td class=""><?= $x++; ?> </td>
                  <td class=""><?= strtoupper($item->item_name) ?></td>
                  <td class=""><?= $item->selling_price ?></td>
                  <td class=" right"><?= $item->available_qty; ?></td>
                  <td class=" right"> <input style="max-width: 20px;" type="text" /></td>
                </tr>
            <?php
              }
            }
            ?>
          </body>

        </table>
      </div>
      <!--End Table-->



    </div>
    <!--End InvoiceBot-->
  </div>
  <!--End Invoice-->
</body>

</html>