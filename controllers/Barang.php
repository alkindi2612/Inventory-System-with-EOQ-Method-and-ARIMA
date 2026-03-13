<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_barang');
        $this->load->model('M_kategori');
    }

    public function index()
    {
        $data['title'] = 'Data Barang';
        $data['barang'] = $this->M_barang->lihat();
        $this->load->view('barang/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Barang';
        $data['kategori'] = $this->M_kategori->get_all();
        $this->load->view('barang/tambah', $data);
    }

    public function proses_tambah()
    {
        $input = $this->input->post();
        $data = [
            'kode_barang'      => $input['kode_barang'],
            'nama_barang'      => $input['nama_barang'],
            'kategori_id'      => $input['kategori_id'],
            'stok'             => $input['stok'],
            'satuan'           => $input['satuan'],
            'biaya_pemesanan'  => $input['biaya_pemesanan'],
            'biaya_penyimpanan' => $input['biaya_penyimpanan'],
            'lead_time'        => $input['lead_time'],
            'safety_stock'     => $input['safety_stock'],
            'reorder_point'    => $input['reorder_point'],
            'eoq_qty'          => $input['eoq_qty'],
            'kelas_abc'        => $input['kelas_abc']
        ];
        $this->M_barang->tambah($data);
        redirect('barang');
    }

    public function ubah($id)
    {
        $data['title'] = 'Ubah Barang';
        $data['kategori'] = $this->M_kategori->get_all();
        $data['barang'] = $this->M_barang->get_by_id($id);
        $this->load->view('barang/ubah', $data);
    }

    public function proses_ubah($id)
    {
        $input = $this->input->post();
        $data = [
            'kode_barang'      => $input['kode_barang'],
            'nama_barang'      => $input['nama_barang'],
            'kategori_id'      => $input['kategori_id'],
            'stok'             => $input['stok'],
            'satuan'           => $input['satuan'],
            'biaya_pemesanan'  => $input['biaya_pemesanan'],
            'biaya_penyimpanan' => $input['biaya_penyimpanan'],
            'lead_time'        => $input['lead_time'],
            'safety_stock'     => $input['safety_stock'],
            'reorder_point'    => $input['reorder_point'],
            'eoq_qty'          => $input['eoq_qty'],
            'kelas_abc'        => $input['kelas_abc']
        ];
        $this->M_barang->ubah_by_id($id, $data);
        redirect('barang');
    }

    public function hapus($id)
    {
        $this->M_barang->hapus($id);
        redirect('barang');
    }
}
