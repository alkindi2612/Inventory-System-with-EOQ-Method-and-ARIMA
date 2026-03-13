<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_prediksi_demand extends CI_Model
{
    protected $_table = 'prediksi_demand';

    public function get_by_barang($barang_id)
    {
        $this->db->where('id', $barang_id);
        $this->db->order_by('periode', 'ASC');
        return $this->db->get($this->_table)->result();
    }

    public function get_latest_all()
    {
        // prediksi terakhir per barang
        $sql = "SELECT p1.* FROM prediksi_demand p1
                JOIN (
                    SELECT id, MAX(periode) AS maxp FROM prediksi_demand GROUP BY id
                ) p2 ON p1.id = p2.id AND p1.periode = p2.maxp
                ORDER BY p1.id ASC";
        return $this->db->query($sql)->result();
    }

    public function delete_from($barang_id, $from_date)
    {
        $this->db->where('id', $barang_id);
        $this->db->where('periode >=', $from_date);
        return $this->db->delete($this->_table);
    }
}
