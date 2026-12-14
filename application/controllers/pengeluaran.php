<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Pengeluaran_model', 'Mahasiswa_model'));
        $this->load->library('form_validation');
        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('numeric', '{field} harus berupa angka.');
        $this->form_validation->set_message('greater_than', '{field} harus lebih dari {param}.');
        $this->form_validation->set_error_delimiters('<div>', '</div>');
    }

    public function index()
    {
        $data['judul'] = 'Data Pengeluaran';
        $data['rows']  = $this->Pengeluaran_model->get_all();
        $data['total'] = $this->Pengeluaran_model->total_nominal();
        $this->load->view('templates/header', $data);
        $this->load->view('pengeluaran/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['judul'] = 'Tambah Pengeluaran';
        $data['row']   = null;
        $data['aksi']  = 'pengeluaran/simpan';
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();
        $data['kategori']  = $this->Pengeluaran_model->kategori;
        $this->load->view('templates/header', $data);
        $this->load->view('pengeluaran/form', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $this->_aturan();
        if ($this->form_validation->run() === FALSE) {
            $this->tambah();
            return;
        }
        $this->Pengeluaran_model->insert($this->_data_form());
        $this->session->set_flashdata('pesan', 'Data pengeluaran berhasil ditambahkan.');
        redirect('pengeluaran');
    }

    public function edit($id)
    {
        $data['judul'] = 'Ubah Pengeluaran';
        $data['row']   = $this->Pengeluaran_model->get($id);
        if (!$data['row']) show_404();
        $data['aksi']  = 'pengeluaran/update/' . $id;
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();
        $data['kategori']  = $this->Pengeluaran_model->kategori;
        $this->load->view('templates/header', $data);
        $this->load->view('pengeluaran/form', $data);
        $this->load->view('templates/footer');
    }

    public function update($id)
    {
        $this->_aturan();
        if ($this->form_validation->run() === FALSE) {
            $this->edit($id);
            return;
        }
        $this->Pengeluaran_model->update($id, $this->_data_form());
        $this->session->set_flashdata('pesan', 'Data pengeluaran berhasil diubah.');
        redirect('pengeluaran');
    }

    public function hapus($id)
    {
        $this->Pengeluaran_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data pengeluaran berhasil dihapus.');
        redirect('pengeluaran');
    }

    private function _aturan()
    {
        $this->form_validation->set_rules('mahasiswa_id', 'Mahasiswa', 'required');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required|numeric|greater_than[0]');
    }

    private function _data_form()
    {
        return array(
            'mahasiswa_id' => $this->input->post('mahasiswa_id', TRUE),
            'tanggal' => $this->input->post('tanggal', TRUE),
            'kategori' => $this->input->post('kategori', TRUE),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'nominal' => $this->input->post('nominal', TRUE)
        );
    }
}