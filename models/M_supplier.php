<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_supplier extends CI_Model
{
    protected $_table = 'supplier';

    public function get_all()
    {
        return $this->db->get($this->_table)->result();
    }

    public function jumlah()
    {
        return $this->db->count_all($this->_table);
    }

    public function get($kode)
    {
        return $this->db->get_where($this->_table, ['kode_supplier' => $kode])->row();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function ubah($kode, $data)
    {
        return $this->db->update($this->_table, $data, ['kode' => $kode]);
    }

    public function hapus($kode)
    {
        return $this->db->delete($this->_table, ['kode' => $kode]);
    }
}
