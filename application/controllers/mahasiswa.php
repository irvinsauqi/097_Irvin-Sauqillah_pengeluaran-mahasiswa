<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Mahasiswa_model', 'Kelas_model'));
        $this->load->library('form_validation');
        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('numeric', '{field} harus berupa angka.');
        $this->form_validation->set_message('greater_than', '{field} harus lebih dari {param}.');
        $this->form_validation->set_error_delimiters('<div>', '</div>');
    }

    public function index()
    {
        $data['judul'] = 'Data Mahasiswa';
        $data['rows']  = $this->Mahasiswa_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('mahasiswa/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['judul'] = 'Tambah Mahasiswa';
        $data['row']   = null;
        $data['aksi']  = 'mahasiswa/simpan';
        $data['kelas'] = $this->Kelas_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('mahasiswa/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $this->_aturan();
        if ($this->form_validation->run() === FALSE) {
            $this->tambah();
            return;
        }
        $this->Mahasiswa_model->insert($this->_data_form());
        $this->session->set_flashdata('pesan', 'Data mahasiswa berhasil ditambahkan.');
        redirect('mahasiswa');
    }

    public function edit($id)
    {
        $data['judul'] = 'Ubah Mahasiswa';
        $data['row']   = $this->Mahasiswa_model->get($id);
        if (!$data['row']) show_404();
        $data['aksi']  = 'mahasiswa/update/' . $id;
        $data['kelas'] = $this->Kelas_model->get_all();
        $this->load->view('templates/header', $data);
        $this->load->view('mahasiswa/form', $data);
        $this->load->view('templates/footer');
    }

    public function update($id)
    {
        $this->_aturan();
        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }
        $this->Mahasiswa_model->update($id, $this->_data_form());
        $this->session->set_flashdata('pesan', 'Data mahasiswa berhasil diubah.');
        redirect('mahasiswa');
    }

    public function hapus($id)
    {
        $this->Mahasiswa_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data mahasiswa berhasil dihapus.');
        redirect('mahasiswa');
    }

    private function _aturan()
    {
        $this->form_validation->set_rules('kelas_id', 'Kelas', 'required');
        $this->form_validation->set_rules('nim', 'NIM', 'required');
        $this->form_validation->set_rules('nama', 'Nama mahasiswa', 'required');
    }

    private function _data_form()
    {
        return array(
            'kelas_id' => $this->input->post('kelas_id', TRUE),
            'nim' => $this->input->post('nim', TRUE),
            'nama' => $this->input->post('nama', TRUE)
        );
    }
}