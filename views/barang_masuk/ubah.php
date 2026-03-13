<!DOCTYPE html>
<html lang="en">
<head>
	<?php $this->load->view('partials/head.php') ?>
</head>

<body id="page-top">
	<div id="wrapper">
		<?php $this->load->view('partials/sidebar.php') ?>

		<div id="content-wrapper" class="d-flex flex-column">
			<div id="content" data-url="<?= base_url('barang_masuk') ?>">
				<?php $this->load->view('partials/topbar.php') ?>

				<div class="container-fluid">
				<div class="clearfix">
					<div class="float-left">
						<h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
					</div>
					<div class="float-right">
						<a href="<?= base_url('barang_masuk') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-md-8">
						<div class="card shadow">
							<div class="card-header"><strong>Ubah Data Barang Masuk</strong></div>
							<div class="card-body">
								<form action="<?= base_url('barang_masuk/proses_ubah/' . $barang_masuk->kode_transaksi) ?>" method="POST">
									<div class="form-group">
										<label><strong>Kode Transaksi</strong></label>
										<input type="text" name="kode_transaksi" class="form-control" value="<?= $barang_masuk->kode_transaksi ?>" readonly>
									</div>
									<div class="form-group">
										<label><strong>Tanggal Masuk</strong></label>
										<input type="date" name="tanggal_masuk" class="form-control" value="<?= $barang_masuk->tanggal_masuk ?>" required>
									</div>
									<div class="form-group">
										<label><strong>Nama Barang</strong></label>
										<select name="kode_barang" class="form-control" required>
											<?php foreach ($barang as $b): ?>
												<option value="<?= $b->kode_barang ?>" <?= $b->kode_barang == $barang_masuk->kode_barang ? 'selected' : '' ?>><?= $b->nama_barang ?></option>
											<?php endforeach ?>
										</select>
									</div>
									<div class="form-group">
										<label><strong>Jumlah</strong></label>
										<input type="number" name="jumlah" class="form-control" value="<?= $barang_masuk->jumlah ?>" required>
									</div>
									<div class="form-group">
										<label><strong>Supplier</strong></label>
										<select name="kode_supplier" class="form-control" required>
											<?php foreach ($supplier as $s): ?>
												<option value="<?= $s->kode ?>" <?= $s->kode == $barang_masuk->kode_supplier ? 'selected' : '' ?>><?= $s->nama ?></option>
											<?php endforeach ?>
										</select>
									</div>
									<hr>
									<div class="form-group">
										<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan Perubahan</button>
										<a href="<?= base_url('barang_masuk') ?>" class="btn btn-danger"><i class="fa fa-times"></i>&nbsp;&nbsp;Batal</a>
									</div>
								</form>
							</div>				
						</div>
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
