<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Arima extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // tambahkan auth kalau perlu
        $this->load->model('M_barang');
        $this->load->model('M_prediksi_demand');
        $this->load->model('M_log_aktivitas');
    }

    public function index()
    {
        $data['title'] = 'Prediksi Permintaan (ARIMA)';
        $data['aktif'] = 'arima';
        $data['barang'] = $this->M_barang->lihat();
        $data['latest'] = $this->M_prediksi_demand->get_latest_all();
        $this->load->view('arima/index', $data);
    }

    public function run()
    {
        $horizon = $this->input->post('horizon');
        if (!$horizon) $horizon = 12;

        $base_path = FCPATH; // root project
        $script = $base_path . 'application/ml/prediksi_arima.py';

        // gunakan 'py -3' di Windows jika 'python' tidak ada di PATH
        $python = 'python';
        $cmd = escapeshellcmd($python) . ' ' . escapeshellarg($script) . ' ' . (int)$horizon;

        $output = shell_exec($cmd . ' 2>&1');

        // log
        $this->M_log_aktivitas->insert(
            $this->session->userdata('id') ?: 0,
            'RUN',
            'arima',
            0,
            'Menjalankan ARIMA: ' . $output
        );

        $this->session->set_flashdata('message', '<div class="alert alert-info">ARIMA selesai: <pre style="white-space:pre-wrap">'.$output.'</pre></div>');
        redirect('arima');
    }
}
