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
							<a href="<?= base_url('kategori/tambah') ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Tambah Kategori</a>
						</div>
					</div>

					<div class="card shadow">
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-bordered" id="dataTable">
									<thead>
										<tr>
											<th>No</th>
											<th>Nama Kategori</th>
											<th>Deskripsi</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php $no = 1; foreach ($kategori as $k): ?>
											<tr>
												<td><?= $no++ ?></td>
												<td><?= $k->nama ?></td>
												<td><?= $k->deskripsi ?></td>
												<td>
													<a href="<?= base_url('kategori/edit/'.$k->id_kategori) ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
													<a href="<?= base_url('kategori/hapus/'.$k->id_kategori) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus kategori ini?')"><i class="fa fa-trash"></i></a>
												</td>
											</tr>
										<?php endforeach; ?>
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
