<!DOCTYPE html>
<html>

<head>
	<style>
		table {
			font-family: arial, sans-serif;
			border-collapse: collapse;
			width: 100%;
		}

		td,
		th {
			border: 1px solid #dddddd;
			text-align: left;
			padding: 8px;
		}

		tr:nth-child(even) {
			background-color: #dddddd;
		}
		
		.alert {
			padding: 15px;
			margin-bottom: 20px;
			border: 1px solid transparent;
			border-radius: 4px;
		}
		
		.alert-success {
			color: #3c763d;
			background-color: #dff0d8;
			border-color: #d6e9c6;
		}
		
		.alert-danger {
			color: #a94442;
			background-color: #f2dede;
			border-color: #ebccd1;
		}
		
		.btn {
			padding: 6px 12px;
			margin-bottom: 0;
			font-size: 14px;
			font-weight: 400;
			line-height: 1.42857143;
			text-align: center;
			white-space: nowrap;
			vertical-align: middle;
			cursor: pointer;
			border: 1px solid transparent;
			border-radius: 4px;
			text-decoration: none;
		}
		
		.btn-danger {
			color: #fff;
			background-color: #d9534f;
			border-color: #d43f3a;
		}

		.btn-primary {
			color: #fff;
			background-color: #337ab7;
			border-color: #2e6da4;
		}

		.nav-links {
			margin: 20px 0;
			padding: 10px;
			background-color: #f8f9fa;
			border-radius: 4px;
		}

		.nav-links a {
			margin-right: 10px;
		}
	</style>
</head>

<body>

	<?php if($this->session->flashdata('success')): ?>
		<div class="alert alert-success">
			<?php echo $this->session->flashdata('success'); ?>
		</div>
	<?php endif; ?>
	
	<?php if($this->session->flashdata('error')): ?>
		<div class="alert alert-danger">
			<?php echo $this->session->flashdata('error'); ?>
		</div>
	<?php endif; ?>

	<?php if(!empty($users)): ?>
	<h2>USERS</h2>
	<table>
		<tr>
			<th>First Name</th>
			<th>Second Name</th>
			<th>Phone</th>
			<th>Email</th>
		</tr>
		<?php foreach ($users as $user): ?>
			<tr>
				<td><?= $user->firstname?></td>
				<td><?= $user->secondname ?></td>
				<td><?= $user->phone ?></td>
				<td><?= $user->email ?></td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php endif; ?>

	<?php if(!empty($clients)): ?>
	<h2>CLIENTS</h2>
	<table>
		<tr>
			<th>Company</th>
			<th>Contact</th>
			<th>Phone</th>
			<th>Email</th>
			<th>Client ID</th>
			<th>Actions</th>
		</tr>
		<?php foreach ($clients as $client): ?>
			<tr>
				<td><?= $client->company_name?></td>
				<td><?= $client->contact_person_name ?></td>
				<td><?= $client->contact_person_phone ?></td>
				<td><?= $client->contact_person_email ?></td>
				<td><?= $client->client_id ?></td>
				<td>
					<a href="<?= site_url('py/James_tests/delete_clients/'.$client->client_id) ?>" 
					   class="btn btn-danger" 
					   onclick="return confirm('Are you sure you want to delete this client?')">
						Delete
					</a>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php endif; ?>

	<?php if(!empty($companies)): ?>
	<h2>COMPANY</h2>
	<table>
		<tr>
			<th>Company</th>
			<th>Phone</th>
			<th>Email</th>
			<th>Subscription Fee</th>
		</tr>
		<?php foreach ($companies as $company): ?>
			<tr>
				<td><?= $company->company_name?></td>
				<td><?= $company->phone ?></td>
				<td><?= $company->email ?></td>
				<td><?= $company->subscription_fee ?></td>
			</tr>
		<?php endforeach; ?>
	</table>
	<?php endif; ?>

</body>

</html>