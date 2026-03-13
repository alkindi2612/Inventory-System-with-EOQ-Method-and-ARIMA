<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_barang_keluar extends CI_Model
{
    protected $_table = 'barang_keluar';
    protected $_detail = 'detail_barang_keluar';

    public function get_all()
    {
        return $this->db->order_by('tgl_keluar', 'DESC')->get($this->_table)->result();
    }

    public function get_by_no($no_keluar)
    {
        return $this->db->get_where($this->_table, ['no_keluar' => $no_keluar])->row();
    }

    public function insert($header, $detail_rows)
    {
        $this->db->trans_begin();
        $this->db->insert($this->_table, $header);
        if (!empty($detail_rows)) {
            $this->db->insert_batch($this->_detail, $detail_rows);
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }
        $this->db->trans_commit();
        return TRUE;
    }

    public function delete_by_no($no_keluar)
    {
        $this->db->trans_begin();
        $this->db->delete($this->_detail, ['no_keluar' => $no_keluar]);
        $this->db->delete($this->_table, ['no_keluar' => $no_keluar]);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }
        $this->db->trans_commit();
        return TRUE;
    }

    public function jumlah()
    {
        return $this->db->count_all($this->_table);
    }
}
