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

                <div class="col-md-12 col-sm-12">
                    <div class="card card-outline card-warning">
                        <div class="card-header">
                            <h3 class="card-title">Serials</h3>
                            <div class="card-tools">
                                <a href="#" onclick="window.open('<?php echo site_url('inventory/print_serials') ?>','printedserials','width=400, height=900')" ; class="btn btn-rgd btn-sm" title="Print Serial Codes"><i class="fa fa-print"></i></a>
                                <a href="#" data-toggle="modal" data-target="#generateSerial" class="btn btn-rgp btn-sm">Generate Serial Codes</a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <table id="example1" class="table table-striped table-sm responsive-utilities">
                                        <thead>
                                            <tr class="headings">
                                                <th>Image</th>
                                                <th>Serial</th>
                                                <th>Name</th>
                                                <th>Condition</th>
                                                <th>Narrative</th>
                                                <th class=" no-link last"><span class="nobr">Action</span></th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $c = 0;
                                            foreach ($serials as $dt) {
                                                $c++;
                                            ?>
                                                <tr class="even pointer">
                                                    <td>
                                                        <img src="<?php echo base_url('assets/barcodes/' . $dt->reference); ?>" class="img img-responsive" style="max-height: 50px;" />
                                                    </td>
                                                    <td><?php echo $dt->item_serial; ?></td>
                                                    <td><?php echo $dt->item_name; ?></td>
                                                    <td><?php echo $dt->item_condition; ?></td>
                                                    <td><?php echo $dt->narrative; ?></td>
                                                    <td class=" last">
                                                        <!-- <a class="btn btn-xs btn-rgp" href="#" onclick="get_itemdata(<?php echo $dt->item_single_id; ?>)" title="Edit ?" ><span class="fa fa-edit"></span></a> -->
                                                        <a class="btn btn-xs btn-rgd" href="<?php echo site_url('inventory/delete_item_single/' . $dt->item_single_id); ?>" title="Delete ?"><span class="fa fa-trash"></span></a>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div><!-- /.card-body -->
                    </div>

                </div>


            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->


<div id="generateSerial" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 70%">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4>Bulk generation of serial</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form action="<?php echo site_url("inventory/generate_bulk_serials"); ?>" role="" method="post">
                        <div class="col-md-12 col-xs-12 table-responsive">
                            <table class="table table-bordered table-stripped table-condensed" id="order_table">
                                <tr>
                                    <th style="width: 300px;">Item</th>
                                    <th style="width: 150px;">Qty</th>
                                    <th style="width: 200px;">Narrative</th>
                                    <th><button type="button" class="btn btn-default" onclick="add_row()"><span class="fa fa-plus"></span></button></th>
                                </tr>

                                <tr id="row1">
                                    <td>
                                        <select name="item_id[]" class="select2_single form-control" required style='width: 100%;'>
                                            <option>~Select item~</option>
                                            <?php
                                            $items = $this->db->get('items')->result();
                                            foreach ($items as $itm) {
                                            ?>
                                                <option value="<?= $itm->item_id ?>"> <?= $itm->item_name; ?> </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control input-rg" name="qty[]" placeholder='Enter qty' required />
                                    </td>
                                    <td><input type="text" class="form-control input-rg" name="narrative[]" /></td>
                                    <td>
                                        <button type="button" class="btn btn-default" onclick="delete_row(1)"><span class="fa fa-close"></span></button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-xs-12 col-md-12">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<div id="itemModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg" style="width: 70%">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4>Bulk generation of serial</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="itemData">
                <div class="row">
                    <form action="<?php echo site_url("inventory/generate_bulk_serials"); ?>" role="" method="post">
                        <div class="col-md-12 col-xs-12 table-responsive">

                        </div>
                        <div class="col-xs-12 col-md-12">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>



<script>
    function add_row() {
        $rowno = $("#order_table tr").length;
        $rowno = $rowno + 1;
        $("#order_table tr:last").after("<tr id='row" + $rowno + "'>  " +
            "<td> " +
            "<select name='item_id[]' class='select2_single form-control' tabindex='-1' required style='width: 100%;' >" +
            "<option >Select item</option>"
            <?php foreach ($items as $itm) : ?> +
                "<option value='<?php echo $itm->item_id ?>' ><?= $itm->item_name ?> </option>"
            <?php endforeach; ?> +
            "</select> " +
            "</td> " +
            "<td><input type='number' class='form-control' name='qty[]' placeholder='Enter qty' requierd></td> " +
            "<td><input type='text' class='form-control' name='narrative[]' ></td> " +
            "<td><button type='button' class='btn btn-default' onclick=delete_row('" + $rowno + "')><span class='fa fa-close'></span></button></td> " +
            "</tr>");

        //$("#order_table tr:last").after(html);
        $(".select2_single").select2({
            allowClear: true
        });
        $(".select2_group").select2({
            allowClear: true
        });
    }
</script>

<script type="text/javascript">
    function delete_row(rowno) {
        $('#row' + rowno).remove();

        refresh_table();
    }

    function get_itemdata(e) {

        console.log('ID: ' + e);
        $.ajax({
            url: '<?php echo site_url('inventory/get_itemdata'); ?>',
            type: 'POST',
            cache: false,
            data: {
                id: e
            },
            success: function(html) {
                console.log(html);
                $('#itemData').html('').html(html);
                $('#itemModal').modal('toggle');
            }
        });
    }
</script>