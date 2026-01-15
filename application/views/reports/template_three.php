<!DOCTYPE html>
<html class="no-js" lang="en">

<?php
$CI = &get_instance();
$country = $this->db->where('country_id', $org->country_id)->get('countries')->row('name');
$payments = $this->db->select('a.*, b.payment_mode_name')
  ->from('order_payments as a')
  ->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id')
  ->where('a.order_id', $order->order_id)
  ->get()->result();
$total_payments = 0;
foreach ($payments as $pay) {
    $total_payments += $pay->payment_amount;
}
$subtotal = 0;
foreach ($items as $dt) {
    $subtotal += $dt->unit_price * $dt->qty;
}
$grand_total = $subtotal + $order->tax_amount - $order->discount_amount;
$paying_balance = $order->sub_total - $total_payments;

$logo = base_url('assets/images/company/' . $org->logo);
if (isset($page_type)) {
  if ($page_type == 'email') $logo = 'assets/images/company/' . $org->logo;
}

?>

<head>
  <!-- Meta Tags -->
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Laralink">
  <!-- Site Title -->
  <title><?= $page ?></title>
  <link rel="stylesheet" href="<?= base_url() ?>assets/invoice_templates/css/style.css">

  <style>
    @media print {
      .tm_accent_bg_10 {
        box-shadow: inset 0 0 0 5000px <?= $org->invoice_template_color ?> !important;
        color: <?= $org->text_color ?> !important;
      }

      .tm_invoice_number, .tm_invoice_date  {
        color: <?= $org->text_color ?> !important;
      }
    }

    .tm_accent_bg_10{
      background-color: <?= $org->invoice_template_color ?> !important;
      color: <?= $org->text_color ?> !important;
    }

    .tm_invoice_number, .tm_invoice_date, .txtp  {
        color: <?= $org->text_color ?> !important;
      }
    .section-spacing { margin-bottom: 15px !important; }
  </style>
</head>

