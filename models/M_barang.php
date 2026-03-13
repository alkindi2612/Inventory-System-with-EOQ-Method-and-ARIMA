<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_barang extends CI_Model
{
    protected $_table = 'barang';

    public function lihat()
    {
        $this->db->order_by('nama_barang', 'ASC');
        return $this->db->get($this->_table)->result();
    }

    public function jumlah()
    {
        return $this->db->count_all($this->_table);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->_table, ['id' => $id])->row();
    }

    public function get_by_kode($kode_barang)
    {
        return $this->db->get_where($this->_table, ['kode_barang' => $kode_barang])->row();
    }

    public function get_by_nama($nama_barang)
    {
        return $this->db->get_where($this->_table, ['nama_barang' => $nama_barang])->row();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function ubah_by_id($id, $data)
    {
        return $this->db->update($this->_table, $data, ['id' => $id]);
    }

    public function ubah_by_kode($kode_barang, $data)
    {
        return $this->db->update($this->_table, $data, ['kode_barang' => $kode_barang]);
    }

    public function hapus($id)
    {
        return $this->db->delete($this->_table, ['id' => $id]);
    }

    public function lihat_stok()
    {
        $this->db->select('kode_barang, nama_barang, stok, satuan');
        return $this->db->get($this->_table)->result();
    }

    public function tambah_stok($kode_barang, $jumlah)
    {
        $this->db->set('stok', 'stok + ' . (int)$jumlah, FALSE);
        $this->db->where('kode_barang', $kode_barang);
        return $this->db->update($this->_table);
    }

    public function kurang_stok($kode_barang, $jumlah)
    {
        $this->db->set('stok', 'stok - ' . (int)$jumlah, FALSE);
        $this->db->where('kode_barang', $kode_barang);
        return $this->db->update($this->_table);
    }
}
