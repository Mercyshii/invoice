<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<title>Wizard-v10</title>
	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<!-- Font-->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/montserrat-font.css">
	<link rel="stylesheet" type="text/css"
		href="fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
	<!-- Main Style Css -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.css" />
  
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free/css/all.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- daterange picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.css">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Bootstrap Color Picker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Bootstrap4 Duallistbox -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/adminlte.min.css">

    <!-- Custom style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/custom.css">

    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <!-- CDN Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Google Charts -->
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('assets/POS-JiPOS-icon.png'); ?>" />

    <!-- Others Start -->
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> -->

    <script src="<?= base_url() ?>assets/plugins/jquery/jquery.js"></script>
    <script src="<?= base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
    <script src="<?= base_url() ?>assets/plugins/jquery-ui.js"></script>
    <script src="<?= base_url() ?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- Others End -->

    <!-- Toaster alert -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/toastr/toastr.css">
    <script src="<?= base_url() ?>assets/toastr/toastr.js"></script>
    <script src="<?= base_url() ?>assets/toastr/toastr_custom.js"></script>

    <!-- Sweet alert -->
    <script src="<?php echo base_url(); ?>assets/dist/js/sweetalert/sweetalert.min.js"></script>

</head>

<body>
	<div class="page-content" style="background-image: url('<?php echo base_url(); ?>assets/images/wizard-v10-bg.jpg')" style="margin-top:-200px !important">
		<div class="wizard-v10-content">
			<div class="wizard-form">
				<div class="wizard-header" style="background:#007d76">
					<h3>REGISTRATION FORM</h3>
				</div>
        
				<form class="form-register" action="<?php echo base_url('User/personal_info') ?>" method="post" enctype="multipart/form-data">
					<div id="form-total">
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
						<!-- SECTION 1 -->
						<h2>1</h2>
						<section>
							<div class="inner">
								<div class="form-row">
                                                                
                                                                            <div class="row">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                                            <label for="">First Name <span class="text text-danger">*</span> </label>
                                                                                            <input type="text" name="first_name" class="form-control"  value="" required />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                                            <label for="">Second Name <span class="text text-danger">*</span> </label>
                                                                                            <input type="text" name="last_name" class="form-control" required value="" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Phone Number <span class="text text-danger">*</span> </label>
                                                                                            <input type="text" name="phone" class="form-control" required value="" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Email Address<span class="text text-danger">*</span> </label>
                                                                                            <input type="email" name="email" class="form-control" required value="" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                        <label for="">Country<span class="text text-danger">*</span> </label>
                                                                                        <select class="form-control" name="country_id"  required>
                                                                                                <option value=""> ~Select Country~ </option>
                                                                                               <?php
                                                                                               $countries=$this->db->get('countries')->result();
                                                                                               foreach($countries as $value){

                                                                                               ?>
                                                                                                 <option value="<?= $value->country_id ?>"><?= $value->name ?> </option>
                                                                                                 <?php  } ?>
                                                                                                 
                                                                                            </select>  </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Address </label>
                                                                                            <input type="text" name="physical_address" class="form-control" value=""  required />
                                                                                        </div>

                                                                                       
                                                                                        <div class="col-md-6 col-sm-6 col-xs-6">
                                                                                            <label for="">Gender </label>
                                                                                            <select class="form-control select2" name="gender"  required>
                                                                                                <option value=""> ~Select Gender~ </option>
                                                                                      
                                                                                                 <option value="M">Male </option>
                                                                                                 <option value="M">Female </option>
                                                                                            </select>
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Password </label>
                                                                                            <input type="password" name="password" class="form-control" value=""  required />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Confirm Password</label>
                                                                                            <input type="password" name="cpassword" class="form-control" value=""   required/>
                                                                                        </div>
                                                                                       
                                                                                    </div>
                                                                              
                                                                            </div>                                 
							</div>
						</section>
						<!-- SECTION 2 -->
						<h2>2</h2>
						<section>
            <div class="inner">
								<div class="form-row">
                                                                
                                                                            <div class="row">
                                                                                     <div class="row">
                                                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                                            <label for="">Organisation Name <span class="text text-danger">*</span> </label>
                                                                                            <input type="text" name="name" class="form-control"  value="" required/>
                                                                                        </div>
                                                                                       
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Phone Number <span class="text text-danger">*</span> </label>
                                                                                            <input type="number" name="company_phone" class="form-control" required value="" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Email Address<span class="text text-danger">*</span> </label>
                                                                                            <input type="email" name="company_email" class="form-control" required value="" />
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                        <label for="">Country<span class="text text-danger" required>*</span> </label>
                                                                                        <select class="form-control" name="ccountry_id">
                                                                                                <option value=""> ~Select Country~ </option>
                                                                                               <?php
                                                                                               $countries=$this->db->get('countries')->result();
                                                                                               foreach($countries as $value){

                                                                                               ?>
                                                                                                 <option value="<?= $value->country_id ?>"><?= $value->name ?> </option>
                                                                                                 <?php  } ?>
                                                                                                 
                                                                                            </select>  </div>
                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Physical Address </label>
                                                                                            <input type="text" name="company_address" class="form-control" value="" required />
                                                                                        </div>

                                                                                        <div class="col-md-6 col-sm-12">
                                                                                            <label for="">Postal Address </label>
                                                                                            <input type="text" name="box_number" class="form-control" value="" required/>
                                                                                        </div>
                                                                                        <div class="col-md-6 col-sm-6 col-xs-6">
                                                                                            <label for="">Logo </label>
                                                                                            <input type="file" name="image" class="form-control" value="" required />
                                                                                        </div>
                                                                                      
                                                                                       
                                                                                       
                                                                                    </div>
                                                                                                          
							</div>
              <div class="col-md-4">
                                                                                       <br/>
              <button type="submit" name="login" class="btn btn-primary btn-block" style="background:#007d76;border:none">Register</button>
            </div>
                                                                            </div>  
						</section>
					
					</div>
          
				</form>
			</div>
		</div>
	</div>
	<script src="<?php echo base_url(); ?>assets/js/jquery-3.3.1.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/jquery.steps.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/main.js"></script>
  <!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<!-- <script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script> -->
<!-- Bootstrap -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo base_url(); ?>assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- Select2 -->
<script src="<?php echo base_url(); ?>assets/plugins/select2/js/select2.full.min.js"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
<!-- InputMask -->
<script src="<?php echo base_url(); ?>assets/plugins/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/inputmask/min/jquery.inputmask.bundle.min.js"></script>
<!-- date-range-picker -->
<script src="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- bootstrap color picker -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo base_url(); ?>assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Bootstrap Switch -->
<script src="<?php echo base_url(); ?>assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>

<script src="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js'); ?>"></script>

<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/dist/js/adminlte.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="<?php echo base_url(); ?>assets/dist/js/demo.js"></script>

<!-- PAGE <?php echo base_url(); ?>assets/PLUGINS -->
<!-- jQuery Mapael -->
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/raphael/raphael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/plugins/jquery-mapael/maps/usa_states.min.js"></script>
</body>

</html>