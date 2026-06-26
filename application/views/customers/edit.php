<h1 class="h3 mb-3">Edit Pelanggan</h1>

<div class="card">
	<div class="card-body">
		<?= form_open('customers/update/'.$customer->id) ?>
			<div class="mb-3">
				<label class="form-label">Nama Pelanggan</label>
				<input class="form-control" type="text" name="name" value="<?= set_value('name', $customer->name) ?>" required>
				<?= form_error('name', '<small class="text-danger">', '</small>') ?>
			</div>
			<div class="mb-3">
				<label class="form-label">Alamat</label>
				<textarea class="form-control" name="address" rows="3"><?= set_value('address', $customer->address) ?></textarea>
			</div>
			<div class="mb-3">
				<label class="form-label">No. Telepon</label>
				<input class="form-control" type="text" name="phone" value="<?= set_value('phone', $customer->phone) ?>" required>
				<?= form_error('phone', '<small class="text-danger">', '</small>') ?>
			</div>
			<button type="submit" class="btn btn-primary">Update</button>
			<a href="<?= site_url('customers') ?>" class="btn btn-secondary">Kembali</a>
		<?= form_close() ?>
	</div>
</div>
