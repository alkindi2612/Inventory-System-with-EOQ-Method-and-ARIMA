<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_detail_barang_keluar extends CI_Model
{
	protected $_table = 'detail_barang_keluar';

	public function tambah($data)
	{
		return $this->db->insert_batch($this->_table, $data);
	}

	public function lihat_no_keluar($no_keluar)
	{
		return $this->db->get_where($this->_table, ['no_keluar' => $no_keluar])->result();
	}

	public function hapus($no_keluar)
	{
		return $this->db->delete($this->_table, ['no_keluar' => $no_keluar]);
	}
}
