<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    public function get_all()
    {
        // Join kelas + angkatan: mahasiswa selalu jelas kelas dan angkatannya.
        return $this->db->select('mahasiswa.*, kelas.nama_kelas, angkatan.tahun')
            ->from('mahasiswa')
            ->join('kelas', 'kelas.id = mahasiswa.kelas_id')
            ->join('angkatan', 'angkatan.id = kelas.angkatan_id')
            ->order_by('angkatan.tahun', 'ASC')->order_by('kelas.nama_kelas', 'ASC')
            ->order_by('mahasiswa.nama', 'ASC')->get()->result();
    }

    public function get($id)
    {
        return $this->db->get_where('mahasiswa', array('id' => $id))->row();
    }

    public function insert($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('mahasiswa', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('mahasiswa');
    }

    public function count_all()
    {
        return $this->db->count_all('mahasiswa');
    }
}