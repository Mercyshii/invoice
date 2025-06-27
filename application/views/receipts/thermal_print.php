<tr>
    <td class="left"><strong>TOTAL</strong></td>
    <td class="right"><strong><?= $CI->order_currency($receipt_header->order_id) ?> <?= number_format($receipt_header->sub_total + $receipt_header->tax_amount - $receipt_header->discount_amount, 2) ?></strong></td>
</tr> 