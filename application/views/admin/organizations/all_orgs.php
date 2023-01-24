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
                        <li class="breadcrumb-item active"><?= $page; ?></li>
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

                <?php if ($CI->permissions('general_view')) : ?>
                    <div class="col-md-6 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Settings</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form action="<?php echo site_url('submitform/update_org/' . $org->org_id); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Organization Name <span class="text text-danger">*</span> </label>
                                            <input type="text" name="name" class="form-control" value="<?php echo $org->org_name; ?>" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Email <span class="text text-danger">*</span> </label>
                                            <input type="text" name="email" class="form-control" value="<?php echo $org->email; ?>" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Phone <span class="text text-danger">*</span> </label>
                                            <input type="text" name="phone" class="form-control" value="<?php echo $org->phone; ?>" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">KRA Pin </label>
                                            <input type="text" maxlength="15" name="kra_pin" class="form-control" value="<?php echo $org->kra_pin; ?>" placeholder="PSJDJI22" />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">V.A.T Number </label>
                                            <input type="text" maxlength="15" name="vat_no" class="form-control" value="<?php echo $org->vat_no; ?>" placeholder="PIUW78728" />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Box Number <span class="text text-danger">*</span> </label>
                                            <input type="text" name="box_number" class="form-control" value="<?php echo $org->box_number; ?>" required placeholder="P.O Box 22139-00100 GPO, Nairobi" />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Address <span class="text text-danger">*</span> </label>
                                            <input type="text" name="address" class="form-control" value="<?php echo $org->address; ?>" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Mpesa Details </label>
                                            <input type="text" name="mpesa_details" maxlength="100" class="form-control" value="<?php echo $org->mpesa_details; ?>" />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Country <span class="text text-danger">*</span> </label>
                                            <select name="country" class="select2 form-control" id="" style="width: 100%">
                                                <option>Select country</option>
                                                <?php
                                                foreach ($countries as $nchi) {
                                                ?>
                                                    <option value="<?php echo $nchi->country_id; ?>" <?php if ($nchi->country_id == $org->country_id) echo "Selected"; ?>> <?php echo $nchi->name ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Currency <span class="text text-danger">*</span> </label>
                                            <select name="currency" class="select2 form-control" id="" style="width: 100%" required>
                                                <option value="">Select currency</option>
                                                <?php
                                                foreach ($currencies as $sarafu) {
                                                ?>
                                                    <option value="<?php echo $sarafu->currency_id; ?>" <?php if ($sarafu->currency_id == $org->currency_id) echo "Selected"; ?>> <?php echo $sarafu->currency_code; ?> </option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Organization Type <span class="text text-danger">*</span> </label>
                                            <select name="organization_type" class="select2 form-control" required>
                                                <option value="">Select type</option>
                                                <option value="Retail" <?= ($org->organization_type == 'Retail') ? 'selected' : '' ?>>Retail Shop</option>
                                                <option value="Restaurant" <?= ($org->organization_type == 'Restaurant') ? 'selected' : '' ?>>Restaurants or Bar</option>
                                                <option value="Other" <?= ($org->organization_type == 'Other') ? 'selected' : '' ?>>Other</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Print Option on Sale <span class="text text-danger">*</span> </label>
                                            <select name="print_option" class="select2 form-control" required>
                                                <option value="Captain Only" <?= ($org->print_option == 'Captain Only') ? 'selected' : '' ?>>Print captain order only</option>
                                                <option value="Receipt Only" <?= ($org->print_option == 'Receipt Only') ? 'selected' : '' ?>>print receipt order only</option>
                                                <option value="Both" <?= ($org->print_option == 'Both') ? 'selected' : '' ?>>Print both</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Shift Start <small>(24hr)</small> </label>
                                            <input type="time" name="shift_start" class="form-control" value="<?php echo $org->shift_start; ?>" />
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Shift End <small>(24hr)</small> </label>
                                            <input type="time" name="shift_end" class="form-control" value="<?php echo $org->shift_end; ?>" />
                                        </div>

                                        <div class="col-md-12 col-xs-12">
                                            <label> POS Mode </label>
                                            <p>
                                                Tablet Mode: <input type="radio" value="0" name="pos_mode" <?php if ($org->pos_mode == 0) echo "checked"; ?>> /
                                                Desktop Mode: <input type="radio" value="1" name="pos_mode" <?php if ($org->pos_mode == 1) echo "checked"; ?>>
                                            </p>
                                        </div>

                                        <div class="col-md-12 col-xs-12">
                                            <label> Table/Counter Sharing </label>
                                            <p>
                                                Restricted Mode: <input type="radio" value="Restricted" name="table_option" <?php if ($org->table_option == 'Restricted') echo "checked"; ?>> /
                                                Open Mode: <input type="radio" value="Open" name="table_option" <?php if ($org->table_option == 'Open') echo "checked"; ?>>
                                            </p>
                                        </div>

                                        <div class="col-md-12 col-xs-12">
                                            <label> Show Logo on Sidebar </label>
                                            <p>
                                                Yes: <input type="radio" value="1" name="show_logo" <?php if ($org->show_logo == 1) echo "checked"; ?>> /
                                                No: <input type="radio" value="0" name="show_logo" <?php if ($org->show_logo == 0) echo "checked"; ?>>
                                            </p>
                                        </div>

                                        <div class="col-md-12 col-xs-12">
                                            <label> Show Name on Sidebar </label>
                                            <p>
                                                Yes: <input type="radio" value="1" name="show_name" <?php if ($org->show_name == 1) echo "checked"; ?>> /
                                                No: <input type="radio" value="0" name="show_name" <?php if ($org->show_name == 0) echo "checked"; ?>>
                                            </p>
                                        </div>

                                        <div class="col-md-12 col-xs-12">
                                            <label> Active </label>
                                            <p>
                                                <input type="checkbox" value="1" name="active" <?php if ($org->org_active == 1) echo "checked"; ?>>
                                            </p>
                                        </div>

                                        <div class="col-md-12">
                                            <label for="">Narrative </label>
                                            <textarea name="narrative" id="" class="form-control"><?php echo $org->org_narrative; ?></textarea>
                                        </div>
                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                            <button type="Submit" class="btn btn-primary pull-right">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- /.card-body -->
                        </div>

                        <div class="card card-outline card-warning">
                            <div class="card-body">
                                <form action="<?= site_url('orgs/change_logo') ?>" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <img src="<?= base_url('assets/' . $org->logo) ?>" class="img img-responsive" style="max-width: 120px;">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Change Logo *</label>
                                            <br />
                                            <input type="file" name="logo" required />
                                        </div>
                                        <div class="col-md-12">
                                            <br />
                                            <button type="submit" class="btn btn-primary pull-right">Save</button>
                                        </div>
                                    </div>
                                </form>

                                <hr />

                                <form action="<?= site_url('orgs/change_item_default_image') ?>" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <img src="<?= base_url('assets/images/items/' . $org->item_image) ?>" class="img img-responsive" style="max-width: 120px;">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Item Default Image *</label>
                                            <br />
                                            <input type="file" name="item_image" required />
                                        </div>
                                        <div class="col-md-12">
                                            <br />
                                            <button type="submit" class="btn btn-primary pull-right">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                <?php endif; ?>

                <?php if ($_SESSION['userid'] == 1 || $_SESSION['userid'] == 2) : ?>
                    <div class="col-md-6 col-sm-12">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Company Details</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i> </button>
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <form action="<?php echo site_url('submitform/update_company'); ?>" method="post">
                                    <?php
                                    $comp = $this->db->where('id', 1)->get('company')->row();
                                    ?>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p>
                                                <i class="fa fa-info-circle"></i>
                                                Editing this section changes the contact information oof the selling company
                                            </p>
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Company Code <span class="text text-danger">*</span> </label>
                                            <input type="text" name="code" class="form-control" value="<?php echo $comp->company_code; ?>" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Company Name <span class="text text-danger">*</span> </label>
                                            <input type="text" name="name" class="form-control" value="<?php echo $comp->company_name; ?>" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Email <span class="text text-danger">*</span> </label>
                                            <input type="text" name="email" class="form-control" value="<?php echo $comp->email; ?>" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Phone <span class="text text-danger">*</span> </label>
                                            <input type="number" name="phone" class="form-control" value="<?php echo $comp->phone; ?>" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Address <span class="text text-danger">*</span> </label>
                                            <input type="text" name="address" class="form-control" value="<?php echo $comp->address; ?>" required />
                                        </div>

                                        <div class="col-md-12">
                                            <label for="">Narrative </label>
                                            <textarea name="narrative" id="" class="form-control"><?php echo $org->org_narrative; ?></textarea>
                                        </div>

                                        <hr />

                                        <div class="col-md-12">
                                            <p>Mail Settings</p>
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">Mail Protocol *</label>
                                            <input type="text" name="mail_protocol" class="form-control" value="<?php echo $comp->mail_protocol; ?>" placeholder="mail or smtp" required />
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">SMTP Host *</label>
                                            <input type="text" name="smtp_host" class="form-control" value="<?php echo $comp->smtp_host; ?>" placeholder="smtp.domain.com" required />
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">SMTP User *</label>
                                            <input type="text" name="smtp_user" class="form-control" value="<?php echo $comp->smtp_user; ?>" placeholder="User email address" required />
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">SMTP Crypto *</label>
                                            <input type="text" name="smtp_crypto" class="form-control" value="<?php echo $comp->smtp_crypto; ?>" placeholder="tls or ssl" required />
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">SMTP Port *</label>
                                            <input type="number" name="smtp_port" class="form-control" value="<?php echo $comp->smtp_port; ?>" placeholder="587 or 465" required />
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">SMTP Password *</label>
                                            <input type="password" name="smtp_pass" class="form-control" value="<?php echo $comp->smtp_pass; ?>" placeholder="User email pasword" required />
                                        </div>

                                        <div class="col-md-12">
                                            <label for="">Access Mode </label>
                                            <p>
                                                Online Mode <input type="radio" name="is_online" value="1" <?= ($comp->is_online == 1) ? 'checked' : '' ?> required />
                                                or
                                                Offline Mode <input type="radio" name="is_online" value="0" <?= ($comp->is_online == 0) ? 'checked' : '' ?> required />
                                            </p>
                                        </div>

                                        <hr />

                                        <div class="col-md-12">
                                            <h5><b><u>SMS Settings</u></b></h5>
                                            <i class="fa fa-info-circle"></i> Enter NA for fields which you do not have.
                                        </div>

                                        <div class="col-md-6 col-xs-6">
                                            <label for="">SMS SenderID</label>
                                            <input type="text" maxlength="15" name="sms_sender" class="form-control" value="<?php echo $comp->sms_sender; ?>" placeholder="Enter SenderID" required />
                                        </div>
                                        <div class="col-md-6 col-xs-6">
                                            <label for="">SMS Email</label>
                                            <input type="email" maxlength="50" name="sms_email" class="form-control" value="<?php echo $comp->sms_email; ?>" placeholder="Enter sms email" required />
                                        </div>
                                        <div class="col-md-6 col-xs-12">
                                            <label for="">SMS API_KEY <small><i>No spaces</i></small></label>
                                            <input type="text" name="sms_api_key" class="form-control" value="<?php echo $comp->sms_api_key; ?>" placeholder="Enter api_key" required />
                                        </div>
                                        <div class="col-md-6 col-xs-12">
                                            <label for="">Send SMS URL</label>
                                            <input type="text" name="sms_send_url" class="form-control" value="<?php echo $comp->sms_send_url; ?>" placeholder="https://..." required />
                                        </div>
                                        <div class="col-md-6 col-xs-12">
                                            <label for="">SMS Get Balance URL</label>
                                            <input type="text" name="sms_balance_url" class="form-control" value="<?php echo $comp->sms_balance_url; ?>" placeholder="https://..." required />
                                        </div>

                                        <div class="col-md-12" style="padding-top: 15px; margin-top: 15px;">
                                            <button type="Submit" class="btn btn-primary pull-right">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- /.card-body -->
                        </div>

                    </div>
                <?php endif; ?>

            </div>


        </div>
        <!--/. container-fluid -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->