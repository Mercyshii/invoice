<?php
$CI = &get_instance();
$org = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row();
$default_template_id = $org->default_invoice_template;
$default_template_color = $org->invoice_template_color;
$text_color = $org->text_color;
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

						<button class="btn btn-outline-primary btn-sm float-end" data-bs-toggle="modal" data-bs-target="#setColor">Set template color</button>
					</div>
				</div>
			</div>
		</div>

		<div class="row">

			<?php
			$invoice_templates = $this->db->get('invoice_templates')->result();
			$x = 0;
			foreach ($invoice_templates as $dt) {
			?>
				<div class="col-xl-4 col-sm-6">
					<div class="card box-hover <?= ($dt->id == $default_template_id) ? 'bg-success-light' : ''; ?>">
						<div class="card-header py-3" id="template_name_<?= $dt->id ?>">
							<h5 class="mb-0"># <?= $x++ ?>. <?= $dt->template_name ?></h5>
						</div>
						<div class="card-body">
							<p class="my-3" id="template_image_<?= $dt->id ?>">
								<img src="<?= base_url('assets/invoice_templates/' . $dt->template_image) ?>" class="img-fluid" />
							</p>
						</div>
						<div class="card-footer d-flex justify-content-between flex-wrap">
							<?php if ($dt->id == $default_template_id) { ?>
								<button class="btn btn-success btn-sm" disabled>Default template <i class="las la-check-circle"></i> </button>
							<?php } else { ?>
								<button class="btn btn-primary btn-sm" onclick="set_template(<?= $dt->id ?>)">Set as default template</button>
							<?php } ?>
							<button class="btn btn-sm btn-outline-dark" onclick="view_template(<?= $dt->id ?>)">View <i class="fa-solid fa-eye"></i></button>
						</div>
					</div>
				</div>
			<?php
			}
			?>

		</div>

	</div>
</div>
<!--**********************************
            Content body end
        ***********************************-->
<!-- Modal start -->
<div class="modal fade" id="setColor">
	<div class="modal-dialog" role="document" style="top: 5%">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Set template theme color</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-12">
						<label>Background color <i class="text-danger">*</i></label>
						<br/>
						<input type="text" id="set_color" class="gradient-colorpicker form-control" value="<?=$default_template_color?>">
					</div>
					<div class="col-md-12 pt-4">
						<label>Foreground/ text color <i class="text-danger">*</i></label>
						<br/>
						<input type="text" id="text_color" class="gradient-colorpicker form-control" value="<?=$text_color?>">
					</div>
					<div class="col-md-12 mt-5">
						<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
						<button type="button" onclick="setcolor()" class="btn btn-primary light float-end">Submit</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="tempateModal">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-title"></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body" id="template-modal-body">
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
<!-- Modal End -->
<script>
	function view_template(e) {
		var t_title = $('#template_name_' + e).html();
		var t_image = $('#template_image_' + e).html();
		$('#modal-title').html('').html(t_title);
		$('#template-modal-body').html('').html(t_image);
		$('#tempateModal').modal('toggle');
	}
</script>

<script>
	function setcolor () {
		var color = $('#set_color').val();
		var tcolor = $('#text_color').val();
		Swal.fire({
			title: 'Do you want to proceed ?',
			text: 'This will be set as your default TEXT demplate color.',
			type: 'warning',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, go ahead',
			cancelButtonText: 'No, cancel plx!',
			confirmButtonClass: 'confirm-class',
			cancelButtonClass: 'cancel-class',
		}).then((result) => {
			if (result.value == true) {
				$.ajax({
					url: '<?php echo site_url('settings/set_template_color'); ?>',
					type: 'POST',
					data: {
						code: color,
						code2: tcolor,
					},
					success: function(resp) {
						var obj = JSON.parse(resp);
						if (obj.resp == "1") {
							swal(
								'Success!',
								obj.message,
								'success'
							);
							setTimeout(function() {
								location.reload();
							}, 2500);
						} else {
							swal(
								'Failed',
								obj.message + ' :)',
								'error'
							);
						}
					}
				});

			} else {
				swal(
					'Cancelled',
					'You are safe :)',
					'error'
				);
			}
		});
	}
	function set_template(ex) {
		Swal.fire({
			title: 'Are you sure?',
			text: 'This will be set as your default template.',
			type: 'warning',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Yes, go ahead',
			cancelButtonText: 'No, cancel plx!',
			confirmButtonClass: 'confirm-class',
			cancelButtonClass: 'cancel-class',
		}).then((result) => {
			if (result.value == true) {
				$.ajax({
					url: '<?php echo site_url('settings/set_template'); ?>',
					type: 'POST',
					data: {
						code: ex,
					},
					success: function(resp) {
						var obj = JSON.parse(resp);
						if (obj.resp == "1") {
							swal(
								'Success!',
								obj.message,
								'success'
							);
							setTimeout(function() {
								location.reload();
							}, 2500);
						} else {
							swal(
								'Failed',
								obj.message + ' :)',
								'error'
							);
						}
					}
				});

			} else {
				swal(
					'Cancelled',
					'You are safe :)',
					'error'
				);
			}
		});

	}
</script>