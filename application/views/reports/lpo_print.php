<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $page ?> | JiPOS</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        @font-face {
            font-family: 'DotMatrix Regular';
            font-style: normal;
            font-weight: normal;
            src: local('DotMatrix Regular'), url('<?= base_url('assets/dist/css/dotmatrix_fonts/DOTMATRX.woff') ?>') format('woff');
        }

        @font-face {
            font-family: 'DotMatrix_TR Regular';
            font-style: normal;
            font-weight: normal;
            src: local('DotMatrix_TR Regular'), url('<?= base_url('assets/dist/css/dotmatrix_fonts/DotMatrix_TR.woff') ?>') format('woff');
        }

        html,
        body {
            /* font-family: 'Fake Receipt', sans-serif; */
            /* font-family:'DotMatrix Regular'; */
            /* font-family: 'DotMatrix_TR Regular'; */
            font-size: 12px;
            line-height: 1.41;

            font-family: "Helvetica Neue", Roboto, Arial, "Droid Sans", sans-serif;
            letter-spacing: 2px;
            font-weight: 300;

            margin: 5px;
            height: 99%;
            width: 99%;
        }

        table,
        th,
        td {
            /* border: 1px solid #d6d3d0; */
            border-collapse: collapse;
        }

        .td-h {
            border-top: 1px solid #d6d3d0;
            border-bottom: 1px solid #d6d3d0;

        }

        .tr-h {
            border: 1px solid #d6d3d0;
            text-align: left;
        }

        th {
            text-align: left;
        }

        td p span {
            display: inline-block;
        }

        .b-btm {
            border-bottom: 1px dotted;
        }

        .b-top {
            border-top: 1px dotted;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>

</head>

<body style="background-color: #fff; top: 0; margin-top: 0px">

    <div class="container-fluid" style="margin-bottom: 20px; margin-left: 20px; margin-right: 20px; margin-top: 3px">

        <?php
        $file = 'logo.png';
        $org = $this->db->where('org_id', 1)->get('orgs')->row();
        $customer_supplier = $this->db->where('entity_id', $order_profile->customer_supplier_id)->get('entitys')->row();
        ?>

        <div class="row" style="width: 100%; height: 145px; background-color: #fff;">
            <div style="float:left; width: 55%; text-align: center; color: #403591">
                <p style="font-size: 18px; font-weight: 900">
                    <img src="<?= base_url('assets/' . $file) ?>" style="max-height: 45px;" />
                    <br />
                    NAIROBI MEDICAL STORES LTD
                    <br />
                    <small style="font-size: 10px; font-weight: 300">
                        For Healthcare and Analytical Products
                    </small>
                </p>

            </div>
            <div style="float:right; width: 40%; text-align: right; padding-top: 8px;">
                <p style="text-align: left; font-size: 10px;">
                    THE NMS CENTRE <br />
                    MENELIK ROAD, OFF NGONG ROAD <br />
                    OPPOSITE KISMS TOWERS <br />
                    TEL +254 738 383899/ 07373883 <br />
                    MOBILE +254 738 383899/ 07373883 <br />
                    FAX +254 738 383899 <br />
                    EMAIL: sales@nms.co.ke / accounts@nms.co.ke
                </p>
            </div>
        </div>

        <hr style="width: 100%; color: #403591" />

        <div class="row">

            <div style="width: 100%;">

                <p style="float: right; width: 40%;">
                    <b>
                        <b style="font-size: 15px;"><u><?= strtoupper($page) ?></u></b>
                        <br />
                        VAT: <?= $org->vat_no ?>
                        <br>
                        KRA PIN: <?= $org->kra_pin ?>
                        <br>
                        <?= $org->mpesa_details; ?>
                    </b>
                </p>

                <p style="float: left; width: 30%; border: 1px dotted; border-radius: 5px; padding: 5px; margin-right: 5px;">
                    <b><u>Issued To </u></b>
                    <br />
                    Name: <?= $order_profile->customer_supplier_name ?>
                    <br />
                    Email: <?= $customer_supplier->email ?>
                    <br>
                    Phone: <?= $customer_supplier->phone ?>
                    <br />
                    Address: <?= $customer_supplier->entity_address ?>
                    <br />
                    PIN: <?= $customer_supplier->kra_pin ?>
                </p>

                <p style="float: right; width: 25%;">
                    <b>
                        LPO #: <?= str_pad($order_profile->order_id, 5, '0', STR_PAD_LEFT); ?>
                        <br />
                        Purchase order #: <?= $order_profile->bill_no ?>
                        <br />
                        Date: <?= date('d-m-Y', strtotime($order_profile->time_stamp)) ?>
                        <br />
                        Due date: <?= date('d-m-Y', strtotime($order_profile->time_stamp)) ?>
                    </b>
                </p>

                <div class="row">
                    <div class="" style="width: 100%; padding-top: 10px; padding-bottom: 10px; min-height: 300px">
                        <table style="width: 100%;">
                            <thead class="b-btm b-top">
                                <tr>
                                    <th style="width: 5%;">NO. </th>
                                    <th style="width: 40%;">ITEM</th>
                                    <th style="width: 10%;">QTY</th>
                                    <th style="width: 15%;">UNIT PRICE</th>
                                    <th style="width: 15%;">TAX</th>
                                    <th style="width: 15%;">SUB-TOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_amount = $total_tax = $total_rate = $total_qty = 0;
                                $till_no = 860915;
                                $x = 0;
                                foreach ($order_items as $dt) {
                                    $total_tax += $dt->tax_id;
                                    $total_rate += $dt->rate;
                                    $total_qty += $dt->qty;
                                    $total_amount += $dt->amount;
                                ?>
                                    <tr style="line-height: 15px">
                                        <td><?= ++$x ?></td>
                                        <td><?= $dt->item_name ?></td>
                                        <td><?= $dt->qty ?></td>
                                        <td><?= number_format($dt->rate, 2) ?></td>
                                        <td><?= number_format($dt->tax_id, 2) ?></td>
                                        <td><?= number_format($dt->amount, 2) ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>

                    <div style="width: 100%; padding-bottom: 20px;">
                        <table style="width: 100%;">
                            <tbody>
                                <tr style="line-height: 15px" class="b-top b-btm">
                                    <th style="width: 5%;"></th>
                                    <th style="width: 40%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 15%;">TOTALS</th>
                                    <th style="width: 15%;"><?= number_format($total_tax, 2) ?> </th>
                                    <th style="width: 15%;"><?= number_format($total_amount, 2) ?> </th>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div style="width: 100%; padding-bottom: 10px;">

                        <p>
                            Prepared By: <?= $order_profile->firstname . ' ' . $order_profile->secondname . ' ' . $order_profile->lastname ?>
                            <br />
                            <br />
                            Sign: _____________________________
                        </p>
                        <p style="text-align: center">
                            <b>
                                <br />
                                Thank you for your business!
                            </b>
                        </p>

                        <p style="text-align: right;" class="no-print">
                            <button onclick="window.print()">Print</button>
                        </p>
                    </div>
                </div>

            </div>

        </div>



    </div>

    <!-- <pagebreak /> -->

</body>

</html>