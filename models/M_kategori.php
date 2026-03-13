<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kategori extends CI_Model {

    protected $_table = 'kategori';

    public function get_all() {
        return $this->db->get($this->_table)->result();
    }

    public function get($id) {
        return $this->db->get_where($this->_table, ['id_kategori' => $id])->row();
    }

    public function insert($data) {
        $this->db->insert($this->_table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id_kategori', $id)->update($this->_table, $data);
    }

    public function delete($id) {
        $this->db->where('id_kategori', $id)->delete($this->_table);
    }

    public function jumlah() {
        return $this->db->count_all($this->_table);
    }
}
