<?php
$CI = &get_instance();
?>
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
					<div class="card-body p-0">
						<div class="row p-4">
							<div class="col-xl-12 table-responsive">
								<table id="data_table" class="display table table-striped table-sm">
									<thead>
										<tr>
											<th>Business</th>
											<th>REF#</th>
											<th>AMOUNT</th>
											<th>Plan<small>(days)</small></th>
											<th>Status</th>
											<th>Paid</th>
											<th>From</th>
											<th>To</th>
											<th>API Response</th>
											<th>Timestamp</th>
										</tr>
									</thead>
									<tbody>
									</tbody>
								</table>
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

<script type="text/javascript">
	$(document).ready(function() {
		$('#data_table').DataTable({
			"pageLength": 20, //specify the number of rows to be displayed
			"processing": true, //Feature control the processing indicator.
			"serverSide": true, //Feature control DataTables' server-side processing mode.
			"responsive": true,
			// "order": [4, 'desc'],
			"ajax": {
				url: "<?php echo site_url("portal/admin/all_subscriptions") ?>",
				type: 'GET'
			},
		});
	});
</script>