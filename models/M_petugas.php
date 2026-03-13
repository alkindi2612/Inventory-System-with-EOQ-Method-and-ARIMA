<?php

class M_petugas extends CI_Model {
    protected $_table = 'petugas';

    public function lihat(){
        return $this->db->get($this->_table)->result();
    }

    public function jumlah(){
        return $this->db->count_all($this->_table);
    }

    public function lihat_id($kode){
        return $this->db->get_where($this->_table, ['kode_petugas' => $kode])->row();
    }

    public function lihat_username($username){
        return $this->db->get_where($this->_table, ['username' => $username])->row();
    }

    public function tambah($data){
        return $this->db->insert($this->_table, $data);
    }

    public function ubah($data, $kode){
        return $this->db->where('kode_petugas', $kode)->update($this->_table, $data);
    }

    public function hapus($kode){
        return $this->db->delete($this->_table, ['kode_petugas' => $kode]);
    }
}
