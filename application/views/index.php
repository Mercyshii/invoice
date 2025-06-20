<?php
$CI = &get_instance();

$invoices = $this->db->select("count(order_id) as invoice_count, sum(sub_total) as total_value")
	->from('orders')
	->where("transaction_type_id = 11 AND org_id = '$_SESSION[orgid]'")
	->get()->row();
$receipts = $this->db->select("count(order_id) as receipt_count, sum(sub_total) as total_value")
	->from('orders')
	->where("transaction_type_id = 1 AND org_id = '$_SESSION[orgid]'")
	->get()->row();
$pos = $this->db->select("count(order_id) as po_count, sum(order_balance) as order_balance")
	->from('orders')
	->where("transaction_type_id IN (2,9) AND org_id = '$_SESSION[orgid]'")
	->get()->row();
$total_pos = $this->db->select('count(order_id) as total_pos')
	->from('orders')
	->where("transaction_type_id IN (2,9) AND org_id = '$_SESSION[orgid]'")
	->get()->row('total_pos');
if($total_pos != 0) $percentage_ratio = floor(($pos->po_count/$total_pos) * 100);
else $percentage_ratio = 0;

$profile_percentage = $this->CI->profile_percentage();

$defaults_ready = $this->db->where('org_id', $_SESSION['orgid'])->get('orgs')->row('defaults_ready');
?>
<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
	<div class="container-fluid">
		<div class="row">
			<div class="col-xl-12">
				<?php
				if (isset($_SESSION['alert'])) {
					echo $_SESSION['alert'];
					unset($_SESSION['alert']);
				}
				?>

				<?php if ($defaults_ready != 1) : ?>
					<div class="alert alert-info alert-dismissible alert-alt solid fade show">
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close">
							<span class="fa-solid fa-xmark"></span>
						</button>
						<strong>Info!</strong>
						Click <a href="#" data-bs-toggle="modal" data-bs-target="#setDefaults" class="badge badge-sm light badge-info ms-1">here</a> to get started with our default configuration. You can set the remaining configurations on the Go!
					</div>
					<div class="modal fade" id="setDefaults">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title">Getting Started</h5>
									<button type="button" class="btn-close" data-bs-dismiss="modal">
									</button>
								</div>
								<div class="modal-body">
									<form class="form" action="<?= site_url('settings/set_defaults') ?>" method="post">
										<div class="row">
											<div class="col-12">
												<p>
													Game up your experience on <strong>Invoice SaSa</strong> by starting with default settings i.e. Click <b>"Set Now"</b> to get started. Remember, you can change these settings anytime.
												</p>
											</div>
											<div class="col-md-12">
												<br />
												<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
												<button type="submit" class="btn btn-primary float-end">Set Now <i class="las la-check-circle"></i></button>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				<?php endif; ?>

			</div>
			<div class="col-xl-6">
				<div class="row">
					<div class="col-xl-6 col-sm-6">
						<div class="card crm-cart bg-secondary border-0">
							<div class="card-header border-0 pb-0">
								<span class="text-white fs-16"><?= $CI->default_currency()->currency_code ?> <?= number_format($invoices->total_value) ?></span>
								<div class="icon-box bg-white">
									<svg id="_x31__px" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
										<path d="m17.5 13c-3.584 0-6.5-2.916-6.5-6.5s2.916-6.5 6.5-6.5 6.5 2.916 6.5 6.5-2.916 6.5-6.5 6.5zm0-12c-3.033 0-5.5 2.467-5.5 5.5s2.467 5.5 5.5 5.5 5.5-2.467 5.5-5.5-2.467-5.5-5.5-5.5z" />
										<path d="m17.5 10c-.276 0-.5-.224-.5-.5v-6c0-.276.224-.5.5-.5s.5.224.5.5v6c0 .276-.224.5-.5.5z" />
										<path d="m20.5 7h-6c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h6c.276 0 .5.224.5.5s-.224.5-.5.5z" />
										<path d="m19.5 17h-13c-.238 0-.443-.168-.49-.402l-2-10c-.03-.147.009-.299.103-.415.095-.116.237-.183.387-.183h4c.276 0 .5.224.5.5s-.224.5-.5.5h-3.39l1.8 9h12.18l.277-1.385c.054-.271.317-.448.588-.392.271.054.446.317.392.588l-.357 1.787c-.047.234-.252.402-.49.402z" />
										<path d="m6.5 17c-.233 0-.442-.164-.49-.402l-2.479-12.394c-.14-.699-.759-1.206-1.471-1.206h-.001l-1.559.002c-.276 0-.5-.224-.5-.5s.223-.5.5-.5l1.558-.002h.002c1.188 0 2.219.845 2.452 2.01l2.478 12.394c.054.271-.122.534-.392.588-.033.007-.066.01-.098.01z" />
										<path d="m21.5 19h-17c-.827 0-1.5-.673-1.5-1.5s.673-1.5 1.5-1.5h2c.276 0 .5.224.5.5s-.224.5-.5.5h-2c-.276 0-.5.224-.5.5s.224.5.5.5h17c.276 0 .5.224.5.5s-.224.5-.5.5z" />
										<path d="m8 24c-1.103 0-2-.897-2-2s.897-2 2-2 2 .897 2 2-.897 2-2 2zm0-3c-.551 0-1 .449-1 1s.449 1 1 1 1-.449 1-1-.449-1-1-1z" />
										<path d="m17 24c-1.103 0-2-.897-2-2s.897-2 2-2 2 .897 2 2-.897 2-2 2zm0-3c-.551 0-1 .449-1 1s.449 1 1 1 1-.449 1-1-.449-1-1-1z" />
									</svg>
								</div>
							</div>
							<div class="card-body">
								<div class="crm-cart-data">
									<p class="text-white"><?= str_pad($invoices->invoice_count, 3, '0', STR_PAD_LEFT); ?></p>
									<span class="d-block mb-3 text-white">ALL INVOICES VALUE</span>
									<a href="<?= site_url('invoice/list') ?>"><span class="badge bg-white text-black border-0">View list</span></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-6 col-sm-6">
						<div class="card crm-cart bg-primary border-0">
							<div class="card-header border-0 pb-0">
								<span class="text-white fs-16"><?= $CI->default_currency()->currency_code ?> <?= number_format($receipts->total_value) ?></span>
								<div class="icon-box bg-white">
									<svg id="_x31__px" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
										<path d="m17.5 13c-3.584 0-6.5-2.916-6.5-6.5s2.916-6.5 6.5-6.5 6.5 2.916 6.5 6.5-2.916 6.5-6.5 6.5zm0-12c-3.033 0-5.5 2.467-5.5 5.5s2.467 5.5 5.5 5.5 5.5-2.467 5.5-5.5-2.467-5.5-5.5-5.5z" />
										<path d="m17.5 10c-.276 0-.5-.224-.5-.5v-6c0-.276.224-.5.5-.5s.5.224.5.5v6c0 .276-.224.5-.5.5z" />
										<path d="m20.5 7h-6c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h6c.276 0 .5.224.5.5s-.224.5-.5.5z" />
										<path d="m19.5 17h-13c-.238 0-.443-.168-.49-.402l-2-10c-.03-.147.009-.299.103-.415.095-.116.237-.183.387-.183h4c.276 0 .5.224.5.5s-.224.5-.5.5h-3.39l1.8 9h12.18l.277-1.385c.054-.271.317-.448.588-.392.271.054.446.317.392.588l-.357 1.787c-.047.234-.252.402-.49.402z" />
										<path d="m6.5 17c-.233 0-.442-.164-.49-.402l-2.479-12.394c-.14-.699-.759-1.206-1.471-1.206h-.001l-1.559.002c-.276 0-.5-.224-.5-.5s.223-.5.5-.5l1.558-.002h.002c1.188 0 2.219.845 2.452 2.01l2.478 12.394c.054.271-.122.534-.392.588-.033.007-.066.01-.098.01z" />
										<path d="m21.5 19h-17c-.827 0-1.5-.673-1.5-1.5s.673-1.5 1.5-1.5h2c.276 0 .5.224.5.5s-.224.5-.5.5h-2c-.276 0-.5.224-.5.5s.224.5.5.5h17c.276 0 .5.224.5.5s-.224.5-.5.5z" />
										<path d="m8 24c-1.103 0-2-.897-2-2s.897-2 2-2 2 .897 2 2-.897 2-2 2zm0-3c-.551 0-1 .449-1 1s.449 1 1 1 1-.449 1-1-.449-1-1-1z" />
										<path d="m17 24c-1.103 0-2-.897-2-2s.897-2 2-2 2 .897 2 2-.897 2-2 2zm0-3c-.551 0-1 .449-1 1s.449 1 1 1 1-.449 1-1-.449-1-1-1z" />
									</svg>
								</div>
							</div>
							<div class="card-body">
								<div class="crm-cart-data">
									<p class="text-white"><?= str_pad($receipts->receipt_count, 3, '0', STR_PAD_LEFT) ?></p>
									<span class="d-block mb-3 text-white">ALL RECEIPTS VALUE</span>
									<a href="<?= site_url('receipts/list') ?>"><span class="badge bg-white text-black border-0">View list</span></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-6 col-sm-6">
						<div class="row">
							<div class="col-12 col-xs-6 col-sm-12">
								<a href="<?= site_url('receipts/new') ?>" class="btn btn-outline-primary btn-block m-1"><i class="fa-solid fa-shopping-cart me-2"></i> MAKE A SALE </a>
							</div>
							<div class="col-6 col-xs-6 col-sm-6">
								<a href="<?= site_url('receipts/list') ?>" class="btn btn-outline-info btn-block m-1"><i class="fa-solid fa-newspaper me-2"></i> RECEIPTS </a>
							</div>
							<div class="col-6 col-xs-6 col-sm-6">
								<a href="<?= site_url('invoice/list') ?>" class="btn btn-outline-secondary btn-block m-1"><i class="fa-solid fa-globe me-2"></i> INVOICES </a>
							</div>
						</div>
					</div>
					<div class="col-xl-6 col-sm-6">
						<div class="card">
							<div class="card-body depostit-card">
								<div class="depostit-card-media d-flex justify-content-between style-1">
									<div>
										<h6>Supplier Balances</h6>
										<h3><?= str_pad($pos->order_balance, 2, '0', STR_PAD_LEFT) ?></h3>
									</div>
									<div class="icon-box bg-secondary">
										<span class="fa-solid fa-globe"></span>
									</div>
								</div>
								<div class="progress-box mt-0">
									<div class="d-flex justify-content-between">
										<p class="mb-0">Payment ratio</p>
										<p class="mb-0"><?= $pos->po_count ?>/<?= $total_pos ?></p>
									</div>
									<div class="progress">
										<div class="progress-bar bg-secondary" style="width:<?=$percentage_ratio?>%; height:5px; border-radius:4px;" role="progressbar"></div>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>

			<div class="col-xl-3 col-sm-6">
				<div class="card">
					<div class="card-body">
						<div id="redial"></div>
						<span class="right-sign">
							<svg width="93" height="93" viewBox="0 0 93 93" fill="none" xmlns="http://www.w3.org/2000/svg">
								<g filter="url(#filter0_d_3_700)">
									<circle cx="46.5" cy="31.5" r="16.5" fill="#F8B940" />
								</g>
								<g clip-path="url(#clip0_3_700)">
									<path d="M52.738 25.3524C53.0957 24.9315 53.7268 24.8804 54.1476 25.2381C54.5684 25.5957 54.6196 26.2268 54.2619 26.6476L45.7619 36.6476C45.3986 37.0751 44.7549 37.1201 44.3356 36.7474L39.8356 32.7474C39.4228 32.3805 39.3857 31.7484 39.7526 31.3356C40.1195 30.9229 40.7516 30.8857 41.1643 31.2526L44.9002 34.5733L52.738 25.3524Z" fill="#222B40" />
								</g>
								<defs>
									<clipPath id="clip0_3_700">
										<rect width="24" height="24" fill="white" transform="translate(35 19)" />
									</clipPath>
								</defs>
							</svg>
						</span>
						<div class="redia-date text-center">
							<h4>Profile Progress</h4>
							<?php if ($profile_percentage != 100) : ?>
								<p>Ensure your profile is complete</p>
							<?php endif; ?>
							<a href="<?= site_url('users/profile') ?>" class="btn btn-secondary text-black">View Profile</a>
						</div>
					</div>
				</div>
			</div>

			<div class="col-xl-3 col-sm-6">
				<div class="card bg-success rainbow-box" style="background-image: url(<?= base_url('assets/images/rainbow.gif') ?>);background-size: cover;background-blend-mode: luminosity;">
					<div class="card-header border-0">
						<!-- <img width="50" height="49" viewBox="0 0 43 40" fill="none" src="<?= base_url('assets/images/favicon_light.png') ?>" /> -->
					</div>
					<div class="card-body pt-0">
						<div class="finance">
							<h4>Your Data is safe and Secure</h4>
							<p>
								<strong>Invoice Sasa</strong> has put all the measures in place to guarantee you absolute data privacy and storage.
							</p>
						</div>
						<div class="d-flex pt-2">
							<div class="avatar-list avatar-list-stacked">
								<img src="<?= base_url() ?>assets/images/contacts/eunice.jpeg" class="avatar rounded-circle" alt="">
								<img src="<?= base_url() ?>assets/images/contacts/mina.jpeg" class="avatar rounded-circle" alt="">
								<img src="<?= base_url() ?>assets/images/contacts/mary.jpeg" class="avatar rounded-circle" alt="">
							</div>
							<div class="ratting-data">
								<h4>2k+</h4>
								<span>Happy Clients</span>
							</div>
						</div>
						<div class="d-flex pt-3">
							<a href="#" class="badge badge-secondary">How it Works <i class="fa-solid fa-external-link"></i></a>
						</div>
					</div>
				</div>
			</div>

		</div>
		<div class="row">

			<div class="">
				<div class="card">
					<div class="card-body">
						<div class="table-responsive active-projects">
							<div class="tbl-caption">
								<h4 class="heading mb-0" style="width: 100%;">Best Seller</h4>
							</div>
							<table id="projects-tbl" class="table">
								<thead>
									<tr>
										<th>SELLER NAME</th>
										<th>COMPANY</th>
										<th>REFERENCE</th>
										<th>REVENUE</th>
										<th>DATE</th>
										<th>STATUS</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$this->db->select("a.order_id, a.bill_no, a.order_date, a.status_id, a.sub_total,
												b.contact_person_name, b.contact_person_phone, b.contact_person_email, b.company_name, b.company_phone, b.company_email, b.zip_code, b.city, b.address,
												d.status_name");
									$this->db->from('orders as a');
									$this->db->join('clients as b', 'a.client_id = b.client_id');
									$this->db->join('status as d', 'a.status_id = d.status_id');
									$this->db->where("a.transaction_type_id = 11");
									$this->db->where("a.org_id", $_SESSION['orgid']);
									$this->db->order_by("a.sub_total DESC");
									$this->db->limit("5");
									$best_seller = $this->db->get()->result();

									$badge = 'badge-primary';
									foreach ($best_seller as $bs) {
										if ($bs->status_id == 3) $badge = 'badge-warning';
										if ($bs->status_id == 4 || $bs->status_id == 5) $badge = 'badge-danger';
										if ($bs->status_id == 2) $badge = 'badge-success';
										if ($bs->status_id == 1) $badge = 'badge-primary';
									?>
										<tr>
											<td>
												<?= $bs->contact_person_name ?>
												<br />
												<small><i class="fa fa-phone"></i> <?= $bs->contact_person_phone ?></small>
											</td>
											<td><?= $bs->company_name ?></td>
											<td>
												<b><a href="<?= site_url('invoice/profile/' . $this->CI->encryptStringArray($bs->order_id)) ?>"><?= $bs->bill_no ?> <i class="fa fa-external-link"></i></a></b>
											</td>
											<td><?= $CI->default_currency()->currency_code ?> <?= number_format($bs->sub_total, 2) ?></td>
											<td><?= date('d M Y', strtotime($bs->order_date)) ?></td>
											<td>
												<span class="badge <?= $badge ?> light border-0"><?= $bs->status_name ?></span>
											</td>
										</tr>
									<?php
									}
									?>
								</tbody>
							</table>
						</div>
						<a href="<?= site_url('invoice/list') ?>" class="btn btn-dark btn-sm float-end" style="margin-right: 10px;">View More</a>
					</div>
				</div>
			</div>

			<!-- New Products 
			<div class="col-xl-4">
				<div class="card">
					<div class="card-header border-0">
						<h4 class="heading mb-0">New Products</h4>
					</div>
					<div class="card-body p-0">
						<div class="table-responsive active-projects">
							<table id="projects-tbl4" class="table">
								<thead>
									<tr>
										<th>NAME</th>
										<th>PRICE</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$items = $this->db->select('a.item_id, a.item_name, a.image, a.barcode, a.time_stamp, a.selling_price')
										->from('items as a')
										->where('a.org_id', $_SESSION['orgid'])
										->limit(5)
										->order_by('a.time_stamp desc')
										->get()->result();
									foreach ($items as $it) {
									?>
										<tr>
											<td>
												<div class="products">
													<img src="<?= base_url('assets/images/product/' . $it->image) ?>" class="avatar avatar-sm" alt="<?= $it->item_name ?>">
													<div>
														<h6><a href="<?= site_url('settings/product_profile/' . $this->CI->encryptStringArray($it->item_id, 2)) ?>"><?= $it->item_name ?></a></h6>
														<span><?= date('d M Y', strtotime($it->time_stamp)) ?></span>
													</div>
												</div>
											</td>
											<td><?= $CI->default_currency()->currency_code ?> <?= number_format($it->selling_price, 2) ?></td>
										</tr>
									<?php
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
-->
		<div class="row">
			<div class="col-xl-8">
				<div class="card">
					<div class="card-header border-0">
						<h4 class="heading mb-0">Top Selling Products</h4>
					</div>
					<div class="card-body p-0">
						<div class="table-responsive active-projects">
							<table id="projects-tbl2" class="table">
								<thead>
									<tr>
										<th>PRODUCT NAME</th>
										<th>PRODUCT CODE</th>
										<th>SOLD</th>
										<th>REVENUE</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$sold_items = $this->db->select('a.unit_price, SUM(a.qty) as qty, SUM(total_amount) as total_amount, b.item_id, b.item_name, b.image, b.barcode, b.time_stamp as registration_date, c.unit_name')
										->from('order_items as a')
										->join('items as b', 'a.item_name = b.item_name')
										->join('units as c', 'b.unit_id = c.unit_id', 'left')
										->where("a.org_id = '$_SESSION[orgid]' AND a.transaction_type_id = 11")
										->group_by('a.item_name')
										->limit(5)
										->get()->result();

									foreach ($sold_items as $it) {
									?>
										<tr>
											<td>
												<div class="products">
													<img src="<?= base_url('assets/images/product/' . $it->image) ?>" class="avatar avatar-sm" alt="<?= $it->item_name ?>">
													<div>
														<h6><a href="<?= site_url('settings/product_profile/' . $this->CI->encryptStringArray($it->item_id, 2)) ?>"><?= $it->item_name ?></a></h6>
														<span><?= date('d M Y', strtotime($it->registration_date)) ?></span>
													</div>
												</div>
											</td>
											<td><?= $it->barcode ?></td>
											<td><?= $it->qty ?></td>
											<td><?= $CI->default_currency()->currency_code ?> <?= number_format($it->total_amount) ?></td>
										</tr>
									<?php
									}
									?>

								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div class="col-xl-4 col-md-6">
				<div class="card">
					<div class="card-header border-0">
						<h4 class="heading mb-0">Payment History</h4>
					</div>
					<div class="card-body p-0">
						<div class="table-responsive payment-tbl">
							<table class="table">
								<thead>
									<tr>
										<th>PAYMENT MODE</th>
										<th>AMOUNT</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$payments = $this->db->select('sum(a.payment_amount) as payment_amount, b.payment_mode_name')
										->from('order_payments as a')
										->join('payment_modes as b', 'a.payment_mode_id = b.payment_mode_id')
										->where('a.org_id', $_SESSION['orgid'])
										->group_by('a.payment_mode_id')
										->get()->result();
									foreach ($payments as $pay) {
									?>
										<tr>
											<td>
												<h6><?= $pay->payment_mode_name ?></h6>
											</td>
											<td>
												<span><?= $CI->default_currency()->currency_code ?> <?= number_format($pay->payment_amount) ?></span>
											</td>
										</tr>
									<?php
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<!-- Vertically centered modal -->
<!--**********************************
            Content body end