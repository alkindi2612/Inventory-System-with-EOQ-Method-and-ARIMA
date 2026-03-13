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
                        <a href="<?= base_url('eoq') ?>" class="btn btn-secondary btn-sm">
                            <i class="fa fa-reply"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-header"><strong>Form Perhitungan EOQ</strong></div>
                    <div class="card-body">
                        <form action="<?= base_url('eoq/proses_hitung') ?>" method="post">

                            <div class="form-group">
                                <label for="barang_id">Pilih Barang</label>
                                <select name="barang_id" id="barang_id" class="form-control" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach($barang as $b): ?>
                                        <option value="<?= $b->id ?>">
                                            <?= $b->nama_barang ?> (Stok: <?= $b->stok ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="permintaan_tahunan">Permintaan Tahunan</label>
                                <input type="number" name="permintaan_tahunan" id="permintaan_tahunan" 
                                       class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="biaya_pemesanan">Biaya Pemesanan (Rp)</label>
                                <input type="number" name="biaya_pemesanan" id="biaya_pemesanan" 
                                       class="form-control" step="0.01" required>
                            </div>

                            <div class="form-group">
                                <label for="biaya_penyimpanan">Biaya Penyimpanan (Rp)</label>
                                <input type="number" name="biaya_penyimpanan" id="biaya_penyimpanan" 
                                       class="form-control" step="0.01" required>
                            </div>

                            <div class="form-group">
                                <label for="lead_time">Lead Time (hari)</label>
                                <input type="number" name="lead_time" id="lead_time" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="safety_stock">Safety Stock</label>
                                <input type="number" name="safety_stock" id="safety_stock" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-calculator"></i> Hitung EOQ
                            </button>
                            <a href="<?= base_url('eoq') ?>" class="btn btn-secondary">Batal</a>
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
