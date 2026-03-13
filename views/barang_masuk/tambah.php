<!DOCTYPE html>
<html lang="en">
<head>
	<?php $this->load->view('partials/head.php') ?>
</head>
<body id="page-top">
	<div id="wrapper">
		<?php $this->load->view('partials/sidebar.php') ?>
		<div id="content-wrapper" class="d-flex flex-column">
			<div id="content">
				<?php $this->load->view('partials/topbar.php') ?>

				<div class="container-fluid">
					<div class="clearfix mb-3">
						<div class="float-left">
							<h1 class="h3 text-gray-800"><?= $title ?></h1>
						</div>
						<div class="float-right">
							<a href="<?= site_url('barang_masuk') ?>" class="btn btn-secondary btn-sm">
								<i class="fa fa-reply"></i> Kembali
							</a>
						</div>
					</div>

					<div class="card shadow">
						<div class="card-header"><strong>Tambah Barang Masuk</strong></div>
						<div class="card-body">
							<form action="<?= site_url('barang_masuk/proses_tambah') ?>" method="post">

								<div class="form-group">
									<label>No Terima</label>
									<input type="text" name="no_terima" class="form-control" required>
								</div>

								<div class="form-group">
									<label>Tanggal Terima</label>
									<input type="date" name="tgl_terima" class="form-control" required>
								</div>

								<div class="form-group">
									<label>Jam Terima</label>
									<input type="time" name="jam_terima" class="form-control" required>
								</div>

								<div class="form-group">
									<label>Supplier</label>
									<select name="kode_supplier" class="form-control" required>
										<option value="">-- Pilih Supplier --</option>
										<?php foreach ($supplier as $row): ?>
											<option value="<?= $row->kode_supplier ?>"><?= $row->nama_supplier ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="form-group">
									<label>Petugas</label>
									<select name="kode_petugas" class="form-control" required>
										<option value="">-- Pilih petugas --</option>
										<?php foreach ($petugas as $row): ?>
											<option value="<?= $row->kode_petugas ?>"><?= $row->nama_petugas ?></option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="form-group">
									<label>Barang</label>
									<select name="kode_barang" class="form-control" required>
										<option value="">-- Pilih Barang --</option>
										<?php foreach ($barang as $row): ?>
											<option value="<?= $row->kode_barang ?>"><?= $row->nama_barang ?> (stok: <?= $row->stok ?>)</option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="form-group">
									<label>Jumlah</label>
									<input type="number" name="jumlah" min="1" class="form-control" required>
								</div>

								<button type="submit" class="btn btn-primary">
									<i class="fa fa-save"></i> Simpan
								</button>
								<a href="<?= site_url('barang_masuk') ?>" class="btn btn-secondary">
									<i class="fa fa-times"></i> Batal
								</a>
							</form>
						</div>
					</div>

				</div>
			</div>
			<?php $this->load->view('partials/footer.php') ?>
		</div>
	</div>
	<?php $this->load->view('partials/js.php') ?>
</body>
</html>
