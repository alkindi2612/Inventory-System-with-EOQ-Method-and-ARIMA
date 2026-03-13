<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_log_aktivitas extends CI_Model {

    protected $_table = 'log_aktivitas';

    public function insert($user_id, $aksi, $entitas, $entitas_id, $keterangan = null) {
        $data = [
            'user_id' => $user_id,
            'aksi' => $aksi,
            'entitas' => $entitas,
            'entitas_id' => $entitas_id,
            'keterangan' => $keterangan
        ];
        $this->db->insert($this->_table, $data);
    }
}
