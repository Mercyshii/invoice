<?php
$CI = &get_instance();

$invoices = $this->db->select("count(order_id) as invoice_count, sum(sub_total) as total_value")
	->from('orders')
	->where("transaction_type_id = 11 AND org_id = '$_SESSION[orgid]'")
	->get()->row();
$quotations = $this->db->select("count(order_id) as quotation_count, sum(sub_total) as total_value")
	->from('orders')
	->where("transaction_type_id = 10 AND org_id = '$_SESSION[orgid]'")
	->get()->row();
$unpaid_invoices = $this->db->where("transaction_type_id = 11 AND status_id IN (2,3) AND org_id = '$_SESSION[orgid]'")->get('orders')->num_rows();
$all_products = $this->db->where("org_id", $_SESSION['orgid'])->get('items')->num_rows();
$active_products = $this->db->where("org_id = $_SESSION[orgid] AND active = 1 ")->get('items')->num_rows();

$profile_percentage = $this->CI->profile_percentage();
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
			</div>
			<div class="col-xl-6">
				<div class="row">
					<div class="col-xl-6 col-sm-6">
						<div class="card crm-cart bg-secondary border-0">
							<div class="card-header border-0 pb-0">
								<span class="text-white fs-16">KES <?= number_format($invoices->total_value) ?></span>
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
									<span class="d-block mb-3 text-white">INVOICES RAISED</span>
									<a href="<?= site_url('invoice/list') ?>"><span class="badge bg-white text-black border-0">View list</span></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-6 col-sm-6">
						<div class="card crm-cart bg-primary border-0">
							<div class="card-header border-0 pb-0">
								<span class="text-white fs-16">KES <?= number_format($quotations->total_value) ?></span>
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
									<p class="text-white"><?= str_pad($quotations->quotation_count, 3, '0', STR_PAD_LEFT) ?></p>
									<span class="d-block mb-3 text-white">QUOTATIONS ISSUED</span>
									<a href="<?= site_url('quotation/list') ?>"><span class="badge bg-white text-black border-0">View list</span></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-6 col-sm-6">
						<div class="card">
							<div class="card-body depostit-card">
								<div class="depostit-card-media d-flex justify-content-between style-1">
									<div>
										<h6>Unpaid Invoices</h6>
										<h3><?= str_pad($unpaid_invoices, 2, '0', STR_PAD_LEFT) ?></h3>
									</div>
									<div class="icon-box bg-secondary">
										<span class="fa-solid fa-globe"></span>
									</div>
								</div>
								<div class="progress-box mt-0">
									<div class="d-flex justify-content-between">
										<p class="mb-0">Unpaid Invoices</p>
										<p class="mb-0"><?=$unpaid_invoices?>/<?=$invoices->invoice_count?></p>
									</div>
									<div class="progress">
										<div class="progress-bar bg-secondary" style="width:50%; height:5px; border-radius:4px;" role="progressbar"></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-6 col-sm-6">
						<div class="card">
							<div class="card-body depostit-card">
								<div class="depostit-card-media d-flex justify-content-between style-1">
									<div>
										<h6>Number of Products</h6>
										<h3><?= str_pad($all_products, 2, '0', STR_PAD_LEFT) ?></h3>
									</div>
									<div class="icon-box bg-primary">
										<span class="fa-solid fa-sliders"></span>
									</div>
								</div>
								<div class="progress-box mt-0">
									<div class="d-flex justify-content-between">
										<p class="mb-0">Active products</p>
										<p class="mb-0"><?=$active_products?>/<?=$all_products?></p>
									</div>
									<div class="progress">
										<div class="progress-bar bg-secondary" style="width:50%; height:5px; border-radius:4px;" role="progressbar"></div>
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
							<?php if($profile_percentage != 100):?>
							<p>Ensure your profile is complete</p>
							<?php endif;?>
							<a href="<?=site_url('users/profile')?>" class="btn btn-secondary text-black">View Profile</a>
						</div>
					</div>
				</div>
			</div>

			<div class="col-xl-3 col-sm-6">
				<div class="card bg-success rainbow-box" style="background-image: url(<?= base_url('assets/images/rainbow.gif') ?>);background-size: cover;background-blend-mode: luminosity;">
					<div class="card-header border-0">
						<svg width="43" height="40" viewBox="0 0 43 40" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M41.605 3.94728L34.9548 0.107383C34.7065 -0.0357944 34.4007 -0.0357944 34.1525 0.107383C26.172 4.71641 16.338 4.71713 8.35679 0.108821L8.35391 0.107383C8.10569 -0.0357944 7.7999 -0.0357944 7.55168 0.107383L0.901472 3.94656C0.65325 4.08974 0.5 4.35451 0.5 4.64159V12.3207C0.5 12.6077 0.65325 12.8725 0.901472 13.0157C8.88345 17.6225 13.8004 26.1384 13.8004 35.355V35.3579C13.8004 35.6442 13.9537 35.9097 14.2019 36.0529L20.8521 39.8928C20.9766 39.9647 21.1147 40 21.2536 40C21.3924 40 21.5306 39.964 21.655 39.8928L28.3053 36.0529C28.5535 35.9097 28.7067 35.645 28.7067 35.3579C28.706 26.1413 33.623 17.6247 41.605 13.0164L41.6064 13.0157C41.8546 12.8725 42.0079 12.6077 42.0079 12.3207V4.6423C42.0057 4.35523 41.8532 4.09046 41.605 3.94728ZM40.4013 11.858L20.8514 23.1453C20.6032 23.2885 20.4499 23.5533 20.4499 23.8403V29.8891C19.8168 30.2013 19.3923 30.8712 19.439 31.6345C19.4944 32.5325 20.2139 33.2627 21.1118 33.3304C22.1788 33.4109 23.0696 32.5684 23.0696 31.5187C23.0696 30.8035 22.6559 30.1848 22.0551 29.8883C22.0551 26.4319 23.8991 23.2381 26.8922 21.5099L27.0994 21.3905L27.1001 34.8952L21.2521 38.2718L15.4042 34.8952V12.3214C15.4042 12.035 15.2509 11.7695 15.0027 11.6264L9.76338 8.60163C9.76626 8.56206 9.7677 8.52249 9.7677 8.4822C9.7677 7.45549 8.91583 6.62736 7.88049 6.66694C6.93868 6.70291 6.17171 7.46988 6.13573 8.41169C6.09616 9.44703 6.92429 10.2996 7.951 10.2996C8.32513 10.2996 8.67264 10.1867 8.96115 9.99312C11.9542 11.7213 13.7983 14.9151 13.7983 18.3715V18.6097L2.10229 11.8587V5.10637L7.95028 1.72982L27.5002 13.0171C27.7484 13.1603 28.0542 13.1603 28.3024 13.0171L33.541 9.9924C33.8324 10.1881 34.1842 10.3011 34.5619 10.2989C35.5526 10.2931 36.3664 9.47581 36.3678 8.48508C36.3693 7.47996 35.5555 6.66549 34.5511 6.66549C33.5474 6.66549 32.7344 7.47923 32.7344 8.4822C32.7344 8.52249 32.7359 8.56206 32.7387 8.60163C29.745 10.3298 26.0569 10.3298 23.0631 8.60163L22.8573 8.48292L34.5511 1.72982L40.3991 5.10637V11.858H40.4013Z" fill="white" />
						</svg>
					</div>
					<div class="card-body pt-0">
						<div class="finance">
							<h4>Your Finances, safe and Secure</h4>
							<p>
								It is evident that MyInvoice ensures your business is running smoothly with easy finance visibility and management.
							</p>
						</div>
						<div class="d-flex pt-3">
							<div class="avatar-list avatar-list-stacked">
								<img src="<?= base_url() ?>assets/images/contacts/pic555.jpg" class="avatar rounded-circle" alt="">
								<img src="<?= base_url() ?>assets/images/contacts/pic666.jpg" class="avatar rounded-circle" alt="">
								<img src="<?= base_url() ?>assets/images/contacts/pic777.jpg" class="avatar rounded-circle" alt="">
							</div>
							<div class="ratting-data">
								<h4>2k+</h4>
								<span>Happy Clients</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			
		</div>
		<div class="row">

			<div class="col-xl-8">
				<div class="card">
					<div class="card-body p-0">
						<div class="table-responsive active-projects">
							<div class="tbl-caption">
								<h4 class="heading mb-0">Best Seller</h4>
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
												<a href="<?= site_url('invoice/profile/' . $this->CI->encryptStringArray($bs->order_id)) ?>"><?= $bs->bill_no ?> <i class="fa fa-external-link"></i></a>
											</td>
											<td>KES <?= number_format($bs->sub_total, 2) ?></td>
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
					</div>
				</div>
			</div>

			<div class="col-xl-4">
				<div class="card">
					<div class="card-header border-0">
						<h4 class="heading mb-0">New Products & Services</h4>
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
									$items = $this->db->select('a.item_name, a.barcode, a.time_stamp, a.selling_price')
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
													<img src="<?= base_url() ?>assets/images/contacts/d14.jpg" class="avatar avatar-sm" alt="<?= $it->item_name ?>">
													<div>
														<h6><a href="javascript:void(0)"><?= $it->item_name ?></a></h6>
														<span><?= date('d M Y', strtotime($it->time_stamp)) ?></span>
													</div>
												</div>
											</td>
											<td>KES <?= number_format($it->selling_price, 2) ?></td>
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

		<div class="row">
			<div class="col-xl-8">
				<div class="card">
					<div class="card-header border-0">
						<h4 class="heading mb-0">Top Selling Products & Services</h4>
					</div>
					<div class="card-body p-0">
						<div class="table-responsive active-projects">
							<table id="projects-tbl2" class="table">
								<thead>
									<tr>
										<th>PRODUCTS NAME</th>
										<th>PRODUCT CODE</th>
										<th>SOLD</th>
										<th>REVENUE</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$sold_items = $this->db->select('a.unit_price, SUM(a.qty) as qty, SUM(total_amount) as total_amount, b.item_name, b.barcode, b.time_stamp as registration_date, c.unit_name')
										->from('order_items as a')
										->join('items as b', 'a.item_id = b.item_id')
										->join('units as c', 'b.unit_id = c.unit_id', 'left')
										->where("a.org_id = '$_SESSION[orgid]' AND a.transaction_type_id = 11")
										->group_by('a.item_id')
										->limit(5)
										->get()->result();

									foreach ($sold_items as $it) {
									?>
										<tr>
											<td>
												<div class="products">
													<img src="<?= base_url() ?>assets/images/contacts/d1.jpg" class="avatar avatar-sm" alt="<?= $it->item_name ?>">
													<div>
														<h6><a href="javascript:void(0)"><?= $it->item_name ?></a></h6>
														<span><?= date('d M Y', strtotime($it->registration_date)) ?></span>
													</div>
												</div>
											</td>
											<td><?= $it->barcode ?></td>
											<td><?= $it->qty ?></td>
											<td>KES <?= number_format($it->total_amount) ?></td>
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
												<span>KES <?= number_format($pay->payment_amount) ?></span>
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