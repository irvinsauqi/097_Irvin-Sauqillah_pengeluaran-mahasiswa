<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Angkatan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Angkatan_model');
        $this->load->library('form_validation');
        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('numeric', '{field} harus berupa angka.');
        $this->form_validation->set_message('greater_than', '{field} harus lebih dari {param}.');
        $this->form_validation->set_error_delimiters('<div>', '</div>');
    }

    public function index()
    {
        $data['judul'] = 'Data Angkatan';
        $data['rows']  = $this->Angkatan_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('angkatan/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['judul'] = 'Tambah Angkatan';
        $data['row']   = null;
        $data['aksi']  = 'angkatan/simpan';
        $this->load->view('templates/header', $data);
        $this->load->view('angkatan/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $this->_aturan();
        if ($this->form_validation->run() === FALSE) {
            $this->tambah();
            return;
        }
        $this->Angkatan_model->insert($this->_data_form());
        $this->session->set_flashdata('pesan', 'Data angkatan berhasil ditambahkan.');
        redirect('angkatan');
    }

    public function edit($id)
    {
        $data['judul'] = 'Ubah Angkatan';
        $data['row']   = $this->Angkatan_model->get($id);
        if (!$data['row']) show_404();
        $data['aksi']  = 'angkatan/update/' . $id;
        $this->load->view('templates/header', $data);
        $this->load->view('angkatan/form', $data);
        $this->load->view('templates/footer');
    }

    public function update($id)
    {
        $this->_aturan();
        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }
        $this->Angkatan_model->update($id, $this->_data_form());
        $this->session->set_flashdata('pesan', 'Data angkatan berhasil diubah.');
        redirect('angkatan');
    }

    public function hapus($id)
    {
        $this->Angkatan_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data angkatan berhasil dihapus.');
        redirect('angkatan');
    }

    private function _aturan()
    {
        $this->form_validation->set_rules('tahun', 'Tahun angkatan', 'required|numeric');
    }

    private function _data_form()
    {
        return array(
            'tahun' => $this->input->post('tahun', TRUE)
        );
    }
}