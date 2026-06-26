<div class="text-center mt-4">
	<h1 class="h2">Sales Order System</h1>
	<p class="lead">Silakan login untuk melanjutkan</p>
</div>

<div class="card">
	<div class="card-body">
		<div class="m-sm-4">
			<?= form_open('login') ?>
				<div class="mb-3">
					<label class="form-label">Username</label>
					<input class="form-control form-control-lg" type="text" name="username" placeholder="Masukkan username" required autofocus />
				</div>
				<div class="mb-3">
					<label class="form-label">Password</label>
					<input class="form-control form-control-lg" type="password" name="password" placeholder="Masukkan password" required />
				</div>
				<div class="text-center mt-3">
					<button type="submit" class="btn btn-lg btn-primary">Login</button>
				</div>
			<?= form_close() ?>
		</div>
	</div>
</div>
