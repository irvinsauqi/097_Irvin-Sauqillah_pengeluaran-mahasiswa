<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Angkatan_model', 'Kelas_model', 'Mahasiswa_model', 'Pengeluaran_model'));
    }

    public function index()
    {
        $data['judul']                 = 'Beranda';
        $data['jumlah_angkatan']       = $this->Angkatan_model->count_all();
        $data['jumlah_kelas']          = $this->Kelas_model->count_all();
        $data['jumlah_mahasiswa']      = $this->Mahasiswa_model->count_all();
        $data['jumlah_pengeluaran']    = $this->Pengeluaran_model->count_all();
        $data['total_pengeluaran']     = $this->Pengeluaran_model->total_nominal();
        $data['pengeluaran_terbaru']   = array_slice($this->Pengeluaran_model->get_all(), 0, 5);
        $this->load->view('templates/header', $data);
        $this->load->view('beranda', $data);
        $this->load->view('templates/footer');
    }
}