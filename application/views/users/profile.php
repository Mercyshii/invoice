		<!--**********************************
            Content body start
        ***********************************-->
		<div class="content-body">
		    <!-- row -->
		    <div class="container-fluid">
		        <!-- row -->
		        <div class="row">
		            <div class="col-xl-12">
		                <?php
                        if (isset($_SESSION['alert'])) {
                            echo $_SESSION['alert'];
                            unset($_SESSION['alert']);
                        }

                        $company = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
                        ?>
		            </div>
		            <div class="col-xl-3 col-lg-4">
		                <div class="clearfix">
		                    <div class="card card-bx profile-card author-profile m-b30">
		                        <div class="card-body">
		                            <div class="p-5">
		                                <div class="author-profile">
		                                    <div class="author-media">
		                                        <img src="<?= base_url() ?>assets/images/<?= $active_user->profile_picture ?>" alt="<?= $_SESSION['firstname'] ?>">
		                                    </div>
		                                    <div class="author-info">
		                                        <h6 class="title"><?= $active_user->firstname . ' ' . $active_user->secondname . ' ' . $active_user->lastname ?></h6>
		                                        <span><?= $active_user->occupation ?></span>
		                                    </div>
		                                </div>
		                            </div>
		                            <div class="col-xl-12 p-3" style="text-align: left;">
		                                <span class="text-primary fa-solid fa-envelope"></span> <?= $active_user->email ?>
		                                <br />
		                                <span class="text-primary fa-solid fa-phone"></span> <?= $active_user->phone ?>
		                                <br />
		                                <span class="text-primary fa-solid fa-globe"></span> <?= $active_user->entity_address ?>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		            </div>
		            <div class="col-xl-9 col-lg-8">

		                <div class="card profile-card card-bx m-b30">
		                    <div class="card-body">
		                        <!-- Nav tabs -->
		                        <div class="default-tab">
		                            <ul class="nav nav-tabs" role="tablist">
		                                <li class="nav-item">
		                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalinfo"><i class="la la-users me-2"></i> Personal information</a>
		                                </li>
		                                <li class="nav-item">
		                                    <a class="nav-link" data-bs-toggle="tab" href="#company"><i class="la la-building me-2"></i> Company details</a>
		                                </li>
		                                <li class="nav-item">
		                                    <a class="nav-link" data-bs-toggle="tab" href="#picture"><i class="la la-user me-2"></i> Picture</a>
		                                </li>
		                                <li class="nav-item">
		                                    <a class="nav-link" data-bs-toggle="tab" href="#password"><i class="la la-lock me-2"></i> Reset Password</a>
		                                </li>
		                            </ul>
		                            <div class="tab-content">
		                                <div class="tab-pane fade show active" id="personalinfo" role="tabpanel">
		                                    <div class="pt-4">
		                                        <h4>Edit personal information</h4>
		                                        <form class="form" action="<?= site_url('users/update_profile') ?>" method="post">
		                                            <div class="row">
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">First name <i class="text-danger">*</i></label>
		                                                    <input type="text" class="form-control" name="first_name" value="<?= $active_user->firstname ?>" required>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Second name</label>
		                                                    <input type="text" class="form-control" name="second_name" value="<?= $active_user->secondname ?>">
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Last name <i class="text-danger">*</i></label>
		                                                    <input type="text" class="form-control" name="last_name" value="<?= $active_user->lastname ?>" required>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Email <i class="text-danger">*</i></label>
		                                                    <input type="email" class="form-control" value="<?= $active_user->email ?>" required readonly>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Phone <i class="text-danger">*</i></label>
		                                                    <input type="text" maxlength="12" minlength="10" name="phone" class="form-control" value="<?= $active_user->phone ?>" required>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Gender</label>
		                                                    <select class="default-select form-control" id="validationCustom05" name="gender">
		                                                        <option value="" data-display="Select">Please select</option>
		                                                        <option value="Male">Male</option>
		                                                        <option value="Female">Female</option>
		                                                        <option value="Other">Other</option>
		                                                    </select>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Date of birth</label>
		                                                    <input type="date" class="form-control" name="dob" value="<?= $active_user->dob ?>">
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Country <i class="text-danger">*</i></label>
		                                                    <select class="default-select form-control" id="validationCustom01" name="country" required>
		                                                        <option data-display="Select" value="">Please select</option>
		                                                        <?php
                                                                foreach ($countries as $c) {
                                                                ?>
		                                                            <option value="<?= $c->country_id ?>" <?php if ($c->country_id == $active_user->country_id) echo 'selected'; ?>> <?= $c->name ?> </option>
		                                                        <?php
                                                                }
                                                                ?>
		                                                    </select>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Address</label>
		                                                    <input type="text" maxlength="100" class="form-control" name="address" value="<?= $active_user->entity_address ?>">
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Occupation</label>
		                                                    <input type="text" maxlength="100" class="form-control" name="occupation" value="<?= $active_user->occupation ?>">
		                                                </div>
		                                            </div>
		                                            <div class="row">
		                                                <div class="col-sm-12 m-b30">
		                                                    <button type="submit" name="Submit" class="btn btn-primary">Save changes</button>
		                                                </div>
		                                            </div>
		                                        </form>
		                                    </div>
		                                </div>
		                                <div class="tab-pane fade" id="company">
		                                    <div class="pt-4">
		                                        <h4>Company details</h4>
		                                        <form class="form" action="<?= site_url('users/update_company_info') ?>" method="post">
		                                            <div class="row">
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Company/Business/Organization Name <i class="text-danger">*</i></label>
		                                                    <input type="text" class="form-control" name="name" value="<?= $company->org_name ?>" required>
		                                                </div>
														<div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Initials of the name <i class="text-danger">*</i></label>
		                                                    <input type="text" class="form-control" name="initial" value="<?= $company->org_initial ?>" placeholder="INV" required>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Email <i class="text-danger">*</i></label>
		                                                    <input type="email" class="form-control" name="email" value="<?= $company->email ?>" required>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Phone <i class="text-danger">*</i></label>
		                                                    <input type="text" maxlength="12" minlength="10" name="phone" class="form-control" value="<?= $company->phone ?>" required>
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Address</label>
		                                                    <input type="text" maxlength="100" class="form-control" name="address" value="<?= $company->address ?>">
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">Box Number</label>
		                                                    <input type="text" maxlength="100" class="form-control" name="box_number" placeholder="P.O Box 123..." value="<?= $company->box_number ?>">
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">KRA Pin</label>
		                                                    <input type="text" maxlength="20" class="form-control" name="kra_pin" placeholder="PADFG....." value="<?= $company->kra_pin ?>">
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">V.A.T No.</label>
		                                                    <input type="text" maxlength="20" class="form-control" name="vat_number" value="<?= $company->vat_no ?>">
		                                                </div>
		                                                <div class="col-sm-6 m-b30">
		                                                    <label class="form-label">M-Pesa payment details</label>
		                                                    <textarea type="text" maxlength="100" class="form-control" name="mpesa_details" placeholder="Paybill: 123465, Account: 1562277"><?= $company->mpesa_details ?></textarea>
		                                                </div>
														<div class="col-sm-12 m-b30">
		                                                    <label class="form-label">Invoice Discalimer <small><i>(Appears at the invoice's footer) Max. 500 characters</i></small></label>
		                                                    <textarea type="text" maxlength="500" class="form-control" name="invoice_disclaimer" placeholder="Leave blank of not applicable"><?= $company->invoice_disclaimer ?></textarea>
		                                                </div>

														<div class="col-sm-12 m-b30">
		                                                    <label class="form-label">Quotation Discalimer <small><i>(Appears at the quotation's footer) Max. 500 characters</i></small></label>
		                                                    <textarea type="text" maxlength="500" class="form-control" name="quote_disclaimer" placeholder="Leave blank of not applicable"><?= $company->quote_disclaimer ?></textarea>
		                                                </div>

														<div class="col-sm-12 m-b30">
		                                                    <label class="form-label">Purchase Order Discalimer <small><i>(Appears at the P.O's footer) Max. 700 characters</i></small></label>
		                                                    <textarea type="text" maxlength="500" class="form-control" name="purchase_disclaimer" placeholder="e.g. Payment Terms. Leave blank of not applicable"><?= $company->purchase_disclaimer ?></textarea>
		                                                </div>

		                                            </div>
		                                            <div class="row">
		                                                <div class="col-sm-12 m-b30">
		                                                    <button type="submit" name="Submit" class="btn btn-primary">Save changes</button>
		                                                </div>
		                                            </div>
		                                        </form>
		                                    </div>
		                                </div>
		                                <div class="tab-pane fade" id="picture">
		                                    <div class="pt-4 pb-4">
		                                        <div class="row">
		                                            <div class="col-md-6">
		                                                <h4>User profile picture</h4>
		                                                <div class="author-profile" style="text-align: left;">
		                                                    <div class="author-media">
		                                                        <img src="<?= base_url() ?>assets/images/<?= $active_user->profile_picture ?>" alt="<?= $_SESSION['firstname'] ?>" style="max-height: 150px;">
		                                                    </div>
		                                                </div>
		                                                <form class="form" action="<?= site_url('users/update_profile_picture') ?>" method="post" enctype="multipart/form-data">
		                                                    <label><small>Recommended size (250 x 250) pixels</small></label>
		                                                    <br />
		                                                    <input type="file" name="picture" accept="image/*" required />

		                                                    <br />
		                                                    <br />
		                                                    <button class="btn btn-primary" type="submit">Save changes</button>
		                                                </form>
		                                            </div>
                                                    <div class="col-md-6">
		                                                <h4>Company logo</h4>
		                                                <div class="author-profile" style="text-align: left;">
		                                                    <div class="author-media">
                                                            <img src="<?= base_url() ?>assets/images/company/<?= $company->logo ?>" alt="<?= $_SESSION['firstname'] ?>" style="max-height: 150px;">
		                                                    </div>
		                                                </div>
		                                                <form class="form" action="<?= site_url('users/update_logo') ?>" method="post" enctype="multipart/form-data">
		                                                    <label><small>Recommended size (250 x 250) pixels</small></label>
		                                                    <br />
		                                                    <input type="file" name="picture" accept="image/*" required />

		                                                    <br />
		                                                    <br />
		                                                    <button class="btn btn-primary" type="submit">Save changes</button>
		                                                </form>
		                                            </div>
		                                        </div>
		                                    </div>
		                                </div>
		                                <div class="tab-pane fade" id="password">
		                                    <div class="pt-4">
		                                        <h4>Password</h4>
		                                        <form action="<?= site_url('users/password_change') ?>" method="post">
		                                            <div class="row">
		                                                <div class="col-md-6">
		                                                    <label>Password <i class="text-danger">*</i></label>
		                                                    <input type="password" name="password" class="form-control" required maxlength="30" />
		                                                </div>
		                                                <div class="col-md-6">
		                                                    <label>Confirm Password <i class="text-danger">*</i></label>
		                                                    <input type="password" name="cpassword" class="form-control" required maxlength="30" />
		                                                </div>
		                                                <div class="col-md-12">
		                                                    <br />
		                                                    <button type="submit" class="btn btn-primary">Save changes</button>
		                                                </div>
		                                            </div>
		                                        </form>
		                                    </div>
		                                </div>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		            </div>
		        </div>
		    </div>
		</div>
		<!--**********************************
            Content body end
        ***********************************-->