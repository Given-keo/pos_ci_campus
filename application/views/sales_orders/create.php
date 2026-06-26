<h1 class="h3 mb-3">Buat Sales Order</h1>

<div class="card">
	<div class="card-body">
		<?= form_open('sales_orders/store') ?>
			<div class="row mb-3">
				<div class="col-md-6">
					<label class="form-label">No. Order</label>
					<input class="form-control" type="text" value="<?= $order_number ?>" readonly>
				</div>
				<div class="col-md-6">
					<label class="form-label">Tanggal Order</label>
					<input class="form-control" type="date" name="order_date" value="<?= date('Y-m-d') ?>" required>
				</div>
			</div>
			<div class="mb-3">
				<label class="form-label">Pelanggan</label>
				<select class="form-control" name="customer_id" required>
					<option value="">-- Pilih Pelanggan --</option>
					<?php foreach ($customers as $c): ?>
					<option value="<?= $c->id ?>" <?= set_select('customer_id', $c->id) ?>><?= $c->name ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="mb-3">
				<label class="form-label">Catatan</label>
				<textarea class="form-control" name="notes" rows="2"><?= set_value('notes') ?></textarea>
			</div>

			<hr>
			<h5>Item Produk</h5>

			<div id="product-rows">
				<div class="row mb-2 product-row">
					<div class="col-md-5">
						<select class="form-control product-select" name="product_id[]" required>
							<option value="">-- Pilih Produk --</option>
							<?php foreach ($products as $p): ?>
							<option value="<?= $p->id ?>" data-price="<?= $p->price ?>" data-stock="<?= $p->stock ?>">
								<?= $p->code ?> - <?= $p->name ?> (Rp <?= number_format($p->price, 0, ',', '.') ?>, Stok: <?= $p->stock ?>)
							</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-3">
						<input class="form-control qty-input" type="number" name="quantity[]" min="1" placeholder="Jumlah" required>
					</div>
					<div class="col-md-3">
						<input class="form-control subtotal-input" type="text" readonly placeholder="Subtotal">
					</div>
					<div class="col-md-1">
						<button type="button" class="btn btn-danger btn-remove-row" style="display:none;">&times;</button>
					</div>
				</div>
			</div>

			<button type="button" class="btn btn-sm btn-success mb-3" id="add-row"><i class="align-middle" data-feather="plus"></i> Tambah Produk</button>

			<div class="row mb-3">
				<div class="col-md-6 offset-md-6">
					<div class="input-group">
						<span class="input-group-text">Total</span>
						<input class="form-control text-end fw-bold" type="text" id="grand-total" value="Rp 0" readonly>
					</div>
				</div>
			</div>

			<button type="submit" class="btn btn-primary">Simpan Order</button>
			<a href="<?= site_url('sales_orders') ?>" class="btn btn-secondary">Kembali</a>
		<?= form_close() ?>
	</div>
</div>

<?php $page_scripts = '
<script>
document.addEventListener("DOMContentLoaded", function() {
	var rowIndex = 1;

	document.getElementById("add-row").addEventListener("click", function() {
		var rows = document.getElementById("product-rows");
		var firstRow = rows.querySelector(".product-row");
		var clone = firstRow.cloneNode(true);
		clone.querySelector(".product-select").value = "";
		clone.querySelector(".qty-input").value = "";
		clone.querySelector(".subtotal-input").value = "";
		var btn = clone.querySelector(".btn-remove-row");
		btn.style.display = "inline-block";
		btn.addEventListener("click", function() { clone.remove(); calcTotal(); });
		clone.querySelector(".product-select").addEventListener("change", calcSubtotal);
		clone.querySelector(".qty-input").addEventListener("input", calcSubtotal);
		rows.appendChild(clone);
		feather.replace();
	});

	document.querySelectorAll(".product-select").forEach(function(el) {
		el.addEventListener("change", calcSubtotal);
	});
	document.querySelectorAll(".qty-input").forEach(function(el) {
		el.addEventListener("input", calcSubtotal);
	});

	function calcSubtotal(e) {
		var row = e.target.closest(".product-row");
		var price = parseFloat(row.querySelector(".product-select option:checked").dataset.price || 0);
		var qty = parseInt(row.querySelector(".qty-input").value) || 0;
		row.querySelector(".subtotal-input").value = "Rp " + (price * qty).toLocaleString("id-ID");
		calcTotal();
	}

	function calcTotal() {
		var total = 0;
		document.querySelectorAll(".subtotal-input").forEach(function(el) {
			var val = el.value.replace(/[^0-9]/g, "");
			total += parseInt(val) || 0;
		});
		document.getElementById("grand-total").value = "Rp " + total.toLocaleString("id-ID");
	}
});
</script>
';
?>

<?php $this->load->vars(['page_scripts' => $page_scripts]); ?>
