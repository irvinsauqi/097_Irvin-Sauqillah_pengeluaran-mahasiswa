<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Kelas_model', 'Angkatan_model'));
        $this->load->library('form_validation');
        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('numeric', '{field} harus berupa angka.');
        $this->form_validation->set_message('greater_than', '{field} harus lebih dari {param}.');
        $this->form_validation->set_error_delimiters('<div>', '</div>');
    }

    public function index()
    {
        $data['judul'] = 'Data Kelas';
        $data['rows']  = $this->Kelas_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('kelas/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['judul'] = 'Tambah Kelas';
        $data['row']   = null;
        $data['aksi']  = 'kelas/simpan';
        $data['angkatan'] = $this->Angkatan_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('kelas/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $this->_aturan();
        if ($this->form_validation->run() === FALSE) {
            $this->tambah();
            return;
        }
        $this->Kelas_model->insert($this->_data_form());
        $this->session->set_flashdata('pesan', 'Data kelas berhasil ditambahkan.');
        redirect('kelas');
    }

    public function edit($id)
    {
        $data['judul'] = 'Ubah Kelas';
        $data['row']   = $this->Kelas_model->get($id);
        if (!$data['row']) show_404();
        $data['aksi']  = 'kelas/update/' . $id;
        $data['angkatan'] = $this->Angkatan_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('kelas/form', $data);
        $this->load->view('templates/footer');
    }

    public function update($id)
    {
        $this->_aturan();
        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }
        $this->Kelas_model->update($id, $this->_data_form());
        $this->session->set_flashdata('pesan', 'Data kelas berhasil diubah.');
        redirect('kelas');
    }

    public function hapus($id)
    {
        $this->Kelas_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data kelas berhasil dihapus.');
        redirect('kelas');
    }

    private function _aturan()
    {
        $this->form_validation->set_rules('angkatan_id', 'Angkatan', 'required');
        $this->form_validation->set_rules('nama_kelas', 'Nama kelas', 'required');
    }

    private function _data_form()
    {
        return array(
            'angkatan_id' => $this->input->post('angkatan_id', TRUE),
            'nama_kelas' => $this->input->post('nama_kelas', TRUE)
        );
    }
}