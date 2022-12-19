<script type="text/javascript" src="https://www.google.com/jsapi"></script>
<script>
src="https://www.gstatic.com/charts/loader.js">
</script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<?php
$CI = &get_instance();

?>

<?php
$sales = $this->db->select("SUM(net_amount) as net_amount")
->from('orders')->where('org_id',$_SESSION['orgid'])->get()->row();
$today=Date("Y-m-d");

$today_sales = $this->db->select("SUM(net_amount) as net_amount")
    ->from('orders')
    ->WHERE('time_stamp',$today)
    ->where('org_id',$_SESSION['orgid'])->get()->row();

    $today_balance = $this->db->select("SUM(paying_balance) as paying_balance")
    ->from('orders')
    ->WHERE('time_stamp',$today)
    ->where('org_id',$_SESSION['orgid'])->get()->row();

    $today_discount = $this->db->select("SUM(discount) as discount")
    ->from('orders')
    ->WHERE('time_stamp',$today)
    ->where('org_id',$_SESSION['orgid'])->get()->row();
//declarations
$today = date('Y-m-d');
if (isset($_SESSION['filterdate'])) {
    $today = $_SESSION['filterdate'];
}



// #fast moving products
// $qry = 'SELECT a.item_id, SUM(a.qty) AS tt_qty, COUNT(a.item_id) AS tt_count, b.item_name, b.barcode 
// 	        FROM order_items AS a
//                 JOIN items AS b ON a.item_id = b.item_id 
//                 -- WHERE a.store_id=
//                 GROUP BY a.item_id 
//                 ORDER BY tt_qty DESC LIMIT 15';
// $prods = $this->db->query($qry)->result();

