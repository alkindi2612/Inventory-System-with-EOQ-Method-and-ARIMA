<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Eoq extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_barang');
        $this->load->model('M_eoq_calculation');
        $this->load->model('M_log_aktivitas');
    }

    public function index() {
        $data['title'] = 'Analisis EOQ';
        $data['aktif'] = 'eoq';
        $data['eoq_list'] = $this->M_eoq_calculation->get_all();
        $this->load->view('eoq/index', $data);
    }

    // tampilkan form hitung
    public function hitung() {
        $data['title'] = 'Form Hitung EOQ';
        $data['aktif'] = 'eoq';
        $data['barang'] = $this->M_barang->lihat();
        $this->load->view('eoq/hitung', $data);
    }

    // proses perhitungan EOQ
    public function proses_hitung() {
        $barang_id = $this->input->post('barang_id');
        $barang = $this->M_barang->get_by_id($barang_id);
        if (!$barang) {
            show_404();
        }

        $D = $this->input->post('permintaan_tahunan'); // permintaan tahunan
        $S = $this->input->post('biaya_pemesanan');    // dari input form
        $H = $this->input->post('biaya_penyimpanan');  // dari input form
        $LT = $this->input->post('lead_time');         // dari input form
        $SS = $this->input->post('safety_stock');      // dari input form

        // rumus EOQ
        $EOQ = sqrt((2 * $D * $S) / $H);
        $ROP = ($LT * ($D / 365)) + $SS;

        $data = [
			'barang_id'         => $barang_id,
			'permintaan_tahunan'=> $D,
			'biaya_pemesanan'   => $S,
			'biaya_penyimpanan' => $H,
			'lead_time'         => $LT,
			'safety_stock'      => $SS,
			'eoq'               => round($EOQ),
			'reorder_point'     => round($ROP),
			'total_biaya'       => round((($EOQ / 2) * $H) + (($D / $EOQ) * $S)),
			'tanggal_hitung'    => date('Y-m-d H:i:s')
		];
		

        $this->M_eoq_calculation->insert($data);

        // catat log aktivitas
        $this->M_log_aktivitas->insert(
            $this->session->userdata('id'),
            'CALCULATE',
            'eoq',
            $barang_id,
            'Hitung EOQ'
        );

        redirect('eoq');
    }
}
