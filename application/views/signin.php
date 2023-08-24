<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="">
	<meta name="author" content="">
	<meta name="robots" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Invoice Sasa:Sales Management">
	<meta property="og:title" content="Invoice Sasa:Sales Management">
	<meta property="og:description" content="Invoice Sasa:Sales Management">
	<meta property="og:image" content="<?= base_url('assets/invoice_sasa_logo.png') ?>">
	<meta name="format-detection" content="telephone=no">

	<!-- PAGE TITLE HERE -->
	<title>Invoice Sasa</title>

	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/favicon.png') ?>">
	<link href="https://fonts.googleapis.com/css2?family=Material+Icons" rel="stylesheet">
	<link href="<?= base_url() ?>assets/vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
	<link href="<?= base_url() ?>assets/css/style.css" rel="stylesheet">
	<style>
		.fade:not(.show) {
			display: none !important;
		}
	</style>

</head>

<body class="vh-100">
	<div class="page-wraper">

		<!-- Content -->
		<div class="browse-job login-style3">
			<!-- Coming Soon -->
			<div class="bg-img-fix overflow-hidden" style="background:#fff url(<?= base_url('assets/images/background/back.jpg') ?>); background-position: center; background-repeat: no-repeat; background-size: cover;">
				<div class="row gx-0">
					<div class="col-xl-4 col-lg-5 col-md-6 col-sm-12 vh-100 bg-white" style="overflow-y: scroll;">
						<div id="mCSB_1" class="mCustomScrollBox mCS-light mCSB_vertical mCSB_inside" style="max-height: 653px;" tabindex="0">
							<div id="mCSB_1_container" class="mCSB_container" style="position:relative; top:0; left:0;" dir="ltr">
								<div class="login-form style-2">


									<div class="card-body">
										<div class="logo-header">
											<a href="<?= site_url() ?>" class="logo"><img src="<?= base_url() ?>assets/invoice_sasa_logo.png" alt="" style="max-width: 200px;" class="width-230 light-logo"></a>
											<a href="<?= site_url() ?>" class="logo"><img src="<?= base_url() ?>assets/invoice_sasa_logo.png" alt="" style="max-width: 200px;" class="width-230 dark-logo"></a>
										</div>

										<nav>
											<div class="nav nav-tabs border-bottom-0" id="nav-tab" role="tablist">

												<div class="tab-content w-100" id="nav-tabContent">
													<div class="tab-pane fade show active" id="nav-personal" role="tabpanel" aria-labelledby="nav-personal-tab">
														<form action="<?= site_url('user/login') ?>" class=" dz-form pb-3" method="post">
															<h3 class="form-title m-t0">Login to Invoice Sasa</h3>
															<div class="dz-separator-outer m-b5">
																<div class="dz-separator bg-primary style-liner"></div>
															</div>
															<p>
																Enter your e-mail address and your password.
																<?php
																if (isset($_SESSION['alert'])) {
																	echo $_SESSION['alert'];
																	unset($_SESSION['alert']);
																}
																?>
															</p>
															<div class="form-group mb-3">
																<input type="email" maxlength="50" name="username" id="username" class="form-control" placeholder="Enter your email address" required>
															</div>

															<div class="form-group mb-3">
																<input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
															</div>

															<div class="form-group text-left mb-5 forget-main">
																<button type="submit" class="btn btn-primary">Sign Me
																	In</button>
																<span class="form-check d-inline-block">
																	<input type="checkbox" class="form-check-input" id="check1" name="example1">
																	<label class="form-check-label" for="check1">Remember me</label>
																</span>
																<button class="nav-link m-auto btn tp-btn-light btn-primary forget-tab " id="nav-forget-tab" data-bs-toggle="tab" data-bs-target="#nav-forget" type="button" role="tab" aria-controls="nav-forget" aria-selected="false">Forget Password ?</button>
															</div>
														</form>
														<div class="text-center bottom">
															<button class="btn btn-primary button-md btn-block" id="nav-sign-tab" data-bs-toggle="tab" data-bs-target="#nav-sign" type="button" role="tab" aria-controls="nav-sign" aria-selected="false">Create an account</button>
														</div>
													</div>

													<div class="tab-pane fade" id="nav-forget" role="tabpanel" aria-labelledby="nav-forget-tab">
														<form class="dz-form" id="forgot_password">
															<h3 class="form-title m-t0">Forget Password ?</h3>
															<div class="dz-separator-outer m-b5">
																<div class="dz-separator bg-primary style-liner"></div>
															</div>
															<p>Enter your e-mail address below to reset your password.
															</p>
															<div class="form-group mb-4">
																<input maxlength="50" name="username" id="username" required="" class="form-control" placeholder="Email Address" type="email">
															</div>
															<div class="form-group clearfix text-left">
																<button class=" active btn btn-primary" id="nav-personal-tab" data-bs-toggle="tab" data-bs-target="#nav-personal" type="button" role="tab" aria-controls="nav-personal" aria-selected="true">Back</button>
																<button class="btn btn-primary float-end" id="btn_reset" type="submit">Reset</button>
															</div>
														</form>
													</div>

													<form method="post" role="form" id="signup">
														<div class="tab-pane fade" id="nav-sign" role="tabpanel" aria-labelledby="nav-sign-tab">
															<h3 class="form-title">Create a new account</h3>
															<p>Enter correct personal details below: </p>
															<div class="row">
																<div class="col-6 mt-3">
																	<label>First name <i class="text-danger">*</i></label>
																	<input name="first_name" required="" maxlength="20" class="form-control" placeholder="First Name" type="text">
																</div>
																<div class="col-6 mt-3">
																	<label>Second name </label>
																	<input name="second_name" class="form-control" maxlength="20" placeholder="Second Name" type="text">
																</div>
																<div class="col-6 mt-3">
																	<label>Last name <i class="text-danger">*</i></label>
																	<input name="last_name" class="form-control" required="" maxlength="20" placeholder="Last Name" type="text">
																</div>
																<div class="col-6 mt-3">
																	<label>Phone <i class="text-danger">*</i></label>
																	<input name="phone" class="form-control" required="" maxlength="15" placeholder="Phone or Telephone" type="text">
																</div>
																<div class="col-12 mt-3">
																	<label>Email <i class="text-danger">*</i></label>
																	<input name="email" class="form-control" required="" maxlength="50" placeholder="Email" type="email">
																</div>

																<div class="col-12 mt-3">
																	<label>Country </label>
																	<select class="form-control single-select" name="country">
																		<option value="">Select country</option>
																		<?php
																		$countries = $this->db->where('active', 1)->get('countries')->result();
																		foreach ($countries as $cn) {
																			echo '<option value="' . $cn->country_id . '"> ' . $cn->name . ' </option>';
																		}
																		?>
																	</select>
																</div>

																<div class="col-6 mt-3">
																	<label>Password <i class="text-danger">*</i></label>
																	<input name="password" class="form-control" required="" maxlength="50" placeholder="Enter password" type="password">
																</div>
																<div class="col-6 mt-3">
																	<label>Confirm Password <i class="text-danger">*</i></label>
																	<input name="cpassword" class="form-control" required="" maxlength="50" placeholder="Confirm password" type="password">
																</div>
															</div>

															<div class="form-group clearfix text-left mt-3">
																<button class="btn btn-primary outline gray" data-bs-toggle="tab" data-bs-target="#nav-personal" type="button" role="tab" aria-controls="nav-personal" aria-selected="true">Back</button>
																<button class="btn btn-primary outline gray float-end" data-bs-toggle="tab" data-bs-target="#nav-company" type="button" role="tab" aria-controls="nav-company" aria-selected="true">Next <i class="las la-arrow-circle-right"></i></button>
															</div>
														</div>

														<div class="tab-pane fade" id="nav-company" role="tabpanel" aria-labelledby="nav-company-tab">
															<h3 class="form-title">Your Business Details</h3>
															<div class="dz-separator-outer m-b5">
																<div class="dz-separator bg-primary style-liner"></div>
															</div>
															<p>Enter correct business details below: </p>
															<div class="row">
																<div class="col-12 mt-3">
																	<label>Business Name <i class="text-danger">*</i></label>
																	<input name="business_name" required="" maxlength="100" class="form-control" placeholder="Enter full business name" type="text">
																</div>
																<div class="col-6 mt-3">
																	<label>Business Initial </label>
																	<input name="business_initial" class="form-control" maxlength="20" placeholder="e.g. BSZ" type="text">
																</div>
																<div class="col-6 mt-3">
																	<label>Business Phone <i class="text-danger">*</i></label>
																	<input name="business_phone" class="form-control" required="" maxlength="15" placeholder="Phone or Telephone" type="text">
																</div>
																<div class="col-12 mt-3">
																	<label>Business Email <i class="text-danger">*</i></label>
																	<input name="business_email" class="form-control" required="" maxlength="50" placeholder="Enter email" type="email">
																</div>
																<div class="col-12 mt-3">
																	<label>Physical Address </label>
																	<input name="business_address" class="form-control" maxlength="50" placeholder="Enter business address" type="text">
																</div>
																<div class="col-12 mt-3">
																	<label>Box Number </label>
																	<input name="box_number" class="form-control" maxlength="50" placeholder="e.g. P.O Box 00100-23455" type="text">
																</div>
															</div>

															<div class="mb-3 mt-2">
																<span class="form-check float-start me-2 ">
																	<input type="checkbox" class="form-check-input" id="term_conditions" name="term_conditions">
																	<label class="form-check-label d-unset" for="check2">I agree to the</label>
																</span>
																<label><a href="#!" onclick="window.open('https://invoicesasa.com/terms-of-use-and-privacy-policy','Terms & Conditions','width=500')">Terms of Service </a>&amp; <a href="#!"  onclick="window.open('https://invoicesasa.com/terms-of-use-and-privacy-policy','Terms & Conditions','width=500')">Privacy Policy</a></label>
															</div>
															<div class="form-group clearfix text-left">
																<button class="btn btn-primary outline gray" data-bs-toggle="tab" data-bs-target="#nav-sign" type="button" role="tab" aria-controls="nav-sign" aria-selected="true">Back</button>
																<button class="btn btn-primary float-end" id="submit-signup_ln" type="submit">Submit <i class="las la-check-circle"></i></button>
															</div>
														</div>
													</form>

												</div>

											</div>
										</nav>
									</div>
									<div class="card-footer">
										<div class=" bottom-footer clearfix m-t10 m-b20 row text-center">
											<div class="col-lg-12 text-center">
												<span> © Copyright by <span class="heart"></span>
													<a href="javascript:void(0);">iOSoft </a>
													All rights reserved.
												</span>
											</div>
										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Full Blog Page Contant -->
		</div>
		<!-- Content END-->
	</div>


	<!--**********************************
	Scripts
