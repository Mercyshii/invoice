<!DOCTYPE html>
<html>

<head>
	<style>
		body {
			margin: 0;
			padding: 0;
			min-height: 100vh;
			background-color: #f5f5f5;
		}

		.container {
			width: 95%;
			margin: 20px auto;
			font-family: arial, sans-serif;
			position: relative;
		}

		.accordion-section {
			margin-bottom: 10px;
			border: 1px solid #ddd;
			border-radius: 4px;
			overflow: hidden;
			background: white;
			box-shadow: 0 2px 4px rgba(0,0,0,0.1);
			position: relative;
			z-index: 1;
		}

		.accordion-header {
			background-color: #f8f9fa;
			padding: 15px 20px;
			display: flex;
			justify-content: space-between;
			align-items: center;
			border-bottom: 1px solid #ddd;
		}

		.accordion-header h2 {
			margin: 0;
			font-size: 18px;
			color: #333;
		}

		.accordion-content {
			padding: 20px;
			background: white;
			position: relative;
		}

		.header-content {
			display: flex;
			align-items: center;
			justify-content: space-between;
			width: 100%;
		}

		.header-title {
			display: flex;
			align-items: center;
		}

		/* Blur effect when accordion is open */
		.blur-background {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			backdrop-filter: blur(5px);
			background-color: rgba(255, 255, 255, 0.5);
			z-index: 0;
			display: none;
			transition: all 0.3s ease;
		}

		.blur-background.active {
			display: block;
		}

		.accordion-section.active {
			z-index: 2;
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
		}

		table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 10px;
		}

		td, th {
			border: 1px solid #dddddd;
			text-align: left;
			padding: 12px;
		}

		tr:nth-child(even) {
			background-color: #f9f9f9;
		}

		.btn {
			padding: 8px 15px;
			border: none;
			border-radius: 4px;
			cursor: pointer;
			text-decoration: none;
			display: inline-block;
		}

		.btn-primary {
			background-color: #337ab7;
			color: white;
		}

		.btn-danger {
			background-color: #d9534f;
			color: white;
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

		.accordion-icon {
			font-size: 20px;
			transition: transform 0.3s ease;
		}

		.accordion-header.active .accordion-icon {
			transform: rotate(180deg);
		}

		/* Modal styles */
		.modal {
			display: none;
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background-color: rgba(0, 0, 0, 0.2);
			backdrop-filter: blur(5px);
			z-index: 1000;
		}

		.modal-content {
			position: relative;
			background-color: #fff;
			margin: 50px auto;
			padding: 20px;
			width: 80%;
			max-width: 600px;
			border-radius: 8px;
			box-shadow: 0 4px 12px rgba(0,0,0,0.15);
			animation: modalSlideIn 0.3s ease;
		}

		@keyframes modalSlideIn {
			from {
				transform: translateY(-20px);
				opacity: 0;
			}
			to {
				transform: translateY(0);
				opacity: 1;
			}
		}

		.close-modal {
			position: absolute;
			right: 20px;
			top: 15px;
			font-size: 24px;
			cursor: pointer;
			color: #666;
			transition: color 0.3s ease;
		}

		.close-modal:hover {
			color: #333;
		}

		.form-group {
			margin-bottom: 15px;
		}

		label {
			display: block;
			margin-bottom: 5px;
			font-weight: bold;
		}

		input[type="text"],
		input[type="email"],
		input[type="tel"] {
			width: 100%;
			padding: 8px;
			margin-bottom: 10px;
			border: 1px solid #ddd;
			border-radius: 4px;
		}
	</style>
</head>

<body>
	<div class="blur-background"></div>
	<div class="container">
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

		<?php if(!empty($clients)): ?>
		<div class="accordion-section">
			<div class="accordion-header">
				<div class="header-content">
					<div class="header-title">
						<h2>CLIENTS</h2>
					</div>
					<button onclick="openModal('add_client')" class="btn btn-primary">
						<span style="font-size: 16px;">+</span> Add Client
					</button>
				</div>
			</div>
			<div class="accordion-content">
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
								<button class="btn btn-primary" onclick="openModal('edit_client', {
									client_id: '<?= $client->client_id ?>',
									company_name: '<?= htmlspecialchars($client->company_name) ?>',
									contact_person_name: '<?= htmlspecialchars($client->contact_person_name) ?>',
									contact_person_phone: '<?= htmlspecialchars($client->contact_person_phone) ?>',
									contact_person_email: '<?= htmlspecialchars($client->contact_person_email) ?>'
								})">
									Edit
								</button>
								<button class="btn btn-danger" onclick="confirmDelete(<?= $client->client_id ?>)">Delete</button>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			</div>
		</div>
		<?php endif; ?>
	</div>

	<!-- Modal Container -->
	<div id="modalContainer" class="modal"></div>

	<script>
		// Check for flash messages on page load
		document.addEventListener('DOMContentLoaded', function() {
			<?php if($this->session->flashdata('success')): ?>
				Swal.fire({
					title: 'Success!',
					text: '<?= $this->session->flashdata('success') ?>',
					icon: 'success',
					timer: 2000,
					showConfirmButton: false
				});
			<?php endif; ?>

			<?php if($this->session->flashdata('error')): ?>
				Swal.fire({
					title: 'Error!',
					text: '<?= $this->session->flashdata('error') ?>',
					icon: 'error'
				});
			<?php endif; ?>
		});

		// Modal functionality
		function openModal(modalType, data = {}) {
			const modalContainer = document.getElementById('modalContainer');
			
			// Show modal container with loading state
			modalContainer.style.display = 'block';
			document.body.style.overflow = 'hidden';

			// Fetch modal content via AJAX
			$.ajax({
				url: '<?= site_url('modal/get_modal') ?>',
				type: 'POST',
				data: {
					modal_type: modalType,
					data: data
				},
				success: function(response) {
					modalContainer.innerHTML = response;
				},
				error: function() {
					Swal.fire({
						title: 'Error!',
						text: 'Error loading modal',
						icon: 'error'
					});
					closeModal();
				}
			});
		}

		function closeModal() {
			const modalContainer = document.getElementById('modalContainer');
			modalContainer.style.display = 'none';
			modalContainer.innerHTML = '';
			document.body.style.overflow = 'auto';
		}

		// Form submission handlers
		function submitAddClient(event) {
			event.preventDefault();
			const form = event.target;
			const formData = new FormData(form);

			$.ajax({
				url: '<?= site_url('py/James_tests/save_client') ?>',
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				success: function() {
					Swal.fire({
						title: 'Done!',
						text: 'Client information added successfully',
						icon: 'success',
						timer: 2000,
						showConfirmButton: false,
						timerProgressBar: true
					}).then(() => {
						closeModal();
						location.reload(); // Refresh to show new client
					});
				},
				error: function() {
					Swal.fire({
						title: 'Error!',
						text: 'Error adding client',
						icon: 'error'
					});
				}
			});
		}

		function submitEditClient(event) {
			event.preventDefault();
			const form = event.target;
			const formData = new FormData(form);

			$.ajax({
				url: '<?= site_url('py/James_tests/update_client') ?>',
				type: 'POST',
				data: formData,
				processData: false,
				contentType: false,
				success: function(response) {
					closeModal();
					Swal.fire({
						title: 'Done!',
						text: 'Client information updated successfully',
						icon: 'success',
						timer: 1000,
						showConfirmButton: false,
						timerProgressBar: true
					}).then(() => {
						location.reload(); // Refresh to show updated client
					});
				},
				error: function() {
					Swal.fire({
						title: 'Error!',
						text: 'Error updating client',
						icon: 'error'
					});
				}
			});
		}

		// Close modal when clicking outside
		document.getElementById('modalContainer').addEventListener('click', function(event) {
			if (event.target === this) {
				closeModal();
			}
		});

		function confirmDelete(clientId) {
			Swal.fire({
				title: 'Are you sure?',
				text: "This action cannot be undone!",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Yes, delete it!'
			}).then((result) => {
				if (result.isConfirmed) {
					window.location.href = '<?= site_url('py/James_tests/delete_clients/') ?>' + clientId;
				}
				else{
					Swal.fire({
						title: 'Cancelled',
						text: 'Your client is safe :)',
						icon: 'error'
					});
				}
			});
		}
	</script>

	<!-- Include jQuery if not already included -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<!-- Include SweetAlert2 -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>