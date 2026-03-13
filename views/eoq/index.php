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
                        <a href="<?= base_url('eoq/hitung') ?>" class="btn btn-primary btn-sm">
                            <i class="fa fa-calculator"></i> Hitung EOQ
                        </a>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable">
                                <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Permintaan Tahunan</th>
                                    <th>Biaya Pemesanan</th>
                                    <th>Biaya Penyimpanan</th>
                                    <th>EOQ Qty</th>
                                    <th>Reorder Point</th>
									<th>Total Biaya</th>
                                    <th>Tanggal Hitung</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $no=1; foreach($eoq_list as $eoq): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $eoq->nama_barang ?></td>
                                        <td><?= number_format($eoq->permintaan_tahunan) ?></td>
                                        <td>Rp <?= number_format($eoq->biaya_pemesanan) ?></td>
                                        <td>Rp <?= number_format($eoq->biaya_penyimpanan) ?></td>
                                        <td><?= number_format($eoq->eoq) ?></td>
                                        <td><?= number_format($eoq->reorder_point) ?></td>
										<td><?= number_format($eoq->total_biaya) ?></td>
                                        <td><?= date('d-m-Y', strtotime($eoq->tanggal_hitung)) ?></td>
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
