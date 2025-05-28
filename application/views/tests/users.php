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
	</style>
</head>

<body>

	<h2>HTML Table</h2>

	<table>
		<tr>
			<th>Full Name</th>
			<th>Email</th>
			<th>Phone</th>
		</tr>
		<?php foreach ($users as $usr): ?>
			<tr>
				<td><?= $usr->firstname.' '.$usr->secondname ?></td>
				<td><?= $usr->email ?></td>
				<td><?= $usr->phone ?></td>
			</tr>
		<?php endforeach; ?>
	</table>

</body>

</html>