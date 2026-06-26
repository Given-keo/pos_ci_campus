<h1 class="h3 mb-3">Laporan Penjualan</h1>

<div class="row">
	<div class="col-md-4">
		<div class="card">
			<div class="card-body text-center">
				<i class="align-middle mb-3" data-feather="users" style="width:48px;height:48px;"></i>
				<h5 class="card-title">Per Sales</h5>
				<p class="card-text">Laporan penjualan berdasarkan sales person</p>
				<a href="<?= site_url('reports/sales') ?>" class="btn btn-primary">Lihat Laporan</a>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card">
			<div class="card-body text-center">
				<i class="align-middle mb-3" data-feather="box" style="width:48px;height:48px;"></i>
				<h5 class="card-title">Per Produk</h5>
				<p class="card-text">Laporan penjualan berdasarkan produk</p>
				<a href="<?= site_url('reports/products') ?>" class="btn btn-primary">Lihat Laporan</a>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card">
			<div class="card-body text-center">
				<i class="align-middle mb-3" data-feather="calendar" style="width:48px;height:48px;"></i>
				<h5 class="card-title">Per Periode</h5>
				<p class="card-text">Laporan penjualan berdasarkan periode waktu</p>
				<a href="<?= site_url('reports/period') ?>" class="btn btn-primary">Lihat Laporan</a>
			</div>
		</div>
	</div>
</div>
