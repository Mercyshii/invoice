<!DOCTYPE html>
<html lang="en">

<head>
    <title>INVOICE</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://fonts.googleapis.com/css?family=Barlow' rel='stylesheet'>
    
          <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
          <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <style>
       



        html,
        body {
            font-family: 'Barlow';font-size: 22px;

            font-size: 12px;
            line-height: 1.41;

            letter-spacing: 2px;
            font-weight: 300;
            margin: 5px;
            height: 99%;
           
        }
        .ui-button{
 padding:5px;   
 border:none;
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
            border-bottom: 1px solid #800000;
        }

        .b-top {
            border-top: 1px solid #800000;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
        @import url(https://fonts.googleapis.com/css?family=Lato:700);


/* common */
.ribbon {
  width: 150px;
  height: 150px;
  overflow: hidden;
  position: absolute;
}
.ribbon::before,
.ribbon::after {
  position: absolute;
  z-index: -1;
  content: '';
  display: block;
  border: 5px solid red;
}
.ribbon span {
  position: absolute;
  display: block;
  width: 225px;
  padding: 15px 0;
  background-color:red;
  box-shadow: 0 5px 10px rgba(0,0,0,.1);
  color: #fff;
  font: 700 18px/1 'Lato', sans-serif;
  text-shadow: 0 1px 1px rgba(0,0,0,.2);
  text-transform: uppercase;
  text-align: center;
}

/* top right*/
.ribbon-top-right {
  top: -10px;
  right: -10px;
}
.ribbon-top-right::before,
.ribbon-top-right::after {
  border-top-color: transparent;
  border-right-color: transparent;
}
.ribbon-top-right::before {
  top: 0;
  left: 0;
}
.ribbon-top-right::after {
  bottom: 0;
  right: 0;
}
.ribbon-top-right span {
  left: -25px;
  top: 30px;
  transform: rotate(45deg);
}

    </style>

</head>
<script>
    
			function generatePDF() {
                document.getElementById("btn1").remove();
                document.getElementById("btn2").remove();
                document.getElementById("btn3").remove();
                
//                 var style = "<style>";
//   style = style + "#ui-button {display: none !important;}";
				// Choose the element that our invoice is rendered in.
				const element = document.getElementById('invoice');
				// Choose the element and save the PDF for our user.
				html2pdf().from(element).save();
			}
		</script>
<body style="background-color: #fff;" id="invoice">
<div class="no-print" >
        <button  class="ui-button" id="btn1" data-exclude="true"  onclick="generatePDF()" style="background: dodgerblue; color:white;"><i class="fa  fa-file-pdf-o"><span style="margin-left:5px">Download</span></i></button>
        <button class="ui-button" id="btn2" style="background: #E1341E; color:white;" onclick="window.print()"><i class="fa  fa-print"><span style="margin-left:5px">Print</span></i></button>
        <a href="<?php echo base_url('Business/share_invoice/'.$order_profile->order_id )?>" class="ui-button" id="btn3" style="background:#4BE41B; color:white"><i class="fa  fa-envelope"><span style="margin-left:5px">Email</span></i></a>

    </div>
    <div class="container-fluid" style="margin-bottom: 20px; margin-left: 20px; margin-right: 20px; margin-top: 3px">

        <?php
     
        $org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
        $file = $org->logo;
        $customer_supplier = $this->db->where('entity_id', $order_profile->customer_supplier_id)->get('entitys')->row();
        ?>

        <div class="row" style="width: 100%; height: 145px; background-color: #fff;">
            <div style="float:left; width: 55%; color: #403591">
                <p style="font-size: 18px; font-weight: 900">
                    <img src="<?= base_url('assets/images/profile/' . $file) ?>" style="max-height: 45px; padding-top:70px;" />
            
              
                   
                </p>

            </div>

            <div style="float:right; width:30%; padding-top:40px; text-align:left" class="box">
            <div class="ribbon ribbon-top-right" ><span>UNPAID</span></div>
                <p  font-size: 10px;>
                 <b><?php echo $org->org_name ?></b><br />
                 <?php echo $org->box_number ?> <br />
                 <?php echo $org->address ?>, KENYA <br />
                   
                    PHONE <?php echo $org->phone ?> <br />
            
                    EMAIL: <?php echo $org->email ?>
                    <!-- WEBSITE: iosoftsolutions.co.ke  -->
                </p>
            </div>
        </div>
        <br/> <br/>
        <div class="row" style="background:	#F0F0F0; margin-top:35px;">
                    <div class="" style="width: 100%; padding-top:10px; padding-left:10px; padding-bottom: 10px;">
                     
                    <p >
                    <b>
                        Invoice #: <?= str_pad($order_profile->order_id, 5, '0', STR_PAD_LEFT); ?> </b>
                        <br />
                        Purchase order #: <?= $order_profile->bill_no ?>
                        <br />
                        Date: <?= date('d-m-Y', strtotime($order_profile->time_stamp)) ?>
                        <br />
                        Due date: <?= date('d-m-Y', strtotime($order_profile->time_stamp)) ?>
                   
                </p>
                    </div>   
                </div>
        <hr style="width: 100%; color: #800000; background:#800000" />

        <div class="row">

            <div style="width: 100%;">

                <p style="float: right; width: 15%;">
                    <b>
                        <b style="font-size: 15px; color: #800000"><u><?= strtoupper($page) ?></u></b>
                        <br />
                        VAT: <?= $org->vat_no ?>
                        <br>
                        KRA PIN: <?= $org->kra_pin ?>
                        <br>
                        <?= $org->mpesa_details; ?>
                    </b>
                </p>

                <p style="float: left; width: 30%;  padding: 5px; margin-right: 5px;">
                    <b><u style=color:#800000>Invoiced To </u></b>
                    <br />
                    <strong>Name:</strong> <?= $order_profile->customer_supplier_name ?>
                    <br />
                    <strong>Email: </strong><?= $customer_supplier->email ?>
                    <br>
                    <strong> Phone:</strong> <?= $customer_supplier->phone ?>
                    <br />
                    <strong> Address:</strong> <?= $customer_supplier->entity_address ?>
                    <br />
                    <strong> PIN: </strong> <?= $customer_supplier->kra_pin ?>
                </p>

                

                <div class="row" >
                    <div class="" style="width: 100%; padding-top: 10px; padding-bottom: 10px; min-height: 300px;">
                        <table style="width: 100%; ">
                            <thead class="b-btm b-top" style="background:	#F0F0F0;">
                                <tr>
                                 
                                    <th style="width: 19%;">ITEM</th>
                                   
                                    <th style="width: 8%;">QTY</th>
                                  
                                    <th style="width: 11%;">UNIT PRICE</th>
                                    <th style="width: 8%;">Disc(%)</th>
                                    <th style="width: 10%;">TAX</th>
                                    <th style="width: 11%;">SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_amount = $total_tax = $total_rate = $total_qty = $total_discount = 0;
                                $x = 0;
                                foreach ($order_items as $dt) {
                                    $total_tax += $dt->tax_id;
                                    $total_rate += $dt->rate * $dt->qty;
                                    $total_discount += $dt->discount;
                                    $total_qty += $dt->qty;
                                    $total_amount += $dt->amount;
                                ?>
                                    <tr style="line-height: 15px">
                                   
                                        <td><?= $dt->item_name ?></td>
                                      
                                        <td><?= $dt->qty ?></td>
                                       
                                        <td><?= number_format($dt->rate, 2) ?></td>
                                        <td><?= number_format($dt->discount_percentage) ?></td>
                                        <td><?= number_format($dt->tax_id, 2) ?></td>
                                        <td><?= number_format($dt->amount, 2) ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>

                    <div style="width: 100%; padding-bottom: 10px;">
                        <table style="width: 100%;">
                            <tbody>
                                <tr style="line-height: 15px">
                                    <th style="width: 5%;"></th>
                                    <th style="width: 19%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 11%;"></th>
                                    <th style="width: 18%;">Total before TAX</th>
                                    <th style="width: 11%;"><?= number_format($total_rate, 2) ?></th>
                                </tr>
                                <tr style="line-height: 15px">
                                    <th style="width: 5%;"></th>
                                    <th style="width: 19%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 11%;"></th>
                                    <th style="width: 18%;">Discount</th>
                                    <th style="width: 11%;"><?= number_format($total_discount, 2) ?></th>
                                </tr>
                                <tr style="line-height: 15px">
                                    <th style="width: 5%;"></th>
                                    <th style="width: 19%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 11%;"></th>
                                    <th style="width: 18%;">Tax(VAT)</th>
                                    <th style="width: 11%;"><?= number_format($total_tax, 2) ?></th>
                                </tr>
                                <tr style="line-height: 15px">
                                    <th style="width: 5%;"></th>
                                    <th style="width: 19%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 11%;"></th>
                                    <th style="width: 18%;">TOTAL DUE</th>
                                    <th style="width: 11%;"><?= number_format($total_amount, 2) ?></th>
                                </tr>
                                <?php if ($order_profile->paid_status == 2) echo
                                        '  <tr> 
                                        <th style="width: 5%;"></th>
                                    <th style="width: 19%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 8%;"></th>
                                    <th style="width: 10%;"></th>
                                    <th style="width: 11%;"></th>
                                        <th style="width: 18%; font-weight:900">AMOUNT PAID</th>
                                        <th style="width: 11%;font-weight:900"> '.number_format($order_profile->paid_amount, 2).'</th>
                                        </tr> 
                                        <tr>
                                        <th style="width: 5%;"></th>
                                        <th style="width: 19%;"></th>
                                        <th style="width: 8%;"></th>
                                        <th style="width: 10%;"></th>
                                        <th style="width: 8%;"></th>
                                        <th style="width: 10%;"></th>
                                        <th style="width: 11%;"></th>
                                        <th style="width: 18%;">TOTAL DUE:</th>
                                       
                                        <th style="width: 11%;">'.number_format($order_profile->paying_balance, 2).' </th>
                                        </tr>
                                      '
                                        ?>
                            </tbody>
                        </table>
                    </div>

                    <div style="width: 100%; padding-top: 10px; padding-left:10px;  background:#F0F0F0 !important">
                        <p>
                            Prepared by:  <?= $org->org_name ?>
                        </p>

                        <p style="font-size:9px; " >
                           
                            <hr/>
                          
                           Payments can be done by mpesa,cash or cheque via paybill no:1234 or Bank Accnt: 02342424242. 
                        All invoices are to be within 15 days of receipt.A 3% interest per month will be charged on all overduew accounts
                        </p>
                      
                      
                    </div>
                </div>

            </div>

        </div>



    </div>
</body>
<pagebreak />

</html>
