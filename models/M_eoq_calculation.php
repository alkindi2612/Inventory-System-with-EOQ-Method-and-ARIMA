<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_eoq_calculation extends CI_Model {

    protected $_table = 'eoq_calculation';
    protected $_primary = 'id_eoq'; // sesuai struktur tabel

    public function __construct() {
        parent::__construct();
    }

    // Ambil semua data EOQ
    public function get_all() {
        $this->db->select('eoq_calculation.*, barang.nama_barang');
        $this->db->from($this->_table);
        $this->db->join('barang', 'barang.id = eoq_calculation.barang_id', 'left');
        $this->db->order_by($this->_primary, 'DESC');
        return $this->db->get()->result();
    }

    // Ambil 1 data EOQ berdasarkan id_eoq
    public function get($id) {
        $this->db->select('eoq_calculation.*, barang.nama_barang');
        $this->db->from($this->_table);
        $this->db->join('barang', 'barang.id = eoq_calculation.barang_id', 'left');
        $this->db->where($this->_primary, $id);
        return $this->db->get()->row();
    }

    public function insert($data) {
        $this->db->insert($this->_table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where($this->_primary, $id);
        return $this->db->update($this->_table, $data);
    }

    public function delete($id) {
        $this->db->where($this->_primary, $id);
        return $this->db->delete($this->_table);
    }
}
