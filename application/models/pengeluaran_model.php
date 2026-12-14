<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengeluaran_model extends CI_Model {

    public $kategori = array('Makan', 'Transportasi', 'Kuliah', 'Kos', 'Hiburan', 'Lainnya');

    public function get_all()
    {
        // Daftar pengeluaran lengkap dengan mahasiswa, kelas, dan angkatannya.
        return $this->db->select('pengeluaran.*, mahasiswa.nama, mahasiswa.nim, kelas.nama_kelas, angkatan.tahun')
            ->from('pengeluaran')
            ->join('mahasiswa', 'mahasiswa.id = pengeluaran.mahasiswa_id')
            ->join('kelas', 'kelas.id = mahasiswa.kelas_id')
            ->join('angkatan', 'angkatan.id = kelas.angkatan_id')
            ->order_by('pengeluaran.tanggal', 'DESC')->order_by('pengeluaran.id', 'DESC')
            ->get()->result();
    }

    public function get($id)
    {
        return $this->db->get_where('pengeluaran', array('id' => $id))->row();
    }

    public function insert($data)
    {
        return $this->db->insert('pengeluaran', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('pengeluaran', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('pengeluaran');
    }

    public function count_all()
    {
        return $this->db->count_all('pengeluaran');
    }

    public function total_nominal()
    {
        $row = $this->db->select_sum('nominal', 'total')->get('pengeluaran')->row();
        return $row && $row->total ? (int) $row->total : 0;
    }
}