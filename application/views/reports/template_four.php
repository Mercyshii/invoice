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
$total_payments = $paying_balance = 0;
$total_payments = $this->db->select_sum('payment_amount')->where('order_id', $order->order_id)->get('order_payments')->row('payment_amount');
$paying_balance = $order->sub_total - $total_payments;

$logo = base_url('assets/images/company/' . $org->logo);
if (isset($page_type)) {
  if ($page_type == 'email') $logo = 'assets/images/company/' . $org->logo;
}

$subtotal = 0;
foreach ($items as $dt) {
    $subtotal += $dt->unit_price * $dt->qty;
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
        color: <?= $org->text_color ?> !important;
        box-shadow: inset 0 0 0 5000px <?= $org->invoice_template_color ?> !important;
        border: none !important;
      }

      .tm_body_lineheight {
        color: <?= $org->text_color ?> !important;
      }

      .tm_accent_border {
        border-color: <?= $org->invoice_template_color ?> !important;
      }
    }

    .tm_accent_bg_10 {
      color: <?= $org->text_color ?> !important;
      box-shadow: inset 0 0 0 5000px <?= $org->invoice_template_color ?> !important;
      border: none !important;
    }

    .tm_body_lineheight {
      color: <?= $org->text_color ?> !important;
    }

    .tm_accent_border, .tm_bottom_invoice {
      border-color: <?= $org->invoice_template_color ?> !important;
    }
    .section-spacing { margin-bottom: 15px !important; }
  </style>
</head>

