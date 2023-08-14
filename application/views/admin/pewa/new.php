<?php
$CI = &get_instance();
$i = 1;
?>
<style>
    td, th {
        text-align: right !important;
    }
</style>
<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
    <!-- row -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <?php
                if (isset($_SESSION['alert'])) {
                    echo $_SESSION['alert'];
                    unset($_SESSION['alert']);
                }
                ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header border-0">
                        <button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
                        <h4 class="heading mb-0"><?= $page ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body p-4">
                        <form role="form" method="post" enctype="multipart/form-data" action="<?php echo site_url('systemroles/add_role'); ?>">

                            <div class="row">
                                <div class="col-md-3 col-xs-12"></div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="row">
                                        <div class="col-md-3"><label> Role Name <span class="text text-danger">*</span> </label></div>
                                        <div class="col-md-9"><input type="text" name="role_name" class="form-control" required /></div>
                                    </div>
                                    <div class="row" style="padding-top: 10px;">
                                        <div class="col-md-3"><label> Active </label></div>
                                        <div class="col-md-9">
                                            <p><input type="checkbox" class="flat" value="1" name="active"></p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3"><label> Narrative </label></div>
                                        <div class="col-md-9"><textarea class="form-control" name="narrative" placeholder="Write description here..."></textarea></div>
                                    </div>


                                </div>
                                <div class="col-md-6 col-xs-12"></div>
                            </div>
                            <hr />

                            <div class="row">

                                <div class="col-6">
                                    <div class="accordion accordion-header-shadow accordion-rounded" id="accordion-ten">
                                        <div class="accordion-item">
                                            <div class="accordion-header  rounded-lg" id="purchase_order" data-bs-toggle="collapse" data-bs-target="#purchaseOrder" aria-controls="purchaseOrder" aria-expanded="true" role="button">
                                                <span class="accordion-header-icon"></span>
                                                <span class="accordion-header-text">Purchase Orders</span>
                                                <span class="accordion-header-indicator"></span>
                                            </div>
                                            <div id="purchaseOrder" class="collapse accordion__body show" aria-labelledby="purchase_order" data-bs-parent="#accordion-ten">
                                                <div class="accordion-body-text p-3">
                                                    <table class="table table-sm">
                                                        <thead class="bg-primary">
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Select All</th>
                                                                <th>Permissons</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td><?= $i++; ?></td>
                                                                <td>
                                                                    <div class="checkbox"><label>
                                                                            <input type="checkbox" class="purchase" id="purchase" onclick="select_all('purchase')"> Select all
                                                                        </label></div>
                                                                </td>
                                                                <td>
                                                                    <input type="hidden" name="module[purchase]" value="on">
                                                                    <div class="checkbox"><label>
                                                                            <input type="checkbox" class="purchase" id='purchase_add' name="permission[purchase_add]"> Add
                                                                        </label></div>
                                                                    <div class="checkbox"><label>
                                                                            <input type="checkbox" class="purchase" id='purchase_edit' name="permission[purchase_edit]"> Edit
                                                                        </label></div>
                                                                    <div class="checkbox"><label>
                                                                            <input type="checkbox" class="purchase" id='purchase_view' name="permission[purchase_view]"> View
                                                                        </label></div>
                                                                    <div class="checkbox"><label>
                                                                            <input type="checkbox" class="purchase" id='purchase_delete' name="permission[purchase_delete]"> Delete
                                                                        </label></div>
                                                                    <div class="checkbox"><label>
                                                                            <input type="checkbox" class="purchase" id='purchase_payment' name="permission[purchase_payment]"> Purchase payment
                                                                        </label></div>
                                                                </td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <div class="accordion-header collapsed rounded-lg" id="accord-10Two" data-bs-toggle="collapse" data-bs-target="#collapse10Two" aria-controls="collapse10Two" aria-expanded="true" role="button">
                                                <span class="accordion-header-icon"></span>
                                                <span class="accordion-header-text">Accordion Header Two</span>
                                                <span class="accordion-header-indicator"></span>
                                            </div>
                                            <div id="collapse10Two" class="collapse accordion__body" aria-labelledby="accord-10Two" data-bs-parent="#accordion-ten">
                                                <div class="accordion-body-text">
                                                    Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr />
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <button type="submit" name="tuma" value="tuma" class="btn btn-primary">Save <span class="fa fa-save"></span> </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!--**********************************
            Content body end
        ***********************************-->


<script>
    function select_all(cl) {
        //check the value if checked or not. 
        var checked = $('#' + cl).is(':checked');

        if (checked) {
            $('.' + cl).attr("checked", true);
            console.log(cl + " -> Yyyey");
        } else {
            $('.' + cl).attr("checked", false);
            console.log(cl + " -> Nnney");
        }
        return;
    }
</script>