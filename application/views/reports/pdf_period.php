<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Laporan Per Periode</title>
	<style>
		body { font-family: Arial, sans-serif; font-size: 12px; }
		table { width: 100%; border-collapse: collapse; margin-top: 10px; }
		th, td { border: 1px solid #000; padding: 6px; text-align: left; }
		th { background: #f0f0f0; }
		h2 { text-align: center; margin-bottom: 5px; }
		.text-end { text-align: right; }
	</style>
</head>
<body>
	<h2>Laporan Penjualan Per Periode</h2>
	<p style="text-align:center;">PT Maju Jaya</p>
	<table>
		<thead>
			<tr>
				<th>No</th>
				<th>Tanggal</th>
				<th>Total Order</th>
				<th>Total Revenue</th>
			</tr>
		</thead>
		<tbody>
			<?php $no=1; foreach ($reports as $r): ?>
			<tr>
				<td><?= $no++ ?></td>
				<td><?= date('d/m/Y', strtotime($r->date)) ?></td>
				<td><?= $r->total_orders ?></td>
				<td class="text-end">Rp <?= number_format($r->total_revenue, 0, ',', '.') ?></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</body>
</html>
