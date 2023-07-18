<?php
$CI = &get_instance();

$user = $this->db->where('entity_id', $_SESSION['userid'])->get('entitys')->row();
$subscriptions = $this->db->where('org_id', $_SESSION['orgid'])->get('subscriptions')->result();
$successful_subscriptions = $this->db->select("SUM(amount) as total_amount, COUNT(id) as total_number")->from('subscriptions')->where('org_id', $_SESSION['orgid'])->group_by('org_id')->get()->row();
// $latest_subscriptions = $this->db->select('*')->from('subscriptions')->where('org_id', $_SESSION['orgid'])->where('status IN (1,2) AND paid = 1')->order_by('id desc')->limit(1)->get()->row();
$latest_subscriptions = $this->db->select('*')->from('subscriptions')->where('org_id', $_SESSION['orgid'])->where('paid = 1')->order_by('id desc')->limit(1)->get()->row();
if ($latest_subscriptions) {
	$data_countdown = date('Y-m-d H:i:s', strtotime($latest_subscriptions->expiry));
	$latest_subscriptions_amount = $latest_subscriptions->amount;
} else {
	$data_countdown = date('Y-m-d H:i:s');
	$latest_subscriptions_amount = 0;
}

$subscription_fee = $this->db->where('id', 1)->get('company')->row('subscription_fee');
?>

<style>
	.crm-cart {
		height: 170px !important;
	}
