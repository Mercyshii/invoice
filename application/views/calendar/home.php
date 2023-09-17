<?php
$CI = &get_instance();
?>
<style>
	.my-form {
		border-top: none;
		border-left: none;
		border-right: none;
		border-color: #008394;
	}

	.my-color {
		color: #000;
	}

	.available:hover {
		cursor: pointer;
		background-color: #d4edda;
		color: #006c00;
	}

	.input-sm,
	.select2-selection {
		height: 30px !important;
		font-size: 15px !important;
		line-height: 30px !important;
	}

	.rm-border {
		border: none;
		background-color: inherit !important;
	}

	.mr-3 {
		margin-right: 10px !important;
	}
</style>

<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">

		<div class="row">
			<div class="col-md-12 col-xs-12">
				<div class="card">
					<div class="card-header border-0">
						<button class="pull-left backbtn" title="Back" onclick="goBack()"><i class="fa-solid fa-arrow-circle-left" aria-hidden="true"> </i></button>
						<h4 class="heading mb-0"><?= $page ?></h4>

						<span class="float-end mr-3"><span class="badge badge-sm badge-info"><i class="fa-solid fa-arrow-circle-right"></i></span>Follow-ups</span> 
						<span class="float-end mr-3"><span class="badge badge-sm badge-danger"><i class="fa-solid fa-arrow-circle-right"></i></span>Invoices</span> 
						<span class="float-end mr-3"><span class="badge badge-sm badge-primary"><i class="fa-solid fa-arrow-circle-right"></i></span>Purchase Orders</span> 
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12 col-xl-12">
				<div class="card">
					<div class="card-body">
						<div id="calendar" class="app-fullcalendar"></div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
<!--**********************************
            Content body end
        ***********************************-->
