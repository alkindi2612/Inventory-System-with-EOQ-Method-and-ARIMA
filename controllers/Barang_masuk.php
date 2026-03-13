<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang_masuk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_barang_masuk');
        $this->load->model('M_detail_barang_masuk');
        $this->load->model('M_barang');
        $this->load->model('M_supplier');
        $this->load->model('M_petugas');
    }

    public function index()
    {
        $data['title'] = 'Data Barang Masuk';
        $data['barang_masuk'] = $this->M_barang_masuk->get_all();
        $this->load->view('barang_masuk/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Barang Masuk';
        $data['barang'] = $this->M_barang->lihat();
        $data['supplier'] = $this->M_supplier->get_all();
        $data['petugas'] = $this->M_petugas->lihat();
        $this->load->view('barang_masuk/tambah', $data);
    }

    public function proses_tambah()
    {
        $header = [
            'no_terima'      => $this->input->post('no_terima'),
            'tgl_terima'     => $this->input->post('tgl_terima'),
            'jam_terima'     => $this->input->post('jam_terima'),
            'kode_supplier'  => $this->input->post('kode_supplier'),
            'kode_petugas'   => $this->input->post('kode_petugas')
        ];

        $detail_rows = [];
        $kode_barang = $this->input->post('kode_barang');
        $jumlah    = $this->input->post('jumlah');

        if ($kode_barang) {
            foreach ($kode_barang as $i => $kode) {
                $barang = $this->M_barang->get_by_kode($kode);
                if ($barang) {
                    $detail_rows[] = [
                        'no_terima'   => $header['no_terima'],
                        'nama_barang' => $barang->nama_barang,
                        'jumlah'      => $jumlah[$i],
                        'satuan'      => $barang->satuan
                    ];

                    // Tambah stok barang
                    $this->M_barang->tambah_stok($kode, $jumlah[$i]);
                }
            }
        }

        $this->M_barang_masuk->insert($header, $detail_rows);

        redirect('barang_masuk');
    }

    public function hapus($no_terima)
    {
        // Ambil detail barang masuk
        $detail = $this->M_barang_masuk->get_by_no($no_terima);
        foreach ($detail as $row) {
            // Cari barang berdasarkan nama_barang untuk mendapatkan kode_barang
            $barang = $this->M_barang->get_by_nama($row->nama_barang);
            if ($barang) {
                $this->M_barang->kurang_stok($barang->kode_barang, $row->jumlah);
            }
        }

        $this->M_barang_masuk->delete_by_no($no_terima);
        redirect('barang_masuk');
    }
}
