<tr>
    <td class="left"><strong>TOTAL</strong></td>
    <td class="right"><strong><?= $CI->default_currency()->currency_code ?> <?= number_format($invoice_header->sub_total + $invoice_header->tax_amount - $invoice_header->discount_amount, 2) ?></strong></td>
</tr> 