***********************************-->
	<!-- Required vendors -->
	<script src="<?= base_url() ?>assets/vendor/global/global.min.js"></script>
	<script src="<?= base_url() ?>assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
	<script src="<?= base_url() ?>assets/js/deznav-init.js"></script>
	<script src="<?= base_url() ?>assets/vendor/sweetalert2/dist/sweetalert2.min.js"></script>
	<script src="<?= base_url() ?>assets/js/plugins-init/sweetalert.init.js"></script>
	<script src="<?= base_url() ?>assets/js/custom.js"></script>
	<script src="<?= base_url() ?>assets/js/demo.js"></script>
	<script src="<?= base_url() ?>assets/js/styleSwitcher.js"></script>

	<script>
		$(document).ready(function() {

			$('#signup').on('submit', function(event) {
				event.preventDefault();

				if ($('#term_conditions').is(":checked")) {
					// skip
				} else {
					alert('You must accept terms and conditions');
					return;
				}

				$('#submit-signup_ln').html('').html('Processing <i class="fa fa-spinner"></i>');
				$("#submit-signup_ln").attr("disabled", true);

				$.ajax({
					url: '<?php echo site_url('user/registration'); ?>',
					type: 'POST',
					data: $('#signup').serialize(),
					success: function(output) {
						console.log(output);
						var obj = JSON.parse(output);
						console.log("resp: " + obj.resp);
						console.log("message: " + obj.message);
						if (obj.resp == 1) {
							swal(
								'Registered!',
								obj.message,
								'success'
							);
							setTimeout(function() {
								window.location.reload();
							}, 5000);
						} else {
							swal(
								'Failed',
								obj.message + ' :)',
								'error'
							);
							$('#submit-signup_ln').html('').html('Sign Up');
							$('#submit-signup_ln').removeAttr('disabled');
						}
					}
				});
			});
		});
	</script>

	<script>
		$(document).ready(function() {

			$('#forgot_password').on('submit', function(event) {
				event.preventDefault();

				$('#btn_reset').html('').html('Processing <i class="fa fa-spinner"></i>');
				$("#btn_reset").attr("disabled", true);

				$.ajax({
					url: '<?php echo site_url('user/reset_password'); ?>',
					type: 'POST',
					data: $('#forgot_password').serialize(),
					success: function(output) {
						console.log(output);
						var obj = JSON.parse(output);
						console.log("resp: " + obj.resp);
						console.log("message: " + obj.message);
						if (obj.resp == 1) {
							swal(
								'Password Reset!',
								obj.message,
								'success'
							);
							setTimeout(function() {
								window.location.reload();
							}, 7000);
						} else {
							swal(
								'Failed',
								obj.message + ' :)',
								'error'
							);
							$('#btn_reset').html('').html('Reset');
							$('#btn_reset').removeAttr('disabled');
						}
					}
				});
			});
		});
	</script>
</body>

</html>