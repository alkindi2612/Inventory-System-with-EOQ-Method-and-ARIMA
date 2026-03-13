<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('partials/head.php') ?>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php $this->load->view('partials/sidebar.php') ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" data-url="<?= base_url('petugas') ?>">
                <?php $this->load->view('partials/topbar.php') ?>
                <div class="container-fluid">
                    <div class="clearfix">
                        <div class="float-left">
                            <h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
                        </div>
                        <div class="float-right">
                            <a href="<?= base_url('petugas') ?>" class="btn btn-secondary btn-sm">
                                <i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali
                            </a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card shadow">
                                <div class="card-header"><strong>Isi Form Dibawah Ini!</strong></div>
                                <div class="card-body">
                                    <form action="<?= base_url('petugas/proses_tambah') ?>" method="POST">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label><strong>Kode</strong></label>
                                                <input type="text" name="kode_petugas" class="form-control" required 
                                                    value="PTGS<?= mt_rand(100, 999) ?>" readonly>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label><strong>Nama Petugas</strong></label>
                                                <input type="text" name="nama_petugas" placeholder="Masukkan Nama Petugas" 
                                                    class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label><strong>Username</strong></label>
                                                <input type="text" name="username" placeholder="Masukkan Username" 
                                                    class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label><strong>Password</strong></label>
                                                <input type="password" name="password" placeholder="Masukkan Password" 
                                                    class="form-control" required>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan
                                            </button>
                                            <button type="reset" class="btn btn-danger">
                                                <i class="fa fa-times"></i>&nbsp;&nbsp;Batal
                                            </button>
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