</style>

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
			<div class="col-xl-9">
				<div class="row">
					<div class="col-xl-4 col-sm-6">
						<div class="card crm-cart bg-secondary border-0">
							<div class="card-header border-0 pb-0">
								<span class="text-white fs-16">Up to <?=str_pad($successful_subscriptions->total_number, 2, '0', STR_PAD_LEFT)?> successfull subscriptions</span>
								<div class="icon-box bg-white">
								<i class="las la-money-bill-alt"></i>
								</div>
							</div>
							<div class="card-body">
								<div class="crm-cart-data">
									<p class="text-white">KES <?= str_pad($successful_subscriptions->total_amount, 3, '0', STR_PAD_LEFT) ?></p>
									<span class="d-block mb-3 text-white">PAID AMOUNT <br /> Running until <?= date('d M Y H:i:s', strtotime($data_countdown)) ?></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-sm-6">
						<div class="card crm-cart bg-primary border-0">
							<div class="card-header border-0 pb-0">
								<span class="text-white fs-16">Choose a subscription plan</span>
								<div class="icon-box bg-white">
									<i class="las la-coins"></i>
								</div>
							</div>
							<div class="card-body">
								<div class="crm-cart-data">
									<span class="d-block mb-3 text-white">You can pay your next subscription now</span>
								</div>
								<a href="#" data-bs-toggle="modal" data-bs-target="#payNow"><span class="badge bg-white text-black border-0">PAY NOW</span></a>
							</div>
						</div>
					</div>
					<div class="col-xl-4 col-sm-6">
						<div class="card crm-cart bg-dark border-0">
							<div class="card-header border-0 pb-0">
								<span class="text-white fs-16">Your subscription countdown </span>
								<div class="icon-box bg-white">
									<i class="las la-history"></i>
								</div>
							</div>
							<div class="card-body">
								<div class="crm-cart-data">
								<span class="d-block mb-3 text-white">Your subscription end in </span>
									<h3 class="d-block mb-3 text-white" data-countdown="<?= $data_countdown ?>"></h3>
								</div>
							</div>
						</div>
					</div>

					<div class="col-xl-12">
						<div class="card">
							<div class="card-body p-0">
								<div class="table-responsive active-projects">
									<div class="tbl-caption">
										<h4 class="heading mb-0">Subscriptions</h4>
									</div>
									<table id="projects-tbl" class="table">
										<thead>
											<tr>
												<th>No.</th>
												<th>AMOUNT</th>
												<th>EXPIRY DATE</th>
												<th>REFERENCE</th>
												<th>STATUS</th>
												<th>TIMESTAMP</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$x = 0;
											foreach ($subscriptions as $dt) {
											?>
												<tr>
													<td><?= ++$x ?>.</td>
													<td><?= number_format($dt->amount, 2) ?></td>
													<td><?= date('d-m-Y H:i:s', strtotime($dt->expiry)) ?></td>
													<td><?= $dt->reference ?></td>
													<td>
														<?php
														if ($dt->paid == 1) {
															echo '<span class="badge badge-sm badge-success">Paid</span>';
														} else {
															echo '<span class="badge badge-sm badge-danger">Not Paid</span>';
														}
														?>
													</td>
													<td><?= $dt->time_stamp ?></td>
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

			<div class="col-xl-3 col-sm-6">
				<div class="card">
					<div class="card-body">
						<h4>Add Preferred Payment method</h4>
						<p>You will be using the added payment method to pay & renew your subscriptions.</p>
						<ul class="list-group list-group-flush">
							<li class="list-group-item d-flex px-0 justify-content-between">
								<strong>Default payment mode</strong>
								<span class="mb-0"><?= $user->default_payment_mode ?></span>
							</li>
							<hr />
							<li class="list-group-item d-flex px-0 justify-content-between">
								<strong>Phone</strong>
								<span class="mb-0"><?= $user->payment_phone ?></span>
							</li>
							<hr />
							<li class="list-group-item d-flex px-0 justify-content-between">
								<strong>Card number</strong>
								<span class="mb-0"><?= $user->card_number ?></span>
							</li>
							<li class="list-group-item d-flex px-0 justify-content-between">
								<strong>Card expiry(MM/YY)</strong>
								<span class="mb-0"><?= $user->card_expiry ?></span>
							</li>
							<li class="list-group-item d-flex px-0 justify-content-between">
								<strong>CVV</strong>
								<span class="mb-0"><?= $user->card_cvv ?></span>
							</li>
						</ul>
						<button type="button" data-bs-toggle="modal" data-bs-target="#addPaymentmode" class="btn btn-block btn-secondary text-black mt-3">Add payment method</button>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>


<div class="modal fade" id="addPaymentmode">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Update payment mode</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<form class="form" action="<?= site_url('billing/update_payment_mode') ?>" method="post">
					<div class="row">
						<div class="col-md-12">
							<br />
							<h4>MPesa payment option</h4>
						</div>
						<div class="col-md-12">
							<label>Phone number <small><i>(DO NOT USE +254 or 254)</i></small></label>
							<input type="text" maxlength="10" minlength="9" class="form-control" placeholder="enter phone number" name="phone_number" value="<?= $user->payment_phone; ?>">
						</div>
						<div class="col-md-12">
							<br />
							<h4>Card payment option</h4>
							<p><i class="las la-info-circle"></i> Option still disabled and coming soon!</p>
						</div>
						<div class="col-md-12">
							<label>Card number </label>
							<input type="number" maxlength="16" minlength="16" class="form-control" placeholder="enter card number" name="card_number" value="<?= $user->card_number; ?>">
						</div>
						<div class="col-md-6">
							<label>Expiry </label>
							<input type="text" maxlength="5" minlength="5" class="form-control" placeholder="DD/YY" name="card_expiry" value="<?= $user->card_expiry; ?>">
						</div>
						<div class="col-md-6">
							<label>Card Verification Value </label>
							<input type="number" max="999" class="form-control" placeholder="CVV" name="card_cvv" value="<?= $user->card_cvv; ?>">
						</div>
						<div class="col-md-12">
							<hr>
							<label>Choose default payment mode </label>
							<br />
							<label><input type="radio" name="default_paymentmode" value="Card" disabled required <?= ($user->default_payment_mode == 'Card') ? 'checked' : '' ?> /> Card</label>
							<br />
							<label><input type="radio" name="default_paymentmode" value="MPesa" required <?= ($user->default_payment_mode == 'MPesa') ? 'checked' : '' ?> /> MPesa</label>
						</div>
						<div class="col-md-12">
							<br />
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary float-end">Save</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade in" id="payNow">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Update payment mode</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<form class="form" id="pay_sasa" method="post">
					<div class="row">
						<div class="col-md-12">
							<h4>Pick a plan</h4>
						</div>
						<div class="col-md-12">
							<div class="card">
								<div id="DZ_W_Todo4" class="widget-media dz-scroll my-4 px-4">
									<ul class="timeline">
										<li>
											<label style="width:100%">
												<div class="timeline-panel" style="border: 1px solid #b9deea;">
													<div class="form-check custom-checkbox checkbox-success check-lg me-3">
														<input type="radio" name="plan" value="30" class="form-check-input" id="customCheckBox1" required="">
													</div>
													<div class="media-body">
														<h5 class="mb-0">30 day plan</h5>
														<small class="">@ KES <?= number_format($subscription_fee) ?></small>
													</div>
												</div>
											</label>
										</li>
										<li>
											<label style="width:100%">
												<div class="timeline-panel mt-2" style="border: 1px solid #f02727a1;">
													<div class="form-check custom-checkbox checkbox-warning check-lg me-3">
														<input type="radio" name="plan" value="60" class="form-check-input" id="customCheckBox2" required="">
													</div>
													<div class="media-body">
														<h5 class="mb-0">60 day plan</h5>
														<small class="">@ KES <?= number_format($subscription_fee * 2) ?></small>
													</div>
												</div>
											</label>
										</li>
										<li>
											<label style="width:100%">
												<div class="timeline-panel mt-2 pb-3" style="border: 1px solid #32c5cc;">
													<div class="form-check custom-checkbox checkbox-info check-lg me-3">
														<input type="radio" name="plan" value="90" class="form-check-input" id="customCheckBox4" required="">
													</div>
													<div class="media-body">
														<h5 class="mb-0">90 day plan</h5>
														<small class="">@ KES <?= number_format($subscription_fee * 3) ?></small>
													</div>
												</div>
											</label>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="col-md-12">
							<h4>Payment method</h4>
							<?php if ($user->default_payment_mode == 'MPesa') : ?>
								<?php
								$is_payment_mode_set = true;
								if ($user->payment_phone != '' && $user->payment_phone != null) {
									echo 'Chosen payment mode: ' . $user->default_payment_mode . '<br/>';
									echo 'Phone: ' . $user->payment_phone;
								} else {
									echo '<span class="text-danger">Phone number not set!</span>';
									$is_payment_mode_set = false;
								}
								?>
							<?php else : ?>
								<?php
								if ($user->payment_phone != '' && $user->payment_phone != null) {
									echo 'Chosen payment mode: ' . $user->default_payment_mode . '<br/>';
									echo 'Card number: ' . $user->card_number . '<br/>';
									echo 'Expiry: ' . $user->card_expiry . '<br/>';
									echo 'CVV: ' . $user->card_cvv;
								} else {
									echo '<span class="text-danger">Card details not set!</span>';
									$is_payment_mode_set = false;
								}
								?>
							<?php endif; ?>
						</div>
						<div class="col-md-12">
							<br />
							<button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
							<?php if ($is_payment_mode_set) : ?>
								<button type="submit" id="submit_btn" class="btn btn-primary float-end">Pay</button>
							<?php else : ?>
								<b><a href="#" class="float-end text-danger" data-bs-toggle="modal" data-bs-target="#addPaymentmode" >Set your subscription-payment method first <i class="fa fa-external-link"></i></a></b>
							<?php endif; ?>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>