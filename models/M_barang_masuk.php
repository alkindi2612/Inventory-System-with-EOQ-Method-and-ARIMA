<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_barang_masuk extends CI_Model
{
    protected $_table = 'barang_masuk';

    public function get_all()
    {
        $this->db->select('bm.*, s.nama_supplier, p.nama_petugas');
        $this->db->from($this->_table . ' bm');
        $this->db->join('supplier s', 's.kode_supplier = bm.kode_supplier', 'left'); 
        $this->db->join('petugas p', 'p.kode_petugas = bm.kode_petugas', 'left'); 
        return $this->db->get()->result();
    }

    public function insert($header, $detail_rows = [])
    {
        $this->db->trans_start();

        // insert header
        $this->db->insert($this->_table, $header);

        // insert detail jika ada
        if (!empty($detail_rows)) {
            $this->load->model('M_detail_barang_masuk');
            $this->M_detail_barang_masuk->insert_batch($detail_rows);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_by_no($no_terima)
    {
        // Ambil data detail barang masuk berdasarkan no_terima
        $this->db->select('nama_barang, jumlah');
        $this->db->from('detail_barang_masuk');
        $this->db->where('no_terima', $no_terima);
        return $this->db->get()->result();
    }

    public function delete_by_no($no_terima)
    {
        $this->db->trans_start();

        // Hapus detail
        $this->load->model('M_detail_barang_masuk');
        $this->M_detail_barang_masuk->delete_by_no($no_terima);

        // Hapus header
        $this->db->where('no_terima', $no_terima);
        $this->db->delete($this->_table);

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function jumlah()
    {
        return $this->db->count_all($this->_table);
    }
}
