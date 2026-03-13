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

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h3 mb-0 text-gray-800">Prediksi Permintaan (ARIMA)</h1>
                    <form action="<?= base_url('arima/run') ?>" method="post" class="form-inline">
                        <label class="mr-2">Horizon (bulan)</label>
                        <input type="number" name="horizon" class="form-control mr-2" value="12" min="1" max="24">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-play"></i> Jalankan ARIMA
                        </button>
                    </form>
                </div>

                <?php if ($this->session->flashdata('message')) echo $this->session->flashdata('message'); ?>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Ringkasan Prediksi Terbaru per Barang</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                <tr>
                                    <th>ID Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Periode Terakhir</th>
                                    <th>Prediksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($latest as $row): ?>
                                    <tr>
                                        <td><?= $row->id ?></td>
                                        <td><?php
                                            $b = array_filter($barang, function($x) use ($row) { return $x->id == $row->id; });
                                            $b = $b ? array_values($b)[0] : null;
                                            echo $b ? $b->nama_barang : '-';
                                        ?></td>
                                        <td><?= date('M Y', strtotime($row->periode)) ?></td>
                                        <td><?= number_format($row->permintaan_prediksi) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted">*Tekan tombol "Jalankan ARIMA" untuk memperbarui prediksi dan secara otomatis menambahkan baris perhitungan EOQ berdasarkan prediksi 12 bulan.</p>
                    </div>
                </div>

            </div>
        </div>

        <?php $this->load->view('partials/footer.php') ?>
    </div>
</div>

<?php $this->load->view('partials/scripts.php') ?>
</body>
</html>
