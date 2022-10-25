<?php
$currency_id = null;
$currency_code = null;
$active = null;
$narrative = $exchange_rate = null;

foreach ($this_currency as $sarafu) {
    $currency_id = $sarafu->currency_id;
    $currency_code = $sarafu->currency_code;
    $active = $sarafu->active;
    $exchange_rate = $sarafu->exchange_rate;
    $narrative = $sarafu->narrative;
}
?>

<?php
$CI = &get_instance();
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa fa-arrow-left" aria-hidden="true"> </i></button>
                        <?= $page ?></h1>
                    <script>
                        function goBack() {
                            window.history.back();
                        }
                    </script>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item active"><?=$page; ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?php
                    if (isset($_SESSION['alert'])) {
                        echo $_SESSION['alert'];
                        unset($_SESSION['alert']);
                    }
                    ?>
                </div>
            </div>

            <div class="row">

                <?php if ($CI->permissions('general_add')) : ?>
                    <div class="col-md-5 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 table-repsonsive">
                                        <table class="table">
                                            <tbody>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b>Currency code</b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $currency_code; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Cuurency Name</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $narrative; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b><b>Exchange Rate</b></b></td>
                                                    <td class="rm_border_top bd_left"><?php echo $exchange_rate; ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="rm_border_top pd_right"><b>Is Default Currency</b></td>
                                                    <td class="rm_border_top bd_left"><?php if ($active == 1) echo "Yes";
                                                                                        else echo "No"; ?></td>
                                                </tr>                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
                <?php endif; ?>

                <?php if ($CI->permissions('general_view')) : ?>
                    <div class="col-md-7 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Edit information</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form action="<?php echo site_url('submitform/update_currency/' . $currency_id); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="">Currency Code <span class="text text-danger">*</span> </label>
                                            <input type="text" name="currency_code" class="form-control" value="<?php echo $currency_code; ?>" required />
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Currency Name <span class="text text-danger">*</span> </label>
                                            <input type="text" maxlength="100" name="narrative" id="" class="form-control" value="<?=$narrative?>" />
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Exchange Rate <small>(In reference to the default currency)</small> <span class="text text-danger">*</span> </label>
                                            <input type="number" step="0.01" min="1" required name="exchange_rate" value="<?=$exchange_rate?>" class="form-control" />
                                        </div>
                                        <div class="col-md-3">
                                            <label> Make Default Currency </label>
                                            <p>
                                                <input type="checkbox" class="flat" value="1" name="active" <?php if ($active == 1) echo "checked"; ?>>
                                            </p>
                                        </div>                                        
                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                            <button type="Submit" class="btn btn-primary">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
                <?php endif; ?>

                <br />
                <br />
                <br />

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->