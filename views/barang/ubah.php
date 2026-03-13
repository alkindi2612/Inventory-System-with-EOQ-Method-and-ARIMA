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
							<a href="<?= site_url('barang') ?>" class="btn btn-secondary btn-sm">
								<i class="fa fa-reply"></i> Kembali
							</a>
						</div>
					</div>

					<div class="card shadow">
						<div class="card-header"><strong>Edit Barang</strong></div>
						<div class="card-body">
							<form action="<?= site_url('barang/proses_ubah/' . $barang->id) ?>" method="post">
								
								<div class="form-group">
									<label>Kode Barang</label>
									<input type="text" name="kode_barang" class="form-control" value="<?= $barang->kode_barang ?>" required>
								</div>

								<div class="form-group">
									<label>Nama Barang</label>
									<input type="text" name="nama_barang" class="form-control" value="<?= $barang->nama_barang ?>" required>
								</div>

								<div class="form-group">
									<label>Kategori</label>
									<select name="kategori_id" class="form-control" required>
										<?php foreach ($kategori as $row): ?>
											<option value="<?= $row->id_kategori ?>" <?= ($barang->kategori_id == $row->id_kategori) ? 'selected' : '' ?>>
												<?= $row->nama ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="form-group">
									<label>Stok</label>
									<input type="number" name="stok" class="form-control" value="<?= $barang->stok ?>" required>
								</div>

								<div class="form-group">
									<label>Satuan</label>
									<input type="text" name="satuan" class="form-control" value="<?= $barang->satuan ?>" required>
								</div>

								<div class="form-group">
									<label>Biaya Pemesanan</label>
									<input type="number" step="0.01" name="biaya_pemesanan" class="form-control" value="<?= $barang->biaya_pemesanan ?>">
								</div>

								<div class="form-group">
									<label>Biaya Penyimpanan</label>
									<input type="number" step="0.01" name="biaya_penyimpanan" class="form-control" value="<?= $barang->biaya_penyimpanan ?>">
								</div>

								<div class="form-group">
									<label>Lead Time</label>
									<input type="number" name="lead_time" class="form-control" value="<?= $barang->lead_time ?>">
								</div>

								<div class="form-group">
									<label>Safety Stock</label>
									<input type="number" name="safety_stock" class="form-control" value="<?= $barang->safety_stock ?>">
								</div>

								<div class="form-group">
									<label>Reorder Point</label>
									<input type="number" name="reorder_point" class="form-control" value="<?= $barang->reorder_point ?>">
								</div>

								<div class="form-group">
									<label>EOQ Qty</label>
									<input type="number" name="eoq_qty" class="form-control" value="<?= $barang->eoq_qty ?>">
								</div>

								<div class="form-group">
									<label>Kelas ABC</label>
									<input type="text" name="kelas_abc" maxlength="1" class="form-control" value="<?= $barang->kelas_abc ?>">
								</div>

								<button type="submit" class="btn btn-primary">
									<i class="fa fa-save"></i> Simpan Perubahan
								</button>
								<a href="<?= site_url('barang') ?>" class="btn btn-secondary">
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
