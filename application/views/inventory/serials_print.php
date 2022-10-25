<!DOCTYPE html>
<html lang="en">

<head>
    <title><?= $page ?> | Jiwani Tech Limited</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: "Helvetica Neue", Roboto, Arial, "Droid Sans", sans-serif;
            font-size: 10px;
            font-weight: 400;
            line-height: 1.471;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .td-h {
            border-top: 1px solid black;
            border-bottom: 1px solid black;
        }
    </style>

</head>

<body style="background-color: #fff; top: 0; margin-top: 0px">

    <div class="container-fluid" style="margin-bottom: 20px; margin-left: 20px; margin-right: 20px; margin-top: 3px">

        <div class="row">


            <div style="width: 100%;">

                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <div class="table" style="margin-top: 90px;">
                            <table>
                                <tbody id="table-data">
                                    <?php

                                    if (isset($qty)) {
                                        // forloop
                                        for($x = 0; $x < $qty; $x++) {
                                            ?>
                                            <tr>
                                                <td style="text-align: center"> <img src="<?php echo base_url('assets/barcodes/' . $item->reference); ?>" class="img img-responsive" style="max-height: 120px; padding-bottom: 25px;" /> </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        foreach ($serials as $dt) {
                                    ?>
                                            <tr>
                                                <td style="text-align: center"> <img src="<?php echo base_url('assets/barcodes/' . $dt->reference); ?>" class="img img-responsive" style="max-height: 120px; padding-bottom: 25px;" /> </td>
                                            </tr>
                                    <?php
                                        }
                                    }

                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>



    </div>

    <pagebreak />

</body>

</html>