#get profit
$org_id=$_SESSION['orgid'];
$get_profit = $this->db->query("SELECT
                    SUM(amount -(a.buying_price * a.qty)) AS profit,
                    b.date_time, b.paid_amount, b.paying_balance
                    FROM
                        order_items as a
                    JOIN 
                        orders as b ON b.order_id = a.order_id
                        
                    WHERE
                        a.transaction_type_id IN(1, 3) AND b.date_time = '$today' AND a.store_id='$org_id' ")->row();
$profit = $get_profit->profit;



$this->db->select('entity_id');
$this->db->from('entitys');
$this->db->where('system_role',4);
$this->db->where('org_id',$_SESSION['orgid']);
$customers= $this->db->count_all_results();		

$this->db->select('item_id');
$this->db->from('items');
$this->db->where('org_id',$_SESSION['orgid']);
$products= $this->db->count_all_results();

$this->db->select('order_id');
$this->db->from('orders');
$this->db->where('paid_status',1);
$this->db->where('org_id',$_SESSION['orgid']);
$paid_invoices= $this->db->count_all_results();

$this->db->select('order_id');
$this->db->from('orders');
$this->db->where('paid_status',0);
$this->db->where('org_id',$_SESSION['orgid']);
$unpaid_invoices= $this->db->count_all_results();


#get updaid
$get_unpaid = $this->db->query("SELECT
                    SUM(net_amount) AS pending
                    FROM
                        orders
                    WHERE
                       paid_status = 0 AND org_id='$org_id' ")->row();
$un = $get_unpaid->pending;

#get updaid
$get_paid = $this->db->query("SELECT
                    SUM(net_amount) AS paid
                    FROM
                        orders
                    WHERE
                       paid_status = 1 AND org_id='$org_id' ")->row();
$paid = $get_paid->paid;

$balance = $this->db->select("SUM(paying_balance) as paying_balance")
->from('orders')
->where('org_id',$_SESSION['orgid'])
->get()->row();
?>

<style>
    .btn-apk {
        color: #fff !important;
        font-weight: bold !important;
        font-size: 15px !important;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><?= $page; ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active"><?= $page; ?></li>
                    </ol>
                </div>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12 mb-2">
                    <?php
                    if (isset($_SESSION['alert'])) {
                        echo $_SESSION['alert'];
                        unset($_SESSION['alert']);
                    }

                
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-2">
                <div class="alert alert-success alert-dismissible" style="background:#007d76; border:none">
                    <?php
                     $next=$this->db->where('org_id', $_SESSION['orgid'])->get('subscriptions')->row('expiry');
          
                    ?>
    <button type="button" class="close" data-dismiss="alert">&times;</button>
   Next Account Activation Before<strong> <?php echo $next ?></strong> click <a href="<?php echo base_url('activation/home')?>">here</a> to activate
  </div>
                </div>
            </div>
           <!-- Tiles Begin -->
            <div class="row">

               
                    <div class="col-12 col-sm-6 col-md-3" >
                        <div class="info-box" style="border:1px solid #007d76">
                            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-file"></i></span>

                            <div class="info-box-content">
                                <a href="<?php echo site_url('business/sales'); ?>" style="color: #000;">
                                    <span class="info-box-text">Paid Invoices</span>
                                    <span class="info-box-number"><?= number_format($paid_invoices); ?></span>
                                </a>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
              
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3" style="border:1px solid #007d76">
                            <span class="info-box-icon bg-orange elevation-1"><i class="fa fa-calendar"></i></span>

                            <div class="info-box-content">
                                <a href="<?= site_url('business/sales') ?>" style="color: #000;">
                                    <span class="info-box-text">Unpaid Invoices</span>
                                    <span class="info-box-number"><?= number_format($unpaid_invoices) ?></span>
                                </a>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                
                <!-- /.col -->

                <!-- fix for small devices only -->
                <div class="clearfix hidden-md-up"></div>

                    <div class="col-12 col-sm-6 col-md-3"> 
                        <div class="info-box mb-3" style="border:1px solid #007d76">
                            <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-money-bill-wave"></i></span>

                            <div class="info-box-content">
                            <a href="<?php echo site_url('sys/payments_report'); ?>" style="color: #000;">
                                <span class="info-box-text">Paid Amount</span>
                                <span class="info-box-number"><?= number_format($paid); ?></span>
                </a>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->

                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="info-box mb-3" style="border:1px solid #007d76">
                            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-calendar"></i></span>

                            <div class="info-box-content">
                                <a href="<?= site_url('sys/payments_report') ?>" style="color: #000;">
                                    <span class="info-box-text">Unpaid Amount</span>
                                    <span class="info-box-number"><?= number_format($un); ?></span>
                                </a>
                            </div>
                            <!-- /.info-box-content -->
                        </div>
                        <!-- /.info-box -->
                    </div>
                    <!-- /.col -->


            </div>
            <!-- /.row -->
            


            <div class="row">
               
         
               
                    
                   

                    <div class="col-md-3">
                        
                        <div class="card direct-chat direct-chat-warning">
                            <div class="card-header">
                                <h3 class="card-title" style="color: #007d76;font-weight:900">QUICK LINKS</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus" style="color: #007d76;font-weight:900"></i></button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times" style="color: #007d76;font-weight:900"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                            <div class="info-box mb-3 bg-orange elevation-1">
              <div class="info-box-content">
             
                <span class="info-box-number"><a href="<?php echo site_url('users/customers'); ?>" style="color:black">
                                        <i class="fa fa-users" ></i> New Client
                                    </a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            <div class="info-box mb-3 bg-primary elevation-1">
               <div class="info-box-content">
              
                <span class="info-box-number">  <a  href="<?php echo site_url('business/new_sale'); ?>" style="color:black">
                                        <i class="fa fa-cube"></i> New Invoice
                                    </a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
            <div class="info-box mb-3  bg-warning elevation-1">
              
              <div class="info-box-content">
               
                <span class="info-box-number"> <a  href="<?php echo site_url('order/add_quote'); ?>" style="color:black">
                                        <i class="fa fa-calendar"></i> New Quote
                                    </a></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          
            <!-- /.info-box -->
                          
                            </div><!-- /.card-body -->
                 
                        </div>
                        <div class="card direct-chat direct-chat-warning">
                            <div class="card-header">
                                <h3 class="card-title" style="color: #007d76;font-weight:900">Daily  summary</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus" style="color: #007d76;font-weight:900"></i></button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times" style="color: #007d76;font-weight:900"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <ul class="todo-list" data-widget="todo-list">
                                    <li>
                                        <span>Total Amount</span>

                                        <div class="tools" style="display: block !important;">
                                            <small class="badge badge-primary"><i class="fas fa-sort-amount-up"></i> <?= number_format($today_sales->net_amount, 2) ?> </small>
                                        </div>
                                    </li>
                                    
                                    <li>
                                        <span>Total Discounts</span>

                                        <div class="tools" style="display: block !important;">
                                            <small class="badge badge-primary"><i class="fas fa-sort-amount-up"></i> <?= number_format($today_discount->discount, 2) ?> </small>
                                        </div>
                                    </li>
                                    <li>
                                        <span>Total Balance (today)</span>

                                        <div class="tools" style="display: block !important;">
                                            <small class="badge badge-primary"><i class="fas fa-sort-amount-up"></i> <?= number_format($today_balance->paying_balance, 2) ?> </small>
                                        </div>
                                    </li>
                                    <li>
                                        <span>Overall Amount</span>

                                        <div class="tools" style="display: block !important;">
                                            <small class="badge badge-primary"><i class="fas fa-sort-amount-up"></i> <?= number_format($sales->net_amount - $balance->paying_balance, 2) ?> </small>
                                        </div>
                                    </li>
                                </ul>
                            </div><!-- /.card-body -->
                        </div>
                    </div>
                    <div class="col-md-9" >
 
                    <script type="text/javascript">


google.charts.load('current',{packages:['corechart']});
google.charts.setOnLoadCallback(drawChart);

function drawChart() {
// Set Data
var data = google.visualization.arrayToDataTable([
  ['Price', 'Size'],
  <?php

  $t = $this->db->select("SUM(net_amount) AS net_amount,DAY(time_stamp) as time_stamp")
      ->from('orders')
      ->where('MONTH(time_stamp)',Date("m"))
      ->where('YEAR(time_stamp)', date('Y'))
      ->where('org_id',$_SESSION['orgid'])
      ->group_by('time_stamp')
     ->get()->result();
                 foreach ($t as $tsales) {
                    $m=Date('M');
                    $date=$tsales->time_stamp." "."-"." "."$m";
                     echo "['".$date."',$tsales->net_amount],";
                 }
                 ?>
]);
// Set Options
var options = {
  title: 'Monthly Net sales summary',
  hAxis: {title: 'Date of Month'},
  vAxis: {title: 'Amount in Ksh'},
  legend: 'none'
};
// Draw
var chart = new google.visualization.LineChart(document.getElementById('myChart'));
chart.draw(data, options);
}

    </script>
                        <div class="card " >
                            <div class="card-header">
                                <h3 class="card-title" style="color: #007d76;font-weight:900">Monthly Net Sales Summary</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus" style="color: #007d76;font-weight:900"></i></button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times" style="color: #007d76;font-weight:900"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body" >
                            <div id="myChart" style="width:100%;  height:500px; padding:0 !important  "></div>
 </div>
                            </div><!-- /.card-body -->
                        </div>
<!-- 
                    <div class="col-md-6">
 
 <script type="text/javascript">
google.load("visualization", "1", {packages:["corechart"]});
google.setOnLoadCallback(drawChart);
function drawChart() {
var data = google.visualization.arrayToDataTable([

['class Name','Students'],

<?php
                 foreach ($prods as $prod) {
                     echo "['".$prod->item_name."',".$prod->tt_qty."],";
                 }
                 ?>
]);

var options = {
title: '',
pieHole: 0.5,
pieSliceTextStyle: {
color: 'black',
},
legend:{
position:'top',
maxLines: 15,
textStyle: {
fontSize: 10,
bold: true
}
} 

};

var chart = new google.visualization.PieChart(document.getElementById("columnchart12"));
chart.draw(data,options);
}

</script>
     <div class="card direct-chat direct-chat-warning">
         <div class="card-header">
             <h3 class="card-title">Top Moving Products/Sales Per Product</h3>
             <div class="card-tools">
                 <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                 <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
             </div>
         </div>
         
         <div class="card-body">
         <div id="columnchart12" style="width: 100%; height: 500px;"></div>
</div>
         </div>
     </div> -->
                  
                    
      

            </div>

        </div>


</div>
<!--/. container-fluid -->
</section>
<!-- /.content -->

</div>
<!-- /.content-wrapper -->


<!-- Modals Start -->

<div id="pos" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button> -->
                <h4 class="modal-title">POS Mode</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form method="post" action="<?php echo site_url('submitform/pos_mode'); ?>">
                        <div class="col-md-12 col-xs-12">
                            <label for="">Prefered POS Mode <span class="text text-danger">*</span> </label>
                            <p>
                                Desktop Mode: <input type="radio" class="flat" name="pos_mode" id="pos_mode" value="1" />
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                Tablet Mode: <input type="radio" class="flat" name="pos_mode" id="pos_mode" value="0" />
                            </p>
                        </div>
                        <div class="col-md-12 col-xs-12">
                            <br />
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">

            </div>
        </div>

    </div>
</div>


<?php if ($_SESSION['userid'] == 1) : ?>
    <!-- Period -->
    <div id="period" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Period</h4>
                </div>
                <div class="modal-body">
                    <form class="" role="form" action="<?php echo site_url('pages/activate_days'); ?>" method="POST">
                        <div class="row">
                            <div class="col-md-12">
                                <label>Allocate period <span class="text text-danger">*</span> </label>
                                <input type="number" class="form-control" name="period" required />
                            </div>
                            <div class="col-md-12">
                                <br />
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
<?php endif; ?>

<!-- Modals End -->



<?php
$sales = $purchases = 0;
$sales = $this->db->select('sum(net_amount) as net_amount')->from('orders')->where('transaction_type_id = 1 OR transaction_type_id = 3')->get()->row()->net_amount;
$purchases = $this->db->select('sum(net_amount) as net_amount')->from('orders')->where('transaction_type_id = 2 OR transaction_type_id = 4')->get()->row()->net_amount;
if ($sales == null || $sales == 0 || $sales == '') $sales = 0;
if ($purchases == null || $purchases == 0 || $purchases == '') $purchases = 0;
?>

<script type="text/javascript">
    var val = <?php echo $sales; ?>;
    var va2 = <?php echo $purchases; ?>;
    // var val = 50;
    // var va2 = 20;

    console.log("This val: " + va2);

    var sharePiePolorDoughnutData = [{
            value: val,
            color: "#B370CF",
            highlight: "#34495E",
            label: "Sales"
        },
        {
            value: va2,
            color: "#36CAAB",
            highlight: "#FF5535",
            label: "Purchases"
        }

    ];
    $(document).ready(function() {
        window.myPie = new Chart(document.getElementById("canvas_pie").getContext("2d")).Pie(sharePiePolorDoughnutData, {
            responsive: true,
            tooltipFillColor: "rgba(51, 51, 51, 0.55)"
        });
    });
</script>

<script>
    function get_days_money(e) {
        $.ajax({
            url: '<?php echo site_url('sys/index'); ?>',
            type: 'POST',
            cache: false,
            data: 'filterdate=' + e.value,
            success: function(html) {
                location.reload();
            }
        });
    }
</script>

<script>
    function generate_profit() {
        var fromDate = $('#from_date').val();
        var toDate = $('#to_date').val();

        if (fromDate == null || fromDate == '') {
            swal({
                icon: 'error',
                title: 'Error',
                text: 'No value found in From Date'
            });
            return;
        }
        if (toDate == null || toDate == '') {
            swal({
                icon: 'error',
                title: 'Error',
                text: 'No value found in To Date'
            });
            return;
        }

        $.ajax({
            url: '<?php echo site_url('data/get_profit'); ?>',
            type: 'POST',
            cache: false,
            data: {
                fromDate: fromDate,
                toDate: toDate
            },
            success: function(resp) {
                console.log(resp);
                var obj = JSON.parse(resp);
                $('#display-profit').html('KES ' + obj.profit);
            }
        });

        console.log('From: ' + fromDate);
        console.log('To: ' + toDate);
    }
</script>