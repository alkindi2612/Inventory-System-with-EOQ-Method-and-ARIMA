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
							<a href="<?= site_url('barang_masuk/tambah') ?>" class="btn btn-primary btn-sm">
								<i class="fa fa-plus"></i> Tambah Barang Masuk
							</a>
						</div>
					</div>

					<div class="card shadow">
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-bordered table-striped" id="dataTable">
									<thead class="thead-light">
										<tr>
											<th>No Terima</th>
											<th>Tanggal</th>
											<th>Jam</th>
											<th>Supplier</th>
											<th>Petugas</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php if (!empty($barang_masuk)): ?>
											<?php foreach ($barang_masuk as $row): ?>
												<tr>
													<td><?= $row->no_terima ?></td>
													<td><?= $row->tgl_terima ?></td>
													<td><?= $row->jam_terima ?></td>
													<td><?= $row->nama_supplier ?></td>
													<td><?= $row->nama_petugas ?></td>
													<td>
														<a href="<?= site_url('barang_masuk/hapus/' . $row->no_terima) ?>" 
														   class="btn btn-danger btn-sm"
														   onclick="return confirm('Hapus data ini?')">
															<i class="fa fa-trash"></i>
														</a>
													</td>
												</tr>
											<?php endforeach; ?>
										<?php else: ?>
											<tr>
												<td colspan="6" class="text-center">Tidak ada data</td>
											</tr>
										<?php endif; ?>
									</tbody>
								</table>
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