<body>
  <div class="tm_container">
    <div class="tm_invoice_wrap">
      <div class="tm_invoice tm_style2 tm_type1 tm_accent_border tm_radius_0 tm_small_border" id="tm_download_section">
        <div class="tm_invoice_in">
          <div class="tm_invoice_head tm_mb20 tm_m0_md">
            <div class="tm_invoice_left">
              <div class="tm_logo">
                <img src="<?= $logo ?>" alt="Logo" style="max-width: 200px !important;">
              </div>
            </div>
            <div class="tm_invoice_right">
              <div class="tm_grid_row tm_col_3">
                <div class="tm_text_center">
                  <p class="tm_accent_color tm_mb0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512" fill="currentColor">
                      <path d="M424 80H88a56.06 56.06 0 00-56 56v240a56.06 56.06 0 0056 56h336a56.06 56.06 0 0056-56V136a56.06 56.06 0 00-56-56zm-14.18 92.63l-144 112a16 16 0 01-19.64 0l-144-112a16 16 0 1119.64-25.26L256 251.73l134.18-104.36a16 16 0 0119.64 25.26z" />
                    </svg>
                  </p>
                  <?= $org->email ?>
                </div>
                <div class="tm_text_center">
                  <p class="tm_accent_color tm_mb0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512" fill="currentColor">
                      <path d="M391 480c-19.52 0-46.94-7.06-88-30-49.93-28-88.55-53.85-138.21-103.38C116.91 298.77 93.61 267.79 61 208.45c-36.84-67-30.56-102.12-23.54-117.13C45.82 73.38 58.16 62.65 74.11 52a176.3 176.3 0 0128.64-15.2c1-.43 1.93-.84 2.76-1.21 4.95-2.23 12.45-5.6 21.95-2 6.34 2.38 12 7.25 20.86 16 18.17 17.92 43 57.83 52.16 77.43 6.15 13.21 10.22 21.93 10.23 31.71 0 11.45-5.76 20.28-12.75 29.81-1.31 1.79-2.61 3.5-3.87 5.16-7.61 10-9.28 12.89-8.18 18.05 2.23 10.37 18.86 41.24 46.19 68.51s57.31 42.85 67.72 45.07c5.38 1.15 8.33-.59 18.65-8.47 1.48-1.13 3-2.3 4.59-3.47 10.66-7.93 19.08-13.54 30.26-13.54h.06c9.73 0 18.06 4.22 31.86 11.18 18 9.08 59.11 33.59 77.14 51.78 8.77 8.84 13.66 14.48 16.05 20.81 3.6 9.53.21 17-2 22-.37.83-.78 1.74-1.21 2.75a176.49 176.49 0 01-15.29 28.58c-10.63 15.9-21.4 28.21-39.38 36.58A67.42 67.42 0 01391 480z" />
                    </svg>
                  </p>
                  <?= $org->phone ?>
                </div>
                <div class="tm_text_center">
                  <p class="tm_accent_color tm_mb0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512" fill="currentColor">
                      <circle cx="256" cy="192" r="32" />
                      <path d="M256 32c-88.22 0-160 68.65-160 153 0 40.17 18.31 93.59 54.42 158.78 29 52.34 62.55 99.67 80 123.22a31.75 31.75 0 0051.22 0c17.42-23.55 51-70.88 80-123.22C397.69 278.61 416 225.19 416 185c0-84.35-71.78-153-160-153zm0 224a64 64 0 1164-64 64.07 64.07 0 01-64 64z" />
                    </svg>
                  </p>
                  <?= $org->address ?>, <?= $country ?>
                </div>
              </div>
            </div>
            <div class="tm_shape_bg tm_accent_bg_10 tm_border tm_accent_border_20"></div>
          </div>
          <div class="tm_invoice_info tm_mb30 tm_align_center">
            <div class="tm_invoice_info_left tm_mb20_md">
              <p class="tm_mb0">
                <b class="tm_primary_color">Serial No. </b>#<?= $order->bill_no ?> <br>
                <b class="tm_primary_color">Bill Date: </b><?= date('d M Y', strtotime($order->order_date)) ?> <br>
                <b class="tm_primary_color">Due Date: </b><?= date('d M Y', strtotime($order->due_date)) ?>
              </p>
            </div>
            <div class="tm_invoice_info_right">
              <div class="tm_border tm_accent_border_20 tm_radius_0 tm_accent_bg_10 tm_curve_35 tm_text_center">
                <div>
                  <b class="tm_accent_color tm_f26 tm_medium tm_body_lineheight">
                    Total: <?= $CI->order_currency($order->order_id) ?> <?= number_format($subtotal + $order->tax_amount - $order->discount_amount, 2) ?>
                  </b>
                </div>
              </div>
            </div>
          </div>
          <h2 class="tm_f16 tm_section_heading tm_accent_border_20 tm_mb0"><span class="tm_accent_bg_10 tm_radius_0 tm_curve_35 tm_border tm_accent_border_20 tm_border_bottom_0 tm_accent_color"><span><?= (isset($page_tag)) ? $page : $order->transaction_type_name ?> To</span></span></h2>
          <div class="tm_table tm_style1 tm_mb30">
            <div class="tm_border  tm_accent_border_20 tm_border_top_0">
              <div class="tm_table_responsive">
                <table>
                  <tbody>
                    <tr>
                      <td class="tm_width_6 tm_border_top_0">
                        <b class="tm_primary_color tm_medium">Name: </b><?= $order->company_name ?> <br />
                        <b class="tm_primary_color tm_medium"><b>Attn:</b> </b><?= $order->contact_person_name ?>
                      </td>
                      <td class="tm_width_6 tm_border_top_0 tm_border_left tm_accent_border_20">
                        <b class="tm_primary_color tm_medium">Phone: </b><?= $order->company_phone ?>
                      </td>
                    </tr>
                    <tr>
                      <td class="tm_width_6 tm_accent_border_20">
                        <b class="tm_primary_color tm_medium">Email: </b><?= $order->company_email ?>
                      </td>
                      <td class="tm_width_6 tm_border_left tm_accent_border_20">
                        <b class="tm_primary_color tm_medium">Address: </b><?= $order->address ?>, <?= $order->city ?>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="tm_table tm_style1">
            <div class="tm_border tm_accent_border_20">
              <div class="tm_table_responsive">
                <table>
                  <thead>
                    <tr>
                      <th class="tm_width_5 tm_semi_bold tm_accent_color tm_accent_bg_10">Product</th>
                      <th class="tm_width_2 tm_semi_bold tm_accent_color tm_accent_bg_10">Unit Price</th>
                      <th class="tm_width_1 tm_semi_bold tm_accent_color tm_accent_bg_10">Qty</th>
                      <th class="tm_width_1 tm_semi_bold tm_accent_color tm_accent_bg_10">Tax</th>
                      <th class="tm_width_2 tm_semi_bold tm_accent_color tm_accent_bg_10 tm_text_right">Subtotal</th>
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
                        <td class="tm_width_5 tm_accent_border_20">
                          <?= ++$x ?>. <?= $dt->item_name ?>
                          <?php if (!empty($dt->description)) { echo '<br><small>' . $dt->description . '</small>'; } ?>
                        </td>
                        <td class="tm_width_2 tm_accent_border_20"><?= $CI->order_currency($order->order_id) ?> <?= number_format($dt->unit_price, 2) ?></td>
                        <td class="tm_width_1 tm_accent_border_20"><?= $dt->qty ?></td>
                        <td class="tm_width_1 tm_accent_border_20"><?= $dt->tax_amount ?></td>
                        <td class="tm_width_2 tm_accent_border_20 tm_text_right"><?= $CI->order_currency($order->order_id) ?> <?= $dt->total_amount ?></td>
                      </tr>
                    <?php
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tm_invoice_footer tm_mb15 tm_m0_md">
              <div class="tm_left_footer">
                <p class="tm_mb2"><b class="tm_primary_color">Notes:</b></p>
                <br>
                <p class="tm_m0"><?= $order->narrative ?></p>
              </div>
              <div class="tm_right_footer">
                <table class="tm_mb15 tm_m0_md">
                  <tbody>
                    <tr>
                      <td class="tm_width_3 tm_primary_color tm_border_none tm_medium">Subtotal</td>
                      <td class="tm_width_3 tm_primary_color tm_text_right tm_border_none tm_medium"><?= $CI->order_currency($order->order_id) ?> <?= number_format($subtotal, 2) ?></td>
                    </tr>
                    <tr>
                      <td class="tm_width_3 tm_danger_color tm_border_none tm_pt0">Discount (<?= ($order->discount_type == 'flat') ? 'flat' : $order->discount_field . '%' ?>)</td>
                      <td class="tm_width_3 tm_danger_color tm_text_right tm_border_none tm_pt0">-<?= $CI->order_currency($order->order_id) ?> <?= number_format($order->discount_amount, 2) ?></td>
                    </tr>
                    <tr>
                      <td class="tm_width_3 tm_primary_color tm_border_none tm_pt0">Tax</td>
                      <td class="tm_width_3 tm_primary_color tm_text_right tm_border_none tm_pt0">+<?= $CI->order_currency($order->order_id) ?> <?= number_format($order->tax_amount, 2) ?></td>
                    </tr>
                    <tr class="tm_accent_border_20 tm_border">
                      <td class="tm_width_3 tm_bold tm_f16 tm_border_top_0 tm_accent_color tm_accent_bg_10">Grand Total </td>
                      <td class="tm_width_3 tm_bold tm_f16 tm_border_top_0 tm_accent_color tm_text_right tm_accent_bg_10">
                        <?= $CI->order_currency($order->order_id) ?> <?= number_format($subtotal + $order->tax_amount - $order->discount_amount, 2) ?>
                      </td>
                    </tr>

                    <?php
                    $total_payments = 0;
                    $xy = 0;
                    foreach ($payments as $pay) {
                      $total_payments += $pay->payment_amount;
                      $xy++;
                      if ($xy == 1) {
                        echo '<tr class="tm_accent_border_20"><th colspan="2" style="text-align: center; border-bottom: 1px solid rgba(0, 122, 255, 0.1) !important"><strong>PAYMENTS</strong></th></tr>';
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
                    $grand_total = $subtotal + $order->tax_amount - $order->discount_amount;
                    $balance = $grand_total - $total_payments;
                    if ($balance < 0) $balance = 0;
                    ?>
                    <tr class="tm_accent_border_20 tm_border">
                      <td class="tm_width_3 tm_bold tm_f16 tm_border_top_0 tm_accent_color tm_accent_bg_10">Balance</td>
                      <td class="tm_width_3 tm_bold tm_f16 tm_border_top_0 tm_accent_color tm_text_right tm_accent_bg_10">
                        <strong><?= $CI->order_currency($order->order_id) ?> <?= number_format($balance, 2) ?></strong>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="tm_bottom_invoice tm_accent_border_20">
            <div class="tm_bottom_invoice_left">
              <p class="tm_m0 tm_f18 tm_accent_color tm_mb5">Thank you for your business.</p>

              <?php
              if ($order->transaction_type_id == 2) {
                // purchase
              ?>
                <p class="tm_primary_color tm_f12 tm_m0 tm_bold">Terms & Conditions:</b></p>
                <p class="tm_m0 tm_f12"><?= $org->purchase_disclaimer ?> </p>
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
                <p class="tm_primary_color tm_f12 tm_m0 tm_bold">Terms & Conditions:</b></p>
                <p class="tm_m0 tm_f12"><?= $org->quote_disclaimer ?> </p>
              <?php
              }
              if ($order->transaction_type_id == 11) {
                // invoice
              ?>
                <p class="tm_primary_color tm_f12 tm_m0 tm_bold">Terms & Conditions:</b></p>
                <p class="tm_m0 tm_f12"><?= $org->invoice_disclaimer ?> </p>
              <?php
              }
              ?>
            </div>
            <div class="tm_bottom_invoice_right tm_mobile_hide">
              <div class="tm_logo">
                <img src="<?= $logo ?>" style="max-width: 200px !important;" alt="Logo">
              </div>
              <div style="padding-top: 10px !important;">
                <small><i>System generated at <?= date("d.m.Y H:i:s") ?></i></small>
              </div>
            </div>
          </div>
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