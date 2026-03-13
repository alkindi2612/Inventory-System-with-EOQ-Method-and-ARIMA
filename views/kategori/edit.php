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
							<a href="<?= base_url('kategori') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i> Kembali</a>
						</div>
					</div>

					<div class="card shadow">
						<div class="card-header"><strong>Edit Kategori</strong></div>
						<div class="card-body">
							<form action="<?= base_url('kategori/update/'.$kategori->id_kategori) ?>" method="post">
								<div class="form-group">
									<label>Nama Kategori</label>
									<input type="text" name="nama" class="form-control" required value="<?= $kategori->nama ?>">
								</div>
								<div class="form-group">
									<label>Deskripsi</label>
									<textarea name="deskripsi" class="form-control"><?= $kategori->deskripsi ?></textarea>
								</div>
								<button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update</button>
								<a href="<?= base_url('kategori') ?>" class="btn btn-secondary">Batal</a>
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
