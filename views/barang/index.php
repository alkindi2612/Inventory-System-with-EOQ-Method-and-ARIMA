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
							<a href="<?= site_url('barang/tambah') ?>" class="btn btn-primary btn-sm">
								<i class="fa fa-plus"></i> Tambah Barang
							</a>
						</div>
					</div>

					<div class="card shadow">
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-bordered table-striped" id="dataTable">
									<thead class="thead-light">
										<tr>
											<th>ID</th>
											<th>Kode Barang</th>
											<th>Nama Barang</th>
											<th>Kategori</th>
											<th>Stok</th>
											<th>Satuan</th>
											<th>EOQ Qty</th>
											<th>Kelas ABC</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php if (!empty($barang)): ?>
											<?php foreach ($barang as $row): ?>
												<tr>
													<td><?= $row->id ?></td>
													<td><?= $row->kode_barang ?></td>
													<td><?= $row->nama_barang ?></td>
													<td><?= $row->kategori_id ?></td>
													<td><?= $row->stok ?></td>
													<td><?= $row->satuan ?></td>
													<td><?= $row->eoq_qty ?></td>
													<td><?= $row->kelas_abc ?></td>
													<td>
														<a href="<?= site_url('barang/ubah/' . $row->id) ?>" class="btn btn-warning btn-sm">
															<i class="fa fa-edit"></i>
														</a>
														<a href="<?= site_url('barang/hapus/' . $row->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">
															<i class="fa fa-trash"></i>
														</a>
													</td>
												</tr>
											<?php endforeach; ?>
										<?php else: ?>
											<tr>
												<td colspan="9" class="text-center">Tidak ada data</td>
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
