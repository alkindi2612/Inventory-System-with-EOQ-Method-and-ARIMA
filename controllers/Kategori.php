<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_kategori');
        $this->load->model('M_log_aktivitas');
    }

    public function index() {
		$data['title'] = 'Master Kategori';
		$data['aktif'] = 'kategori';
        $data['kategori'] = $this->M_kategori->get_all();
        $this->load->view('kategori/index', $data);
    }

    public function tambah() {
		$data['title'] = 'tambah Kategori';
		$data['aktif'] = 'kategori';
        $this->load->view('kategori/tambah', $data);
    }
	
	public function edit($id) {
		$data['title']    = 'Edit Kategori';
		$data['aktif']    = 'kategori';
		$data['kategori'] = $this->M_kategori->get($id);
		$this->load->view('kategori/edit', $data);
	}
	

    public function simpan() {
        $data = [
            'nama'      => $this->input->post('nama'),
            'deskripsi' => $this->input->post('deskripsi')
        ];
        $id = $this->M_kategori->insert($data);
        $this->M_log_aktivitas->insert($this->session->userdata('id'), 'CREATE', 'kategori', $id, 'Tambah kategori');
        redirect('kategori');
    }

    public function update($id) {
        $data = [
            'nama'      => $this->input->post('nama'),
            'deskripsi' => $this->input->post('deskripsi')
        ];
        $this->M_kategori->update($id, $data);
        $this->M_log_aktivitas->insert($this->session->userdata('id'), 'UPDATE', 'kategori', $id, 'Update kategori');
        redirect('kategori');
    }

    public function hapus($id) {
        $this->M_kategori->delete($id);
        $this->M_log_aktivitas->insert($this->session->userdata('id'), 'DELETE', 'kategori', $id, 'Hapus kategori');
        redirect('kategori');
    }
}
