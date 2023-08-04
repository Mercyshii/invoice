<?php
$CI = &get_instance();
$qty_sold = $this->db->select_sum('qty')->where("transaction_type_id = 11 AND item_id = '$dt->item_id'")->group_by('item_id')->get('order_items')->row('qty');
?>
<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
	<!-- row -->
	<div class="container-fluid mh-auto">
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
			<div class="col-lg-12">
				<div class="card">
					<div class="card-body">
						<div class="row">
							<div class="col-xl-3 col-lg-6 col-md-6">
								<img class="img-fluid rounded" src="<?= base_url('assets/images/product/' . $dt->image) ?>" alt="<?= $dt->item_name ?>">

								<form role="form" method="post" action="<?= site_url('settings/update_item_image/' . $this->CI->encryptStringArray($dt->item_id)) ?>" enctype="multipart/form-data">
									<br />
									<label>Change product image <small class="text-info">Recommended size 545px by 621px</small></label>
									<br />
									<input type="file" name="picture" required="" accept="image/*">
									<br />
									<button type="submit" name="submit" class="mt-3 btn btn-sm btn-primary">Submit</button>
								</form>
							</div>
							<!--Tab slider End-->
							<div class="col-xl-9 col-lg-6 col-md-6 col-sm-12">
								<div class="product-detail-content">
									<!--Product details-->
									<div class="new-arrival-content pr">
										<h4><?= $dt->item_name ?></h4>
										<div class="d-table mb-2">
											<p class="price float-start d-block"><?= $CI->default_currency()->currency_code ?> <?= number_format($dt->selling_price, 2) ?></p>
										</div>
										<p><b>Quantifiable: </b><span class="item"><?= ($dt->qty_predefined == 1) ? "TRUE" : 'FALSE' ?></span> </p>
										<p><b>Available QTY: </b><span class="item"><?= ($dt->qty_predefined == 1) ? $dt->available_qty : 'N/A' ?></span> </p>
										<p><b>Unit: </b><span class="item"><?= $dt->unit_name ?></span> </p>
										<p><b>Category: </b><span class="item"><?= $dt->cat_name ?></span> </p>
										<p><b>Barcode: </b><span class="item"><?= $dt->barcode ?></span> </p>
										<p><b>HSCODE: </b><span class="item"><?= $dt->hscode ?></span> </p>
										<p><b>S/No: </b><span class="item"><?= $dt->serial_number ?></span> </p>
										<p><b>B.P: </b><span class="item"><?= $CI->default_currency()->currency_code ?> <?= number_format($dt->buying_price, 2) ?></span></p>
										<p><b>Quantity sold over time: </b><span class="item"> <?= (int)$qty_sold ?></span></p>
										<p class="text-content">
											<?= $dt->narrative ?>
										</p>

									</div>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
			<!-- review -->
			<div class="modal fade" id="reviewModal">
				<div class="modal-dialog modal-dialog-center" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title">Review</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal">
							</button>
						</div>
						<div class="modal-body">
							<form>
								<div class="text-center mb-4">
									<img class="img-fluid rounded" width="78" src="./images/avatar/1.jpg" alt="DexignZone">
								</div>
								<div class="mb-3">
									<div class="rating-widget mb-4 text-center">
										<!-- Rating Stars Box -->
										<div class="rating-stars">
											<ul id="stars">
												<li class="star" title="Poor" data-value="1">
													<i class="fa fa-star fa-fw"></i>
												</li>
												<li class="star" title="Fair" data-value="2">
													<i class="fa fa-star fa-fw"></i>
												</li>
												<li class="star" title="Good" data-value="3">
													<i class="fa fa-star fa-fw"></i>
												</li>
												<li class="star" title="Excellent" data-value="4">
													<i class="fa fa-star fa-fw"></i>
												</li>
												<li class="star" title="WOW!!!" data-value="5">
													<i class="fa fa-star fa-fw"></i>
												</li>
											</ul>
										</div>
									</div>
								</div>
								<div class="mb-3">
									<textarea class="form-control" placeholder="Comment" rows="5"></textarea>
								</div>
								<button class="btn btn-success btn-block">RATE</button>
							</form>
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
