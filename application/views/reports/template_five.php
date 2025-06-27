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

?>

<head>
  <!-- Meta Tags -->
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="Reagan">
  <!-- Site Title -->
  <title> <?= $page ?> </title>
  <link rel="stylesheet" href="<?= base_url() ?>assets/invoice_templates/css/style.css">

  <style>
    @media print {
      .tm_gray_bg {
        color: <?= $org->text_color ?> !important;
        box-shadow: inset 0 0 0 5000px <?= $org->invoice_template_color ?> !important;
        border: none !important;
      }
    }

    .tm_gray_bg {
      color: <?= $org->text_color ?> !important;
      box-shadow: inset 0 0 0 5000px <?= $org->invoice_template_color ?> !important;
      border: none !important;
    }

    hr, .tm_round_border {
      border: 1px solid <?= $org->invoice_template_color ?> !important;
    }
    
  </style>

</head>

<body>
  <div class="tm_container">
    <div class="tm_invoice_wrap">
      <div class="tm_invoice tm_style2" id="tm_download_section">
        <div class="tm_invoice_in">
          <div class="tm_invoice_content">
            <div class="tm_invoice_head tm_mb10 tm_border_none">
              <div class="tm_invoice_left">
                <div class="tm_logo"><img src="<?= $logo ?>" style="max-width: 200px !important;" alt="Logo"></div>
              </div>
              <div class="tm_invoice_right tm_text_right">
                <b class="tm_f30 tm_medium tm_primary_color"><?= (isset($page_tag)) ? $page : $order->transaction_type_name ?></b>
                <p class="tm_m0"><b class="tm_medium tm_primary_color"><?=(isset($page_tag)) ? 'Order No:' : 'Bill No:'?></b> #<?= $order->bill_no ?></p>
                <p class="tm_m0"><b class="tm_medium tm_primary_color">Date:</b> <?= date('d/m/Y', strtotime($order->order_date)) ?></p>
                <p class="tm_m0"><b class="tm_medium tm_primary_color">Due:</b> <?= date('d/m/Y', strtotime($order->due_date)) ?></p>
              </div>
            </div>
            <div class="tm_grid_row tm_col_2 tm_invoice_info_in tm_round_border tm_mb30">
              <div class="tm_border_right tm_border_none_sm">
                <p class="tm_mb2"><b class="tm_primary_color"><?=(isset($page_tag)) ? 'Deliver to:' : 'Bill to:'?></b></p>
                <p class="tm_m0">
                  <?= $order->company_name ?><br>
                  <b>Attn:</b> <?= $order->contact_person_name ?> <br />
                  <?= $order->address ?>, <?= $order->city ?> <br>
                  <?= $order->company_email ?> <br>
                  <?= $order->company_phone ?>
                </p>
              </div>
              <div>
                <p class="tm_mb2"><b class="tm_primary_color"><?=(isset($page_tag)) ? 'From:' : 'Pay To:'?></b></p>
                <p class="tm_m0">
                  <?= $org->org_name ?> <br>
                  <?= $org->address ?>, <?= $country ?> <br />
                  <?= $org->email ?><br>
                  <?= $org->phone ?><br>
                  <b>Tax ID:</b> <?= $org->vat_no ?>
                </p>
              </div>
            </div>
            <div class="tm_table tm_style1">
              <div class="tm_round_border">
                <div class="tm_table_responsive">
                  <table>
                    <thead>
                      <tr>
                        <th class="tm_width_1 tm_semi_bold tm_primary_color tm_gray_bg">#</th>
                        <th class="tm_width_4 tm_semi_bold tm_primary_color tm_gray_bg">Product</th>
                        <th class="tm_width_2 tm_semi_bold tm_primary_color tm_gray_bg">Unit cost</th>
                        <th class="tm_width_2 tm_semi_bold tm_primary_color tm_gray_bg">Qty</th>
                        <th class="tm_width_2 tm_semi_bold tm_primary_color tm_gray_bg">Tax</th>
                        <th class="tm_width_2 tm_semi_bold tm_primary_color tm_gray_bg tm_text_right">Subtotal</th>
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
                          <td class="tm_width_1"><?= ++$x ?>. </td>
                          <td class="tm_width_7">
                          <?= ++$x ?> <?= $dt->item_name ?>
                          <?php if (!empty($dt->description)) { echo '<br><small>' . $dt->description . '</small>'; } ?>
                        </td>
                          <td class="tm_width_2"><?= $CI->order_currency($order->order_id) ?> <?= number_format($dt->unit_price, 2) ?></td>
                          <td class="tm_width_2"><?= $dt->qty ?></td>
                          <td class="tm_width_2"><?= $dt->tax_amount ?></td>
                          <td class="tm_width_2 tm_text_right"><?= $CI->order_currency($order->order_id) ?> <?= $dt->total_amount ?></td>
                        </tr>
                      <?php
                      }
                      ?>

                    </tbody>
                  </table>
                </div>
              </div>
              <div class="tm_invoice_footer tm_mb15">
                <div class="tm_left_footer">
                  <p class="tm_mb2"><b class="tm_primary_color">Notes:</b></p>
                  <p class="tm_m0"><?= $order->narrative ?></p>
                </div>
                <div class="tm_right_footer">
                  <table class="tm_mb15">
                    <tbody>
                      <tr>
                        <td class="tm_width_3 tm_primary_color tm_border_none tm_bold">Subtoal</td>
                        <td class="tm_width_3 tm_primary_color tm_text_right tm_border_none tm_bold"><?= $CI->order_currency($order->order_id) ?> <?= number_format($subtotal, 2) ?></td>
                      </tr>
                      <tr>
                        <td class="tm_width_3 tm_danger_color tm_border_none tm_pt0">Discount (<?= ($order->discount_type == 'flat') ? 'flat' : $order->discount_field . '%' ?>)</td>
                        <td class="tm_width_3 tm_danger_color tm_text_right tm_border_none tm_pt0">-<?= $CI->order_currency($order->order_id) ?> <?= number_format($order->discount_amount, 2) ?></td>
                      </tr>
                      <tr>
                        <td class="tm_width_3 tm_primary_color tm_border_none tm_pt0">Tax </td>
                        <td class="tm_width_3 tm_primary_color tm_text_right tm_border_none tm_pt0">+<?= $CI->order_currency($order->order_id) ?> <?= number_format($order->tax_amount, 2) ?></td>
                      </tr>
                      <tr>
                        <td class="tm_width_3 tm_border_top_0 tm_bold tm_f18 tm_primary_color tm_gray_bg tm_radius_6_0_0_6">Grand Total </td>
                        <td class="tm_width_3 tm_border_top_0 tm_bold tm_f18 tm_primary_color tm_text_right tm_gray_bg tm_radius_0_6_6_0">
                          <?= $CI->order_currency($order->order_id) ?> <?= number_format($subtotal + $order->tax_amount - $order->discount_amount, 2) ?>
                        </td>
                      </tr>

                      <?php
                      $xy = 0;
                      foreach ($payments as $pay) {
                        $total_payments += $pay->payment_amount;
                        $xy++;
                        if ($xy == 1) {
                          echo '<tr><th  class="tm_border_top_0 tm_f18 tm_radius_6_0_0_6" colspan="2" style="text-align: center;"><strong>PAYMENTS</strong></th></tr>';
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

                      <tr>
                        <td class="tm_width_3 tm_border_top_0 tm_bold tm_f18 tm_primary_color tm_gray_bg tm_radius_6_0_0_6"><strong>Balance</strong></td>
                        <td class="tm_width_3 tm_border_top_0 tm_bold tm_f18 tm_primary_color tm_text_right tm_gray_bg tm_radius_0_6_6_0"><strong><?= $CI->order_currency($order->order_id) ?> <?= number_format($subtotal + $order->tax_amount - $order->discount_amount - $total_payments, 2) ?></strong></td>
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
              <div class="tm_note tm_text_center tm_font_style_normal">
                <hr class="tm_mb15">
                <p class="tm_mb2"><b class="tm_primary_color">Terms & Conditions</b></p>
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
              <div class="tm_note tm_text_center tm_font_style_normal">
                <hr class="tm_mb15">
                <p class="tm_mb2"><b class="tm_primary_color">Terms & Conditions</b></p>
                <p class="tm_m0"><?= $org->quote_disclaimer ?> </p>
              </div>
            <?php
            }
            if ($order->transaction_type_id == 11) {
              // invoice
            ?>
              <div class="tm_note tm_text_center tm_font_style_normal">
                <hr class="tm_mb15">
                <p class="tm_mb2"><b class="tm_primary_color">Terms & Conditions</b></p>
                <p class="tm_m0"><?= $org->invoice_disclaimer ?> </p>
              </div>
            <?php
            }
            ?>

            <div class="tm_text_center">
              <small><i>System generated at <?= date("d.m.Y H:i:s") ?></i></small>
            </div>
            <!-- .tm_note -->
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