<body>
  <div class="tm_container">
    <div class="tm_invoice_wrap">
      <div class="tm_invoice tm_style1 tm_type3" id="tm_download_section">
        <div class="tm_shape_1">
          <svg width="850" height="151" viewBox="0 0 850 151" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M850 0.889398H0V150.889H184.505C216.239 150.889 246.673 141.531 269.113 124.872L359.112 58.0565C381.553 41.3977 411.987 32.0391 443.721 32.0391H850V0.889398Z" fill="#543E9A" fill-opacity="0.1" />
          </svg>
        </div>
        <div class="tm_shape_2">
          <svg width="850" height="151" viewBox="0 0 850 151" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 150.889H850V0.889408H665.496C633.762 0.889408 603.327 10.2481 580.887 26.9081L490.888 93.7224C468.447 110.381 438.014 119.74 406.279 119.74H0V150.889Z" fill="#543E9A" fill-opacity="0.1" />
          </svg>
        </div>
        <div class="tm_invoice_in">
          <div class="tm_invoice_head tm_align_center tm_mb20">
            <div class="tm_invoice_left">
              <div class="tm_logo"><img src="<?= $logo ?>" style="max-width: 200px !important;" alt="Logo"></div>
            </div>
            <div class="tm_invoice_right tm_text_right">
              <div class="tm_primary_color tm_f50 tm_text_uppercase"><?= (isset($page_tag)) ? $page : $order->transaction_type_name ?></div>
            </div>
          </div>
          <div class="tm_invoice_info tm_mb20">
            <div class="tm_invoice_seperator">
              <img src="<?= base_url() ?>assets/invoice_templates/img/arrow_bg.svg" alt="">
            </div>
            <div class="tm_invoice_info_list">
              <p class="tm_invoice_number tm_m0"><?=(isset($page_tag)) ? 'Order No:' : 'Bill No:'?></b> #<?= $order->bill_no ?> <b class="tm_primary_color txtp">#<?= $order->bill_no ?></b></p>
              <p class="tm_invoice_date tm_m0"><?=(isset($page_tag)) ? 'Order ' : 'Bill '?></b> #<?= $order->bill_no ?> Date: <b class="tm_primary_colo txtpr"><?= date('d.m.Y', strtotime($order->order_date)) ?></b></p>
              <p class="tm_invoice_date tm_m0">Due Date: <b class="tm_primary_color txtp"><?= date('d.m.Y', strtotime($order->due_date)) ?></b></p>
              <div class="tm_invoice_info_list_bg tm_accent_bg_10"></div>
            </div>
          </div>
          <div class="tm_invoice_head tm_mb10">
            <div class="tm_invoice_left">
              <p class="tm_mb2"><b class="tm_primary_color"><?=(isset($page_tag)) ? 'From:' : 'Bill To:'?></b></p>
              <p>
                <?= $order->company_name ?><br>
                <b>Attn:</b> <?= $order->contact_person_name ?><br>
                <?= $order->address ?>, <?= $order->city ?><br>
                <?= $order->company_email ?><br>
                <?= $order->company_phone ?>
              </p>

            </div>
            <div class="tm_invoice_right tm_text_right">
              <p class="tm_mb2"><b class="tm_primary_color"><?=(isset($page_tag)) ? 'Deliver to:' : 'Pay to:'?></b> #<?= $order->bill_no ?></b></p>
              <p>
                <?= $org->org_name ?> <br>
                <?= $org->address ?>, <?= $country ?><br>
                <?= $org->email ?><br>
                <?= $org->phone ?><br>
                <b>Tax ID:</b> <?= $org->vat_no ?>
              </p>
            </div>
          </div>
          <div class="tm_table tm_style1 tm_mb30">
            <div class="tm_table_responsive">
              <table class="tm_border_bottom">
                <thead>
                  <tr class="tm_border_top">
                    <th class="tm_width_4 tm_semi_bold tm_primary_color tm_accent_bg_10">Product</th>
                    <th class="tm_width_2 tm_semi_bold tm_primary_color tm_accent_bg_10">Unit Price</th>
                    <th class="tm_width_1 tm_semi_bold tm_primary_color tm_accent_bg_10">Qty</th>
                    <th class="tm_width_1 tm_semi_bold tm_primary_color tm_accent_bg_10">Tax</th>
                    <th class="tm_width_2 tm_semi_bold tm_primary_color tm_accent_bg_10 tm_text_right">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $x = $subtotal = 0;
                  // $items = $this->receipt->receipt_items($order->order_id);
                  foreach ($items as $dt) {
                    $subtotal += $dt->unit_price * $dt->qty;
                  ?>
                    <tr>
                    <td class="tm_width_7">
                          <?= ++$x ?> <?= $dt->item_name ?>
                          <?php if (!empty($dt->description)) { echo '<br><small>' . $dt->description . '</small>'; } ?>
                        </td>
                      <td class="tm_width_2"><?= $CI->order_currency($order->order_id) ?> <?= number_format($dt->unit_price, 2) ?></td>
                      <td class="tm_width_1"><?= $dt->qty ?></td>
                      <td class="tm_width_1"><?= $dt->tax_amount ?></td>
                      <td class="tm_width_2 tm_text_right"><?= $CI->order_currency($order->order_id) ?> <?= $dt->total_amount ?></td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
            <div class="tm_invoice_footer">
              <div class="tm_left_footer">
                <p class="tm_mb2"><b class="tm_primary_color">Notes:</b></p>
                <br>
                <p class="tm_m0"><?= $order->narrative ?></p>
              </div>
              <div class="tm_right_footer">
                <table>
                  <tbody>
                    <tr>
                      <td class="tm_width_3 tm_primary_color tm_border_none tm_bold">Subtoal</td>
                      <td class="tm_width_3 tm_primary_color tm_text_right tm_border_none tm_bold"><?= $CI->order_currency($order->order_id) ?> <?= number_format($subtotal, 2) ?></td>
                    </tr>
                    <tr>
                      <td class="tm_width_3 tm_primary_color tm_border_none tm_pt0">Discount <span class="tm_ternary_color">(<?= ($order->discount_type == 'flat') ? 'flat' : $order->discount_field . '%' ?>)</span></td>
                      <td class="tm_width_3 tm_primary_color tm_text_right tm_border_none tm_pt0">-<?= $CI->order_currency($order->order_id) ?> <?= number_format($order->discount_amount, 2) ?></td>
                    </tr>
                    <tr>
                      <td class="tm_width_3 tm_primary_color tm_border_none tm_pt0">Tax</td>
                      <td class="tm_width_3 tm_primary_color tm_text_right tm_border_none tm_pt0">+<?= $CI->order_currency($order->order_id) ?> <?= number_format($order->tax_amount, 2) ?></td>
                    </tr>
                    <tr class="tm_border_top tm_border_bottom">
                      <td class="tm_width_3 tm_border_top_0 tm_bold tm_f16 tm_primary_color">Grand Total </td>
                      <td class="tm_width_3 tm_border_top_0 tm_bold tm_f16 tm_primary_color tm_text_right">
                        <?= $CI->order_currency($order->order_id) ?> <?= number_format($grand_total, 2) ?>
                      </td>
                    </tr>

                    <?php
                    $xy = 0;
                    foreach ($payments as $pay) {
                      $xy++;
                      if ($xy == 1) {
                        echo '<tr><th colspan="2" style="text-align: center;"><strong>PAYMENTS</strong></th></tr>';
                      }
                    ?>
                      <tr>
                        <td class="tm_width_3 tm_primary_color tm_border_none tm_pt0">
                          <strong><?= $pay->payment_mode_name ?> - <?= $pay->reference ?></strong>
                          <br />
                          <small><i>Date: <?= date('d-m-Y', strtotime($pay->payment_date)) ?></i></small>
                        </td>
                        <td class="tm_width_3 tm_primary_color tm_text_right tm_border_none tm_pt0"><strong><?= $CI->order_currency($order->order_id) ?> <?= number_format($pay->payment_amount, 2) ?></strong></td>
                      </tr>
                    <?php
                    }
                    ?>

                    <?php
                    $balance = $grand_total - $total_payments;
                    if ($balance < 0) $balance = 0;
                    ?>
                    <tr>
                      <td class="tm_width_3 tm_border_top_0 tm_bold tm_f16 tm_primary_color">Balance </td>
                      <td class="tm_width_3 tm_border_top_0 tm_bold tm_f16 tm_primary_color tm_text_right">
                        <?= $CI->order_currency($order->order_id) ?> <?= number_format($balance, 2) ?>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <?php
          if ($order->transaction_type_id == 2) {
            // purchase
          ?>
            <div class="tm_padd_15_20">
              <p class="tm_mb2"><b class="tm_primary_color">Terms & Conditions:</b></p>
              <p class="tm_m0"><?= $org->purchase_disclaimer ?> </p>
            </div>
          <?php
          }
          if ($order->transaction_type_id == 1) {
            // receipt
          ?>
            <div class="tm_text_center">
              <p class="tm_mb5"><b class="tm_primary_color">Terms & Conditions:</b></p>
              <p class="tm_m0"><?= $org->receipt_disclaimer ?> </p>
            </div>
          <?php
          }
          if ($order->transaction_type_id == 10) {
            // quote
          ?>
            <div class="tm_padd_15_20">
              <p class="tm_mb2"><b class="tm_primary_color">Terms & Conditions:</b></p>
              <p class="tm_m0"><?= $org->quote_disclaimer ?> </p>
            </div>
          <?php
          }
          if ($order->transaction_type_id == 11) {
            // invoice
          ?>
            <div class="tm_padd_15_20">
              <p class="tm_mb2"><b class="tm_primary_color">Terms & Conditions:</b></p>
              <p class="tm_m0"><?= $org->invoice_disclaimer ?> </p>
            </div>
          <?php
          }
          ?>
          <div class="tm_padd_15_20" style="padding-top: 0px !important;">
            <small><i>System generated at <?= date("d.m.Y H:i:s") ?></i></small>
          </div>
          <!-- .tm_note -->
        </div>
      </div>
      <div class="tm_invoice_btns tm_hide_print">
        <a href="javascript:window.print()" class="tm_invoice_btn tm_color1">
          <span class="tm_btn_icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512">
              <path d="M384 368h24a40.12 40.12 0 0040-40V168a40.12 40.12 0 00-40-40H104a40.12 40.12 0 00-40 40v160a40.12 40.12 0 0040 40h24" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32" />
              <rect x="128" y="240" width="256" height="208" rx="24.32" ry="24.32" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32" />
              <path d="M384 128v-24a40.12 40.12 0 00-40-40H168a40.12 40.12 0 00-40 40v24" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32" />
              <circle cx="392" cy="184" r="24" fill='currentColor' />
            </svg>
          </span>
          <span class="tm_btn_text">Print</span>
        </a>
      </div>
    </div>
  </div>
  <script src="<?= base_url() ?>assets/invoice_templates/js/jquery.min.js"></script>
  <script src="<?= base_url() ?>assets/invoice_templates/js/jspdf.min.js"></script>
  <script src="<?= base_url() ?>assets/invoice_templates/js/html2canvas.min.js"></script>
  <script src="<?= base_url() ?>assets/invoice_templates/js/main.js"></script>
</body>

</html>