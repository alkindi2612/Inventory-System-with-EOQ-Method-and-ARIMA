<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // load semua model yang dibutuhkan
        $this->load->model('M_barang');
        $this->load->model('M_kategori');
        $this->load->model('M_supplier');
        $this->load->model('M_barang_masuk');
        $this->load->model('M_barang_keluar');
        $this->load->model('M_eoq');
        $this->load->database();
    }

    public function index() {
        $data['title']  = 'Dashboard';
        $data['aktif']  = 'dashboard';

        // ambil data jumlah dari setiap model
        $data['jumlah_barang']        = $this->M_barang->jumlah();
        $data['jumlah_kategori']      = $this->M_kategori->jumlah();
        $data['jumlah_supplier']      = $this->M_supplier->jumlah();
        $data['jumlah_barang_masuk']  = $this->M_barang_masuk->jumlah();
        $data['jumlah_barang_keluar'] = $this->M_barang_keluar->jumlah();
        $data['jumlah_eoq']           = $this->M_eoq->jumlah();

        // ambil stok semua barang
        $data['stok_tersedia'] = $this->M_barang->lihat_stok();

        // ================================
        // Ambil data untuk grafik per produk
        // ================================
        $query = $this->db->query("
            SELECT bk.tgl_keluar, b.nama_barang, SUM(dbk.jumlah) as total
            FROM barang_keluar bk
            JOIN detail_barang_keluar dbk ON bk.no_keluar = dbk.no_keluar
            JOIN barang b ON dbk.nama_barang = b.nama_barang
            GROUP BY bk.tgl_keluar, b.nama_barang
            ORDER BY bk.tgl_keluar ASC
        ")->result();

        // Kelompokkan data per produk
        $produkData = [];
        $tanggalSet = [];

        foreach ($query as $row) {
            $tanggalSet[$row->tgl_keluar] = true;
            $produkData[$row->nama_barang][$row->tgl_keluar] = (int) $row->total;
        }

        // urutkan tanggal
        $tanggalList = array_keys($tanggalSet);
        sort($tanggalList);

        // siapkan dataset untuk Chart.js
        $datasets = [];
        $colors = [
            'rgba(75, 192, 192, 1)',
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 159, 64, 1)'
        ];
        $bgColors = [
            'rgba(75, 192, 192, 0.2)',
            'rgba(255, 99, 132, 0.2)',
            'rgba(54, 162, 235, 0.2)',
            'rgba(255, 206, 86, 0.2)',
            'rgba(153, 102, 255, 0.2)',
            'rgba(255, 159, 64, 0.2)'
        ];

        $colorIndex = 0;
        foreach ($produkData as $namaBarang => $dataProduk) {
            $jumlah = [];
            foreach ($tanggalList as $tgl) {
                $jumlah[] = isset($dataProduk[$tgl]) ? $dataProduk[$tgl] : 0;
            }

            $datasets[] = [
                "label" => $namaBarang,
                "data" => $jumlah,
                "borderColor" => $colors[$colorIndex % count($colors)],
                "backgroundColor" => $bgColors[$colorIndex % count($bgColors)],
                "borderWidth" => 2,
                "fill" => false,
                "tension" => 0.1
            ];
            $colorIndex++;
        }

        $data['tanggal'] = $tanggalList;
        $data['datasets'] = $datasets;

        // tampilkan ke view
        $this->load->view('dashboard', $data);
    }
}