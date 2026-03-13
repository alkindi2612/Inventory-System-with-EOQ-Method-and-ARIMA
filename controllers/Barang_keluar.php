<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang_keluar extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_barang_keluar');
        $this->load->model('M_detail_barang_keluar');
        $this->load->model('M_barang');
		$this->load->model('M_petugas');
    }

    public function index()
    {
        $data['title'] = 'Barang Keluar';
        $data['barang_keluar'] = $this->M_barang_keluar->get_all();
        $this->load->view('barang_keluar/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Barang Keluar';
        $data['barang'] = $this->M_barang->lihat();
		$data['petugas'] = $this->M_petugas->lihat();
        $this->load->view('barang_keluar/tambah', $data);
    }

    public function proses_tambah()
    {
        $no_keluar   = $this->input->post('no_keluar');
        $tgl_keluar  = $this->input->post('tgl_keluar');
        $jam_keluar  = $this->input->post('jam_keluar');
        $nama_customer = $this->input->post('nama_customer');
        $kode_barang = $this->input->post('kode_barang');
        $jumlah      = (int) $this->input->post('jumlah');

        $barang = $this->M_barang->get_by_kode($kode_barang);

        $header = [
            'no_keluar'     => $no_keluar,
            'tgl_keluar'    => $tgl_keluar,
            'jam_keluar'    => $jam_keluar,
            'nama_customer' => $nama_customer,
            'kode_petugas' => $this->input->post('kode_petugas')
        ];

        $detail_rows = [];
        if ($barang) {
            $detail_rows[] = [
                'no_keluar'   => $no_keluar,
                'nama_barang' => $barang->nama_barang,
                'jumlah'      => $jumlah,
                'satuan'      => $barang->satuan
            ];
        }

        if ($this->M_barang_keluar->insert($header, $detail_rows)) {
            if ($barang) {
                $this->M_barang->kurang_stok($kode_barang, $jumlah);
            }
            $this->session->set_flashdata('success', 'Barang keluar berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Barang keluar gagal disimpan!');
        }
        redirect('barang_keluar');
    }

    public function hapus($no_keluar)
    {
        if ($this->M_barang_keluar->delete_by_no($no_keluar)) {
            $this->session->set_flashdata('success', 'Data barang keluar berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data barang keluar!');
        }
        redirect('barang_keluar');
    }
}
